<?php
include "../koneksi.php"; // [cite: 54]
session_start();
date_default_timezone_set("Asia/Jakarta"); // [cite: 55]

$id_buku = $_GET['id']; // [cite: 56]
$id_anggota = $_SESSION['id_anggota']; // Mengambil ID anggota dari session
$tgl = date("Y-m-d H:i:s"); // [cite: 57]

// 1. Tentukan batas maksimal pinjaman
$batas_maksimal = 3; 

// 2. Hitung jumlah buku yang sedang dipinjam (status masih 'Peminjaman')
$query_cek = "SELECT COUNT(*) as jumlah FROM transaksi WHERE id_anggota = '$id_anggota' AND status_transaksi = 'Peminjaman'";
$result_cek = mysqli_query($koneksi, $query_cek);
$data_cek = mysqli_fetch_assoc($result_cek);

if ($data_cek['jumlah'] >= $batas_maksimal) {
    // Jika sudah mencapai batas, tampilkan peringatan dan kembali ke dashboard
    echo "<script>alert('Gagal! Anda sudah mencapai batas maksimal peminjaman ($batas_maksimal buku).'); window.location.assign('dashboard.php');</script>";
} else {
    // 3. Jika belum mencapai batas, proses peminjaman dilanjutkan [cite: 58, 59]
    $query = "INSERT INTO transaksi(id_anggota, id_buku, tgl_pinjam, status_transaksi) 
              VALUES('$id_anggota', '$id_buku', '$tgl', 'Peminjaman')";
    $data = mysqli_query($koneksi, $query); // [cite: 60]

    if($data){
        // Update status buku menjadi 'tidak tersedia' [cite: 67]
        mysqli_query($koneksi, "UPDATE buku SET status = 'tidak' WHERE id_buku = '$id_buku'");
        echo "<script>alert('Buku berhasil dipinjam'); window.location.assign('dashboard.php');</script>"; // [cite: 68]
    }
}
?>