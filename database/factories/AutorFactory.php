<?php

namespace Database\Factories;

use App\Models\Autor;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

class AutorFactory extends Factory
{
    protected $model = Autor::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            //
        ];
    }
    public function configure()
    {
        return $this->afterCreating(function (Autor $autor){
            $autor->profile()->save(Profile::factory()->make());
        });
    }
}
