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
    --shadow-md: 0 4px 16px rgba(20,83,45,.10);
    --radius:    14px;
    --radius-sm: 8px;
  }
 
  body, .container-fluid { background: var(--bg) !important; font-family: 'DM Sans', sans-serif; color: var(--text-dark); }
 
  /* Breadcrumb */
  .stu-breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-soft); margin-bottom:4px; }
  .stu-breadcrumb a { color:var(--green-700); text-decoration:none; font-weight:500; }
  .stu-breadcrumb a:hover { text-decoration:underline; }
 
  /* Page Header */
  .stu-page-header { margin-bottom:28px; }
  .stu-page-header h1 { font-family:'Playfair Display',serif; font-size:32px; color:var(--text-dark); margin:0 0 4px; line-height:1.2; }
  .stu-page-header p  { font-size:14px; color:var(--text-mid); margin:0; }
 
  /* Card */
  .stu-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow-md); overflow:hidden; border:1px solid var(--border); animation: fadeUp .35s ease both; }
 
  /* Card Header */
  .stu-card-header { background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 100%); padding:20px 28px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
  .stu-card-header-left { display:flex; align-items:center; gap:14px; }
  .stu-card-icon { width:42px; height:42px; background:rgba(255,255,255,.15); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0; }
  .stu-card-header-title h2 { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
  .stu-card-header-title p  { font-size:12px; color:rgba(255,255,255,.65); margin:0; }
  .stu-count-badge { background:rgba(255,255,255,.18); color:#fff; font-size:12px; font-weight:600; padding:4px 12px; border-radius:999px; border:1px solid rgba(255,255,255,.25); white-space:nowrap; }
 
  /* Add button */
  .btn-add-student { display:inline-flex; align-items:center; gap:7px; background:linear-gradient(135deg,var(--green-700),var(--green-600)); color:#fff; border:none; border-radius:var(--radius-sm); padding:9px 18px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; cursor:pointer; text-decoration:none; box-shadow:0 2px 8px rgba(22,163,74,.30); transition:transform .15s,box-shadow .15s; }
  .btn-add-student:hover { transform:translateY(-1px); box-shadow:0 4px 14px rgba(22,163,74,.40); color:#fff; text-decoration:none; }
 
  /* Toolbar */
  .stu-toolbar { padding:18px 28px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; border-bottom:1px solid var(--border); background:var(--green-50); }
  .stu-toolbar-left { display:flex; align-items:center; gap:10px; font-size:13px; color:var(--text-mid); }
  .stu-toolbar-left select { border:1px solid var(--border); border-radius:var(--radius-sm); padding:5px 10px; font-size:13px; font-family:'DM Sans',sans-serif; color:var(--text-dark); background:var(--surface); cursor:pointer; outline:none; }
  .stu-search-wrap { position:relative; }
  .stu-search-wrap i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; }
  .stu-search-wrap input { border:1px solid var(--border); border-radius:var(--radius-sm); padding:7px 14px 7px 32px; font-size:13px; font-family:'DM Sans',sans-serif; width:220px; outline:none; background:var(--surface); color:var(--text-dark); transition:border-color .2s,box-shadow .2s; }
  .stu-search-wrap input:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  /* Table */
  .stu-table-wrap { overflow-x:auto; }
  .stu-table { width:100%; border-collapse:collapse; font-size:14px; }
  .stu-table thead tr { background:var(--green-50); }
  .stu-table thead th { padding:13px 18px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--green-700); border-bottom:2px solid var(--green-100); white-space:nowrap; }
  .stu-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  .stu-table tbody tr:last-child { border-bottom:none; }
  .stu-table tbody tr:hover { background:var(--green-50); }
  .stu-table td { padding:14px 18px; vertical-align:middle; }
 
  /* Row number */
  .td-num { font-size:12px; color:var(--text-soft); font-weight:600; text-align:center; width:40px; }
 
  /* Avatar */
  .stu-avatar { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px; flex-shrink:0; letter-spacing:.5px; }
  .stu-name-cell { display:flex; align-items:center; gap:12px; }
  .stu-name-cell .name { font-weight:600; color:var(--text-dark); }
 
  /* ID badge */
  .id-badge { display:inline-block; background:var(--green-100); color:var(--green-800); font-size:12px; font-weight:700; padding:3px 10px; border-radius:6px; letter-spacing:.03em; }
 
  /* Class badge */
  .class-badge { display:inline-flex; align-items:center; gap:6px; background:var(--green-50); border:1px solid var(--green-200); color:var(--green-800); font-size:12px; font-weight:600; padding:4px 10px; border-radius:6px; }
  .class-badge .dot { width:6px; height:6px; border-radius:50%; background:var(--green-500); flex-shrink:0; }
 
  /* Action buttons */
  .td-actions { text-align:center; white-space:nowrap; }
  .btn-edit, .btn-delete { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:600; font-family:'DM Sans',sans-serif; padding:6px 14px; border-radius:var(--radius-sm); border:1.5px solid transparent; cursor:pointer; transition:all .15s; }
  .btn-edit  { background:var(--green-50);  color:var(--green-700); border-color:var(--green-200); }
  .btn-edit:hover  { background:var(--green-100); border-color:var(--green-500); color:var(--green-800); }
  .btn-delete { background:var(--red-100); color:var(--red-500); border-color:#fecaca; }
  .btn-delete:hover { background:#fecaca; border-color:var(--red-500); }
 
  /* Footer */
  .stu-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:16px 28px; background:var(--green-50); border-top:1px solid var(--border); font-size:13px; color:var(--text-mid); }
  .stu-pagination { display:flex; align-items:center; gap:4px; }
  .pg-btn { padding:6px 13px; border-radius:var(--radius-sm); border:1.5px solid var(--border); background:var(--surface); font-size:13px; font-family:'DM Sans',sans-serif; color:var(--text-mid); cursor:pointer; transition:all .15s; }
  .pg-btn:hover, .pg-btn.active { background:var(--green-700); border-color:var(--green-700); color:#fff; }
 
  /* Empty */
  .stu-empty { text-align:center; padding:64px 20px; color:var(--text-soft); }
  .stu-empty i { font-size:40px; margin-bottom:12px; display:block; opacity:.4; }
  .stu-empty p { margin:0; font-size:14px; }
 
  /* Animation */
  @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
  .stu-table tbody tr { animation:fadeUp .25s ease both; }
  .stu-table tbody tr:nth-child(1){animation-delay:.04s}
  .stu-table tbody tr:nth-child(2){animation-delay:.07s}
  .stu-table tbody tr:nth-child(3){animation-delay:.10s}
  .stu-table tbody tr:nth-child(4){animation-delay:.13s}
  .stu-table tbody tr:nth-child(5){animation-delay:.16s}
  .stu-table tbody tr:nth-child(6){animation-delay:.19s}
  .stu-table tbody tr:nth-child(7){animation-delay:.22s}
  .stu-table tbody tr:nth-child(8){animation-delay:.25s}
  .stu-table tbody tr:nth-child(9){animation-delay:.28s}
  .stu-table tbody tr:nth-child(10){animation-delay:.31s}
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="stu-page-header">
      <div class="stu-breadcrumb">
        <a href="#">Management</a>
        <span>›</span>
        <span>Students</span>
      </div>
      <h1>Student Management</h1>
      <p>View, add, and manage all enrolled students in the system.</p>
    </div>
 
    <!-- Card -->
    <div class="stu-card">
 
      <!-- Card Header -->
      <div class="stu-card-header">
        <div class="stu-card-header-left">
          <div class="stu-card-icon">
            <i class="fa fa-user-graduate"></i>
          </div>
          <div class="stu-card-header-title">
            <h2>Student List</h2>
            <p>All enrolled students</p>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
          <span class="stu-count-badge" id="stu-count-badge">— Students</span>
          <a href="javascript:void(0)" class="btn-add-student" id="new_student">
            <i class="fa fa-plus"></i> Add Student
          </a>
        </div>
      </div>
 
      <!-- Toolbar -->
      <div class="stu-toolbar">
        <div class="stu-toolbar-left">
          Show
          <select id="stu-per-page">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
          </select>
          entries
        </div>
        <div class="stu-search-wrap">
          <i class="fa fa-search"></i>
          <input type="text" id="stu-search" placeholder="Search students…">
        </div>
      </div>
 
      <!-- Table -->
      <div class="stu-table-wrap">
        <table class="stu-table" id="stu-table">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>ID No.</th>
              <th>Name</th>
              <th>Class</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $i = 1;
              $student = $conn->query("SELECT s.*, concat(co.course,' ',c.level,'-',c.section) as `class` FROM students s INNER JOIN `class` c ON c.id = s.class_id INNER JOIN courses co ON co.id = c.course_id ORDER BY s.name DESC");
              $total = $student->num_rows;
 
              // Avatar colour palette cycling
              $colours = [
                'linear-gradient(135deg,#15803d,#22c55e)',
                'linear-gradient(135deg,#0e7490,#22d3ee)',
                'linear-gradient(135deg,#7c3aed,#a78bfa)',
                'linear-gradient(135deg,#b45309,#fbbf24)',
                'linear-gradient(135deg,#be185d,#f472b6)',
              ];
              $ci = 0;
              while ($row = $student->fetch_assoc()):
                $words    = explode(' ', $row['name']);
                $initials = strtoupper($words[0][0] ?? '') . strtoupper($words[1][0] ?? '');
                $colour   = $colours[$ci % count($colours)];
                $ci++;
            ?>
            <tr>
              <td class="td-num"><?php echo $i++ ?></td>
 
              <td><span class="id-badge"><?php echo htmlspecialchars($row['id_no']) ?></span></td>
 
              <td>
                <div class="stu-name-cell">
                  <div class="stu-avatar" style="background:<?php echo $colour ?>">
                    <?php echo $initials ?>
                  </div>
                  <div class="name"><?php echo ucwords($row['name']) ?></div>
                </div>
              </td>
 
              <td>
                <span class="class-badge">
                  <span class="dot"></span>
                  <?php echo htmlspecialchars($row['class']) ?>
                </span>
              </td>
 
              <td class="td-actions">
                <button class="btn-edit edit_student" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-pen"></i> Edit
                </button>
                <button class="btn-delete delete_student" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
 
        <?php if ($total == 0): ?>
        <div class="stu-empty">
          <i class="fa fa-user-slash"></i>
          <p>No students found. Add one to get started.</p>
        </div>
        <?php endif; ?>
      </div>
 
      <!-- Footer -->
      <div class="stu-footer">
        <span id="stu-showing-info">Showing 1 to <?php echo min(10, $total) ?> of <?php echo $total ?> entries</span>
        <div class="stu-pagination" id="stu-pagination">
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
  $('#stu-count-badge').text(total + (total === 1 ? ' Student' : ' Students'));
 
  var dt = $('#stu-table').DataTable({
    dom: 'tip',
    pageLength: 10,
    language: {
      info:          'Showing _START_ to _END_ of _TOTAL_ entries',
      infoEmpty:     'No entries found',
      infoFiltered:  '(filtered from _MAX_ total)'
    }
  });
 
  $('#stu-search').on('keyup', function () {
    dt.search(this.value).draw();
    updateInfo();
  });
 
  $('#stu-per-page').on('change', function () {
    dt.page.len(this.value).draw();
    updateInfo();
  });
 
  $('#pg-prev').on('click', function () { dt.page('previous').draw('page'); updateInfo(); });
  $('#pg-next').on('click', function () { dt.page('next').draw('page');     updateInfo(); });
 
  function updateInfo() {
    var info = dt.page.info();
    $('#stu-showing-info').text(
      'Showing ' + (info.recordsDisplay === 0 ? 0 : info.start + 1) +
      ' to ' + info.end + ' of ' + info.recordsDisplay + ' entries' +
      (info.recordsDisplay !== info.recordsTotal ? ' (filtered from ' + info.recordsTotal + ' total)' : '')
    );
  }
 
  // Modal triggers
  $('#new_student').click(function () {
    uni_modal("New Student", "manage_student.php", "");
  });
 
  $(document).on('click', '.edit_student', function () {
    uni_modal("Edit Student Details", "manage_student.php?id=" + $(this).data('id'), "mid-large");
  });
 
  $(document).on('click', '.delete_student', function () {
    _conf("Are you sure you want to delete this student?", "delete_student", [$(this).data('id')]);
  });
});
 
function delete_student($id) {
  start_load();
  $.ajax({
    url:    'ajax.php?action=delete_student',
    method: 'POST',
    data:   { id: $id },
    success: function (resp) {
      if (resp == 1) {
        alert_toast("Student successfully deleted", 'success');
        setTimeout(function () { location.reload(); }, 1500);
      }
    }
  });
}
</script>