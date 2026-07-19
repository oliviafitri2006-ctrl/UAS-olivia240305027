<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: portofolio.php");
    exit;
}

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tbl_skill (
    id_skill INT AUTO_INCREMENT PRIMARY KEY,
    nama_skill VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL
)");

$gambarCheck = mysqli_query($koneksi, "SHOW COLUMNS FROM tbl_skill LIKE 'gambar'");
if (mysqli_num_rows($gambarCheck) === 0) {
    mysqli_query($koneksi, "ALTER TABLE tbl_skill ADD COLUMN gambar VARCHAR(255) NOT NULL DEFAULT ''");
}

$iconCheck = mysqli_query($koneksi, "SHOW COLUMNS FROM tbl_skill LIKE 'icon'");
if (mysqli_num_rows($iconCheck) === 0) {
    mysqli_query($koneksi, "ALTER TABLE tbl_skill ADD COLUMN icon VARCHAR(255) NOT NULL DEFAULT ''");
}

$result = mysqli_query($koneksi, "SELECT * FROM tbl_skill ORDER BY id_skill DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Skills</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container py-5">

    <h2 class="text-center">My Skills</h2>
    <p class="text-center mb-4">
        Berikut beberapa hasil desain dan produk cetak yang pernah saya kerjakan.
    </p>

    <div class="text-center mb-4">
        <a href="skill_gallery.php" class="btn btn-primary">Upload Foto Baru</a>
    </div>

    <div class="row justify-content-center g-4">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    $gambarPath = '';
                    if (!empty($row['gambar'])) {
                        $gambarPath = $row['gambar'];
                    } elseif (!empty($row['icon'])) {
                        $gambarPath = $row['icon'];
                    } else {
                        $gambarPath = 'uploads/skills/default.jpg';
                    }

                    $namaSkill = isset($row['nama_skill']) ? $row['nama_skill'] : '';
                    $deskripsi = isset($row['deskripsi']) ? $row['deskripsi'] : '';
                ?>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="card shadow h-100">
                        <img src="<?php echo $gambarPath; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($namaSkill); ?>" style="height:220px; object-fit:cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo htmlspecialchars($namaSkill); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($deskripsi); ?></p>
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <a href="skill_gallery.php?edit_id=<?php echo $row['id_skill']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="skill_gallery.php?hapus=<?php echo $row['id_skill']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus foto ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">Belum ada foto skill.</div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5">
        <a href="portofolio.php" class="btn btn-primary">
            ← Kembali ke Portofolio
        </a>
    </div>

</div>

</body>
</html>