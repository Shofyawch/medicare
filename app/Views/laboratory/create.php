<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Tambah Hasil Laboratorium</h2>
            <p>Catat hasil pemeriksaan laboratorium dan hubungkan dengan kunjungan rawat inap pasien.</p>
        </div>

        <a href="/laboratory" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Formulir Pemeriksaan Laboratorium</h3>
                <p>Lengkapi detail hasil pemeriksaan di bawah ini.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-eyedropper"></i> Form Laboratorium
            </span>
        </div>

        <form action="/laboratory/store" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="hadm_id">Rawat Inap (Pasien)</label>
                    <select id="hadm_id" name="hadm_id" required>
                        <option value="">Pilih Rawat Inap</option>
                        <?php foreach ($admissions as $adm): ?>
                            <option value="<?= esc($adm['hadm_id']) ?>"
                                <?= old('hadm_id') == $adm['hadm_id'] ? 'selected' : '' ?>>
                                #<?= esc($adm['hadm_id']) ?> · Pasien #<?= esc($adm['subject_id']) ?>
                                (<?= $adm['gender'] === 'F' ? 'Perempuan' : 'Laki-laki' ?>, <?= esc($adm['anchor_age'] ?? '-') ?> th)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="itemid">Jenis Pemeriksaan Lab</label>
                    <select id="itemid" name="itemid" required>
                        <option value="">Pilih Jenis Pemeriksaan</option>
                        <?php foreach ($labTests as $test): ?>
                            <option value="<?= esc($test['itemid']) ?>"
                                <?= old('itemid') == $test['itemid'] ? 'selected' : '' ?>>
                                <?= esc($test['label']) ?> (<?= esc($test['category']) ?> · <?= esc($test['fluid']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="charttime">Waktu Pemeriksaan</label>
                    <input type="datetime-local" id="charttime" name="charttime"
                           value="<?= esc(old('charttime', date('Y-m-d\TH:i'))) ?>" required>
                </div>

                <div class="form-group">
                    <label for="priority">Prioritas</label>
                    <select id="priority" name="priority">
                        <option value="ROUTINE" <?= old('priority', 'ROUTINE') === 'ROUTINE' ? 'selected' : '' ?>>ROUTINE</option>
                        <option value="URGENT" <?= old('priority') === 'URGENT' ? 'selected' : '' ?>>URGENT</option>
                        <option value="STAT" <?= old('priority') === 'STAT' ? 'selected' : '' ?>>STAT</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="valuenum">Nilai Numerik</label>
                    <input type="number" step="any" id="valuenum" name="valuenum"
                           value="<?= esc(old('valuenum')) ?>"
                           placeholder="Contoh: 13.5">
                </div>

                <div class="form-group">
                    <label for="value">Nilai Teks / Keterangan</label>
                    <input type="text" id="value" name="value"
                           value="<?= esc(old('value')) ?>"
                           placeholder="Kosongkan jika sama dengan nilai numerik">
                </div>

                <div class="form-group">
                    <label for="valueuom">Satuan (Unit)</label>
                    <input type="text" id="valueuom" name="valueuom"
                           value="<?= esc(old('valueuom')) ?>"
                           placeholder="Contoh: g/dL, mg/dL, 10^3/uL">
                </div>

                <div class="form-group">
                    <label for="flag">Status / Flag</label>
                    <select id="flag" name="flag">
                        <option value="Normal" <?= old('flag', 'Normal') === 'Normal' ? 'selected' : '' ?>>Normal</option>
                        <option value="Abnormal" <?= old('flag') === 'Abnormal' ? 'selected' : '' ?>>Abnormal</option>
                        <option value="Critical" <?= old('flag') === 'Critical' ? 'selected' : '' ?>>Critical</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ref_range_lower">Batas Bawah Rujukan</label>
                    <input type="number" step="any" id="ref_range_lower" name="ref_range_lower"
                           value="<?= esc(old('ref_range_lower')) ?>"
                           placeholder="Contoh: 12.0">
                </div>

                <div class="form-group">
                    <label for="ref_range_upper">Batas Atas Rujukan</label>
                    <input type="number" step="any" id="ref_range_upper" name="ref_range_upper"
                           value="<?= esc(old('ref_range_upper')) ?>"
                           placeholder="Contoh: 16.0">
                </div>

                <div class="form-group full-width">
                    <label for="comments">Catatan Pemeriksaan</label>
                    <textarea id="comments" name="comments" rows="3"
                              placeholder="Catatan tambahan (opsional)"><?= esc(old('comments')) ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="/laboratory" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Hasil Lab
                </button>
            </div>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
