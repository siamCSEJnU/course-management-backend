<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::create(['title' => 'Introduction to Laravel', 'description' => 'Learn Laravel basics.', 'course_code' => 'Laravel-101',]);
        Course::create(['title' => 'React Fundamentals', 'description' => 'Build UIs with React.', 'course_code' => 'REACT-201',]);
    }
}
