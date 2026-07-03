<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\LinkStatistic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LinkStatistic>
 */
class LinkStatisticFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'link_id' => Link::factory(),
            'ip' => fake()->ipv4()
        ];
    }
}
