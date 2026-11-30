<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Middleware;

use App\Domain\Enums\UserStatusEnum;
use App\Infrastructure\Adapters\Auth\JwtTokens;
use App\Infrastructure\Adapters\Persistence\Models\UserEloquentModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AuthenticateJwt
{
    public function __construct(private readonly JwtTokens $tokens) {}

    public function handle(Request $request, Closure $next): Response
    {
        $claims = $this->tokens->verify($request->bearerToken());
        $user = $claims === null ? null : UserEloquentModel::query()->find($claims['sub']);

        if ($user === null || $user->status !== UserStatusEnum::ACTIVE
            || ! hash_equals($this->tokens->credential($user->password), $claims['credential'])) {
            return response()->json(['message' => 'Se requiere un token Bearer válido.'], 401, [
                'WWW-Authenticate' => 'Bearer',
            ]);
        }

        $request->setUserResolver(static fn (): UserEloquentModel => $user);

        return $next($request);
    }
}
