<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <!-- PAGE INTRO -->
    <div class="page-intro">
        <div>
            <h2>Daftar Pasien</h2>
            <p>Kelola dan pantau informasi seluruh pasien rumah sakit.</p>
        </div>

        <div class="page-intro-actions">
            <div class="patient-total">
                <i class="bi bi-people-fill"></i>
                <span><?= number_format(count($patients)) ?> pasien ditampilkan</span>
            </div>

            <a href="/patients/create" class="btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah Pasien
            </a>
        </div>
    </div>

    <!-- PATIENT TABLE -->
    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Pasien</h3>
                <p>Daftar data pasien yang tersimpan dalam sistem.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-database"></i>
                Database Pasien
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pasien</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>Usia</th>
                        <th>Tahun Acuan</th>
                        <th>Tahun Kelompok</th>
                        <th>Status</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($patients)): ?>

                        <?php $no = 1 + (10 * ((int) service('pager')->getCurrentPage() - 1)); ?>

                        <?php foreach ($patients as $patient): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <a href="/patients/show/<?= esc($patient['subject_id']) ?>" class="patient-id">
                                        #<?= esc($patient['subject_id']) ?>
                                    </a>
                                </td>

                                <td>
                                    <?php if (!empty($patient['nik'])): ?>
                                        <span class="code-chip"><?= esc($patient['nik']) ?></span>
                                    <?php else: ?>
                                        <span class="sub-meta">Belum diisi</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($patient['gender'] === 'F'): ?>
                                        <span class="gender-badge female">Perempuan</span>
                                    <?php elseif ($patient['gender'] === 'M'): ?>
                                        <span class="gender-badge male">Laki-laki</span>
                                    <?php else: ?>
                                        <span class="gender-badge">-</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= esc($patient['anchor_age'] ?? '-') ?> tahun</td>

                                <td><?= esc($patient['anchor_year'] ?? '-') ?></td>

                                <td><?= esc($patient['anchor_year_group'] ?? '-') ?></td>

                                <td>
                                    <?php if (!empty($patient['dod'])): ?>
                                        <span class="status-badge danger">Tidak Aktif</span>
                                    <?php else: ?>
                                        <span class="status-badge active">Terdaftar</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="/patients/show/<?= esc($patient['subject_id']) ?>"
                                           class="btn-secondary btn-sm" title="Detail Pasien">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        <a href="/patients/edit/<?= esc($patient['subject_id']) ?>"
                                           class="btn-secondary btn-sm" title="Edit Data Pasien">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="/patients/delete/<?= esc($patient['subject_id']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn-danger btn-sm" title="Hapus Data Pasien">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="empty-table">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada data pasien.</p>
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="table-pagination">
            <?= $pager->links('default', 'default_full') ?>
        </div>

    </div>

</div>

<?= $this->endSection() ?>
