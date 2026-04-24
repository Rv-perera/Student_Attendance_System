<!-- ════════════════════════════════════════
     ACBT MODERN SIDEBAR NAVBAR
     Matches login.php / header.php design
════════════════════════════════════════ -->

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

<style>
/* ════════════════════════════
   SIDEBAR BASE
════════════════════════════ */
:root {
    --sb-width: 100px;
    --sb-collapsed-width: 64px;
    --topbar-height: 62px;
}

#sidebar {
    position: fixed;
    top: var(--topbar-height);
    left: 0;
    bottom: 0;
    width: var(--sb-width);
    background: #071e10;
    display: flex;
    flex-direction: column;
    z-index: 500;
    overflow: hidden;
    transition: width .35s cubic-bezier(.4,0,.2,1);
    font-family: 'Outfit', sans-serif;

    /* gold top accent */
    border-top: 20px solid transparent;
    border-image: linear-gradient(to right, #d4a843, #22c55e, #d4a843) 1;

    box-shadow: 4px 0 28px rgba(0,0,0,.32);
}

/* collapsed state (toggle via JS) */
#sidebar.collapsed { width: var(--sb-collapsed-width); }
#sidebar.collapsed .nav-label,
#sidebar.collapsed .nav-title,
#sidebar.collapsed .sb2-section-label,
#sidebar.collapsed .sb2-footer-text { opacity: 0; pointer-events: none; width: 0; }
#sidebar.collapsed .sb2-item { justify-content: center; padding: 11px 0; }
#sidebar.collapsed .sb2-icon { margin: 0; }

/* subtle grain */
#sidebar::after {
    content: '';
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    opacity: .04; pointer-events: none; z-index: 0;
}
#sidebar > * { position: relative; z-index: 1; }

/* ── user mini-profile strip ── */
.sb2-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 18px 16px 14px;
    border-bottom: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
}
.sb2-profile-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, #147a46, #22c55e);
    display: flex; align-items: center; justify-content: center;
    font-size: .82rem; font-weight: 800; color: #fff;
    box-shadow: 0 0 12px rgba(34,197,94,.35);
    flex-shrink: 0;
}
.sb2-profile-info { overflow: hidden; }
.sb2-profile-name {
    font-size: .8rem; font-weight: 700; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.sb2-profile-role {
    font-size: .6rem; font-weight: 600;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: #f0c96a;
}

/* ── section labels ── */
.sb2-section-label {
    font-size: .57rem; font-weight: 700;
    letter-spacing: 2.5px; text-transform: uppercase;
    color: rgba(255,255,255,.22);
    padding: 16px 18px 5px;
    white-space: nowrap;
    transition: opacity .25s, width .25s;
}

/* ── nav scroll area ── */
.sb2-nav {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 6px 0 12px;
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.08) transparent;
}
.sb2-nav::-webkit-scrollbar { width: 4px; }
.sb2-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.08); border-radius: 2px; }

/* ── nav list ── */
.sb2-nav ul { list-style: none; padding: 0; margin: 0; }
.sb2-nav ul li { position: relative; }

/* ── nav item ── */
.sb2-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 16px;
    color: rgba(255,255,255,.48);
    text-decoration: none;
    border-left: 3px solid transparent;
    font-size: .84rem;
    font-weight: 500;
    white-space: nowrap;
    cursor: pointer;
    transition: color .2s, background .2s, border-color .2s;
    position: relative;
    overflow: hidden;
}

