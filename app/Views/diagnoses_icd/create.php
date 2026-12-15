<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Tambah Diagnosis ICD</h2>
            <p>Catat diagnosis klinis pasien berdasarkan kode standar ICD.</p>
        </div>

        <a href="/diagnoses-icd" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Formulir Diagnosis ICD</h3>
                <p>Pilih kunjungan rawat inap dan kode diagnosis dari master ICD.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-clipboard2-pulse"></i> Form Diagnosis
            </span>
        </div>

        <form action="/diagnoses-icd/store" method="post">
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
                                · <?= esc($adm['admission_type']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-help">ID Pasien akan dihubungkan otomatis sesuai data rawat inap.</span>
                </div>

                <div class="form-group">
                    <label for="seq_num">Urutan Diagnosis (Seq Num)</label>
                    <input type="number" id="seq_num" name="seq_num" min="1"
                           value="<?= esc(old('seq_num', '1')) ?>"
                           placeholder="Contoh: 1" required>
                    <span class="form-help">1 = diagnosis utama, 2+ = diagnosis sekunder.</span>
                </div>

                <div class="form-group full-width">
                    <label for="icd_selection">Kode &amp; Deskripsi ICD</label>
                    <select id="icd_selection" name="icd_selection" required>
                        <option value="">Pilih Kode Diagnosis ICD</option>
                        <?php foreach ($icdList as $icd): ?>
                            <?php $val = $icd['icd_code'] . '|' . $icd['icd_version']; ?>
                            <option value="<?= esc($val) ?>"
                                <?= old('icd_selection') === $val ? 'selected' : '' ?>>
                                [ICD-<?= esc($icd['icd_version']) ?>] <?= esc($icd['icd_code']) ?> — <?= esc($icd['long_title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="/diagnoses-icd" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Diagnosis
                </button>
            </div>
        </form>

    </div>

</div>

<?= $this->endSection() ?>
