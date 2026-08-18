<?php  //echo date('F Y');die;  ?>
<style type="text/css">
  .borderwhite{border-top-color: #fff !important;}
  .box-header>.box-tools {display: none;}
  .sidebar-collapse #barChart{height: 100% !important;}
  .sidebar-collapse #lineChart{height: 100% !important;}
  span.info-box-text.cus_marg {
    /*margin-top: 13px;*/
     padding: 25px; 
     color:#fff;
}
 .modern-dashboard{font-family:"Inter","Segoe UI",Arial,sans-serif;color:#162033;margin:0 0 22px 0;}
 .modern-dashboard *{letter-spacing:0;}
 .md-hero{background:#f5f8fc;border:1px solid #dfe7f2;border-radius:8px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;gap:14px;}
 .md-brand{display:flex;align-items:center;gap:12px;min-width:0;}
 .md-logo{width:50px;height:50px;border-radius:8px;background:#fff;border:1px solid #dce5ef;display:flex;align-items:center;justify-content:center;overflow:hidden;color:#0d6efd;font-weight:800;font-size:22px;flex:0 0 50px;}
 .md-logo img{width:100%;height:100%;object-fit:contain;}
 .md-school{font-size:24px;font-weight:800;line-height:1.15;color:#101827;margin:0;white-space:normal;}
 .md-subtitle{font-size:12px;font-weight:700;color:#6a778b;text-transform:uppercase;margin-top:3px;}
 .md-session-pill{background:#101827;color:#fff;border-radius:7px;padding:9px 12px;font-weight:800;text-align:center;min-width:115px;}
 .md-session-pill small{display:block;font-size:10px;color:#b7c4d6;text-transform:uppercase;}
 .md-stat-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:14px;}
 .md-stat-card{background:#fff;border:1px solid #e2e9f3;border-left:4px solid #0ea5e9;border-radius:6px;box-shadow:0 1px 2px rgba(16,24,39,.05);display:flex;min-height:82px;overflow:hidden;}
 .md-stat-card.is-clickable{cursor:pointer;transition:transform .16s ease,box-shadow .16s ease;}
 .md-stat-card.is-clickable:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(16,24,39,.12);}
 .md-stat-card.orange{border-left-color:#f97316}.md-stat-card.green{border-left-color:#16a34a}.md-stat-card.red{border-left-color:#ef4444}
 .md-stat-icon{width:72px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px;background:#0ea5e9;}
 .md-stat-card.orange .md-stat-icon{background:#f97316}.md-stat-card.green .md-stat-icon{background:#16a34a}.md-stat-card.red .md-stat-icon{background:#ef4444}
 .md-stat-body{padding:11px 13px;min-width:0;}
 .md-label{font-size:11px;font-weight:800;text-transform:uppercase;color:#69768a;}
 .md-value{font-size:24px;font-weight:900;color:#111827;line-height:1.1;margin-top:3px;}
 .md-note{font-size:11px;color:#7a8699;margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
 .md-panel{background:#fff;border:1px solid #e2e9f3;border-radius:7px;box-shadow:0 1px 3px rgba(16,24,39,.06);margin-bottom:14px;overflow:hidden;}
 .md-panel-head{height:42px;padding:0 14px;border-top:3px solid #0ea5e9;border-bottom:1px solid #e8eef6;display:flex;align-items:center;justify-content:space-between;}
 .md-panel-title{font-size:16px;font-weight:800;color:#172033;margin:0;}
 .md-panel-actions{color:#94a3b8;font-size:13px;}
 .md-panel-body{padding:14px;}
 .md-collection{display:flex;align-items:center;gap:16px;background:#f8fafc;border:1px solid #e7edf5;border-radius:7px;padding:12px;margin-bottom:12px;}
 .md-rupee{width:76px;height:76px;border-radius:6px;background:#079669;color:#fff;display:flex;align-items:center;justify-content:center;font-size:44px;font-weight:900;flex:0 0 76px;}
 .md-collect-lines{flex:1;}
 .md-collect-row{display:flex;justify-content:space-between;align-items:center;font-weight:800;margin:4px 0;color:#1d2737;}
 .md-collect-row span:last-child{color:#0a8f47;}
 .md-collect-row.total span{color:#dc2626;font-size:17px;}
 .md-quick-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;}
 .md-quick{min-height:67px;border-radius:6px;color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;font-weight:800;text-decoration:none!important;box-shadow:inset 0 -18px rgba(0,0,0,.08);}
 .md-quick i{font-size:22px;margin-bottom:5px}.md-quick span{font-size:12px;line-height:1.15;}
 .md-blue{background:#2d9cdb}.md-green{background:#05a66b}.md-orange{background:#f59e0b}.md-red{background:#ef553b}.md-teal{background:#0891b2}
 .md-donut-wrap{display:flex;align-items:center;justify-content:center;gap:20px;min-height:250px;}
 .md-donut{width:216px;height:216px;position:relative;flex:0 0 216px;}
 .md-donut svg{width:216px;height:216px;transform:rotate(-90deg);}
 .md-donut-segment{fill:none;stroke-width:28;cursor:pointer;transition:stroke-width .16s ease,opacity .16s ease;opacity:.95;}
 .md-donut-segment:hover{stroke-width:34;opacity:1;}
 .md-donut-hole{position:absolute;inset:48px;background:#fff;border-radius:50%;box-shadow:inset 0 0 0 3px #f0f4f9;}
 .md-donut-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:1;text-align:center;}
 .md-donut-center strong{font-size:28px;line-height:1;color:#111827}.md-donut-center span{font-size:18px;color:#111827;margin-top:6px;}
 .md-mini-list{flex:1;min-width:160px;max-height:230px;overflow:auto;padding-right:4px;}
 .md-mini-row{display:flex;justify-content:space-between;border-bottom:1px solid #edf2f7;padding:6px 0;font-size:12px;color:#4b5870;}
 .md-mini-row:hover span,.md-mini-row:hover b{color:#0ea5e9;}
 .md-mini-row b{color:#111827;}
 .md-half-ring{height:150px;position:relative;display:flex;align-items:flex-end;justify-content:center;overflow:hidden;}
 .md-half-ring:before{content:"";width:210px;height:210px;border-radius:50%;background:conic-gradient(from 270deg,#2d9cdb 0 225deg,#e5edf6 225deg 360deg);position:absolute;bottom:-105px;}
 .md-half-ring.pink:before{background:conic-gradient(from 270deg,#f43f74 0 255deg,#e5edf6 255deg 360deg);}
 .md-half-ring.purple:before{background:conic-gradient(from 270deg,#7048e8 0 245deg,#facc15 245deg 310deg,#e5edf6 310deg 360deg);}
 .md-half-ring:after{content:"";width:122px;height:122px;border-radius:50%;background:#fff;position:absolute;bottom:-61px;box-shadow:inset 0 0 0 3px #f3f6fb;}
 .md-ring-label{position:relative;z-index:1;text-align:center;margin-bottom:14px;}
 .md-ring-label strong{font-size:26px;display:block;color:#111827}.md-ring-label span{font-size:18px;color:#111827;}
 .md-box-footer{font-size:12px;color:#718096;border-top:1px solid #edf2f7;padding-top:8px;margin-top:8px;}
 .birthday-table-wrap{max-height:360px;overflow:auto;}
 .birthday-table-wrap table{margin-bottom:0;}
 @media(max-width:991px){.md-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr));}.md-quick-grid{grid-template-columns:repeat(2,minmax(0,1fr));}.md-hero{align-items:flex-start;}.md-school{font-size:20px;}}
 @media(max-width:560px){.md-stat-grid{grid-template-columns:1fr;}.md-hero{display:block;}.md-session-pill{margin-top:10px;}.md-donut-wrap{display:block;text-align:center;}.md-mini-list{max-width:none;margin-top:10px;}.md-collection{align-items:flex-start;}.md-rupee{width:58px;height:58px;font-size:34px;flex-basis:58px;}}
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content">
       <div class="col-md-12">
                      
            <?php if($mysqlVersion && $sqlMode && strpos($sqlMode->mode,'ONLY_FULL_GROUP_BY') !== FALSE){ ?>
              <div class="alert alert-danger">
                may not work properly because ONLY_FULL_GROUP_BY is enabled, consult with your hosting provider to disable ONLY_FULL_GROUP_BY in sql_mode configuration.
              </div>
              <?php } ?>

                <?php
                foreach ($notifications as $notice_key => $notice_value) {
                    ?>

                    <div class="dashalert alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="alertclose close close_notice" data-dismiss="alert" aria-label="Close" data-noticeid="<?php echo $notice_value->id; ?>"><span aria-hidden="true">&times;</span></button>

                        <a href="<?php echo site_url('admin/notification') ?>"><?php echo $notice_value->title; ?></a>
                    </div>

                    <?php
                }
                ?>

            </div>

<?php
$md = isset($modern_dashboard) ? $modern_dashboard : array();
$school_name = !empty($md['school_name']) ? $md['school_name'] : 'School Dashboard';
$school_logo = !empty($md['school_logo']) ? base_url('uploads/school_content/logo/' . $md['school_logo']) : '';
$session_name = !empty($md['session_name']) ? $md['session_name'] : '';
$today_collection = isset($md['today_collection']) ? $md['today_collection'] : array('cash' => 0, 'online' => 0, 'upi' => 0, 'other' => 0, 'total' => 0);
$class_rows = isset($md['class_rows']) ? $md['class_rows'] : array();
$birthday_students = isset($md['birthday_students']) ? $md['birthday_students'] : array();
$gender_rows = isset($md['gender_rows']) ? $md['gender_rows'] : array();
$religion_rows = isset($md['religion_rows']) ? $md['religion_rows'] : array();
$category_rows = isset($md['category_rows']) ? $md['category_rows'] : array();
$boys = 0;
$girls = 0;
foreach ($gender_rows as $g_row) {
    if (strtolower($g_row['label']) == 'male') {
        $boys = (int) $g_row['total'];
    } elseif (strtolower($g_row['label']) == 'female') {
        $girls = (int) $g_row['total'];
    }
}
$top_class = !empty($class_rows) ? $class_rows[0] : array('label' => 'Class', 'total' => 0);
$top_religion = !empty($religion_rows) ? $religion_rows[0] : array('label' => 'Religion', 'total' => 0);
$top_category = !empty($category_rows) ? $category_rows[0] : array('label' => 'Category', 'total' => 0);
$class_total = 0;
foreach ($class_rows as $row) {
    $class_total += (int) $row['total'];
}
$class_colors = array('#ffe24a', '#c026d3', '#22c55e', '#20a8db', '#f97316', '#14b8a6', '#6366f1', '#ef4444', '#84cc16', '#06b6d4', '#f59e0b', '#a855f7', '#10b981', '#e11d48', '#64748b');
$donut_radius = 86;
$donut_circumference = 2 * pi() * $donut_radius;
$donut_offset = 0;
?>
<div class="modern-dashboard">
    <div class="md-hero">
        <div class="md-brand">
            <div class="md-logo">
                <?php if (!empty($school_logo)) { ?>
                    <img src="<?php echo $school_logo; ?>" alt="<?php echo html_escape($school_name); ?>">
                <?php } else { ?>
                    <?php echo strtoupper(substr($school_name, 0, 1)); ?>
                <?php } ?>
            </div>
            <div>
                <h1 class="md-school"><?php echo html_escape($school_name); ?></h1>
                <div class="md-subtitle">Dynamic School ERP Dashboard</div>
            </div>
        </div>
        <div class="md-session-pill">
            <small>Session</small>
            <?php echo html_escape($session_name); ?>
        </div>
    </div>

    <div class="md-stat-grid">
        <div class="md-stat-card">
            <div class="md-stat-icon"><i class="fa fa-cog"></i></div>
            <div class="md-stat-body">
                <div class="md-label">Current Session</div>
                <div class="md-value"><?php echo html_escape($session_name); ?></div>
                <div class="md-note">Active academic year</div>
            </div>
        </div>
        <div class="md-stat-card red is-clickable" data-toggle="modal" data-target="#birthdayStudentsModal" title="Click to view today's birthday students">
            <div class="md-stat-icon"><i class="fa fa-birthday-cake"></i></div>
            <div class="md-stat-body">
                <div class="md-label">Today's Birthday</div>
                <div class="md-value"><?php echo (int) $md['today_birthdays']; ?></div>
                <div class="md-note"><?php echo date('d M Y'); ?></div>
            </div>
        </div>
        <div class="md-stat-card orange">
            <div class="md-stat-icon"><i class="fa fa-comments-o"></i></div>
            <div class="md-stat-body">
                <div class="md-label">Admission Enquiry</div>
                <div class="md-value"><?php echo (int) $md['admission_enquiry']; ?></div>
                <div class="md-note">This month enquiry flow</div>
            </div>
        </div>
        <div class="md-stat-card green">
            <div class="md-stat-icon"><i class="fa fa-users"></i></div>
            <div class="md-stat-body">
                <div class="md-label">Total Students</div>
                <div class="md-value"><?php echo (int) $md['total_students']; ?></div>
                <div class="md-note">Current session strength</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="md-panel">
                <div class="md-panel-head">
                    <h3 class="md-panel-title">Today's Collection</h3>
                    <span class="md-panel-actions"><i class="fa fa-minus"></i> &nbsp; <i class="fa fa-times"></i></span>
                </div>
                <div class="md-panel-body">
                    <div class="md-collection">
                        <div class="md-rupee">₹</div>
                        <div class="md-collect-lines">
                            <div class="md-collect-row"><span>Cash</span><span>₹ <?php echo number_format($today_collection['cash'], 2); ?></span></div>
                            <div class="md-collect-row"><span>QR/UPI</span><span>₹ <?php echo number_format($today_collection['upi'], 2); ?></span></div>
                            <div class="md-collect-row"><span>Online / Bank</span><span>₹ <?php echo number_format($today_collection['online'] + $today_collection['other'], 2); ?></span></div>
                            <div class="md-collect-row total"><span>Total Collection</span><span>₹ <?php echo number_format($today_collection['total'], 2); ?></span></div>
                        </div>
                    </div>
                    <div class="md-quick-grid">
                        <a class="md-quick md-blue" href="<?php echo site_url('student/create'); ?>"><i class="fa fa-user-plus"></i><span>New Admission</span></a>
                        <a class="md-quick md-green" href="<?php echo site_url('studentfee'); ?>"><i class="fa fa-inr"></i><span>Fee By ID</span></a>
                        <a class="md-quick md-green" href="<?php echo site_url('studentfee/collection_report'); ?>"><i class="fa fa-search"></i><span>Fee Search</span></a>
                        <a class="md-quick md-orange" href="<?php echo site_url('student/search'); ?>"><i class="fa fa-users"></i><span>Student List</span></a>
                        <a class="md-quick md-teal" href="<?php echo site_url('student/studentreport'); ?>"><i class="fa fa-id-card-o"></i><span>Student Detail</span></a>
                        <a class="md-quick md-red" href="<?php echo site_url('studentfee/searchpayment'); ?>"><i class="fa fa-book"></i><span>Fee Receipt Book</span></a>
                        <a class="md-quick md-green" href="<?php echo site_url('studentfee/feesearch'); ?>"><i class="fa fa-list-alt"></i><span>Fee Pending Report</span></a>
                        <a class="md-quick md-red" href="<?php echo site_url('studentfee/collection_report'); ?>"><i class="fa fa-file-text-o"></i><span>Fee Payment Report</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="md-panel">
                <div class="md-panel-head" style="border-top-color:#ef553b;">
                    <h3 class="md-panel-title" style="color:#ef553b;">Total Student : <?php echo (int) $md['total_students']; ?></h3>
                    <span class="md-panel-actions"><i class="fa fa-minus"></i> &nbsp; <i class="fa fa-times"></i></span>
                </div>
                <div class="md-panel-body">
                    <div class="md-donut-wrap">
                        <div class="md-donut">
                            <svg viewBox="0 0 216 216" aria-label="Class wise student distribution">
                                <?php if ($class_total > 0) { ?>
                                    <?php foreach ($class_rows as $idx => $row) {
                                        $segment = ((int) $row['total'] / $class_total) * $donut_circumference;
                                        $gap = count($class_rows) > 1 ? 2 : 0;
                                        $dash = max(0, $segment - $gap);
                                        $color = $class_colors[$idx % count($class_colors)];
                                        ?>
                                        <circle class="md-donut-segment" cx="108" cy="108" r="<?php echo $donut_radius; ?>"
                                            stroke="<?php echo $color; ?>"
                                            stroke-dasharray="<?php echo $dash; ?> <?php echo $donut_circumference - $dash; ?>"
                                            stroke-dashoffset="<?php echo -$donut_offset; ?>"
                                            data-label="<?php echo html_escape($row['label']); ?>"
                                            data-count="<?php echo (int) $row['total']; ?>">
                                            <title><?php echo html_escape($row['label']); ?> : <?php echo (int) $row['total']; ?></title>
                                        </circle>
                                        <?php $donut_offset += $segment; ?>
                                    <?php } ?>
                                <?php } else { ?>
                                    <circle class="md-donut-segment" cx="108" cy="108" r="<?php echo $donut_radius; ?>" stroke="#e5edf6" stroke-dasharray="<?php echo $donut_circumference; ?> 0"></circle>
                                <?php } ?>
                            </svg>
                            <div class="md-donut-hole"></div>
                            <div class="md-donut-center">
                                <strong id="classDonutLabel"><?php echo html_escape($top_class['label']); ?></strong>
                                <span id="classDonutCount"><?php echo (int) $top_class['total']; ?></span>
                            </div>
                        </div>
                        <div class="md-mini-list">
                            <?php foreach ($class_rows as $row) { ?>
                                <div class="md-mini-row class-donut-row" data-label="<?php echo html_escape($row['label']); ?>" data-count="<?php echo (int) $row['total']; ?>"><span><?php echo html_escape($row['label']); ?></span><b><?php echo (int) $row['total']; ?></b></div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="md-panel">
                <div class="md-panel-head" style="border-top-color:#2d9cdb;">
                    <h3 class="md-panel-title" style="color:#0f4aa6;">Boys : <?php echo $boys; ?> / Girls <?php echo $girls; ?></h3>
                    <span class="md-panel-actions"><i class="fa fa-minus"></i> &nbsp; <i class="fa fa-times"></i></span>
                </div>
                <div class="md-panel-body">
                    <div class="md-half-ring"><div class="md-ring-label"><strong>Boys</strong><span><?php echo $boys; ?></span></div></div>
                    <div class="md-box-footer">Gender wise current session snapshot</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="md-panel">
                <div class="md-panel-head" style="border-top-color:#f43f74;">
                    <h3 class="md-panel-title" style="color:#e11d48;">Religion Data</h3>
                    <span class="md-panel-actions"><i class="fa fa-minus"></i> &nbsp; <i class="fa fa-times"></i></span>
                </div>
                <div class="md-panel-body">
                    <div class="md-half-ring pink"><div class="md-ring-label"><strong><?php echo html_escape($top_religion['label']); ?></strong><span><?php echo (int) $top_religion['total']; ?></span></div></div>
                    <div class="md-box-footer">Top religion by student strength</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="md-panel">
                <div class="md-panel-head" style="border-top-color:#7048e8;">
                    <h3 class="md-panel-title" style="color:#6d28d9;">Category Details</h3>
                    <span class="md-panel-actions"><i class="fa fa-minus"></i> &nbsp; <i class="fa fa-times"></i></span>
                </div>
                <div class="md-panel-body">
                    <div class="md-half-ring purple"><div class="md-ring-label"><strong><?php echo html_escape($top_category['label']); ?></strong><span><?php echo (int) $top_category['total']; ?></span></div></div>
                    <div class="md-box-footer">Top category in current session</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="birthdayStudentsModal" tabindex="-1" role="dialog" aria-labelledby="birthdayStudentsTitle">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="birthdayStudentsTitle">Today's Birthday Students - <?php echo date('d M Y'); ?></h4>
            </div>
            <div class="modal-body">
                <?php if (!empty($birthday_students)) { ?>
                    <div class="birthday-table-wrap">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Admission No</th>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Father Name</th>
                                    <th>Mobile</th>
                                    <th>DOB</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($birthday_students as $student) { ?>
                                    <tr>
                                        <td><?php echo html_escape($student['admission_no']); ?></td>
                                        <td><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></td>
                                        <td><?php echo html_escape($student['class'] . ' (' . $student['section'] . ')'); ?></td>
                                        <td><?php echo html_escape($student['father_name']); ?></td>
                                        <td><?php echo html_escape($student['mobileno']); ?></td>
                                        <td><?php echo !empty($student['dob']) ? date('d-m-Y', strtotime($student['dob'])) : ''; ?></td>
                                        <td><a class="btn btn-xs btn-primary" href="<?php echo site_url('student/view/' . $student['id']); ?>">View</a></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-info">Aaj kisi student ka birthday record nahi mila.</div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

           

<?php if (false) { ?>
<!-- SECTION 1 -->
      <div class="row">  
      <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Daily Work</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>  
   <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <?php 
                    if($this->module_lib->hasActive('front_office')){
                    if ($this->rbac->hasPrivilege('front_office', 'can_view')) { ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo site_url('admin/adminnew/front_office') ?>">
                                    <span class="info-box-icon bg-green"><i class="fa fa-money"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('front_office'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php }} 
                      if ($this->module_lib->hasActive('student_attendance')) {
                    if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) {
                    ?>
                    <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo site_url('admin/subjectattendence') ?>">
                                    <span class="info-box-icon bg-red"><i class="fa fa-calendar-check-o ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('attendance'); ?></span>
                                  
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php 
                  }}
                     if($this->module_lib->hasActive('communicate')){
                   ?>
     <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-aqua">
                                <a href="<?php echo site_url('admin/adminnew/communicate') ?>">
                                    <span class="info-box-icon bg-aqua"><i class="fa fa-bullhorn ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('communicate'); ?></span>
                                       
                                    </div>
                                </a>
                            </div>
                        </div>


                       
                    <?php } 

                     if ($this->module_lib->hasActive('download_center')){ ?>

<div class="col-md-3 col-sm-6">
                            <div class="info-box bg-yellow">
                                <a href="<?php echo site_url('admin/adminnew/download_center') ?>">
                                    <span class="info-box-icon bg-yellow"><i class="fa fa-download ftlayer "></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('download_center') ; ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                                        <?php 
                    if($this->module_lib->hasActive('homework')){
                    if ($this->rbac->hasPrivilege('homework', 'can_view')) { ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-blue">
                                <a href="<?php echo base_url(); ?>homework">
                                    <span class="info-box-icon bg-blue"><i class="fa fa-flask ftlayer "></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('homework'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php }} ?>
                </div>   
           
         
                    

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <?php } ?>
          </div><!--./row-->
            
        </div><!--./row-->
     

          <!-- SECTION 1 END -->
<!-- SECTION 2 -->
      <div class="row">  
      <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Important Link</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>  
   <div class="row">

            <div class="col-md-12">
                <div class="row">
                <?php  if ($this->module_lib->hasActive('student_information')) { ?>
                     <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo site_url('admin/adminnew/student_informations') ?>">
                                    <span class="info-box-icon bg-green"><i class="fa fa-user-plus ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('student_information'); ?></span>
                                  
                                    </div>
                                </a>
                            </div>
                        </div>
                      <?php } if ($this->module_lib->hasActive('human_resource')) {?>
                           <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo site_url('admin/adminnew/human_resources') ?>">
                                    <span class="info-box-icon bg-red"><i class="fa fa-sitemap ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('human_resource'); ?></span>
                                  
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php 
                  }
                    
                     ?>
         
                </div>   
           
         
                    

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <?php } ?>
          </div><!--./row-->
            
        </div><!--./row-->
     

          <!-- SECTION 2 END -->
          <!-- SECTION 3 -->
      <div class="row"> 
            <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Account</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>     
   <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <?php 
                    if($this->module_lib->hasActive('fees_collection')){
                    if ($this->rbac->hasPrivilege('Monthly fees_collection_widget', 'can_view')) { ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo site_url('studentfee') ?>">
                                    <span class="info-box-icon bg-green"><i class="fa fa-money ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('fees_collection'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php }} 
                    if($this->module_lib->hasActive('expense')){
                    if ($this->rbac->hasPrivilege('expense', 'can_view')) { ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo base_url(); ?>admin/expense">
                                    <span class="info-box-icon bg-red"><i class="fa fa-money ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('expenses'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php }} 
                   if ($this->module_lib->hasActive('income')) {

                     if ($this->rbac->hasPrivilege('income', 'can_view')) { ?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-aqua">
                                <a href="<?php echo base_url(); ?>admin/income">
                                    <span class="info-box-icon bg-aqua"><i class="fa fa-usd ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('income'); ?></span>
                                       
                                    </div>
                                </a>
                            </div>
                        </div>
                  <?php } }?>
                  
                </div>   
           
         
                    

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <?php } ?>
          </div><!--./row-->
            
        </div><!--./row-->
     

          <!-- SECTION 3 END -->
               <!-- SECTION 4 -->
      <div class="row">  
                  <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Academics</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>       
   <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <?php 
                    if($this->module_lib->hasActive('examination')){
                     ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo site_url('admin/adminnew/examations') ?>">
                                    <span class="info-box-icon bg-green"><i class="fa fa-map-o ftlayer "></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('examinations'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                               <?php
                         if ($this->module_lib->hasActive('online_examination')) { ?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo site_url('admin/adminnew/online_examations') ?>">
                                    <span class="info-box-icon bg-red"><i class="fa fa-rss ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('online')."  ".$this->lang->line('examinations') ; ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                    <?php 
                     if($this->module_lib->hasActive('academics')){
                    ?>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-aqua">
                                <a href="<?php echo site_url('admin/adminnew/academics') ?>">
                                    <span class="info-box-icon bg-aqua"><i class="fa fa-mortar-board ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('academics'); ?></span>
                                  
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } 

                     if ($this->module_lib->hasActive('certificate')) {?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-yellow">
                                <a href="<?php echo site_url('admin/adminnew/certificates') ?>">
                                    <span class="info-box-icon bg-yellow"><i class="fa fa-newspaper-o ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('certificate'); ?></span>
                                       
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                   
                </div>   
           
         
                    

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <?php } ?>
          </div><!--./row-->
            
        </div><!--./row-->
     

          <!-- SECTION 4 END -->
               <!-- SECTION 5 -->
      <div class="row">   
                  <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Other Services</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>      
   <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <?php 
                    if($this->module_lib->hasActive('transport')){
                    ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo site_url('admin/adminnew/transport') ?>">
                                    <span class="info-box-icon bg-green"><i class="fa fa-bus ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('transport'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                    <?php 
                     if($this->module_lib->hasActive('hostel')){
                   ?>

                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo site_url('admin/adminnew/hostel') ?>">
                                    <span class="info-box-icon bg-red"><i class="fa fa-building-o ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('hostel'); ?></span>
                                  
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } 

                    if($this->module_lib->hasActive('inventory')){ ?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-aqua">
                                <a href="<?php echo site_url('admin/adminnew/inventory') ?>">
                                    <span class="info-box-icon bg-aqua"><i class="fa fa-object-group ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('inventory'); ?></span>
                                       
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                    <?php
                         if($this->module_lib->hasActive('library')){?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-yellow">
                                <a href="<?php echo site_url('admin/adminnew/library') ?>">
                                    <span class="info-box-icon bg-yellow"><i class="fa fa-book ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('library') ; ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                                        <?php
                         if ($this->module_lib->hasActive('reports')){ ?>


                        <div class="col-md-3 col-sm-6">
                            <div class="info-box bg-blue">
                                <a href="<?php echo site_url('admin/adminnew/report') ?>">
                                    <span class="info-box-icon bg-blue"><i class="fa fa-line-chart ftlayer "></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('report') ; ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>   
           
         
                    

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <?php } ?>
          </div><!--./row-->
            
        </div><!--./row-->
     

          <!-- SECTION 5 END -->

           
      <div class="row">  
       <?php 
                    if($this->module_lib->hasActive('system_settings')){
                     ?>  
               <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">System Settings</h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div>     
                  <?php } ?>
<div class="row">

            <div class="col-lg-9 col-md-9 col-sm-12 col80">
                <div class="row">
                    <?php 
                    if($this->module_lib->hasActive('system_settings')){
                     ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="info-box bg-green">
                                <a href="<?php echo base_url(); ?>schsettings">
                                    <span class="info-box-icon bg-green"><i class="fa fa-gears ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('general_settings'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                   <div class="col-md-4 col-sm-6">
                            <div class="info-box bg-red">
                                <a href="<?php echo base_url(); ?>smsconfig">
                                    <span class="info-box-icon bg-red"><i class="fa fa-gears ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('sms_setting'); ?></span>
                                        
                                    </div>
                                </a>
                            </div>
                        </div>
                 <div class="col-md-4 col-sm-6">
                            <div class="info-box bg-aqua">
                                <a href="<?php echo base_url(); ?>admin/customfield">
                                    <span class="info-box-icon bg-aqua"><i class="fa fa-gears ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('custom')." ".$this->lang->line('fields'); ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                                 <div class="col-md-4 col-sm-6">
                            <div class="info-box bg-blue">
                                <a href="<?php echo base_url(); ?>admin/frontcms">
                                    <span class="info-box-icon bg-blue"><i class="fa fa-empire ftlayer"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text cus_marg"><?php echo $this->lang->line('front_cms_setting'); ?></span>
                                      
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>   
           
         
                         <?php
                        if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_view')) {
                            $div_rol = 3;
                            ?>
                            <div class="box box-primary borderwhite">
                                <div class="box-body">
                                    <!-- THE CALENDAR -->
                                    <div id="calendar"></div>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            <!-- /. box -->
                        <?php } ?> 

            </div><!--./col-lg-9-->
            <?php if ($this->rbac->hasPrivilege('staff_role_count_widget', 'can_view')) {
              // print_r($roles);
                ?>

            <div class="col-lg-3 col-md-3 col-sm-12 col20">
              
                    <?php foreach ($roles as $key => $value) {
                        ?>
                        <div class="info-box">
                            <a href="#">
                                <span class="info-box-icon bg-yellow"><i class="fa fa-user-secret"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text"><?php echo $key; ?></span>
                                    <span class="info-box-number"><?php echo $value; ?></span>
                                </div>
                            </a>
                        </div>     
                <?php } ?>
               
                
              
            </div><!--./col-lg-3-->
            <?php } ?>
          </div><!--./row-->
            
       

           
                    
           
         

        </div><!--./row-->
<?php } ?>

</section>
</div>
<div id="newEventModal" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo "Add New Event"; ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form"  id="addevent_form" method="post" enctype="multipart/form-data" action="">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('title'); ?></label>
                            <input class="form-control" name="title" id="input-field"> 
                            <span class="text-danger"><?php echo form_error('title'); ?></span>

                        </div>

                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('description'); ?></label>
                            <textarea name="description" class="form-control" id="desc-field"></textarea></div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('date'); ?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="event_dates" class="form-control pull-right" id="date-field">
                            </div>
                              <!-- <input class="form-control" type="text" autocomplete="off"  name="event_dates" id="date-field"> --></div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('color'); ?></label>
                            <input type="hidden" name="eventcolor" autocomplete="off" id="eventcolor" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <?php //print_r($event_colors)  ?>

                            <?php
                            $i = 0;
                            $colors = '';
                            foreach ($event_colors as $color) {
                                $color_selected_class = 'cpicker-small';
                                if ($i == 0) {
                                    $color_selected_class = 'cpicker-big';
                                }
                                $colors .= "<div class='calendar-cpicker cpicker " . $color_selected_class . "' data-color='" . $color . "' style='background:" . $color . ";border:1px solid " . $color . "; border-radius:100px'></div>";
                                //   echo $colors ;
                                $i++;
                            }
                            echo '<div class="cpicker-wrapper">';
                            echo $colors;
                            echo '</div>';
                            ?>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event'); ?> <?php echo $this->lang->line('type'); ?></label>
                            <br/>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="public" id="public"><?php echo $this->lang->line('public'); ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="private" checked id="private"><?php echo $this->lang->line('private'); ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="sameforall" id="public"><?php echo $this->lang->line('all'); ?> <?php echo $role ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="event_type" value="protected" id="public"><?php echo $this->lang->line('protected'); ?>
                            </label> </div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <input type="submit" class="btn btn-primary submit_addevent pull-right" value="<?php echo $this->lang->line('save'); ?>"></div> </form>
                </div>

            </div>
        </div>
    </div>
</div>  
<div id="viewEventModal" class="modal fade " role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo "View Event"; ?></h4>
            </div>
            <div class="modal-body">

                <div class="row">
                    <form role="form"   method="post" id="updateevent_form"  enctype="multipart/form-data" action="" >
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('title') ?></label>
                            <input class="form-control" name="title" placeholder="Event Title" id="event_title"> 
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('description') ?></label>
                            <textarea name="description" class="form-control" placeholder="Event Description" id="event_desc"></textarea></div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('date') ?></label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" autocomplete="off" name="eventdates" class="form-control pull-right" id="eventdates">
                            </div>
                              <!-- <input class="form-control" type="text" autocomplete="off" name="eventdates" placeholder="Event Dates" id="eventdates"> --></div>
                        <input type="hidden" name="eventid" id="eventid">
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('color') ?></label>
                            <input type="hidden" name="eventcolor" autocomplete="off" placeholder="Event Color" id="event_color" class="form-control">
                        </div>
                        <div class="form-group col-md-12">
                            <?php //print_r($event_colors)  ?>

                            <?php
                            $i = 0;
                            $colors = '';
                            foreach ($event_colors as $color) {
                                $colorid = trim($color, "#");
                                // print_r($colorid);
                                $color_selected_class = 'cpicker-small';
                                if ($i == 0) {
                                    $color_selected_class = 'cpicker-big';
                                }
                                $colors .= "<div id=" . $colorid . " class='calendar-cpicker cpicker " . $color_selected_class . "' data-color='" . $color . "' style='background:" . $color . ";border:1px solid " . $color . "; border-radius:100px'></div>";
                                //   echo $colors ;
                                $i++;
                            }
                            echo '<div class="cpicker-wrapper selectevent">';
                            echo $colors;
                            echo '</div>';
                            ?>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="exampleInputEmail1"><?php echo $this->lang->line('event') ?><?php echo $this->lang->line('type') ?></label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="public" id="public"><?php echo $this->lang->line('public') ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="private" id="private"><?php echo $this->lang->line('private') ?> 
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="sameforall" id="public"><?php echo $this->lang->line('all') ?> <?php echo $role ?>
                            </label>
                            <label class="radio-inline">

                                <input type="radio" name="eventtype" value="protected" id="public"><?php echo $this->lang->line('protected') ?> 
                            </label>
                        </div>

                        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-11">

                            <input type="submit" class="btn btn-primary submit_update pull-right" value="<?php echo $this->lang->line('save'); ?>">
                        </div>
                        <div class="col-xs-1 col-sm-1 col-md-1 col-lg-1">
                            <?php if ($this->rbac->hasPrivilege('calendar_to_do_list', 'can_delete')) { ?>
                                <input type="button" id="delete_event" class="btn btn-primary submit_delete pull-right" value="<?php echo $this->lang->line('delete'); ?>">
<?php } ?>
                        </div>       
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>  
<style>
  canvas {
    -moz-user-select: none;
    -webkit-user-select: none;
    -ms-user-select: none;
  }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<!-- <script src="<?php echo base_url() ?>backend/js/Chart.min.js"></script>
<script src="<?php echo base_url() ?>backend/js/utils.js"></script> -->
<script type="text/javascript">
 
new Chart(document.getElementById("doughnut-chart"), {
    type: 'doughnut',
    data: {
      labels: [<?php foreach($incomegraph as $value){ ?>"<?php echo $value['income_category'];?>", <?php } ?> ],
      datasets: [
        {
          label: "Income",
          backgroundColor: [<?php $s=1; foreach($incomegraph as $value){ ?>"<?php echo incomegraphColors($s++);?>", <?php if($s==8){ $s=1; }} ?> ],
          data: [<?php $s=1; foreach($incomegraph as $value){ ?><?php echo $value['total'];?>, <?php } ?>]
        }
      ]
    },
     options: {
                responsive: true,
                circumference: Math.PI,
                rotation: -Math.PI,
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
});

new Chart(document.getElementById("doughnut-chart1"), {
    type: 'doughnut',
    data: {
      labels: [<?php foreach($expensegraph as $value){ ?>"<?php echo $value['exp_category'];?>", <?php } ?>],
      datasets: [
        {
          label: "Population (millions)",
          backgroundColor: [<?php $ss=1;foreach($expensegraph as $value){ ?>"<?php echo expensegraphColors($ss++); ?>", <?php if($ss==8){ $ss=1; }} ?>],
          data: [<?php foreach($expensegraph as $value){ ?><?php echo $value['total'];?>, <?php } ?>]
        }
      ]
    },
   options: {
                responsive: true,
                circumference: Math.PI,
                rotation: -Math.PI,
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                   
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
});

<?php 
  if(($this->module_lib->hasActive('fees_collection')) || ($this->module_lib->hasActive('expense'))){
    ?>
    $(function () {
        var areaChartOptions = {
            showScale: true,
            scaleShowGridLines: false,
            scaleGridLineColor: "rgba(0,0,0,.05)",
            scaleGridLineWidth: 1,
            scaleShowHorizontalLines: true,
            scaleShowVerticalLines: true,
            bezierCurve: true,
            bezierCurveTension: 0.3,
            pointDot: false,
            pointDotRadius: 4,
            pointDotStrokeWidth: 1,
            pointHitDetectionRadius: 20,
            datasetStroke: true,
            datasetStrokeWidth: 2,
            datasetFill: true,

            maintainAspectRatio: true,
            responsive: true
        };
        var bar_chart = "<?php echo isset($bar_chart) ? $bar_chart : ''; ?>";
        var line_chart = "<?php echo isset($line_chart) ? $line_chart : ''; ?>";
        if (line_chart) {


            var lineChartCanvas = $("#lineChart").get(0).getContext("2d");
            var lineChart = new Chart(lineChartCanvas);
            var lineChartOptions = areaChartOptions;
            lineChartOptions.datasetFill = false;
            var yearly_collection_array = <?php echo json_encode($yearly_collection) ?>;
            var yearly_expense_array = <?php echo json_encode($yearly_expense) ?>;
            var total_month = <?php echo json_encode($total_month) ?>;
            var areaChartData_expense_Income = {
                labels: total_month,
                datasets: [
                    {
                        label: "Expense",
                        fillColor: "rgba(215, 44, 44, 0.7)",
                        strokeColor: "rgba(215, 44, 44, 0.7)",
                        pointColor: "rgba(233, 30, 99, 0.9)",
                        pointStrokeColor: "#c1c7d1",
                        pointHighlightFill: "#fff",
                        pointHighlightStroke: "rgba(220,220,220,1)",
                        data: yearly_expense_array
                    },
                    {
                        label: "Collection",
                        fillColor: "rgba(102, 170, 24, 0.6)",
                        strokeColor: "rgba(102, 170, 24, 0.6)",
                        pointColor: "rgba(102, 170, 24, 0.9)",
                        pointStrokeColor: "rgba(102, 170, 24, 0.6)",
                        pointHighlightFill: "#fff",
                        pointHighlightStroke: "rgba(60,141,188,1)",
                        data: yearly_collection_array
                    }
                ]
            };


            lineChart.Line(areaChartData_expense_Income, lineChartOptions);
        }

        var current_month_days = <?php echo json_encode($current_month_days) ?>;
        var days_collection = <?php echo json_encode($days_collection) ?>;
        var days_expense = <?php echo json_encode($days_expense) ?>;

        var areaChartData_classAttendence = {
            labels: current_month_days,
            datasets: [
                {
                    label: "Electronics",
                    fillColor: "rgba(102, 170, 24, 0.6)",
                    strokeColor: "rgba(102, 170, 24, 0.6)",
                    pointColor: "rgba(102, 170, 24, 0.6)",
                    pointStrokeColor: "#c1c7d1",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(220,220,220,1)",
                    data: days_collection
                },
                {
                    label: "Digital Goods",
                    fillColor: "rgba(233, 30, 99, 0.9)",
                    strokeColor: "rgba(233, 30, 99, 0.9)",
                    pointColor: "rgba(233, 30, 99, 0.9)",
                    pointStrokeColor: "rgba(233, 30, 99, 0.9)",
                    pointHighlightFill: "rgba(233, 30, 99, 0.9)",
                    pointHighlightStroke: "rgba(60,141,188,1)",
                    data: days_expense
                }
            ]
        };
        if (bar_chart) {
            var barChartCanvas = $("#barChart").get(0).getContext("2d");
            var barChart = new Chart(barChartCanvas);

            var barChartData = areaChartData_classAttendence;
            barChartData.datasets[1].fillColor = "rgba(233, 30, 99, 0.9)";
            barChartData.datasets[1].strokeColor = "rgba(233, 30, 99, 0.9)";
            barChartData.datasets[1].pointColor = "rgba(233, 30, 99, 0.9)";
            var barChartOptions = {
                scaleBeginAtZero: true,
                scaleShowGridLines: true,
                scaleGridLineColor: "rgba(0,0,0,.05)",
                scaleGridLineWidth: 1,
                scaleShowHorizontalLines: false,
                scaleShowVerticalLines: false,
                barShowStroke: true,
                barStrokeWidth: 2,
                barValueSpacing: 5,
                barDatasetSpacing: 1,                
                responsive: true,
                maintainAspectRatio: true
            };
            barChartOptions.datasetFill = false;
            barChart.Bar(barChartData, barChartOptions);
        }
    });

    <?php
  }
?>
   

    $(document).ready(function () {
        $(document).on('mouseenter focus', '.md-donut-segment, .class-donut-row', function () {
            var label = $(this).data('label');
            var count = $(this).data('count');
            if (label !== undefined && count !== undefined) {
                $('#classDonutLabel').text(label);
                $('#classDonutCount').text(count);
            }
        });

        $(document).on('click', '.close_notice', function () {
            var data = $(this).data();

 
            $.ajax({
                type: "POST",
                url: base_url + "admin/notification/read",
                data: {'notice': data.noticeid},
                dataType: "json",
                success: function (data) {
                    if (data.status == "fail") {

                        errorMsg(data.msg);
                    } else {
                        successMsg(data.msg);
                    }

                }
            });


        });
    });
</script>
