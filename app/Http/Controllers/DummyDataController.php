<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Faker\Factory as Faker;

class DummyDataController extends Controller
{
    public function mahasiswa()
    {
        $faker = Faker::create('id_ID');
        $data = [];

        for ($i = 1; $i <= 10; $i++) {
            $data[] = [
                'nim' => $faker->unique()->numerify('2025####'),
                'nama' => $faker->firstName . ' ' . $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'alamat' => $faker->address,
                'prodi' => $faker->randomElement(['Informatika', 'Sistem Informasi', 'Teknik Komputer']),
            ];
        }

        return view('dummy.mahasiswa', compact('data'));
    }

    public function dosen()
    {
        $faker = Faker::create('id_ID');
        $data = [];

        for ($i = 1; $i <= 10; $i++) {
            $data[] = [
                'nidn' => $faker->unique()->numerify('1234####'),
                'nama' => $faker->firstName . ' ' . $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'jabatan' => $faker->randomElement(['Lektor', 'Asisten Ahli', 'Guru Besar']),
                'alamat' => $faker->address,
            ];
        }

        return view('dummy.dosen', compact('data'));
    }
}
