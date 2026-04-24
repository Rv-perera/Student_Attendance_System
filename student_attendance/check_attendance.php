<?php include 'db_connect.php' ?>
<?php
if(isset($_GET['attendance_id'])){
  $qry = $conn->query("SELECT * FROM attendance_list where id = {$_GET['attendance_id']}");
  foreach($qry->fetch_array() as $k => $v){ $$k = $v; }
}
?>
 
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
    --shadow-lg: 0 8px 32px rgba(20,83,45,.13);
    --radius:    14px;
    --radius-sm: 8px;
    --radius-xs: 6px;
  }
 
  body, .container-fluid { background:var(--bg) !important; font-family:'DM Sans',sans-serif; color:var(--text-dark); }
 
  /* ── Breadcrumb ── */
  .att-breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-soft); margin-bottom:4px; }
  .att-breadcrumb a { color:var(--green-700); text-decoration:none; font-weight:500; }
  .att-breadcrumb a:hover { text-decoration:underline; }
 
  /* ── Page Header ── */
  .att-page-header { margin-bottom:28px; }
  .att-page-header h1 { font-family:'Playfair Display',serif; font-size:32px; color:var(--text-dark); margin:0 0 4px; line-height:1.2; }
  .att-page-header p  { font-size:14px; color:var(--text-mid); margin:0; }
 
  /* ── Card ── */
  .att-card { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow-md); overflow:hidden; border:1px solid var(--border); animation:fadeUp .35s ease both; margin-bottom:24px; }
 
  /* ── Card Header ── */
  .att-card-header { background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 100%); padding:20px 28px; display:flex; align-items:center; gap:14px; }
  .att-card-icon { width:42px; height:42px; background:rgba(255,255,255,.15); border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0; }
  .att-card-header-title h2 { font-size:17px; font-weight:700; color:#fff; margin:0 0 2px; }
  .att-card-header-title p  { font-size:12px; color:rgba(255,255,255,.65); margin:0; }
 
  /* ── Card Body ── */
  .att-card-body { padding:28px; }
 
  /* ── Filter Row ── */
  .att-filter-row { display:flex; align-items:flex-end; gap:16px; flex-wrap:wrap; }
  .att-filter-group { display:flex; flex-direction:column; gap:6px; flex:1; min-width:200px; }
  .att-filter-group label { font-size:12px; font-weight:600; color:var(--text-mid); text-transform:uppercase; letter-spacing:.05em; }
 
  .att-select-wrap { position:relative; }
  .att-select-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; z-index:1; }
  .att-select-wrap select {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); cursor:pointer; outline:none;
    appearance:none; -webkit-appearance:none;
    transition:border-color .2s, box-shadow .2s;
  }
  .att-select-wrap select:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  .att-date-wrap { position:relative; }
  .att-date-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-soft); font-size:13px; pointer-events:none; }
  .att-date-wrap input[type="date"] {
    width:100%; border:1.5px solid var(--border); border-radius:var(--radius-sm);
    padding:10px 14px 10px 36px; font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:var(--text-dark); background:var(--surface); outline:none;
    transition:border-color .2s, box-shadow .2s;
  }
  .att-date-wrap input[type="date"]:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
 
  /* ── Divider ── */
  .att-divider { border:none; border-top:1.5px solid var(--border); margin:24px 0; }
 
  /* ── Empty State ── */
  .att-empty-state { text-align:center; padding:52px 20px; color:var(--text-soft); }
  .att-empty-state .empty-icon { font-size:44px; opacity:.3; margin-bottom:14px; display:block; }
  .att-empty-state p { font-size:15px; margin:0; font-style:italic; }
 
  /* ── Student Attendance Table ── */
  .att-students-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
  .att-students-header h3 { font-size:15px; font-weight:700; color:var(--text-dark); margin:0; }
  .att-count-pill { background:var(--green-100); color:var(--green-800); font-size:12px; font-weight:700; padding:3px 12px; border-radius:999px; }
 
  /* Quick actions */
  .att-quick-actions { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
  .btn-quick { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:600; font-family:'DM Sans',sans-serif; padding:6px 14px; border-radius:var(--radius-xs); border:1.5px solid; cursor:pointer; transition:all .15s; background:transparent; }
  .btn-quick-present { color:var(--green-700); border-color:var(--green-200); }
  .btn-quick-present:hover { background:var(--green-50); }
  .btn-quick-absent  { color:var(--red-500);   border-color:#fecaca; }
  .btn-quick-absent:hover  { background:var(--red-50); }
  .btn-quick-late    { color:var(--amber-600); border-color:#fde68a; }
  .btn-quick-late:hover    { background:var(--amber-50); }
 
  /* Student rows */
  .att-student-list { display:flex; flex-direction:column; gap:10px; }
 
  .att-student-row {
    display:flex; align-items:center; gap:16px;
    background:var(--green-50); border:1.5px solid var(--border);
    border-radius:var(--radius-sm); padding:14px 18px;
    transition:border-color .2s, box-shadow .2s;
  }
  .att-student-row:hover { border-color:var(--green-300,#86efac); box-shadow:var(--shadow-sm); }
  .att-student-row.is-present { border-color:var(--green-500); background:#f0fdf4; }
  .att-student-row.is-absent  { border-color:var(--red-500);   background:var(--red-50); }
  .att-student-row.is-late    { border-color:var(--amber-600); background:var(--amber-50); }
 
  /* Row number */
  .row-num { font-size:12px; font-weight:700; color:var(--text-soft); min-width:24px; text-align:center; }
 
  /* Student avatar */
  .stu-mini-avatar { width:36px; height:36px; border-radius:9px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:13px; flex-shrink:0; }
  .stu-info { flex:1; }
  .stu-info .stu-name { font-weight:600; font-size:14px; color:var(--text-dark); }
 
  /* Attendance toggle buttons */
  .att-toggle-group { display:flex; gap:6px; flex-shrink:0; }
  .att-toggle-btn {
    display:inline-flex; align-items:center; gap:5px;
    font-size:12px; font-weight:600; font-family:'DM Sans',sans-serif;
    padding:6px 13px; border-radius:var(--radius-xs);
    border:1.5px solid transparent; cursor:pointer;
    transition:all .15s; background:var(--surface);
    color:var(--text-soft); border-color:var(--border);
    position:relative;
  }
  .att-toggle-btn input[type="checkbox"] {
    position:absolute; opacity:0; width:0; height:0; pointer-events:none;
  }
  .att-toggle-btn.selected-present { background:var(--green-100); color:var(--green-800); border-color:var(--green-500); }
  .att-toggle-btn.selected-absent  { background:var(--red-100);   color:var(--red-600);   border-color:var(--red-500); }
  .att-toggle-btn.selected-late    { background:var(--amber-100); color:var(--amber-600); border-color:var(--amber-600); }
  .att-toggle-btn:hover { box-shadow:var(--shadow-sm); }
 
  /* ── Save Button ── */
  .att-save-row { margin-top:24px; display:flex; justify-content:center; }
  .btn-save-att {
    display:inline-flex; align-items:center; gap:8px;
    background:linear-gradient(135deg,var(--green-700),var(--green-600));
    color:#fff; border:none; border-radius:var(--radius-sm);
    padding:12px 48px; font-size:15px; font-weight:700;
    font-family:'DM Sans',sans-serif; cursor:pointer;
    box-shadow:0 2px 10px rgba(22,163,74,.30);
    transition:transform .15s, box-shadow .15s;
  }
  .btn-save-att:hover { transform:translateY(-2px); box-shadow:0 5px 18px rgba(22,163,74,.40); }
  .btn-save-att:active { transform:translateY(0); }
 
  /* ── Animation ── */
  @keyframes fadeUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
  .att-student-row { animation:fadeUp .22s ease both; }
 
  /* ── Responsive ── */
  @media(max-width:600px){
    .att-toggle-group { gap:4px; }
    .att-toggle-btn { padding:5px 9px; font-size:11px; }
    .att-filter-row { flex-direction:column; }
  }
</style>
 
<div class="container-fluid py-4">
  <div class="col-lg-12">
 
    <!-- Page Header -->
    <div class="att-page-header">
      <div class="att-breadcrumb">
        <a href="#">Attendance</a>
        <span>›</span>
        <span>Check Attendance</span>
      </div>
      <h1>Check Attendance</h1>
      <p>Select a class and date to record student attendance.</p>
    </div>
 
    <!-- Main Card -->
    <div class="att-card">
 
      <!-- Card Header -->
      <div class="att-card-header">
        <div class="att-card-icon"><i class="fa fa-clipboard-check"></i></div>
        <div class="att-card-header-title">
          <h2>Attendance Entry</h2>
          <p>Mark present, absent, or late for each student</p>
        </div>
      </div>
 
      <!-- Card Body -->
      <div class="att-card-body">
        <form id="manage-attendance">
          <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
 
          <!-- Filters -->
          <div class="att-filter-row">
            <div class="att-filter-group">
              <label><i class="fa fa-chalkboard" style="margin-right:5px;opacity:.6"></i>Class per Subject</label>
              <div class="att-select-wrap">
                <i class="fa fa-layer-group"></i>
                <select name="class_subject_id" id="class_subject_id" class="select2">
                  <option value="">— Select a class &amp; subject —</option>
                  <?php
                    $class = $conn->query("SELECT cs.*,concat(co.course,' ',c.level,'-',c.section) as `class`,s.subject,f.name as fname FROM class_subject cs inner join `class` c on c.id = cs.class_id inner join courses co on co.id = c.course_id inner join faculty f on f.id = cs.faculty_id inner join subjects s on s.id = cs.subject_id ".($_SESSION['login_faculty_id'] ? " where f.id = {$_SESSION['login_faculty_id']} ":"")." order by concat(co.course,' ',c.level,'-',c.section) asc");
                    while($row=$class->fetch_assoc()):
                  ?>
                  <option value="<?php echo $row['id'] ?>" data-cid="<?php echo $row['id'] ?>" <?php echo isset($class_subject_id) && $class_subject_id == $row['id'] ? 'selected' : '' ?>>
                    <?php echo $row['class'].' — '.$row['subject'].' [ '.$row['fname'].' ]' ?>
                  </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
 
            <div class="att-filter-group" style="max-width:220px;">
              <label><i class="fa fa-calendar-day" style="margin-right:5px;opacity:.6"></i>Date</label>
              <div class="att-date-wrap">
                <i class="fa fa-calendar"></i>
                <input type="date" name="doc" id="doc"
                  value="<?php echo isset($doc) ? date('Y-m-d',strtotime($doc)) : date('Y-m-d') ?>">
              </div>
            </div>
          </div>
 
          <hr class="att-divider">
 
          <!-- Attendance List Area -->
          <div id="att-list">
            <div class="att-empty-state">
              <span class="empty-icon"><i class="fa fa-users"></i></span>
              <p>Please select a class and subject first.</p>
            </div>
          </div>
 
          <!-- Save Button -->
          <div class="att-save-row" id="submit-btn-field" style="display:none">
            <button type="submit" class="btn-save-att">
              <i class="fa fa-save"></i> Save Attendance
            </button>
          </div>
 
        </form>
      </div>
    </div>
 
  </div>
</div>
 
<!-- Hidden clones (not visible) -->
<div id="table_clone" style="display:none">
  <table><thead><tr><th>#</th><th>Student</th><th>Attendance</th></tr></thead><tbody></tbody></table>
</div>
<div id="chk_clone" style="display:none">
  <div class="d-flex justify-content-center chk-opts">
    <div class="form-check form-check-inline">
      <input class="form-check-input present-inp" type="checkbox" value="1">
      <label class="form-check-label present-lbl">Present</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input absent-inp" type="checkbox" value="0">
      <label class="form-check-label absent-lbl">Absent</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input late-inp" type="checkbox" value="2">
      <label class="form-check-label late-lbl">Late</label>
    </div>
  </div>
</div>
 
<script>
/* ── Avatar colour palette ── */
var avatarColours = [
  'linear-gradient(135deg,#15803d,#22c55e)',
  'linear-gradient(135deg,#0e7490,#22d3ee)',
  'linear-gradient(135deg,#7c3aed,#a78bfa)',
  'linear-gradient(135deg,#b45309,#fbbf24)',
  'linear-gradient(135deg,#be185d,#f472b6)',
];
 
/* ── Build the modern student list from data ── */
function buildAttList(data, record) {
  if (!data || Object.keys(data).length === 0) {
    $('#att-list').html(
      '<div class="att-empty-state">' +
      '<span class="empty-icon"><i class="fa fa-user-slash"></i></span>' +
      '<p>No students found in this class.</p></div>'
    );
    $('#submit-btn-field').hide();
    return;
  }
 
  var keys   = Object.keys(data);
  var total  = keys.length;
  var html   = '';
 
  html += '<div class="att-students-header">';
  html +=   '<h3><i class="fa fa-users" style="margin-right:8px;opacity:.7"></i>Students</h3>';
  html +=   '<span class="att-count-pill">' + total + ' Student' + (total !== 1 ? 's' : '') + '</span>';
  html += '</div>';
 
  /* Quick mark-all buttons */
  html += '<div class="att-quick-actions">';
  html +=   '<span style="font-size:12px;color:var(--text-soft);align-self:center;margin-right:4px;">Mark all:</span>';
  html +=   '<button type="button" class="btn-quick btn-quick-present" onclick="markAll(1)"><i class="fa fa-check"></i> Present</button>';
  html +=   '<button type="button" class="btn-quick btn-quick-absent"  onclick="markAll(0)"><i class="fa fa-times"></i> Absent</button>';
  html +=   '<button type="button" class="btn-quick btn-quick-late"    onclick="markAll(2)"><i class="fa fa-clock"></i> Late</button>';
  html += '</div>';
 
  html += '<div class="att-student-list" id="student-list-inner">';
 
  var ci = 0;
  keys.forEach(function(k, idx) {
    var name   = data[k].name;
    var id     = data[k].id;
    var colour = avatarColours[ci % avatarColours.length]; ci++;
    var words  = name.split(' ');
    var inits  = (words[0] ? words[0][0] : '') + (words[1] ? words[1][0] : '');
    inits = inits.toUpperCase();
 
    var delay  = Math.min(idx * 0.04, 0.4);
 
    /* Pre-select from existing record */
    var existingType = null;
    if (record && Object.keys(record).length > 0) {
      Object.keys(record).forEach(function(rk) {
        if (record[rk].student_id == id) existingType = parseInt(record[rk].type);
      });
    }
 
    var pSel = existingType === 1 ? 'selected-present' : '';
    var aSel = existingType === 0 ? 'selected-absent'  : '';
    var lSel = existingType === 2 ? 'selected-late'    : '';
    var rowCls = existingType === 1 ? 'is-present' : (existingType === 0 ? 'is-absent' : (existingType === 2 ? 'is-late' : ''));
 
    html += '<div class="att-student-row ' + rowCls + '" id="row_' + id + '" style="animation-delay:' + delay + 's">';
    html +=   '<span class="row-num">' + (idx + 1) + '</span>';
    html +=   '<div class="stu-mini-avatar" style="background:' + colour + '">' + inits + '</div>';
    html +=   '<div class="stu-info"><div class="stu-name">' + name + '</div></div>';
    html +=   '<input type="hidden" name="student_id[' + id + ']" value="' + id + '">';
 
    html +=   '<div class="att-toggle-group">';
    /* Present */
    html +=     '<label class="att-toggle-btn ' + pSel + '" id="lbl_present_' + id + '" onclick="selectAtt(' + id + ',1)">';
    html +=       '<i class="fa fa-check-circle"></i> Present';
    html +=       '<input type="checkbox" class="present-inp" name="type[' + id + ']" id="present_' + id + '" value="1"' + (existingType === 1 ? ' checked' : '') + '>';
    html +=     '</label>';
    /* Absent */
    html +=     '<label class="att-toggle-btn ' + aSel + '" id="lbl_absent_' + id + '" onclick="selectAtt(' + id + ',0)">';
    html +=       '<i class="fa fa-times-circle"></i> Absent';
    html +=       '<input type="checkbox" class="absent-inp" name="type[' + id + ']" id="absent_' + id + '" value="0"' + (existingType === 0 ? ' checked' : '') + '>';
    html +=     '</label>';
    /* Late */
    html +=     '<label class="att-toggle-btn ' + lSel + '" id="lbl_late_' + id + '" onclick="selectAtt(' + id + ',2)">';
    html +=       '<i class="fa fa-clock"></i> Late';
    html +=       '<input type="checkbox" class="late-inp" name="type[' + id + ']" id="late_' + id + '" value="2"' + (existingType === 2 ? ' checked' : '') + '>';
    html +=     '</label>';
    html +=   '</div>';
 
    html += '</div>'; /* /att-student-row */
  });
 
  html += '</div>'; /* /att-student-list */
 
  $('#att-list').html(html);
  $('#submit-btn-field').show();
}
 
/* ── Select a single student's attendance ── */
window.selectAtt = function(id, type) {
  /* Uncheck all three */
  $('#present_' + id + ', #absent_' + id + ', #late_' + id).prop('checked', false);
  /* Unset label styles */
  $('#lbl_present_' + id).removeClass('selected-present');
  $('#lbl_absent_'  + id).removeClass('selected-absent');
  $('#lbl_late_'    + id).removeClass('selected-late');
  /* Remove row highlight */
  $('#row_' + id).removeClass('is-present is-absent is-late');
 
  /* Apply selection */
  if (type === 1) {
    $('#present_' + id).prop('checked', true);
    $('#lbl_present_' + id).addClass('selected-present');
    $('#row_' + id).addClass('is-present');
  } else if (type === 0) {
    $('#absent_' + id).prop('checked', true);
    $('#lbl_absent_' + id).addClass('selected-absent');
    $('#row_' + id).addClass('is-absent');
  } else if (type === 2) {
    $('#late_' + id).prop('checked', true);
    $('#lbl_late_' + id).addClass('selected-late');
    $('#row_' + id).addClass('is-late');
  }
};
 
/* ── Mark all students ── */
window.markAll = function(type) {
  $('#student-list-inner .att-student-row').each(function() {
    var rowId = $(this).attr('id').replace('row_', '');
    selectAtt(parseInt(rowId), type);
  });
};
 
/* ── Load class list ── */
window.get_data = function(id, doc, att_id) {
  if (!id) {
    $('#att-list').html(
      '<div class="att-empty-state">' +
      '<span class="empty-icon"><i class="fa fa-users"></i></span>' +
      '<p>Please select a class and subject first.</p></div>'
    );
    $('#submit-btn-field').hide();
    return;
  }
  start_load();
  $.ajax({
    url: 'ajax.php?action=get_class_list',
    method: 'POST',
    data: { class_subject_id: id, doc: doc || $('#doc').val(), att_id: att_id || '' },
    success: function(resp) {
      if (resp) {
        resp = JSON.parse(resp);
        var attendance_id = resp.attendance_id || '';
        $('#edit_att').attr('data-id', attendance_id);
        buildAttList(resp.data, resp.record);
      }
    },
    complete: function() { end_load(); }
  });
};
 
$(document).ready(function() {
  /* Auto-load if editing an existing record */
  if ('<?php echo isset($class_subject_id) ? 1 : 0 ?>' == 1) {
    get_data($('#class_subject_id').val(), $('#doc').val(), '<?php echo isset($id) ? $id : '' ?>');
  }
 
  /* On class change */
  $('#class_subject_id').on('change', function() {
    get_data($(this).val());
  });
 
  /* On date change – reload list */
  $('#doc').on('change', function() {
    var csId = $('#class_subject_id').val();
    if (csId) get_data(csId);
  });
 
  /* Form submit */
  $('#manage-attendance').on('submit', function(e) {
    e.preventDefault();
    start_load();
    $.ajax({
      url: 'ajax.php?action=save_attendance',
      method: 'POST',
      data: $(this).serialize(),
      success: function(resp) {
        if (resp == 1) {
          alert_toast("Attendance successfully saved.", 'success');
          setTimeout(function() { location.reload(); }, 1000);
        } else if (resp == 2) {
          alert_toast("This class already has an attendance record for the selected subject and date.", 'danger');
          end_load();
        }
      }
    });
  });
});
</script>
 