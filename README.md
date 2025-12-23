# Praktikum 13 & 14

## Deskripsi Praktikum
Praktikum ini mencakup implementasi pencarian data dan pagination pada aplikasi PHP berbasis database MySQL. Dua fitur utama yang dibahas adalah:

1. Pencarian Data – Menambahkan form pencarian dengan filter menggunakan LIKE pada query SQL.
2. Pagination – Membagi tampilan data menjadi beberapa halaman menggunakan LIMIT dan OFFSET.

## Struktur Proyek
```
project/
│
├── index.php          # Halaman utama (menampilkan data + form pencarian + pagination)
├── koneksi.php        # File koneksi database
└── style.css          # CSS untuk tampilan tabel dan pagination
```

##  Praktikum 14: Pencarian Data
### Fitur:
- Form pencarian dengan input teks dan tombol submit.
- Filter data berdasarkan nama barang menggunakan klausa WHERE dan LIKE.
- Query dinamis yang menyesuaikan dengan kata kunci pencarian.

### Konsep Penting:
- WHERE nama LIKE '{$q}%' → Mencari nama yang diawali dengan kata kunci.
- Variabel $q diambil dari $_GET['q'].
- Form menggunakan metode GET agar parameter pencarian muncul di URL.

### Kode Utama:
```php
if (isset($_GET['submit']) && !empty($_GET['q'])) {
    $q = $_GET['q'];
    $sql_where = " WHERE nama LIKE '{$q}%'";
}
```

## Praktikum 13: Pagination
### Fitur:
- Menampilkan data dalam beberapa halaman.
- Tombol halaman dinamis yang menyesuaikan jumlah data.
- Menghitung total halaman dengan ceil($count / $per_page).

### Konsep Penting:
- LIMIT → Membatasi jumlah data per halaman.
- OFFSET → Menentukan data mulai dari record keberapa.
- SELECT COUNT(*) → Menghitung total record.
- URL pagination menggabungkan parameter page dan q (jika ada pencarian).

### Kode Utama:
```php
$per_page = 10;
$num_page = ceil($count / $per_page);
$offset = ($page - 1) * $per_page;
$sql .= " LIMIT {$offset}, {$per_page}";
```

##  Integrasi Pencarian + Pagination
Kedua fitur dapat digabungkan sehingga:
1. Pencarian menyaring data berdasarkan nama.
2. Pagination membagi hasil pencarian ke dalam halaman.
Contoh URL:
index.php?q=busur&page=2

## Catatan Keamanan
- Gunakan prepared statement atau mysqli_real_escape_string() untuk menghindari SQL Injection.
- Validasi input pengguna sebelum diproses dalam query.

## Screenshot Implementasi
1. Halaman Utama
<img src="img/sm.png" width="450">
From login dengan validasi username dan password

2. Hasil Pencarian
<img src="img/opp.png" width="450">
Tampilan tabel artikel dengan aksi edit dan hapus 

3. Tampilan Pagination
<img src="img/pgtt.jpeg" width="450">
Form untuk menambahkan artikel baru

## Akses:
http://localhost/lab13_php_oop/