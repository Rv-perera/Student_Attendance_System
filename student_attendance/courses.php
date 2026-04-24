<?php include('db_connect.php'); ?>
 
<style>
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
    --danger:       #ef4444;
}
 
/* ══ PAGE WRAPPER ══ */
.courses-page {
    padding: 28px 28px 48px;
    font-family: 'Outfit', sans-serif;
    background: var(--surface);
    min-height: 100vh;
}
 
/* ══ PAGE HEADER ══ */
.page-header {
    margin-bottom: 28px;
}
.breadcrumb-strip {
    display: flex; align-items: center; gap: 6px;
    font-size: .68rem; font-weight: 600;
    color: var(--muted); letter-spacing: .3px;
    margin-bottom: 6px;
}
.breadcrumb-strip span { color: var(--green-mid); }
.breadcrumb-strip i { font-size: .55rem; color: var(--muted); }
.page-header h4 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.55rem; color: var(--text); margin: 0; line-height: 1.2;
}
.page-header p {
    font-size: .78rem; color: var(--muted); margin: 4px 0 0;
}
 
/* ══ SPLIT GRID ══ */
.courses-grid {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 22px;
    align-items: start;
}
@media(max-width:900px){ .courses-grid{ grid-template-columns:1fr; } }
 
/* ══════════════════════════
   FORM CARD
══════════════════════════ */
.form-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow);
    position: sticky;
    top: 80px;
}
 
.form-card-header {
    background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-mid) 100%);
    padding: 18px 22px;
    display: flex; align-items: center; gap: 10px;
}
.form-card-header svg {
    width: 18px; height: 18px; stroke: rgba(255,255,255,.7); fill: none;
}
.form-card-header h6 { font-size: .9rem; font-weight: 700; color: #fff; margin: 0; }
.form-card-header p  { font-size: .68rem; color: rgba(255,255,255,.5); margin: 2px 0 0; }
 
.form-card-body { padding: 24px 22px; }
 
/* alert msg */
#msg .alert-danger {
    background: rgba(239,68,68,.10);
    border: 1px solid rgba(239,68,68,.25);
    border-radius: 10px;
    color: #dc2626;
    font-size: .8rem;
    padding: 10px 14px;
    margin-bottom: 16px;
    animation: shake .3s;
}
@keyframes shake {
    0%,100%{transform:translateX(0)} 25%{transform:translateX(-4px)} 75%{transform:translateX(4px)}
}
 
/* form fields */
.field-group { margin-bottom: 18px; }
.field-group label {
    display: block;
    font-size: .68rem; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--muted); margin-bottom: 7px;
}
.field-group input,
.field-group textarea {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 11px;
    padding: 10px 14px;
    font-family: 'Outfit', sans-serif;
    font-size: .88rem; color: var(--text);
    outline: none;
    transition: border-color .22s, box-shadow .22s, background .22s;
    resize: vertical;
}
.field-group input:focus,
.field-group textarea:focus {
    border-color: var(--green-glow);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
}
.field-group input::placeholder,
.field-group textarea::placeholder { color: rgba(90,122,104,.45); }
 
/* mode indicator badge */
.form-mode-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--green-pale); border: 1px solid var(--green-pale2);
    border-radius: 20px; padding: 3px 10px;
    font-size: .63rem; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--green-mid);
    margin-bottom: 16px;
}
.form-mode-badge.edit-mode {
    background: #fef9c3; border-color: #fde68a; color: #92660a;
}
.form-mode-badge::before {
    content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor;
}
 
.form-card-footer {
    padding: 16px 22px;
    border-top: 1px solid var(--border);
    display: flex; gap: 10px;
}
 
/* buttons */
.btn-save {
    flex: 1;
    height: 42px;
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright));
    border: none; border-radius: 11px;
    color: #fff; font-family: 'Outfit', sans-serif;
    font-size: .85rem; font-weight: 700;
    cursor: pointer;
    box-shadow: 0 3px 14px rgba(29,185,84,.28);
    transition: transform .18s, box-shadow .18s;
    display: flex; align-items: center; justify-content: center; gap: 7px;
}
.btn-save svg { width: 14px; height: 14px; stroke: #fff; fill: none; }
.btn-save:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(29,185,84,.4); }
 
.btn-cancel {
    height: 42px; padding: 0 18px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 11px;
    color: var(--muted); font-family: 'Outfit', sans-serif;
    font-size: .85rem; font-weight: 600;
    cursor: pointer;
    transition: background .18s, color .18s;
}
.btn-cancel:hover { background: #e8e8e8; color: var(--text); }
 
/* ══════════════════════════
   TABLE CARD
══════════════════════════ */
.table-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow);
}
 
