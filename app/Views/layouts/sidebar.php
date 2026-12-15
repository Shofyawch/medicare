<aside class="sidebar" id="appSidebar" aria-label="Navigasi Utama">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <div class="brand-text">
            <h2>MediCare</h2>
            <span>Hospital Management</span>
        </div>
        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="sidebar-menu">
        <span class="menu-label">MENU UTAMA</span>

        <a href="/"
           class="menu-item <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="/patients"
           class="menu-item <?= ($activeMenu ?? '') === 'patients' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i>
            <span>Data Pasien</span>
        </a>

        <a href="/admissions"
           class="menu-item <?= ($activeMenu ?? '') === 'admissions' ? 'active' : '' ?>">
            <i class="bi bi-hospital-fill"></i>
            <span>Rawat Inap</span>
        </a>

        <a href="/diagnoses-icd"
           class="menu-item <?= ($activeMenu ?? '') === 'diagnoses' ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-pulse-fill"></i>
            <span>Diagnosis ICD</span>
        </a>

        <a href="/laboratory"
           class="menu-item <?= ($activeMenu ?? '') === 'laboratory' ? 'active' : '' ?>">
            <i class="bi bi-eyedropper"></i>
            <span>Laboratorium</span>
        </a>

        <div class="menu-divider"></div>

        <span class="menu-label">INTEGRASI FARMASI</span>

        <a href="/resep-farmasi"
           class="menu-item <?= ($activeMenu ?? '') === 'resep-farmasi' ? 'active' : '' ?>">
            <i class="bi bi-capsule-pill"></i>
            <span>Resep ke Farmasi</span>
        </a>

        <a href="/log-integrasi"
           class="menu-item <?= ($activeMenu ?? '') === 'log-integrasi' ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i>
            <span>Log Integrasi</span>
        </a>

        <div class="menu-divider"></div>

        <span class="menu-label">PREFERENSI</span>

        <a href="/settings"
           class="menu-item <?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="footer-icon">
            <i class="bi bi-shield-check"></i>
        </div>
        <div>
            <strong>MediCare System</strong>
            <span>Management Portal</span>
        </div>
    </div>
</aside>
