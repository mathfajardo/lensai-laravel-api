<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\Plano;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $planos = Plano::factory(10)->create();
        $empresas = Empresa::factory(10)->recycle($planos)->create();
        User::factory(10)->recycle($empresas)->create();
    }
}
