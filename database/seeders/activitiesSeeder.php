<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class activitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('activities')->insert([
            [
                'name' => 'พระนคร',
                'date' => '2025-01-10',
            ],
            [
                'name' => 'เมืองเชียงใหม่',
                'date' => '2025-02-05',
            ],
            [
                'name' => 'เมืองขอนแก่น',
                'date' => '2025-03-12',
            ],
            [
                'name' => 'เมืองภูเก็ต',
                'date' => '2025-04-20',
            ],
            [
                'name' => 'เมืองอุดรธานี',
                'date' => '2025-05-18',
            ],
        ]);
    }
}