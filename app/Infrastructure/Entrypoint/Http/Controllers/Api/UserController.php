<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoint\Http\Controllers\Api;

use App\Application\Ports\In\CreateUserUseCase;
use App\Application\Ports\In\DeleteUserUseCase;
use App\Application\Ports\In\GetAllUsersUseCase;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\In\UpdateUserUseCase;
use App\Application\Services\Dto\Commands\CreateUserCommand;
use App\Application\Services\Dto\Commands\DeleteUserCommand;
use App\Application\Services\Dto\Commands\UpdateUserCommand;
use App\Application\Services\Dto\Queries\GetAllUsersQuery;
use App\Application\Services\Dto\Queries\GetUserByIdQuery;
use App\Domain\Enums\UserRoleEnum;
use App\Domain\Enums\UserStatusEnum;
use App\Infrastructure\Adapters\Persistence\Models\UserEloquentModel;
use App\Infrastructure\Entrypoint\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

final class UserController
{
    public function index(GetAllUsersUseCase $users): AnonymousResourceCollection
    {
        return UserResource::collection($users->execute(new GetAllUsersQuery));
    }

    public function show(string $user, GetUserByIdUseCase $users): UserResource
    {
        return new UserResource($users->execute(new GetUserByIdQuery($user)));
    }

    public function store(Request $request, CreateUserUseCase $users): JsonResponse
    {
        $data = Validator::make($request->post(), [
            'id' => ['required', 'string', 'max:100', 'not_regex:~[/\x00]~'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'regex:/\A[^\x00]{8,72}\z/'],
        ])->validate();

        $created = $users->execute(new CreateUserCommand(
            $data['id'], $data['name'], $data['email'], $data['password'], UserRoleEnum::MEMBER,
        ));

        return (new UserResource($created))->response()->setStatusCode(201);
    }

    public function update(Request $request, string $user, UpdateUserUseCase $users): UserResource
    {
        $actor = $request->user();
        $isAdmin = $actor->role === UserRoleEnum::ADMIN;
        abort_unless($isAdmin || $actor->id === $user, 403, 'No tienes permiso para editar este usuario.');
        $body = $request->post();
        abort_if(! $isAdmin && (array_key_exists('role', $body) || array_key_exists('status', $body)), 403,
            'Solo un administrador puede cambiar el rol o el estado.');

        $data = Validator::make($body, [
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255'],
            'password' => ['sometimes', 'required', 'string', 'regex:/\A[^\x00]{8,72}\z/'],
            'role' => ['sometimes', 'required', Rule::in(UserRoleEnum::values())],
            'status' => ['sometimes', 'required', Rule::in(UserStatusEnum::values())],
        ])->validate();

        return DB::transaction(function () use ($user, $data, $users): UserResource {
            $current = UserEloquentModel::query()->lockForUpdate()->findOrFail($user);

            return new UserResource($users->execute(new UpdateUserCommand(
                $user,
                $data['name'] ?? $current->name,
                $data['email'] ?? $current->email,
                $data['password'] ?? '',
                $data['role'] ?? $current->role,
                $data['status'] ?? $current->status,
            )));
        });
    }

    public function destroy(Request $request, string $user, DeleteUserUseCase $users): Response
    {
        abort_unless($request->user()->role === UserRoleEnum::ADMIN, 403, 'Solo un administrador puede eliminar usuarios.');

        $users->execute(new DeleteUserCommand($user));

        return response()->noContent();
    }
}
