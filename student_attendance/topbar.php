<!-- ════════════════════════════════════════
     ACBT MODERN TOPBAR  — drop-in replacement
     Matches the green/gold design system from
     login.php and home.php
════════════════════════════════════════ -->
 
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
 
<style>
/* ── Reset scoped to topbar ── */
#acbt-topbar *, #acbt-topbar *::before, #acbt-topbar *::after {
    box-sizing: border-box;
    margin: 0; padding: 0;
    font-family: 'Outfit', sans-serif;
}
 
/* ════════════════════════════
   TOPBAR WRAPPER
════════════════════════════ */
#acbt-topbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 999;   /* lower than modals (Bootstrap modal = 1050, uni_modal overlay = 1040+) */
    height: 62px;
 
    /* Deep green → brighter green gradient */
    background: linear-gradient(135deg, #083d22 0%, #0e5c30 45%, #147a46 100%);
 
    display: flex;
    align-items: center;
    padding: 0 20px 0 16px;
    gap: 0;
 
    /* gold bottom accent line */
    border-bottom: 2px solid transparent;
    border-image: linear-gradient(to right, #d4a843, #22c55e, #d4a843) 1;
 
    box-shadow: 0 4px 24px rgba(5, 30, 14, 0.45);
}
 
/* subtle grain overlay */
#acbt-topbar::after {
    content: '';
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    opacity: .04;
    pointer-events: none;
    z-index: 0;
}
 
#acbt-topbar > * { position: relative; z-index: 1; }
 
/* ── LOGO + BRAND ── */
.tb-brand {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-shrink: 0;
    margin-right: 20px;
}
 
.tb-logo-ring {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: 2px solid #d4a843;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 0 12px rgba(212,168,67,.4);
}
.tb-logo-ring img {
    width: 100%; height: 100%; object-fit: cover;
    display: block;
}
 
.tb-brand-text {
    line-height: 1.2;
}
.tb-brand-name {
    font-family: 'DM Serif Display', serif;
    font-size: .95rem;
    color: #fff;
    white-space: nowrap;
}
.tb-brand-sub {
    font-size: .58rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #f0c96a;
    white-space: nowrap;
}
 
/* vertical divider */
.tb-divider {
    width: 1px;
    height: 28px;
    background: rgba(255,255,255,.15);
    flex-shrink: 0;
    margin: 0 16px;
}
 
/* ── SEARCH BAR ── */
.tb-search {
    position: relative;
    flex: 0 1 320px;
    min-width: 0;
    margin: 0 auto;
}
.tb-search input {
    width: 100%;
    height: 36px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 20px;
    padding: 0 38px 0 36px;
    font-family: 'Outfit', sans-serif;
    font-size: .82rem;
    text-align: center;
    color: #fff;
    outline: none;
    transition: background .25s, border-color .25s, box-shadow .25s;
}
.tb-search input::placeholder { color: rgba(255,255,255,.35); }
.tb-search input:focus {
    background: rgba(255,255,255,.16);
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34,197,94,.18);
}
.tb-search .search-ico {
    position: absolute;
    left: 12px; top: 50%; transform: translateY(-50%);
    width: 15px; height: 15px;
    stroke: rgba(255,255,255,.45);
    fill: none; pointer-events: none;
    transition: stroke .25s;
}
.tb-search:focus-within .search-ico { stroke: #22c55e; }
.tb-search .search-kbd {
    position: absolute;
    right: 10px; top: 50%; transform: translateY(-50%);
    font-size: .58rem; font-weight: 700;
    color: rgba(255,255,255,.3);
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 4px; padding: 1px 5px;
    pointer-events: none;
}
 
/* spacer */
.tb-spacer { flex: 1; }
 
/* ── RIGHT CLUSTER ── */
.tb-right {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
 
/* icon buttons (notifications, etc.) */
.tb-icon-btn {
    position: relative;
    width: 36px; height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.12);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .2s, border-color .2s;
    text-decoration: none;
}
.tb-icon-btn:hover {
    background: rgba(255,255,255,.16);
    border-color: rgba(255,255,255,.25);
}
.tb-icon-btn svg {
    width: 16px; height: 16px;
    stroke: rgba(255,255,255,.7);
    fill: none;
}
/* notification dot */
.tb-notif-dot {
    position: absolute;
    top: 6px; right: 6px;
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #22c55e;
    border: 2px solid #083d22;
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,.4); }
    50%      { box-shadow: 0 0 0 5px rgba(34,197,94,0); }
}
 
