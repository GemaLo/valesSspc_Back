<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'numEmpleado' => '727201',
            'firstName' => 'GEMA ELIZABETH',
            'lastName' => 'LOPERENA',
            'middleName' => 'GUTIERREZ',
            'nivel' => 'O23',
            'unidad' => '143',
            'active' => '1',
            'idType' => '1',
            'origen' => 'SSPC',
            'email' => 'gema.loperena@sspc.gob.mx',
            'must_change_password' => '1',
            'password' => Hash::make('T46h2i70')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '724778',
            'firstName' => 'ANA LAURA',
            'lastName' => 'RODRIGUEZ',
            'middleName' => 'FLORES',
            'nivel' => 'M33',
            'unidad' => '142',
            'active' => '1',
            'idType' => '2',
            'origen' => 'SSPC',
            'email' => 'ana.rodriguezf@sspc.gob.mx',
            'must_change_password' => '1',
            'password' => Hash::make('6ga574WM')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '711126',
            'firstName' => 'HECTOR GABRIEL',
            'lastName' => 'SERRALDE',
            'middleName' => 'VALENCIA',
            'nivel' => 'N31',
            'unidad' => '142',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'hector.serralde@sspc.gob.mx',
            'must_change_password' => '1',
            'password' => Hash::make('mB89l3x7')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '734463',
            'firstName' => 'OSCAR EDUARDO',
            'lastName' => 'GODINEZ',
            'middleName' => 'MALFAVON',
            'nivel' => 'N31',
            'unidad' => '142',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'oscar.godinez@sspc.gob.mx',
            'must_change_password' => '0',
            'password' => Hash::make('password')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '734463',
            'firstName' => 'OSCAR EDUARDO',
            'lastName' => 'GODINEZ',
            'middleName' => 'MALFAVON',
            'nivel' => 'N11',
            'unidad' => '400',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'oscar.godinez@sspc.gob.mx',
            'must_change_password' => '0',
            'password' => Hash::make('efjUV850')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '725338',
            'firstName' => 'ANUART AGUSTIN',
            'lastName' => 'PEREZ',
            'middleName' => 'GERVACIO',
            'nivel' => 'N31',
            'unidad' => '100',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'anuart.perez@sspc.gob.mx',
            'must_change_password' => '0',
            'password' => Hash::make('W4Gwe7J8')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '729268',
            'firstName' => 'JOSE LUIS',
            'lastName' => 'BLANCAS',
            'middleName' => 'NIEVES',
            'nivel' => 'N11',
            'unidad' => 'G00',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'jose.blancas@sspc.gob.mx',
            'must_change_password' => '1',
            'password' => Hash::make('0vC0bG8c')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '733680',
            'firstName' => 'KARLA NATHALI',
            'lastName' => 'HUERTA',
            'middleName' => 'GONZALEZ',
            'nivel' => 'N21',
            'unidad' => '144',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'karla.huertag@sspc.gob.mx',
            'must_change_password' => '0',
            'password' => Hash::make('P5k04oU0')
        ]);
        DB::table('users')->insert([
            'numEmpleado' => '626407',
            'firstName' => 'PABLO DAVID',
            'lastName' => 'RODRIGUEZ',
            'middleName' => 'RODRIGUEZ',
            'nivel' => 'N22',
            'unidad' => 'F00',
            'active' => '1',
            'idType' => '3',
            'origen' => 'SSPC',
            'email' => 'presta@kleidos.net',
            'must_change_password' => '1',
            'password' => Hash::make('P5k04oU0')
        ]);
    }
}
