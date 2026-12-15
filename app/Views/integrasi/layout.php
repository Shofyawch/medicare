<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Integrasi Farmasi') ?> · Rumah Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fa; }
        pre.json { font-size: .78rem; max-height: 240px; overflow: auto; background: #1e1e1e; color: #d4d4d4; padding: .6rem; border-radius: .4rem; margin: 0; }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">🏥 Rumah Sakit</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('resep-farmasi') ?>">Resep ke Farmasi</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('log-integrasi') ?>">Log Integrasi</a></li>
        </ul>
    </div>
</nav>
<main class="container pb-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
