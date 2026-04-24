<?php ?>
 
<style>
/* ══ PAGE VARS (inherit from global if set) ══ */
:root {
    --green-deep:   #083d22;
    --green-mid:    #147a46;
    --green-bright: #1db954;
    --green-glow:   #22c55e;
    --green-pale:   #e8faf0;
    --green-pale2:  #d1f5e0;
    --gold:         #d4a843;
    --gold-light:   #f0c96a;
    --surface:      #f3f9f5;
    --white:        #ffffff;
    --text:         #0d1f13;
    --muted:        #5a7a68;
    --border:       rgba(20,122,70,.10);
    --shadow:       0 2px 18px rgba(10,77,46,.08);
    --shadow-md:    0 6px 28px rgba(10,77,46,.13);
}
 
/* ══ PAGE WRAPPER ══ */
.users-page {
    padding: 28px 28px 40px;
    font-family: 'Outfit', sans-serif;
    min-height: 100vh;
    background: var(--surface);
}
 
/* ══ PAGE HEADER ══ */
.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 26px;
    flex-wrap: wrap;
    gap: 14px;
}
.page-header-left h4 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.55rem;
    color: var(--text);
    line-height: 1.2;
    margin: 0;
}
.page-header-left p {
    font-size: .78rem;
    color: var(--muted);
    margin: 4px 0 0;
}
.breadcrumb-strip {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .68rem;
    font-weight: 600;
    color: var(--muted);
    letter-spacing: .3px;
    margin-bottom: 6px;
}
.breadcrumb-strip span { color: var(--green-mid); }
.breadcrumb-strip i { font-size: .55rem; color: var(--muted); }
 
/* ══ NEW USER BUTTON ══ */
.btn-new-user {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright));
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
    font-family: 'Outfit', sans-serif;
    font-size: .83rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(29,185,84,.30);
    transition: transform .18s, box-shadow .18s;
    text-decoration: none;
    white-space: nowrap;
}
.btn-new-user:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(29,185,84,.42);
    color: #fff;
    text-decoration: none;
}
.btn-new-user svg {
    width: 15px; height: 15px;
    stroke: #fff; fill: none; flex-shrink: 0;
}
 
/* ══ STATS ROW ══ */
.stats-strip {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px,1fr));
    gap: 14px;
    margin-bottom: 24px;
}
.stat-chip {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 12px;
    transition: transform .18s, box-shadow .18s;
}
.stat-chip:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
.stat-chip-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stat-chip-icon svg { width: 18px; height: 18px; fill: none; }
.chip-green .stat-chip-icon { background: var(--green-pale); }
.chip-green .stat-chip-icon svg { stroke: var(--green-mid); }
.chip-gold  .stat-chip-icon { background: #fef9c3; }
.chip-gold  .stat-chip-icon svg { stroke: #b45309; }
.chip-blue  .stat-chip-icon { background: #eff6ff; }
.chip-blue  .stat-chip-icon svg { stroke: #3b82f6; }
.stat-chip-info .num {
    font-size: 1.35rem; font-weight: 800; color: var(--text); line-height: 1;
}
.stat-chip-info .lbl {
    font-size: .67rem; font-weight: 600; color: var(--muted);
    letter-spacing: .5px; margin-top: 2px;
}
 
/* ══ MAIN CARD ══ */
.users-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow);
}
 
.users-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-mid) 100%);
    flex-wrap: wrap;
    gap: 12px;
}
.users-card-header-left {
    display: flex; align-items: center; gap: 10px;
}
.users-card-header-left svg {
    width: 18px; height: 18px; stroke: rgba(255,255,255,.7); fill: none;
}
.users-card-header h6 {
    font-size: .9rem; font-weight: 700; color: #fff; margin: 0;
}
.users-card-header p {
    font-size: .68rem; color: rgba(255,255,255,.5); margin: 2px 0 0;
}
 
