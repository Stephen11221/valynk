<?php

namespace Database\Factories;

use App\Models\InstitutionEngagement;
use App\Models\InstitutionProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InstitutionEngagement> */
class InstitutionEngagementFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'institution_program_id' => InstitutionProgram::factory(),
            'starts_on' => today()->toDateString(),
            'next_session_on' => today()->addWeek()->toDateString(),
            'status' => 'Scheduled',
            'health' => 'On Track',
            'sessions_completed' => 0,
            'sessions_planned' => 5,
        ];
    }
}
