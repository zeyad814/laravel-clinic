<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $users = [
            ['name' => 'Ahmed Hassan',    'email' => 'ahmed@example.com',   'phone' => '01011111111'],
            ['name' => 'Mona Ali',        'email' => 'mona@example.com',    'phone' => '01122222222'],
            ['name' => 'Omar Khaled',     'email' => 'omar@example.com',    'phone' => '01233333333'],
            ['name' => 'Sara Mahmoud',    'email' => 'sara@example.com',    'phone' => '01544444444'],
            ['name' => 'Youssef Ibrahim', 'email' => 'youssef@example.com', 'phone' => '01055555555'],
        ];

        foreach ($users as $user) {
            $created = User::create($user + [
                'password' => 'password', 
                'image'    => null,
            ]);
        }
    }
}
