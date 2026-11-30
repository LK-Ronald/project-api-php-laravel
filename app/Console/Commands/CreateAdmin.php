<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Application\Ports\Out\GetUserByEmailPort;
use App\Application\Ports\Out\SaveUserPort;
use App\Domain\Enums\UserRoleEnum;
use App\Domain\Enums\UserStatusEnum;
use App\Domain\Exceptions\UserAlreadyExistsException;
use App\Domain\Models\UserModel;
use App\Domain\ValueObjects\UserEmail;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Domain\ValueObjects\UserPassword;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use InvalidArgumentException;

final class CreateAdmin extends Command
{
    protected $signature = 'api:create-admin {id} {name} {email}';

    protected $description = 'Crea una cuenta administrativa activa desde la consola';

    public function handle(GetUserByEmailPort $lookup, SaveUserPort $users): int
    {
        $password = $this->secret('Contraseña del administrador');
        if (! is_string($password) || ! preg_match('/\A[^\x00]{8,72}\z/', trim($password))) {
            $this->error('La contraseña debe tener entre 8 y 72 bytes y no contener bytes nulos.');

            return self::FAILURE;
        }

        $id = $this->argument('id');
        $name = $this->argument('name');
        $address = $this->argument('email');

        if (mb_strlen($id) > 100 || mb_strlen($name) > 100 || mb_strlen($address) > 255 || str_contains($id, '/')) {
            $this->error('El identificador, nombre o correo tiene un formato inválido.');

            return self::FAILURE;
        }

        try {
            $email = new UserEmail($address);
            if ($lookup->getByEmail($email) !== null) {
                throw UserAlreadyExistsException::becauseEmailAlreadyExists($email->value());
            }

            $users->save(new UserModel(
                new UserId($id), new UserName($name), $email, UserPassword::fromPlainText($password),
                UserRoleEnum::ADMIN, UserStatusEnum::ACTIVE,
            ));
        } catch (UserAlreadyExistsException|UniqueConstraintViolationException) {
            $this->error('El identificador o correo ya está en uso.');

            return self::FAILURE;
        } catch (InvalidArgumentException $error) {
            $this->error($error->getMessage());

            return self::FAILURE;
        }

        $this->info('Cuenta administrativa creada.');

        return self::SUCCESS;
    }
}
