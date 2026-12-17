<?php

namespace App\Modules\Livestock\Factories;

use App\Modules\Livestock\Models\Kandang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kandang>
 */
class KandangFactory extends Factory
{
    protected $model = Kandang::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
