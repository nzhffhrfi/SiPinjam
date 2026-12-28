<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · SiPinjam</title>
    <link href="/assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/app.css" rel="stylesheet">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-intro">
            <a class="brand brand-light" href="/"><span class="brand-mark">S</span><span>si<span class="brand-accent">pinjam</span></span></a>
            <div class="intro-copy">
                <span class="eyebrow">LAYANAN FASILITAS KAMPUS</span>
                <h1>Ruang untuk<br><em>ide-ide besar.</em></h1>
                <p>Kelola peminjaman ruang dan inventaris kampus dengan praktis, transparan, dan tanpa antre.</p>
                <div class="intro-points"><span>✳ Terjadwal dengan rapi</span><span>✳ Status transparan</span></div>
            </div>
            <div class="login-foot">Sistem Informasi Peminjaman Kampus · 2026</div>
        </section>
        <section class="login-panel">
            <div class="login-form-wrap">
                <div class="mobile-brand"><a class="brand" href="/"><span class="brand-mark">S</span><span>si<span class="brand-accent">pinjam</span></span></a></div>
                <div class="login-heading"><span class="eyebrow">SELAMAT DATANG</span><h2>Masuk ke akunmu</h2><p>Gunakan akun kampus untuk mengakses layanan.</p></div>
                <?php if (session()->getFlashdata('login_error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('login_error')) ?></div><?php endif ?>
                <?php if (session()->getFlashdata('errors')): ?><div class="alert alert-danger">Mohon isi nama pengguna dan kata sandi dengan benar.</div><?php endif ?>
                <form method="post" action="/login" class="login-form">
                    <?= csrf_field() ?>
                    <label for="username">Nama pengguna</label>
                    <input class="form-control" id="username" name="username" autocomplete="username" placeholder="Contoh: mahasiswa" value="<?= esc(old('username')) ?>" required>
                    <label for="password">Kata sandi</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                    <button class="btn btn-primary w-100 login-button" type="submit">Masuk <span>→</span></button>
                </form>
                <div class="demo-box"><strong>Akun demo</strong><?php if (ENVIRONMENT !== 'production'): ?><div><span>Admin</span><code>admin / sipinjam123</code></div><?php endif ?><div><span>Mahasiswa</span><code>mahasiswa / mahasiswa123</code></div></div>
                <p class="login-note">Dengan masuk, kamu menyetujui aturan penggunaan fasilitas kampus.</p>
            </div>
        </section>
    </main>
</body>
</html>
