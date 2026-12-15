<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page section-stack">

    <div class="page-intro">
        <div>
            <h2>Pengaturan Sistem</h2>
            <p>Informasi konfigurasi rumah sakit, koneksi database, dan integrasi API Klinik Farmasi.</p>
        </div>

        <div class="page-intro-actions">
            <a href="/log-integrasi" class="btn-secondary">
                <i class="bi bi-arrow-left-right"></i> Lihat Log Integrasi
            </a>
        </div>
    </div>

    <div class="detail-layout">

        <!-- INTEGRASI FARMASI -->
        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Konfigurasi Integrasi Farmasi</h3>
                    <p>Pengaturan koneksi REST API ke sistem Klinik Farmasi (dari <code>.env</code>).</p>
                </div>
                <span class="table-badge">
                    <i class="bi bi-cloud-check"></i> REST API
                </span>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <span>Nama Rumah Sakit (asal_faskes)</span>
                    <strong><?= esc($farmasi->namaRs) ?></strong>
                </div>

                <div class="detail-item">
                    <span>Client ID</span>
                    <strong>#<?= esc($farmasi->clientId) ?></strong>
                </div>

                <div class="detail-item" style="grid-column: 1 / -1;">
                    <span>Base URL API Farmasi</span>
                    <strong><?= esc($farmasi->baseUrl ?: 'Belum diatur') ?></strong>
                </div>

                <div class="detail-item">
                    <span>API Key (X-API-KEY)</span>
                    <strong><span class="code-chip"><?= esc($maskedKey) ?></span></strong>
                </div>

                <div class="detail-item">
                    <span>Timeout Request</span>
                    <strong><?= esc($farmasi->timeout) ?> detik</strong>
                </div>
            </div>
        </div>

        <!-- STATUS SISTEM -->
        <div class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Status Sistem</h3>
                    <p>Kondisi runtime &amp; database.</p>
                </div>
                <i class="bi bi-hdd-network"></i>
            </div>

            <div class="section-stack" style="gap: 12px;">
                <div class="detail-item">
                    <span>Database PostgreSQL</span>
                    <strong>
                        <?php if ($dbConnected): ?>
                            <span class="status-badge active">Terhubung</span>
                        <?php else: ?>
                            <span class="status-badge danger">Tidak Terhubung</span>
                        <?php endif; ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Environment</span>
                    <strong><?= esc(ENVIRONMENT) ?></strong>
                </div>

                <div class="detail-item">
                    <span>PHP Version</span>
                    <strong><?= esc(PHP_VERSION) ?></strong>
                </div>
            </div>
        </div>

    </div>

    <!-- API CLIENTS -->
    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Daftar Klien API Terdaftar</h3>
                <p>Sistem eksternal yang diizinkan mengakses endpoint API MediCare.</p>
            </div>
            <span class="table-badge">
                <i class="bi bi-key"></i> api_client
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>Client ID</th>
                        <th>Nama Sistem</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clients)): ?>
                        <?php foreach ($clients as $c): ?>
                            <tr>
                                <td><strong class="patient-id">#<?= esc($c['client_id']) ?></strong></td>
                                <td><?= esc($c['nama_sistem']) ?></td>
                                <td>
                                    <?php if (!empty($c['aktif'])): ?>
                                        <span class="status-badge active">Aktif</span>
                                    <?php else: ?>
                                        <span class="status-badge inactive">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="empty-table">
                                <i class="bi bi-shield-lock"></i>
                                <p>Belum ada data klien API.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
