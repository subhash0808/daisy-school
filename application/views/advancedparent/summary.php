<?php
if (!function_exists('ai_parent_money')) {
    function ai_parent_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('ai_parent_phone')) {
    function ai_parent_phone($student)
    {
        $phone = '';
        if (!empty($student['guardian_phone'])) {
            $phone = $student['guardian_phone'];
        } elseif (!empty($student['father_phone'])) {
            $phone = $student['father_phone'];
        } elseif (!empty($student['mobileno'])) {
            $phone = $student['mobileno'];
        }

        $phone = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($phone) == 10) {
            $phone = '91' . $phone;
        }

        return $phone;
    }
}

if (!function_exists('ai_parent_date')) {
    function ai_parent_date($date)
    {
        if (empty($date) || $date == '0000-00-00') {
            return '';
        }

        return date('d-m-Y', strtotime($date));
    }
}

if (!function_exists('ai_parent_excerpt')) {
    function ai_parent_excerpt($text, $limit = 78)
    {
        $text = trim(strip_tags((string) $text));
        if (strlen($text) <= $limit) {
            return $text;
        }

        return substr($text, 0, $limit - 3) . '...';
    }
}

$has_summary = !empty($summary);
$selected_student = $has_summary ? $summary['student'] : array();
$selected_phone = $has_summary ? ai_parent_phone($selected_student) : '';
$selected_name = $has_summary ? trim($selected_student['firstname'] . ' ' . $selected_student['lastname']) : '';
?>

<style>
    .ai-parent-wrap .box {
        border-radius: 6px;
    }
    .ai-parent-wrap .student-card {
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 10px;
        background: #fff;
    }
    .ai-parent-wrap .student-card.active {
        border-left: 4px solid #337ab7;
        background: #f7fbff;
    }
    .ai-parent-wrap .student-name {
        color: #23313f;
        font-weight: 700;
        line-height: 1.35;
    }
    .ai-parent-wrap .muted-line {
        color: #6c7782;
        font-size: 12px;
        margin-top: 3px;
    }
    .ai-parent-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 13px 14px;
        margin-bottom: 15px;
        min-height: 92px;
    }
    .ai-parent-wrap .metric-label {
        color: #697682;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0;
        margin-bottom: 6px;
    }
    .ai-parent-wrap .metric-value {
        color: #18242f;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .ai-parent-wrap .metric-note {
        color: #7d8792;
        font-size: 12px;
        margin-top: 6px;
    }
    .ai-parent-wrap .metric-card.danger {
        border-left: 4px solid #d9534f;
    }
    .ai-parent-wrap .metric-card.warning {
        border-left: 4px solid #f0ad4e;
    }
    .ai-parent-wrap .metric-card.success {
        border-left: 4px solid #5cb85c;
    }
    .ai-parent-wrap .metric-card.info {
        border-left: 4px solid #337ab7;
    }
    .ai-parent-wrap .message-box {
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        background: #fff;
        margin-bottom: 15px;
    }
    .ai-parent-wrap .message-head {
        border-bottom: 1px solid #edf1f5;
        padding: 10px 12px;
        font-weight: 700;
        color: #243342;
    }
    .ai-parent-wrap .message-body {
        padding: 12px;
        color: #293846;
        line-height: 1.7;
        min-height: 118px;
        white-space: pre-wrap;
    }
    .ai-parent-wrap .message-actions {
        border-top: 1px solid #edf1f5;
        padding: 9px 12px;
        background: #fbfcfd;
    }
    .ai-parent-wrap .detail-list {
        margin: 0;
        padding-left: 17px;
    }
    .ai-parent-wrap .detail-list li {
        margin-bottom: 7px;
    }
    .ai-parent-wrap .empty-state {
        border: 1px dashed #cfd7df;
        border-radius: 6px;
        padding: 34px 18px;
        text-align: center;
        background: #fff;
        color: #697682;
    }
    .ai-parent-wrap .search-actions .btn {
        margin-left: 4px;
    }
    .ai-parent-wrap .risk-line {
        display: inline-block;
        margin: 2px 4px 2px 0;
    }
</style>

