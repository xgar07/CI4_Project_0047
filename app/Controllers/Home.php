<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'       => 'Dashboard',
            'active_menu' => 'dashboard',
            'statistik'   => [
                'total_sks'     => 22,
                'ipk_sementara' => '3.85',
                'mata_kuliah'   => 8,
                'tugas_selesai' => '95%',
            ],
            'pengumuman' => [
                ['judul' => 'Pengumpulan Praktikum CI4 + AdminLTE', 'tanggal' => '08 Desember 2026, 20:00 WIB', 'status' => 'Wajib'],
                ['judul' => 'Persiapan Ujian Tengah Semester', 'tanggal' => 'Desember 2026', 'status' => 'Info'],
            ],
        ];

        return view('dashboard', $data);
    }

    public function profil(): string
    {
        $data = [
            'title'       => 'Profil Mahasiswa',
            'active_menu' => 'profil',
            'mahasiswa'   => [
                'nama'       => 'Muhammad Figar',
                'nim'        => '25.230.0047',
                'prodi'      => 'Sistem Informasi',
                'kelas'      => '3P51',
                'semester'   => 'Semester 3',
                'kampus'     => 'Institut Widya Pratama',
                'domisili'   => 'Kabupaten Pekalongan, Jawa Tengah',
                'email'      => 'figartok@gmail.com',
                'keahlian'   => ['PHP & MySQL', 'Bootstrap 5'],
            ],
        ];

        return view('profil', $data);
    }
}