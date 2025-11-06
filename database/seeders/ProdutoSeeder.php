<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Produto::create([
            'nome' => 'Arroz',
            'valor' => 20.60,
            'quantidade' => 2
        ]);

         Produto::create([
            'nome' => 'Feijão',
            'valor' => 10.40,
            'quantidade' => 4
        ]);

         Produto::create([
            'nome' => 'Macarrão',
            'valor' => 7.00,
            'quantidade' => 1
        ]);
    }
}
