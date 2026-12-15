<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="patients-page">

    <div class="page-intro">
        <div>
            <h2>Hasil Laboratorium</h2>
            <p>Kelola dan pantau hasil pemeriksaan laboratorium pasien rumah sakit.</p>
        </div>

        <div class="page-intro-actions">
            <div class="patient-total">
                <i class="bi bi-eyedropper"></i>
                <span><?= number_format(count($labs)) ?> data ditampilkan</span>
            </div>

            <a href="/laboratory/create" class="btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Hasil Lab
            </a>
        </div>
    </div>

    <div class="content-card patient-table-card">

        <div class="card-heading">
            <div>
                <h3>Daftar Pemeriksaan Laboratorium</h3>
                <p>Data hasil laboratorium yang terhubung dengan pasien dan rawat inap.</p>
            </div>

            <span class="table-badge">
                <i class="bi bi-database"></i> Database Laboratorium
            </span>
        </div>

        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Lab</th>
                        <th>Pasien / Rawat Inap</th>
                        <th>Pemeriksaan</th>
                        <th>Waktu</th>
                        <th>Hasil</th>
                        <th>Nilai Rujukan</th>
                        <th>Flag</th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($labs)): ?>
                        <?php $no = 1 + (10 * ((int) service('pager')->getCurrentPage() - 1)); ?>
                        <?php foreach ($labs as $lab): ?>
                            <?php
                            $flag = strtolower((string) ($lab['flag'] ?? 'normal'));
                            $flagClass = ($flag === 'abnormal' || $flag === 'critical') ? 'danger' : 'active';
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong class="patient-id">#<?= esc($lab['result_id']) ?></strong></td>
                                <td>
                                    <a href="/patients/show/<?= esc($lab['patient_id']) ?>" class="patient-id">
                                        Pasien #<?= esc($lab['patient_id']) ?>
                                    </a>
                                    <span class="sub-meta">Rawat Inap #<?= esc($lab['hadm_id']) ?></span>
                                </td>
                                <td>
                                    <strong><?= esc($lab['test_name'] ?? 'Item #' . $lab['itemid']) ?></strong>
                                    <span class="sub-meta">
                                        <?= esc($lab['category'] ?? '-') ?> · <?= esc($lab['fluid'] ?? '-') ?>
                                    </span>
                                </td>
                                <td><?= esc(date('d/m/Y H:i', strtotime($lab['charttime']))) ?></td>
                                <td>
                                    <strong><?= esc($lab['value'] ?? $lab['valuenum'] ?? '-') ?></strong>
                                    <?php if (!empty($lab['valueuom'])): ?>
                                        <span class="sub-meta"><?= esc($lab['valueuom']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($lab['ref_range_lower'] !== null || $lab['ref_range_upper'] !== null): ?>
                                        <?= esc($lab['ref_range_lower'] ?? '-') ?> – <?= esc($lab['ref_range_upper'] ?? '-') ?>
                                        <?= esc($lab['valueuom'] ?? '') ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge <?= $flagClass ?>">
                                        <?= esc(ucfirst($lab['flag'] ?? 'Normal')) ?>
                                    </span>
                                </td>
                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="/laboratory/edit/<?= esc($lab['result_id']) ?>"
                                           class="btn-secondary btn-sm" title="Edit Hasil Lab">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="/laboratory/delete/<?= esc($lab['result_id']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Yakin ingin menghapus hasil pemeriksaan laboratorium ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-danger btn-sm" title="Hapus Hasil Lab">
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
                                <i class="bi bi-eyedropper"></i>
                                <p>Belum ada data hasil laboratorium.</p>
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
