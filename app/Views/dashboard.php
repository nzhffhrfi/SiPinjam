<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <title>Dashboard · SiPinjam</title>
    <link href="/assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/icons.css" rel="stylesheet">
    <link href="/assets/app.css" rel="stylesheet">
</head>
<body class="dashboard-page" data-role="<?= esc(session()->get('role')) ?>">
    <aside class="sidebar">
        <a class="brand" href="/"><span class="brand-mark">S</span><span>si<span class="brand-accent">pinjam</span></span></a>
        <div class="sidebar-label">MENU UTAMA</div>
        <a class="nav-link active" href="#overview"><i class="bi bi-grid-1x2"></i> Ringkasan</a>
        <a class="nav-link" href="#resources"><i class="bi bi-building"></i> Ruang & inventaris</a>
        <a class="nav-link" href="#bookings"><i class="bi bi-calendar2-check"></i> Peminjaman</a>
        <div class="sidebar-bottom">
            <div class="help-card"><span class="help-icon"><i class="bi bi-chat-square-text"></i></span><strong>Butuh bantuan?</strong><p>Hubungi layanan sarana kampus.</p><a href="mailto:sarana@kampus.ac.id">Hubungi kami <i class="bi bi-arrow-up-right"></i></a></div>
            <div class="profile-row"><span class="avatar" id="user-avatar">S</span><div class="profile-copy"><strong><?= esc(session()->get('full_name')) ?></strong><span><?= session()->get('role') === 'admin' ? 'Administrator' : 'Mahasiswa' ?></span></div><form method="post" action="/logout"><?= csrf_field() ?><button class="icon-button" title="Keluar" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></button></form></div>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar"><button class="menu-toggle" id="menu-toggle" aria-label="Buka menu"><i class="bi bi-list"></i></button><div class="breadcrumb-line"><span>Beranda</span><i class="bi bi-chevron-right"></i><strong>Ringkasan</strong></div><div class="topbar-right"><span class="today-label"><i class="bi bi-calendar3"></i> <span id="today-label"></span></span><span class="top-avatar"><?= esc(strtoupper(substr(session()->get('full_name'), 0, 1))) ?></span></div></header>
        <section class="welcome-row" id="overview"><div><span class="eyebrow">PORTAL FASILITAS KAMPUS</span><h1>Halo, <?= esc(explode(' ', session()->get('full_name'))[0]) ?> <span class="wave">✳</span></h1><p>Semua kebutuhan ruang dan perlengkapan kampus, dalam satu tempat.</p></div><button class="btn btn-primary request-button" data-bs-toggle="modal" data-bs-target="#bookingModal"><i class="bi bi-plus-lg"></i> Buat peminjaman</button></section>
        <section class="stats-grid" aria-label="Statistik fasilitas">
            <article class="stat-card"><div class="stat-top"><span>Total fasilitas</span><span class="stat-icon lavender"><i class="bi bi-boxes"></i></span></div><strong id="stat-total">—</strong><small>Ruang dan inventaris</small></article>
            <article class="stat-card"><div class="stat-top"><span>Ruang tersedia</span><span class="stat-icon mint"><i class="bi bi-door-open"></i></span></div><strong id="stat-rooms">—</strong><small>Siap untuk kegiatanmu</small></article>
            <article class="stat-card"><div class="stat-top"><span>Inventaris</span><span class="stat-icon peach"><i class="bi bi-camera"></i></span></div><strong id="stat-inventory">—</strong><small>Jenis perlengkapan</small></article>
            <article class="stat-card"><div class="stat-top"><span>Menunggu persetujuan</span><span class="stat-icon sky"><i class="bi bi-hourglass-split"></i></span></div><strong id="stat-pending">—</strong><small>Permintaan peminjaman</small></article>
        </section>
        <section class="content-section" id="resources">
            <div class="section-heading"><div><span class="eyebrow">JELAJAHI FASILITAS</span><h2>Ruang & inventaris</h2><p>Pilih fasilitas yang sesuai dengan kebutuhan kegiatanmu.</p></div><div class="section-actions"><select class="form-select filter-select" id="resource-filter" aria-label="Filter fasilitas"><option value="Semua">Semua fasilitas</option><option value="Ruangan">Ruangan</option><option value="Inventaris">Inventaris</option></select><?php if (session()->get('role') === 'admin'): ?><button class="btn btn-outline-primary" id="add-resource"><i class="bi bi-plus-lg"></i> Tambah fasilitas</button><?php endif ?></div></div>
            <div class="resource-grid" id="resource-list"><div class="loading-state">Memuat fasilitas...</div></div>
        </section>
        <section class="content-section bookings-section" id="bookings">
            <div class="section-heading"><div><span class="eyebrow">AKTIVITAS TERBARU</span><h2>Daftar peminjaman</h2><p>Pantau status permintaan fasilitas kampus.</p></div><span class="live-indicator"><i></i> Diperbarui langsung</span></div>
            <div class="table-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>FASILITAS</th><?php if (session()->get('role') === 'admin'): ?><th>PEMINJAM</th><?php endif ?><th>TANGGAL</th><th>KEPERLUAN</th><th>STATUS</th><th></th></tr></thead><tbody id="booking-list"><tr><td colspan="6" class="empty-cell">Memuat peminjaman...</td></tr></tbody></table></div></div>
        </section>
        <footer class="page-footer"><span>© 2026 SiPinjam · Layanan fasilitas kampus</span><span>Dibuat untuk aktivitas kampus yang lebih mudah <i class="bi bi-heart-fill"></i></span></footer>
    </main>

    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><div><span class="eyebrow">FORMULIR DIGITAL</span><h3 class="modal-title">Ajukan peminjaman</h3></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><form id="booking-form"><div class="modal-body"><div class="form-alert" id="booking-alert"></div><label class="form-label" for="booking-resource">Fasilitas</label><select class="form-select" name="resource_id" id="booking-resource" required></select><div class="row g-3 mt-1"><div class="col-6"><label class="form-label" for="start-date">Tanggal mulai</label><input class="form-control" id="start-date" type="date" name="start_date" required></div><div class="col-6"><label class="form-label" for="end-date">Tanggal selesai</label><input class="form-control" id="end-date" type="date" name="end_date" required></div></div><div class="mt-3"><label class="form-label" for="booking-quantity">Jumlah inventaris</label><input class="form-control" id="booking-quantity" type="number" min="1" value="1" name="quantity" required><small class="form-hint">Untuk peminjaman ruangan, jumlah otomatis satu.</small></div><div class="mt-3"><label class="form-label" for="purpose">Keperluan</label><textarea class="form-control" id="purpose" name="purpose" rows="3" maxlength="250" placeholder="Jelaskan singkat kegiatan atau keperluanmu" required></textarea></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Kirim permintaan <i class="bi bi-arrow-right"></i></button></div></form></div></div></div>

    <?php if (session()->get('role') === 'admin'): ?>
    <div class="modal fade" id="resourceModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><div><span class="eyebrow">KATALOG FASILITAS</span><h3 class="modal-title" id="resource-modal-title">Tambah fasilitas</h3></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><form id="resource-form"><div class="modal-body"><div class="form-alert" id="resource-alert"></div><input type="hidden" id="resource-id"><label class="form-label" for="resource-name">Nama fasilitas</label><input class="form-control" id="resource-name" name="name" minlength="3" maxlength="100" required><div class="row g-3 mt-1"><div class="col-6"><label class="form-label" for="resource-category">Kategori</label><select class="form-select" id="resource-category" name="category"><option>Ruangan</option><option>Inventaris</option></select></div><div class="col-6"><label class="form-label" for="resource-quantity">Jumlah tersedia</label><input class="form-control" id="resource-quantity" type="number" min="1" name="quantity" value="1" required></div></div><div class="mt-3"><label class="form-label" for="resource-location">Lokasi pengambilan</label><input class="form-control" id="resource-location" name="location" maxlength="120" required></div><div class="mt-3"><label class="form-label" for="resource-description">Deskripsi</label><textarea class="form-control" id="resource-description" name="description" maxlength="500" rows="3"></textarea></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan fasilitas</button></div></form></div></div></div>
    <?php endif ?>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div id="app-toast" class="toast border-0" role="status" aria-live="polite"><div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button></div></div></div>
    <script src="/assets/vendor/jquery/jquery.js"></script>
    <script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/assets/app.js"></script>
</body>
</html>
