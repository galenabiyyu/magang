<?php

return [
    'email'          => env('SUPERADMIN_EMAIL', 'superadmin@example.com'),
    // Gunakan SALAH SATU: HASH (disarankan) atau plaintext untuk dev
    'password_hash'  => env('SUPERADMIN_PASSWORD_HASH', null), // bcrypt hash (jika ada, ini yang dipakai)
    'password_plain' => env('SUPERADMIN_PASSWORD', 'password'), // fallback dev jika hash kosong
];
