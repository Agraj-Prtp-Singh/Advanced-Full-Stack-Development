<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Workshop5SearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('courses');
        Schema::dropIfExists('students');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('duration');
            $table->decimal('fee', 10, 2);
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard']);
            $table->boolean('is_active')->default(true);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->timestamps();
        });
    }

    public function test_normal_user_can_search_only_their_courses(): void
    {
        $normalUser = $this->createUser('normal');
        $otherUser = $this->createUser('other');

        $normalUser->courses()->create($this->courseData('Laravel Basics'));
        $otherUser->courses()->create($this->courseData('Laravel Advanced'));

        $response = $this->actingAs($normalUser)
            ->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['name' => 'Laravel Basics']);
        $response->assertJsonMissing(['name' => 'Laravel Advanced']);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = $this->createUser('admin');
        $normalUser = $this->createUser('normal');

        $admin->courses()->create($this->courseData('Admin Laravel'));
        $normalUser->courses()->create($this->courseData('User Laravel'));

        $response = $this->actingAs($admin)
            ->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(2);
    }

    public function test_student_index_returns_only_the_view(): void
    {
        $user = $this->createUser('admin');

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertViewIs('student.list')
            ->assertViewMissing('students');
    }

    public function test_student_search_and_pagination_work(): void
    {
        $user = $this->createUser('admin');

        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => "Student {$index}",
                'email' => "student{$index}@example.com",
                'phone' => '123456789',
                'address' => null,
                'date_of_birth' => null,
            ]);
        }

        $searchResponse = $this->actingAs($user)
            ->getJson('/students/data?search=Student&page=1');

        $searchResponse->assertOk();
        $searchResponse->assertJsonPath('current_page', 1);
        $searchResponse->assertJsonPath('last_page', 2);
        $searchResponse->assertJsonCount(10, 'students');

        $pageTwoResponse = $this->actingAs($user)
            ->getJson('/students/data?search=Student&page=2');

        $pageTwoResponse->assertOk();
        $pageTwoResponse->assertJsonPath('current_page', 2);
        $pageTwoResponse->assertJsonCount(2, 'students');

        $invalidPageResponse = $this->actingAs($user)
            ->getJson('/students/data?search=Student&page=not-a-number');

        $invalidPageResponse->assertOk();
        $invalidPageResponse->assertJsonPath('current_page', 1);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role . '@example.com',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Description',
            'duration' => 6,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }
}
