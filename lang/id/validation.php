<?php

// Pesan validasi Bahasa Indonesia (hanya aturan yang dipakai di aplikasi ini).
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
    ],
    'unique' => ':attribute sudah dipakai, gunakan yang lain.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',

    'attributes' => [
        'name' => 'Nama kategori',
        'description' => 'Deskripsi',
        'title' => 'Judul berita',
        'category_id' => 'Kategori',
        'excerpt' => 'Ringkasan',
        'body' => 'Isi berita',
        'image' => 'Gambar',
        'email' => 'Email',
        'password' => 'Password',
    ],
];
