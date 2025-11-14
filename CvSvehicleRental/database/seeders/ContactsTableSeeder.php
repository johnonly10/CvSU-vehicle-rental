<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use Faker\Factory as Faker;

class ContactsTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_PH');
        $numberOfContacts = 50;

        for ($i = 0; $i < $numberOfContacts; $i++) {
            Contact::create([
                'name'       => $faker->name,
                'email'      => $faker->safeEmail,
                'phone'      => $this->generatePHPhoneNumber($faker),
                'subject'    => $faker->sentence,
                'message'    => $faker->paragraph,
            ]);
        }
    }

    private function generatePHPhoneNumber($faker)
    {
        return '09' . $faker->numerify('#########');
    }
}
