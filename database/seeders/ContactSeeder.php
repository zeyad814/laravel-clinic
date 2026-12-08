<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $contacts = [
            [
                'name'    => 'Khaled Youssef',
                'email'   => 'khaled@example.com',
                'phone'   => '01012345678',
                'subject' => 'Working hours',
                'message' => 'What are the clinic working hours on Fridays?',
                'is_read' => true,
            ],
            [
                'name'    => 'Mona Ali',
                'email'   => 'mona@example.com',
                'phone'   => '01122222222',
                'subject' => 'Change my appointment',
                'message' => 'I need to move my appointment with the dermatologist to next week.',
                'is_read' => false,
            ],
            [
                'name'    => 'Hossam Adel',
                'email'   => 'hossam@example.com',
                'phone'   => null,
                'subject' => 'Insurance',
                'message' => 'Do you accept medical insurance cards?',
                'is_read' => false,
            ],
            [
                'name'    => 'Nada Samy',
                'email'   => 'nada@example.com',
                'phone'   => '01598765432',
                'subject' => 'Feedback',
                'message' => 'Booking was very easy, thank you!',
                'is_read' => true,
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
