<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    protected $student;
    protected $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->student = User::factory()->create(['role' => 'student']);
        $this->course = Course::factory()->create();
    }


    public function test_student_can_enroll_in_a_course()
    {
        $token = $this->student->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson("/api/enroll/{$this->course->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Enrolled successfully']);

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }



    public function test_student_can_view_my_courses()
    {
        $token = $this->student->createToken('test')->plainTextToken;


        $course1 = Course::factory()->create();
        $course2 = Course::factory()->create();

        Enrollment::create(['user_id' => $this->student->id, 'course_id' => $course1->id]);
        Enrollment::create(['user_id' => $this->student->id, 'course_id' => $course2->id]);

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/my-courses');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $course1->id])
            ->assertJsonFragment(['id' => $course2->id]);
    }
}
