<?php include('db_connect.php'); ?>
 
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
    --red-500:   #ef4444;
    --red-100:   #fee2e2;
    --teal-100:  #ccfbf1;
    --teal-700:  #0f766e;
    --purple-100:#ede9fe;
    --purple-700:#6d28d9;
    --amber-100: #fef3c7;
    --amber-700: #b45309;
    --shadow-md: 0 4px 16px rgba(20,83,45,.10);
    --radius:    14px;
    --radius-sm: 8px;
  }
 
  body, .container-fluid { background:var(--bg) !important; font-family:'DM Sans',sans-serif; color:var(--text-dark); }
 
  /* Breadcrumb */
  .lca-breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-soft); margin-bottom:4px; }
  .lca-breadcrumb a { color:var(--green-700); text-decoration:none; font-weight:500; }
  .lca-breadcrumb a:hover { text-decoration:underline; }
 
  /* Page Header */
  .lca-page-header { margin-bottom:28px; }
  .lca-page-header h1 { font-family:'Playfair Display',serif; font-size:32px; color:var(--text-dark); margin:0 0 4px; line-height:1.2; }
  .lca-page-header p  { font-size:14px; color:var(--text-mid); margin:0; }
 
  /* Card */
  .lca-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow-md); overflow:hidden; border:1px solid var(--border); animation:fadeUp .35s ease both; }
 
  /* Card Header */
  .lca-card-header { background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 100%); padding:20px 28px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
  .lca-card-header-left { display:flex; align-items:center; gap:14px; }
  .lca-card-icon { width:42px; height:42px; background:rgba(255,255,255,.15); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0; }
  .lca-card-header-title h2 { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
  .lca-card-header-title p  { font-size:12px; color:rgba(255,255,255,.65); margin:0; }
  .lca-count-badge { background:rgba(255,255,255,.18); color:#fff; font-size:12px; font-weight:600; padding:4px 12px; border-radius:999px; border:1px solid rgba(255,255,255,.25); white-space:nowrap; }
 
  /* Add button */
  .btn-new-entry { display:inline-flex; align-items:center; gap:7px; background:linear-gradient(135deg,var(--green-700),var(--green-600)); color:#fff; border:none; border-radius:var(--radius-sm); padding:9px 18px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; cursor:pointer; text-decoration:none; box-shadow:0 2px 8px rgba(22,163,74,.30); transition:transform .15s,box-shadow .15s; }
  .btn-new-entry:hover { transform:translateY(-1px); box-shadow:0 4px 14px rgba(22,163,74,.40); color:#fff; text-decoration:none; }
 
  /* Toolbar */
  .lca-toolbar { padding:18px 28px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; border-bottom:1px solid var(--border); background:var(--green-50); }
  .lca-toolbar-left { display:flex; align-items:center; gap:10px; font-size:13px; color:var(--text-mid); }
  .lca-toolbar-left select { border:1px solid var(--border); border-radius:var(--radius-sm); padding:5px 10px; font-size:13px; font-family:'DM Sans',sans-serif; color:var(--text-dark); background:var(--surface); cursor:pointer; outline:none; }
  .lca-search-wrap { position:relative; }
  .lca-search-wrap i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; }
  .lca-search-wrap input { border:1px solid var(--border); border-radius:var(--radius-sm); padding:7px 14px 7px 32px; font-size:13px; font-family:'DM Sans',sans-serif; width:220px; outline:none; background:var(--surface); color:var(--text-dark); transition:border-color .2s,box-shadow .2s; }
  .lca-search-wrap input:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  /* Table */
  .lca-table-wrap { overflow-x:auto; }
  .lca-table { width:100%; border-collapse:collapse; font-size:14px; }
  .lca-table thead tr { background:var(--green-50); }
  .lca-table thead th { padding:13px 18px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--green-700); border-bottom:2px solid var(--green-100); white-space:nowrap; }
  .lca-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  .lca-table tbody tr:last-child { border-bottom:none; }
  .lca-table tbody tr:hover { background:var(--green-50); }
  .lca-table td { padding:14px 18px; vertical-align:middle; }
 
  /* Row number */
  .td-num { font-size:12px; color:var(--text-soft); font-weight:600; text-align:center; width:40px; }
 
  /* Class badge */
  .class-badge { display:inline-flex; align-items:center; gap:6px; background:var(--green-50); border:1px solid var(--green-200); color:var(--green-800); font-size:12px; font-weight:700; padding:5px 11px; border-radius:7px; }
  .class-badge .dot { width:6px; height:6px; border-radius:50%; background:var(--green-500); flex-shrink:0; }
 
  /* Subject badge */
  .subject-badge { display:inline-flex; align-items:center; gap:6px; background:var(--teal-100); border:1px solid #99f6e4; color:var(--teal-700); font-size:12px; font-weight:600; padding:5px 11px; border-radius:7px; }
  .subject-badge i { font-size:11px; opacity:.8; }
 
  /* Lecturer cell */
  .lca-avatar { width:34px; height:34px; border-radius:9px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:13px; flex-shrink:0; letter-spacing:.5px; }
  .lca-lec-cell { display:flex; align-items:center; gap:10px; }
  .lca-lec-cell .lec-name { font-weight:600; color:var(--text-dark); font-size:13.5px; }
 
  /* Action buttons */
  .td-actions { text-align:center; white-space:nowrap; }
  .btn-edit, .btn-delete { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:600; font-family:'DM Sans',sans-serif; padding:6px 14px; border-radius:var(--radius-sm); border:1.5px solid transparent; cursor:pointer; transition:all .15s; }
  .btn-edit  { background:var(--green-50);  color:var(--green-700); border-color:var(--green-200); }
  .btn-edit:hover  { background:var(--green-100); border-color:var(--green-500); color:var(--green-800); }
  .btn-delete { background:var(--red-100); color:var(--red-500); border-color:#fecaca; }
  .btn-delete:hover { background:#fecaca; border-color:var(--red-500); }
 
  /* Footer */
  .lca-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:16px 28px; background:var(--green-50); border-top:1px solid var(--border); font-size:13px; color:var(--text-mid); }
  .lca-pagination { display:flex; align-items:center; gap:4px; }
  .pg-btn { padding:6px 13px; border-radius:var(--radius-sm); border:1.5px solid var(--border); background:var(--surface); font-size:13px; font-family:'DM Sans',sans-serif; color:var(--text-mid); cursor:pointer; transition:all .15s; }
  .pg-btn:hover, .pg-btn.active { background:var(--green-700); border-color:var(--green-700); color:#fff; }
 
  /* Empty */
  .lca-empty { text-align:center; padding:64px 20px; color:var(--text-soft); }
  .lca-empty i { font-size:40px; margin-bottom:12px; display:block; opacity:.4; }
  .lca-empty p { margin:0; font-size:14px; }
 
  /* Animation */
  @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
  .lca-table tbody tr { animation:fadeUp .25s ease both; }
  .lca-table tbody tr:nth-child(1){animation-delay:.04s}
  .lca-table tbody tr:nth-child(2){animation-delay:.07s}
  .lca-table tbody tr:nth-child(3){animation-delay:.10s}
  .lca-table tbody tr:nth-child(4){animation-delay:.13s}
  .lca-table tbody tr:nth-child(5){animation-delay:.16s}
  .lca-table tbody tr:nth-child(6){animation-delay:.19s}
  .lca-table tbody tr:nth-child(7){animation-delay:.22s}
  .lca-table tbody tr:nth-child(8){animation-delay:.25s}
  .lca-table tbody tr:nth-child(9){animation-delay:.28s}
  .lca-table tbody tr:nth-child(10){animation-delay:.31s}
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="lca-page-header">
      <div class="lca-breadcrumb">
        <a href="#">Management</a>
        <span>›</span>
        <span>Class Access</span>
      </div>
      <h1>Class Access Management</h1>
      <p>Assign and manage lecturer access to classes and subjects.</p>
    </div>
 
    <!-- Card -->
    <div class="lca-card">
 
      <!-- Card Header -->
      <div class="lca-card-header">
        <div class="lca-card-header-left">
          <div class="lca-card-icon">
            <i class="fa fa-key"></i>
          </div>
          <div class="lca-card-header-title">
            <h2>Lecturer Class Access List</h2>
            <p>All class–subject–lecturer assignments</p>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
          <span class="lca-count-badge" id="lca-count-badge">— Entries</span>
          <a href="javascript:void(0)" class="btn-new-entry" id="new_class_subject">
            <i class="fa fa-plus"></i> New Entry
          </a>
        </div>
      </div>
 
      <!-- Toolbar -->
      <div class="lca-toolbar">
        <div class="lca-toolbar-left">
          Show
          <select id="lca-per-page">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
          </select>
          entries
        </div>
        <div class="lca-search-wrap">
          <i class="fa fa-search"></i>
          <input type="text" id="lca-search" placeholder="Search entries…">
        </div>
      </div>
 
      <!-- Table -->
      <div class="lca-table-wrap">
        <table class="lca-table" id="lca-table">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Class</th>
              <th>Subject</th>
              <th>Lecturer</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $i = 1;
              $class_subject = $conn->query("SELECT cs.*, concat(co.course,' ',c.level,'-',c.section) as `class`, s.subject, f.name as fname FROM class_subject cs INNER JOIN `class` c ON c.id = cs.class_id INNER JOIN courses co ON co.id = c.course_id INNER JOIN faculty f ON f.id = cs.faculty_id INNER JOIN subjects s ON s.id = cs.subject_id ORDER BY concat(co.course,' ',c.level,'-',c.section) ASC");
              $total = $class_subject->num_rows;
 
              $lec_colours = [
                'linear-gradient(135deg,#15803d,#22c55e)',
                'linear-gradient(135deg,#0e7490,#22d3ee)',
                'linear-gradient(135deg,#7c3aed,#a78bfa)',
                'linear-gradient(135deg,#b45309,#fbbf24)',
                'linear-gradient(135deg,#be185d,#f472b6)',
              ];
              $lc = 0;
 
              while ($row = $class_subject->fetch_assoc()):
                $words    = explode(' ', $row['fname']);
                $initials = strtoupper($words[0][0] ?? '') . strtoupper($words[1][0] ?? '');
                $colour   = $lec_colours[$lc % count($lec_colours)];
                $lc++;
            ?>
            <tr>
              <td class="td-num"><?php echo $i++ ?></td>
 
              <td>
                <span class="class-badge">
                  <span class="dot"></span>
                  <?php echo htmlspecialchars($row['class']) ?>
                </span>
              </td>
 
              <td>
                <span class="subject-badge">
                  <i class="fa fa-book-open"></i>
                  <?php echo htmlspecialchars($row['subject']) ?>
                </span>
              </td>
 
              <td>
                <div class="lca-lec-cell">
                  <div class="lca-avatar" style="background:<?php echo $colour ?>">
                    <?php echo $initials ?>
                  </div>
                  <span class="lec-name"><?php echo ucwords($row['fname']) ?></span>
                </div>
              </td>
 
              <td class="td-actions">
                <button class="btn-edit edit_class_subject" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-pen"></i> Edit
                </button>
                <button class="btn-delete delete_class_subject" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
 
        <?php if ($total == 0): ?>
        <div class="lca-empty">
          <i class="fa fa-folder-open"></i>
          <p>No entries found. Create one to get started.</p>
        </div>
        <?php endif; ?>
      </div>
 
      <!-- Footer -->
      <div class="lca-footer">
        <span id="lca-showing-info">Showing 1 to <?php echo min(10, $total) ?> of <?php echo $total ?> entries</span>
        <div class="lca-pagination">
          <button class="pg-btn" id="pg-prev">Previous</button>
          <button class="pg-btn active">1</button>
          <button class="pg-btn" id="pg-next">Next</button>
        </div>
      </div>
 
    </div><!-- /card -->
  </div>
</div>
 
<script>
$(document).ready(function () {
 
  var total = <?php echo $total; ?>;
  $('#lca-count-badge').text(total + (total === 1 ? ' Entry' : ' Entries'));
 
  var dt = $('#lca-table').DataTable({
    dom: 'tip',
    pageLength: 10,
    language: {
      info:         'Showing _START_ to _END_ of _TOTAL_ entries',
      infoEmpty:    'No entries found',
      infoFiltered: '(filtered from _MAX_ total)'
    }
  });
 
  $('#lca-search').on('keyup', function () {
    dt.search(this.value).draw();
    updateInfo();
  });
 
  $('#lca-per-page').on('change', function () {
    dt.page.len(this.value).draw();
    updateInfo();
  });
 
  $('#pg-prev').on('click', function () { dt.page('previous').draw('page'); updateInfo(); });
  $('#pg-next').on('click', function () { dt.page('next').draw('page');     updateInfo(); });
 
  function updateInfo() {
    var info = dt.page.info();
    $('#lca-showing-info').text(
      'Showing ' + (info.recordsDisplay === 0 ? 0 : info.start + 1) +
      ' to ' + info.end + ' of ' + info.recordsDisplay + ' entries' +
      (info.recordsDisplay !== info.recordsTotal ? ' (filtered from ' + info.recordsTotal + ' total)' : '')
    );
  }
 
  $('#new_class_subject').click(function () {
    uni_modal("New Entry", "manage_class_subject.php", "");
  });
 
  $(document).on('click', '.edit_class_subject', function () {
    uni_modal("Edit Entry Details", "manage_class_subject.php?id=" + $(this).data('id'), "");
  });
 
  $(document).on('click', '.delete_class_subject', function () {
    _conf("Are you sure you want to delete this entry?", "delete_class_subject", [$(this).data('id')]);
  });
});
 
function delete_class_subject($id) {
  start_load();
  $.ajax({
    url:    'ajax.php?action=delete_class_subject',
    method: 'POST',
    data:   { id: $id },
    success: function (resp) {
      if (resp == 1) {
        alert_toast("Entry successfully deleted", 'success');
        setTimeout(function () { location.reload(); }, 1500);
      }
    }
  });
}
</script>