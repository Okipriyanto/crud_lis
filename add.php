<?php
include_once("config.php");

$error_msg = "";

if (isset($_POST['Submit'])) {
    $mrn        = mysqli_real_escape_string($koneksi, $_POST['mrn']);
    $full_name  = mysqli_real_escape_string($koneksi, $_POST['full_name']);
    $gender     = mysqli_real_escape_string($koneksi, $_POST['gender']);
    $birth_date = mysqli_real_escape_string($koneksi, $_POST['birth_date']);

    $query = "INSERT INTO Patients(mrn, full_name, gender, birth_date) 
              VALUES('$mrn', '$full_name', '$gender', '$birth_date')";
    
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        $error_msg = "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien Baru - LIS System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; color: #334155; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .card { background: #ffffff; width: 100%; max-width: 500px; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #0f172a, #1e293b); color: #ffffff; padding: 24px; text-align: center; }
        .card-header h2 { font-size: 1.5rem; font-weight: 600; letter-spacing: 0.5px; }
        .card-header p { color: #94a3b8; font-size: 0.875rem; margin-top: 4px; }
        
        .card-body { padding: 28px; }
        
        .alert-danger { background-color: #fef2f2; border-left: 4px solid #ef4444; color: #b91c1c; padding: 12px 16px; border-radius: 6px; font-size: 0.875rem; margin-bottom: 20px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.875rem; color: #475569; margin-bottom: 8px; }
        
        .form-control { width: 100%; padding: 12px 14px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; color: #1e293b; outline: none; transition: all 0.2s ease-in-out; background-color: #f8fafc; }
        .form-control:focus { border-color: #0284c7; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15); }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        
        .btn-group { display: flex; gap: 12px; margin-top: 28px; }
        .btn { flex: 1; padding: 12px; text-align: center; border-radius: 8px; font-weight: 600; font-size: 0.95rem; text-decoration: none; cursor: pointer; border: none; transition: all 0.2s ease; }
        
        .btn-primary { background-color: #0284c7; color: white; box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.3); }
        .btn-primary:hover { background-color: #0369a1; transform: translateY(-1px); }
        
        .btn-secondary { background-color: #e2e8f0; color: #475569; }
        .btn-secondary:hover { background-color: #cbd5e1; color: #1e293b; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>+ Registrasi Pasien Baru</h2>
        <p>Sistem Informasi Laboratorium (LIS)</p>
    </div>
    
    <div class="card-body">
        <?php if(!empty($error_msg)): ?>
            <div class="alert-danger"><?= $error_msg; ?></div>
        <?php endif; ?>

        <form action="add.php" method="post">
            <div class="form-group">
                <label for="mrn">No. Rekam Medis (MRN)</label>
                <input type="text" id="mrn" name="mrn" class="form-control" placeholder="Contoh: RM-2026-001" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="full_name">Nama Lengkap Pasien</label>
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Masukkan nama lengkap" required autocomplete="off">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="gender">Jenis Kelamin</label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="M">Laki-laki (M)</option>
                        <option value="F">Perempuan (F)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="birth_date">Tanggal Lahir</label>
                    <input type="date" id="birth_date" name="birth_date" class="form-control" required>
                </div>
            </div>

            <div class="btn-group">
                <a href="index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" name="Submit" class="btn btn-primary">Simpan Pasien</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>