<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('operators')->insert([
            'id' => 1,
            'username' => 'radius',
            'password' => 'radius',
            'firstname' => 'radius',
            'lastname' => 'Administrator',
            'title' => 'Admin',
            'department' => 'IT',
            'company' => '',
            'phone1' => '085123456789',
            'phone2' => '',
            'email1' => 'radius@admin.id',
            'email2' => '',
            'messenger1' => '',
            'messenger2' => '',
            'notes' => 'Admin utama sistem',
            'lastlogin' => now(),
            'creationdate' => now(),
            'creationby' => 'system',
            'updatedate' => now(),
            'updateby' => 'system',
        ]);
    }
}