/* search inside card header */
.card-search {
    position: relative;
    flex: 0 1 220px;
}
.card-search svg {
    position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
    width: 14px; height: 14px; stroke: rgba(255,255,255,.4); fill: none;
    pointer-events: none;
}
.card-search input {
    width: 100%; height: 34px;
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 20px;
    padding: 0 12px 0 32px;
    font-family: 'Outfit', sans-serif;
    font-size: .78rem; color: #fff;
    outline: none;
    transition: background .2s, border-color .2s;
}
.card-search input::placeholder { color: rgba(255,255,255,.3); }
.card-search input:focus {
    background: rgba(255,255,255,.16);
    border-color: var(--green-glow);
}
 
.users-card-body { padding: 0; }
 
/* ══ TABLE ══ */
.users-table-wrap {
    overflow-x: auto;
}
.users-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .83rem;
}
.users-table thead tr {
    background: var(--green-pale);
    border-bottom: 2px solid var(--green-pale2);
}
.users-table thead th {
    padding: 13px 18px;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--green-mid);
    white-space: nowrap;
}
.users-table thead th:first-child { border-radius: 0; }
.users-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
.users-table tbody tr:last-child { border-bottom: none; }
.users-table tbody tr:hover { background: #f7fdf9; }
.users-table tbody td {
    padding: 14px 18px;
    color: var(--text);
    vertical-align: middle;
}
 
/* row number */
.td-num {
    font-size: .75rem;
    font-weight: 700;
    color: var(--muted);
    text-align: center;
    width: 48px;
}
 
/* user name cell */
.user-cell {
    display: flex;
    align-items: center;
    gap: 11px;
}
.user-avatar-sm {
    width: 34px; height: 34px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright));
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 800; color: #fff;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(29,185,84,.28);
}
.user-cell-info .name {
    font-size: .83rem; font-weight: 700; color: var(--text);
}
.user-cell-info .uname {
    font-size: .7rem; color: var(--muted); margin-top: 1px;
}
 
