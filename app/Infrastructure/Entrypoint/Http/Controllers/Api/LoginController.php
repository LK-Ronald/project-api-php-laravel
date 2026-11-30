<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Controllers\Api;

use App\Application\Ports\In\LoginUseCase;
use App\Application\Services\Dto\Commands\LoginCommand;
use App\Infrastructure\Adapters\Auth\JwtTokens;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

final class LoginController
{
    public function __invoke(Request $request, LoginUseCase $login, JwtTokens $tokens): JsonResponse
    {
        $data = Validator::make($request->post(), [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'regex:/\A[^\x00]{1,72}\z/'],
        ])->validate();

        $user = $login->execute(new LoginCommand($data['email'], $data['password']));

        return response()->json([
            'access_token' => $tokens->issue($user),
            'token_type' => 'Bearer',
            'expires_in' => $tokens->lifetime(),
        ], headers: ['Cache-Control' => 'no-store']);
    }
}
