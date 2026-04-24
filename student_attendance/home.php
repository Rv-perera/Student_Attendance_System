<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACBT – Student Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --green-deep:   #083d22;
            --green-mid:    #147a46;
            --green-bright: #1db954;
            --green-glow:   #22c55e;
            --green-pale:   #e8faf0;
            --green-pale2:  #d1f5e0;
            --gold:         #d4a843;
            --gold-light:   #f0c96a;
            --sidebar:      #071e10;
            --sidebar2:     #0c3520;
            --surface:      #f3f9f5;
            --white:        #ffffff;
            --text:         #0d1f13;
            --muted:        #5a7a68;
            --border:       rgba(20,122,70,.10);
            --shadow:       0 2px 18px rgba(10,77,46,.08);
        }

        html, body {
            height: 100%;
            font-family: 'Outfit', sans-serif;
            background: var(--surface);
            color: var(--text);
        }

        /* thin gold top accent */
        .sidebar::before {
            content:'';
            position: absolute; top:0; left:0; right:0; height:2px;
            background: linear-gradient(to right, var(--gold), var(--green-bright), var(--gold));
        }

        .sb-brand {
            padding: 30px 22px 22px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            display: flex; align-items: center; gap: 12px;
        }
        .sb-logo {
            width: 44px; height: 44px; border-radius: 50%;
            border: 2px solid var(--gold);
            overflow: hidden; flex-shrink:0;
            box-shadow: 0 0 14px rgba(212,168,67,.35);
        }
        .sb-logo img { width:100%; height:100%; object-fit:cover; }
        .sb-title {
            font-family: 'DM Serif Display', serif;
            font-size: .92rem; color: #fff; line-height: 1.25;
        }
        .sb-title small {
            display: block;
            font-family: 'Outfit', sans-serif;
            font-size: .58rem; font-weight:600;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold-light); margin-top:2px;
        }

        .sb-section {
            font-size: .58rem; font-weight:700; letter-spacing:2.5px;
            text-transform:uppercase; color:rgba(255,255,255,.22);
            padding: 18px 22px 6px;
        }

        .sb-nav { flex:1; overflow-y:auto; padding-bottom:12px; }

        .sb-link {
            display: flex; align-items:center; gap:10px;
            padding: 10px 22px;
            font-size: .83rem; font-weight:500;
            color: rgba(255,255,255,.45);
            text-decoration:none;
            border-left: 3px solid transparent;
            transition: all .2s;
            cursor: pointer;
        }
        .sb-link svg { width:17px; height:17px; flex-shrink:0; stroke:currentColor; fill:none; }
        .sb-link:hover  { color:#fff; background:rgba(255,255,255,.05); }
        .sb-link.active { color:var(--green-glow); border-left-color:var(--green-glow); background:rgba(34,197,94,.07); }

        .sb-footer {
            padding:16px 22px;
            border-top:1px solid rgba(255,255,255,.06);
            font-size:.65rem; color:rgba(255,255,255,.2);
            letter-spacing:1px;
        }

        /* ══════════════════════════════
           MAIN AREA
        ══════════════════════════════ */
        .main {
            margin-left: 80px;
            min-height: 100vh;
            display: flex; flex-direction:column;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            height: 64px;
            display: flex; align-items:center; justify-content:space-between;
            padding: 0 32px;
            position: sticky; top:0; z-index:100;
            box-shadow: 0 1px 10px rgba(10,77,46,.06);
        }
        .topbar-left { display:flex; align-items:center; gap:14px; }
        .topbar-left h5 {
            font-family:'DM Serif Display',serif;
            font-size:1.05rem; color:var(--text);
        }
        .topbar-date {
            font-size:.72rem; color:var(--muted); font-weight:500;
            background: var(--green-pale); border:1px solid var(--green-pale2);
            padding:3px 10px; border-radius:20px;
        }
        .topbar-right { display:flex; align-items:center; gap:14px; }
        .user-pill {
            display:flex; align-items:center; gap:10px;
            background: var(--green-pale); border:1px solid var(--green-pale2);
            border-radius:30px; padding:5px 14px 5px 6px;
            cursor:pointer;
        }
        .user-avatar {
            width:32px; height:32px; border-radius:50%;
            background:linear-gradient(135deg,var(--green-mid),var(--green-bright));
            display:flex; align-items:center; justify-content:center;
            font-size:.8rem; font-weight:800; color:#fff;
            box-shadow:0 2px 8px rgba(29,185,84,.35);
        }
        .user-name { font-size:.8rem; font-weight:600; color:var(--text); }
        .user-role { font-size:.65rem; color:var(--muted); }

        /* ── CONTENT ── */
        .content { flex:1; padding:30px 32px; }

        /* ── TAB NAV ── */
        .tab-strip {
            display:flex; gap:4px;
            background:var(--white);
            border:1px solid var(--border);
            border-radius:14px; padding:5px;
            width:fit-content;
            margin-bottom:28px;
            box-shadow:var(--shadow);
        }
        .tab-btn {
            display:flex; align-items:center; gap:7px;
            padding:9px 22px;
            font-family:'Outfit',sans-serif;
            font-size:.82rem; font-weight:600;
            border:none; border-radius:10px;
            cursor:pointer; background:transparent;
            color:var(--muted);
            transition:all .22s;
        }
        .tab-btn svg { width:15px; height:15px; stroke:currentColor; fill:none; }
        .tab-btn.active {
            background:linear-gradient(135deg,var(--green-mid),var(--green-bright));
            color:#fff;
            box-shadow:0 3px 14px rgba(29,185,84,.32);
        }
        .tab-btn:hover:not(.active) { background:var(--green-pale); color:var(--green-mid); }

        /* ── PANELS ── */
        .tab-panel { display:none; }
        .tab-panel.active { display:block; animation: fadeIn .3s ease; }
        @keyframes fadeIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

        /* ══ WELCOME PANEL ══ */

        /* Hero banner */
        .hero {
            background:linear-gradient(135deg, var(--green-deep) 0%, var(--green-mid) 100%);
            border-radius:20px; padding:36px 40px;
            color:#fff; position:relative; overflow:hidden;
            margin-bottom:26px;
            box-shadow:0 8px 32px rgba(10,77,46,.22);
        }
        /* decorative circles */
        .hero::before {
            content:''; position:absolute;
            width:280px; height:280px; border-radius:50%;
            background:rgba(255,255,255,.04);
            top:-80px; right:-60px;
        }
        .hero::after {
            content:''; position:absolute;
            width:180px; height:180px; border-radius:50%;
            background:rgba(255,255,255,.04);
            bottom:-60px; right:160px;
        }
        /* photo strip on right */
        .hero-photo {
            position:absolute; top:0; right:0; bottom:0;
            width:300px;
            background:url('photos/acbt.png.jpg') center/cover no-repeat;
            opacity:.18;
            border-radius:0 20px 20px 0;
        }
        .hero-inner { position:relative; z-index:2; }
        .hero-badge {
            display:inline-flex; align-items:center; gap:6px;
            background:rgba(212,168,67,.2); border:1px solid rgba(212,168,67,.4);
            border-radius:20px; padding:4px 12px;
            font-size:.63rem; font-weight:700; letter-spacing:2px;
            text-transform:uppercase; color:var(--gold-light);
            margin-bottom:12px;
        }
        .hero-badge::before {
            content:''; width:6px; height:6px; border-radius:50%;
            background:var(--gold-light);
            animation:blink 2s infinite;
        }
        @keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
        .hero h2 {
            font-family:'DM Serif Display',serif;
            font-size:2rem; line-height:1.2; margin-bottom:8px;
        }
        .hero h2 em { color:var(--gold-light); font-style:normal; }
        .hero p { font-size:.85rem; color:rgba(255,255,255,.65); max-width:420px; }

        /* Quick stats row */
        .stats-row {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(200px,1fr));
            gap:18px; margin-bottom:26px;
        }
        .stat-card {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:16px; padding:22px 20px;
            box-shadow:var(--shadow);
            position:relative; overflow:hidden;
            transition:transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(10,77,46,.12); }
        .stat-card::before {
            content:''; position:absolute;
            top:0; left:0; right:0; height:3px;
        }
        .stat-card.c1::before { background:linear-gradient(to right,var(--green-mid),var(--green-bright)); }
        .stat-card.c2::before { background:linear-gradient(to right,#f59e0b,#fbbf24); }
        .stat-card.c3::before { background:linear-gradient(to right,#ef4444,#f87171); }
        .stat-card.c4::before { background:linear-gradient(to right,#3b82f6,#60a5fa); }

        .stat-icon {
            width:42px; height:42px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            margin-bottom:14px;
        }
        .stat-icon svg { width:20px; height:20px; fill:none; }
        .c1 .stat-icon { background:#dcfce7; } .c1 .stat-icon svg { stroke:var(--green-mid); }
        .c2 .stat-icon { background:#fef9c3; } .c2 .stat-icon svg { stroke:#d97706; }
        .c3 .stat-icon { background:#fee2e2; } .c3 .stat-icon svg { stroke:#ef4444; }
        .c4 .stat-icon { background:#eff6ff; } .c4 .stat-icon svg { stroke:#3b82f6; }

        .stat-card h3 { font-size:1.75rem; font-weight:800; color:var(--text); line-height:1; }
        .stat-card p  { font-size:.75rem; color:var(--muted); font-weight:500; margin-top:4px; }
        .stat-pill {
            position:absolute; top:18px; right:16px;
            font-size:.62rem; font-weight:700; padding:2px 9px;
            border-radius:20px;
        }
        .pill-green { background:#dcfce7; color:#16a34a; }
        .pill-red   { background:#fee2e2; color:#dc2626; }
        .pill-blue  { background:#eff6ff; color:#2563eb; }
        .pill-gold  { background:#fef9c3; color:#b45309; }

        /* Two-col section */
        .two-col { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:26px; }
        @media(max-width:900px){ .two-col{grid-template-columns:1fr;} }

        .panel-card {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:16px; overflow:hidden;
            box-shadow:var(--shadow);
        }
        .panel-head {
            display:flex; align-items:center; justify-content:space-between;
            padding:16px 20px;
            border-bottom:1px solid var(--border);
        }
        .panel-head h6 {
            font-size:.85rem; font-weight:700; color:var(--text);
            display:flex; align-items:center; gap:8px;
        }
        .panel-head h6 svg { width:16px; height:16px; stroke:var(--green-mid); fill:none; }
        .panel-head a {
            font-size:.72rem; font-weight:600; color:var(--green-mid);
            text-decoration:none;
        }
        .panel-head a:hover { color:var(--green-bright); }
        .panel-body { padding:16px 20px; }

        /* Quick actions */
        .qa-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .qa-btn {
            display:flex; flex-direction:column; align-items:center; gap:8px;
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:12px; padding:18px 12px;
            text-decoration:none; cursor:pointer;
            transition:all .22s;
        }
        .qa-btn:hover {
            border-color:var(--green-bright);
            background:var(--green-pale);
            box-shadow:0 0 0 3px rgba(34,197,94,.1);
            text-decoration:none;
        }
        .qa-btn svg { width:24px; height:24px; stroke:var(--green-mid); fill:none; }
        .qa-btn span { font-size:.75rem; font-weight:600; color:var(--text); text-align:center; }

        /* Recent activity list */
        .activity-list { list-style:none; }
        .activity-list li {
            display:flex; align-items:flex-start; gap:12px;
            padding:11px 0;
            border-bottom:1px solid var(--border);
            font-size:.8rem; color:var(--muted);
        }
        .activity-list li:last-child { border-bottom:none; }
        .activity-dot {
            width:8px; height:8px; border-radius:50%;
            margin-top:4px; flex-shrink:0;
        }
        .dot-green { background:var(--green-bright); }
        .dot-gold  { background:var(--gold); }
        .dot-blue  { background:#3b82f6; }
        .activity-list li strong { color:var(--text); font-weight:600; }

        /* ══ MOODLE PANEL ══ */
        .moodle-wrap {
            background:var(--white);
            border:1px solid var(--border);
            border-radius:20px; overflow:hidden;
            box-shadow:var(--shadow);
        }
        .moodle-header {
            display:flex; align-items:center; justify-content:space-between;
            padding:18px 24px;
            border-bottom:1px solid var(--border);
            background:linear-gradient(135deg,var(--green-deep),var(--green-mid));
        }
        .moodle-header-left {
            display:flex; align-items:center; gap:10px;
        }
        .moodle-header-left svg { width:20px; height:20px; stroke:#fff; fill:none; }
        .moodle-header h6 { font-size:.9rem; font-weight:700; color:#fff; margin:0; }
        .moodle-header p  { font-size:.7rem; color:rgba(255,255,255,.6); margin:0; }
        .moodle-badge {
            background:rgba(212,168,67,.2); border:1px solid rgba(212,168,67,.4);
            border-radius:20px; padding:4px 12px;
            font-size:.62rem; font-weight:700; letter-spacing:1.5px;
            text-transform:uppercase; color:var(--gold-light);
        }
        .moodle-iframe {
            width:100%; height:600px; border:none; display:block;
        }

        /* ══ RESPONSIVE ══ */
        @media(max-width:768px){
            .sidebar { width:200px; }
            .main    { margin-left:200px; }
            .content { padding:20px; }
            .hero    { padding:24px; }
            .hero h2 { font-size:1.4rem; }
        }
        @media(max-width:576px){
            .sidebar { display:none; }
            .main    { margin-left:0; }
        }
    </style>
</head>
<body>

<!-- ══════════════ MAIN ══════════════ -->
<div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <h5>Student Attendance System</h5>
            <span class="topbar-date"><?php echo date('l, d F Y'); ?></span>
        </div>
        <div class="topbar-right">
            <div class="user-pill">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['login_name'], 0, 1)); ?>
                </div>
                <div>
                    <div class="user-name"><?php echo $_SESSION['login_name']; ?></div>
                    <div class="user-role">User</div>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="content">

        <!-- Tab strip -->
        <div class="tab-strip">
            <button class="tab-btn active" onclick="switchTab('welcome', this)">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                Welcome
            </button>
            <button class="tab-btn" onclick="switchTab('moodle', this)">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                Moodle LMS
            </button>
        </div>

        <!-- ══ WELCOME TAB ══ -->
        <div class="tab-panel active" id="tab-welcome">

            <!-- Hero -->
            <div class="hero">
                <div class="hero-photo"></div>
                <div class="hero-inner">
                    <div class="hero-badge">Active Session</div>
                    <h2>Welcome back, <em><?php echo $_SESSION['login_name']; ?></em> 👋</h2>
                    <p>Here's your attendance system overview. Manage students, track records, and access Moodle LMS all in one place.</p>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card c1">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                    </div>
                    <span class="stat-pill pill-green">+12%</span>
                    <h3>—</h3>
                    <p>Total Students</p>
                </div>
                <div class="stat-card c2">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </div>
                    <span class="stat-pill pill-gold">Today</span>
                    <h3>—</h3>
                    <p>Present Today</p>
                </div>
                <div class="stat-card c3">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    </div>
                    <span class="stat-pill pill-red">Today</span>
                    <h3>—</h3>
                    <p>Absent Today</p>
                </div>
                <div class="stat-card c4">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                    </div>
                    <span class="stat-pill pill-blue">Active</span>
                    <h3>—</h3>
                    <p>Active Classes</p>
                </div>
            </div>

            <!-- Two column: Quick Actions + Recent Activity -->
            <div class="two-col">

                <!-- Quick Actions -->
                <div class="panel-card">
                    <div class="panel-head">
                        <h6>
                            <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="panel-body">
                        <div class="qa-grid">
                            <a class="qa-btn" href="#">
                                <svg viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                <span>Mark Attendance</span>
                            </a>
                            <a class="qa-btn" href="#">
                                <svg viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
                                <span>Add Student</span>
                            </a>
                            <a class="qa-btn" href="#">
                                <svg viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                <span>Export Report</span>
                            </a>
                            <a class="qa-btn" href="#" onclick="switchTab('moodle', document.querySelectorAll('.tab-btn')[1]); return false;">
                                <svg viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                                <span>Open Moodle</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="panel-card">
                    <div class="panel-head">
                        <h6>
                            <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            Recent Activity
                        </h6>
                        <a href="#">View all</a>
                    </div>
                    <div class="panel-body">
                        <ul class="activity-list">
                            <li>
                                <div class="activity-dot dot-green"></div>
                                <div><strong>Attendance marked</strong> — Morning session completed</div>
                            </li>
                            <li>
                                <div class="activity-dot dot-blue"></div>
                                <div><strong>New student added</strong> — Student record created</div>
                            </li>
                            <li>
                                <div class="activity-dot dot-gold"></div>
                                <div><strong>Report exported</strong> — Weekly report generated</div>
                            </li>
                            <li>
                                <div class="activity-dot dot-green"></div>
                                <div><strong>System login</strong> — Session started successfully</div>
                            </li>
                            <li>
                                <div class="activity-dot dot-blue"></div>
                                <div><strong>Moodle sync</strong> — LMS connection verified</div>
                            </li>
                        </ul>
                    </div>
                </div>

            </div><!-- /two-col -->

        </div><!-- /#tab-welcome -->

        <!-- ══ MOODLE TAB ══ -->
        <div class="tab-panel" id="tab-moodle">
            <div class="moodle-wrap">
                <div class="moodle-header">
                    <div class="moodle-header-left">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                        <div>
                            <h6>Moodle LMS — ACBT Navigate</h6>
                            <p>Learning Management System Portal</p>
                        </div>
                    </div>
                    <div class="moodle-badge">Live</div>
                </div>
                <iframe class="moodle-iframe"
                    src="https://login.navigate.navitas.com/ACBTMDX/index/login?SAMLRequest=fVPLbtswELznKwLdrWfsBoQlwHX6MODagq3m0NuKohuiFKlyV4n796UeaewiEC8CljOzM8vVEqFWDVu19KQP4ncrkG5u3TnXSiPrL1OvtZoZQIlMQy2QEWfH1bcti%2F2QNdaQ4UZ5%2F9GmWYAoLEmjB9rmIfX2u0%2Fb%2FZfNroT7ZBHxMEnmZVKGSSju73hczRMe8cWHMIrhBBDxamA%2BCotOJvWc6qiF2IqNRgJNrhzGd7NwPouSIopZFLH54seAy0fjH6WupP457bccQMi%2BFkU%2By%2FfHYhBZveZYG41tLexR2GfJxffDNvWeiBpkQQBnib4SYLUPvCRf%2FQqgaZTk0DGDbloBH%2Fhe1ssuuxrrk9jsSkbDsyRAn5t6GVyi3ngN2zn%2Fm4fcuBZ%2F%2Bnp3PhtbA03H7Cqymp16KGu62SIJTd4%2FlZVS5mVtBZBIPbKtczz4uO56ZWfcK1H1W%2BYmReJMt2tTN2Aldo8nzsBpzP6W%2FxK%2BVm5lDuKUTW4VZ7zDuXLuPi%2FGVt0rC%2B56FxY0NsbSOLZ3xQfXwYTt7Ob1%2BvKXyf4C"
                    frameborder="0" allowfullscreen>
                </iframe>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function switchTab(name, btn) {
        // hide all panels
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        // deactivate all buttons
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        // show target
        document.getElementById('tab-' + name).classList.add('active');
        if(btn) btn.classList.add('active');
    }

    // Existing AJAX handlers preserved
    $('#manage-records').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_track',
            data: new FormData($(this)[0]),
            cache: false, contentType: false, processData: false,
            method: 'POST', type: 'POST',
            success: function(resp){
                resp = JSON.parse(resp);
                if(resp.status == 1){
                    alert_toast("Data successfully saved", 'success');
                    setTimeout(function(){ location.reload(); }, 800);
                }
            }
        });
    });

    $('#tracking_id').on('keypress', function(e){
        if(e.which == 13) get_person();
    });
    $('#check').on('click', function(){ get_person(); });

    function get_person(){
        start_load();
        $.ajax({
            url: 'ajax.php?action=get_pdetails',
            method: "POST",
            data: { tracking_id: $('#tracking_id').val() },
            success: function(resp){
                if(resp){
                    resp = JSON.parse(resp);
                    if(resp.status == 1){
                        $('#name').html(resp.name);
                        $('#address').html(resp.address);
                        $('[name="person_id"]').val(resp.id);
                        $('#details').show();
                        end_load();
                    } else if(resp.status == 2){
                        alert_toast("Unknown tracking id.", 'danger');
                        end_load();
                    }
                }
            }
        });
    }
</script>
</body>
</html>