/* type badge */
.type-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 20px;
    font-size: .68rem; font-weight: 700; letter-spacing: .5px;
    white-space: nowrap;
}
.badge-admin  { background: rgba(212,168,67,.15); color: #92660a; border: 1px solid rgba(212,168,67,.3); }
.badge-staff  { background: var(--green-pale);    color: var(--green-mid); border: 1px solid var(--green-pale2); }
.badge-alumni { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.type-badge::before {
    content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor;
}
 
/* action dropdown */
.action-wrap { position: relative; display: inline-block; text-align: left; }
.btn-action {
    display: inline-flex; align-items: center; gap: 6px;
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright));
    color: #fff; border: none; border-radius: 8px;
    padding: 6px 14px;
    font-family: 'Outfit', sans-serif;
    font-size: .75rem; font-weight: 700;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(29,185,84,.25);
    transition: transform .15s, box-shadow .15s;
}
.btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(29,185,84,.38); }
.btn-action svg { width: 12px; height: 12px; stroke: #fff; fill: none; }
 
.action-menu {
    position: absolute;
    right: 0; top: calc(100% + 6px);
    min-width: 160px;
    background: #0c1f10;
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 36px rgba(0,0,0,.4);
    opacity: 0; transform: translateY(-6px) scale(.97);
    pointer-events: none;
    transition: opacity .2s, transform .2s;
    z-index: 200;
}
.action-wrap.open .action-menu {
    opacity: 1; transform: translateY(0) scale(1);
    pointer-events: all;
}
.action-menu-item {
    display: flex; align-items: center; gap: 9px;
    padding: 10px 14px;
    font-size: .78rem; font-weight: 500;
    color: rgba(255,255,255,.6);
    text-decoration: none; cursor: pointer;
    border: none; background: none; width: 100%; text-align: left;
    transition: background .15s, color .15s;
}
.action-menu-item svg { width: 14px; height: 14px; stroke: currentColor; fill: none; flex-shrink: 0; }
.action-menu-item:hover { background: rgba(255,255,255,.06); color: #fff; }
.action-menu-item.danger { color: rgba(239,68,68,.75); }
.action-menu-item.danger:hover { background: rgba(239,68,68,.08); color: #f87171; }
.action-menu-sep { height: 1px; background: rgba(255,255,255,.07); margin: 2px 0; }
 
/* ══ EMPTY STATE ══ */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-state svg { width: 52px; height: 52px; stroke: #cde8d8; fill: none; margin-bottom: 14px; }
.empty-state h6 { font-size: .9rem; font-weight: 700; color: var(--muted); margin-bottom: 6px; }
.empty-state p  { font-size: .78rem; color: #aac; }
 
/* ══ TABLE FOOTER ══ */
.table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 24px;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
    gap: 10px;
}
.table-info {
    font-size: .74rem; color: var(--muted); font-weight: 500;
}
 
/* DataTables override — keep existing functionality, restyle */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-family: 'Outfit', sans-serif;
    font-size: .78rem;
    color: var(--muted);
    padding: 14px 24px;
}
.dataTables_wrapper .dataTables_filter { text-align: right; }
.dataTables_wrapper .dataTables_filter input {
    background: var(--green-pale);
    border: 1px solid var(--green-pale2);
    border-radius: 8px;
    padding: 5px 12px;
    font-family: 'Outfit', sans-serif;
    font-size: .78rem;
    color: var(--text);
    outline: none;
    margin-left: 8px;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--green-glow);
    box-shadow: 0 0 0 2px rgba(34,197,94,.12);
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 8px !important;
    padding: 4px 10px !important;
    font-size: .75rem !important;
    border: 1px solid var(--border) !important;
    margin: 0 2px;
    color: var(--muted) !important;
    background: var(--white) !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright)) !important;
    border-color: transparent !important;
    color: #fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--green-pale) !important;
    border-color: var(--green-pale2) !important;
    color: var(--green-mid) !important;
}
.dataTables_wrapper .dataTables_length select {
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 4px 8px;
    font-family: 'Outfit', sans-serif;
    background: var(--white);
    color: var(--text);
    outline: none;
    margin: 0 6px;
}
</style>
 
