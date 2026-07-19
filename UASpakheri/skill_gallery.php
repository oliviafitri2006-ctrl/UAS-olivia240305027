<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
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

if (isset($_POST['upload'])) {
    $judul = mysqli_real_escape_string($koneksi, trim($_POST['nama_skill']));
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

    $targetDir = "uploads/skills/";
    $fileName = time() . '_' . basename($_FILES['gambar']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
        mysqli_query($koneksi, "INSERT INTO tbl_skill (nama_skill, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$targetFile')");
        header("Location: skill_gallery.php?status=uploaded");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tbl_skill WHERE id_skill=$id");
    header("Location: skill_gallery.php?status=deleted");
    exit;
}

if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $judul = mysqli_real_escape_string($koneksi, trim($_POST['nama_skill']));
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "uploads/skills/";
        $fileName = time() . '_' . basename($_FILES['gambar']['name']);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile);
        mysqli_query($koneksi, "UPDATE tbl_skill SET nama_skill='$judul', deskripsi='$deskripsi', gambar='$targetFile' WHERE id_skill=$id");
    } else {
        mysqli_query($koneksi, "UPDATE tbl_skill SET nama_skill='$judul', deskripsi='$deskripsi' WHERE id_skill=$id");
    }

    header("Location: skill_gallery.php?status=edited");
    exit;
}

$editData = null;
if (isset($_GET['edit_id'])) {
    $id = (int)$_GET['edit_id'];
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_skill WHERE id_skill=$id");
    $editData = mysqli_fetch_assoc($result);
}

$result = mysqli_query($koneksi, "SELECT * FROM tbl_skill ORDER BY id_skill DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Kelola Gallery Skills</h2>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">Data berhasil diproses.</div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h5><?php echo $editData ? 'Edit Foto' : 'Upload Foto'; ?></h5>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?php echo $editData['id_skill']; ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label class="form-label">Nama Skill</label>
                <input type="text" name="nama_skill" class="form-control" value="<?php echo htmlspecialchars($editData['nama_skill'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="deskripsi" class="form-control" value="<?php echo htmlspecialchars($editData['deskripsi'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Pilih Gambar</label>
                <input type="file" name="gambar" class="form-control" <?php echo $editData ? '' : 'required'; ?>>
            </div>
            <button type="submit" name="<?php echo $editData ? 'edit' : 'upload'; ?>" class="btn btn-primary">
                <?php echo $editData ? 'Simpan Perubahan' : 'Upload'; ?>
            </button>
            <?php if ($editData): ?>
                <a href="skill_gallery.php" class="btn btn-secondary">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <img src="<?php echo !empty($row['gambar']) ? $row['gambar'] : 'uploads/skills/default.jpg'; ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['nama_skill']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                        <div class="d-flex gap-2">
                            <a href="skill_gallery.php?edit_id=<?php echo $row['id_skill']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="skill_gallery.php?hapus=<?php echo $row['id_skill']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
