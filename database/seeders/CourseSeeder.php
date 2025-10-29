<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'title' => 'Introduction to React.js',
            'description' => 'Learn the fundamentals of modern web development with React.',
            'price' => 49.99,
        ]);

        Course::create([
            'title' => 'Laravel API Development',
            'description' => 'Master building RESTful APIs using the Laravel framework.',
            'price' => 99.50,
        ]);
        
        Course::create([
            'title' => 'Database Design with MySQL',
            'description' => 'A comprehensive guide to relational database design and SQL.',
            'price' => 29.00,
        ]);
        
        Course::factory(20)->create();
    }
}