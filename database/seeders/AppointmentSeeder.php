<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users   = User::all();
        $doctors = Doctor::all();

        if ($users->isEmpty() || $doctors->isEmpty()) {
            return;
        }

        // Each doctor gets 4 appointments: 2 in the past, 2 in the future.
        // Every appointment of a doctor has a different day/hour, so the
        // unique (doctor_id, appointment_date) rule is never broken.
        $slots = [
            ['days' => -7, 'hour' => 10, 'status' => 'completed'],
            ['days' => -3, 'hour' => 12, 'status' => 'cancelled'],
            ['days' => 2,  'hour' => 11, 'status' => 'confirmed'],
            ['days' => 5,  'hour' => 14, 'status' => 'pending'],
        ];

        $i = 0;

        foreach ($doctors as $doctor) {
            foreach ($slots as $slot) {
                $user = $users[$i % $users->count()];
                Appointment::create([
                    'user_id'          => $user->id,
                    'doctor_id'        => $doctor->id,
                    'appointment_date' => now()->startOfDay()->addDays($slot['days'])->setTime($slot['hour'], 0),
                    'status'           => $slot['status'],
                    'notes'            => $slot['status'] === 'cancelled' ? 'Cancelled by patient.' : null,
                ]);
                $i++;
            }
        }
    }
}