/* ripple layer */
.sb2-item::before {
    content: '';
    position: absolute; inset: 0;
    background: rgba(34,197,94,.07);
    opacity: 0;
    transition: opacity .2s;
}
.sb2-item:hover::before { opacity: 1; }
.sb2-item:hover { color: #fff; border-left-color: rgba(34,197,94,.4); text-decoration: none; }

/* active state */
.sb2-nav ul li.active .sb2-item,
.sb2-item.active {
    color: #22c55e;
    border-left-color: #22c55e;
    background: rgba(34,197,94,.08);
    font-weight: 600;
}
.sb2-nav ul li.active .sb2-item::before { opacity: 1; }

/* active glow dot */
.sb2-nav ul li.active .sb2-item::after {
    content: '';
    position: absolute;
    right: 10px; top: 50%; transform: translateY(-50%);
    width: 5px; height: 5px; border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 6px #22c55e;
}

/* ── icon box ── */
.sb2-icon {
    width: 32px; height: 32px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    background: rgba(255,255,255,.05);
    transition: background .2s;
}
.sb2-icon i { font-size: .82rem; color: inherit; }
.sb2-item:hover .sb2-icon,
.sb2-nav ul li.active .sb2-item .sb2-icon {
    background: rgba(34,197,94,.14);
}

/* ── nav title ── */
.nav-title {
    flex: 1;
    font-size: .83rem;
    transition: opacity .25s, width .25s;
    white-space: nowrap;
    overflow: hidden;
}

/* ── divider ── */
.sb2-divider {
    height: 1px;
    background: rgba(255,255,255,.06);
    margin: 8px 16px;
}

/* ── footer ── */
.sb2-footer {
    padding: 14px 18px;
    border-top: 1px solid rgba(255,255,255,.06);
    display: flex; align-items: center; gap: 10px;
    flex-shrink: 0;
}
.sb2-footer-text {
    font-size: .62rem; color: rgba(255,255,255,.2);
    letter-spacing: 1px; white-space: nowrap;
    transition: opacity .25s;
}

/* toggle btn */
.sb2-toggle {
    width: 28px; height: 28px; border-radius: 8px;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.1);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .2s;
    flex-shrink: 0;
    margin-left: auto;
}
.sb2-toggle:hover { background: rgba(255,255,255,.13); }
.sb2-toggle svg { width:14px; height:14px; stroke:rgba(255,255,255,.5); fill:none; transition: transform .35s; }
#sidebar.collapsed .sb2-toggle svg { transform: rotate(180deg); }

/* ── push page content right — uses same variable as sidebar ── */
body {
    padding-left: var(--sb-width) !important;
    padding-top: var(--topbar-height) !important;
    transition: padding-left .35s cubic-bezier(.4,0,.2,1);
    margin: 0 !important;
}
body.sb-collapsed { padding-left: var(--sb-collapsed-width) !important; }

/* kill any Bootstrap container left-margin that causes the gap */
.container-fluid,
.container {
    padding-left: 0 !important;
    margin-left: 0 !important;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    :root { --sb-width: var(--sb-collapsed-width); }
    #sidebar { width: var(--sb-collapsed-width); }
    body { padding-left: var(--sb-collapsed-width) !important; }
    .sb2-profile-info,
    .sb2-section-label,
    .nav-title,
    .sb2-footer-text { display: none; }
    .sb2-item { justify-content: center; padding: 11px 0; }
    .sb2-icon { margin: 0; }
    .sb2-toggle { display: none; }
}
</style>

