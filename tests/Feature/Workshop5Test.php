<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('normal users only search their own courses', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $other = User::factory()->create(['role' => 'user']);

    Course::create([
        'name' => 'Laravel Basics',
        'duration' => 8,
        'fee' => 1000,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);
    Course::create([
        'name' => 'Laravel Advanced',
        'duration' => 10,
        'fee' => 2000,
        'difficulty' => 'Hard',
        'is_active' => true,
        'user_id' => $other->id,
    ]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Basics']);
});

test('admins can search courses from every user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'user']);

    Course::create([
        'name' => 'Laravel Basics',
        'duration' => 8,
        'fee' => 1000,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $owner->id,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Laravel Basics']);
});

test('student index loads without returning students', function () {
    $user = User::factory()->create(['role' => 'admin']);
    Student::create([
        'name' => 'John Student',
        'email' => 'john@example.com',
        'phone' => '9800000000',
    ]);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('student-table-body', false)
        ->assertDontSee('John Student');
});

test('student data endpoint searches and paginates students', function () {
    $user = User::factory()->create(['role' => 'admin']);

    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => "John {$number}",
            'email' => "john{$number}@example.com",
            'phone' => "980000{$number}",
        ]);
    }

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'john', 'page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(2, 'students');
});
