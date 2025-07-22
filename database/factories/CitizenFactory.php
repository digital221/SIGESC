<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Citizen>
 */
class CitizenFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['M', 'F']);
        $marital = fake()->randomElement(['single', 'married', 'divorced', 'widowed']);
        $firstName = fake()->firstName($gender === 'M' ? 'male' : 'female');
        $lastName = fake()->lastName();

        return [
            'citizen_code' => $this->generateCitizenCode($firstName, $lastName),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),
            'place_of_birth' => fake()->city(),
            'father_name' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'nationality' => 'Sénégalaise',
            'profession' => fake()->jobTitle(),
            'address_abroad' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'photo_path' => null,
            'signature_path' => null,
            'gender' => $gender,
            'marital_status' => $marital,
            'passport_number' => fake()->optional()->bothify('A########'),
            'passport_expiry' => fake()->optional()->dateTimeBetween('now', '+10 years'),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    private function generateCitizenCode(string $firstName, string $lastName): string
    {
        $prefix = strtoupper(substr($lastName, 0, 3));
        $middle = strtoupper(substr($firstName, 0, 1));
        $suffix = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        return $prefix . $middle . $suffix;
    }
}
