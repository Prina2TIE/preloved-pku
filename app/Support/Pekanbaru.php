<?php

namespace App\Support;

/**
 * Data wilayah Kota Pekanbaru. Website ini HANYA melayani wilayah ini,
 * jadi semua input lokasi divalidasi terhadap daftar di bawah.
 */
class Pekanbaru
{
    public static function kecamatan(): array
    {
        return [
            'Binawidya', 'Bukit Raya', 'Kulim', 'Lima Puluh', 'Marpoyan Damai',
            'Payung Sekaki', 'Pekanbaru Kota', 'Rumbai', 'Rumbai Barat',
            'Rumbai Timur', 'Sail', 'Senapelan', 'Sukajadi', 'Tampan', 'Tenayan Raya',
        ];
    }

    /** Titik temu COD yang populer di kalangan mahasiswa (dikelompokkan per kecamatan). */
    public static function meetingPoints(): array
    {
        return [
            'Binawidya' => ['Gerbang Universitas Riau (Kampus Bina Widya)', 'Gerbang UIN Suska Riau (Panam)', 'Politeknik Caltex Riau'],
            'Tampan' => ['Panam Square / Jl. HR Soebrantas', 'Universitas Islam Riau (UIR)'],
            'Marpoyan Damai' => ['Universitas Lancang Kuning (Unilak)', 'Universitas Muhammadiyah Riau (UMRI)'],
            'Sukajadi' => ['Mal Pekanbaru / Jl. Sudirman'],
            'Pekanbaru Kota' => ['Pasar Bawah / Jl. Sudirman'],
            'Sail' => ['Mal SKA / Jl. Soekarno-Hatta'],
            'Bukit Raya' => ['Jl. Soekarno-Hatta (Arengka)'],
            'Tenayan Raya' => ['Jl. Garuda Sakti (Kampus Tenayan)'],
            'Senapelan' => ['Pelabuhan Pelita Pantai / Jl. Siak'],
            'Payung Sekaki' => ['Jl. Tuanku Tambusai'],
            'Lima Puluh' => ['Jl. Tuanku Tambusai (Lima Puluh)'],
            'Rumbai' => ['Jl. Yos Sudarso (Rumbai)'],
            'Rumbai Barat' => ['Jl. Yos Sudarso (Rumbai Barat)'],
            'Rumbai Timur' => ['Jl. Yos Sudarso (Rumbai Timur)'],
            'Kulim' => ['Jl. Kulim (Tenayan)'],
        ];
    }

    public static function meetingPointList(): array
    {
        return collect(self::meetingPoints())->flatten()->values()->all();
    }
}
