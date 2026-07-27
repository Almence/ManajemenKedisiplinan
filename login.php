<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GoDiscipline</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <h2>Go<span>Discipline</span></h2>
            </div>

            <div class="login-header">
                <h1>Masuk Akun</h1>
                <p>Sistem Manajemen Kedisiplinan Siswa</p>
            </div>

            <?php if(isset($_GET["error"])): ?>
                <div class="error">❌ Role tidak sesuai</div>
            <?php endif; ?>
            <?php if(isset($_GET["error2"])): ?>
                <div class="error">❌ Username atau password salah!</div>
            <?php endif; ?>
            <?php if(isset($_GET["error3"])): ?>
                <div class="error">❌ User tidak ditemukan</div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="role">Pilih Role</label>
                    <select name="role" id="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="Admin">Admin</option>
                        <option value="BK">Guru</option>
                        <option value="Siswa">Siswa</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kode_user">Kode User / NIS</label>
                    <input type="text" id="kode_user" name="kode_user" placeholder="Masukkan kode user" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>