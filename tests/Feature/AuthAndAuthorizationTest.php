<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        $this->assertTrue(Hash::check('password123', $user->password));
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

    public function test_admin_seeder_creates_admin_user(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    public function test_students_are_shared_by_all_authenticated_users(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $bobStudent = $bob->students()->create([
            'name' => 'Bob Student',
            'email' => 'bob.student@example.com',
            'phone' => '2222222222',
        ]);

        $this->actingAs($alice)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Bob Student');

        $this->actingAs($alice)
            ->get(route('students.show', $bobStudent))
            ->assertOk()
            ->assertSee('Bob Student');

        $this->actingAs($alice)
            ->get(route('students.edit', $bobStudent))
            ->assertOk();

        $this->actingAs($alice)
            ->delete(route('students.destroy', $bobStudent))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $bobStudent->id]);
    }

    public function test_user_only_sees_own_courses_and_gets_403_for_others(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $aliceCourse = $alice->courses()->create([
            'name' => 'Alice Course',
            'description' => 'Owned by Alice',
            'duration' => 4,
            'fee' => 100.00,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $bobCourse = $bob->courses()->create([
            'name' => 'Bob Course',
            'description' => 'Owned by Bob',
            'duration' => 6,
            'fee' => 200.00,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($alice)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Alice Course')
            ->assertDontSee('Bob Course');

        $this->actingAs($alice)
            ->get(route('courses.show', $bobCourse))
            ->assertForbidden();

        $this->actingAs($alice)
            ->get(route('courses.edit', $bobCourse))
            ->assertForbidden();

        $this->actingAs($alice)
            ->get(route('courses.delete', $bobCourse))
            ->assertForbidden();

        $this->actingAs($alice)
            ->delete(route('courses.destroy', $bobCourse))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $bobCourse->id]);
        $this->assertDatabaseHas('courses', ['id' => $aliceCourse->id]);
    }

    public function test_admin_can_view_and_manage_all_courses_and_students(): void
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
            ->get(route('courses.edit', $course))
            ->assertOk();

        $this->actingAs($admin)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);

        $this->actingAs($admin)
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_ajax_delete_modal_and_search_work_for_courses_and_students(): void
    {
        $user = User::factory()->create();

        $courseA = $user->courses()->create([
            'name' => 'Laravel RIA',
            'duration' => 4,
            'fee' => 120.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $courseB = $user->courses()->create([
            'name' => 'Database Systems',
            'duration' => 8,
            'fee' => 250.00,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('courses.delete', $courseA))
            ->assertOk()
            ->assertSee('Laravel RIA');

        $this->actingAs($user)
            ->getJson(route('courses.index', ['search' => 'Laravel']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel RIA'])
            ->assertJsonMissing(['name' => 'Database Systems']);

        $this->actingAs($user)
            ->delete(route('courses.destroy', $courseA), [], [
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ])
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $courseA->id]);
        $this->assertDatabaseHas('courses', ['id' => $courseB->id]);

        $student = $user->students()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '5555555555',
        ]);

        $this->actingAs($user)
            ->get(route('students.delete', $student))
            ->assertOk()
            ->assertSee('Jane Doe');

        $this->actingAs($user)
            ->getJson(route('students.index', ['search' => 'Jane']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['name' => 'Jane Doe']);

        $this->actingAs($user)
            ->delete(route('students.destroy', $student), [], [
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ])
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