<div class="users-page">
 
    <!-- ══ PAGE HEADER ══ -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="breadcrumb-strip">
                <span>System</span>
                <i class="fa fa-chevron-right"></i>
                <span>Users</span>
            </div>
            <h4>User Management</h4>
            <p>Manage system accounts, roles and permissions</p>
        </div>
        <button class="btn-new-user" id="new_user">
            <svg viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New User
        </button>
    </div>
 
    <!-- ══ STATS STRIP ══ -->
    <?php
        include 'db_connect.php';
        $type_labels = ["","Admin","Staff","Alumnus/Alumna"];
 
        $total  = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
        $admins = $conn->query("SELECT COUNT(*) as c FROM users WHERE type=1")->fetch_assoc()['c'];
        $staff  = $conn->query("SELECT COUNT(*) as c FROM users WHERE type=2")->fetch_assoc()['c'];
    ?>
    <div class="stats-strip">
        <div class="stat-chip chip-green">
            <div class="stat-chip-icon">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
            </div>
            <div class="stat-chip-info">
                <div class="num"><?php echo $total; ?></div>
                <div class="lbl">Total Users</div>
            </div>
        </div>
        <div class="stat-chip chip-gold">
            <div class="stat-chip-icon">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
            </div>
            <div class="stat-chip-info">
                <div class="num"><?php echo $admins; ?></div>
                <div class="lbl">Admins</div>
            </div>
        </div>
        <div class="stat-chip chip-blue">
            <div class="stat-chip-icon">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z"/></svg>
            </div>
            <div class="stat-chip-info">
                <div class="num"><?php echo $staff; ?></div>
                <div class="lbl">Staff</div>
            </div>
        </div>
    </div>
 
    <!-- ══ MAIN CARD ══ -->
    <div class="users-card">
 
        <!-- card header -->
        <div class="users-card-header">
            <div class="users-card-header-left">
                <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                <div>
                    <h6>User List</h6>
                    <p>All registered system accounts</p>
                </div>
            </div>
            <div class="card-search">
                <svg viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                <input type="text" id="user-search-input" placeholder="Quick filter…" autocomplete="off">
            </div>
        </div>
 
        <!-- table -->
        <div class="users-card-body">
            <div class="users-table-wrap">
                <table class="users-table" id="users-table">
                    <thead>
                        <tr>
                            <th style="text-align:center">#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Type</th>
                            <th style="text-align:center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        $users = $conn->query("SELECT * FROM users ORDER BY name ASC");
                        $i = 1;
                        while($row = $users->fetch_assoc()):
                            // pick badge class
                            $bclass = 'badge-staff';
                            if($row['type'] == 1) $bclass = 'badge-admin';
                            if($row['type'] == 3) $bclass = 'badge-alumni';
                            $initial = strtoupper(substr($row['name'], 0, 1));
                    ?>
                    <tr>
                        <td class="td-num"><?php echo $i++; ?></td>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar-sm"><?php echo $initial; ?></div>
                                <div class="user-cell-info">
                                    <div class="name"><?php echo ucwords($row['name']); ?></div>
                                    <div class="uname">@<?php echo $row['username']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--muted);font-size:.82rem"><?php echo $row['username']; ?></td>
                        <td>
                            <span class="type-badge <?php echo $bclass; ?>">
                                <?php echo $type_labels[$row['type']]; ?>
                            </span>
                        </td>
                        <td style="text-align:center">
                            <div class="action-wrap" data-id="<?php echo $row['id']; ?>">
                                <button class="btn-action action-toggle-btn" type="button">
                                    Action
                                    <svg viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                </button>
                                <div class="action-menu">
                                    <a class="action-menu-item edit_user" href="javascript:void(0)" data-id="<?php echo $row['id']; ?>">
                                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                        Edit User
                                    </a>
                                    <div class="action-menu-sep"></div>
                                    <a class="action-menu-item danger delete_user" href="javascript:void(0)" data-id="<?php echo $row['id']; ?>">
                                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
 
    </div><!-- /users-card -->
</div><!-- /users-page -->
 
<script>
// ── DataTable init ──
$(document).ready(function(){
    $('#users-table').dataTable({
        "order": [],
        "columnDefs": [{ "orderable": false, "targets": [4] }]
    });
 
    // wire the card-header search to DataTables filter
    $('#user-search-input').on('keyup', function(){
        $('#users-table').DataTable().search(this.value).draw();
    });
});
 
// ── Action dropdown toggle ──
document.querySelectorAll('.action-toggle-btn').forEach(function(btn){
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        var wrap = btn.closest('.action-wrap');
        document.querySelectorAll('.action-wrap.open').forEach(function(w){
            if(w !== wrap) w.classList.remove('open');
        });
        wrap.classList.toggle('open');
    });
});
document.addEventListener('click', function(){
    document.querySelectorAll('.action-wrap.open').forEach(function(w){ w.classList.remove('open'); });
});
 
// ── Modals & actions ──
$('#new_user').click(function(){
    uni_modal('New User', 'manage_user.php');
});
 
$('.edit_user').click(function(){
    uni_modal('Edit User', 'manage_user.php?id=' + $(this).attr('data-id'));
});
 
$('.delete_user').click(function(){
    _conf("Are you sure you want to delete this user?", "delete_user", [$(this).attr('data-id')]);
});
 
function delete_user($id){
    start_load();
    $.ajax({
        url: 'ajax.php?action=delete_user',
        method: 'POST',
        data: { id: $id },
        success: function(resp){
            if(resp == 1){
                alert_toast("User successfully deleted", 'success');
                setTimeout(function(){ location.reload(); }, 1500);
            }
        }
    });
}
</script>
 