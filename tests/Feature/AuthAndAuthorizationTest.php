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
        $this->get('/students/data')->assertRedirect(route('login'));
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/search')->assertRedirect(route('login'));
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

    public function test_students_are_shared_and_loaded_via_paginated_data_endpoint(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        for ($i = 1; $i <= 12; $i++) {
            $bob->students()->create([
                'name' => "Student {$i}",
                'email' => "student{$i}@example.com",
                'phone' => '2222222222',
            ]);
        }

        // Initial index view loads without rendering student rows in Blade
        $this->actingAs($alice)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body')
            ->assertDontSee('Student 1');

        // Page 1 returns 10 students and last_page = 2
        $this->actingAs($alice)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        // Page 2 returns remaining 2 students
        $this->actingAs($alice)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');

        // Search filters students
        $this->actingAs($alice)
            ->getJson(route('students.data', ['search' => 'Student 12', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'Student 12']);

        $firstStudent = $bob->students()->firstOrFail();

        $this->actingAs($alice)
            ->get(route('students.show', $firstStudent))
            ->assertOk()
            ->assertSee($firstStudent->name);

        $this->actingAs($alice)
            ->get(route('students.edit', $firstStudent))
            ->assertOk();

        $this->actingAs($alice)
            ->delete(route('students.destroy', $firstStudent))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $firstStudent->id]);
    }

    public function test_course_search_respects_owner_isolation_and_admin_access(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $alice->courses()->create([
            'name' => 'Laravel Fundamentals',
            'duration' => 4,
            'fee' => 100.00,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $bobCourse = $bob->courses()->create([
            'name' => 'Laravel Advanced',
            'duration' => 6,
            'fee' => 200.00,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        // Alice only sees her own matching course on /courses/search
        $this->actingAs($alice)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);

        // Admin sees all matching courses on /courses/search
        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonFragment(['name' => 'Laravel Advanced']);

        // Alice gets 403 for Bob's course
        $this->actingAs($alice)
            ->get(route('courses.show', $bobCourse))
            ->assertForbidden();

        $this->actingAs($alice)
            ->get(route('courses.edit', $bobCourse))
            ->assertForbidden();

        $this->actingAs($alice)
            ->delete(route('courses.destroy', $bobCourse))
            ->assertForbidden();
    }

    public function test_ajax_delete_modal_works_for_courses_and_students(): void
    {
        $user = User::factory()->create();

        $course = $user->courses()->create([
            'name' => 'Laravel RIA',
            'duration' => 4,
            'fee' => 120.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('courses.delete', $course))
            ->assertOk()
            ->assertSee('Laravel RIA');

        $this->actingAs($user)
            ->delete(route('courses.destroy', $course), [], [
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ])
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);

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
            ->delete(route('students.destroy', $student), [], [
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ])
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
