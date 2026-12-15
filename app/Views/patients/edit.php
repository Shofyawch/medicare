<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Edit Data Pasien</h2>
            <p>Perbarui informasi pasien sesuai data terbaru.</p>
        </div>

        <div class="page-intro-actions">
            <a href="/patients/show/<?= esc($patient['subject_id']) ?>" class="btn-secondary">
                <i class="bi bi-eye"></i> Detail
            </a>
            <a href="/patients" class="btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Pasien</h3>
                <p>Silakan periksa kembali data sebelum menyimpan perubahan.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-pencil-square"></i> Edit Pasien
            </span>
        </div>

        <form action="/patients/update/<?= esc($patient['subject_id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="subject_id">ID Pasien</label>
                    <input type="text" id="subject_id"
                           value="<?= esc($patient['subject_id']) ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label for="nik">NIK (16 Digit)</label>
                    <input type="text" id="nik" name="nik"
                           value="<?= esc(old('nik', $patient['nik'])) ?>"
                           maxlength="16" pattern="[0-9]{16}" required>
                    <span class="form-help">Wajib 16 digit angka.</span>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin</label>
                    <select id="gender" name="gender" required>
                        <option value="F" <?= old('gender', $patient['gender']) === 'F' ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                        <option value="M" <?= old('gender', $patient['gender']) === 'M' ? 'selected' : '' ?>>
                            Laki-laki
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="anchor_age">Usia</label>
                    <input type="number" id="anchor_age" name="anchor_age"
                           value="<?= esc(old('anchor_age', $patient['anchor_age'])) ?>"
                           min="0" required>
                </div>

                <div class="form-group">
                    <label for="anchor_year">Tahun Acuan</label>
                    <input type="number" id="anchor_year" name="anchor_year"
                           value="<?= esc(old('anchor_year', $patient['anchor_year'])) ?>">
                </div>

                <div class="form-group">
                    <label for="anchor_year_group">Tahun Kelompok</label>
                    <input type="text" id="anchor_year_group"
                           name="anchor_year_group"
                           value="<?= esc(old('anchor_year_group', $patient['anchor_year_group'])) ?>">
                </div>

            </div>

            <div class="form-actions">
                <a href="/patients" class="btn-secondary">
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
