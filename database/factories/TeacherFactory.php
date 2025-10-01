<?php

namespace Database\Factories;

use App\Models\Quote;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    private array $teachers = [
        [
            'name' => 'Bob',
            'image' => 'https://images.unsplash.com/photo-1756475394041-53bd65722fac?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Coach'
        ],
        [
            'name' => 'Bas',
            'image' => 'https://images.unsplash.com/photo-1552058544-f2b08422138a?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Mathematician'
        ],
        [
            'name' => 'Antwan',
            'image' => 'https://images.unsplash.com/photo-1599566150163-29194dcaad36?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Pro Tennis Player'
        ],
        [
            'name' => 'Martijn',
            'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Pro Athlete, Model'
        ],
        [
            'name' => 'Erik',
            'image' => 'https://plus.unsplash.com/premium_photo-1689977807477-a579eda91fa2?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Creative Developer'
        ],
        [
            'name' => 'Leanne',
            'image' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'job_title' => 'Lecturer, Cosy Gamer'
        ]
    ];
    /**
     * Define the model's default state.
     */
    public function definition(): void
    {
        foreach($this->teachers as $teacher) {

            $teacher = (object)$teacher;

            $createTeacher = Teacher::create([
                'name' => $teacher->name,
                'image' => $teacher->image,
                'job_title' => $teacher->job_title
            ]);

            $quote = Quote::factory()->create();

            $createTeacher->quotes()->syncWithoutDetaching([$quote->id]);
        }
    }
}
