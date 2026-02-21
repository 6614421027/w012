<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('staff')->insert([
            [
                'fname'      => 'สมชาย',
                'lname'      => 'ใจดี',
                'org_id'     => 1,
                'tit_id'     => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'fname'      => 'สมหญิง',
                'lname'      => 'ตั้งใจเรียน',
                'org_id'     => 2,
                'tit_id'     => 3,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'fname'      => 'ประยุทธ',
                'lname'      => 'ทำงานเก่ง',
                'org_id'     => 3,
                'tit_id'     => 1,
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
        ]);
    }
}
