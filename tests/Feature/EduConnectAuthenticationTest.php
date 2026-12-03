<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DemoStudentSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class EduConnectAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_student_account_redirects_to_academic_panel(): void
    {
        $this->seed(DemoStudentSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'ana.clara@educonnect.com',
            'password' => 'clara123',
        ])
            ->assertRedirect(route('student.dashboard'));

        $student = User::where('email', 'ana.clara@educonnect.com')->firstOrFail();
        $this->assertAuthenticatedAs($student);
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertTrue($student->studentProfile()->where('registration_number', '3879822')->exists());

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Olá, Ana!')
            ->assertSee('3879822')
            ->assertSee('TDS2IN-B')
            ->assertSee('Ensino Médio - Técnico em Desenvolvimento de Sistemas')
            ->assertSee('2026')
            ->assertSee('2º Ano do Ensino Médio')
            ->assertSee('Integral')
            ->assertSee('95%')
            ->assertSee('5%')
            ->assertSee('Faltas por matéria e trimestre');
    }

    public function test_landing_and_authentication_pages_are_available_to_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('EduConnect')
            ->assertSee('Mais clareza para cuidar do que importa');

        $this->get(route('login'))->assertOk()->assertSee('Boas-vindas de volta');
        $this->get(route('register'))->assertOk()->assertSee('Crie sua conta');
        $this->get(route('password.request'))->assertOk()->assertSee('Esqueceu sua senha?');
    }

    public function test_a_visitor_can_register_an_account_and_is_signed_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ana Silva',
            'email' => 'Ana@Example.com',
            'password' => 'escola-segura-123',
            'password_confirmation' => 'escola-segura-123',
            'role' => UserRole::Administrator->value,
        ]);

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertTrue(Hash::check('escola-segura-123', $user->password));
    }

    public function test_a_visitor_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'educator@example.com',
            'password' => 'escola-segura-123',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'escola-segura-123',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate_a_visitor(): void
    {
        User::factory()->create([
            'email' => 'educator@example.com',
            'password' => 'escola-segura-123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'educator@example.com',
                'password' => 'incorreta',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_registered_user_can_request_a_password_reset_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => strtoupper($user->email)])
            ->assertRedirect()
            ->assertSessionHas('status', Password::RESET_LINK_SENT);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_a_valid_password_reset_link_updates_the_password(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => strtoupper($user->email),
            'password' => 'nova-senha-segura-123',
            'password_confirmation' => 'nova-senha-segura-123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', Password::PASSWORD_RESET);

        $this->assertTrue(Hash::check('nova-senha-segura-123', $user->fresh()->password));
    }

    public function test_login_redirects_each_role_to_its_own_dashboard(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->create([
                'email' => "{$role->value}@example.com",
                'password' => 'escola-segura-123',
                'role' => $role,
            ]);

            $this->post(route('login.store'), [
                'email' => strtoupper($user->email),
                'password' => 'escola-segura-123',
            ])->assertRedirect(route($role->dashboardRoute()));

            $this->post(route('logout'));
        }
    }

    public function test_private_dashboards_require_authentication_and_the_matching_role(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('teacher.dashboard'))->assertRedirect(route('login'));
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));

        $student = User::factory()->create(['role' => UserRole::Student]);
        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk();
        $this->get(route('teacher.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('admin.teachers.store'), [
            'name' => 'Professor',
            'email' => 'professor@example.com',
        ])->assertForbidden();

        $teacher = User::factory()->create(['role' => UserRole::Teacher]);
        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.teachers.create'))->assertForbidden();

        $administrator = User::factory()->create(['role' => UserRole::Administrator]);
        $this->actingAs($administrator)
            ->get(route('admin.dashboard'))
            ->assertOk();
        $this->get(route('admin.teachers.create'))->assertOk();
        $this->get(route('teacher.dashboard'))->assertForbidden();
        $this->get(route('student.dashboard'))->assertForbidden();
    }

    public function test_only_an_administrator_can_create_a_teacher_account(): void
    {
        Notification::fake();
        $administrator = User::factory()->create(['role' => UserRole::Administrator]);

        $this->actingAs($administrator)
            ->post(route('admin.teachers.store'), [
                'name' => 'Professora Maria',
                'email' => 'Maria@Example.com',
                'role' => UserRole::Administrator->value,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $teacher = User::where('email', 'maria@example.com')->firstOrFail();

        $this->assertSame(UserRole::Teacher, $teacher->role);
        $this->assertNotSame('password', $teacher->password);
        Notification::assertSentTo($teacher, ResetPassword::class);
    }

    public function test_the_initial_administrator_is_created_with_a_hidden_confirmed_password(): void
    {
        $password = 'Admin!SenhaSegura123';

        $this->artisan('educonnect:create-admin')
            ->expectsQuestion('Nome completo do administrador', 'Admin EduConnect')
            ->expectsQuestion('E-mail do administrador', 'admin@example.com')
            ->expectsQuestion('Senha (mínimo de 12 caracteres, incluindo maiúscula, minúscula, número e símbolo)', $password)
            ->expectsQuestion('Confirme a senha', $password)
            ->assertExitCode(0);

        $administrator = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame(UserRole::Administrator, $administrator->role);
        $this->assertTrue(Hash::check($password, $administrator->password));

        $this->artisan('educonnect:create-admin')->assertExitCode(1);
        $this->assertSame(1, User::where('role', UserRole::Administrator->value)->count());
    }

    public function test_the_initial_administrator_command_rejects_weak_passwords(): void
    {
        $this->artisan('educonnect:create-admin')
            ->expectsQuestion('Nome completo do administrador', 'Admin EduConnect')
            ->expectsQuestion('E-mail do administrador', 'admin@example.com')
            ->expectsQuestion('Senha (mínimo de 12 caracteres, incluindo maiúscula, minúscula, número e símbolo)', 'senha-fraca')
            ->expectsQuestion('Confirme a senha', 'senha-fraca')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }
}
