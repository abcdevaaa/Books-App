<?php
    include 'koneksi.php';

    if(isset($_POST['simpan'])){
        $judul_buku = $_POST['judul_buku'];
        $penulis = $_POST['penulis'];
        $tahun_terbit = $_POST['tahun_terbit'];

        $tambah_data = mysqli_query($koneksi, "INSERT INTO BUKU (judul, penulis, tahun_terbit, status, tanggal_baca) VALUES ('$judul_buku', '$penulis', '$tahun_terbit', 'dibaca', now())");

        if($tambah_data){
            header("location:index.php?tambah = sukses");
            exit();
        }
    }

    if(isset($_POST['update'])){
        $id_buku = $_POST['id_buku'];
        $update_data = mysqli_query($koneksi, "UPDATE BUKU SET status = 'selesai dibaca', tanggal_selesai = now() WHERE id_buku = '$id_buku'");

        if($update_data){
            header("location:index.php?ubah status = sukses");
            exit();
        }
    }

    if(isset($_POST['delete'])){
        $id_buku = $_POST['id_buku'];
        $delete_data = mysqli_query($koneksi, "DELETE FROM BUKU WHERE id_buku = '$id_buku'");

        if($delete_data){
            header("location:index.php?hapus = sukses");
            exit();
        }
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css?v=1.2">
    <title>Books App</title>
</head>
<body>
    <h1>Books App</h1>
    
    <!-- Form Tambah Buku -->
    <div class="form-container">
        <form action="" method="post">
            <label for="judul_buku">Judul Buku</label>
            <input type="text" name="judul_buku" placeholder="Judul Buku" required>
            
            <label for="penulis">Penulis</label>
            <input type="text" name="penulis" placeholder="Penulis" required>
            
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="text" name="tahun_terbit" placeholder="Tahun Terbit" required>
            
            <button type="submit" name="simpan">Simpan</button>
        </form>
    </div>

    <!-- Search Bar -->
    <div class="search-container">
        <form action="" method="get">
            <input type="search" name="search" placeholder="Cari judul, penulis, atau tahun terbit...">
        </form>
    </div>

    <!-- Hasil Pencarian -->
    <?php if(isset($_GET['search'])): ?>
    <div class="search-results">
        <?php
        $key = $_GET['search'];
        $search = mysqli_query($koneksi, "SELECT * FROM BUKU WHERE judul LIKE '%$key%' OR penulis LIKE '%$key%' OR tahun_terbit LIKE '%$key%'");

        if($search && mysqli_num_rows($search) > 0) {
            while($buku = mysqli_fetch_assoc($search)) {
                echo "<div class='search-result-item'>
                        <div class='date'>{$buku['tanggal_baca']}</div>
                        <p><span>Judul Buku:</span> {$buku['judul']}</p>
                        <p><span>Penulis:</span> {$buku['penulis']}</p>
                        <p><span>Tahun Terbit:</span> {$buku['tahun_terbit']}</p>
                      </div>";
            }
        } else {
            echo "<p style='text-align: center; color: #666;'>Tidak ada hasil ditemukan.</p>";
        }
        ?>
    </div>
    <?php endif; ?>

    <!-- Buku Belum Selesai -->
    <h1>Belum Selesai Baca</h1>
    <div class="books-container">
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM BUKU WHERE status = 'dibaca'");
        if(mysqli_num_rows($result) > 0) {
            while($buku = mysqli_fetch_assoc($result)) {
        ?>
        <div class="book-card">
            <div class="date"><?= $buku['tanggal_baca'] ?></div>
            <p><b>Judul Buku:</b> <?= $buku['judul'] ?></p>
            <p><b>Penulis:</b> <?= $buku['penulis'] ?></p>
            <p><b>Tahun Terbit:</b> <?= $buku['tahun_terbit'] ?></p>
            <div class="button-group">
                <form action="" method="post">
                    <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                    <button type="submit" name="update" class="btn-done">Selesai Baca</button>
                </form>
                <form action="" method="post">
                    <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                    <button type="submit" name="delete" class="btn-delete">Hapus</button>
                </form>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<p style='grid-column: 1 / -1; text-align: center; color: #666;'>Tidak ada buku yang sedang dibaca.</p>";
        }
        ?>
    </div>

    <!-- Buku Selesai -->
    <div class="completed-section">
        <h1>Selesai Baca</h1>
        <div class="completed-books">
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM BUKU WHERE status = 'selesai dibaca'");
            if(mysqli_num_rows($result) > 0) {
                while($buku = mysqli_fetch_assoc($result)) {
            ?>
            <div class="book-card">
                <div class="date"><?= $buku['tanggal_selesai'] ?? 'Selesai dibaca' ?></div>
                <p><b>Judul Buku:</b> <?= $buku['judul'] ?></p>
                <p><b>Penulis:</b> <?= $buku['penulis'] ?></p>
                <p><b>Tahun Terbit:</b> <?= $buku['tahun_terbit'] ?></p>
                <div class="button-group">
                    <form action="" method="post">
                        <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                        <button type="submit" name="delete" class="btn-delete">Hapus</button>
                    </form>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<p style='grid-column: 1 / -1; text-align: center; color: #666;'>Belum ada buku yang selesai dibaca.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>