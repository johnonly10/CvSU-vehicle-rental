<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Faker\Factory as Faker;
use App\Http\Controllers\Encryption_DecryptionController;

class AdminDemo extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $avatars = [
            '/images/avatars/avatar_1.jpg',
            '/images/avatars/avatar_2.jpg',
            '/images/avatars/avatar_3.jpg',
            '/images/avatars/avatar_4.jpg',
            '/images/avatars/avatar_5.jpg',
            '/images/avatars/avatar_6.jpg',
        ];

        $idTypes = ['PHILSYS', 'POSTAL', 'NATIONAL', 'PHILHEALTH', 'DRIVERS'];

        // Instantiate the encryption controller
        $encryptionController = new Encryption_DecryptionController();

        // Create an admin user
        User::create([
            'name' => 'Test Admin',
            'email' => 'test_admin@email.com',
            'phone' => $faker->numerify('09#########'),
            'password' => $encryptionController->customEncrypt('pass1234'),
            'role' => 'admin',
            'avatar' => $avatars[1],
            'id_type' => $faker->randomElement($idTypes),
            'id_number' => $encryptionController->customEncrypt($faker->numerify('############')), 
            'created_at' => $faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $faker->dateTimeBetween('-1 year', 'now'),
        ]);

        // Create a test user
        User::create([
            'name' => 'Test User',
            'email' => 'test_user@email.com',
            'phone' => $faker->numerify('09#########'),
            'password' => $encryptionController->customEncrypt('pass1234'),
            'role' => 'client',
            'avatar' => $avatars[5],
            'id_type' => $faker->randomElement($idTypes),
            'id_number' => $encryptionController->customEncrypt($faker->numerify('############')), 
            'created_at' => $faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $faker->dateTimeBetween('-1 year', 'now'),
        ]);

        // Create additional users with random data
        User::factory()->count(500)->create()->each(function ($user) use ($faker, $avatars, $encryptionController, $idTypes) {
            $user->phone = $faker->numerify('09#########');
            $user->avatar = $faker->randomElement($avatars);
            $user->password = $encryptionController->customEncrypt('pass1234');
            $user->id_type = $faker->randomElement($idTypes);
            $user->id_number = $encryptionController->customEncrypt($faker->numerify('############')); 
            $user->created_at = $faker->dateTimeBetween('-1 year', 'now');
            $user->updated_at = $faker->dateTimeBetween($user->created_at, 'now');
            $user->save();
        });
    }
}
