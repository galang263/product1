<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswasTableseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('siswas')->insert([
            [
                'nama_lengkap' => 'rava_andrea',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'kelas'=> 'xi_RPL_1',
            ],
             [
                'nama_lengkap' => 'ahmad_fadilah',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2008-04-24',
                'kelas'=> 'xi_RPL_1',
            ],
            [
                'nama_lengkap' => 'reza_aditya',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-12-20',
                'kelas'=> 'xi_RPL_1',
            ],
            [
                'nama_lengkap' => 'teguh',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2008-04-24',
                'kelas'=> 'xi_RPL_1',
            ],
            [
                'nama_lengkap' => 'fattahilah_akbar',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-01-18',
                'kelas'=> 'xi_RPL_1',
            ],
             [
                'nama_lengkap' => 'seo seong eun',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-01-18',
                'kelas'=> 'xi_RPL_1',
            ],
        ]);
    }
}
