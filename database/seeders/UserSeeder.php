<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("users")->insert(
           [
             [
                "username" => "kimthanh",
                "password" => Hash::make("admin"),
                "email" => "kimthanh0345380237@gmail.com",
                "full_name" => "Nguyễn Thị Kim Thanh",
                "rule_id" => 1
            ],
            [
                "username" => "nguyendz102",
                "password" => Hash::make("cd "),
                "email" => "danchoi@gmail.com",
                "full_name" => "Dân chơi phố bá",
                "rule_id" => 2
            ],

        ]);
    }
}