<!-- ════ SIDEBAR HTML ════ -->
<nav id="sidebar">

    <!-- Mini user profile -->
    <div class="sb2-profile">
        <div class="sb2-profile-avatar">
            <?php echo strtoupper(substr($_SESSION['login_name'], 0, 1)); ?>
        </div>
        <div class="sb2-profile-info">
            <div class="sb2-profile-name"><?php echo htmlspecialchars($_SESSION['login_name']); ?></div>
            <div class="sb2-profile-role">
                <?php echo $_SESSION['login_type'] == 1 ? 'Admin' : ($_SESSION['login_faculty_id'] > 0 ? 'Lecturer' : 'Staff'); ?>
            </div>
        </div>
    </div>

    <!-- Nav scroll area -->
    <div class="sb2-nav">
        <ul>
            <!-- Main -->
            <div class="sb2-section-label">Main</div>

            <li>
                <a href="index.php?page=home" class="sb2-item nav-item nav-home">
                    <div class="sb2-icon"><i class="fa fa-tachometer-alt"></i></div>
                    <span class="nav-title">Dashboard</span>
                </a>
            </li>

            <?php if($_SESSION['login_faculty_id'] <= 0): ?>

            <!-- Management -->
            <div class="sb2-section-label">Management</div>

            <li>
                <a href="index.php?page=courses" class="sb2-item nav-item nav-courses">
                    <div class="sb2-icon"><i class="fa fa-th-list"></i></div>
                    <span class="nav-title">Course</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=subjects" class="sb2-item nav-item nav-subjects">
                    <div class="sb2-icon"><i class="fa fa-book"></i></div>
                    <span class="nav-title">Subject</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=class" class="sb2-item nav-item nav-class">
                    <div class="sb2-icon"><i class="fa fa-list-alt"></i></div>
                    <span class="nav-title">Class</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=faculty" class="sb2-item nav-item nav-faculty">
                    <div class="sb2-icon"><i class="fa fa-user-tie"></i></div>
                    <span class="nav-title">Lecturer</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=students" class="sb2-item nav-item nav-students">
                    <div class="sb2-icon"><i class="fa fa-user-friends"></i></div>
                    <span class="nav-title">Student</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=class_subject" class="sb2-item nav-item nav-class_subject">
                    <div class="sb2-icon"><i class="fa fa-layer-group"></i></div>
                    <span class="nav-title">Class Access</span>
                </a>
            </li>

            <?php endif; ?>

            <!-- Attendance -->
            <div class="sb2-section-label">Attendance</div>

            <li>
                <a href="index.php?page=check_attendance" class="sb2-item nav-item nav-check_attendance">
                    <div class="sb2-icon"><i class="fa fa-clipboard-check"></i></div>
                    <span class="nav-title">Check Attendance</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=attendance_record" class="sb2-item nav-item nav-attendance_record">
                    <div class="sb2-icon"><i class="fa fa-calendar-check"></i></div>
                    <span class="nav-title">Attendance Record</span>
                </a>
            </li>
            <li>
                <a href="index.php?page=attendance_report" class="sb2-item nav-item nav-attendance_report">
                    <div class="sb2-icon"><i class="fa fa-chart-bar"></i></div>
                    <span class="nav-title">Attendance Report</span>
                </a>
            </li>

            <?php if($_SESSION['login_type'] == 1): ?>

            <!-- System -->
            <div class="sb2-section-label">System</div>

            <li>
                <a href="index.php?page=users" class="sb2-item nav-item nav-users">
                    <div class="sb2-icon"><i class="fa fa-users"></i></div>
                    <span class="nav-title">Users</span>
                </a>
            </li>

            <?php endif; ?>

            <div class="sb2-divider"></div>

            <!-- Moodle shortcut -->
            <li>
                <a href="index.php?page=home" class="sb2-item nav-item">
                    <div class="sb2-icon"><i class="fa fa-graduation-cap"></i></div>
                    <span class="nav-title">Moodle LMS</span>
                </a>
            </li>

        </ul>
    </div>

    <!-- Footer / collapse toggle -->
    <div class="sb2-footer">
        <span class="sb2-footer-text">v2.0 &nbsp;·&nbsp; ACBT</span>
        <div class="sb2-toggle" id="sb2-toggle-btn" title="Collapse sidebar">
            <svg viewBox="0 0 24 24" stroke-width="2.2" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
            </svg>
        </div>
    </div>
</nav>

<script>
// ── Active nav highlight ──
(function(){
    var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : '' ?>';
    if(page){
        var el = document.querySelector('.nav-' + page);
        if(el) el.closest('li').classList.add('active');
    }
})();

// ── Collapse / expand toggle ──
(function(){
    var btn  = document.getElementById('sb2-toggle-btn');
    var sb   = document.getElementById('sidebar');
    if(!btn || !sb) return;

    // restore state
    if(localStorage.getItem('sb_collapsed') === '1'){
        sb.classList.add('collapsed');
        document.body.classList.add('sb-collapsed');
    }

    btn.addEventListener('click', function(){
        sb.classList.toggle('collapsed');
        document.body.classList.toggle('sb-collapsed');
        localStorage.setItem('sb_collapsed', sb.classList.contains('collapsed') ? '1' : '0');
    });
})();

// ── Legacy nav_collapse support ──
$('.nav_collapse').click(function(){
    $($(this).attr('href')).collapse();
});
</script>
