<?php
if (!function_exists('vg_action_form')) {
    function vg_action_form($id, $action, $icon, $title)
    {
        $ci =& get_instance();
        return '<form method="post" action="' . site_url('admin/visitorgate/transition/' . (int) $id) . '">'
            . $ci->customlib->getCSRF()
            . '<input type="hidden" name="action" value="' . html_escape($action) . '">'
            . '<button class="btn btn-primary btn-xs" type="submit" title="' . html_escape($title) . '" onclick="return confirm(\'' . html_escape($title) . ' this visitor?\');">'
            . '<i class="fa fa-' . html_escape($icon) . '"></i></button></form>';
    }
}
?>
<style>
.vg-toolbar{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.vg-summary{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:12px 0}.vg-stat{border:1px solid #d8e0e8;border-left:4px solid #149c8b;background:#fff;padding:12px}.vg-stat strong{display:block;font-size:24px;color:#17233c}.vg-stat span{font-size:12px;color:#6b778c;text-transform:uppercase}.vg-qrbox{display:flex;gap:14px;align-items:center;border:1px solid #d8e0e8;background:#f8fafc;padding:12px}.vg-qrbox #gate-qrcode{width:96px;height:96px;flex:0 0 96px}.vg-url{word-break:break-all;font-size:12px;color:#526176}.vg-status{display:inline-block;padding:4px 8px;border-radius:3px;font-size:11px;font-weight:700;text-transform:uppercase}.vg-pending{background:#fff3cd;color:#805b00}.vg-approved{background:#e0f2fe;color:#075985}.vg-inside{background:#dcfce7;color:#166534}.vg-checked_out{background:#e2e8f0;color:#334155}.vg-rejected{background:#fee2e2;color:#991b1b}.vg-actions{display:flex;gap:3px;justify-content:flex-end;white-space:nowrap}.vg-actions form{display:inline}.vg-actions .btn{padding:4px 7px}.vg-filter-grid{display:grid;grid-template-columns:1.2fr 1fr 1fr 1fr auto;gap:10px;align-items:end}.vg-table th,.vg-table td{vertical-align:middle!important}.vg-sign{width:70px;height:30px;object-fit:contain;border:1px solid #e2e8f0;background:#fff}@media(max-width:900px){.vg-summary{grid-template-columns:1fr 1fr}.vg-filter-grid{grid-template-columns:1fr 1fr}.vg-filter-grid .vg-filter-action{grid-column:1/-1}.vg-qrbox{align-items:flex-start}}@media(max-width:520px){.vg-summary{grid-template-columns:1fr}.vg-filter-grid{grid-template-columns:1fr}}
</style>
<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-qrcode"></i> QR Visitor Gate Pass</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row">
            <div class="col-md-5">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Gate QR</h3><div class="box-tools pull-right"><a class="btn btn-default btn-xs" target="_blank" href="<?php echo site_url('admin/visitorgate/qr'); ?>"><i class="fa fa-print"></i> Print Poster</a></div></div>
                    <div class="box-body"><div class="vg-qrbox"><div id="gate-qrcode"></div><div><strong>Scan to register a visit</strong><div class="vg-url"><?php echo html_escape($gate_url); ?></div><div style="margin-top:8px"><a class="btn btn-primary btn-xs" target="_blank" href="<?php echo html_escape($gate_url); ?>"><i class="fa fa-external-link"></i> Test Public Form</a></div></div></div></div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Gate Settings</h3></div>
                    <form method="post" action="<?php echo site_url('admin/visitorgate/settings'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body row">
                            <div class="col-sm-4"><label><input type="checkbox" name="is_enabled" value="1" <?php echo !empty($settings['is_enabled']) ? 'checked' : ''; ?>> Public QR enabled</label></div>
                            <div class="col-sm-4"><label><input type="checkbox" name="require_approval" value="1" <?php echo !empty($settings['require_approval']) ? 'checked' : ''; ?>> Gate approval required</label></div>
                            <div class="col-sm-4"><label><input type="checkbox" name="allow_id_proof_upload" value="1" <?php echo !empty($settings['allow_id_proof_upload']) ? 'checked' : ''; ?>> Allow ID proof upload</label></div>
                        </div>
                        <?php if ($can_edit) { ?><div class="box-footer"><button class="btn btn-info" type="submit"><i class="fa fa-save"></i> Save Settings</button><button class="btn btn-default pull-right" type="submit" name="regenerate_token" value="1" onclick="return confirm('Old printed QR codes will stop working. Continue?');"><i class="fa fa-refresh"></i> Regenerate QR</button></div><?php } ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Visitor Register</h3><div class="box-tools pull-right vg-toolbar"><a class="btn btn-default btn-xs" href="?preset=today">Today</a><a class="btn btn-default btn-xs" href="?preset=month">This Month</a><a class="btn btn-default btn-xs" href="?preset=year">This Year</a><a class="btn btn-default btn-xs" target="_blank" href="<?php echo site_url('admin/visitorgate/report?' . http_build_query($filters)); ?>"><i class="fa fa-print"></i> Print Report</a></div></div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('admin/visitorgate'); ?>" class="vg-filter-grid">
                    <div><label>Search</label><input class="form-control" name="keyword" value="<?php echo html_escape($filters['keyword']); ?>" placeholder="Pass, admission, student, visitor, contact"></div>
                    <div><label>From Date</label><input class="form-control" type="date" name="from_date" value="<?php echo html_escape($filters['from_date']); ?>"></div>
                    <div><label>To Date</label><input class="form-control" type="date" name="to_date" value="<?php echo html_escape($filters['to_date']); ?>"></div>
                    <div><label>Status</label><select class="form-control" name="status"><option value="">All Statuses</option><?php foreach (array('pending'=>'Pending','approved'=>'Approved','inside'=>'Inside','checked_out'=>'Checked Out','rejected'=>'Rejected') as $key=>$label) { ?><option value="<?php echo $key; ?>" <?php echo $filters['status']===$key?'selected':''; ?>><?php echo $label; ?></option><?php } ?></select></div>
                    <div class="vg-filter-action"><button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Show</button> <a class="btn btn-default" href="<?php echo site_url('admin/visitorgate'); ?>"><i class="fa fa-refresh"></i></a></div>
                </form>
                <div class="vg-summary">
                    <div class="vg-stat"><span>Total Visitors</span><strong><?php echo (int)$summary['total']; ?></strong></div>
                    <div class="vg-stat" style="border-left-color:#f59e0b"><span>Pending Approval</span><strong><?php echo (int)$summary['pending']; ?></strong></div>
                    <div class="vg-stat" style="border-left-color:#16a34a"><span>Currently Inside</span><strong><?php echo (int)$summary['inside']; ?></strong></div>
                    <div class="vg-stat" style="border-left-color:#64748b"><span>Checked Out</span><strong><?php echo (int)$summary['checked_out']; ?></strong></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover vg-table example">
                        <thead><tr><th>S.N.</th><th>Pass / Visit</th><th>Student</th><th>Visitor</th><th>ID Proof</th><th>Reason</th><th>Signature</th><th>Status</th><th class="text-right">Action</th></tr></thead>
                        <tbody><?php foreach ($passes as $i=>$pass) { ?><tr>
                            <td><?php echo $i+1; ?></td>
                            <td><strong><?php echo html_escape($pass['pass_no']); ?></strong><br><small><?php echo date('d-m-Y h:i A',strtotime($pass['visit_datetime'])); ?></small></td>
                            <td><strong><?php echo html_escape($pass['student_name']); ?></strong><br><small><?php echo html_escape($pass['admission_no'].' | '.$pass['class_section']); ?></small></td>
                            <td><strong><?php echo html_escape($pass['visitor_name']); ?></strong><br><small><?php echo html_escape($pass['relation'].' | '.$pass['contact_no']); ?><?php echo ((int)$pass['number_of_persons']>1?' | '.$pass['number_of_persons'].' persons':''); ?></small></td>
                            <td><?php echo html_escape($pass['id_proof_type']); ?><br><small><?php echo html_escape($pass['id_proof_number']); ?></small><?php if(!empty($pass['id_proof_file'])){ ?><br><a target="_blank" href="<?php echo site_url('admin/visitorgate/document/'.$pass['id'].'/idproof'); ?>">View document</a><?php } ?></td>
                            <td><?php echo nl2br(html_escape($pass['visit_reason'])); ?></td>
                            <td><a target="_blank" href="<?php echo site_url('admin/visitorgate/document/'.$pass['id'].'/signature'); ?>"><img class="vg-sign" src="<?php echo site_url('admin/visitorgate/document/'.$pass['id'].'/signature'); ?>" alt="Signature"></a></td>
                            <td><span class="vg-status vg-<?php echo html_escape($pass['status']); ?>"><?php echo str_replace('_',' ',$pass['status']); ?></span><?php if($pass['checked_in_at']){ ?><br><small>In: <?php echo date('h:i A',strtotime($pass['checked_in_at'])); ?></small><?php } ?><?php if($pass['checked_out_at']){ ?><br><small>Out: <?php echo date('h:i A',strtotime($pass['checked_out_at'])); ?></small><?php } ?></td>
                            <td><div class="vg-actions"><a class="btn btn-default btn-xs" target="_blank" href="<?php echo site_url('admin/visitorgate/pass/'.$pass['id']); ?>" title="Print"><i class="fa fa-print"></i></a><?php if($can_edit){ ?><?php if($pass['status']==='pending'){ echo vg_action_form($pass['id'],'approve','check','Approve'); echo vg_action_form($pass['id'],'reject','times','Reject'); } ?><?php if(in_array($pass['status'],array('pending','approved'),true)){ echo vg_action_form($pass['id'],'checkin','sign-in','Check In'); } ?><?php if($pass['status']==='inside'){ echo vg_action_form($pass['id'],'checkout','sign-out','Check Out'); } ?><?php } ?></div></td>
                        </tr><?php } ?></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="<?php echo base_url('backend/js/qrcode.min.js'); ?>"></script>
<script>document.addEventListener('DOMContentLoaded',function(){if(window.QRCode){new QRCode(document.getElementById('gate-qrcode'),{text:<?php echo json_encode($gate_url); ?>,width:96,height:96,correctLevel:QRCode.CorrectLevel.M});}});</script>
