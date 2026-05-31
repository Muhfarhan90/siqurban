<?php

namespace Database\Seeders;

use App\Models\Typestock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypestockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { 
        $data = [
            [
                'name' => 'Daging 2,5 KG',
                'qty' => 2.5,
                'unit' => 'KG',
            ],
            [
                'name' => 'Daging 1,5 KG',
                'qty' => 1.5,
                'unit' => 'KG',
            ],
            [
                'name' => 'Kulit Kambing',
                'qty' => 1,
                'unit' => 'Lembar',
            ],
            [
                'name' => 'Kulit Sapi',
                'qty' => 1,
                'unit' => 'Lembar',
            ],
            [
                'name' => 'Kaki Kambing',
                'qty' => 1,
                'unit' => 'buah',
            ],
            [
                'name' => 'Kaki Sapi',
                'qty' => 1,
                'unit' => 'Buah',
            ],
            [
                'name' => 'Ekor Sapi',
                'qty' => 1,
                'unit' => 'Ekor',
            ],
            [
                'name' => 'Kepala Kambing',
                'qty' => 1,
                'unit' => 'Buah',
            ],
            [
                'name' => 'Kepala Sapi',
                'qty' => 1,
                'unit' => 'Buah',
            ],

        ];
        DB::table('typestock')->insert($data);
    }
}
