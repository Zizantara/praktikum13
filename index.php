<?php
include_once 'koneksi.php';

// --- LOGIKA PENCARIAN (Praktikum 14) --- [cite: 16, 41-48]
$q = "";
$sql_where = "";
if (isset($_GET['submit']) && !empty($_GET['q'])) {
    $q = $_GET['q'];
    $sql_where = " WHERE nama LIKE '{$q}%'"; 
}

// --- LOGIKA PAGINATION (Praktikum 13) --- [cite: 77-86, 96-126]
$sql_count = "SELECT COUNT(*) FROM data_barang" . $sql_where;
$result_count = mysqli_query($conn, $sql_count);
$r_data = mysqli_fetch_row($result_count);
$count = $r_data[0]; 

$per_page = 2; // Menampilkan 2 data per halaman [cite: 111]
$num_page = ceil($count / $per_page); 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// --- QUERY UTAMA --- [cite: 54-55, 126-127]
$sql = "SELECT * FROM data_barang" . $sql_where . " LIMIT {$offset}, {$per_page}";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - Pastel Theme</title>
    <style>
        /* CSS TEMA PASTEL */
        body { font-family: 'Segoe UI', sans-serif; background-color: #fcf8ff; margin: 0; padding: 20px; color: #555; }
        .container { max-width: 1000px; margin: 0 auto; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; }
        
        header { background: linear-gradient(135deg, #a2d2ff 0%, #f9f0ff 50%, #ffb6c1 100%); padding: 30px; text-align: center; }
        header h1 { margin: 0; color: #5a5a8a; font-size: 26px; }

        nav { background-color: #fff0f5; padding: 15px 30px; display: flex; gap: 20px; border-bottom: 1px solid #ffeef4; }
        nav a { text-decoration: none; color: #8e8eb2; font-weight: 600; font-size: 14px; }

        .main { padding: 30px; }
        h2 { color: #a2d2ff; margin-bottom: 20px; }

        /* Actions Bar */
        .top-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-tambah { background-color: #a2d2ff; color: white; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 14px; }

        /* Form Cari [cite: 25-31] */
        form { background: #fff9e6; padding: 8px 15px; border-radius: 10px; display: flex; gap: 8px; border: 1px solid #fff2cc; }
        input[type="text"] { border: 1px solid #ddd; padding: 6px; border-radius: 5px; outline: none; }
        input[type="submit"] { background-color: #ffdfba; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-weight: bold; color: #7d6b54; }

        /* Table Style */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table thead tr { background: linear-gradient(to right, #a2d2ff, #f9f0ff, #ffb6c1); }
        table th { padding: 12px; color: #555; font-size: 13px; text-transform: uppercase; }
        table td { padding: 12px; border-bottom: 1px solid #f0f0f0; text-align: center; font-size: 14px; }

        /* Button Edit/Delete */
        .btn-edit { background-color: #fff2cc; color: #d4a017; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; margin-right: 5px; }
        .btn-delete { background-color: #ffcfd2; color: #a35a5e; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; }

        /* Pagination [cite: 155-162, 180-188] */
        .pagination { margin-top: 25px; display: flex; gap: 5px; list-style: none; padding: 0; }
        .pagination li a { padding: 8px 15px; background-color: #f0f0f0; text-decoration: none; color: #777; border-radius: 8px; font-size: 14px; }
        .pagination li a.active { background-color: #a2d2ff; color: white; }
        .pagination li a:hover:not(.active) { background-color: #ddd; }

        footer { text-align: center; padding: 15px; background-color: #f9f0ff; color: #9b9bba; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>CRUD Barang (OOP & Modular)</h1>
    </header>
    
    <nav>
        <a href="index.php">Data Barang</a>
        <a href="#">Tambah Barang</a>
    </nav>

    <div class="main">
        <h2>Daftar Persediaan</h2>
        
        <div class="top-actions">
            <form action="" method="get">
                <label for="q">Cari data: </label>
                <input type="text" id="q" name="q" value="<?php echo $q; ?>">
                <input type="submit" name="submit" value="Cari">
            </form>

            <a href="#" class="btn-tambah">+ Tambah Barang</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_array($result)): ?>
                    <tr>
                        <td><img src="img/<?php echo $row['gambar']; ?>" width="50" style="border-radius: 5px;"></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['kategori']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_jual'],0,',','.'); ?></td>
                        <td>Rp <?php echo number_format($row['harga_beli'],0,',','.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>
                            <a href="#" class="btn-edit">Edit</a>
                            <a href="#" class="btn-delete" onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">Data tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li><a href="?page=<?php echo $page - 1; ?>&q=<?php echo $q; ?>&submit=Cari">&laquo; Prev</a></li>
            <?php endif; ?>

            <?php for ($i=1; $i <= $num_page; $i++): ?>
                <?php 
                    $link = "?page={$i}";
                    if (!empty($q)) $link .= "&q={$q}&submit=Cari"; 
                    $class = ($page == $i ? 'active' : '');
                ?>
                <li><a class="<?php echo $class; ?>" href="<?php echo $link; ?>"><?php echo $i; ?></a></li>
            <?php endfor; ?>

            <?php if ($page < $num_page): ?>
                <li><a href="?page=<?php echo $page + 1; ?>&q=<?php echo $q; ?>&submit=Cari">Next &raquo;</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <footer>
        &copy; 2024 - Informatika, Universitas Pelita Bangsa
    </footer>
</div>

</body>
</html>