<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users=[
            [
                "name"=>"admin",
                "password"=>Hash::make("adminadmin"),
                "phone"=>"0999999999",
                "is_librarian"=>true,
                "wallet"=>0
            ],
            [
                "name"=>"Hadi",
                "password"=>Hash::make("11781178"),
                "phone"=>"0999355986",
                "is_librarian"=>false,
                "wallet"=>500
            ],


        ];
        User::insert($users);
    }
}
