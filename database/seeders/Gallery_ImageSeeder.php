<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Gallery_ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gallery_image')->insert([
            [
                'gallery_id' => 1,
                'image_path' => 'images/gallery/project1_01.jpg',
                'description' => 'บรรยากาศกิจกรรมพัฒนาชุมชน',
            ],
            [
                'gallery_id' => 1,
                'image_path' => 'images/gallery/project1_02.jpg',
                'description' => 'ผู้เข้าร่วมอบรมถ่ายภาพร่วมกัน',
            ],
            [
                'gallery_id' => 2,
                'image_path' => 'images/gallery/youth_01.jpg',
                'description' => 'เยาวชนเข้าร่วมกิจกรรมสร้างทักษะ',
            ],
            [
                'gallery_id' => 3,
                'image_path' => 'images/gallery/festival_01.jpg',
                'description' => 'บรรยากาศงานประเพณีท้องถิ่น',
            ],
            [
                'gallery_id' => 4,
                'image_path' => 'images/gallery/outdoor_01.jpg',
                'description' => 'กิจกรรมกลางแจ้งในธรรมชาติ',
            ],
        ]);
    }
}