<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Application\Ports\In\GetAllUsersUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

final class ApiTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'test-password-934';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'jwt.secret' => 'base64:'.base64_encode(random_bytes(32)),
            'jwt.ttl' => 900,
            'jwt.algorithm' => 'HS256',
            'jwt.type' => 'JWT',
        ]);
    }

    public function test_guest_cannot_access_protected_user_or_calificacion_routes(): void
    {
        $this->getJson('/api/v1/users')->assertUnauthorized();
        $this->getJson('/api/v1/users/member')->assertUnauthorized();
        $this->patchJson('/api/v1/users/member')->assertUnauthorized();
        $this->deleteJson('/api/v1/users/member')->assertUnauthorized();
        $this->getJson('/api/v1/calificaciones')->assertUnauthorized();
        $this->getJson('/api/v1/calificaciones/12')->assertUnauthorized();
        $this->postJson('/api/v1/calificaciones')->assertUnauthorized();
        $this->putJson('/api/v1/calificaciones/12')->assertUnauthorized();
        $this->deleteJson('/api/v1/calificaciones/12')->assertUnauthorized();
        $this->assertDatabaseEmpty('users');
    }

    public function test_guest_can_register_a_member_account_in_an_empty_database(): void
    {
        $this->assertDatabaseEmpty('users');

        $id = $this->postJson('/api/v1/users', $this->memberData() + ['role' => 'ADMIN', 'status' => 'ACTIVE'])
            ->assertCreated()
            ->assertJsonPath('data.role', 'MEMBER')
            ->assertJsonPath('data.status', 'PENDING')
            ->assertJsonMissingPath('data.password')
            ->json('data.id');

        $this->assertTrue(Str::isUuid($id, 4));
        $this->assertDatabaseHas('users', ['id' => $id, 'role' => 'MEMBER', 'status' => 'PENDING']);
        $this->postJson('/api/v1/users', $this->memberData())->assertConflict();
    }

    public function test_admin_activates_changes_role_and_deletes_account(): void
    {
        $adminToken = $this->adminToken();
        $id = $this->postJson('/api/v1/users', $this->memberData(), $this->bearer($adminToken))
            ->assertCreated()
            ->assertJsonPath('data.role', 'MEMBER')
            ->assertJsonPath('data.status', 'PENDING')
            ->assertJsonMissingPath('data.password')
            ->json('data.id');

        $this->postJson('/api/v1/users', $this->memberData(), $this->bearer($adminToken))->assertConflict();
        $this->postJson('/api/v1/login', ['email' => 'member@example.test', 'password' => self::PASSWORD])->assertUnauthorized();

        $this->patchJson('/api/v1/users/'.$id, ['status' => 'ACTIVE', 'role' => 'REVIEWER'], $this->bearer($adminToken))
            ->assertOk()->assertJsonPath('data.role', 'REVIEWER')->assertJsonPath('data.status', 'ACTIVE');
        $memberToken = $this->login('member@example.test');
        $this->getJson('/api/v1/users/'.$id, $this->bearer($memberToken))->assertOk()->assertJsonMissingPath('data.password');
        $this->getJson('/api/v1/users', $this->bearer($adminToken))->assertOk()->assertJsonCount(2, 'data');
        $this->deleteJson('/api/v1/users/'.$id, [], $this->bearer($adminToken))->assertNoContent();
        $this->assertDatabaseMissing('users', ['id' => $id]);
        $this->getJson('/api/v1/users', $this->bearer($memberToken))->assertUnauthorized();
    }

    #[TestWith(['MEMBER'])]
    #[TestWith(['REVIEWER'])]
    public function test_regular_users_cannot_change_role_status_or_delete_accounts(string $role): void
    {
        ['id' => $id, 'token' => $token] = $this->activeMember($role);
        $headers = $this->bearer($token);

        $this->patchJson('/api/v1/users/'.$id, ['role' => 'ADMIN'], $headers)->assertForbidden();
        $this->patchJson('/api/v1/users/'.$id, ['status' => 'ACTIVE'], $headers)->assertForbidden();
        $this->patchJson('/api/v1/users/admin', ['password' => self::PASSWORD], $headers)->assertForbidden();
        $this->deleteJson('/api/v1/users/admin', [], $headers)->assertForbidden();
        $this->patchJson('/api/v1/users/'.$id, ['name' => 'Nombre actualizado'], $headers)
            ->assertOk()->assertJsonPath('data.role', $role);
        $this->assertDatabaseHas('users', ['id' => $id, 'role' => $role, 'name' => 'Nombre actualizado']);
    }

    public function test_password_change_invalidates_existing_token(): void
    {
        ['id' => $id, 'token' => $token] = $this->activeMember();
        $this->patchJson('/api/v1/users/'.$id, ['password' => 'another-password-834'], $this->bearer($token))->assertOk();
        $this->getJson('/api/v1/users', $this->bearer($token))->assertUnauthorized();
    }

    public function test_api_rejects_invalid_expired_and_blocked_tokens(): void
    {
        $adminToken = $this->adminToken();
        ['id' => $id, 'token' => $memberToken] = $this->activeMember(adminToken: $adminToken);
        $this->getJson('/api/v1/calificaciones', $this->bearer($memberToken.'a'))->assertUnauthorized();
        $this->travel(15)->minutes();
        $this->getJson('/api/v1/calificaciones', $this->bearer($memberToken))->assertUnauthorized();
        $this->travelBack();

        $this->patchJson('/api/v1/users/'.$id, ['status' => 'BLOCKED'], $this->bearer($adminToken))->assertOk();
        $this->getJson('/api/v1/calificaciones', $this->bearer($memberToken))->assertUnauthorized();
    }

    public function test_login_rejects_incorrect_credentials_and_limits_retries(): void
    {
        $this->adminToken();
        for ($attempt = 0; $attempt < 4; $attempt++) {
            $this->postJson('/api/v1/login', ['email' => 'admin@example.test', 'password' => 'incorrect'])
                ->assertUnauthorized();
        }
        $this->postJson('/api/v1/login', ['email' => 'admin@example.test', 'password' => self::PASSWORD])
            ->assertTooManyRequests();
    }

    public function test_login_requires_credentials_in_request_body(): void
    {
        $this->postJson('/api/v1/login?email=admin%40example.test&password=test-password-934')
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_authenticated_member_can_manage_calificaciones(): void
    {
        $headers = $this->bearer($this->activeMember()['token']);
        $grade = $this->gradeData();

        $this->postJson('/api/v1/calificaciones', array_replace($grade, ['nota' => 5.1]), $headers)
            ->assertUnprocessable()->assertJsonValidationErrors('nota');
        $this->postJson('/api/v1/calificaciones', $grade, $headers)->assertCreated()->assertJsonPath('data.nota', 4.25);
        $this->postJson('/api/v1/calificaciones', $grade, $headers)->assertConflict();
        $this->getJson('/api/v1/calificaciones', $headers)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/calificaciones/12', $headers)->assertOk()->assertJsonPath('data.id', 12);
        $this->putJson('/api/v1/calificaciones/12', array_replace($grade, ['nota' => 4.75]), $headers)
            ->assertOk()->assertJsonPath('data.nota', 4.75);
        $this->assertDatabaseHas('calificaciones', ['id' => 12, 'nota' => 4.75]);
        $this->patchJson('/api/v1/calificaciones/12', array_replace($grade, ['nota' => 3.25]), $headers)
            ->assertOk()->assertJsonPath('data.nota', 3.25);
        $this->assertDatabaseHas('calificaciones', ['id' => 12, 'nota' => 3.25]);
        $this->deleteJson('/api/v1/calificaciones/12', [], $headers)->assertNoContent();
        $this->assertDatabaseMissing('calificaciones', ['id' => 12]);
        $this->getJson('/api/v1/calificaciones/12', $headers)->assertNotFound();
    }

    public function test_health_endpoints_require_authentication_and_support_head(): void
    {
        $headers = $this->bearer($this->adminToken());

        foreach (['/api/health', '/api/v1/health'] as $path) {
            $this->getJson($path)->assertUnauthorized()->assertHeader('WWW-Authenticate', 'Bearer');
            $this->getJson($path, $headers)->assertOk()->assertExactJson(['status' => 'ok']);
            $this->call('HEAD', $path, server: ['HTTP_AUTHORIZATION' => $headers['Authorization']])
                ->assertOk()->assertContent('');
        }
    }

    public function test_user_writes_validate_input_and_check_unique_email(): void
    {
        $headers = $this->bearer($this->adminToken());
        $this->postJson('/api/v1/users')
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password'])
            ->assertJsonMissingPath('errors.id');
        $id = $this->postJson('/api/v1/users', $this->memberData(), $headers)->assertCreated()->json('data.id');
        $this->postJson('/api/v1/users', $this->memberData(), $headers)
            ->assertConflict()->assertExactJson(['message' => 'El registro ya existe.']);
        $this->putJson('/api/v1/users/'.$id, ['status' => 'UNKNOWN', 'role' => 'UNKNOWN', 'password' => 'short'], $headers)
            ->assertUnprocessable()->assertJsonValidationErrors(['status', 'role', 'password']);
        $this->putJson('/api/v1/users/'.$id, ['email' => 'admin@example.test'], $headers)
            ->assertConflict()->assertExactJson(['message' => 'El registro ya existe.']);
        $this->putJson('/api/v1/users/'.$id, ['email' => 'updated@example.test'], $headers)
            ->assertOk()->assertJsonPath('data.email', 'updated@example.test');
        $this->assertDatabaseHas('users', ['id' => $id, 'email' => 'updated@example.test', 'role' => 'MEMBER']);
    }

    public function test_guest_registration_ignores_a_supplied_id(): void
    {
        $suppliedId = (string) Str::uuid();
        $id = $this->postJson('/api/v1/users', $this->memberData() + ['id' => $suppliedId])
            ->assertCreated()->json('data.id');

        $this->assertTrue(Str::isUuid($id, 4));
        $this->assertNotSame($suppliedId, $id);
        $this->assertDatabaseHas('users', ['id' => $id]);
        $this->assertDatabaseMissing('users', ['id' => $suppliedId]);
    }

    public function test_missing_users_and_calificaciones_return_404(): void
    {
        $headers = $this->bearer($this->adminToken());
        $this->getJson('/api/v1/users/missing', $headers)->assertNotFound()->assertJsonStructure(['message']);
        $this->patchJson('/api/v1/users/missing', ['name' => 'Cuenta faltante'], $headers)
            ->assertNotFound()->assertExactJson(['message' => 'Registro no encontrado.']);
        $this->deleteJson('/api/v1/users/missing', [], $headers)->assertNotFound()->assertJsonStructure(['message']);
        $this->patchJson('/api/v1/calificaciones/12', $this->gradeData(), $headers)->assertNotFound();
        $this->deleteJson('/api/v1/calificaciones/12', [], $headers)->assertNotFound();
        $this->getJson('/api/v1/calificaciones/no-numerica', $headers)->assertNotFound();
    }

    public function test_calificacion_writes_reject_missing_and_invalid_fields(): void
    {
        $headers = $this->bearer($this->adminToken());
        $this->postJson('/api/v1/calificaciones', [], $headers)
            ->assertUnprocessable()->assertJsonValidationErrors(array_keys($this->gradeData()));
        $this->patchJson('/api/v1/calificaciones/12', ['nota' => 4.125], $headers)
            ->assertUnprocessable()->assertJsonValidationErrors(['nota', 'estudiante']);
        $this->assertDatabaseEmpty('calificaciones');
    }

    public function test_unsupported_api_method_returns_405_and_allow_header_in_debug_mode(): void
    {
        config(['app.debug' => true]);

        $this->getJson('/api/v1/login')
            ->assertStatus(405)
            ->assertHeader('Allow', 'POST')
            ->assertExactJson(['message' => 'Método HTTP no permitido.']);
    }

    public function test_read_endpoints_support_head_requests(): void
    {
        $headers = $this->bearer($this->adminToken());
        $this->postJson('/api/v1/calificaciones', $this->gradeData(), $headers)->assertCreated();

        foreach (['users', 'users/admin', 'calificaciones', 'calificaciones/12'] as $path) {
            $this->call('HEAD', '/api/v1/'.$path, server: ['HTTP_AUTHORIZATION' => $headers['Authorization']])
                ->assertOk()->assertContent('');
        }

        $this->call('HEAD', '/api/v1/docs')->assertOk()->assertContent('');
        $this->call('HEAD', '/api/v1/docs/openapi.json')->assertOk();
    }

    public function test_unexpected_api_error_does_not_disclose_internal_details(): void
    {
        config(['app.debug' => true]);
        $headers = $this->bearer($this->adminToken());
        $this->mock(GetAllUsersUseCase::class)->shouldReceive('execute')->once()
            ->andThrow(new RuntimeException('Internal test failure'));

        $this->getJson('/api/v1/users', $headers)
            ->assertInternalServerError()->assertExactJson(['message' => 'Error interno del servidor.']);
    }

    public function test_swagger_and_openapi_are_served(): void
    {
        $this->get('/api/v1/docs')->assertOk()->assertSee('SwaggerUIBundle')->assertSee('/api/v1/docs/openapi.json');
        $response = $this->get('/api/v1/docs/openapi.json')->assertOk();
        $specification = json_decode(file_get_contents($response->baseResponse->getFile()->getPathname()), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('/api/v1', $specification['servers'][0]['url']);
        $this->assertSame('bearer', $specification['components']['securitySchemes']['bearerAuth']['scheme']);
        $this->assertSame([], $specification['paths']['/login']['post']['security']);
        $this->assertSame([], $specification['paths']['/users']['post']['security']);
    }

    #[TestWith(['/api/docs/'])]
    #[TestWith(['/api/v1/ruta-inexistente'])]
    public function test_unknown_api_routes_return_a_clean_404_in_debug_mode(string $path): void
    {
        config(['app.debug' => true]);

        $this->get($path)
            ->assertNotFound()
            ->assertExactJson(['message' => 'Ruta de la API no encontrada.']);
    }

    public function test_jwt_uses_configured_lifetime_and_independent_secret(): void
    {
        $this->adminToken();
        config(['jwt.ttl' => 60]);
        $token = $this->login('admin@example.test', 60);

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->getJson('/api/v1/health', $this->bearer($token))->assertOk();

        $this->travel(60)->seconds();
        $this->getJson('/api/v1/health', $this->bearer($token))->assertUnauthorized();
        $this->travelBack();

        config(['jwt.secret' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->getJson('/api/v1/health', $this->bearer($token))->assertUnauthorized();
    }

    public function test_jwt_uses_configured_algorithm_and_type(): void
    {
        config([
            'jwt.algorithm' => 'HS512',
            'jwt.type' => 'app+jwt',
            'jwt.secret' => 'base64:'.base64_encode(random_bytes(64)),
        ]);
        $token = $this->adminToken();
        [$header, , $signature] = explode('.', $token);

        $this->assertSame(['alg' => 'HS512', 'typ' => 'app+jwt'], json_decode(base64_decode(strtr($header, '-_', '+/')), true));
        $this->assertSame(64, strlen(base64_decode(strtr($signature, '-_', '+/'))));
        $this->getJson('/api/v1/health', $this->bearer($token))->assertOk();

        config(['jwt.algorithm' => 'HS256']);
        $this->getJson('/api/v1/health', $this->bearer($token))->assertUnauthorized();

        config(['jwt.algorithm' => 'HS512', 'jwt.type' => 'JWT']);
        $this->getJson('/api/v1/health', $this->bearer($token))->assertUnauthorized();
    }

    private function adminToken(): string
    {
        $this->artisan('api:create-admin', ['id' => 'admin', 'name' => 'Admin Test', 'email' => 'admin@example.test'])
            ->expectsQuestion('Contraseña del administrador', self::PASSWORD)->assertSuccessful();

        return $this->login('admin@example.test');
    }

    /** @return array{id: string, token: string} */
    private function activeMember(string $role = 'MEMBER', ?string $adminToken = null): array
    {
        $headers = $this->bearer($adminToken ?? $this->adminToken());
        $id = $this->postJson('/api/v1/users', $this->memberData())->assertCreated()->json('data.id');
        $this->patchJson('/api/v1/users/'.$id, ['role' => $role, 'status' => 'ACTIVE'], $headers)->assertOk();

        return ['id' => $id, 'token' => $this->login('member@example.test')];
    }

    private function login(string $email, int $lifetime = 900): string
    {
        return $this->postJson('/api/v1/login', ['email' => $email, 'password' => self::PASSWORD])
            ->assertOk()->assertJsonPath('expires_in', $lifetime)->json('access_token');
    }

    /** @return array{Authorization: string} */
    private function bearer(string $token): array
    {
        return ['Authorization' => 'Bearer '.$token];
    }

    /** @return array{name: string, email: string, password: string} */
    private function memberData(): array
    {
        return ['name' => 'Member Test', 'email' => 'member@example.test', 'password' => self::PASSWORD];
    }

    /** @return array<string, int|float|string> */
    private function gradeData(): array
    {
        return [
            'id' => 12,
            'estudiante' => 'Estudiante de prueba',
            'docente' => 'Docente de prueba',
            'asignatura' => 'Programación',
            'carrera' => 'Ingeniería',
            'universidad' => 'Universidad de prueba',
            'periodo' => '2026-2',
            'actividadEvaluada' => 'Proyecto final',
            'nota' => 4.25,
        ];
    }
}
