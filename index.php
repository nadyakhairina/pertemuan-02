<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.032832', 'Nadya Khairina', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.032801', 'Rizky Pratama', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.032802', 'Siti Aminah', 'Pendidikan Teknologi Informasi', 2.90),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($mahasiswaList as $mahasiswa) {
    echo $mahasiswa->info() . ' | Predikat: ' . $mahasiswa->predikat() . "\n";
}

$produkList = [
    new Produk('Keyboard Mechanical', 350000, 5),
    new Produk('Mouse Wireless', 125000, 8),
];

echo "\n=== DATA PRODUK ===\n";
foreach ($produkList as $produk) {
    echo "{$produk->nama} | Harga: Rp{$produk->harga} | Stok: {$produk->stok} | Total Nilai: Rp{$produk->totalNilai()}\n";
}
