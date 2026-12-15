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
$badgeClass = $statusMap[$resep['status_farmasi']] ?? 'neutral';
?>

<div class="patients-page section-stack">

    <div class="page-intro">
        <div>
            <h2>Detail Resep RS #<?= esc($resep['prescription_id']) ?></h2>
            <p>Rincian item obat dan status pemrosesan resep di Klinik Farmasi.</p>
        </div>

        <a href="/resep-farmasi" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="detail-layout">

        <!-- ITEM OBAT -->
        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Daftar Obat Diresepkan</h3>
                    <p>Item obat yang tercatat pada resep ini.</p>
                </div>
                <span class="status-badge <?= $badgeClass ?>">
                    <?= esc(ucwords(str_replace('_', ' ', $resep['status_farmasi']))) ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="patient-table">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Aturan Pakai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $i): ?>
                                <tr>
                                    <td>
                                        <strong class="patient-id"><?= esc($i['nama_obat']) ?></strong>
                                        <span class="sub-meta"><?= esc($i['kode_obat']) ?></span>
                                    </td>
                                    <td><strong><?= esc($i['jumlah']) ?></strong></td>
                                    <td class="wrap-cell">
                                        <?= esc($i['dosis']) ?>, <?= esc($i['frekuensi']) ?><?= $i['durasi_hari'] ? ', ' . esc($i['durasi_hari']) . ' hari' : '' ?>
                                        <?php if (!empty($i['aturan_pakai'])): ?>
                                            <span class="sub-meta"><?= esc($i['aturan_pakai']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty-table">
                                    <i class="bi bi-capsule"></i>
                                    <p>Tidak ada item obat.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-actions" style="justify-content: flex-start;">
                <?php if (in_array($resep['status_farmasi'], ['belum_dikirim', 'gagal_kirim'], true)): ?>
                    <form method="post" action="/resep-farmasi/<?= esc($resep['prescription_id']) ?>/kirim">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-send"></i> Kirim ke Farmasi
                        </button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($resep['farmasi_no_resep'])): ?>
                    <form method="post" action="/resep-farmasi/<?= esc($resep['prescription_id']) ?>/cek">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Cek Status di Farmasi
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- INFO RESEP -->
        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Informasi Resep</h3>
                    <p>Data pasien &amp; referensi farmasi</p>
                </div>
                <i class="bi bi-file-medical"></i>
            </div>

            <div class="section-stack" style="gap: 12px;">
                <div class="detail-item">
                    <span>Pasien</span>
                    <strong>
                        <a href="/patients/show/<?= esc($resep['subject_id']) ?>" class="patient-id">
                            #<?= esc($resep['subject_id']) ?>
                        </a>
                        (<?= esc($resep['gender'] ?? '-') ?>, <?= esc($resep['anchor_age'] ?? '-') ?> th)
                    </strong>
                </div>

                <div class="detail-item">
                    <span>NIK Pasien</span>
                    <strong><?= esc($resep['nik'] ?? '-') ?></strong>
                </div>

                <div class="detail-item">
                    <span>Dokter Penulis Resep</span>
                    <strong><?= esc($resep['nama_dokter']) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Diagnosa ICD</span>
                    <strong><?= esc($resep['diagnosa_icd'] ?? '-') ?></strong>
                </div>

                <div class="detail-item">
                    <span>Waktu Resep</span>
                    <strong><?= esc(date('d M Y H:i', strtotime($resep['waktu_resep']))) ?></strong>
                </div>

                <div class="detail-item">
                    <span>No. Resep di Farmasi</span>
                    <strong><?= esc($resep['farmasi_no_resep'] ?? '-') ?></strong>
                </div>

                <?php if (!empty($resep['catatan_farmasi'])): ?>
                    <div class="alert alert-danger" style="margin-bottom: 0;">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div class="alert-body">
                            <strong>Catatan Farmasi:</strong><br>
                            <?= esc($resep['catatan_farmasi']) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
