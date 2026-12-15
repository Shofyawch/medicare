<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Tambah Pasien Baru</h2>
            <p>Lengkapi informasi berikut untuk mendaftarkan pasien.</p>
        </div>

        <a href="/patients" class="btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Pasien</h3>
                <p>Masukkan data pasien sesuai informasi yang tersedia.</p>
            </div>
            <span class="table-badge">
                <i class="bi bi-person-plus"></i>
                Formulir Pasien
            </span>
        </div>

        <form action="/patients/store" method="post">

            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label for="subject_id">ID Pasien</label>
                    <input type="number" id="subject_id" name="subject_id"
                           value="<?= esc(old('subject_id')) ?>"
                           placeholder="Masukkan ID pasien" required>
                </div>

                <div class="form-group">
                    <label for="nik">NIK (16 Digit)</label>
                    <input type="text" id="nik" name="nik"
                           value="<?= esc(old('nik')) ?>"
                           maxlength="16" pattern="[0-9]{16}"
                           placeholder="Masukkan 16 digit NIK" required>
                    <span class="form-help">Wajib 16 digit angka untuk integrasi farmasi.</span>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin</label>
                    <select id="gender" name="gender" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="F" <?= old('gender') === 'F' ? 'selected' : '' ?>>Perempuan</option>
                        <option value="M" <?= old('gender') === 'M' ? 'selected' : '' ?>>Laki-laki</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="anchor_age">Usia</label>
                    <input type="number" id="anchor_age" name="anchor_age"
                           value="<?= esc(old('anchor_age')) ?>"
                           placeholder="Masukkan usia" min="0" required>
                </div>

                <div class="form-group">
                    <label for="anchor_year">Tahun Acuan</label>
                    <input type="number" id="anchor_year" name="anchor_year"
                           value="<?= esc(old('anchor_year')) ?>"
                           placeholder="Contoh: 2024">
                </div>

                <div class="form-group">
                    <label for="anchor_year_group">Tahun Kelompok</label>
                    <input type="text" id="anchor_year_group"
                           name="anchor_year_group"
                           value="<?= esc(old('anchor_year_group')) ?>"
                           placeholder="Contoh: 2017 - 2019">
                </div>

            </div>

            <div class="form-actions">
                <a href="/patients" class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Simpan Pasien
                </button>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>