/* ── USER DROPDOWN ── */
.tb-user-wrap {
    position: relative;
}
 
.tb-user-btn {
    display: flex;
    align-items: center;
    gap: 9px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 30px;
    padding: 4px 12px 4px 5px;
    cursor: pointer;
    transition: background .2s, border-color .2s, box-shadow .2s;
    text-decoration: none;
    user-select: none;
}
.tb-user-btn:hover {
    background: rgba(255,255,255,.17);
    border-color: rgba(255,255,255,.28);
    box-shadow: 0 4px 14px rgba(0,0,0,.2);
    text-decoration: none;
}
 
.tb-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: linear-gradient(135deg, #147a46, #22c55e);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 800; color: #fff;
    box-shadow: 0 2px 8px rgba(29,185,84,.4);
    flex-shrink: 0;
}
 
.tb-user-info { line-height: 1.2; }
.tb-user-name {
    font-size: .78rem; font-weight: 700; color: #fff;
    white-space: nowrap;
}
.tb-user-role {
    font-size: .6rem; font-weight: 500;
    color: rgba(255,255,255,.45);
    white-space: nowrap;
}
 
.tb-chevron {
    width: 14px; height: 14px;
    stroke: rgba(255,255,255,.5); fill: none;
    transition: transform .25s;
    flex-shrink: 0;
}
.tb-user-wrap.open .tb-chevron { transform: rotate(180deg); }
 
/* dropdown menu */
.tb-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 200px;
    background: #0c1f10;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 16px 48px rgba(0,0,0,.5);
    opacity: 0;
    transform: translateY(-8px) scale(.97);
    pointer-events: none;
    transition: opacity .22s, transform .22s;
    z-index: 1000;
}
.tb-user-wrap.open .tb-dropdown {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: all;
}
 
/* dropdown header */
.tb-dd-header {
    padding: 14px 16px 10px;
    border-bottom: 1px solid rgba(255,255,255,.07);
}
.tb-dd-header .name {
    font-size: .82rem; font-weight: 700; color: #fff;
}
.tb-dd-header .role {
    font-size: .66rem; color: #f0c96a; font-weight: 500;
    letter-spacing: .5px; margin-top: 1px;
}
 
