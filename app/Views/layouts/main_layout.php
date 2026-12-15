<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> | MediCare</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

    <div class="app-container">

        <?= $this->include('layouts/sidebar') ?>
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <main class="main-content">

            <?= $this->include('layouts/topbar') ?>

            <div class="page-content">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <div class="alert-body"><?= esc(session()->getFlashdata('success')) ?></div>
                        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div class="alert-body"><?= esc(session()->getFlashdata('error')) ?></div>
                        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors') && is_array(session()->getFlashdata('errors'))): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div class="alert-body">
                            <strong>Periksa kembali input berikut:</strong>
                            <ul class="alert-list">
                                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>

        </main>

    </div>

    <script src="/assets/js/script.js"></script>
</body>
</html>
