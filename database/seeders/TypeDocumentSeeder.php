<?php

namespace Database\Seeders; 

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeDocumentSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('oracle_primary')->table('typeDocuments')->insert([
            ['nameType' => 'Formato de Entrega'],
            ['nameType' => 'INE'],
            ['nameType' => 'Identificación Institucional Vigente'],
            ['nameType' => 'Recibo de Pago'],
            ['nameType' => 'Otro'],
        ]);
    }
}
