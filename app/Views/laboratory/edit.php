<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Edit Hasil Laboratorium #<?= esc($lab['result_id']) ?></h2>
            <p>Perbarui data hasil pemeriksaan laboratorium pasien.</p>
        </div>

        <a href="/laboratory" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Hasil Laboratorium</h3>
                <p>Periksa kembali nilai dan satuan pemeriksaan sebelum menyimpan.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-pencil-square"></i> Edit Hasil Lab
            </span>
        </div>

        <form action="/laboratory/update/<?= esc($lab['result_id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="hadm_id">Rawat Inap (Pasien)</label>
                    <select id="hadm_id" name="hadm_id" required>
                        <option value="">Pilih Rawat Inap</option>
                        <?php foreach ($admissions as $adm): ?>
                            <option value="<?= esc($adm['hadm_id']) ?>"
                                <?= old('hadm_id', $lab['hadm_id']) == $adm['hadm_id'] ? 'selected' : '' ?>>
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
                                <?= old('itemid', $lab['itemid']) == $test['itemid'] ? 'selected' : '' ?>>
                                <?= esc($test['label']) ?> (<?= esc($test['category']) ?> · <?= esc($test['fluid']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="charttime">Waktu Pemeriksaan</label>
                    <input type="datetime-local" id="charttime" name="charttime"
                           value="<?= esc(old('charttime', date('Y-m-d\TH:i', strtotime($lab['charttime'])))) ?>" required>
                </div>

                <div class="form-group">
                    <label for="priority">Prioritas</label>
                    <select id="priority" name="priority">
                        <option value="ROUTINE" <?= old('priority', $lab['priority'] ?? 'ROUTINE') === 'ROUTINE' ? 'selected' : '' ?>>ROUTINE</option>
                        <option value="URGENT" <?= old('priority', $lab['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>URGENT</option>
                        <option value="STAT" <?= old('priority', $lab['priority'] ?? '') === 'STAT' ? 'selected' : '' ?>>STAT</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="valuenum">Nilai Numerik</label>
                    <input type="number" step="any" id="valuenum" name="valuenum"
                           value="<?= esc(old('valuenum', $lab['valuenum'])) ?>">
                </div>

                <div class="form-group">
                    <label for="value">Nilai Teks / Keterangan</label>
                    <input type="text" id="value" name="value"
                           value="<?= esc(old('value', $lab['value'])) ?>">
                </div>

                <div class="form-group">
                    <label for="valueuom">Satuan (Unit)</label>
                    <input type="text" id="valueuom" name="valueuom"
                           value="<?= esc(old('valueuom', $lab['valueuom'])) ?>">
                </div>

                <div class="form-group">
                    <label for="flag">Status / Flag</label>
                    <select id="flag" name="flag">
                        <option value="Normal" <?= old('flag', $lab['flag'] ?? 'Normal') === 'Normal' ? 'selected' : '' ?>>Normal</option>
                        <option value="Abnormal" <?= old('flag', $lab['flag'] ?? '') === 'Abnormal' ? 'selected' : '' ?>>Abnormal</option>
                        <option value="Critical" <?= old('flag', $lab['flag'] ?? '') === 'Critical' ? 'selected' : '' ?>>Critical</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ref_range_lower">Batas Bawah Rujukan</label>
                    <input type="number" step="any" id="ref_range_lower" name="ref_range_lower"
                           value="<?= esc(old('ref_range_lower', $lab['ref_range_lower'])) ?>">
                </div>

                <div class="form-group">
                    <label for="ref_range_upper">Batas Atas Rujukan</label>
                    <input type="number" step="any" id="ref_range_upper" name="ref_range_upper"
                           value="<?= esc(old('ref_range_upper', $lab['ref_range_upper'])) ?>">
                </div>

                <div class="form-group full-width">
                    <label for="comments">Catatan Pemeriksaan</label>
                    <textarea id="comments" name="comments" rows="3"><?= esc(old('comments', $lab['comments'])) ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="/laboratory" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
