# PokéCare – Clefairy Edition  
Responsi Praktikum PBO 2025/2026

Nama: Difa' Tamaya Maulidina Adz Dzikro  
NIM: H1H024019  
Shift Awal: C 
Shift Akhir: A  

## Demo Aplikasi
Berikut adalah demonstrasi singkat aplikasi PokéCare saat dijalankan:

![Demo PokéCare](assets/img/demo.gif)


## Deskripsi Singkat Aplikasi
PokéCare – Clefairy Edition adalah aplikasi latihan Pokémon berbasis PHP Native yang dibuat untuk memenuhi responsi Praktikum PBO.  
Pengguna dapat melatih Pokémon Clefairy melalui tiga jenis latihan: Attack, Defense, dan Magic.  
Setiap latihan akan memberikan dampak yang berbeda terhadap Level dan HP, tergantung jenis dan intensitas latihan.

Aplikasi terdiri atas tiga halaman utama:
1. Dashboard (index.php)  
   Menampilkan informasi dasar Clefairy seperti nama, tipe, level, HP, dan special move.
2. Halaman Latihan (latihan.php)  
   Berisi form untuk memilih jenis dan intensitas latihan.
3. Riwayat Latihan (riwayat.php)  
   Menampilkan catatan seluruh latihan yang telah dilakukan.


## Penjelasan Kode
### 1. Pokemon.php
Merupakan class dasar yang menyimpan atribut Pokemon, yaitu:
- name
- type
- level
- hp

Class ini memiliki method:
- getInfo() untuk mengembalikan informasi Pokemon
- specialMove() untuk menampilkan kemampuan khusus sesuai tipe

Konsep OOP yang digunakan:
- Encapsulation (property menggunakan protected)
- Abstraction (penyederhanaan akses informasi)
- Polymorphism (specialMove dapat berbeda tiap turunan)

### 2. Clefairy.php
Merupakan class turunan dari Pokemon.

Method utama:
train($jenis, $intensitas)  
Efek latihan:
- Attack -> Level +1, HP bertambah intensitas x 2
- Defense -> HP bertambah intensitas x 3
- Magic -> Level +2, HP bertambah intensitas x 1

Method ini juga mengembalikan data before dan after untuk ditampilkan di riwayat.

### 3. RiwayatLatihan.php
Menyimpan data latihan menggunakan PHP Session.  
Data yang disimpan:
- jenis latihan
- intensitas
- level sebelum dan sesudah
- HP sebelum dan sesudah
- waktu latihan

Tidak menggunakan database sesuai instruksi praktikum.

### 4. index.php
Menampilkan dashboard Clefairy:
- informasi dasar Pokemon
- special move
- penjelasan tipe Fairy
- tombol menuju halaman latihan dan riwayat

Menggunakan TailwindCSS untuk tampilan.

### 5. latihan.php
Memproses form latihan:
1. Mengambil input jenis dan intensitas latihan  
2. Menjalankan method train  
3. Menyimpan hasil latihan ke RiwayatLatihan  
4. Mengarahkan (redirect) ke halaman riwayat

### 6. riwayat.php
Menampilkan seluruh data latihan yang tersimpan, berupa:
- jenis latihan
- intensitas
- level sebelum dan sesudah
- HP sebelum dan sesudah
- waktu latihan

## Cara Menjalankan Aplikasi
1. Pastikan PHP sudah terinstall.  
2. Buka folder project melalui terminal.  
3. Jalankan perintah berikut: php -S localhost:8000
4. Buka browser dan akses: http://localhost:8000



