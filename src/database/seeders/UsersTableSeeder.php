<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $param =[
            'name' =>'ユーザー1',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false
        ];
        DB::table('users') -> insert($param);

        $param =[
            'name' =>'ユーザー2',
            'email' => 'user2@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false
        ];
        DB::table('users') -> insert($param);

        $param =[
            'name' =>'管理者',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => true
        ];
        DB::table('users') -> insert($param);
    }
}
