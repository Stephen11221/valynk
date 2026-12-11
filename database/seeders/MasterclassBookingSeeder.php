<?php

namespace Database\Seeders;

use App\Models\MasterclassBooking;
use Illuminate\Database\Seeder;

class MasterclassBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('local')) {
            MasterclassBooking::factory()->create();
        }
    }
}
