<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tbl_skill (
    id_skill INT AUTO_INCREMENT PRIMARY KEY,
    nama_skill VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    icon VARCHAR(100) NOT NULL
)");

$editSkill = null;
if (isset($_GET['edit_id'])) {
    $id = (int)$_GET['edit_id'];
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_skill WHERE id_skill=$id");
    if ($row = mysqli_fetch_assoc($result)) {
        $editSkill = $row;
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM tbl_skill ORDER BY id_skill DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Skill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Kelola Skill</h2>
        <a href="../admin.php" class="btn btn-outline-secondary">← Kembali</a>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">
            Data skill berhasil <?php echo htmlspecialchars($_GET['status']); ?>.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">
                <?php echo $editSkill ? 'Edit Skill' : 'Tambah Skill'; ?>
            </h5>
            <form action="proses_skill.php" method="POST">
                <input type="hidden" name="action" value="<?php echo $editSkill ? 'edit' : 'tambah'; ?>">
                <?php if ($editSkill): ?>
                    <input type="hidden" name="id_skill" value="<?php echo $editSkill['id_skill']; ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Skill</label>
                        <input type="text" name="nama_skill" class="form-control" value="<?php echo htmlspecialchars($editSkill['nama_skill'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" value="<?php echo htmlspecialchars($editSkill['deskripsi'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Icon</label>
                        <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars($editSkill['icon'] ?? ''); ?>" placeholder="Contoh: bi-palette" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <?php echo $editSkill ? 'Simpan Perubahan' : 'Tambah Skill'; ?>
                </button>
                <?php if ($editSkill): ?>
                    <a href="data_skill.php" class="btn btn-secondary mt-3">Batal</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Daftar Skill</h5>
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Icon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_skill']); ?></td>
                                <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                                <td><?php echo htmlspecialchars($row['icon']); ?></td>
                                <td>
                                    <a href="data_skill.php?edit_id=<?php echo $row['id_skill']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="proses_skill.php?action=hapus&id=<?php echo $row['id_skill']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data skill.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
