<?php

namespace Database\Factories;

use App\Models\MasterSapi;
// use App\Models\Sapi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MasterSapi>
 */
class MasterSapiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    // protected $model = MasterSapi::class;

    public function definition(): array
    {
       return [
            'kode_sapi'   => 'S-' . $this->faker->unique()->numberBetween(500, 9999),
            'jenis_sapi' => $this->faker->numberBetween(1, 2), // Asumsi id kategori yang ada
            'deskripsi'   => $this->faker->sentence(15),
            'bobot'       => $this->faker->numberBetween(250, 800), // dalam Kg
            'harga_jual'  => $this->faker->numberBetween(15000000, 45000000), // dalam Rupiah
            'status'      => $this->faker->randomElement(['Tersedia', 'Booking', 'Terjual']),
            'foto_path'   => 'sapi_images/default.jpg', // Berikan path default dummy gambar
        ];
    }
}
