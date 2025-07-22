<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ConsularCard>
 */
class ConsularCardFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'approved', 'rejected', 'printed', 'delivered', 'expired', 'revoked']);
        return [
            'citizen_id' => \App\Models\Citizen::factory(),
            'card_number' => strtoupper(fake()->bothify('CG###/#####/202#')),
            'issue_date' => fake()->dateTimeBetween('-5 years', 'now'),
            'expiry_date' => fake()->dateTimeBetween('now', '+5 years'),
            'status' => $status,
            'qr_code_path' => null,
            'barcode_path' => null,
            'mrz_data' => fake()->optional()->regexify('[A-Z0-9]{44}'),
            'rejection_reason' => $status === 'rejected' ? fake()->sentence() : null,
            'approved_by' => null,
            'printed_by' => null,
            'delivered_by' => null,
            'approved_at' => null,
            'printed_at' => null,
            'delivered_at' => null,
            'is_renewal' => fake()->boolean(20),
            'renewed_from' => null,
        ];
    }
}
