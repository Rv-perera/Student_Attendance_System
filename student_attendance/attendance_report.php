<?php include 'db_connect.php' ?>
 
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap');
 
  :root {
    --green-900: #14532d;
    --green-800: #166534;
    --green-700: #15803d;
    --green-600: #16a34a;
    --green-500: #22c55e;
    --green-200: #bbf7d0;
    --green-100: #dcfce7;
    --green-50:  #f0fdf4;
    --bg:        #f1f5f0;
    --surface:   #ffffff;
    --text-dark: #1a2e1a;
    --text-mid:  #4b6b50;
    --text-soft: #7fa882;
    --border:    #d4e8d5;
    --red-600:   #dc2626;
    --red-500:   #ef4444;
    --red-100:   #fee2e2;
    --red-50:    #fff5f5;
    --amber-600: #d97706;
    --amber-100: #fef3c7;
    --amber-50:  #fffbeb;
    --indigo-100:#e0e7ff;
    --indigo-700:#4338ca;
    --shadow-sm: 0 1px 3px rgba(20,83,45,.07);
    --shadow-md: 0 4px 16px rgba(20,83,45,.10);
    --radius:    14px;
    --radius-sm: 8px;
    --radius-xs: 6px;
  }
 
  body, .container-fluid { background:var(--bg) !important; font-family:'DM Sans',sans-serif; color:var(--text-dark); }
 
  /* Breadcrumb */
  .rpt-breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-soft); margin-bottom:4px; }
  .rpt-breadcrumb a { color:var(--green-700); text-decoration:none; font-weight:500; }
  .rpt-breadcrumb a:hover { text-decoration:underline; }
 
  /* Page Header */
  .rpt-page-header { margin-bottom:28px; }
  .rpt-page-header h1 { font-family:'Playfair Display',serif; font-size:32px; color:var(--text-dark); margin:0 0 4px; line-height:1.2; }
  .rpt-page-header p  { font-size:14px; color:var(--text-mid); margin:0; }
 
  /* Card */
  .rpt-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow-md); overflow:hidden; border:1px solid var(--border); animation:fadeUp .35s ease both; margin-bottom:24px; }
 
  /* Card Header */
  .rpt-card-header { background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 100%); padding:20px 28px; display:flex; align-items:center; gap:14px; }
  .rpt-card-icon { width:42px; height:42px; background:rgba(255,255,255,.15); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0; }
  .rpt-card-header-title h2 { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
  .rpt-card-header-title p  { font-size:12px; color:rgba(255,255,255,.65); margin:0; }
 
  /* Card Body */
  .rpt-card-body { padding:28px; }
 
  /* Filter Row */
  .rpt-filter-row { display:flex; align-items:flex-end; gap:14px; flex-wrap:wrap; }
  .rpt-filter-group { display:flex; flex-direction:column; gap:6px; flex:1; min-width:180px; }
  .rpt-filter-group label { font-size:12px; font-weight:600; color:var(--text-mid); text-transform:uppercase; letter-spacing:.05em; }
 
  .rpt-select-wrap { position:relative; }
  .rpt-select-wrap i.icon { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; z-index:1; }
  .rpt-select-wrap select {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); cursor:pointer; outline:none;
    appearance:none; -webkit-appearance:none; transition:border-color .2s,box-shadow .2s;
  }
  .rpt-select-wrap select:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  .rpt-month-wrap { position:relative; }
  .rpt-month-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; }
  .rpt-month-wrap input[type="month"] {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); outline:none;
    transition:border-color .2s,box-shadow .2s;
  }
  .rpt-month-wrap input[type="month"]:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  /* Filter button */
  .btn-rpt-filter {
    display:inline-flex; align-items:center; gap:8px;
    background:linear-gradient(135deg,var(--green-700),var(--green-600));
    color:#fff; border:none; border-radius:var(--radius-sm);
    padding:10px 24px; font-size:14px; font-weight:600;
    font-family:'DM Sans',sans-serif; cursor:pointer;
    box-shadow:0 2px 8px rgba(22,163,74,.25);
    transition:transform .15s,box-shadow .15s;
    align-self:flex-end; white-space:nowrap;
  }
  .btn-rpt-filter:hover { transform:translateY(-1px); box-shadow:0 4px 14px rgba(22,163,74,.35); }
 
  /* Divider */
  .rpt-divider { border:none; border-top:1.5px solid var(--border); margin:24px 0; }
 
  /* Empty State */
  .rpt-empty { text-align:center; padding:56px 20px; color:var(--text-soft); }
  .rpt-empty .empty-icon { font-size:44px; opacity:.3; margin-bottom:14px; display:block; }
  .rpt-empty p { font-size:15px; margin:0; font-style:italic; }
 
  /* ── Result Card ── */
  .rpt-result-card { border:1.5px solid var(--border); border-radius:var(--radius-sm); overflow:hidden; animation:fadeUp .3s ease both; }
 
  /* Meta bar */
  .rpt-meta-bar { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); border-bottom:1.5px solid var(--border); }
  .rpt-meta-item { padding:14px 20px; border-right:1px solid var(--border); display:flex; flex-direction:column; gap:3px; }
  .rpt-meta-item:last-child { border-right:none; }
  .rpt-meta-label { font-size:11px; font-weight:700; color:var(--text-soft); text-transform:uppercase; letter-spacing:.06em; }
  .rpt-meta-value { font-size:14px; font-weight:700; color:var(--text-dark); }
 
  /* Class-wide stat bar */
  .rpt-stat-bar { display:flex; gap:12px; flex-wrap:wrap; padding:16px 20px; background:var(--green-50); border-bottom:1.5px solid var(--border); }
  .rpt-stat-box { flex:1; min-width:100px; background:var(--surface); border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:12px 16px; display:flex; flex-direction:column; gap:4px; align-items:center; }
  .rpt-stat-box .stat-num { font-size:22px; font-weight:700; line-height:1; }
  .rpt-stat-box .stat-lbl { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; }
  .stat-days   .stat-num { color:var(--indigo-700); }  .stat-days   .stat-lbl { color:var(--indigo-700); }  .stat-days   { border-color:#c7d2fe; background:#f5f3ff; }
  .stat-present .stat-num { color:var(--green-700); }  .stat-present .stat-lbl { color:var(--green-700); }  .stat-present { border-color:var(--green-200); background:var(--green-50); }
  .stat-late    .stat-num { color:var(--amber-600); }  .stat-late    .stat-lbl { color:var(--amber-600); }  .stat-late    { border-color:#fde68a; background:var(--amber-50); }
  .stat-absent  .stat-num { color:var(--red-500); }    .stat-absent  .stat-lbl { color:var(--red-500); }    .stat-absent  { border-color:#fecaca; background:var(--red-50); }
 
  /* Table header */
  .rpt-table-header { display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-bottom:1.5px solid var(--border); flex-wrap:wrap; gap:8px; }
  .rpt-table-header h3 { font-size:14px; font-weight:700; color:var(--text-dark); margin:0; }
  .rpt-student-count { background:var(--green-100); color:var(--green-800); font-size:12px; font-weight:700; padding:3px 12px; border-radius:999px; }
 
  /* Student table */
  .rpt-table { width:100%; border-collapse:collapse; font-size:14px; }
  .rpt-table thead tr { background:var(--green-50); }
  .rpt-table thead th { padding:12px 18px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--green-700); border-bottom:2px solid var(--green-100); white-space:nowrap; }
  .rpt-table thead th.text-center { text-align:center; }
  .rpt-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; animation:fadeUp .22s ease both; }
  .rpt-table tbody tr:last-child { border-bottom:none; }
  .rpt-table tbody tr:hover { background:var(--green-50); }
  .rpt-table td { padding:13px 18px; vertical-align:middle; }
  .rpt-table td.text-center { text-align:center; }
 
  /* Row num */
  .td-num { font-size:12px; font-weight:700; color:var(--text-soft); width:40px; text-align:center; }
 
  /* Avatar */
  .rpt-avatar { width:34px; height:34px; border-radius:9px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:12px; flex-shrink:0; }
  .rpt-name-cell { display:flex; align-items:center; gap:10px; }
  .rpt-name-cell .name { font-weight:600; color:var(--text-dark); }
 
  /* Count badges */
  .count-badge { display:inline-flex; align-items:center; justify-content:center; min-width:32px; font-size:13px; font-weight:700; padding:4px 10px; border-radius:var(--radius-xs); }
  .count-present { background:var(--green-100); color:var(--green-800); }
  .count-late    { background:var(--amber-100); color:var(--amber-600); }
  .count-absent  { background:var(--red-100);   color:var(--red-600); }
  .count-zero    { background:#f3f4f6; color:#9ca3af; }
 
  /* Progress bar */
  .attend-bar-wrap { display:flex; align-items:center; gap:8px; min-width:120px; }
  .attend-bar-bg { flex:1; background:#e5e7eb; border-radius:999px; height:6px; overflow:hidden; min-width:60px; }
  .attend-bar-fill { height:100%; border-radius:999px; transition:width .5s ease; }
  .attend-pct { font-size:12px; font-weight:700; color:var(--text-mid); min-width:34px; text-align:right; }
 
  /* No data */
  .rpt-no-data { padding:40px; text-align:center; color:var(--text-soft); font-size:14px; font-style:italic; }
 
  /* Action footer */
  .rpt-actions { display:flex; gap:8px; justify-content:flex-end; padding:16px 20px; border-top:1.5px solid var(--border); background:var(--green-50); }
  .btn-act { display:inline-flex; align-items:center; gap:7px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; padding:9px 20px; border-radius:var(--radius-sm); border:1.5px solid; cursor:pointer; transition:all .15s; }
  .btn-act-print { background:var(--surface); color:var(--text-mid); border-color:var(--border); }
  .btn-act-print:hover { background:var(--green-50); border-color:var(--green-300,#86efac); color:var(--text-dark); }
 
  @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
  .rpt-table tbody tr:nth-child(1){animation-delay:.03s} .rpt-table tbody tr:nth-child(2){animation-delay:.06s}
  .rpt-table tbody tr:nth-child(3){animation-delay:.09s} .rpt-table tbody tr:nth-child(4){animation-delay:.12s}
  .rpt-table tbody tr:nth-child(5){animation-delay:.15s} .rpt-table tbody tr:nth-child(6){animation-delay:.18s}
  .rpt-table tbody tr:nth-child(7){animation-delay:.21s} .rpt-table tbody tr:nth-child(8){animation-delay:.24s}
  .rpt-table tbody tr:nth-child(9){animation-delay:.27s} .rpt-table tbody tr:nth-child(10){animation-delay:.30s}
 
  @media(max-width:640px){
    .rpt-filter-row { flex-direction:column; }
    .rpt-meta-bar { grid-template-columns:1fr 1fr; }
    .rpt-stat-bar { gap:8px; }
    .attend-bar-wrap { display:none; }
  }
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="rpt-page-header">
      <div class="rpt-breadcrumb">
        <a href="#">Attendance</a>
        <span>›</span>
        <span>Report</span>
      </div>
      <h1>Attendance Report</h1>
      <p>Monthly summary of student attendance by class and subject.</p>
    </div>
 
    <!-- Filter Card -->
    <div class="rpt-card">
      <div class="rpt-card-header">
        <div class="rpt-card-icon"><i class="fa fa-chart-bar"></i></div>
        <div class="rpt-card-header-title">
          <h2>Generate Report</h2>
          <p>Select a class, subject, and month to view the summary</p>
        </div>
      </div>
 
      <div class="rpt-card-body">
        <form id="manage-attendance">
          <input type="hidden" name="id" value="">
 
          <div class="rpt-filter-row">
            <!-- Class / Subject -->
            <div class="rpt-filter-group">
              <label><i class="fa fa-layer-group" style="margin-right:5px;opacity:.6"></i>Class per Subject</label>
              <div class="rpt-select-wrap">
                <i class="fa fa-layer-group icon"></i>
                <select name="class_subject_id" id="class_subject_id" class="select2">
                  <option value="">— Select a class &amp; subject —</option>
                  <?php
                    $class = $conn->query("SELECT cs.*,concat(co.course,' ',c.level,'-',c.section) as `class`,s.subject,f.name as fname FROM class_subject cs inner join `class` c on c.id = cs.class_id inner join courses co on co.id = c.course_id inner join faculty f on f.id = cs.faculty_id inner join subjects s on s.id = cs.subject_id ".($_SESSION['login_faculty_id'] ? " where f.id = {$_SESSION['login_faculty_id']} " : "")." order by concat(co.course,' ',c.level,'-',c.section) asc");
                    while($row = $class->fetch_assoc()):
                  ?>
                  <option value="<?php echo $row['id'] ?>" data-cid="<?php echo $row['id'] ?>">
                    <?php echo $row['class'].' — '.$row['subject'].' [ '.$row['fname'].' ]' ?>
                  </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
 
            <!-- Month -->
            <div class="rpt-filter-group" style="max-width:210px;">
              <label><i class="fa fa-calendar-alt" style="margin-right:5px;opacity:.6"></i>Month of</label>
              <div class="rpt-month-wrap">
                <i class="fa fa-calendar"></i>
                <input type="month" name="doc" id="doc" value="<?php echo date('Y-m') ?>">
              </div>
            </div>
 
            <!-- Button -->
            <button class="btn-rpt-filter" type="button" id="filter">
              <i class="fa fa-chart-line"></i> Generate
            </button>
          </div>
        </form>
      </div>
    </div>
 
    <!-- Results Area -->
    <div id="att-list">
      <div class="rpt-empty">
        <span class="empty-icon"><i class="fa fa-chart-pie"></i></span>
        <p>Select a class and month, then click <strong>Generate</strong>.</p>
      </div>
    </div>
 
  </div>
</div>
 
<!-- Hidden print clones -->
<div id="table_clone" style="display:none">
  <table width="100%">
    <tr>
      <td width="50%">
        <p>Course: <b class="course"></b></p>
        <p>Subject: <b class="subject"></b></p>
        <p>Total Days of Classes: <b class="noc"></b></p>
      </td>
      <td width="50%">
        <p>Class: <b class="class"></b></p>
        <p>Month of: <b class="doc"></b></p>
      </td>
    </tr>
  </table>
  <table class='table table-bordered table-hover att-list'>
    <thead>
      <tr>
        <th class="text-center" width="5%">#</th>
        <th width="25%">Student</th>
        <th class="text-center">Present</th>
        <th class="text-center">Late</th>
        <th class="text-center">Absent</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>
 
<noscript>
  <style>
    table.att-list { width:100%; border-collapse:collapse; }
    table.att-list td, table.att-list th { border:1px solid; }
    .text-center { text-align:center; }
  </style>
</noscript>
 
<script>
  var avatarColours = [
    'linear-gradient(135deg,#15803d,#22c55e)',
    'linear-gradient(135deg,#0e7490,#22d3ee)',
    'linear-gradient(135deg,#7c3aed,#a78bfa)',
    'linear-gradient(135deg,#b45309,#fbbf24)',
    'linear-gradient(135deg,#be185d,#f472b6)',
  ];
 
  /* ── Build modern report UI ── */
  function buildReport(resp) {
    var data    = resp.data    || {};
    var record  = resp.record  || {};
    var details = resp.details || {};
    var keys    = Object.keys(data);
    var total   = keys.length;
    var noc     = parseInt(details.noc) || 0;
 
    /* Class-wide totals */
    var totalP = 0, totalL = 0, totalA = 0;
    keys.forEach(function(k) {
      var id = data[k].id;
      if (record[id] && record[id].length > 0) {
        record[id].forEach(function(r) {
          if (r.type == 1) totalP++;
          else if (r.type == 2) totalL++;
          else if (r.type == 0) totalA++;
        });
      }
    });
 
    var html = '<div class="rpt-result-card">';
 
    /* Meta bar */
    html += '<div class="rpt-meta-bar">';
    html +=   '<div class="rpt-meta-item"><span class="rpt-meta-label">Course</span><span class="rpt-meta-value">'+(details.course||'—')+'</span></div>';
    html +=   '<div class="rpt-meta-item"><span class="rpt-meta-label">Subject</span><span class="rpt-meta-value">'+(details.subject||'—')+'</span></div>';
    html +=   '<div class="rpt-meta-item"><span class="rpt-meta-label">Class</span><span class="rpt-meta-value">'+(details.class||'—')+'</span></div>';
    html +=   '<div class="rpt-meta-item"><span class="rpt-meta-label">Month</span><span class="rpt-meta-value">'+(details.doc||'—')+'</span></div>';
    html += '</div>';
 
    /* Stat boxes */
    html += '<div class="rpt-stat-bar">';
    html +=   '<div class="rpt-stat-box stat-days"><span class="stat-num">'+noc+'</span><span class="stat-lbl">Days Held</span></div>';
    html +=   '<div class="rpt-stat-box stat-present"><span class="stat-num">'+totalP+'</span><span class="stat-lbl">Total Present</span></div>';
    html +=   '<div class="rpt-stat-box stat-late"><span class="stat-num">'+totalL+'</span><span class="stat-lbl">Total Late</span></div>';
    html +=   '<div class="rpt-stat-box stat-absent"><span class="stat-num">'+totalA+'</span><span class="stat-lbl">Total Absent</span></div>';
    html += '</div>';
 
    /* Table header */
    html += '<div class="rpt-table-header">';
    html +=   '<h3><i class="fa fa-users" style="margin-right:8px;opacity:.7"></i>Student Breakdown</h3>';
    html +=   '<span class="rpt-student-count">'+total+' Student'+(total!==1?'s':'')+'</span>';
    html += '</div>';
 
    if (total === 0) {
      html += '<div class="rpt-no-data"><i class="fa fa-inbox" style="font-size:28px;display:block;margin-bottom:10px;opacity:.3"></i>No student data found for this selection.</div>';
    } else {
      html += '<div style="overflow-x:auto"><table class="rpt-table"><thead><tr>';
      html +=   '<th class="text-center">#</th>';
      html +=   '<th>Student</th>';
      html +=   '<th class="text-center">Present</th>';
      html +=   '<th class="text-center">Late</th>';
      html +=   '<th class="text-center">Absent</th>';
      html +=   '<th class="text-center">Attendance %</th>';
      html += '</tr></thead><tbody>';
 
      var ci = 0;
      keys.forEach(function(k, idx) {
        var name   = data[k].name;
        var id     = data[k].id;
        var colour = avatarColours[ci % avatarColours.length]; ci++;
        var words  = name.split(' ');
        var inits  = ((words[0]||'')[0]||'') + ((words[1]||'')[0]||'');
        inits = inits.toUpperCase();
 
        var present = 0, late = 0, absent = 0;
        if (record[id] && record[id].length > 0) {
          record[id].forEach(function(r) {
            if (r.type == 1) present++;
            else if (r.type == 2) late++;
            else if (r.type == 0) absent++;
          });
        }
 
        /* Attendance % = (present + late) / noc */
        var pct = noc > 0 ? Math.round(((present + late) / noc) * 100) : 0;
        pct = Math.min(pct, 100);
        var barColour = pct >= 75 ? '#22c55e' : (pct >= 50 ? '#d97706' : '#ef4444');
        var delay = Math.min(idx * 0.04, 0.5);
 
        html += '<tr style="animation-delay:'+delay+'s">';
        html +=   '<td class="td-num text-center">'+(idx+1)+'</td>';
        html +=   '<td><div class="rpt-name-cell"><div class="rpt-avatar" style="background:'+colour+'">'+inits+'</div><span class="name">'+name+'</span></div></td>';
        html +=   '<td class="text-center"><span class="count-badge '+(present>0?'count-present':'count-zero')+'">'+present+'</span></td>';
        html +=   '<td class="text-center"><span class="count-badge '+(late>0?'count-late':'count-zero')+'">'+late+'</span></td>';
        html +=   '<td class="text-center"><span class="count-badge '+(absent>0?'count-absent':'count-zero')+'">'+absent+'</span></td>';
        html +=   '<td><div class="attend-bar-wrap"><div class="attend-bar-bg"><div class="attend-bar-fill" style="width:'+pct+'%;background:'+barColour+'"></div></div><span class="attend-pct">'+pct+'%</span></div></td>';
        html += '</tr>';
      });
 
      html += '</tbody></table></div>';
    }
 
    /* Actions */
    html += '<div class="rpt-actions">';
    html +=   '<button class="btn-act btn-act-print" type="button" id="print_att"><i class="fa fa-print"></i> Print Report</button>';
    html += '</div>';
 
    html += '</div>'; /* /rpt-result-card */
    return html;
  }
 
  /* ── Filter ── */
  $('#filter').click(function() {
    var csId = $('#class_subject_id').val();
    if (!csId) {
      $('#att-list').html(
        '<div class="rpt-empty"><span class="empty-icon"><i class="fa fa-exclamation-circle"></i></span>' +
        '<p>Please select a class and subject before generating.</p></div>'
      );
      return;
    }
    start_load();
    $.ajax({
      url:    'ajax.php?action=get_att_report',
      method: 'POST',
      data:   { class_subject_id: csId, doc: $('#doc').val() },
      success: function(resp) {
        if (resp) {
          resp = JSON.parse(resp);
          $('#att-list').html(buildReport(resp));
 
          /* Print handler */
          $('#print_att').click(function() {
            var data    = resp.data    || {};
            var record  = resp.record  || {};
            var details = resp.details || {};
            var _table  = $('#table_clone').clone();
            var _type   = ['Absent','Present','Late'];
            var i = 1;
            Object.keys(data).forEach(function(k) {
              var id = data[k].id;
              var present = 0, late = 0, absent = 0;
              if (record[id] && record[id].length > 0) {
                record[id].forEach(function(r) {
                  if (r.type == 1) present++;
                  else if (r.type == 2) late++;
                  else if (r.type == 0) absent++;
                });
              }
              var tr = $('<tr></tr>');
              tr.append('<td class="text-center">'+(i++)+'</td>');
              tr.append('<td>'+data[k].name+'</td>');
              tr.append('<td class="text-center">'+present+'</td>');
              tr.append('<td class="text-center">'+late+'</td>');
              tr.append('<td class="text-center">'+absent+'</td>');
              _table.find('table.att-list tbody').append(tr);
            });
            _table.find('.course').text(details.course||'');
            _table.find('.subject').text(details.subject||'');
            _table.find('.class').text(details.class||'');
            _table.find('.doc').text(details.doc||'');
            _table.find('.noc').text(details.noc||'');
            var ns = $('noscript').clone();
            var nw = window.open('','_blank','width=900,height=600');
            nw.document.write(_table.html());
            nw.document.write(ns.html());
            nw.document.close();
            nw.print();
            setTimeout(function(){ nw.close(); }, 500);
          });
        }
      },
      complete: function() { end_load(); }
    });
  });
</script>