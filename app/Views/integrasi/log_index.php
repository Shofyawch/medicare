<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Log Integrasi</h2>
            <p>Bukti pertukaran data REST API antara sistem MediCare dan Klinik Farmasi (200 terbaru).</p>
        </div>

        <div class="filter-tabs">
            <a href="/log-integrasi" class="btn-secondary btn-sm <?= !$arah ? 'active' : '' ?>">
                Semua
            </a>
            <a href="/log-integrasi?arah=masuk" class="btn-secondary btn-sm <?= $arah === 'masuk' ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-in-down-left"></i> Farmasi → RS (Masuk)
            </a>
            <a href="/log-integrasi?arah=keluar" class="btn-secondary btn-sm <?= $arah === 'keluar' ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-up-right"></i> RS → Farmasi (Keluar)
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Riwayat Pertukaran Data API</h3>
                <p>Klik "Lihat payload" untuk memeriksa isi request dan response JSON.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-arrow-left-right"></i> <?= number_format(count($daftar)) ?> log
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Arah</th>
                        <th>Request</th>
                        <th>HTTP Code</th>
                        <th>Detail Payload</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($daftar)): ?>
                        <?php
                        $fmt = static function ($j) {
                            if (!$j) {
                                return '-';
                            }
                            $decoded = json_decode($j);
                            return $decoded !== null
                                ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                : $j;
                        };
                        ?>
                        <?php foreach ($daftar as $l): ?>
                            <?php
                            $code = (int) $l['response_code'];
                            $cls  = ($code >= 200 && $code < 300) ? 'success' : ($code === 0 ? 'neutral' : 'danger');
                            ?>
                            <tr>
                                <td><?= esc(date('d/m H:i:s', strtotime($l['waktu']))) ?></td>
                                <td>
                                    <?php if ($l['arah'] === 'masuk'): ?>
                                        <span class="status-badge primary">Masuk</span>
                                        <span class="sub-meta">dari <?= esc($l['nama_sistem'] ?? 'tidak dikenal') ?></span>
                                    <?php else: ?>
                                        <span class="status-badge success">Keluar</span>
                                        <span class="sub-meta">ke <?= esc($l['nama_sistem'] ?? '-') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="code-chip"><?= esc($l['method']) ?></span>
                                    <span class="sub-meta"><?= esc($l['endpoint']) ?></span>
                                </td>
                                <td>
                                    <span class="status-badge <?= $cls ?>">
                                        <?= esc($l['response_code'] ?? 'gagal') ?>
                                    </span>
                                </td>
                                <td class="wrap-cell" style="min-width: 320px;">
                                    <details class="json-details">
                                        <summary>Lihat payload</summary>
                                        <div class="json-label">Request</div>
                                        <pre class="json-viewer"><?= esc($fmt($l['request_body'])) ?></pre>
                                        <div class="json-label">Response</div>
                                        <pre class="json-viewer"><?= esc($fmt($l['response_body'])) ?></pre>
                                    </details>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-table">
                                <i class="bi bi-arrow-left-right"></i>
                                <p>Belum ada pertukaran data API.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
