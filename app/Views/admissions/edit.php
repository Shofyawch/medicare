<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Edit Data Rawat Inap</h2>
            <p>Perbarui informasi rawat inap sesuai data terbaru.</p>
        </div>

        <a href="/admissions" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Rawat Inap</h3>
                <p>Periksa kembali informasi sebelum menyimpan perubahan.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-pencil-square"></i> Edit Rawat Inap
            </span>
        </div>

        <form action="/admissions/update/<?= esc($admission['hadm_id']) ?>"
              method="post">

            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="hadm_id">ID Rawat Inap</label>
                    <input type="text" id="hadm_id"
                           value="<?= esc($admission['hadm_id']) ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label for="subject_id">Pasien</label>
                    <select id="subject_id" name="subject_id" required>
                        <option value="">Pilih Pasien</option>

                        <?php foreach ($patients as $patient): ?>
                            <option value="<?= esc($patient['subject_id']) ?>"
                                <?= old('subject_id', $admission['subject_id']) == $patient['subject_id'] ? 'selected' : '' ?>>
                                #<?= esc($patient['subject_id']) ?>
                                - <?= esc($patient['gender'] === 'F' ? 'Perempuan' : 'Laki-laki') ?>
                                (<?= esc($patient['anchor_age']) ?> tahun)
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="admittime">Waktu Masuk</label>
                    <input type="datetime-local" id="admittime"
                           name="admittime"
                           value="<?= esc(old('admittime', date('Y-m-d\TH:i', strtotime($admission['admittime'])))) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="dischtime">Waktu Keluar</label>
                    <input type="datetime-local" id="dischtime"
                           name="dischtime"
                           value="<?= esc(old('dischtime', !empty($admission['dischtime']) ? date('Y-m-d\TH:i', strtotime($admission['dischtime'])) : '')) ?>">
                </div>

                <div class="form-group">
                    <label for="admission_type">Jenis Penerimaan</label>
                    <select id="admission_type" name="admission_type" required>
                        <option value="">Pilih Jenis Penerimaan</option>
                        <option value="EW EMER." <?= old('admission_type', $admission['admission_type']) === 'EW EMER.' ? 'selected' : '' ?>>Emergency</option>
                        <option value="URGENT" <?= old('admission_type', $admission['admission_type']) === 'URGENT' ? 'selected' : '' ?>>Urgent</option>
                        <option value="ELECTIVE" <?= old('admission_type', $admission['admission_type']) === 'ELECTIVE' ? 'selected' : '' ?>>Elective</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="admission_location">Lokasi Masuk</label>
                    <input type="text" id="admission_location"
                           name="admission_location"
                           value="<?= esc(old('admission_location', $admission['admission_location'])) ?>">
                </div>

                <div class="form-group">
                    <label for="discharge_location">Lokasi Keluar</label>
                    <input type="text" id="discharge_location"
                           name="discharge_location"
                           value="<?= esc(old('discharge_location', $admission['discharge_location'])) ?>">
                </div>

            </div>

            <div class="form-actions">
                <a href="/admissions" class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
