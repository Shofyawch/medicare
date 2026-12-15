<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Edit Diagnosis ICD</h2>
            <p>Perbarui urutan atau kode diagnosis ICD untuk rawat inap #<?= esc($diagnosis['hadm_id']) ?>.</p>
        </div>

        <a href="/diagnoses-icd" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Diagnosis ICD</h3>
                <p>Periksa kembali kode ICD sebelum menyimpan perubahan.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-pencil-square"></i> Edit Diagnosis
            </span>
        </div>

        <form action="/diagnoses-icd/update/<?= esc($diagnosis['hadm_id']) ?>/<?= esc($diagnosis['seq_num']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="hadm_id">ID Rawat Inap</label>
                    <input type="text" id="hadm_id" value="#<?= esc($diagnosis['hadm_id']) ?> (Pasien #<?= esc($diagnosis['subject_id']) ?>)" disabled>
                </div>

                <div class="form-group">
                    <label for="seq_num">Urutan Diagnosis (Seq Num)</label>
                    <input type="number" id="seq_num" name="seq_num" min="1"
                           value="<?= esc(old('seq_num', $diagnosis['seq_num'])) ?>" required>
                </div>

                <div class="form-group full-width">
                    <label for="icd_selection">Kode &amp; Deskripsi ICD</label>
                    <?php $currentVal = $diagnosis['icd_code'] . '|' . $diagnosis['icd_version']; ?>
                    <select id="icd_selection" name="icd_selection" required>
                        <option value="">Pilih Kode Diagnosis ICD</option>
                        <?php foreach ($icdList as $icd): ?>
                            <?php $val = $icd['icd_code'] . '|' . $icd['icd_version']; ?>
                            <option value="<?= esc($val) ?>"
                                <?= old('icd_selection', $currentVal) === $val ? 'selected' : '' ?>>
                                [ICD-<?= esc($icd['icd_version']) ?>] <?= esc($icd['icd_code']) ?> — <?= esc($icd['long_title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="/diagnoses-icd" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
