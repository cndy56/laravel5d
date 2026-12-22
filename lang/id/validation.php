<?php

// Pesan validasi berbahasa Indonesia untuk aturan yang dipakai di aplikasi ini
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa angka bulat.',
    'email' => 'Format :attribute tidak benar.',
    'date' => ':attribute bukan tanggal yang benar.',
    'unique' => ':attribute sudah dipakai.',
    'exists' => ':attribute yang dipilih tidak ditemukan.',
    'regex' => 'Format :attribute tidak benar.',
    'file' => ':attribute harus berupa file.',
    'mimes' => ':attribute harus berformat: :values.',
    'uploaded' => ':attribute gagal diunggah.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
    ],

    'attributes' => [
        'name' => 'Nama',
        'description' => 'Deskripsi',
        'phone' => 'Nomor telepon',
        'email' => 'Email',
        'password' => 'Password',
        'address' => 'Alamat',
        'code' => 'Kode produk',
        'brand' => 'Brand',
        'category_id' => 'Kategori',
        'supplier_id' => 'Supplier',
        'purchase_price' => 'Harga beli',
        'selling_price' => 'Harga jual',
        'stock' => 'Stok awal',
        'minimum_stock' => 'Stok minimum',
        'expired_at' => 'Tanggal expired',
        'photo' => 'Foto',
    ],
];
