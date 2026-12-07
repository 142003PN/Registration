<?php

namespace Tests\Feature;

use App\Models\Courses;
use App\Models\Programs;
use App\Models\Students;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_select_a_study_mode_during_registration(): void
    {
        $program = Programs::create(['name' => 'Computer Science']);
        $course = Courses::create([
            'code' => 'CS101',
            'title' => 'Introduction to Computing',
            'program_id' => $program->id,
        ]);

        $this->get(route('registration.create'))
            ->assertOk()
            ->assertSee('Select study mode')
            ->assertSee('full-time')
            ->assertSee('part-time')
            ->assertSee('ODL');

        $registration = [
            'student_id' => '12345678',
            'first_name' => 'Ada',
            'last_name' => 'Byron',
            'program_id' => $program->id,
            'course_ids' => [$course->id],
        ];

        $this->post(route('registration.store'), $registration)
            ->assertSessionHasErrors('study_mode');

        $this->post(route('registration.store'), $registration + ['study_mode' => 'distance'])
            ->assertSessionHasErrors('study_mode');

        $this->post(route('registration.store'), $registration + ['study_mode' => 'ODL'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('registration.slip', '12345678'));

        $this->assertDatabaseHas('students', [
            'id' => 12345678,
            'study_mode' => 'ODL',
        ]);
    }
}
