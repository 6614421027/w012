<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gallery')->insert([
            [
                'name' => 'โครงการพัฒนาชุมชน',
            ],
            [
                'name' => 'กิจกรรมอบรมเยาวชน',
            ],
            [
                'name' => 'งานประเพณีท้องถิ่น',
            ],
            [
                'name' => 'ภาพกิจกรรมกลางแจ้ง',
            ],
            [
                'name' => 'งานอาสาสมัครสาธารณะ',
            ],
        ]);
    }
}