<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/courses')->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_cannot_mass_assign_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_can_login_with_remember_me_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertAuthenticatedAs($user);
        $response->assertCookie(Auth::getRecallerName());

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_only_sees_own_students_and_is_redirected_with_error_for_others(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $aliceStudent = $alice->students()->create([
            'name' => 'Alice Student',
            'email' => 'alice.student@example.com',
            'phone' => '1111111111',
        ]);

        $bobStudent = $bob->students()->create([
            'name' => 'Bob Student',
            'email' => 'bob.student@example.com',
            'phone' => '2222222222',
        ]);

        $this->actingAs($alice)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Alice Student')
            ->assertDontSee('Bob Student');

        $this->actingAs($alice)
            ->get(route('students.show', $bobStudent))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('error');

        $this->actingAs($alice)
            ->get(route('students.edit', $bobStudent))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('error');

        $this->actingAs($alice)
            ->delete(route('students.destroy', $bobStudent))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('students', ['id' => $bobStudent->id]);
        $this->assertDatabaseHas('students', ['id' => $aliceStudent->id]);
    }

    public function test_admin_can_view_and_manage_all_students_and_courses(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $user = User::factory()->create();

        $student = $user->students()->create([
            'name' => 'User Student',
            'email' => 'user.student@example.com',
            'phone' => '3333333333',
        ]);

        $course = $user->courses()->create([
            'name' => 'Laravel Auth',
            'description' => 'Gates and auth',
            'duration' => 4,
            'fee' => 100.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('User Student');

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Laravel Auth');

        $this->actingAs($admin)
            ->get(route('students.edit', $student))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('courses.edit', $course))
            ->assertOk();

        $this->actingAs($admin)
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
