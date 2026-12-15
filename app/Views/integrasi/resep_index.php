<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<?php
$statusMap = [
    'belum_dikirim' => 'neutral',
    'terkirim'      => 'primary',
    'diproses'      => 'info',
    'siap_diambil'  => 'warning',
    'diserahkan'    => 'success',
    'ditolak'       => 'danger',
    'gagal_kirim'   => 'danger',
];
?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Resep ke Farmasi</h2>
            <p>Kelola penulisan resep dokter dan pengiriman resep ke Klinik Farmasi melalui REST API.</p>
        </div>

        <div class="page-intro-actions">
            <div class="patient-total">
                <i class="bi bi-capsule-pill"></i>
                <span><?= number_format(count($daftar)) ?> resep tercatat</span>
            </div>

            <a href="/resep-farmasi/create" class="btn-primary">
                <i class="bi bi-plus-lg"></i> Tulis Resep
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Daftar Resep Terintegrasi</h3>
                <p>Status sinkronisasi resep antara MediCare dan Klinik Farmasi.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-cloud-arrow-up"></i> Integrasi Farmasi
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>ID Resep</th>
                        <th>Waktu</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Status di Farmasi</th>
                        <th>No. Resep Farmasi</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($daftar)): ?>
                        <?php foreach ($daftar as $r): ?>
                            <?php $badgeClass = $statusMap[$r['status_farmasi']] ?? 'neutral'; ?>
                            <tr>
                                <td><strong class="patient-id">#<?= esc($r['prescription_id']) ?></strong></td>
                                <td><?= esc(date('d/m/Y H:i', strtotime($r['waktu_resep']))) ?></td>
                                <td>
                                    <a href="/patients/show/<?= esc($r['subject_id']) ?>" class="patient-id">
                                        Pasien #<?= esc($r['subject_id']) ?>
                                    </a>
                                    <span class="sub-meta">NIK: <?= esc($r['nik'] ?? '-') ?></span>
                                </td>
                                <td><?= esc($r['nama_dokter']) ?></td>
                                <td>
                                    <span class="status-badge <?= $badgeClass ?>">
                                        <?= esc(ucwords(str_replace('_', ' ', $r['status_farmasi']))) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($r['farmasi_no_resep'])): ?>
                                        <span class="code-chip"><?= esc($r['farmasi_no_resep']) ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="/resep-farmasi/<?= esc($r['prescription_id']) ?>" class="btn-secondary btn-sm">
                                            <i class="bi bi-eye"></i> Buka
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-table">
                                <i class="bi bi-capsule"></i>
                                <p>Belum ada resep yang ditulis.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
