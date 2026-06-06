
<?php
session_start();
require_once '../config/database.php';

// Ambil data karyawan
$stmt = $pdo->query("SELECT * FROM m_karyawan ORDER BY nik ASC");
$data_karyawan = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karyawan - Smart Meeting</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success: #10b981;
            --success-hover: #059669;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --dark: #1e293b;
            --light: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #f1f5f9;
            color: var(--dark);
        }

        .container {
            max-width: 1000px;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            margin: auto;
        }

        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border);
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Tombol Akses */
        .btn-actions-group {
            display: flex;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-kembali {
            background-color: transparent;
            color: #64748b;
            border: 1px solid var(--border);
        }

        .btn-kembali:hover {
            background-color: var(--light);
            color: var(--dark);
        }

        .btn-tambah {
            background-color: var(--primary);
            color: white;
        }

        .btn-tambah:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        /* Desain Tabel Modern */
        .table-responsive {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 15px;
        }

        th {
            background-color: var(--light);
            color: #64748b;
            padding: 14px 18px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border);
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            background-color: white;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        /* Label Badge Divisi */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            background-color: #e0f2fe;
            color: #0369a1;
        }

        /* Link Aksi Edit & Hapus Custom */
        .action-links {
            display: flex;
            gap: 15px;
        }

        .lnk-edit {
            color: var(--success);
            text-decoration: none;
            font-weight: 600;
        }

        .lnk-edit:hover {
            color: var(--success-hover);
            text-decoration: underline;
        }

        .lnk-hapus {
            color: var(--danger);
            text-decoration: none;
            font-weight: 600;
        }

        .lnk-hapus:hover {
            color: var(--danger-hover);
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-wrapper">
        <h2>👥 Data Master Karyawan</h2>
        <div class="btn-actions-group">
            <a href="../index.php" class="btn btn-kembali">Dashboard</a>
            <a href="tambah.php" class="btn btn-tambah">+ Tambah Karyawan</a>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Divisi</th>
                    <th width="150" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_karyawan)): ?>
                    <?php $no = 1; foreach ($data_karyawan as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td style="font-weight: 600; color: #475569;"><?= htmlspecialchars($row['nik']); ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                            <td><span class="badge"><?= htmlspecialchars($row['divisi']); ?></span></td>
                            <td style="text-align: center;">
                                <div class="action-links" style="justify-content: center;">
                                    <a href="edit.php?nik=<?= $row['nik'] ?>" class="lnk-edit">Edit</a>
                                    <a href="hapus.php?nik=<?= $row['nik'] ?>" onclick="return confirm('Yakin ingin menghapus karyawan ini?')" class="lnk-hapus">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada data karyawan di sistem ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>