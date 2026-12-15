<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<!-- WELCOME SECTION -->
<div class="welcome-section">
    <div>
        <span class="welcome-label">OVERVIEW</span>
        <h2>Selamat Datang di MediCare!</h2>
        <p>Kelola informasi pasien, rawat inap, diagnosis ICD, laboratorium, dan integrasi farmasi dalam satu sistem.</p>
    </div>

    <div class="welcome-icon">
        <i class="bi bi-heart-pulse-fill"></i>
    </div>
</div>

<!-- STATISTICS -->
<div class="stats-grid">

    <!-- TOTAL PASIEN -->
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="bi bi-people-fill"></i>
        </div>
        <div>
            <span>Total Pasien</span>
            <h3><?= number_format($totalPatients) ?></h3>
            <small>Data pasien terdaftar</small>
        </div>
    </div>

    <!-- RAWAT INAP -->
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="bi bi-hospital-fill"></i>
        </div>
        <div>
            <span>Rawat Inap</span>
            <h3><?= number_format($totalAdmissions) ?></h3>
            <small>Data rawat inap</small>
        </div>
    </div>

    <!-- DIAGNOSIS -->
    <div class="stat-card">
        <div class="stat-icon sky">
            <i class="bi bi-clipboard2-pulse-fill"></i>
        </div>
        <div>
            <span>Diagnosis</span>
            <h3><?= number_format($totalDiagnoses) ?></h3>
            <small>Data diagnosis ICD</small>
        </div>
    </div>

    <!-- LABORATORIUM -->
    <div class="stat-card">
        <div class="stat-icon lavender">
            <i class="bi bi-eyedropper"></i>
        </div>
        <div>
            <span>Laboratorium</span>
            <h3><?= number_format($totalLaboratory) ?></h3>
            <small>Data pemeriksaan lab</small>
        </div>
    </div>

</div>

<!-- DASHBOARD CONTENT -->
<div class="dashboard-bottom">

    <!-- AKTIVITAS RUMAH SAKIT -->
    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Rawat Inap Terbaru</h3>
                <p>5 aktivitas pendaftaran rawat inap terakhir</p>
            </div>
            <i class="bi bi-activity"></i>
        </div>

        <?php if (!empty($recentAdmissions)): ?>
            <div class="table-responsive">
                <table class="patient-table">
                    <thead>
                        <tr>
                            <th>ID Rawat Inap</th>
                            <th>Pasien</th>
                            <th>Waktu Masuk</th>
                            <th>Jenis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAdmissions as $adm): ?>
                            <tr>
                                <td><strong class="patient-id">#<?= esc($adm['hadm_id']) ?></strong></td>
                                <td>
                                    <a href="/patients/show/<?= esc($adm['subject_id']) ?>" class="patient-id">
                                        #<?= esc($adm['subject_id']) ?>
                                    </a>
                                    <span class="sub-meta">
                                        <?= $adm['gender'] === 'F' ? 'Perempuan' : ($adm['gender'] === 'M' ? 'Laki-laki' : '-') ?>,
                                        <?= esc($adm['anchor_age'] ?? '-') ?> th
                                    </span>
                                </td>
                                <td><?= esc(date('d/m/Y H:i', strtotime($adm['admittime']))) ?></td>
                                <td><?= esc($adm['admission_type']) ?></td>
                                <td>
                                    <?php if (empty($adm['dischtime'])): ?>
                                        <span class="status-badge active">Dirawat</span>
                                    <?php else: ?>
                                        <span class="status-badge inactive">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-clipboard-data"></i>
                <h4>Belum ada aktivitas</h4>
                <p>Informasi aktivitas rawat inap akan ditampilkan di sini.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- AKSES CEPAT -->
    <div class="content-card quick-access">
        <div class="card-heading">
            <div>
                <h3>Akses Cepat</h3>
                <p>Menu yang sering digunakan</p>
            </div>
        </div>

        <a href="/patients" class="quick-item">
            <i class="bi bi-people-fill"></i>
            <span>Data Pasien</span>
            <i class="bi bi-arrow-right"></i>
        </a>

        <a href="/admissions" class="quick-item">
            <i class="bi bi-hospital"></i>
            <span>Rawat Inap</span>
            <i class="bi bi-arrow-right"></i>
        </a>

        <a href="/diagnoses-icd" class="quick-item">
            <i class="bi bi-clipboard2-pulse"></i>
            <span>Diagnosis ICD</span>
            <i class="bi bi-arrow-right"></i>
        </a>

        <a href="/laboratory" class="quick-item">
            <i class="bi bi-eyedropper"></i>
            <span>Laboratorium</span>
            <i class="bi bi-arrow-right"></i>
        </a>

        <a href="/resep-farmasi" class="quick-item">
            <i class="bi bi-capsule-pill"></i>
            <span>Resep ke Farmasi</span>
            <i class="bi bi-arrow-right"></i>
        </a>

        <a href="/log-integrasi" class="quick-item">
            <i class="bi bi-arrow-left-right"></i>
            <span>Log Integrasi</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

</div>

<?= $this->endSection() ?>
