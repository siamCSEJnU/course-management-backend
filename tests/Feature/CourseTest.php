<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Course;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'student']);
    }


    public function test_admin_can_create_a_course()
    {
        $token = $this->admin->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/courses', [
                'title' => 'Laravel Basics',
                'description' => 'Intro to Laravel',
                'course_code' => '101',
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'title' => 'Laravel Basics',
                'course_code' => '101',
            ]);

        $this->assertDatabaseHas('courses', [
            'title' => 'Laravel Basics',
            'course_code' => '101',
        ]);
    }


    public function test_student_cannot_create_a_course()
    {
        $token = $this->student->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/courses', [
                'title' => 'React',
                'course_code' => '101',
            ]);

        $response->assertStatus(403);
    }


    public function test_admin_can_update_course()
    {
        $course = Course::factory()->create(['course_code' => 'OLD101']);
        $token = $this->admin->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->putJson("/api/courses/{$course->id}", [
                'title' => 'Updated Title',
                'course_code' => 'NEW101',
            ]);

        $response->assertStatus(200)
            ->assertJson(['title' => 'Updated Title']);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'course_code' => 'NEW101',
        ]);
    }


    public function test_admin_can_delete_course()
    {
        $course = Course::factory()->create();
        $token = $this->admin->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->deleteJson("/api/courses/{$course->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }


    public function test_unauthenticated_user_cannot_access_protected_routes()
    {
        $course = Course::factory()->create();

        $this->postJson('/api/courses', [])->assertStatus(401);
        $this->putJson("/api/courses/{$course->id}", [])->assertStatus(401);
        $this->deleteJson("/api/courses/{$course->id}")->assertStatus(401);
    }
}
