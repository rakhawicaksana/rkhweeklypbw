<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasiswa;
class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('mahasiswas')->insert(
        [
             'nama' => 'Zainuddin',
             'nim' => 13242520068,
             'prodi'=> 'Teknologi Informasi',
             'email'=> 'zai@gmail.com',
             'nohp' => 6281324356435 ,
             'foto' => 'zain.jpg',

            
        ]);
        Mahasiswa::create([

            'nama' => 'Zainuddin',
             'nim' => 13242520069,
             'prodi'=> 'Teknologi Informasi',
             'email'=> 'zn@gmail.com',
             'nohp' => 62081324356436,
             'foto' => 'zain.jpg',

        ]);
    }
}