<div class="content-wrapper ai-parent-wrap" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-bolt"></i> Advanced System</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">AI Parent Summary</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-comments"></i> AI Parent Summary</h3>
                <?php if ($has_summary && !empty($selected_phone)) { ?>
                    <div class="box-tools pull-right search-actions">
                        <a class="btn btn-success btn-sm" target="_blank" href="https://wa.me/<?php echo html_escape($selected_phone); ?>?text=<?php echo rawurlencode($summary['messages']['hindi']); ?>">
                            <i class="fa fa-whatsapp"></i> WhatsApp Draft
                        </a>
                    </div>
                <?php } ?>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('advancedparent'); ?>">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('class'); ?></label>
                                <select id="class_id" name="class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($classlist as $class) { ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($class['class']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('section'); ?></label>
                                <select id="section_id" name="section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5 col-sm-8">
                            <div class="form-group">
                                <label>Student / Admission / Phone</label>
                                <input type="text" name="search_text" class="form-control" value="<?php echo html_escape($filters['search_text']); ?>" placeholder="Search parent summary">
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-users"></i> Student List</h3>
                    </div>
                    <div class="box-body" style="max-height: 680px; overflow-y: auto;">
                        <?php if (empty($students)) { ?>
                            <div class="empty-state">No student found for this filter.</div>
                        <?php } ?>
                        <?php foreach ($students as $student) {
                            $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
                            $query = array(
                                'class_id'           => $filters['class_id'],
                                'section_id'         => $filters['section_id'],
                                'search_text'        => $filters['search_text'],
                                'student_session_id' => $student['student_session_id'],
                            );
                            $clean_query = array();
                            foreach ($query as $query_key => $query_value) {
                                if ($query_value !== null && $query_value !== '') {
                                    $clean_query[$query_key] = $query_value;
                                }
                            }
                            $student_url = site_url('advancedparent?' . http_build_query($clean_query));
                            $active = $filters['student_session_id'] == $student['student_session_id'];
                            ?>
                            <div class="student-card <?php echo $active ? 'active' : ''; ?>">
                                <div class="row">
                                    <div class="col-xs-8">
                                        <div class="student-name"><?php echo html_escape($student_name); ?></div>
                                        <div class="muted-line">Adm: <?php echo html_escape($student['admission_no']); ?> | <?php echo html_escape($student['class'] . ' - ' . $student['section']); ?></div>
                                        <div class="muted-line"><?php echo html_escape(!empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone']); ?></div>
                                    </div>
                                    <div class="col-xs-4 text-right">
                                        <a href="<?php echo $student_url; ?>" class="btn btn-xs btn-primary">
                                            <i class="fa fa-magic"></i> Generate
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <?php if (!$has_summary) { ?>
                    <div class="empty-state">
                        <h4><i class="fa fa-magic"></i> Select a student to generate parent summary</h4>
                        <p>Attendance, fee, homework and exam data will be converted into a parent-ready update.</p>
                    </div>
                <?php } else { ?>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="metric-card <?php echo html_escape($summary['risk']['class']); ?>">
                                <div class="metric-label">Overall Status</div>
                                <div class="metric-value"><?php echo html_escape($summary['risk']['level']); ?></div>
                                <div class="metric-note"><?php echo count($summary['risk']['reasons']); ?> reason(s)</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="metric-card info">
                                <div class="metric-label">Attendance</div>
                                <div class="metric-value"><?php echo $summary['attendance']['working'] > 0 ? html_escape($summary['attendance']['percentage']) . '%' : 'N/A'; ?></div>
                                <div class="metric-note">Last 60 days</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="metric-card danger">
                                <div class="metric-label">Fee Due</div>
                                <div class="metric-value"><?php echo ai_parent_money($summary['fee']['total_due'], $currency_symbol); ?></div>
                                <div class="metric-note">Transport: <?php echo ai_parent_money($summary['fee']['transport_due'], $currency_symbol); ?></div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="metric-card warning">
                                <div class="metric-label">Homework Pending</div>
                                <div class="metric-value"><?php echo (int) $summary['homework']['pending']; ?></div>
                                <div class="metric-note"><?php echo (int) $summary['homework']['complete']; ?> complete / <?php echo (int) $summary['homework']['total']; ?> total</div>
                            </div>
                        </div>
                    </div>

                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-user"></i> <?php echo html_escape($selected_name); ?></h3>
                            <div class="box-tools pull-right">
                                <span class="label label-default">Adm: <?php echo html_escape($selected_student['admission_no']); ?></span>
                                <span class="label label-info"><?php echo html_escape($selected_student['class'] . ' - ' . $selected_student['section']); ?></span>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <b>Parent:</b> <?php echo html_escape($selected_student['guardian_name']); ?><br>
                                    <b>Phone:</b> <?php echo html_escape(!empty($selected_student['guardian_phone']) ? $selected_student['guardian_phone'] : $selected_student['father_phone']); ?><br>
                                    <b>Route / Bus:</b> <?php echo !empty($selected_student['route_title']) ? html_escape($selected_student['route_title']) : '<span class="text-muted">Not selected</span>'; ?>
                                    <?php echo !empty($selected_student['vehicle_no']) ? ' / ' . html_escape($selected_student['vehicle_no']) : ''; ?>
                                </div>
                                <div class="col-md-6">
                                    <b>Latest Exam:</b> <?php echo html_escape($summary['exam']['exam']); ?><br>
                                    <b>Exam Performance:</b> <?php echo $summary['exam']['percentage'] !== null ? html_escape($summary['exam']['percentage']) . '%' : 'N/A'; ?><br>
                                    <b>Fee Aging:</b> <?php echo html_escape($summary['fee']['aging_label']); ?>
                                </div>
                            </div>
                            <hr>
                            <?php if (!empty($summary['risk']['reasons'])) { ?>
                                <?php foreach ($summary['risk']['reasons'] as $reason) { ?>
                                    <span class="label label-<?php echo html_escape($summary['risk']['class']); ?> risk-line"><?php echo html_escape($reason); ?></span>
                                <?php } ?>
                            <?php } else { ?>
                                <span class="label label-success">No major risk found</span>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="message-box">
                                <div class="message-head"><i class="fa fa-language"></i> Hindi Parent Message</div>
                                <div class="message-body" id="hindi_parent_message"><?php echo html_escape($summary['messages']['hindi']); ?></div>
                                <div class="message-actions">
                                    <button type="button" class="btn btn-default btn-sm copy-parent-summary" data-target="hindi_parent_message">
                                        <i class="fa fa-copy"></i> Copy
                                    </button>
                                    <?php if (!empty($selected_phone)) { ?>
                                        <a class="btn btn-success btn-sm" target="_blank" href="https://wa.me/<?php echo html_escape($selected_phone); ?>?text=<?php echo rawurlencode($summary['messages']['hindi']); ?>">
                                            <i class="fa fa-whatsapp"></i> WhatsApp
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="message-box">
                                <div class="message-head"><i class="fa fa-language"></i> English Parent Message</div>
                                <div class="message-body" id="english_parent_message"><?php echo html_escape($summary['messages']['english']); ?></div>
                                <div class="message-actions">
                                    <button type="button" class="btn btn-default btn-sm copy-parent-summary" data-target="english_parent_message">
                                        <i class="fa fa-copy"></i> Copy
                                    </button>
                                    <?php if (!empty($selected_phone)) { ?>
                                        <a class="btn btn-success btn-sm" target="_blank" href="https://wa.me/<?php echo html_escape($selected_phone); ?>?text=<?php echo rawurlencode($summary['messages']['english']); ?>">
                                            <i class="fa fa-whatsapp"></i> WhatsApp
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="box box-default">
                                <div class="box-header with-border"><h3 class="box-title">Attendance Notes</h3></div>
                                <div class="box-body">
                                    <ul class="detail-list">
                                        <li>Working days: <?php echo (int) $summary['attendance']['working']; ?></li>
                                        <li>Absent: <?php echo (int) $summary['attendance']['absent']; ?></li>
                                        <li>Late: <?php echo (int) $summary['attendance']['late']; ?></li>
                                        <?php if (!empty($summary['attendance']['recent_absent'])) { ?>
                                            <li>Recent absent: <?php echo html_escape(implode(', ', array_map('ai_parent_date', $summary['attendance']['recent_absent']))); ?></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="box box-default">
                                <div class="box-header with-border"><h3 class="box-title">Homework Follow-up</h3></div>
                                <div class="box-body">
                                    <?php if (empty($summary['homework']['recent_pending'])) { ?>
                                        <span class="text-muted">No recent pending homework found.</span>
                                    <?php } else { ?>
                                        <ul class="detail-list">
                                            <?php foreach ($summary['homework']['recent_pending'] as $homework) { ?>
                                                <li>
                                                    <?php echo html_escape($homework['subject_name']); ?>
                                                    <?php echo !empty($homework['submit_date']) ? ' | Due: ' . ai_parent_date($homework['submit_date']) : ''; ?>
                                                    <div class="muted-line"><?php echo html_escape(ai_parent_excerpt($homework['description'])); ?></div>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="box box-default">
                                <div class="box-header with-border"><h3 class="box-title">Exam Focus</h3></div>
                                <div class="box-body">
                                    <?php if (empty($summary['exam']['weak_subjects'])) { ?>
                                        <span class="text-muted">No weak subject found in latest published result.</span>
                                    <?php } else { ?>
                                        <ul class="detail-list">
                                            <?php foreach ($summary['exam']['weak_subjects'] as $subject) { ?>
                                                <li><?php echo html_escape($subject); ?></li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getAiParentSectionByClass(class_id, section_id) {
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (class_id === '') {
            return;
        }

        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>sections/getByClass',
            data: {'class_id': class_id},
            dataType: 'json',
            success: function (data) {
                var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.each(data, function (i, obj) {
                    var selected = section_id == obj.section_id ? ' selected="selected"' : '';
                    options += '<option value="' + obj.section_id + '"' + selected + '>' + obj.section + '</option>';
                });
                $('#section_id').html(options);
            }
        });
    }

    function copyAiParentText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        var textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        return $.Deferred().resolve().promise();
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo html_escape($filters['section_id']); ?>';
        getAiParentSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function () {
            getAiParentSectionByClass($(this).val(), '');
        });

        $(document).on('click', '.copy-parent-summary', function () {
            var button = $(this);
            var target = $('#' + button.data('target'));
            copyAiParentText(target.text()).then(function () {
                var original = button.html();
                button.html('<i class="fa fa-check"></i> Copied');
                setTimeout(function () {
                    button.html(original);
                }, 1500);
            });
        });
    });
</script>
