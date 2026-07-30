<?php
include_once("config.php");

// 1. Ambil kata kunci pencarian jika ada
$keyword = "";
if (isset($_GET['search']) && $_GET['search'] != '') {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['search']);
    $query = "SELECT * FROM Patients 
              WHERE mrn LIKE '%$keyword%' OR full_name LIKE '%$keyword%' 
              ORDER BY patient_id DESC";
} else {
    $query = "SELECT * FROM Patients ORDER BY patient_id DESC";
}

$result = mysqli_query($koneksi, $query);

// 2. Hitung statistik ringkas untuk Stat Cards
$total_patients = mysqli_num_rows(mysqli_query($koneksi, "SELECT patient_id FROM Patients"));
$total_male     = mysqli_num_rows(mysqli_query($koneksi, "SELECT patient_id FROM Patients WHERE gender='M'"));
$total_female   = mysqli_num_rows(mysqli_query($koneksi, "SELECT patient_id FROM Patients WHERE gender='F'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIS Core - Data Master Pasien</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        
        body { 
            background: #090d16; 
            color: #f1f5f9; 
            min-height: 100vh; 
            padding: 30px 20px;
            background-image: 
                radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(99, 102, 241, 0.12) 0px, transparent 50%);
        }

        .container { max-width: 1200px; margin: 0 auto; }

        /* HEADER SECTION */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 20px;
        }

        .brand-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 12px;
            height: 28px;
            background: linear-gradient(180deg, #38bdf8, #818cf8);
            border-radius: 4px;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.5);
        }

        .brand-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            background: linear-gradient(90deg, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-title p {
            color: #64748b;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.5), transparent);
        }

        .stat-card .label { font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .value { font-size: 2rem; font-weight: 700; color: #f8fafc; margin-top: 6px; }

        /* ACTION BAR & SEARCH */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-add {
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #ffffff;
            padding: 12px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 20px rgba(2, 132, 199, 0.3);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(2, 132, 199, 0.5);
        }

        .search-box {
            display: flex;
            gap: 8px;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 4px 6px 4px 16px;
            border-radius: 10px;
            width: 100%;
            max-width: 360px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            color: #f8fafc;
            width: 100%;
            font-size: 0.9rem;
        }

        .search-box button {
            background: #1e293b;
            color: #38bdf8;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .search-box button:hover { background: #334155; }

        /* DATA TABLE */
        .table-container {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(30, 41, 59, 0.8);
            color: #94a3b8;
            padding: 16px 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            font-size: 0.9rem;
            color: #e2e8f0;
        }

        tr:hover {
            background: rgba(56, 189, 248, 0.03);
        }

        /* BADGES & BUTTONS */
        .badge-mrn {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            padding: 4px 10px;
            border-radius: 6px;
            font-family: monospace;
            font-weight: 600;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }

        .gender-tag {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .gender-m { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
        .gender-f { background: rgba(236, 72, 153, 0.15); color: #f472b6; border: 1px solid rgba(236, 72, 153, 0.3); }

        .btn-action {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-edit { background: rgba(14, 165, 233, 0.15); color: #38bdf8; margin-right: 6px; }
        .btn-edit:hover { background: rgba(14, 165, 233, 0.3); }

        .btn-delete { background: rgba(244, 63, 94, 0.15); color: #fb7185; }
        .btn-delete:hover { background: rgba(244, 63, 94, 0.3); }
    </style>
</head>
<body>

<div class="container">
    <!-- HEADER -->
    <div class="header">
        <div class="brand-title">
            <div class="brand-logo"></div>
            <div>
                <h1>LABORATORY CORE</h1>
                <p>LIS Master Patient Database</p>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="label">Total Terregistrasi</div>
            <div class="value"><?= $total_patients; ?> <span style="font-size:0.9rem; color:#64748b;">Pasien</span></div>
        </div>
        <div class="stat-card">
            <div class="label">Laki-Laki (Male)</div>
            <div class="value" style="color: #60a5fa;"><?= $total_male; ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Perempuan (Female)</div>
            <div class="value" style="color: #f472b6;"><?= $total_female; ?></div>
        </div>
    </div>

    <!-- ACTION BAR -->
    <div class="action-bar">
        <a href="add.php" class="btn-add">
            <span>+</span> Registrasi Pasien
        </a>

        <form method="GET" action="" class="search-box">
            <input type="text" name="search" placeholder="Cari No. RM / Nama Pasien..." value="<?= htmlspecialchars($keyword); ?>" autocomplete="off">
            <button type="submit">Cari</button>
        </form>
    </div>

    <!-- TABLE DATA -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No. Rekam Medis</th>
                    <th>Nama Lengkap</th>
                    <th>Gender</th>
                    <th>Tanggal Lahir</th>
                    <th>Tgl Terdaftar</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($data = mysqli_fetch_array($result)): ?>
                    <tr>
                        <td><span class="badge-mrn"><?= htmlspecialchars($data['mrn']); ?></span></td>
                        <td style="font-weight: 600; color: #f8fafc;"><?= htmlspecialchars($data['full_name']); ?></td>
                        <td>
                            <?php if($data['gender'] == 'M'): ?>
                                <span class="gender-tag gender-m">♂ Laki-laki</span>
                            <?php else: ?>
                                <span class="gender-tag gender-f">♀ Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($data['birth_date'])); ?></td>
                        <td style="color: #64748b; font-size: 0.85rem;"><?= date('d/m/Y H:i', strtotime($data['created_at'])); ?></td>
                        <td style="text-align: right;">
                            <a href="edit.php?id=<?= $data['patient_id']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $data['patient_id']; ?>" class="btn-action btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 40px; color: #64748b;">
                            Data pasien tidak ditemukan atau belum ada rekord tersimpan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>