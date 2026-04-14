</html>
<?php
include'../koneksi.php';
session_start();
if (empty($_SESSION['id_anggota'])) {
    header("Location:../login-anggota.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - Aplikasi Perpustakaan Sekolah Digital</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-3 mb-4">
        <h4>Halaman Anggota - Aplikasi Perpustakaan Sekolah Digital</h4>

        <a href="dashboard.php" class="btn btn-success text-while">Dashboard</a>
        <a href="?halaman=history" class="btn btn-success text-while">History Peminjaman</a>
        <a href="logout_anggota.php" class="btn btn-success text-while">Logout</a>

        <div class="card p-4 mt-3">
            <?php
            $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';
            if (file_exists($halaman . ".php")) {
                include $halaman . ".php";
            } else {
                ?>
                    <h4>Selamat Datang <? $_SESSION['nama_anggota']; ?> </h4>
                    <form action="?halaman=cari" method="post">
                        <label class="text-muted">Yuk Cari Judul Buku</label>
                        <input type="text" name="kunci" class="form-control mb-2" required placeholder="Masukan Judul Buku">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>
                    <hr>
                        <h4>Daftar buku yang dipinjam :</h4>
                        <table class="table table-bordered">
                            <tr class="fw-bold">
                                <td>no</td>
                                <td>Judul Buku</td>
                                <td>Tanggal Pinjam</td>
                                <td>Pengembalian</td>
                            </tr>
                            <?php
                            $no = 1;
                            $query = "SELECT*FROM transaksi,buku WHERE buku.id_buku=transaksi.id_buku AND
                            transaksi.id_anggota=$_SESSION[id_anggota] AND status_transaksi='Peminjaman'";
                            $data = mysqli_query($koneksi, $query);
                            foreach($data as $peminjaman){ ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $peminjaman['judul_buku'] ?></td>
                                <td><?= $peminjaman['tgl_pinjam'] ?></td>
                                <td>
                                    <a class="btn btn-success" href="?halaman=pengembalian&id=<?= $peminjaman['id_transaksi'] ?>&buku=<?= $peminjaman['id_buku'] ?>"
                                    onclick="return confirm('Pengambilan Buku <?= $peminjaman['judul_buku'] ?>')">
                                        Pengambilan
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </table>
                        <hr>
                        <h4>🛒 Daftar Buku :</h4>
                        <div class="row">
                            <?php
                            $data_buku = mysqli_query($koneksi, "SELECT*FROM buku ORDER BY id_buku DESC");
                            foreach ($data_buku as $buku) {
                            ?>
                            <div class="col-md-3">
                                <div class="card shadow-sm p-3 d-flex">
                                    <h5><?= $buku['judul_buku'] ?></h5>
                                    <p><strong>Pengarang :</strong> <?= $buku['pengarang'] ?></p>
                                    <p><strong>Penerbit :</strong> <?= $buku['penerbit'] ?></p>
                                    <p><strong>Diterbitkan tahun :</strong> <?= $buku['tahun_terbit'] ?></p>
                                    <?php if($buku['status']=="tersedia"){ ?>
                                    <span class="badge bg-success mb-1">Tersedia</span>
                                    <a href="?halaman=peminjaman&id=<?= $buku['id_buku'] ?>" class="btn btn-primary text-white"
                                    onclick="return confirm('Peminjaman Buku <?= $buku['judul_buku'] ?>..?')">✅Pinjam Buku</a>
                                    <?php }else{ ?>
                                    <span class="badge bg-danger mb-1">Tidak Tersedia</span>
                                    <a href="?halman=peminjaman&id=<?= $buku['id_buku'] ?>" class="btn bnt-primary text-while disabled">Pinjam Buku</a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
        <?php }   ?>
        </div>
    </div>
</body>
</html>


<?php
if(isset($_POST['tombol'])){
    include'koneksi.php';
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $query = "SELECT*FROM admin WHERE username='$user' AND password='$pass'";
    $data = mysqli_query($koneksi, $query);
    if(mysqli_num_rows($data)>0){
        $data = mysqli_fetch_array($data);
        session_start();
        $_SESSION['id_admin']   =$data['id_admin'];
        $_SESSION['username']   =$data['username'];
        $_SESSION['nama_admin']   =$data['nama_admin'];
        header("Location:admin/dashboard.php");
    }else{
        echo"<script>alert('Login Gagal, Username / Password Salah')</script>";
    }
}
?>

<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "perpustakaan";

$koneksi = mysqli_connect($server,$user,$pass,$db);
if(!$koneksi){
    echo "Koneksi Error : ".mysqli_error($koneksi);
}

?>