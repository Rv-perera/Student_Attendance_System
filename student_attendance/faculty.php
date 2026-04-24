<?php include('db_connect.php'); ?>
 
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap');
 
  :root {
    --green-900: #14532d;
    --green-800: #166534;
    --green-700: #15803d;
    --green-600: #16a34a;
    --green-500: #22c55e;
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
    --yellow-100:#fef9c3;
    --yellow-700:#a16207;
    --shadow-sm: 0 1px 3px rgba(20,83,45,.07), 0 1px 2px rgba(20,83,45,.05);
    --shadow-md: 0 4px 16px rgba(20,83,45,.10);
    --shadow-lg: 0 8px 32px rgba(20,83,45,.13);
    --radius:    14px;
    --radius-sm: 8px;
  }
 
  body, .container-fluid {
    background: var(--bg) !important;
    font-family: 'DM Sans', sans-serif;
    color: var(--text-dark);
  }
 
  /* ── Breadcrumb ── */
  .lec-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-soft);
    margin-bottom: 4px;
  }
  .lec-breadcrumb a { color: var(--green-700); text-decoration: none; font-weight: 500; }
  .lec-breadcrumb a:hover { text-decoration: underline; }
  .lec-breadcrumb span { font-size: 10px; }
 
  /* ── Page Header ── */
  .lec-page-header {
    margin-bottom: 28px;
  }
  .lec-page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    color: var(--text-dark);
    margin: 0 0 4px;
    line-height: 1.2;
  }
  .lec-page-header p {
    font-size: 14px;
    color: var(--text-mid);
    margin: 0;
  }
 
  /* ── Card ── */
  .lec-card {
    background: var(--surface);
    border-radius: var(--radius);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--border);
  }
 
  /* ── Card Header ── */
  .lec-card-header {
    background: linear-gradient(135deg, var(--green-900) 0%, var(--green-700) 100%);
    padding: 20px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }
  .lec-card-header-left {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .lec-card-icon {
    width: 42px; height: 42px;
    background: rgba(255,255,255,.15);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 18px;
    flex-shrink: 0;
  }
  .lec-card-header-title h2 {
    font-size: 17px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 2px;
  }
  .lec-card-header-title p {
    font-size: 12px;
    color: rgba(255,255,255,.65);
    margin: 0;
  }
  .lec-count-badge {
    background: rgba(255,255,255,.18);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,.25);
    white-space: nowrap;
  }
 
  /* ── Toolbar ── */
  .lec-toolbar {
    padding: 18px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid var(--border);
    background: var(--green-50);
  }
  .lec-toolbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: var(--text-mid);
  }
  .lec-toolbar-left select {
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 5px 10px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: var(--text-dark);
    background: var(--surface);
    cursor: pointer;
    outline: none;
  }
  .lec-search-wrap {
    position: relative;
  }
  .lec-search-wrap i {
    position: absolute;
    left: 11px; top: 50%;
    transform: translateY(-50%);
    color: var(--text-soft);
    font-size: 13px;
  }
  .lec-search-wrap input {
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 7px 14px 7px 32px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    width: 220px;
    outline: none;
    background: var(--surface);
    color: var(--text-dark);
    transition: border-color .2s, box-shadow .2s;
  }
  .lec-search-wrap input:focus {
    border-color: var(--green-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
  }
 
  /* ── Add Button ── */
  .btn-add-lecturer {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, var(--green-700), var(--green-600));
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(22,163,74,.30);
    transition: transform .15s, box-shadow .15s, background .15s;
  }
  .btn-add-lecturer:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(22,163,74,.40);
    color: #fff;
    text-decoration: none;
  }
  .btn-add-lecturer:active { transform: translateY(0); }
 
  /* ── Table ── */
  .lec-table-wrap { padding: 0; overflow-x: auto; }
 
  .lec-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }
  .lec-table thead tr {
    background: var(--green-50);
  }
  .lec-table thead th {
    padding: 13px 18px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--green-700);
    border-bottom: 2px solid var(--green-100);
    white-space: nowrap;
    cursor: pointer;
    user-select: none;
  }
  .lec-table thead th .sort-icon { font-size: 9px; opacity: .5; margin-left: 4px; }
  .lec-table thead th:hover .sort-icon { opacity: 1; }
 
  .lec-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
  }
  .lec-table tbody tr:last-child { border-bottom: none; }
  .lec-table tbody tr:hover { background: var(--green-50); }
 
  .lec-table td {
    padding: 15px 18px;
    vertical-align: middle;
  }
 
  /* Row number */
  .td-num {
    font-size: 12px;
    color: var(--text-soft);
    font-weight: 600;
    text-align: center;
    width: 40px;
  }
 
  /* Avatar + name */
  .lec-avatar {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, var(--green-700), var(--green-500));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    flex-shrink: 0;
    letter-spacing: .5px;
  }
  .lec-name-cell {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .lec-name-cell .name { font-weight: 600; color: var(--text-dark); }
  .lec-name-cell .id-no {
    font-size: 11px;
    color: var(--text-soft);
    margin-top: 1px;
  }
 
  /* ID badge */
  .id-badge {
    display: inline-block;
    background: var(--green-100);
    color: var(--green-800);
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 6px;
    letter-spacing: .03em;
  }
 
  /* Email / contact */
  .td-email, .td-contact {
    color: var(--text-mid);
    font-size: 13px;
  }
  .td-email a {
    color: var(--green-700);
    text-decoration: none;
  }
  .td-email a:hover { text-decoration: underline; }
 
  /* Address */
  .td-address {
    font-size: 13px;
    color: var(--text-mid);
    max-width: 180px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
 
  /* Action buttons */
  .td-actions { text-align: center; white-space: nowrap; }
 
  .btn-edit, .btn-delete {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    padding: 6px 14px;
    border-radius: var(--radius-sm);
    border: 1.5px solid transparent;
    cursor: pointer;
    transition: all .15s;
    text-decoration: none;
  }
  .btn-edit {
    background: var(--green-50);
    color: var(--green-700);
    border-color: var(--green-200, #bbf7d0);
  }
  .btn-edit:hover {
    background: var(--green-100);
    border-color: var(--green-500);
    color: var(--green-800);
  }
  .btn-delete {
    background: var(--red-100);
    color: var(--red-500);
    border-color: #fecaca;
  }
  .btn-delete:hover {
    background: #fecaca;
    border-color: var(--red-500);
  }
 
  /* ── Footer ── */
  .lec-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 28px;
    background: var(--green-50);
    border-top: 1px solid var(--border);
    font-size: 13px;
    color: var(--text-mid);
  }
  .lec-pagination {
    display: flex;
    align-items: center;
    gap: 4px;
  }
  .pg-btn {
    padding: 6px 13px;
    border-radius: var(--radius-sm);
    border: 1.5px solid var(--border);
    background: var(--surface);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: var(--text-mid);
    cursor: pointer;
    transition: all .15s;
  }
  .pg-btn:hover, .pg-btn.active {
    background: var(--green-700);
    border-color: var(--green-700);
    color: #fff;
  }
 
  /* ── Empty state ── */
  .lec-empty {
    text-align: center;
    padding: 64px 20px;
    color: var(--text-soft);
  }
  .lec-empty i { font-size: 40px; margin-bottom: 12px; display: block; opacity: .4; }
  .lec-empty p { margin: 0; font-size: 14px; }
 
  /* ── Animations ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .lec-card { animation: fadeUp .35s ease both; }
  .lec-table tbody tr {
    animation: fadeUp .25s ease both;
  }
  .lec-table tbody tr:nth-child(1)  { animation-delay: .04s; }
  .lec-table tbody tr:nth-child(2)  { animation-delay: .07s; }
  .lec-table tbody tr:nth-child(3)  { animation-delay: .10s; }
  .lec-table tbody tr:nth-child(4)  { animation-delay: .13s; }
  .lec-table tbody tr:nth-child(5)  { animation-delay: .16s; }
  .lec-table tbody tr:nth-child(6)  { animation-delay: .19s; }
  .lec-table tbody tr:nth-child(7)  { animation-delay: .22s; }
  .lec-table tbody tr:nth-child(8)  { animation-delay: .25s; }
  .lec-table tbody tr:nth-child(9)  { animation-delay: .28s; }
  .lec-table tbody tr:nth-child(10) { animation-delay: .31s; }
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="lec-page-header">
      <div class="lec-breadcrumb">
        <a href="#">Management</a>
        <span>›</span>
        <span>Lecturers</span>
      </div>
      <h1>Lecturer Management</h1>
      <p>View, add, and manage all registered lecturers in the system.</p>
    </div>
 
    <!-- Card -->
    <div class="lec-card">
 
      <!-- Card Header -->
      <div class="lec-card-header">
        <div class="lec-card-header-left">
          <div class="lec-card-icon">
            <i class="fa fa-chalkboard-teacher"></i>
          </div>
          <div class="lec-card-header-title">
            <h2>Lecturer List</h2>
            <p>All registered lecturers</p>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
          <span class="lec-count-badge" id="lec-count-badge">— Lecturers</span>
          <a href="javascript:void(0)" class="btn-add-lecturer" id="new_faculty">
            <i class="fa fa-plus"></i> Add Lecturer
          </a>
        </div>
      </div>
 
      <!-- Toolbar -->
      <div class="lec-toolbar">
        <div class="lec-toolbar-left">
          Show
          <select id="lec-per-page">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
          </select>
          entries
        </div>
        <div class="lec-search-wrap">
          <i class="fa fa-search"></i>
          <input type="text" id="lec-search" placeholder="Search lecturers…">
        </div>
      </div>
 
      <!-- Table -->
      <div class="lec-table-wrap">
        <table class="lec-table" id="lec-table">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>ID No.</th>
              <th>Name</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Address</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $i = 1;
              $faculty = $conn->query("SELECT * FROM faculty ORDER BY name DESC");
              $total = $faculty->num_rows;
              while ($row = $faculty->fetch_assoc()):
                $initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $row['name']), 0, 2)));
            ?>
            <tr>
              <td class="td-num"><?php echo $i++ ?></td>
 
              <td><span class="id-badge"><?php echo htmlspecialchars($row['id_no']) ?></span></td>
 
              <td>
                <div class="lec-name-cell">
                  <div class="lec-avatar"><?php echo $initials ?></div>
                  <div>
                    <div class="name"><?php echo ucwords($row['name']) ?></div>
                  </div>
                </div>
              </td>
 
              <td class="td-email">
                <a href="mailto:<?php echo $row['email'] ?>"><?php echo htmlspecialchars($row['email']) ?></a>
              </td>
 
              <td class="td-contact"><?php echo htmlspecialchars($row['contact']) ?></td>
 
              <td class="td-address" title="<?php echo htmlspecialchars($row['address']) ?>">
                <?php echo htmlspecialchars($row['address']) ?>
              </td>
 
              <td class="td-actions">
                <button class="btn-edit edit_faculty" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-pen"></i> Edit
                </button>
                <button class="btn-delete delete_faculty" type="button" data-id="<?php echo $row['id'] ?>">
                  <i class="fa fa-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
 
        <?php if ($total == 0): ?>
        <div class="lec-empty">
          <i class="fa fa-users-slash"></i>
          <p>No lecturers found. Add one to get started.</p>
        </div>
        <?php endif; ?>
      </div>
 
      <!-- Footer -->
      <div class="lec-footer">
        <span id="lec-showing-info">Showing 1 to <?php echo min(10,$total) ?> of <?php echo $total ?> entries</span>
        <div class="lec-pagination" id="lec-pagination">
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
 
  // Count badge
  var total = <?php echo $total; ?>;
  $('#lec-count-badge').text(total + (total === 1 ? ' Lecturer' : ' Lecturers'));
 
  // DataTable init (hidden, we use our own UI on top)
  var dt = $('#lec-table').DataTable({
    "dom": 'tip',
    "pageLength": 10,
    "language": {
      "info": "Showing _START_ to _END_ of _TOTAL_ entries",
      "infoEmpty": "No entries found",
      "infoFiltered": "(filtered from _MAX_ total)"
    }
  });
 
  // Sync our search input
  $('#lec-search').on('keyup', function () {
    dt.search(this.value).draw();
    updateInfo();
  });
 
  // Sync our per-page dropdown
  $('#lec-per-page').on('change', function () {
    dt.page.len(this.value).draw();
    updateInfo();
  });
 
  // Pagination
  $('#pg-prev').on('click', function () {
    dt.page('previous').draw('page');
    updateInfo();
  });
  $('#pg-next').on('click', function () {
    dt.page('next').draw('page');
    updateInfo();
  });
 
  function updateInfo() {
    var info = dt.page.info();
    $('#lec-showing-info').text(
      'Showing ' + (info.recordsDisplay === 0 ? 0 : info.start + 1) +
      ' to ' + info.end + ' of ' + info.recordsDisplay + ' entries' +
      (info.recordsDisplay !== info.recordsTotal ? ' (filtered from ' + info.recordsTotal + ' total)' : '')
    );
  }
 
  // Modal triggers
  $('#new_faculty').click(function () {
    uni_modal("New Lecturer", "manage_faculty.php", "mid-large");
  });
 
  $(document).on('click', '.edit_faculty', function () {
    uni_modal("Edit Lecturer Details", "manage_faculty.php?id=" + $(this).data('id'), "mid-large");
  });
 
  $(document).on('click', '.delete_faculty', function () {
    _conf("Are you sure you want to delete this lecturer?", "delete_faculty", [$(this).data('id')]);
  });
});
 
function delete_faculty($id) {
  start_load();
  $.ajax({
    url: 'ajax.php?action=delete_faculty',
    method: 'POST',
    data: { id: $id },
    success: function (resp) {
      if (resp == 1) {
        alert_toast("Lecturer successfully deleted", 'success');
        setTimeout(function () { location.reload(); }, 1500);
      }
    }
  });
}
</script>