<?php

declare(strict_types=1);

namespace App\Infrastructure\Adapters\Auth;

use App\Domain\Models\UserModel;
use Illuminate\Support\Facades\Date;
use RuntimeException;

final class JwtTokens
{
    public function issue(UserModel $user): string
    {
        $issuedAt = Date::now()->getTimestamp();
        $payload = $this->encode(json_encode([
            'iss' => config('jwt.issuer'),
            'aud' => config('jwt.audience'),
            'sub' => $user->id()->value(),
            'iat' => $issuedAt,
            'exp' => $issuedAt + $this->lifetime(),
            'credential' => $this->credential($user->password()->value()),
        ], JSON_THROW_ON_ERROR));
        $message = $this->header().'.'.$payload;

        return $message.'.'.$this->sign($message);
    }

    /** @return array{sub: string, credential: string}|null */
    public function verify(?string $token): ?array
    {
        if ($token === null || strlen($token) > 2048
            || ! preg_match('/\A([A-Za-z0-9_-]+)\.([A-Za-z0-9_-]+)\.([A-Za-z0-9_-]+)\z/', $token, $parts)) {
            return null;
        }

        [, $header, $payload, $signature] = $parts;
        if ($header !== $this->header() || ! hash_equals($this->sign($header.'.'.$payload), $signature)) {
            return null;
        }

        $decoded = base64_decode(strtr($payload, '-_', '+/'), true);
        $claims = $decoded === false ? null : json_decode($decoded, true, 8);
        $now = Date::now()->getTimestamp();
        if (! is_array($claims)
            || ($claims['iss'] ?? null) !== config('jwt.issuer')
            || ($claims['aud'] ?? null) !== config('jwt.audience')
            || ! is_string($claims['sub'] ?? null) || $claims['sub'] === ''
            || ! is_string($claims['credential'] ?? null)
            || ! is_int($claims['iat'] ?? null) || $claims['iat'] > $now
            || ! is_int($claims['exp'] ?? null) || $claims['exp'] <= $now
            || $this->lifetime() !== $claims['exp'] - $claims['iat']) {
            return null;
        }

        return ['sub' => $claims['sub'], 'credential' => $claims['credential']];
    }

    public function credential(string $passwordHash): string
    {
        return $this->sign('credential:'.$passwordHash);
    }

    public function lifetime(): int
    {
        $lifetime = filter_var(config('jwt.ttl'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($lifetime === false) {
            throw new RuntimeException('JWT_TTL must be a positive integer in seconds.');
        }

        return $lifetime;
    }

    private function sign(string $message): string
    {
        [$hash, $minimumKeyBytes] = match (config('jwt.algorithm')) {
            'HS256' => ['sha256', 32],
            'HS384' => ['sha384', 48],
            'HS512' => ['sha512', 64],
            default => throw new RuntimeException('JWT_ALGORITHM must be HS256, HS384, or HS512.'),
        };

        $key = (string) config('jwt.secret');
        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7), true);
        }

        if ($key === false || strlen($key) < $minimumKeyBytes) {
            throw new RuntimeException("JWT_SECRET must contain at least {$minimumKeyBytes} bytes for the configured algorithm.");
        }

        $signingKey = hash_hmac($hash, 'calificaciones-api/jwt', $key, true);

        return $this->encode(hash_hmac($hash, $message, $signingKey, true));
    }

    private function header(): string
    {
        $type = config('jwt.type');
        if (! is_string($type) || trim($type) === '') {
            throw new RuntimeException('JWT_TYPE must be a non-empty string.');
        }

        return $this->encode(json_encode([
            'alg' => config('jwt.algorithm'),
            'typ' => $type,
        ], JSON_THROW_ON_ERROR));
    }

    private function encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
