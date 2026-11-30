<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — SPK Harga Jual Bakso Onny</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: #F8F4F3;
    display: flex;
    align-items: stretch;
}

/* ── LEFT PANEL (Brand) ─────────────────────────── */
.login-left {
    width: 45%;
    background: linear-gradient(160deg, #A93226 0%, #C0392B 45%, #E74C3C 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 50px;
    position: relative;
    overflow: hidden;
}

.login-left::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 380px; height: 380px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}
.login-left::after {
    content: '';
    position: absolute;
    bottom: -80px; left: -80px;
    width: 280px; height: 280px;
    background: rgba(243,156,18,0.12);
    border-radius: 50%;
}

.brand-logo {
    width: 90px; height: 90px;
    background: rgba(255,255,255,0.15);
    border: 2px solid rgba(255,255,255,0.30);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    color: #F39C12;
    margin-bottom: 32px;
    backdrop-filter: blur(8px);
    position: relative;
    z-index: 1;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.brand-title {
    color: #fff;
    font-size: 28px;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-align: center;
    position: relative;
    z-index: 1;
    line-height: 1.2;
}

.brand-subtitle {
    color: rgba(255,255,255,0.78);
    font-size: 14px;
    margin-top: 12px;
    text-align: center;
    position: relative;
    z-index: 1;
    line-height: 1.7;
    max-width: 280px;
}

.brand-features {
    margin-top: 48px;
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 300px;
}

.brand-feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: rgba(255,255,255,0.10);
    border-radius: 10px;
    margin-bottom: 10px;
    border: 1px solid rgba(255,255,255,0.14);
}

.brand-feature-item i {
    font-size: 18px;
    color: #F39C12;
    flex-shrink: 0;
}

.brand-feature-item span {
    color: rgba(255,255,255,0.88);
    font-size: 13px;
    font-weight: 500;
}

/* ── RIGHT PANEL (Form) ─────────────────────────── */
.login-right {
    flex: 1;
    background: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 50px;
}

.login-form-box {
    width: 100%;
    max-width: 400px;
}

.form-header {
    margin-bottom: 36px;
}

.form-header .welcome-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FDEDED;
    color: #C0392B;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.form-header h2 {
    font-size: 26px;
    font-weight: 800;
    color: #1A1A2E;
    line-height: 1.2;
    margin-bottom: 8px;
}

.form-header p {
    color: #6B7280;
    font-size: 14px;
}

.alert-error {
    background: #FDEDED;
    color: #C0392B;
    border: 1px solid #F5B7B1;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group { margin-bottom: 20px; }

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 7px;
}

.input-wrapper {
    position: relative;
}

.input-wrapper i.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9CA3AF;
    font-size: 16px;
    pointer-events: none;
}

.input-wrapper input {
    width: 100%;
    padding: 12px 14px 12px 42px;
    border: 1.5px solid #E8DEDD;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    color: #1A1A2E;
    background: #FAFAFA;
    transition: all 0.2s ease;
    outline: none;
}

.input-wrapper input:focus {
    border-color: #C0392B;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(192,57,43,0.10);
}

.input-wrapper input::placeholder {
    color: #C4B5B3;
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #C0392B, #E74C3C);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 8px;
    transition: all 0.25s ease;
    letter-spacing: 0.3px;
    box-shadow: 0 4px 16px rgba(192,57,43,0.25);
}

.btn-login:hover {
    background: linear-gradient(135deg, #A93226, #C0392B);
    box-shadow: 0 8px 24px rgba(192,57,43,0.38);
    transform: translateY(-2px);
}

.btn-login:active { transform: translateY(0); }

.login-divider {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 24px 0;
    color: #D1C5C4;
    font-size: 12px;
}
.login-divider::before, .login-divider::after {
    content: '';
    flex: 1;
    border-top: 1px solid #EDE8E7;
}

.login-info-box {
    background: #F8F4F3;
    border: 1px solid #EDE8E7;
    border-radius: 10px;
    padding: 14px 18px;
    font-size: 12.5px;
    color: #6B7280;
    line-height: 1.8;
}

.login-info-box i { color: #C0392B; margin-right: 4px; }

.form-footer {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #F0EAEA;
    text-align: center;
    color: #9CA3AF;
    font-size: 12px;
}

.form-footer strong { color: #C0392B; }

/* ── Responsive ─────────────────────────── */
@media (max-width: 768px) {
    body { flex-direction: column; }
    .login-left {
        width: 100%;
        padding: 40px 30px;
        min-height: 220px;
    }
    .brand-features { display: none; }
    .login-right { padding: 40px 24px; }
}
</style>
</head>
<body>

<!-- LEFT: Brand Panel -->
<div class="login-left">
    <div class="brand-logo">
        <i class="bi bi-shop-window"></i>
    </div>
    <div class="brand-title">SPK BAKSO ONNY</div>
    <div class="brand-subtitle">
        Sistem Pendukung Keputusan<br>Penentuan Harga Jual Produk
    </div>

    <div class="brand-features">
        <div class="brand-feature-item">
            <i class="bi bi-calculator-fill"></i>
            <span>Metode Simple Additive Weighting</span>
        </div>
        <div class="brand-feature-item">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Analisis Multi-Kriteria Terstruktur</span>
        </div>
        <div class="brand-feature-item">
            <i class="bi bi-currency-dollar"></i>
            <span>Estimasi Harga Jual Optimal</span>
        </div>
        <div class="brand-feature-item">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Laporan &amp; Cetak PDF Otomatis</span>
        </div>
    </div>
</div>

<!-- RIGHT: Form Panel -->
<div class="login-right">
    <div class="login-form-box">

        <div class="form-header">
            <div class="welcome-tag">
                <i class="bi bi-shield-check-fill"></i> Akses Sistem
            </div>
            <h2>Masuk ke Dashboard</h2>
            <p>Silakan masukkan kredensial Anda untuk melanjutkan</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            Username atau password salah. Silakan coba lagi.
        </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <i class="bi bi-person-fill input-icon"></i>
                    <input type="text" id="username" name="username"
                           placeholder="Masukkan username Anda" required autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password Anda" required autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> &nbsp;Masuk ke Sistem
            </button>

        </form>

        <div class="login-divider">Info Sistem</div>

        <div class="login-info-box">
            <i class="bi bi-info-circle-fill"></i>
            Sistem ini digunakan oleh admin <strong>UMKM Bakso Onny</strong>
            untuk menentukan harga jual produk secara objektif menggunakan
            metode <strong>SAW</strong>. Hubungi pengelola jika lupa akses.
        </div>

        <div class="form-footer">
            &copy; 2025 <strong>UMKM Bakso Onny</strong> &mdash; Powered by Metode SAW
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>