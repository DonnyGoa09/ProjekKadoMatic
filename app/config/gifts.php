<?php

return [
    'occasions' => ['ulang-tahun' => 'Ulang tahun', 'wisuda' => 'Wisuda', 'terima-kasih' => 'Terima kasih', 'anniversary' => 'Anniversary'],
    'recipients' => ['anak' => 'Anak-anak', 'remaja' => 'Remaja', 'dewasa' => 'Dewasa', 'senior' => 'Orang tua'],
    'items' => [
        'cangkir-keramik' => [
            'name' => 'Cangkir Keramik', 'price' => 85000, 'icon' => 'cup', 'color' => 'peach',
            'description' => 'Cangkir sederhana untuk menemani ritual minum teh atau kopi setiap pagi.',
            'occasions' => ['ulang-tahun', 'wisuda', 'terima-kasih'], 'recipients' => ['dewasa', 'senior'],
        ],
        'jurnal-kain' => [
            'name' => 'Jurnal Sampul Kain', 'price' => 65000, 'icon' => 'journal', 'color' => 'lilac',
            'description' => 'Jurnal sampul kain untuk mencatat ide, rencana, dan hal-hal kecil yang ingin diingat.',
            'occasions' => ['ulang-tahun', 'wisuda', 'terima-kasih'], 'recipients' => ['remaja', 'dewasa'],
        ],
        'buket-kering' => [
            'name' => 'Buket Bunga Kering', 'price' => 120000, 'icon' => 'flowers', 'color' => 'mint',
            'description' => 'Rangkaian bunga kering yang bisa disimpan sebagai kenang-kenangan.',
            'occasions' => ['wisuda', 'terima-kasih', 'anniversary'], 'recipients' => ['remaja', 'dewasa', 'senior'],
        ],
        'set-mewarnai' => [
            'name' => 'Set Mewarnai', 'price' => 55000, 'icon' => 'colors', 'color' => 'mint',
            'description' => 'Perlengkapan mewarnai untuk anak yang senang bereksperimen dengan warna.',
            'occasions' => ['ulang-tahun', 'terima-kasih'], 'recipients' => ['anak'],
        ],
        'kotak-teh' => [
            'name' => 'Kotak Teh Nusantara', 'price' => 145000, 'icon' => 'tea', 'color' => 'lilac',
            'description' => 'Pilihan teh untuk dinikmati bersama di waktu senggang.',
            'occasions' => ['ulang-tahun', 'anniversary', 'terima-kasih'], 'recipients' => ['dewasa', 'senior'],
        ],
    ],
];
