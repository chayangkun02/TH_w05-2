<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('building')->insert([
            [
                'code' => '4',
                'name_th' => 'อาคาร 4',
                'name_en' => 'Building 4',
                'description' => 'อาคาร 4 เป็นอาคารหลักของคณะเทคโนโลยีดิจิทัล',
                'image_path' => '',
                'latitude' => 12.66299163732378,
                'longitude' => 102.10394764032985
            ],
            [
                'code' => '35',
                'name_th' => 'อาคารเฉลิมพระเกียรติฯ ตึก 35',
                'name_en' => 'Chalermphrakiat Building (Building 35)',
                'description' => 'อาคารเฉลิมพระเกียรติฯ (ตึก 35) อาคารเรียนรวม',
                'image_path' => '',
                'latitude' => 12.664738216584789,
                'longitude' => 102.10335885575984
            ]
        ]);
    }
}