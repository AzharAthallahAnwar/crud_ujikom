<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'nama_kasir' => 'azhar',
            'no_tlp'=> '089123',
            'username'=> 'kasir pagi',
            'password'=> bcrypt('rahasia'),
        ]);

        Member::create([
            'nama' => 'no_name',
            'no_tlp'=> null,
            'tgl_daftar' => null,
            'tgl_berakhir'=> null,
            'status' => 'tidak',
            'member'=> 'no',
        ]);
    }
}
