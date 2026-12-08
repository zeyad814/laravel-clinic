<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Major;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // major title => doctors in that major
        $doctorsByMajor = [
            'Cardiology' => [
                [
                 'name' => 'Dr. Mohamed Fathy',
                 'email' => 'm.fathy@clinic.com',
                 'phone' => '01010101010',
                 'address' => 'Nasr City, Cairo',
                 'fee' => 400
                ],
                [
                 'name' => 'Dr. Heba Samir',
                 'email' => 'h.samir@clinic.com',
                 'phone' => '01020202020', 'address' => 'Mohandessin, Giza',
                 'fee' => 350
                 ],
            ],
            'Dermatology' => [
                ['name' => 'Dr. Nour El-Din',
                     'email' => 'n.eldin@clinic.com',
                        'phone' => '01030303030', 'address' => 'Zamalek, Cairo',       'fee' => 300],
                ['name' => 'Dr. Rania Adel',
                     'email' => 'r.adel@clinic.com',
                        'phone' => '01040404040', 'address' => 'Sporting, Alexandria', 'fee' => 250],
            ],
            'Pediatrics' => [
                ['name' => 'Dr. Tarek Mostafa',  'email' => 't.mostafa@clinic.com', 'phone' => '01050505050', 'address' => 'Maadi, Cairo',         'fee' => 300],
                ['name' => 'Dr. Dina Fouad',     'email' => 'd.fouad@clinic.com',   'phone' => '01060606060', 'address' => 'Heliopolis, Cairo',    'fee' => 280],
            ],
            'Orthopedics' => [
                ['name' => 'Dr. Karim Nabil',    'email' => 'k.nabil@clinic.com',   'phone' => '01070707070', 'address' => 'Dokki, Giza',          'fee' => 450],
                ['name' => 'Dr. Amira Saad',     'email' => 'a.saad@clinic.com',    'phone' => '01080808080', 'address' => 'New Cairo',            'fee' => 400],
            ],
            'Dentistry' => [
                ['name' => 'Dr. Hany Lotfy',     'email' => 'h.lotfy@clinic.com',   'phone' => '01090909090', 'address' => 'Shubra, Cairo',        'fee' => 200],
                ['name' => 'Dr. Mai Gamal',      'email' => 'm.gamal@clinic.com',   'phone' => '01110101010', 'address' => '6th of October',       'fee' => 250],
            ],
            'Ophthalmology' => [
                ['name' => 'Dr. Sherif Ramadan', 'email' => 's.ramadan@clinic.com', 'phone' => '01120202020', 'address' => 'Downtown, Cairo',      'fee' => 350],
                ['name' => 'Dr. Laila Hamdy',    'email' => 'l.hamdy@clinic.com',   'phone' => '01130303030', 'address' => 'Miami, Alexandria',    'fee' => 300],
            ],
        ];

        foreach ($doctorsByMajor as $majorTitle => $doctors) {
            $major = Major::where('title', $majorTitle)->firstOrFail();

            foreach ($doctors as $doctor) {
                Doctor::create($doctor + [
                    'image' => "majors.jpg",
                    'major_id' => $major->id,
                ]);
            }
        }
    }
}
