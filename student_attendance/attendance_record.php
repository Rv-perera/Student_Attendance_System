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
    --shadow-sm: 0 1px 3px rgba(20,83,45,.07);
    --shadow-md: 0 4px 16px rgba(20,83,45,.10);
    --radius:    14px;
    --radius-sm: 8px;
    --radius-xs: 6px;
  }
 
  body, .container-fluid { background:var(--bg) !important; font-family:'DM Sans',sans-serif; color:var(--text-dark); }
 
  /* Breadcrumb */
  .rec-breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-soft); margin-bottom:4px; }
  .rec-breadcrumb a { color:var(--green-700); text-decoration:none; font-weight:500; }
  .rec-breadcrumb a:hover { text-decoration:underline; }
 
  /* Page Header */
  .rec-page-header { margin-bottom:28px; }
  .rec-page-header h1 { font-family:'Playfair Display',serif; font-size:32px; color:var(--text-dark); margin:0 0 4px; line-height:1.2; }
  .rec-page-header p  { font-size:14px; color:var(--text-mid); margin:0; }
 
  /* Card */
  .rec-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow-md); overflow:hidden; border:1px solid var(--border); animation:fadeUp .35s ease both; margin-bottom:24px; }
 
  /* Card Header */
  .rec-card-header { background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 100%); padding:20px 28px; display:flex; align-items:center; gap:14px; }
  .rec-card-icon { width:42px; height:42px; background:rgba(255,255,255,.15); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0; }
  .rec-card-header-title h2 { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
  .rec-card-header-title p  { font-size:12px; color:rgba(255,255,255,.65); margin:0; }
 
  /* Card Body */
  .rec-card-body { padding:28px; }
 
  /* Filter Row */
  .rec-filter-row { display:flex; align-items:flex-end; gap:14px; flex-wrap:wrap; }
  .rec-filter-group { display:flex; flex-direction:column; gap:6px; flex:1; min-width:180px; }
  .rec-filter-group label { font-size:12px; font-weight:600; color:var(--text-mid); text-transform:uppercase; letter-spacing:.05em; }
 
  .rec-select-wrap { position:relative; }
  .rec-select-wrap i.icon { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; z-index:1; }
  .rec-select-wrap select {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); cursor:pointer; outline:none;
    appearance:none; -webkit-appearance:none; transition:border-color .2s,box-shadow .2s;
  }
  .rec-select-wrap select:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  .rec-date-wrap { position:relative; }
  .rec-date-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; }
  .rec-date-wrap input[type="date"] {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); outline:none;
    transition:border-color .2s,box-shadow .2s;
  }
  .rec-date-wrap input[type="date"]:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  /* Filter button */
  .btn-filter {
    display:inline-flex; align-items:center; gap:8px;
    background:linear-gradient(135deg,var(--green-700),var(--green-600));
    color:#fff; border:none; border-radius:var(--radius-sm);
    padding:10px 24px; font-size:14px; font-weight:600;
    font-family:'DM Sans',sans-serif; cursor:pointer;
    box-shadow:0 2px 8px rgba(22,163,74,.25);
    transition:transform .15s,box-shadow .15s;
    align-self:flex-end; white-space:nowrap;
  }
  .btn-filter:hover { transform:translateY(-1px); box-shadow:0 4px 14px rgba(22,163,74,.35); }
 
  /* Divider */
  .rec-divider { border:none; border-top:1.5px solid var(--border); margin:24px 0; }
 
  /* Empty State */
  .rec-empty { text-align:center; padding:56px 20px; color:var(--text-soft); }
  .rec-empty .empty-icon { font-size:44px; opacity:.3; margin-bottom:14px; display:block; }
  .rec-empty p { font-size:15px; margin:0; font-style:italic; }
 
  /* ── Result card ── */
  .rec-result-card { border:1.5px solid var(--border); border-radius:var(--radius-sm); overflow:hidden; }
 
  /* Meta info bar */
  .rec-meta-bar {
    display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:0; border-bottom:1.5px solid var(--border);
  }
  .rec-meta-item {
    padding:14px 20px; border-right:1px solid var(--border);
    display:flex; flex-direction:column; gap:3px;
  }
  .rec-meta-item:last-child { border-right:none; }
  .rec-meta-label { font-size:11px; font-weight:700; color:var(--text-soft); text-transform:uppercase; letter-spacing:.06em; }
  .rec-meta-value { font-size:14px; font-weight:700; color:var(--text-dark); }
 
  /* Summary chips */
  .rec-summary-bar {
    display:flex; align-items:center; gap:10px; flex-wrap:wrap;
    padding:12px 20px; background:var(--green-50); border-bottom:1.5px solid var(--border);
  }
  .rec-summary-label { font-size:12px; font-weight:600; color:var(--text-soft); margin-right:4px; }
  .chip { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px; }
  .chip-present { background:var(--green-100); color:var(--green-800); }
  .chip-absent  { background:var(--red-100);   color:var(--red-600); }
  .chip-late    { background:var(--amber-100); color:var(--amber-600); }
  .chip-total   { background:#e0e7ff; color:#3730a3; }
 
  /* Student list */
  .rec-student-list { display:flex; flex-direction:column; }
 
  .rec-student-row {
    display:flex; align-items:center; gap:16px;
    padding:13px 20px; border-bottom:1px solid var(--border);
    transition:background .15s;
  }
  .rec-student-row:last-child { border-bottom:none; }
  .rec-student-row:hover { background:var(--green-50); }
 
  .rec-row-num { font-size:12px; font-weight:700; color:var(--text-soft); min-width:24px; text-align:center; }
 
  .rec-avatar { width:36px; height:36px; border-radius:9px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:13px; flex-shrink:0; }
 
  .rec-stu-name { flex:1; font-weight:600; font-size:14px; color:var(--text-dark); }
 
  /* Status badge */
  .status-badge { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:700; padding:5px 13px; border-radius:999px; }
  .status-present { background:var(--green-100); color:var(--green-800); }
  .status-absent  { background:var(--red-100);   color:var(--red-600); }
  .status-late    { background:var(--amber-100); color:var(--amber-600); }
  .status-none    { background:#f3f4f6; color:#9ca3af; }
 
  /* Action buttons */
  .rec-actions { display:flex; gap:8px; justify-content:flex-end; padding:16px 20px; border-top:1.5px solid var(--border); background:var(--green-50); }
  .btn-act { display:inline-flex; align-items:center; gap:7px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; padding:9px 20px; border-radius:var(--radius-sm); border:1.5px solid; cursor:pointer; transition:all .15s; }
  .btn-act-edit   { background:var(--green-50); color:var(--green-700); border-color:var(--green-200); }
  .btn-act-edit:hover   { background:var(--green-100); border-color:var(--green-500); }
  .btn-act-print  { background:var(--surface); color:var(--text-mid); border-color:var(--border); }
  .btn-act-print:hover  { background:var(--green-50); border-color:var(--green-300,#86efac); color:var(--text-dark); }
 
  /* No-data row */
  .rec-no-data { padding:40px; text-align:center; color:var(--text-soft); font-size:14px; font-style:italic; }
 
  /* Animation */
  @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
  .rec-result-card { animation:fadeUp .3s ease both; }
  .rec-student-row { animation:fadeUp .2s ease both; }
  .rec-student-row:nth-child(1){animation-delay:.03s} .rec-student-row:nth-child(2){animation-delay:.06s}
  .rec-student-row:nth-child(3){animation-delay:.09s} .rec-student-row:nth-child(4){animation-delay:.12s}
  .rec-student-row:nth-child(5){animation-delay:.15s} .rec-student-row:nth-child(6){animation-delay:.18s}
  .rec-student-row:nth-child(7){animation-delay:.21s} .rec-student-row:nth-child(8){animation-delay:.24s}
  .rec-student-row:nth-child(9){animation-delay:.27s} .rec-student-row:nth-child(10){animation-delay:.30s}
 
  @media(max-width:600px){
    .rec-filter-row { flex-direction:column; }
    .rec-meta-bar { grid-template-columns:1fr 1fr; }
  }
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="rec-page-header">
      <div class="rec-breadcrumb">
        <a href="#">Attendance</a>
        <span>›</span>
        <span>Records</span>
      </div>
      <h1>Attendance Records</h1>
      <p>View and review attendance records by class, subject, and date.</p>
    </div>
 
    <!-- Filter Card -->
    <div class="rec-card">
      <div class="rec-card-header">
        <div class="rec-card-icon"><i class="fa fa-folder-open"></i></div>
        <div class="rec-card-header-title">
          <h2>Filter Records</h2>
          <p>Select a class, subject, and date to view attendance</p>
        </div>
      </div>
 
      <div class="rec-card-body">
        <form id="manage-attendance">
          <input type="hidden" name="id" value="">
 
          <div class="rec-filter-row">
            <!-- Class / Subject -->
            <div class="rec-filter-group">
              <label><i class="fa fa-layer-group" style="margin-right:5px;opacity:.6"></i>Class per Subject</label>
              <div class="rec-select-wrap">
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
 
            <!-- Date -->
            <div class="rec-filter-group" style="max-width:210px;">
              <label><i class="fa fa-calendar-day" style="margin-right:5px;opacity:.6"></i>Date</label>
              <div class="rec-date-wrap">
                <i class="fa fa-calendar"></i>
                <input type="date" name="doc" id="doc" value="<?php echo date('Y-m-d') ?>">
              </div>
            </div>
 
            <!-- Filter button -->
            <button class="btn-filter" type="button" id="filter">
              <i class="fa fa-search"></i> View Record
            </button>
          </div>
        </form>
      </div>
    </div>
 
    <!-- Results Area -->
    <div id="att-list">
      <div class="rec-empty">
        <span class="empty-icon"><i class="fa fa-clipboard-list"></i></span>
        <p>Select a class and date, then click <strong>View Record</strong>.</p>
      </div>
    </div>
 
  </div>
</div>
 
<!-- Hidden clones -->
<div id="table_clone" style="display:none">
  <table width="100%">
    <tr>
      <td width="50%">
        <p>Course: <b class="course"></b></p>
        <p>Subject: <b class="subject"></b></p>
      </td>
      <td width="50%">
        <p>Class: <b class="class"></b></p>
        <p>Date of Class: <b class="doc"></b></p>
      </td>
    </tr>
  </table>
  <table class='table table-bordered table-hover att-list'>
    <thead>
      <tr>
        <th class="text-center" width="5%">#</th>
        <th width="20%">Student</th>
        <th>Attendance</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>
<div id="chk_clone" style="display:none">
  <div class="chk-opts">
    <div class="form-check form-check-inline">
      <input class="form-check-input present-inp" type="checkbox" value="1" readonly="">
      <label class="form-check-label present-lbl">Present</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input absent-inp" type="checkbox" value="0" readonly="">
      <label class="form-check-label absent-lbl">Absent</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input late-inp" type="checkbox" value="2" readonly="">
      <label class="form-check-label late-lbl">Late</label>
    </div>
  </div>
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
 
  var typeLabel = ['Absent','Present','Late'];
  var typeClass = ['status-absent','status-present','status-late'];
  var typeIcon  = ['fa-times-circle','fa-check-circle','fa-clock'];
 
  /* ── Build modern result UI ── */
  function buildResult(resp) {
    var data         = resp.data        || {};
    var record       = resp.record      || {};
    var details      = resp.details     || {};
    var attendance_id = resp.attendance_id || '';
 
    var keys    = Object.keys(data);
    var total   = keys.length;
    var present = 0, absent = 0, late = 0;
 
    /* Pre-count for summary */
    keys.forEach(function(k) {
      if (record[k]) {
        var t = parseInt(record[k].type);
        if (t === 1) present++;
        else if (t === 0) absent++;
        else if (t === 2) late++;
      }
    });
 
    var html = '<div class="rec-result-card">';
 
    /* Meta bar */
    html += '<div class="rec-meta-bar">';
    html +=   '<div class="rec-meta-item"><span class="rec-meta-label">Course</span><span class="rec-meta-value">'+(details.course||'—')+'</span></div>';
    html +=   '<div class="rec-meta-item"><span class="rec-meta-label">Subject</span><span class="rec-meta-value">'+(details.subject||'—')+'</span></div>';
    html +=   '<div class="rec-meta-item"><span class="rec-meta-label">Class</span><span class="rec-meta-value">'+(details.class||'—')+'</span></div>';
    html +=   '<div class="rec-meta-item"><span class="rec-meta-label">Date of Class</span><span class="rec-meta-value">'+(details.doc||'—')+'</span></div>';
    html += '</div>';
 
    /* Summary bar */
    html += '<div class="rec-summary-bar">';
    html +=   '<span class="rec-summary-label">Summary:</span>';
    html +=   '<span class="chip chip-total"><i class="fa fa-users"></i> '+total+' Total</span>';
    html +=   '<span class="chip chip-present"><i class="fa fa-check-circle"></i> '+present+' Present</span>';
    html +=   '<span class="chip chip-absent"><i class="fa fa-times-circle"></i> '+absent+' Absent</span>';
    html +=   '<span class="chip chip-late"><i class="fa fa-clock"></i> '+late+' Late</span>';
    html += '</div>';
 
    /* Student list */
    html += '<div class="rec-student-list" id="rec-student-inner">';
 
    if (total === 0) {
      html += '<div class="rec-no-data"><i class="fa fa-inbox" style="font-size:28px;display:block;margin-bottom:10px;opacity:.3"></i>No student data found for this record.</div>';
    } else {
      var ci = 0;
      keys.forEach(function(k, idx) {
        var name    = data[k].name;
        var id      = data[k].id;
        var colour  = avatarColours[ci % avatarColours.length]; ci++;
        var words   = name.split(' ');
        var inits   = ((words[0]||'')[0]||'') + ((words[1]||'')[0]||'');
        inits = inits.toUpperCase();
 
        var attType  = (record[k] !== undefined) ? parseInt(record[k].type) : null;
        var sBadge   = (attType !== null) ? typeClass[attType]  : 'status-none';
        var sLabel   = (attType !== null) ? typeLabel[attType]  : 'Not Recorded';
        var sIcon    = (attType !== null) ? typeIcon[attType]   : 'fa-minus';
        var delay    = Math.min(idx * 0.04, 0.5);
 
        html += '<div class="rec-student-row" style="animation-delay:'+delay+'s">';
        html +=   '<span class="rec-row-num">'+(idx+1)+'</span>';
        html +=   '<div class="rec-avatar" style="background:'+colour+'">'+inits+'</div>';
        html +=   '<span class="rec-stu-name">'+name+'</span>';
        html +=   '<span class="status-badge '+sBadge+'"><i class="fa '+sIcon+'"></i> '+sLabel+'</span>';
        html += '</div>';
      });
    }
 
    html += '</div>'; /* /rec-student-list */
 
    /* Action buttons */
    html += '<div class="rec-actions">';
    if (attendance_id) {
      html += '<button class="btn-act btn-act-edit" type="button" onclick="location.href=\'index.php?page=check_attendance&attendance_id='+attendance_id+'\'">';
      html +=   '<i class="fa fa-pen"></i> Edit Record';
      html += '</button>';
    }
    html += '<button class="btn-act btn-act-print" type="button" id="print_att">';
    html +=   '<i class="fa fa-print"></i> Print';
    html += '</button>';
    html += '</div>';
 
    html += '</div>'; /* /rec-result-card */
    return html;
  }
 
  /* ── Filter button ── */
  $('#filter').click(function() {
    var csId = $('#class_subject_id').val();
    var doc  = $('#doc').val();
    if (!csId) {
      $('#att-list').html(
        '<div class="rec-empty">' +
        '<span class="empty-icon"><i class="fa fa-exclamation-circle"></i></span>' +
        '<p>Please select a class and subject before filtering.</p></div>'
      );
      return;
    }
    start_load();
    $.ajax({
      url:    'ajax.php?action=get_att_record',
      method: 'POST',
      data:   { class_subject_id: csId, doc: doc },
      success: function(resp) {
        if (resp) {
          resp = JSON.parse(resp);
          $('#att-list').html(buildResult(resp));
 
          /* Print handler — build printable clone table for legacy print */
          $('#print_att').click(function() {
            var _table = $('#table_clone').clone();
            var data   = resp.data   || {};
            var record = resp.record || {};
            var details = resp.details || {};
            var _type  = ['Absent','Present','Late'];
            var i = 1;
            Object.keys(data).forEach(function(k) {
              var tr = $('<tr></tr>');
              tr.append('<td class="text-center">'+(i++)+'</td>');
              tr.append('<td>'+data[k].name+'</td>');
              var attVal = (record[k] !== undefined) ? (_type[parseInt(record[k].type)] || '') : '';
              tr.append('<td>'+attVal+'</td>');
              _table.find('table.att-list tbody').append(tr);
            });
            _table.find('.course').text(details.course||'');
            _table.find('.subject').text(details.subject||'');
            _table.find('.class').text(details.class||'');
            _table.find('.doc').text(details.doc||'');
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
 
  /* Allow Enter key on date to trigger filter */
  $('#doc').on('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); $('#filter').click(); }
  });
</script>
 