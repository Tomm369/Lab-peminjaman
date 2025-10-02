Penjelasan Website
=====================================================================================================================================
Dashboard
-Pengenalan dan Menu Utama
=====================================================================================================================================
Aset
A.Data Aset
B.Data Barang Masuk
C.Data Barang Keluar
D.Form Peminjaman
E.Form Pengembalian

Data Aset, Data Barang Masuk, Data Barang Keluar:
-Menampilkan table berisi barang2 inventaris di Lab PLN UPDL BOGOR
-Filter untuk sesuai yang diinginkan pengguna
-Bagian Pencaharian untuk nama barang
-Isinya tb_aset berupa id_aset,site,nama_barang,merk,tipe_model,serial_nomor,
kalibrasi_current,kalibrasi_next,sertifikat_kalibrasi,foto_barang,
barcode,kategori_aset,jumlah_aset,status
A.id_aset = id barang berupa ruangan/id unik masing2(masih on-progress)
B.site = tempat barang disimpan
C.nama_barang = nama barang
D.merk = merek barang
E.tipe_model = tipe model barang
F.serial_nomor = serial nomor barang yang unik untuk masing2 barang
G.kalibrasi_current = tanggal kalibrasi barang teakhir
H.kalibrasi_next = tanggal kalibrasi barang selanjutnya
I.sertifikat_kalibrasi = foto(.png/.jpg) atau dokumen(pdf) berupa sertifikat kalibrasi barang
J.foto_barang = foto preview barang2
K.barcode = gambar barcode untuk semua barang .png atau .jpg
L.kategori_aset = berupa jenis barang, berupa "Toolbox","Alat Ukur","Komponen Elektronik",dan"Barang Elektronik"
M.jumlah_aset = berupa jumlah barang yang ada, dalam bentuk "Pcs","Bungkus","Set","Kotak","Lembar"
N.status = status barang berupa "Tersedia","Dipinjam",dan"Rusak"

Form Peminjaman
Menampilkan form peminjaman barang2 di Lab PLN UPDL BOGOR
Jika ada barang yang sudah dipinjam, maka form akan mengirimkan notice berupa Barang tersebut sudah dipinjam
|Core Admin,Admin,Petugas|
1.Scan barcode pada barang
2.Informasi dasar barang akan ditampilkan setelah barcode barang sudah di-scan
3.Isi formulir peminjaman barang, lalu kirim ajuan peminjaman
4.Core Admin atau Admin akan menerima atau menolak ajuannya
---
|Instruktur Luar|
1.Instruktur luar dikasih link dari pihak PLN
2.Instruktur mengisi form yang disuruh diisi
3.Setelah disubmit, akan dilarikan ke form peminjaman barang khusus untuk pihak luar
4.Scan barcode pada barang
5.Informasi dasar barang akan ditampilkan setelah barcode barang sudah di-scan
6.Isi formulir peminjaman barang, lalu kirim ajuan peminjaman
7.Core Admin akan menerima atau menolak ajuannya
Jika dua-duanya sudah selesai, maka system akan mengirimkan notifikasi baik di WA walaupun di websitenya sendiri

Form Pengembalian
Menampilkan form peminjaman barang2 di Lab PLN UPDL BOGOR
|Core Admin,Admin,Petugas|
1.Scan barcode pada barang
2.Informasi dasar barang akan ditampilkan setelah barcode barang sudah di-scan
3.Isi formulir pengembalian barang, lalu kirim ajuan peminjaman
4.Core Admin atau Admin akan menerima atau menolak ajuannya
---
|Instruktur Luar|
1.Setelah selesai digunakan bedasarkan Waktu yang sudah ada diform, maka system akan mengirimkan notifikasi dan link ke pihak luar form pengembalian barang,
2.Scan barcode pada barang
3.Informasi dasar barang akan ditampilkan setelah barcode barang sudah di-scan
4.Isi formulir pengembalian barang, lalu kirim ajuan peminjaman
5.Core Admin akan menerima atau menolak ajuannya
Jika dua-duanya sudah selesai, maka system akan mengirimkan notifikasi baik di WA walaupun di websitenya sendiri,
sementara jika belum dikembalikan dalam Waktu yang ditentukan maka system akan mengirimkan notifikasi baik di WA
walaupun di websitenya sendiri
=====================================================================================================================================
Pengoperasian

=====================================================================================================================================
Pemeliharaan


=====================================================================================================================================
Menu Administrasi
A.Pengaturan
B.Manajemen Akun
C.Profil Akun