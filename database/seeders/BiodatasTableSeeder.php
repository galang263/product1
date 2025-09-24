<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiodatasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('biodatas')->insert([
            [
                'nama_lengkap' => 'rava_andrea',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'kopo permai',
                'telpon'=> '0890000',
                'email'=> 'galang1@gmail.com',
            ],
             [
                 'nama_lengkap' => 'ahmad_fadilah',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2008-04-24',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'krislam',
                'alamat'=> 'kopo permai',
                'telpon'=> '0823239',
                'email'=> 'ahmad2@gmail.com',
            ],
            [
                 'nama_lengkap' => 'rudy guna one',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'kadang" islam',
                'alamat'=> 'citarum',
                'telpon'=> '0823448',
                'email'=> 'guna3@gmail.com',
            ],
            [
                 'nama_lengkap' => 'reza aditya',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'bojong',
                'telpon'=> '089424237',
                'email'=> 'eza4@gmail.com',
            ],
            [
                 'nama_lengkap' => 'arya aditya',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'tempat_lahir'=> 'xi_RPL_3',
                'agama'=> 'atheis',
                'alamat'=> 'tarate',
                'telpon'=> '08923236',
                'email'=> 'kumiy5@gmail.com',
            ],
             [
                 'nama_lengkap' => 'feri ramdhani',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'tarate',
                'telpon'=> '08923235',
                'email'=> 'feri6@gmail.com',
            ],
            [
                 'nama_lengkap' => 'andri',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2009-03-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'kopo',
                'telpon'=> '089232324',
                'email'=> 'andri7@gmail.com',
            ],
            [
                 'nama_lengkap' => 'tio',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2005-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'kopo',
                'telpon'=> '08923243',
                'email'=> 'tio8@gmail.com',
            ],
            [
                 'nama_lengkap' => 'acung',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir'=> '2001-04-03',
                'tempat_lahir'=> 'xi_RPL_1',
                'agama'=> 'islam',
                'alamat'=> 'kopo',
                'telpon'=> '0892342',
                'email'=> 'acung9@gmail.com',
            ],
            [
                 'nama_lengkap' => 'amat',
                'jenis_kelamin' => 'laki-laki',
                'tanggal_lahir' => '1999-04-03',
                'tempat_lahir' => 'xi_RPL_1',
                'agama' => 'islam',
                'alamat' => 'kopo',
                'telpon' => '0893422341',
                'email' => 'amat10@gmail.com',
            ],
        ]);
    }
}
