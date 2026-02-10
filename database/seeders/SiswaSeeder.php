<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;


class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Siswa::create([
            'kelas_id' => '1',
            'nis' => '252610196',
            'nama_siswa' => 'KURNIA',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2008-04-03',
            'alamat' => 'Sukaraharja',
            'email' => 'kurnia.2443@smk.belajar.id',
            'no_telepon' => '085780431235',
            
        ]);
    }
}
