<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Tulis Resep Baru</h2>
            <p>Daftar obat diambil langsung dari API Klinik Farmasi (<code>GET /obat</code>).</p>
        </div>

        <a href="/resep-farmasi" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($errorObat): ?>
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div class="alert-body">
                Katalog obat farmasi tidak bisa diambil: <?= esc($errorObat) ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Formulir Resep Dokter</h3>
                <p>Pilih pasien yang memiliki NIK dan lengkapi daftar obat yang diresepkan.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-capsule-pill"></i> Resep Farmasi
            </span>
        </div>

        <form method="post" action="/resep-farmasi/store">
            <?= csrf_field() ?>

            <div class="form-grid" style="margin-bottom: 24px;">
                <div class="form-group">
                    <label for="subject_id">Pasien (yang punya NIK)</label>
                    <select id="subject_id" name="subject_id" required>
                        <option value="">— Pilih Pasien —</option>
                        <?php foreach ($patients as $p): ?>
                            <option value="<?= esc($p['subject_id']) ?>" <?= old('subject_id') == $p['subject_id'] ? 'selected' : '' ?>>
                                #<?= esc($p['subject_id']) ?> · NIK <?= esc($p['nik']) ?> · <?= esc($p['gender']) ?>, <?= esc($p['anchor_age']) ?> th
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nama_dokter">Nama Dokter</label>
                    <input type="text" id="nama_dokter" name="nama_dokter"
                           value="<?= esc(old('nama_dokter')) ?>"
                           placeholder="Masukkan nama dokter" required>
                </div>

                <div class="form-group">
                    <label for="diagnosa_icd">Diagnosa ICD</label>
                    <input type="text" id="diagnosa_icd" name="diagnosa_icd"
                           placeholder="Contoh: J06.9"
                           value="<?= esc(old('diagnosa_icd')) ?>">
                </div>

                <div class="form-group">
                    <label for="hadm_id">ID Rawat Inap (opsional)</label>
                    <input type="number" id="hadm_id" name="hadm_id"
                           placeholder="Kosongkan jika rawat jalan"
                           value="<?= esc(old('hadm_id')) ?>">
                </div>
            </div>

            <div class="table-responsive">
                <table class="patient-table">
                    <thead>
                        <tr>
                            <th style="min-width: 240px;">Obat (Stok di Farmasi)</th>
                            <th>Jumlah</th>
                            <th>Dosis</th>
                            <th>Frekuensi</th>
                            <th>Hari</th>
                            <th>Aturan Pakai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < 4; $i++): ?>
                            <tr>
                                <td>
                                    <select name="obat[]" class="table-input">
                                        <option value="">— Pilih Obat —</option>
                                        <?php foreach ($obat as $o): ?>
                                            <option value="<?= esc($o['kode_obat'] . '|' . $o['nama_dagang'] . ' ' . $o['kekuatan']) ?>"
                                                <?= ($o['stok_tersedia'] ?? 0) <= 0 ? 'disabled' : '' ?>>
                                                <?= esc($o['nama_dagang']) ?> <?= esc($o['kekuatan']) ?> — stok <?= esc($o['stok_tersedia']) ?> <?= esc($o['satuan']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="number" name="jumlah[]" class="table-input" min="1" placeholder="Qty"></td>
                                <td><input type="text" name="dosis[]" class="table-input" placeholder="1 tablet"></td>
                                <td><input type="text" name="frekuensi[]" class="table-input" placeholder="3x sehari"></td>
                                <td><input type="number" name="durasi_hari[]" class="table-input" min="1" placeholder="Hari"></td>
                                <td><input type="text" name="aturan_pakai[]" class="table-input" placeholder="Sesudah makan"></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <a href="/resep-farmasi" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-send-check"></i> Simpan &amp; Kirim ke Farmasi
                </button>
            </div>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
