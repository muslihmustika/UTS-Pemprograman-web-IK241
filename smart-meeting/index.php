<?php
session_start();
// Proteksi Halaman: Jika belum login, tendang kembali ke halaman login.php
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';

$error_msg = "";

// LOGIKA PROSES PENAMBAHAN BOOKING (CREATE)
if (isset($_POST['book_room'])) {
    $id_karyawan   = $_POST['id_karyawan'];
    $id_ruang      = $_POST['id_ruang'];
    $tanggal_rapat = $_POST['tanggal_rapat'];
    $jam_mulai     = $_POST['jam_mulai'];
    $jam_selesai   = $_POST['jam_selesai'];
    $agenda        = $_POST['agenda'];

    if ($jam_mulai >= $jam_selesai) {
        $error_msg = "Waktu pengerjaan terbalik! Jam mulai harus lebih awal dari jam selesai.";
    } else {
        // VALIDASI 1: Cek irisan waktu ruangan bentrok (Double Booking Prevention)
        $stmt = $pdo->prepare("SELECT b.*, k.divisi FROM t_booking b 
                               JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan 
                               WHERE b.id_ruang = ? AND b.tanggal_rapat = ? 
                               AND (? < b.jam_selesai AND ? > b.jam_mulai)");
        $stmt->execute([$id_ruang, $tanggal_rapat, $jam_mulai, $jam_selesai]);
        $bentrok_ruangan = $stmt->fetch();

        // VALIDASI 2: Cek double booking karyawan di jam yang sama
        $stmt2 = $pdo->prepare("SELECT * FROM t_booking WHERE id_karyawan = ? AND tanggal_rapat = ? 
                                AND (? < jam_selesai AND ? > jam_mulai)");
        $stmt2->execute([$id_karyawan, $tanggal_rapat, $jam_mulai, $jam_selesai]);
        $bentrok_karyawan = $stmt2->fetch();

        if ($bentrok_ruangan) {
            $error_msg = "Maaf, ruangan sudah digunakan oleh Divisi {$bentrok_ruangan['divisi']} untuk agenda {$bentrok_ruangan['agenda']}!";
        } elseif ($bentrok_karyawan) {
            $error_msg = "Karyawan tersebut sudah terdaftar pada agenda rapat lain di waktu yang sama!";
        } else {
            // Jika aman dari tabrakan jadwal, simpan ke database
            $ins = $pdo->prepare("INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, agenda, status) VALUES (?, ?, ?, ?, ?, ?, 'Pinjam')");
            $ins->execute([$id_karyawan, $id_ruang, $tanggal_rapat, $jam_mulai, $jam_selesai, $agenda]);
            header("Location: index.php");
            exit;
        }
    }
}

// MENGHITUNG DATA STATISTIK UNTUK KARTU INFORMASI (DASHBOARD)
$total_ruang = $pdo->query("SELECT COUNT(*) FROM m_ruangan")->fetchColumn();
$hari_ini = date('Y-m-d'); 
$sekarang = date('H:i:s');

// Cari tahu berapa ruangan yang sedang dipakai detik ini
$ruang_terpakai = $pdo->query("SELECT COUNT(DISTINCT id_ruang) FROM t_booking 
                               WHERE tanggal_rapat = '$hari_ini' 
                               AND '$sekarang' BETWEEN jam_mulai AND jam_selesai")->fetchColumn();
$ruang_bebas = max(0, $total_ruang - $ruang_terpakai);

// AMBIL LIST SELURUH DATA TRANSAKSI BOOKING (READ)
$bookings = $pdo->query("SELECT b.*, r.nama_ruangan, k.nama_karyawan, k.divisi 
                         FROM t_booking b 
                         JOIN m_ruangan r ON b.id_ruang = r.id_ruangan 
                         JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan 
                         ORDER BY b.tanggal_rapat ASC, b.jam_mulai ASC")->fetchAll();

include 'includes/header.php';
?>

<div style="text-align: right; margin-bottom: 10px;">
    <span>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</span>
    <a href="login.php" style="color: red; margin-left: 10px; text-decoration: none; font-weight: bold;" onclick="return confirm('Yakin ingin keluar aplikasi?')">Logout</a>
</div>

<?php if($error_msg): ?>
    <script>alert("<?= $error_msg ?>");</script>
<?php endif; ?>

<div class="grid-container">
    <div class="card">
        <h3>Total Ruangan</h3>
        <div class="value"><?= $total_ruang ?></div>
    </div>
    <div class="card">
        <h3>Ruangan Tersedia</h3>
        <div class="value" style="color: #2ecc71;"><?= $ruang_bebas ?></div>
    </div>
    <div class="card">
        <h3>Ruangan Digunakan</h3>
        <div class="value" style="color: #e74c3c;"><?= $ruang_terpakai ?></div>
    </div>
</div>

<div style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
    <a href="#form-peminjaman" class="btn btn-primary" style="text-decoration: none;">+ Tambah Peminjaman</a>
    <div>
        <label for="pilih_tanggal" style="font-weight: bold; color: #555;">Cari Jadwal (Filter Tanggal): </label>
        <input type="date" id="pilih_tanggal" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama Ruangan</th>
            <th>Nama Peminjam</th>
            <th>Divisi</th>
            <th>Agenda</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="tabel_booking">
        <?php if(count($bookings) > 0): ?>
            <?php $no=1; foreach($bookings as $b): ?>
            <tr class="item-booking" data-date="<?= $b['tanggal_rapat'] ?>">
                <td><?= $no++ ?></td>
                <td><?= $b['tanggal_rapat'] ?></td>
                <td><?= substr($b['jam_mulai'],0,5) ?> - <?= substr($b['jam_selesai'],0,5) ?></td>
                <td><?= htmlspecialchars($b['nama_ruangan']) ?></td>
                <td><?= htmlspecialchars($b['nama_karyawan']) ?></td>
                <td><?= htmlspecialchars($b['divisi']) ?></td>
                <td><?= htmlspecialchars($b['agenda']) ?></td>
                <td>
                    <a href="/booking/edit.php?id=<?= $b['id_booking'] ?>" class="btn btn-warning" style="text-decoration: none; font-size: 12px; padding: 5px 10px;">EDT</a>
                    <button class="btn btn-danger" style="font-size: 12px; padding: 5px 10px;" onclick="prosesHapus(<?= $b['id_booking'] ?>)">HPS</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center; color: #999; padding: 20px;">Belum ada jadwal peminjaman ruangan saat ini.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br><hr><br>

<div id="form-peminjaman" style="background: white; padding: 25px; border-radius: 8px; max-width: 550px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 5px;">
    <h3 style="margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px;">Formulir Tambah Peminjaman</h3>
    <form method="POST" action="">
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Tanggal Rapat</label>
            <input type="date" name="tanggal_rapat" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
        </div>
        
        <div style="display: flex; gap: 15px; margin-bottom: 12px;">
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Jam Mulai</label>
                <input type="time" name="jam_mulai" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
            </div>
            <div style="flex: 1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Jam Selesai</label>
                <input type="time" name="jam_selesai" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
            </div>
        </div>
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Peminjam (Karyawan)</label>
            <select name="id_karyawan" id="pilih_karyawan" onchange="isiOtomatisDivisi()" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px;">
                <option value="">-- Pilih Karyawan --</option>
                <?php
                $karyawans = $pdo->query("SELECT * FROM m_karyawan")->fetchAll();
                foreach($karyawans as $k) {
                    echo "<option value='{$k['id_karyawan']}' data-divisi='{$k['divisi']}'>{$k['nama_karyawan']}</option>";
                }
                ?>
            </select>
        </div>

        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Divisi</label>
            <input type="text" id="divisi_auto" disabled style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px; background: #e9ecef; box-sizing: border-box;" placeholder="Otomatis terisi ketika karyawan dipilih">
        </div>
        
        <div style="margin-bottom: 12px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Pilih Ruangan</label>
            <select name="id_ruang" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px;">
                <option value="">-- Pilih Ruang Rapat --</option>
                <?php
                $ruangans = $pdo->query("SELECT * FROM m_ruangan")->fetchAll();
                foreach($ruangans as $r) {
                    echo "<option value='{$r['id_ruangan']}'>{$r['nama_ruangan']} (Kapasitas: {$r['kapasitas']} Orang)</option>";
                }
                ?>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Agenda Perjumpaan</label>
            <input type="text" name="agenda" required placeholder="Contoh: Sinkronisasi Sprint Mingguan" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius:4px; box-sizing: border-box;">
        </div>
        
        <button type="submit" name="book_room" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 15px;">Simpan Agenda Peminjaman</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>