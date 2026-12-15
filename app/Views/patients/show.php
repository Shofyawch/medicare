<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page section-stack">

    <div class="page-intro">
        <div>
            <h2>Detail Pasien #<?= esc($patient['subject_id']) ?></h2>
            <p>Ringkasan profil pasien, riwayat rawat inap, diagnosis ICD, dan resep farmasi.</p>
        </div>

        <div class="page-intro-actions">
            <a href="/patients/edit/<?= esc($patient['subject_id']) ?>" class="btn-primary">
                <i class="bi bi-pencil-square"></i> Edit Pasien
            </a>
            <a href="/patients" class="btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- PROFIL PASIEN -->
    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Profil Pasien</h3>
                <p>Informasi identitas dan demografi pasien.</p>
            </div>
            <?php if (!empty($patient['dod'])): ?>
                <span class="status-badge danger">Tidak Aktif</span>
            <?php else: ?>
                <span class="status-badge active">Terdaftar</span>
            <?php endif; ?>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>ID Pasien (Subject ID)</span>
                <strong>#<?= esc($patient['subject_id']) ?></strong>
            </div>
            <div class="detail-item">
                <span>NIK</span>
                <strong><?= esc($patient['nik'] ?: '-') ?></strong>
            </div>
            <div class="detail-item">
                <span>Jenis Kelamin</span>
                <strong>
                    <?= $patient['gender'] === 'F' ? 'Perempuan' : ($patient['gender'] === 'M' ? 'Laki-laki' : '-') ?>
                </strong>
            </div>
            <div class="detail-item">
                <span>Usia</span>
                <strong><?= esc($patient['anchor_age'] ?? '-') ?> tahun</strong>
            </div>
            <div class="detail-item">
                <span>Tahun Acuan</span>
                <strong><?= esc($patient['anchor_year'] ?? '-') ?></strong>
            </div>
            <div class="detail-item">
                <span>Tahun Kelompok</span>
                <strong><?= esc($patient['anchor_year_group'] ?? '-') ?></strong>
            </div>
        </div>
    </div>

    <!-- RIWAYAT RAWAT INAP -->
    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Riwayat Rawat Inap</h3>
                <p>Daftar kunjungan rawat inap pasien ini.</p>
            </div>
            <a href="/admissions/create" class="btn-secondary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Rawat Inap
            </a>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>ID Rawat Inap</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Jenis</th>
                        <th>Lokasi Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($admissions)): ?>
                        <?php foreach ($admissions as $adm): ?>
                            <tr>
                                <td><strong class="patient-id">#<?= esc($adm['hadm_id']) ?></strong></td>
                                <td><?= esc(date('d/m/Y H:i', strtotime($adm['admittime']))) ?></td>
                                <td><?= !empty($adm['dischtime']) ? esc(date('d/m/Y H:i', strtotime($adm['dischtime']))) : '-' ?></td>
                                <td><?= esc($adm['admission_type']) ?></td>
                                <td><?= esc($adm['admission_location'] ?? '-') ?></td>
                                <td>
                                    <?php if (empty($adm['dischtime'])): ?>
                                        <span class="status-badge active">Dirawat</span>
                                    <?php else: ?>
                                        <span class="status-badge inactive">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-table">
                                <i class="bi bi-hospital"></i>
                                <p>Belum ada riwayat rawat inap untuk pasien ini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- DIAGNOSIS ICD & RESEP -->
    <div class="dashboard-bottom">
        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Diagnosis ICD</h3>
                    <p>Catatan kode diagnosis pasien</p>
                </div>
                <i class="bi bi-clipboard2-pulse"></i>
            </div>

            <div class="table-responsive">
                <table class="patient-table">
                    <thead>
                        <tr>
                            <th>Rawat Inap</th>
                            <th>Kode</th>
                            <th>Diagnosis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($diagnoses)): ?>
                            <?php foreach ($diagnoses as $d): ?>
                                <tr>
                                    <td>#<?= esc($d['hadm_id']) ?></td>
                                    <td><span class="code-chip"><?= esc($d['icd_code']) ?></span></td>
                                    <td class="wrap-cell"><?= esc($d['long_title'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty-table">
                                    <i class="bi bi-clipboard2-x"></i>
                                    <p>Belum ada diagnosis ICD.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Resep Farmasi</h3>
                    <p>Riwayat resep terintegrasi</p>
                </div>
                <a href="/resep-farmasi/create" class="btn-secondary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tulis Resep
                </a>
            </div>

            <div class="table-responsive">
                <table class="patient-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($prescriptions)): ?>
                            <?php foreach ($prescriptions as $pr): ?>
                                <tr>
                                    <td><strong class="patient-id">#<?= esc($pr['prescription_id']) ?></strong></td>
                                    <td><?= esc($pr['nama_dokter']) ?></td>
                                    <td>
                                        <span class="status-badge info">
                                            <?= esc(str_replace('_', ' ', $pr['status_farmasi'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/resep-farmasi/<?= esc($pr['prescription_id']) ?>" class="btn-secondary btn-sm">
                                            Buka
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-table">
                                    <i class="bi bi-capsule"></i>
                                    <p>Belum ada resep farmasi.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
