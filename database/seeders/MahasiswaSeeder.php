<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['jurusan_id' => 1, 'nim' => '23001',    'nama' => 'Andi Saputra', 'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Merdeka No. 1'],
            ['jurusan_id' => 2, 'nim' => '2300056804', 'nama' => 'Siti Aminah',  'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Mawar No. 5'],
            ['jurusan_id' => 2, 'nim' => '2500025771', 'nama' => 'Wonyoung',     'angkatan' => 2025, 'semester' => 3, 'alamat' => 'Jl. Melati No. 5'],
            ['jurusan_id' => 2, 'nim' => '2400097163', 'nama' => 'Liz',          'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Gamon No.8'],
            ['jurusan_id' => 1, 'nim' => '2300069560', 'nama' => 'Toji',         'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. JJK No.2'],
            ['jurusan_id' => 2, 'nim' => '2400037422', 'nama' => 'Rani',         'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Korsel No.6'],
            ['jurusan_id' => 2, 'nim' => '2200064018', 'nama' => 'Carmen',       'angkatan' => 2022, 'semester' => 9, 'alamat' => 'Jl. Indah No.4'],
            ['jurusan_id' => 3, 'nim' => '2300082071', 'nama' => 'Gaeul',        'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Taman No.9'],
            ['jurusan_id' => 2, 'nim' => '2400075026', 'nama' => 'Ian',          'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Anggrek No.3'],
            ['jurusan_id' => 2, 'nim' => '2200085139', 'nama' => 'Ana',          'angkatan' => 2022, 'semester' => 9, 'alamat' => 'Jl. Tulip No.5'],
            ['jurusan_id' => 3, 'nim' => '2500038540', 'nama' => 'Stella',       'angkatan' => 2025, 'semester' => 3, 'alamat' => 'Jl. Kamboja No.1'],
            ['jurusan_id' => 2, 'nim' => '2300015827', 'nama' => 'Jiwo',         'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Lily No.9'],
            ['jurusan_id' => 3, 'nim' => '2200042803', 'nama' => 'Yeon',         'angkatan' => 2022, 'semester' => 9, 'alamat' => 'Jl. Merdeka No.7'],
            ['jurusan_id' => 3, 'nim' => '2300001227', 'nama' => 'Yuha',         'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Merdeka No.6'],
            ['jurusan_id' => 3, 'nim' => '2400077216', 'nama' => 'Niki',         'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Pink No.1'],
            ['jurusan_id' => 1, 'nim' => '2300055518', 'nama' => 'Jake',         'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Merah No.2'],
            ['jurusan_id' => 1, 'nim' => '2400011378', 'nama' => 'Sunghoon',     'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Black No.3'],
            ['jurusan_id' => 2, 'nim' => '2200065876', 'nama' => 'JangDaah',     'angkatan' => 2022, 'semester' => 9, 'alamat' => 'Jl. Black No.6'],
            ['jurusan_id' => 3, 'nim' => '2400053486', 'nama' => 'Juun',         'angkatan' => 2024, 'semester' => 5, 'alamat' => 'Jl. Maju No.3'],
            ['jurusan_id' => 2, 'nim' => '2300064931', 'nama' => 'Leeseo',       'angkatan' => 2023, 'semester' => 7, 'alamat' => 'Jl. Moveon No.1'],
            ['jurusan_id' => 2, 'nim' => '2200074661', 'nama' => 'Yujin',        'angkatan' => 2022, 'semester' => 9, 'alamat' => 'Jl. Konoha No.3'],
        ];

        foreach ($data as $mhs) {
            Mahasiswa::create($mhs);
        }
    }
}