.table-card-header {
    background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-mid) 100%);
    padding: 18px 24px;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.table-card-header-left {
    display: flex; align-items: center; gap: 10px;
}
.table-card-header-left svg {
    width: 18px; height: 18px; stroke: rgba(255,255,255,.7); fill: none;
}
.table-card-header h6 { font-size: .9rem; font-weight: 700; color: #fff; margin: 0; }
.table-card-header p  { font-size: .68rem; color: rgba(255,255,255,.5); margin: 2px 0 0; }
 
/* count pill */
.count-pill {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 20px; padding: 4px 12px;
    font-size: .7rem; font-weight: 700; color: #fff;
}
 
/* course table */
.course-table {
    width: 100%; border-collapse: collapse;
    font-size: .83rem;
}
.course-table thead tr {
    background: var(--green-pale);
    border-bottom: 2px solid var(--green-pale2);
}
.course-table thead th {
    padding: 12px 18px;
    font-size: .67rem; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--green-mid); white-space: nowrap;
}
.course-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
.course-table tbody tr:last-child { border-bottom: none; }
.course-table tbody tr:hover { background: #f7fdf9; }
.course-table tbody td {
    padding: 14px 18px;
    vertical-align: middle;
    color: var(--text);
}
 
/* row number */
.td-num {
    text-align: center; width: 48px;
    font-size: .75rem; font-weight: 700; color: var(--muted);
}
 
/* course name cell */
.course-cell { display: flex; align-items: center; gap: 13px; }
.course-icon {
    width: 40px; height: 40px; border-radius: 11px;
    background: linear-gradient(135deg, var(--green-pale), var(--green-pale2));
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; border: 1px solid var(--green-pale2);
}
.course-icon svg { width: 18px; height: 18px; stroke: var(--green-mid); fill: none; }
.course-info .cname {
    font-size: .85rem; font-weight: 700; color: var(--text);
}
.course-info .cdesc {
    font-size: .72rem; color: var(--muted); margin-top: 2px;
    max-width: 340px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
 
/* action buttons */
.td-actions { text-align: center; white-space: nowrap; }
.btn-edit, .btn-delete {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 13px; border: none; border-radius: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: .74rem; font-weight: 700;
    cursor: pointer; transition: transform .15s, box-shadow .15s;
    margin: 0 3px;
}
.btn-edit {
    background: var(--green-pale); color: var(--green-mid);
    border: 1px solid var(--green-pale2);
}
.btn-edit:hover {
    background: var(--green-mid); color: #fff;
    box-shadow: 0 3px 12px rgba(29,185,84,.3);
    transform: translateY(-1px);
}
.btn-delete {
    background: #fee2e2; color: var(--danger);
    border: 1px solid #fecaca;
}
.btn-delete:hover {
    background: var(--danger); color: #fff;
    box-shadow: 0 3px 12px rgba(239,68,68,.3);
    transform: translateY(-1px);
}
.btn-edit svg, .btn-delete svg {
    width: 13px; height: 13px; stroke: currentColor; fill: none;
}
 
/* empty state */
.empty-state {
    text-align: center; padding: 56px 20px;
}
.empty-state svg { width: 52px; height: 52px; stroke: #cde8d8; fill: none; margin-bottom: 14px; }
.empty-state h6 { font-size: .9rem; font-weight: 700; color: var(--muted); margin-bottom: 6px; }
.empty-state p  { font-size: .78rem; color: #aac; }
 
/* DataTables styling */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-family: 'Outfit', sans-serif;
    font-size: .78rem; color: var(--muted);
    padding: 14px 20px;
}
.dataTables_wrapper .dataTables_filter { text-align: right; }
.dataTables_wrapper .dataTables_filter input {
    background: var(--green-pale);
    border: 1px solid var(--green-pale2);
    border-radius: 8px; padding: 5px 12px;
    font-family: 'Outfit', sans-serif;
    font-size: .78rem; color: var(--text);
    outline: none; margin-left: 8px;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--green-glow);
    box-shadow: 0 0 0 2px rgba(34,197,94,.12);
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 8px !important; padding: 4px 10px !important;
    font-size: .75rem !important;
    border: 1px solid var(--border) !important;
    margin: 0 2px; color: var(--muted) !important;
    background: var(--white) !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: linear-gradient(135deg, var(--green-mid), var(--green-bright)) !important;
    border-color: transparent !important; color: #fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--green-pale) !important;
    border-color: var(--green-pale2) !important;
    color: var(--green-mid) !important;
}
.dataTables_wrapper .dataTables_length select {
    border: 1px solid var(--border); border-radius: 8px;
    padding: 4px 8px; font-family: 'Outfit', sans-serif;
    background: var(--white); color: var(--text);
    outline: none; margin: 0 6px;
}
</style>
 
<div class="courses-page">
 
    <!-- ══ PAGE HEADER ══ -->
    <div class="page-header">
        <div class="breadcrumb-strip">
            <span>Management</span>
            <i class="fa fa-chevron-right"></i>
            <span>Courses</span>
        </div>
        <h4>Course Management</h4>
        <p>Add, edit and manage academic courses</p>
    </div>
 
    <!-- ══ SPLIT GRID ══ -->
    <div class="courses-grid">
 
        <!-- ════ FORM CARD ════ -->
        <div>
            <form id="manage-course" autocomplete="off">
                <div class="form-card">
                    <div class="form-card-header">
                        <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <div>
                            <h6>Course Form</h6>
                            <p>Fill in the details below</p>
                        </div>
                    </div>
 
                    <div class="form-card-body">
                        <input type="hidden" name="id">
                        <div id="msg"></div>
 
                        <div id="form-mode-indicator" class="form-mode-badge" style="display:none"></div>
 
                        <div class="field-group">
                            <label>Course Name</label>
                            <input type="text" name="course" placeholder="e.g. Bachelor of IT">
                        </div>
                        <div class="field-group">
                            <label>Description</label>
                            <textarea name="description" rows="4" placeholder="Brief description of the course…"></textarea>
                        </div>
                    </div>
 
                    <div class="form-card-footer">
                        <button type="submit" class="btn-save">
                            <svg viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z"/></svg>
                            Save Course
                        </button>
                        <button type="reset" class="btn-cancel">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
 
        <!-- ════ TABLE CARD ════ -->
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-header-left">
                    <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                    <div>
                        <h6>Course List</h6>
                        <p>All registered academic courses</p>
                    </div>
                </div>
                <?php
                    $count = $conn->query("SELECT COUNT(*) as c FROM courses")->fetch_assoc()['c'];
                ?>
                <div class="count-pill"><?php echo $count; ?> Course<?php echo $count != 1 ? 's' : ''; ?></div>
            </div>
 
            <table class="course-table" id="course-table">
                <thead>
                    <tr>
                        <th style="text-align:center">#</th>
                        <th>Course</th>
                        <th style="text-align:center;width:180px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 1;
                        $courses = $conn->query("SELECT * FROM courses ORDER BY id ASC");
                        while($row = $courses->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="td-num"><?php echo $i++; ?></td>
                        <td>
                            <div class="course-cell">
                                <div class="course-icon">
                                    <svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-1.342m-7.48 0a49.9 49.9 0 0 1 7.481 0"/></svg>
                                </div>
                                <div class="course-info">
                                    <div class="cname"><?php echo ucwords($row['course']); ?></div>
                                    <div class="cdesc"><?php echo $row['description'] ?: '—'; ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="td-actions">
                            <button class="btn-edit edit_course" type="button"
                                data-id="<?php echo $row['id']; ?>"
                                data-course="<?php echo htmlspecialchars($row['course']); ?>"
                                data-description="<?php echo htmlspecialchars($row['description']); ?>">
                                <svg viewBox="0 0 24 24" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                Edit
                            </button>
                            <button class="btn-delete delete_course" type="button"
                                data-id="<?php echo $row['id']; ?>">
                                <svg viewBox="0 0 24 24" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                Delete
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
 
        </div><!-- /table-card -->
 
    </div><!-- /courses-grid -->
</div><!-- /courses-page -->
 
<script>
$(document).ready(function(){
    $('#course-table').dataTable({
        "order": [],
        "columnDefs": [{ "orderable": false, "targets": [2] }]
    });
});
 
// ── Form mode indicator ──
function setFormMode(mode){
    var badge = document.getElementById('form-mode-indicator');
    if(mode === 'edit'){
        badge.textContent = '✎  Editing Course';
        badge.className = 'form-mode-badge edit-mode';
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
        badge.className = 'form-mode-badge';
    }
}
 
// ── Reset ──
$('#manage-course').on('reset', function(){
    $('#msg').html('');
    $('input:hidden').val('');
    setFormMode('new');
});
 
// ── Save ──
$('#manage-course').submit(function(e){
    e.preventDefault();
    $('#msg').html('');
    start_load();
    $.ajax({
        url: 'ajax.php?action=save_course',
        data: new FormData($(this)[0]),
        cache: false, contentType: false, processData: false,
        method: 'POST', type: 'POST',
        success: function(resp){
            if(resp == 1){
                alert_toast("Course successfully saved", 'success');
                setTimeout(function(){ location.reload(); }, 1500);
            } else if(resp == 2){
                $('#msg').html('<div class="alert-danger" style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);border-radius:10px;color:#dc2626;font-size:.8rem;padding:10px 14px;margin-bottom:16px;">Course already exists.</div>');
                end_load();
            }
        }
    });
});
 
// ── Edit ──
$('.edit_course').click(function(){
    start_load();
    var form = $('#manage-course');
    form.get(0).reset();
    form.find("[name='id']").val($(this).attr('data-id'));
    form.find("[name='course']").val($(this).attr('data-course'));
    form.find("[name='description']").val($(this).attr('data-description'));
    setFormMode('edit');
    // smooth scroll to form on mobile
    document.querySelector('.form-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
    end_load();
});
 
// ── Delete ──
$('.delete_course').click(function(){
    _conf("Are you sure you want to delete this course?", "delete_course", [$(this).attr('data-id')]);
});
 
function delete_course($id){
    start_load();
    $.ajax({
        url: 'ajax.php?action=delete_course',
        method: 'POST',
        data: { id: $id },
        success: function(resp){
            if(resp == 1){
                alert_toast("Course successfully deleted", 'success');
                setTimeout(function(){ location.reload(); }, 1500);
            }
        }
    });
}
</script>
 