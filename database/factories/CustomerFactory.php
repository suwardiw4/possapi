<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Mengatur Faker agar menghasilkan data berformat Indonesia
        $fakerId = \Faker\Factory::create('id_ID');

        return [
            'nama'       => $fakerId->name(),
            'nomor_hp'   => $fakerId->phoneNumber(),
            'alamat'     => $fakerId->address(),
            'keterangan' => $this->faker->sentence(5), // Kalimat acak standar
        ];
    }
}
