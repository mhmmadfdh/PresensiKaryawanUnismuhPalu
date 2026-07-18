<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Presensi Universitas Muhammadiyah Palu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=' . filemtime(FCPATH . 'assets/css/style.css')) ?>">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo" style="margin-bottom: 20px;">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Universitas Muhammadiyah Palu" style="width: 80px; height: auto;">
                </div>
                <h1 style="font-size: 20px; line-height: 1.4;">Presensi<br>Universitas Muhammadiyah Palu</h1>
                <p>Silakan masuk untuk melanjutkan</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?= form_open('auth/login', ['class' => 'login-form']) ?>
                <div class="form-group">
                    <label for="user">
                        <i class="fas fa-id-card"></i> USER
                    </label>
                    <input type="text" id="user" name="user" class="form-control form-control-lg"
                           placeholder="Masukkan USER Anda" required autofocus
                           value="<?= set_value('user') ?>">
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-password-wrapper">
                        <input type="password" id="password" name="password" class="form-control form-control-lg"
                               placeholder="Masukkan Password" required>
                        <button type="button" class="btn-toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            <?= form_close() ?>

            <div class="login-footer">
                <p>&copy; <?= date('Y') ?> Universitas Muhammadiyah Palu</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
