<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-heading">
            <span class="breadcrumb">
                MediCare / <?= esc($title ?? 'Dashboard') ?>
            </span>

            <h1><?= esc($pageHeading ?? $title ?? 'Dashboard') ?></h1>
        </div>
    </div>

    <div class="topbar-actions">
        <div class="topbar-date">
            <i class="bi bi-calendar3"></i>
            <span><?= date('d F Y') ?></span>
        </div>

        <div class="profile-chip">
            <div class="profile-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="profile-info">
                <strong>Administrator</strong>
                <span>Staff Rumah Sakit</span>
            </div>
        </div>
    </div>
</header>
