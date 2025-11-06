<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $cities = ['Umuarama','Perobal','Xambrê','Cruzeiro do Oeste'];
        $breeds = ['SRD','Vira-lata','Labrador','Pitbull','Siamês','Persa'];
        $sizes  = ['small','medium','large'];

        for($i=1;$i<=12;$i++){
            $species = $i%3===0 ? 'cat' : 'dog';
            $name = $species==='cat' ? 'Gata ' . $i : 'Dog ' . $i;

            DB::table('animals')->insert([
                'name' => $name,
                'species' => $species,
                'breed' => $breeds[array_rand($breeds)],
                'sex' => rand(0,1) ? 'female' : 'male',
                'age_months' => rand(2,84),
                'size' => $sizes[array_rand($sizes)],
                'city' => $cities[array_rand($cities)],
                'description' => 'Animal dócil e vacinado. Pronto para adoção responsável.',
                'status' => 'available',
                'cover_url' => 'https://images.unsplash.com/photo-1543852786-1cf6624b9987?q=80&w=1200&auto=format&fit=crop',
                'posted_at' => Carbon::now()->subDays(rand(0,30)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
