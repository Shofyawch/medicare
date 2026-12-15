<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Diagnosis ICD</h2>
            <p>Kelola dan pantau informasi diagnosis pasien berdasarkan kode ICD.</p>
        </div>

        <div class="page-intro-actions">
            <div class="patient-total">
                <i class="bi bi-clipboard2-pulse"></i>
                <span><?= number_format(count($diagnoses)) ?> data ditampilkan</span>
            </div>

            <a href="/diagnoses-icd/create" class="btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Diagnosis
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Daftar Diagnosis ICD</h3>
                <p>Data diagnosis klinis pasien yang tercatat berdasarkan standar ICD.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-database"></i> Database Diagnosis
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Rawat Inap</th>
                        <th>Seq</th>
                        <th>ID Pasien</th>
                        <th>Usia</th>
                        <th>Jenis Kelamin</th>
                        <th>Kode ICD</th>
                        <th>Versi</th>
                        <th>Diagnosis</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($diagnoses)): ?>
                        <?php $no = 1 + (10 * ((int) service('pager')->getCurrentPage() - 1)); ?>

                        <?php foreach ($diagnoses as $diagnosis): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td><strong class="patient-id">#<?= esc($diagnosis['hadm_id']) ?></strong></td>

                                <td><?= esc($diagnosis['seq_num']) ?></td>

                                <td>
                                    <a href="/patients/show/<?= esc($diagnosis['subject_id']) ?>" class="patient-id">
                                        #<?= esc($diagnosis['subject_id']) ?>
                                    </a>
                                </td>

                                <td><?= esc($diagnosis['anchor_age'] ?? '-') ?> tahun</td>

                                <td>
                                    <?php if (($diagnosis['gender'] ?? '') === 'F'): ?>
                                        <span class="gender-badge female">Perempuan</span>
                                    <?php elseif (($diagnosis['gender'] ?? '') === 'M'): ?>
                                        <span class="gender-badge male">Laki-laki</span>
                                    <?php else: ?>
                                        <span class="gender-badge">-</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="code-chip"><?= esc($diagnosis['icd_code']) ?></span>
                                </td>

                                <td>
                                    <span class="status-badge info">
                                        ICD-<?= esc($diagnosis['icd_version']) ?>
                                    </span>
                                </td>

                                <td class="wrap-cell">
                                    <?= esc($diagnosis['long_title'] ?? 'Deskripsi tidak ditemukan') ?>
                                </td>

                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="/diagnoses-icd/edit/<?= esc($diagnosis['hadm_id']) ?>/<?= esc($diagnosis['seq_num']) ?>"
                                           class="btn-secondary btn-sm" title="Edit Diagnosis">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="/diagnoses-icd/delete/<?= esc($diagnosis['hadm_id']) ?>/<?= esc($diagnosis['seq_num']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus diagnosis ICD ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-danger btn-sm" title="Hapus Diagnosis">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="empty-table">
                                <i class="bi bi-clipboard2-x"></i>
                                <p>Belum ada data diagnosis ICD.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="table-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
