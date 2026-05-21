<?php
function sambungkanDatabase() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_uts";
    return mysqli_connect($host, $user, $pass, $db);
}

function jalankanPerintahSQL($perintah_sql) {
    $koneksi = sambungkanDatabase();
    mysqli_query($koneksi, $perintah_sql);
}

function ambilSemuaDataTugas() {
    $koneksi = sambungkanDatabase();
    $hasil = mysqli_query($koneksi, "SELECT * FROM tugas ORDER BY id DESC");
    
    $data_kumpulan = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $data_kumpulan[] = $baris;
    }
    return $data_kumpulan;
}

function ambilSatuDataTugas($id) {
    $koneksi = sambungkanDatabase();
    $hasil = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id = '$id'");
    return mysqli_fetch_assoc($hasil);
}

function muatUlangHalaman() {
    header("Location: UTS.php"); 
    exit();
}

function formatTanggalIndo($tanggal_sql) {
    $pecah = explode("-", $tanggal_sql);
    if (count($pecah) == 3) {
        return $pecah[2] . "-" . $pecah[1] . "-" . $pecah[0];
    }
    return $tanggal_sql;
}

if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    jalankanPerintahSQL("DELETE FROM tugas WHERE id = '$id_hapus'");
    muatUlangHalaman();
}

if (isset($_GET['status'])) {
    $id_status = $_GET['id'];
    $status_baru = $_GET['status'];
    jalankanPerintahSQL("UPDATE tugas SET status = '$status_baru' WHERE id = '$id_status'");
    muatUlangHalaman();
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_tugas'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal_kumpul'];
    $tempat = $_POST['tempat_kumpul'];
    $id_edit = $_POST['id_edit']; 

    if ($id_edit == "") {
        jalankanPerintahSQL("INSERT INTO tugas (nama_tugas, keterangan, tanggal_kumpul, tempat_kumpul) 
                             VALUES ('$nama', '$keterangan', '$tanggal', '$tempat')");
    } else {
        jalankanPerintahSQL("UPDATE tugas SET 
                             nama_tugas = '$nama', 
                             keterangan = '$keterangan', 
                             tanggal_kumpul = '$tanggal', 
                             tempat_kumpul = '$tempat' 
                             WHERE id = '$id_edit'");
    }
    muatUlangHalaman();
}

$edit_nama = "";
$edit_keterangan = "";
$edit_tanggal = "";
$edit_tempat = "";
$edit_id = "";

if (isset($_GET['edit'])) {
    $id_edit_terpilih = $_GET['edit'];
    $data_edit = ambilSatuDataTugas($id_edit_terpilih);
    
    if ($data_edit) {
        $edit_nama = $data_edit['nama_tugas'];
        $edit_keterangan = $data_edit['keterangan'];
        $edit_tanggal = $data_edit['tanggal_kumpul'];
        $edit_tempat = $data_edit['tempat_kumpul'];
        $edit_id = $data_edit['id'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi TUGAS</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .wadah { background: white; width: 500px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-top: 0; letter-spacing: 2px; }
        
        .grup-input { display: flex; gap: 10px; margin-bottom: 10px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0056b3; }
        
        ul { list-style: none; padding: 0; margin-top: 20px; }
        li { background: #fafafa; border-left: 5px solid #007BFF; margin-bottom: 15px; padding: 15px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        
        li.selesai { border-left-color: #28a745; opacity: 0.7; }
        li.selesai .judul { text-decoration: line-through; color: #666; }
        
        .judul { font-weight: bold; font-size: 18px; margin-bottom: 5px; }
        .info-detail { font-size: 12px; color: #d9534f; margin-bottom: 5px; font-weight: bold; }
        .keterangan { font-size: 14px; color: #555; margin-bottom: 10px; padding: 8px; background: #eee; border-radius: 4px;}
        
        .aksi { margin-top: 10px; }
        .aksi a { text-decoration: none; padding: 6px 10px; font-size: 12px; color: white; border-radius: 3px; margin-right: 5px; display: inline-block; }
        .btn-selesai { background: #28a745; }
        .btn-batal { background: #ffc107; color: black !important; }
        .btn-edit { background: #17a2b8; }
        .btn-hapus { background: #dc3545; }
        
        .badge { font-size: 11px; padding: 4px 8px; border-radius: 10px; color: white; float: right; }
        .badge.belum { background: #ffc107; color: black; }
        .badge.selesai { background: #28a745; }
    </style>
</head>
<body>

    <div class="wadah">
        <h2>TUGAS</h2>
        
        <form method="POST" action="UTS.php">
            <input type="hidden" name="id_edit" value="<?= $edit_id ?>">
            
            <input type="text" name="nama_tugas" placeholder="Nama Tugas (Contoh: Laporan Sistem Operasi)" value="<?= $edit_nama ?>" required>
            
            <div class="grup-input">
                <input type="date" name="tanggal_kumpul" title="Tanggal Pengumpulan" value="<?= $edit_tanggal ?>" required>
                <input type="text" name="tempat_kumpul" placeholder="Kumpul di mana? (Cth: E-Learning)" value="<?= $edit_tempat ?>" required>
            </div>

            <textarea name="keterangan" placeholder="Keterangan tambahan..." rows="2"><?= $edit_keterangan ?></textarea>
            
            <button type="submit" name="simpan">
                <?= ($edit_id == "") ? "Tambah Tugas" : "Simpan Perubahan" ?>
            </button>
        </form>

        <ul>
            <?php
            $semua_tugas = ambilSemuaDataTugas();
            
            foreach ($semua_tugas as $baris) {
                $class_selesai = ($baris['status'] == 'selesai') ? 'selesai' : '';
                $teks_status = ($baris['status'] == 'selesai') ? 'Selesai' : 'Belum';
                $class_badge = ($baris['status'] == 'selesai') ? 'selesai' : 'belum';
                $tanggal_indo = formatTanggalIndo($baris['tanggal_kumpul']);
            ?>
                <li class="<?= $class_selesai ?>">
                    <span class="badge <?= $class_badge ?>"><?= $teks_status ?></span>
                    <div class="judul"><?= $baris['nama_tugas'] ?></div>
                    
                    <div class="info-detail">
                        📅 Deadline: <?= $tanggal_indo ?> | 📍 Kumpul: <?= $baris['tempat_kumpul'] ?>
                    </div>
                    
                    <div class="keterangan"><?= $baris['keterangan'] ?></div>
                    
                    <div class="aksi">
                        <?php if ($baris['status'] == 'belum') { ?>
                            <a href="UTS.php?status=selesai&id=<?= $baris['id'] ?>" class="btn-selesai">✔ Selesai</a>
                        <?php } else { ?>
                            <a href="UTS.php?status=belum&id=<?= $baris['id'] ?>" class="btn-batal">✖ Batal</a>
                        <?php } ?>
                        
                        <a href="UTS.php?edit=<?= $baris['id'] ?>" class="btn-edit">✎ Edit</a>
                        <a href="UTS.php?hapus=<?= $baris['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?');">🗑 Hapus</a>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </div>

</body>
</html>