/* dropdown items */
.tb-dd-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 16px;
    font-size: .8rem; font-weight: 500;
    color: rgba(255,255,255,.55);
    text-decoration: none;
    cursor: pointer;
    transition: background .18s, color .18s;
    border: none; background: none; width: 100%; text-align: left;
}
.tb-dd-item svg {
    width: 15px; height: 15px;
    stroke: currentColor; fill: none; flex-shrink: 0;
}
.tb-dd-item:hover { background: rgba(255,255,255,.06); color: #fff; }
.tb-dd-item:last-child { color: rgba(239,68,68,.7); }
.tb-dd-item:last-child:hover { background: rgba(239,68,68,.08); color: #f87171; }
 
.tb-dd-sep {
    height: 1px;
    background: rgba(255,255,255,.07);
    margin: 2px 0;
}
 
/* ── BODY OFFSET (so page content doesn't hide under topbar) ── */
body { padding-top: 62px !important; }
 
/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .tb-brand-text  { display: none; }
    .tb-divider     { display: none; }
    .tb-search      { flex: 0 1 180px; }
    .tb-user-info   { display: none; }
    .tb-user-btn    { padding: 4px 8px 4px 5px; }
}
@media (max-width: 480px) {
    .tb-search { display: none; }
}
</style>
 
<!-- ════ TOPBAR HTML ════ -->
<nav id="acbt-topbar">
 
    <!-- Brand -->
    <div class="tb-brand">
        <div class="tb-logo-ring">
            <img src="photos/images.jpg.jpeg" alt="ACBT Logo">
        </div>
        <div class="tb-brand-text">
            <div class="tb-brand-name">ACBT</div>
            <div class="tb-brand-sub">Attendance System</div>
        </div>
    </div>
 
    <div class="tb-divider"></div>
 
    <!-- Search -->
    <div class="tb-search">
        <svg class="search-ico" viewBox="0 0 24 24" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
        </svg>
        <input type="text" id="topbar-search" placeholder="Search students, reports…" autocomplete="off">
        <span class="search-kbd">⌘K</span>
    </div>
 
    <div class="tb-spacer"></div>
 
    <!-- Right cluster -->
    <div class="tb-right">
 
        <!-- Notifications -->
        <div class="tb-icon-btn" title="Notifications">
            <div class="tb-notif-dot"></div>
            <svg viewBox="0 0 24 24" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
            </svg>
        </div>
 
        <!-- Settings -->
        <div class="tb-icon-btn" title="Settings">
            <svg viewBox="0 0 24 24" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.43l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
        </div>
 
        <!-- Thin divider -->
        <div style="width:1px;height:24px;background:rgba(255,255,255,.12);margin:0 4px;"></div>
 
        <!-- User dropdown -->
        <div class="tb-user-wrap" id="tb-user-wrap">
            <div class="tb-user-btn" id="tb-user-btn">
                <div class="tb-avatar" id="tb-avatar-initial">
                    <?php echo strtoupper(substr($_SESSION['login_name'], 0, 1)); ?>
                </div>
                <div class="tb-user-info">
                    <div class="tb-user-name"><?php echo htmlspecialchars($_SESSION['login_name']); ?></div>
                    <div class="tb-user-role">Administrator</div>
                </div>
                <svg class="tb-chevron" viewBox="0 0 24 24" stroke-width="2.2" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </div>
 
            <!-- Dropdown -->
            <div class="tb-dropdown" id="tb-dropdown">
                <div class="tb-dd-header">
                    <div class="name"><?php echo htmlspecialchars($_SESSION['login_name']); ?></div>
                    <div class="role">Administrator</div>
                </div>
 
                <a class="tb-dd-item" href="javascript:void(0)" id="manage_my_account">
                    <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                    Manage Account
                </a>
                <a class="tb-dd-item" href="#">
                    <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.43l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    Settings
                </a>
 
                <div class="tb-dd-sep"></div>
 
                <a class="tb-dd-item" href="ajax.php?action=logout">
                    <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                    Logout
                </a>
            </div>
        </div>
 
    </div><!-- /tb-right -->
</nav>
 
<script>
// ── User dropdown toggle ──
(function(){
    const wrap = document.getElementById('tb-user-wrap');
    const btn  = document.getElementById('tb-user-btn');
    if(!wrap || !btn) return;
 
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        wrap.classList.toggle('open');
    });
    document.addEventListener('click', function(){
        wrap.classList.remove('open');
    });
    wrap.addEventListener('click', function(e){ e.stopPropagation(); });
})();
 
// ── Manage account modal ──
$('#manage_my_account').click(function(){
    uni_modal(
        "Manage Account",
        "manage_user.php?id=<?php echo $_SESSION['login_id'] ?>&mtype=own"
    );
});
 
// ── Search focus shortcut (⌘K / Ctrl+K) ──
document.addEventListener('keydown', function(e){
    if((e.metaKey || e.ctrlKey) && e.key === 'k'){
        e.preventDefault();
        var s = document.getElementById('topbar-search');
        if(s) s.focus();
    }
});
</script>