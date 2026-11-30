<?php

namespace App\Providers;

use App\Application\Ports\In\CreateCalificacionUseCase;
use App\Application\Ports\In\CreateUserUseCase;
use App\Application\Ports\In\DeleteCalificacionUseCase;
use App\Application\Ports\In\DeleteUserUseCase;
use App\Application\Ports\In\GetAllCalificacionesUseCase;
use App\Application\Ports\In\GetAllUsersUseCase;
use App\Application\Ports\In\GetCalificacionByIdUseCase;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\In\LoginUseCase;
use App\Application\Ports\In\UpdateCalificacionUseCase;
use App\Application\Ports\In\UpdateUserUseCase;
use App\Application\Ports\Out\DeleteCalificacionPort;
use App\Application\Ports\Out\DeleteUserPort;
use App\Application\Ports\Out\GetAllCalificacionPort;
use App\Application\Ports\Out\GetAllUsersPort;
use App\Application\Ports\Out\GetCalificacionByIdPort;
use App\Application\Ports\Out\GetUserByEmailPort;
use App\Application\Ports\Out\GetUserByIdPort;
use App\Application\Ports\Out\SaveCalificacionPort;
use App\Application\Ports\Out\SaveUserPort;
use App\Application\Ports\Out\UpdateCalificacionPort;
use App\Application\Ports\Out\UpdateUserPort;
use App\Application\Services\CreateCalificacionService;
use App\Application\Services\CreateUserService;
use App\Application\Services\DeleteCalificacionService;
use App\Application\Services\DeleteUserService;
use App\Application\Services\GetAllCalificacionesService;
use App\Application\Services\GetAllUsersService;
use App\Application\Services\GetCalificacionByIdService;
use App\Application\Services\GetUserByIdService;
use App\Application\Services\LoginService;
use App\Application\Services\UpdateCalificacionService;
use App\Application\Services\UpdateUserService;
use App\Infrastructure\Adapters\Persistence\Repositories\CalificacionEloquentRepository;
use App\Infrastructure\Adapters\Persistence\Repositories\UserEloquentRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        LoginUseCase::class => LoginService::class,
        CreateUserUseCase::class => CreateUserService::class,
        GetUserByIdUseCase::class => GetUserByIdService::class,
        GetAllUsersUseCase::class => GetAllUsersService::class,
        UpdateUserUseCase::class => UpdateUserService::class,
        DeleteUserUseCase::class => DeleteUserService::class,
        CreateCalificacionUseCase::class => CreateCalificacionService::class,
        GetCalificacionByIdUseCase::class => GetCalificacionByIdService::class,
        GetAllCalificacionesUseCase::class => GetAllCalificacionesService::class,
        UpdateCalificacionUseCase::class => UpdateCalificacionService::class,
        DeleteCalificacionUseCase::class => DeleteCalificacionService::class,
        SaveUserPort::class => UserEloquentRepository::class,
        UpdateUserPort::class => UserEloquentRepository::class,
        DeleteUserPort::class => UserEloquentRepository::class,
        GetUserByIdPort::class => UserEloquentRepository::class,
        GetUserByEmailPort::class => UserEloquentRepository::class,
        GetAllUsersPort::class => UserEloquentRepository::class,
        SaveCalificacionPort::class => CalificacionEloquentRepository::class,
        UpdateCalificacionPort::class => CalificacionEloquentRepository::class,
        DeleteCalificacionPort::class => CalificacionEloquentRepository::class,
        GetCalificacionByIdPort::class => CalificacionEloquentRepository::class,
        GetAllCalificacionPort::class => CalificacionEloquentRepository::class,
    ];

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): array {
            $input = $request->post('email');
            $email = is_string($input) ? mb_strtolower(substr($input, 0, 255)) : '';

            return [
                Limit::perMinute(30)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('account:'.hash('sha256', $email.'|'.$request->ip())),
            ];
        });
    }
}
