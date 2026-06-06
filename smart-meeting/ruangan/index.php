<?php
session_start();
require_once '../config/database.php';

// Ambil data ruangan
$stmt = $pdo->query("SELECT * FROM m_ruangan ORDER BY id_ruangan ASC");
$data_ruangan = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ruangan - Smart Meeting</title>
    <style>
        :root {
            --primary: #f97316;
            --primary-hover: #ea580c;
            --success: #10b981;
            --success-hover: #059669;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --dark: #1e293b;
            --light: #fff7ed;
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
            background-color: #f8fafc;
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
            background-color: #fafafa;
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
            background-color: #fafafa;
        }

        .badge-kapasitas {
            display: inline-block;
            padding: 4px 10px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 20px;
            background-color: #ffedd5;
            color: #c2410c;
        }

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
        <h2>🚪 Data Master Ruang Rapat</h2>
        <div class="btn-actions-group">
            <a href="../index.php" class="btn btn-kembali">Dashboard</a>
            <a href="tambah.php" class="btn btn-tambah">+ Tambah Ruangan</a>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="100">ID Ruang</th>
                    <th>Nama Ruangan</th>
                    <th>Kapasitas Maksimal</th>
                    <th width="150" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_ruangan)): ?>
                    <?php foreach ($data_ruangan as $row): ?>
                        <tr>
                            <td style="font-weight: bold; color: #64748b;">#RM-<?= htmlspecialchars($row['id_ruangan']); ?></td>
                            <td style="font-weight: 500; color: var(--dark);"><?= htmlspecialchars($row['nama_ruangan']); ?></td>
                            <td><span class="badge-kapasitas"><?= htmlspecialchars($row['kapasitas']); ?> Orang</span></td>
                            <td style="text-align: center;">
                                <div class="action-links" style="justify-content: center;">
                                    <a href="edit.php?id=<?= $row['id_ruangan'] ?>" class="lnk-edit">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_ruangan'] ?>" onclick="return confirm('Yakin ingin menghapus ruangan ini?')" class="lnk-hapus">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada data ruangan terdaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>