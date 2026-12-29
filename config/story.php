<?php

return [
    'opening_passcode_hashes' => [
        '$2y$10$aTz.uhQtOdRaLifMw1GTm.PKgobQemUtWJeiiOT0hFEplHVOt/EU2',
        '$2y$10$ZQhbVUm5imwyFSCfXp/Q3efobtz8HtmmvU0hHupXidoR5CQg8V5OW',
    ],

    'identity' => [
        'title' => 'A Love Story, Written in Time.',
        'creator' => env('STORY_CREATOR', 'Reza Arrofi'),
        'recipient' => 'Harsa',
        'dedication' => 'Made with love, for your special day.',
        'year' => env('STORY_YEAR', '2026'),
    ],
    'biodata' => [
        'Nama Lengkap' => null,
        'Nama Panggilan' => null,
        'Tempat, Tanggal Lahir' => null,
        'Umur' => null,
        'Status Hubungan' => null,
        'Tanggal Resmi Jadian' => null,
    ],
    'messages' => [
        'opening' => [
            'Untuk seorang kekasih yang selalu mengalirkan kebahagiaan setiap waktunya',
            'Untuk sang Ranum yang selalu memberikan senyumnya',
            'Untuk Harsa yang menciptakan kebahagiaan saat bahkan dunia tidak bisa menciptakannya',
        ],
        'birthday' => 'Selamat ulang tahun ya, ra.',
        'appreciation' => 'Terima kasih sudah menjadi dirimu sendiri, Ra. Untuk senyum yang kamu bagikan, untuk kehangatan yang kamu bawa, dan untuk hal-hal sederhana yang terasa lebih berarti bersamamu. Di hari istimewamu ini, aku ingin merayakan semua yang membuatmu begitu berharga.',
        'seventeen' => 'Sekarang kamu sudah 17 tahun ra. Selamat ya',
        'video_ending' => "Selamat Menuju Dewasa, Ra.\nKamu akan tumbuh bersama cintaku",
        'gift' => 'Terima kasih telah menerima ini dengan hatimu, Ra. Senang bisa memakaikan cincin ini kepadamu dan kemudian hari untuk masa depan kita nanti. Sekali ini, selamat ulang tahun, Ra.',
        'closing' => [
            'Terimakasih, Sayang',
            'Untukmu, Ranum',
            'Terimakasih, Ra',
            'Selamat Ulang Tahun, Ra',
        ],
        'closing_dedication' => 'Dalam rangka merayakan kekasihku, Ranum diulang tahun ke 17 nya',
    ],
    'buttons' => [
        'opening' => 'Biar aku bimbing',
        'appreciation' => 'Mari aku bimbing lagi',
        'memories' => 'Mari aku bimbing Lagi',
        'gift' => 'Terima kasih',
    ],
    'media_source_root' => base_path('Asset_First'),
    'music_path' => base_path('Asset_music/WhatsApp Audio 2026-12-29 at 22.27.07.mpeg'),
    'media' => [
        ['slug' => 'nature-portrait', 'kind' => 'photo', 'title' => 'Di antara pepohonan',
            'alt_text' => 'Potret di jalur wisata alam', 'source' => '01 - Liburan & Wisata Alam/20260809_140330.jpg'],
        ['slug' => 'city-memory', 'kind' => 'photo', 'title' => 'Sepenggal perjalanan',
            'alt_text' => 'Potret saat berjalan di kota', 'source' => '02 - Kencan, Kuliner & Keliling Kota/20260512_172126.jpg'],
        ['slug' => 'photobooth', 'kind' => 'photo', 'title' => 'Dalam satu bingkai',
            'alt_text' => 'Foto bersama di photobooth', 'source' => '03 - Momen Spesial, Bunga & Photobooth/20260704_121501(1).jpg'],
        ['slug' => 'nature-video', 'kind' => 'video', 'title' => 'Kenangan perjalanan',
            'alt_text' => null, 'source' => '01 - Liburan & Wisata Alam/20260809_135747.mp4'],
        ['slug' => 'city-video', 'kind' => 'video', 'title' => 'Kenangan bersama',
            'alt_text' => null, 'source' => '02 - Kencan, Kuliner & Keliling Kota/20260802_125140.mp4'],
    ],
    'graphic_credits' => [
        ['title' => 'Rosa gallica purpuro-violacea magna — Les Roses (1824)', 'url' => 'https://commons.wikimedia.org/wiki/File:Redoute_-_Rosa_gallica_purpuro-violacea_magna.jpg', 'license' => 'Public domain'],
        ['title' => 'Lilium candidum — Les Liliacées', 'url' => 'https://commons.wikimedia.org/wiki/File:Lilium_candidum_in_Les_liliacees.jpg', 'license' => 'Public domain'],
    ],
];
