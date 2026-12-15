<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Daftar Rawat Inap</h2>
            <p>Kelola dan pantau informasi rawat inap seluruh pasien rumah sakit.</p>
        </div>

        <div class="page-intro-actions">
            <div class="patient-total">
                <i class="bi bi-hospital"></i>
                <span><?= number_format(count($admissions)) ?> data ditampilkan</span>
            </div>

            <a href="/admissions/create" class="btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Rawat Inap
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Rawat Inap</h3>
                <p>Daftar riwayat rawat inap pasien yang tersimpan dalam sistem.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-database"></i> Database Rawat Inap
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Rawat Inap</th>
                        <th>ID Pasien</th>
                        <th>Usia</th>
                        <th>Jenis Kelamin</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Jenis Penerimaan</th>
                        <th>Status</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($admissions)): ?>

                        <?php $no = 1 + (10 * ((int) service('pager')->getCurrentPage() - 1)); ?>

                        <?php foreach ($admissions as $admission): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <strong class="patient-id">
                                        #<?= esc($admission['hadm_id']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <a href="/patients/show/<?= esc($admission['subject_id']) ?>" class="patient-id">
                                        #<?= esc($admission['subject_id']) ?>
                                    </a>
                                </td>

                                <td>
                                    <?= esc($admission['anchor_age'] ?? '-') ?> tahun
                                </td>

                                <td>
                                    <?php if ($admission['gender'] === 'F'): ?>
                                        <span class="gender-badge female">Perempuan</span>
                                    <?php elseif ($admission['gender'] === 'M'): ?>
                                        <span class="gender-badge male">Laki-laki</span>
                                    <?php else: ?>
                                        <span class="gender-badge">-</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= esc(date('d/m/Y H:i', strtotime($admission['admittime']))) ?>
                                </td>

                                <td>
                                    <?= !empty($admission['dischtime'])
                                        ? esc(date('d/m/Y H:i', strtotime($admission['dischtime'])))
                                        : '-' ?>
                                </td>

                                <td><?= esc($admission['admission_type']) ?></td>

                                <td>
                                    <?php if (empty($admission['dischtime'])): ?>
                                        <span class="status-badge active">Dirawat</span>
                                    <?php else: ?>
                                        <span class="status-badge inactive">Selesai</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="/admissions/edit/<?= esc($admission['hadm_id']) ?>"
                                           class="btn-secondary btn-sm" title="Edit Rawat Inap">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="/admissions/delete/<?= esc($admission['hadm_id']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus data rawat inap ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-danger btn-sm" title="Hapus Rawat Inap">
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
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada data rawat inap.</p>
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
