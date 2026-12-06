## Pertemuan 2: Class, Object, dan Constructor di PHP

### Struktur Folder
```text
pertemuan-02/
├── Mahasiswa.php
├── Produk.php
└── index.php
```

### Ringkasan Implementasi
- **`Mahasiswa.php`**: Mendefinisikan kelas `Mahasiswa` dengan constructor `(string $nim, string $nama, string $prodi, float $ipk)`, method `info(): string`, serta method `predikat(): string` dengan aturan IPK $\ge 3.51$ (`Cumlaude`), IPK $\ge 3.00$ (`Sangat Memuaskan`), dan selain itu (`Memuaskan`).
- **`Produk.php`**: Mendefinisikan kelas `Produk` dengan constructor `(string $nama, int $harga, int $stok)` serta method `totalNilai(): int` untuk menghitung nilai stok (`harga * stok`).
- **`index.php`**: Menjalankan instansiasi objek `Mahasiswa` dan `Produk`, lalu menampilkan hasil `info()`, `predikat()`, dan `totalNilai()`.

### Cara Menjalankan
Jalankan dari folder `pertemuan-02`:
```bash
php index.php
```
atau langsung dari akar repositori:
```bash
php pertemuan-02/index.php
```
