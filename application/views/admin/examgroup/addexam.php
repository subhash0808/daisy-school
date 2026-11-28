<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();?>
<style>
/* Keep subject schedule pickers compact inside the wide Add Subjects form. */
#addSubject .datepicker_init + .bootstrap-datetimepicker-widget.dropdown-menu,
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget.dropdown-menu {
    width: 15em;
    font-size: 12px;
}
#addSubject .datepicker_init + .bootstrap-datetimepicker-widget a[data-action],
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget a[data-action] {
    padding: 3px 0;
}
#addSubject .datepicker_init + .bootstrap-datetimepicker-widget .picker-switch td span,
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget .picker-switch td span {
    height: 2em;
    line-height: 2em;
}
#addSubject .datepicker_init + .bootstrap-datetimepicker-widget table td.day,
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget table td.day {
    width: 18px;
    height: 18px;
    line-height: 18px;
}
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget .timepicker-hour,
#addSubject .datepicker_init_time + .bootstrap-datetimepicker-widget .timepicker-minute {
    width: 42px;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">


    <!-- Main content -->
    <section class="content">
        <div class="row">

            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"> <?php echo $this->lang->line('exam') . " " . $this->lang->line('list'); ?></h3>
                        <div class="impbtntitle">
                            <?php 
                            if($this->rbac->hasPrivilege('exam','can_add')){
                                ?>
                                <a tabindex="-1" class="btn btn-primary btn-sm" href="#" id="examModalButton"> <?php echo $this->lang->line('new') . " " . $this->lang->line('exam') ?></a>
                                <?php
                            }
                            if($this->rbac->hasPrivilege('link_exam','can_view')){
                                ?>
                                <a tabindex="-1" class="btn btn-primary btn-sm"  data-toggle="modal" data-target="#examconnectModal" href="#" id="examconnectModalButton" data-examGroup_id="<?php echo $examgroup->id; ?>"> <?php echo $this->lang->line('link') . " " . $this->lang->line('exams'); ?></a>
                                <?php
                            }
                                ?>
                            

                            
                            
                            
                        </div>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <input type="hidden" name="current_session" id="current_session" value="<?php echo $current_session; ?>">

                        <div class="row pb10">
                            <div class="col-lg-2 col-md-3 col-sm-12 col-xs-6">
                                <p class="examinfo"><span> <?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></span> <?php echo $examgroup->name; ?></p>
                            </div><!--./col-lg-4-->
                            <div class="col-lg-2 col-md-3 col-sm-12 col-xs-6">
                                <p class="examinfo"><span> <?php echo $this->lang->line('exam') . " " . $this->lang->line('type') ?></span> <?php echo $examType[$examgroup->exam_type]; ?></p>
                            </div><!--./col-lg-4-->
                            <div class="col-lg-8 col-md-6 col-sm-12 col-xs-12">
                                <p class="examinfo"><span> <?php echo $this->lang->line('description'); ?> </span> <?php echo $examgroup->description; ?></p>
                            </div><!--./col-lg-4-->

                        </div><!--./row-->
                        <div class="divider2"></div>
                        <div class="row">
                            <div class="col-md-12">


                                <input type="hidden" id="examgroup_id" name="examgroup_id" value="<?php echo $examgroup->id; ?>">



                            </div>
                        </div>


                        <div class="table-responsive mailbox-messages" id="exam_tbl" >
                            <div class="download_label"><?php echo $this->lang->line('expense_list'); ?></div>

                            <table class="table table-hover table-striped table-bordered loading1" id="exam_table">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('name'); ?></th>

                                        <th><?php echo $this->lang->line('session') ?></th>
                                        <th class="text-center">Order</th>
                                        <th><?php echo $this->lang->line('subjects') . " " . $this->lang->line('included'); ?></th>

                                        <th class="text text-center"><?php echo $this->lang->line('status'); ?></th>
                                            <th class="text text-center"><?php echo $this->lang->line('publish')." ".$this->lang->line('result'); ?></th>
                                        <th class=""><?php echo $this->lang->line('description') ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table><!-- /.table -->



                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->

        </div>

    </section><!-- /.content -->
</div><!-- /.content-wrapper -->




<div class="modal fade" id="examModal">
    <div class="modal-dialog modal-lg">
        <form id="formadd" action="<?php echo site_url('admin/examgroup/ajaxaddexam'); ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><?php echo $this->lang->line('exam'); ?></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="exam_id" value="0">
                    <div class="row">
                        <div class="form-group col-xs-10 col-sm-9 col-md-9 col-lg-9">
                            <label for="exam"><?php echo $this->lang->line('exam') ?><small class="req"> *</small></label>
                            <input type="text" class="form-control" id="exam" name="exam">
                            <span class="text text-danger" id="exam_error"></span>
                        </div>



                        <div class="form-group col-xs-10 col-sm-3 col-md-3 col-lg-3">
                            <label for="exam"><?php echo $this->lang->line('session') ?></label>
                            <select  id="session_id" name="session_id" class="form-control" >
                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                <?php
foreach ($sessionlist as $session) {
    ?>
                                    <option value="<?php echo $session['id']; ?>" <?php echo set_select('session_id', 'session_id', (($current_session == $session['id']) ? true : false)); ?>><?php echo $session['session']; ?></option>
                                    <?php
}
?>
                            </select>
                            <span class="text text-danger" id="session_id_error"></span>
                        </div>
                        <div class="clearfix"></div>
                        <div class="form-group col-xs-12 col-sm-3 col-md-3 col-lg-3">
                            <label for="display_order">Display Order<small class="req"> *</small></label>
                            <input type="number" min="0" step="1" class="form-control" id="display_order" name="display_order" value="0">
                            <span class="text text-danger" id="display_order_error"></span>
                        </div>
                        <div class="clearfix"></div>
                   
                        <div class="col-xs-10 col-sm-4 col-md-4 col-lg-4">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" value="1" name="is_active"> <?php echo $this->lang->line('publish'); ?>
                                </label>
                            </div>
                        </div>
                             <div class="col-xs-10 col-sm-4 col-md-4 col-lg-4">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" value="1" name="is_publish" autocomplete="off"> <?php echo $this->lang->line('publish')." ".$this->lang->line('result'); ?>
                                </label>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="form-group col-xs-10 col-sm-12 col-md-12 col-lg-12">
                            <label for="description"><?php echo $this->lang->line('description') ?></label>
                            <textarea class="form-control" name="description" id="description"></textarea>

                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Saving..."><?php echo $this->lang->line('save') ?></button>
                   <!--  <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('close') ?></button> -->
                </div>
            </div>
        </form>
    </div>
</div>
<div id="addSubject" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('add') . " " . $this->lang->line('subjects') ?></h4>
            </div>
            <div class="modal-body subject-body">
            </div>
        </div>
    </div>
</div>

<div id="examconnectModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title" id="myModalLabel"> <?php echo $this->lang->line('link') . " " . $this->lang->line('exam'); ?></h4>
            </div>
            <div class="modal-body examconnectModalBody">


            </div>

        </div>

    </div>
</div>

<div class="delmodal modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p><?php echo $this->lang->line('are_you_sure_want_to_delete')?> <b class="invoice_no"></b> <?php echo $this->lang->line('record_this_action_is_irreversible'); ?></p>
                <p><?php echo $this->lang->line('do_you_want_to_proceed')?></p>
                <p class="debug-url"></p>
                <input type="hidden" name="del_itemid" class="del_itemid" value="">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('delete'); ?></a>
            </div>
        </div>
    </div>
</div>

<div id="subjectmarkModal" class="modal fade modalmark" role="dialog">
    <div class="modal-dialog modal-xl">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"> <?php echo $this->lang->line('exam') . " " . $this->lang->line('subjects'); ?></h4>
            </div>

            <div class="modal-body">

            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div> -->
        </div>

    </div>
</div>



<!-- Modal -->
<div id="subjectModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title subjectmodal_header"></h4>
            </div>
            <div class="modal-body">
                <div class="mark-entry-context alert alert-info mb10"></div>
                <div class="examheight100 relative">
                    <div id="examfade"></div>
                    <div id="exammodal">
                        <img id="loader" src="<?php echo base_url() ?>/backend/images/loading_blue.gif" />
                    </div>
                    <div class="marksEntryForm">

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>



<!-- Modal -->
<div id="allotStudentModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Students / Review &amp; Exclude</h4>
            </div>
            <div class="modal-body">
                <form role="form" id="allotStudentForm" action="<?php echo site_url('admin/examgroup/examstudent') ?>" method="post" >

                    <input type="hidden" name="exam_id" value="0" class="exam_group_class_batch_exam_id">
                    <div class="row">
                        <div class="col-sm-6">
                                <div class="form-group">
                            <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                            <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                <?php
foreach ($classlist as $class) {
    ?>
                                    <option value="<?php echo $class['id'] ?>" <?php
if (set_value('class_id') == $class['id']) {
        echo "selected=selected";
    }
    ?>><?php echo $class['class'] ?></option>
                                            <?php
}
?>
                            </select>
                            <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                        </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                <select  id="section_id" name="section_id" class="form-control" >
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </div>
                </form>

                <div class="studentAllotForm">

                </div>
            </div>

        </div>

    </div>
</div>




<script type="text/javascript">


    $(document).ready(function () {
        $('.delmodal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        })
        $('#confirm-delete').on('show.bs.modal', function (e) {
            var data = $(e.relatedTarget).data();

            $('.del_itemid', this).val("").val(data.id);

            $('.invoice_no', this).html(data.exam);
        });


        $('#confirm-delete').on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var id = $('.del_itemid').val();


            $.ajax({
                type: "post",
                url: '<?php echo site_url("admin/examgroup/deleteExam") ?>',
                dataType: 'JSON',
                data: {'id': id},
                beforeSend: function () {
                    $modalDiv.addClass('modalloading');
                },
                success: function (data) {
                    if (data.status == 1) {
                        successMsg(data.message);
                        all_records();

                    } else {
                        errorMsg(data.message);
                    }
                },
                complete: function () {
                    $('.delmodal').modal('hide');
                    $modalDiv.removeClass('modalloading');

                }
            });


        });


    });


</script>


<script type="text/javascript">

    var batch_subjects = "";
    var x = 1;
    var examSubjectBaseUrl = '<?php echo base_url(); ?>';
    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';

    var date_format_time = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'DD', 'm' => 'MM', 'Y' => 'YYYY']) ?>';
    function initExamSubjectDatePickers(container) {
        var tmp_row = container || $('#item_table');
        var now = moment();
        $('.datepicker_init', tmp_row).each(function () {
            var input = $(this).find('input');
            if ($.trim(input.val()) === '') {
                input.val(now.format(date_format_time));
            }
            $(this).datetimepicker({
                format: date_format_time,
                ignoreReadonly: true
            });
        });

        $('.datepicker_init_time', tmp_row).each(function () {
            var input = $(this).find('input');
            if ($.trim(input.val()) === '') {
                input.val(now.format('HH:mm'));
            }
            $(this).datetimepicker({
                format: 'HH:mm',
                extraFormats: ['HH:mm:ss'],
                stepping: 5,
                ignoreReadonly: true
            });
        });
    }

    function reloadExamSubjectModal(exam_id, class_batch_id, class_id, section_id, section_ids) {
        $.ajax({
            type: "POST",
            url: examSubjectBaseUrl + "admin/examgroup/getexamSubjects",
            data: {
                'exam_group_id': $('#examgroup_id').val(),
                'class_batch_id': class_batch_id || '',
                'exam_id': exam_id,
                'class_id': class_id || '',
                'section_id': section_id || '',
                'section_ids': section_ids || []
            },
            dataType: "json",
            beforeSend: function () {
                $('.subject-body').addClass('dropdownloading');
            },
            success: function (data) {
                $('.subject-body').html("").html(data.subject_page);
                initExamSubjectDatePickers();
                syncExamSubjectRowModes($('.subject-body'));
                batch_subjects = data.batch_subject_dropdown;
                x = data.exam_subjects_count > 0 ? data.exam_subjects_count + 1 : 1;
                if (typeof window.initExamSubjectClassSection === 'function') {
                    window.initExamSubjectClassSection(data.selected_class_id, data.selected_section_id, data.selected_section_ids);
                }
            },
            error: function () {
                $('.subject-body').html('<div class="alert alert-danger">Unable to load subjects. Please try again.</div>');
            },
            complete: function () {
                $('.subject-body').removeClass('dropdownloading');
            }
        });
    }

    $(document).ready(function () {
        $('#examconnectModal,#subjectmarkModal,#allotStudentModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });

        $('.date').datepicker({
            format: date_format,
            autoclose: true
        });

        $('.datetime').datetimepicker();



        $('#examModalButton').click(function () {

            $('#examModal').modal({
                backdrop: 'static',
                keyboard: false
            });
        });

        $('#examModal').on('hidden.bs.modal', function () {
            reset_exm_form();
            $("span[id$='_error']").html("");
        });


        function reset_exm_form() {

            var current_session = $('#current_session').val();
            console.log(current_session);
            $('#formadd')[0].reset();
            $("#class_id").prop("selectedIndex", 0);
            $("#section_id,#batch_id").find('option:not(:first)').remove();
            $("#formadd input[name=exam_id]").val(0);
            $('#session_id').val(current_session);
            $('#display_order').val(0);

        }
        $(document).on('click', '.editexamModalButton', function (e) {

            reset_exm_form();
            var exam_id = $(this).data('exam_id');
            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByID",
                data: {'exam_id': exam_id},
                dataType: "json",
                beforeSend: function () {
                    $('#formadd')[0].reset();
                },
                success: function (data) {
                    $("#formadd select[name=session_id] [value=" + data.exam.session_id + "]").attr('selected', 'true');
                    $("#formadd input[name=exam]").val(data.exam.exam);
                    $("#formadd input[name=date_from]").val(data.exam.date_from);
                    $("#formadd input[name=exam_id]").val(data.exam.id);
                    $("#formadd input[name=display_order]").val(data.exam.display_order || 0);
                    $("#formadd input[name=date_to]").val(data.exam.date_to);
                    $("#formadd select[name=class_id] [value=" + data.exam.class_id + "]").attr('selected', 'true');
                    $("#formadd textarea[name=description]").val(data.exam.description);

                    if (data.exam.is_active == 1) {

                        $("#formadd input[name=is_active]").prop('checked', true);
                    }
                    if (data.exam.is_publish == 1) {

                        $("#formadd input[name=is_publish]").prop('checked', true);
                    }

                    getSectionByClass(data.exam.class_id, data.exam.class_section_id);
                    getBatchByClassSection(data.exam.class_section_id, data.exam.batch_id);
                    $('#examModal').modal('show');
                },
                complete: function () {

                }
            });
        });



        $(document).on('click', '#subjectModalButton', function (e) {
            batch_subjects = "";
            x = 1;
            $('.subject-body').html('');
            var class_batch_id = $(this).data('class_batch_id');
            var exam_id = $(this).data('exam_id');
            var exam_group_id = $('#examgroup_id').val();
            window.currentSubjectModalExamId = exam_id;
            window.currentSubjectModalClassBatchId = class_batch_id;

            $('#addSubject').modal({
                backdrop: 'static',
                keyboard: false
            });
            reloadExamSubjectModal(exam_id, class_batch_id, '', '');

        });

        $(document).on('change', '#exam_subject_class_id', function () {
            $('input[name="subject_scope_mode"][value="all"]').prop('checked', true);
            $('.ssaddSubject :submit').prop('disabled', true);
            initExamSubjectClassSection($(this).val(), 'all', []);
        });

        $(document).on('change', 'input[name="subject_scope_mode"]', function () {
            var single = $(this).val() === 'single';
            $('#exam_subject_section_checks').toggle(!single);
            $('#exam_subject_single_section').toggle(single);
            $('#exam_subject_section_id').val(single ? '' : 'all');
            $('.ssaddSubject :submit').prop('disabled', true);
        });

        $(document).on('change', '#exam_subject_section_id, .exam-section-check', function () {
            $('.ssaddSubject :submit').prop('disabled', true);
        });

        $(document).on('click', '#loadExamClassSubjects', function (e) {
            e.preventDefault();
            var exam_id = $(this).data('exam_id');
            var class_id = $('#exam_subject_class_id').val();
            var bulk = $('input[name="subject_scope_mode"]:checked').val() !== 'single';
            var section_id = bulk ? 'all' : $('#exam_subject_section_id').val();
            var section_ids = $('#exam_subject_section_checks .exam-section-check:checked').map(function () {
                return this.value;
            }).get();

            if (class_id === '' || section_id === '') {
                alert('Please select class and section.');
                return;
            }
            if (section_id === 'all' && section_ids.length === 0) {
                alert('Please select at least one section.');
                return;
            }

            reloadExamSubjectModal(exam_id, window.currentSubjectModalClassBatchId, class_id, section_id, section_ids);
        });

        function initExamSubjectClassSection(class_id, selected_section_id, selected_section_ids) {
            var $class = $('#exam_subject_class_id');
            var $section = $('#exam_subject_section_id');
            var $checks = $('#exam_subject_section_checks');
            if (class_id !== undefined && class_id !== null && class_id !== '') {
                $class.val(class_id);
            }
            class_id = $class.val();
            if (selected_section_id === undefined || selected_section_id === null) {
                selected_section_id = $section.data('selected') || '';
            }

            $section.html('<option value=""><?php echo $this->lang->line('select'); ?></option><option value="all" hidden>Selected Sections</option>');
            $checks.empty().hide();
            $('#exam_subject_single_section').hide();
            if (class_id === '') {
                return;
            }

            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    var section_options = '<option value=""><?php echo $this->lang->line('select'); ?></option><option value="all" hidden>Selected Sections</option>';
                    var selectedIds = $.map(selected_section_ids || [], function (id) { return String(id); });
                    var useAll = selectedIds.length === 0;
                    var sectionChecks = $('<div>').addClass('exam-section-options').append($('<label>').text('Sections *'));
                    $.each(data, function (i, obj) {
                        var sel = selected_section_id == obj.section_id ? ' selected' : '';
                        section_options += '<option value="' + obj.section_id + '"' + sel + '>' + obj.section + '</option>';
                        var label = $('<label>').addClass('checkbox-inline').css('margin-right', '18px');
                        $('<input>', {type: 'checkbox', name: 'section_ids[]', value: obj.section_id, class: 'exam-section-check'})
                            .prop('checked', useAll || $.inArray(String(obj.section_id), selectedIds) !== -1)
                            .appendTo(label);
                        label.append(document.createTextNode(' ' + obj.section));
                        sectionChecks.append(label);
                    });
                    $section.html(section_options);
                    var single = selected_section_id !== 'all' && selected_section_id !== '';
                    $('input[name="subject_scope_mode"][value="' + (single ? 'single' : 'all') + '"]').prop('checked', true);
                    $section.val(single ? selected_section_id : 'all');
                    $checks.append(sectionChecks).toggle(!single);
                    $('#exam_subject_single_section').toggle(single);
                }
            });
        }
        window.initExamSubjectClassSection = initExamSubjectClassSection;






        function getSectionByClass(class_id, section_id) {

            if (class_id != 0 && class_id !== "") {

                $('#section_id').html("");

                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


                $.ajax({
                    type: "POST",
                    url: base_url + "admin/batchsubject/getSectionByClass",
                    data: {'class_id': class_id},
                    dataType: "json",
                    beforeSend: function () {
                        $('#section_id').addClass('dropdownloading');
                    },
                    success: function (data) {
                        $.each(data, function (i, obj)
                        {
                            var sel = "";
                            if (section_id == obj.class_section_id) {
                                sel = "selected";
                            }
                            div_data += "<option value=" + obj.class_section_id + " " + sel + ">" + obj.section + "</option>";
                        });
                        $('#section_id').append(div_data);
                    },
                    complete: function () {
                        $('#section_id').removeClass('dropdownloading');
                    }
                });
            }
        }



        $(document).on('change', '#allotStudentForm #class_id', function () {
            var class_id = $(this).val();
            var $section = $('#allotStudentForm #section_id');
            var section_options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

            $section.html(section_options);

            if (!class_id) {
                return;
            }

            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    $section.addClass('dropdownloading').prop('disabled', true);
                },
                success: function (data) {
                    $.each(data, function (i, obj) {
                        section_options += '<option value="' + obj.section_id + '">' + obj.section + '</option>';
                    });
                    $section.html(section_options);
                },
                error: function () {
                    errorMsg('Unable to load sections. Please try again.');
                },
                complete: function () {
                    $section.removeClass('dropdownloading').prop('disabled', false);
                }
            });
        });

        function getBatchByClassSection(section_id, batch_id) {

            if (section_id != "") {
                $('#batch_id').html("");

                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


                $.ajax({
                    type: "POST",
                    url: base_url + "admin/batchsubject/getBatchByClassSection",
                    data: {'class_section_id': section_id},
                    dataType: "JSON",
                    beforeSend: function () {
                        $('#batch_id').addClass('dropdownloading');
                    },
                    success: function (data) {
                        $.each(data, function (i, obj)
                        {
                            var sel = "";
                            if (batch_id == obj.batch_id) {
                                sel = "selected";
                            }
                            div_data += "<option value=" + obj.id + " " + sel + ">" + obj.batch_name + "</option>";
                        });
                        $('#batch_id').append(div_data);
                    },
                    complete: function () {
                        $('#batch_id').removeClass('dropdownloading');
                    }
                });
            }
        }
    });
    $('#examconnectModal').on('show.bs.modal', function (e) {
        $('.examconnectModalBody').html("");
        var examgroup_id = $(e.relatedTarget).data('examgroup_id');
        $.ajax({
            type: "POST",
            url: base_url + "admin/examgroup/connectexams",
            data: {'examgroup_id': examgroup_id}, // serializes the form's elements.
            dataType: "JSON", // serializes the form's elements.
            beforeSend: function () {

            },
            success: function (data)
            {

                $('.examconnectModalBody').html(data.exam_page);
            },
            error: function (xhr) { // if error occured

                alert("Error occured.please try again");

            },
            complete: function () {

            }
        });

    });


    $("#formadd").submit(function (e) {

        e.preventDefault(); // avoid to execute the actual submit of the form.
        $("span[id$='_error']").html("");
        var form = $(this);
        var url = form.attr('action');
        var submit_button = $(this).find(':submit');
        var post_params = $(this).serializeArray();
        post_params.push({name: 'exam_group_id', value: $('#examgroup_id').val()});

        $.ajax({
            type: "POST",
            url: url,
            data: post_params, // serializes the form's elements.
            dataType: "JSON", // serializes the form's elements.
            beforeSend: function () {
                submit_button.button('loading');
            },
            success: function (data)
            {
                if (!data.status) {
                    $.each(data.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                } else if (data.status) {
                    $('#section_id').find('option').not(':first').remove();
                    $('#batch_id').find('option').not(':first').remove();
                    $('#formadd')[0].reset();
                      successMsg(data.message);
                    $('#examModal').modal('hide');
                    all_records();
                }
            },
            error: function (xhr) { // if error occured
                submit_button.button('reset');
                alert("Error occured.please try again");

            },
            complete: function () {
                submit_button.button('reset');
            }
        });


    });
</script>



<script type="text/javascript">
    $('.datepicker_init').datetimepicker({
        format: date_format_time,
        reReadonly: true
    });

    $(document).ready(function () {
        all_records();
    });
 
    function all_records() {

        $.ajax({
            type: "POST",
            url: base_url + "admin/examgroup/getexam",
            data: {examgroup_id: $('#examgroup_id').val()}, // serializes the form's elements.
            dataType: "JSON", // serializes the form's elements.
            beforeSend: function () {

            },
            success: function (data)
            {
                $('#exam_tbl').find('tbody').empty().append(data.exam_page);
                // console.log(data.query);

            },
            error: function (xhr) { // if error occured

                alert("Error occured.please try again");

            },
            complete: function () {

            }
        });

    }
</script>

<script>

    $(document).on('submit', '.ssaddSubject', function (e) {


        e.preventDefault();
        var form = $(this);
        var subsubmit_button = $(this).find(':submit');
        form.find('.subject-save-error').empty().addClass('hide');
        var formdata = form.serializeArray();
        formdata.push({name: 'examgroup_id', value: $('#examgroup_id').val()});
        $.ajax({
            type: "POST",
            url: form.attr('action'),
            data: formdata, // serializes the form's elements.
            dataType: "JSON", // serializes the form's elements.
            beforeSend: function () {
                subsubmit_button.button('loading');
            },
            success: function (response)
            {

                if (!response || String(response.status) !== '1') {

                    var message = "";
                    $.each((response && response.error) || {}, function (index, value) {

                        message += $('<div>').html(value).text() + ' ';
                    });
                    message = $.trim(message) || (response && response.message) || 'Exam subjects could not be saved. Please check the selected subjects.';
                    form.find('.subject-save-error').text(message).removeClass('hide');
                    errorMsg(message);

                } else {
                    all_records();
                    successMsg(response.message);
                    $('#addSubject').modal('hide');


                }

            },
            error: function (xhr) { // if error occured

                var message = 'Unable to save exam subjects. Please retry without closing this form.';
                form.find('.subject-save-error').text(message).removeClass('hide');
                errorMsg(message);
                subsubmit_button.button('reset');
            },
            complete: function () {
                subsubmit_button.button('reset');
            }
        });


    });

</script>


<script>

    $(document).on('click', '.add', function () {

        var html = '';
        html += '<tr>';

        html += '<td class="col-sm-3"><select name="subject_' + x + '" class="form-control item_unit">' + batch_subjects + '</select></td>';
        html += '<td><input type="number" name="subject_order_' + x + '" class="form-control subject-order" value="" aria-label="Class subject display order" readonly></td>';
        html += '<td class="col-sm-2"><div class="input-group datepicker_init"><input type="text" name="date_from_' + x + '" class="form-control" required/><span class="input-group-addon" id="basic-addon2"><i class="fa fa-calendar"></i></span></div></td>';
        html += '<td class="col-sm-2"><div class="input-group datepicker_init_time"><input type="text" name="time_from' + x + '" class="form-control" required/><span class="input-group-addon" id="basic-addon2"><i class="fa fa-calendar"></i></span></div></td>';

        html += '<td class="col-sm-1"><input type="text" name="duration' + x + '" class="form-control duration" required value="0"/></td>';
        html += '<td class="col-sm-1"><input type="number" name="credit_hours_' + x + '" class="form-control credit_hours" value="0"/></td>';
        html += $('.ssaddSubject').data('all-sections') == 1
            ? '<td class="text-muted">Per-section</td>'
            : '<td><input type="text" name="room_no_' + x + '" class="form-control room_no" /></td>';
        html += '<td><input type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" name="theory_max_marks_' + x + '" class="form-control marks-input theory_max_marks" placeholder="Max" aria-label="Theory maximum marks" required /></td>';
        html += '<td><input type="hidden" name="rows[]" value="' + x + '"><input name="prev_row[' + x + ']" type="hidden" value="0"><input type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" name="theory_min_marks_' + x + '" class="form-control marks-input theory_min_marks" placeholder="Min" aria-label="Theory minimum marks" required /></td>';
        html += '<td class="text-center"><input type="checkbox" class="practical-toggle" name="practical_enabled_' + x + '" value="1"></td>';
        html += '<td><input type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" name="practical_max_marks_' + x + '" class="form-control marks-input practical-field practical-max-marks" placeholder="Max" aria-label="Practical maximum marks" disabled></td>';
        html += '<td><input type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" name="practical_min_marks_' + x + '" class="form-control marks-input practical-field practical-min-marks" placeholder="Min" aria-label="Practical minimum marks" disabled></td>';
        html += '<td class="text-center"><input type="checkbox" class="grade-only-toggle" name="is_grade_only_' + x + '" value="1"></td>';
        html += '<td class="text-center"><span class="text text-danger remove glyphicon glyphicon-remove"></span></td></tr>';
        var tmp_row = $(html).appendTo('#item_table');
        initExamSubjectDatePickers(tmp_row);
        x++;
    });

    $(document).on('click', '.add-all-class-subjects', function () {
        var existing = {};
        $('#item_table .item_unit').each(function () {
            if ($(this).val()) {
                existing[String($(this).val())] = true;
            }
        });
        $('<select>' + batch_subjects + '</select>').find('option').each(function () {
            var subjectId = String($(this).val() || '');
            if (!subjectId || existing[subjectId]) {
                return;
            }
            $('.subject-body .add').trigger('click');
            $('#item_table tr:last .item_unit').val(subjectId).trigger('change');
            existing[subjectId] = true;
        });
    });

    $(document).on('click', '.remove', function () {
        $(this).closest('tr').remove();
    });

    $(document).on('change', '#item_table .item_unit', function () {
        var selected = $(this).find('option:selected');
        $(this).closest('tr').find('.subject-order').val(selected.data('order') || '');
    });

    function syncExamSubjectRowModes(container) {
        $(container).find('.grade-only-toggle').each(function () {
            var row = $(this).closest('tr');
            var gradeOnly = this.checked;
            if (gradeOnly) {
                row.find('.practical-toggle').prop('checked', false);
            }
            var practicalEnabled = row.find('.practical-toggle').is(':checked');
            row.find('.theory_max_marks, .theory_min_marks').prop('disabled', gradeOnly).prop('required', !gradeOnly);
            row.find('.practical-field').prop('disabled', gradeOnly || !practicalEnabled).prop('required', !gradeOnly && practicalEnabled);
        });
    }

    $(document).on('change', '.practical-toggle', function () {
        var row = $(this).closest('tr');
        var practicalRequired = this.checked && !row.find('.grade-only-toggle').is(':checked');
        row.find('.practical-field').prop('disabled', !practicalRequired).prop('required', practicalRequired);
        if (!this.checked) {
            row.find('.practical-field').val('');
        }
    });

    $(document).on('change', '.grade-only-toggle', function () {
        var row = $(this).closest('tr');
        var gradeOnly = this.checked;
        if (gradeOnly) {
            row.find('.practical-toggle').prop('checked', false);
            row.find('.practical-field').val('');
        }
        var practicalEnabled = row.find('.practical-toggle').is(':checked');
        row.find('.theory_max_marks, .theory_min_marks').prop('disabled', gradeOnly).prop('required', !gradeOnly);
        row.find('.practical-field').prop('disabled', gradeOnly || !practicalEnabled).prop('required', !gradeOnly && practicalEnabled);
    });

    syncExamSubjectRowModes(document);

    $('#insert_form').on('submit', function (event) {
        event.preventDefault();
        var error = '';
        $('.item_name').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Enter Item Name at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });

        $('.item_quantity').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Enter Item Quantity at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });

        $('.item_unit').each(function () {
            var count = 1;
            if ($(this).val() == '')
            {
                error += "<p>Select Unit at " + count + " Row</p>";
                return false;
            }
            count = count + 1;
        });
        var form_data = $(this).serialize();
        if (error == '')
        {
            $.ajax({
                url: "insert.php",
                method: "POST",
                data: form_data,
                success: function (data)
                {
                    if (data == 'ok')
                    {
                        $('#item_table').find("tr:gt(0)").remove();
                        $('#error').html('<div class="alert alert-success">Item Details Saved</div>');
                    }
                }
            });
        } else
        {
            $('#error').html('<div class="alert alert-danger">' + error + '</div>');
        }
    });


</script>


<script type="text/javascript">



    $(document).on('submit', 'form#connectExamForm', function (e) {


        e.preventDefault();
        var form = $(this);
        // var sub_connect_exam = $(this).find(':submit');

         var sub_connect_exam = $("button[type=submit]:focus");

        var formdata = form.serializeArray();
            formdata.push({ name: "action", value: sub_connect_exam.attr('name')});

        $.ajax({
            type: "POST",
            url: form.attr('action'),
            data: formdata, // serializes the form's elements.
            dataType: "JSON", // serializes the form's elements.
            beforeSend: function () {
                sub_connect_exam.button('loading');
                $('.error_connection').html("");
            },
            success: function (response)
            {

                if (response.status == 0) {
                    $('.error_connection').html($('<div>', {class: 'alert alert-info', text: response.message}));
                } else {
                    successMsg(response.message);

                    $('#examconnectModal').modal('hide');
                }
                sub_connect_exam.button('reset');

            },
            error: function (xhr) { // if error occured

                alert("Error occured.please try again");
                sub_connect_exam.button('reset');

            },
            complete: function () {
                sub_connect_exam.button('reset');

            }
        });


    });
    $(document).on('click', '#ckbCheckAll', function (e) {

        $(".checkBoxExam").prop('checked', $(this).prop('checked'));
    });


    $(document).on('click', '.examMarksSubject', function () {
        var $this = $(this);
        var recordid = $this.data('recordid');
        $('input[name=recordid]').val(recordid);
        $.ajax({
            type: 'POST',
            url: baseurl + "admin/examgroup/getSubjectByExam",
            data: {'recordid': recordid},
            dataType: 'JSON',
            beforeSend: function () {
                $this.button('loading');
            },
            success: function (data) {
                if (data.status == 1) {
                    $('#subjectmarkModal .modal-body').html(data.subject_page);
                    $('#subjectmarkModal').modal('show');
                } else {
                    errorMsg(data.message || 'Unable to load exam subjects.');
                }
                $this.button('reset');
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }
        });

    });



</script>




<script type="text/javascript">
    $(document).ready(function () {
        $('#subjectModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        });
    });

    $('#subjectModal').on('hidden.bs.modal', function () {
        $('.subjectmodal_header').html('');
        $('.mark-entry-context').html('');
        $('.marksEntryForm').html('');
    });

    $(document).on('change', '#marks_class_id', function () {
        var classId = $(this).val();
        var $section = $('#marks_section_id');
        var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';

        $section.html(options);
        if (!classId) {
            return;
        }

        $.ajax({
            type: 'GET',
            url: baseurl + 'sections/getByClass',
            data: {class_id: classId},
            dataType: 'json',
            beforeSend: function () {
                $section.addClass('dropdownloading');
            },
            success: function (rows) {
                $.each(rows, function (index, row) {
                    options += '<option value="' + row.section_id + '">' + $('<div>').text(row.section).html() + '</option>';
                });
                $section.html(options);
            },
            complete: function () {
                $section.removeClass('dropdownloading');
            }
        });
    });

    $(document).on('submit', '#examMarksFilterForm', function (event) {
        event.preventDefault();
        var $form = $(this);
        var $button = $form.find('button[type=submit]');

        if (!$form.find('[name=class_id]').val() || !$form.find('[name=section_id]').val()) {
            errorMsg('Please select class and section.');
            return;
        }

        $.ajax({
            type: 'POST',
            url: baseurl + 'admin/examgroup/getSubjectByExam',
            data: $form.serialize(),
            dataType: 'json',
            beforeSend: function () {
                $button.button('loading');
            },
            success: function (data) {
                if (data.status == 1) {
                    $('#subjectmarkModal .modal-body').html(data.subject_page);
                } else {
                    errorMsg(data.message || 'Unable to load subjects.');
                }
            },
            error: function () {
                errorMsg('Unable to load subjects. Please try again.');
            },
            complete: function () {
                $button.button('reset');
            }
        });
    });

    $(document).on('click', '.openMarksEntry', function () {
        var $button = $(this);
        var subjectName = $button.data('subject-name');
        var className = $('#marks_class_id option:selected').text();
        var sectionName = $('#marks_section_id option:selected').text();
        var sessionName = $('.exam-marks-workspace .exam-context .context-value').last().text();

        $('.subjectmodal_header').text(subjectName + ' - Marks Entry');
        $('.mark-entry-context').html(
            '<strong>Class:</strong> ' + $('<div>').text(className).html() +
            ' &nbsp; <strong>Section:</strong> ' + $('<div>').text(sectionName).html() +
            ' &nbsp; <strong>Session:</strong> ' + $('<div>').text(sessionName).html() +
            ' &nbsp; <strong>Maximum:</strong> ' + $button.data('max-marks') +
            ' &nbsp; <strong>Pass:</strong> ' + $button.data('min-marks')
        );
        $('.marksEntryForm').html('');
        $('#subjectModal').modal('show');

        $.ajax({
            type: 'POST',
            url: baseurl + 'admin/examgroup/subjectstudent',
            data: {
                subject_id: $button.data('subject-id'),
                class_id: $button.data('class-id'),
                section_id: $button.data('section-id'),
                session_id: $button.data('session-id')
            },
            dataType: 'json',
            beforeSend: function () {
                $('#examfade,#exammodal').css({display: 'block'});
                $button.button('loading');
            },
            success: function (res) {
                if (res.status == 1) {
                    $('.marksEntryForm').html(res.page);
                    $('.marksEntryForm').find('.dropify').dropify();
                } else {
                    var message = '';
                    $.each(res.error || {}, function (key, value) {
                        message += value + ' ';
                    });
                    $('.marksEntryForm').html('<div class="alert alert-danger">' + message + '</div>');
                }
            },
            error: function () {
                $('.marksEntryForm').html('<div class="alert alert-danger">Unable to load students. Please try again.</div>');
            },
            complete: function () {
                $('#examfade,#exammodal').css({display: 'none'});
                $button.button('reset');
            }
        });
    });

</script>


<script type="text/javascript">
    $.validator.addMethod("uniqueUserName", function (value, element, options)
    {
        var max_mark = $('#max_mark').val();

        //we need the validation error to appear on the correct element
        return parseFloat(value) <= parseFloat(max_mark);
    },
            "Invalid Marks"
            );
    $(document).ready(function () {


        $(document).on('submit', 'form#assign_form1111', function (event) {
            event.preventDefault();
            $('form#assign_form1111').validate();


            $('.marksssss').each(function () {

                $(this).rules("add",
                        {
                            min: 0,
                            uniqueUserName: true,
                            messages: {}
                        });
            });


            // test if form is valid
            if ($('form#assign_form1111').validate().form()) {
                var $this = $('.allot-fees');
                $.ajax({
                    type: "POST",
                    dataType: 'Json',
                    url: $("#assign_form1111").attr('action'),
                    data: $("#assign_form1111").serialize(), // serializes the form's elements.
                    beforeSend: function () {
                        $this.button('loading');

                    },
                    success: function (data)
                    {
                        $this.button('reset');
                        if (data.status == "fail") {
                            var message = "";
                            $.each(data.error, function (index, value) {

                                message += value;
                            });
                            errorMsg(message);
                        } else {
                            successMsg(data.message);

                            $('#subjectModal').modal('hide');
                        }


                    },
                    complete: function () {
                        $this.button('reset');
                    }
                });
            } else {
                console.log("does not validate");
            }

        })


        // // initialize the validator
        // $('form#assign_form1111').validate();

    });


</script>

<script type="text/javascript">

    $(document).on('click', '.assignStudent', function () {

        var examid = $(this).data('examid');
        $('.exam_group_class_batch_exam_id').val(examid);

        $('#allotStudentModal').modal('show');

    });



    $("form#allotStudentForm").on('submit', (function (e) {


        e.preventDefault(); // avoid to execute the actual submit of the form.
        var form = $(this);
        var $this = form.find("button[type=submit]:focus");
        var url = form.attr('action');
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function () {
                $this.button('loading');
            },
            success: function (res)
            {

                

            if (res.status == 1) {
            $('.studentAllotForm').html(res.page);

           


            } else {
  var message = "";
            $.each(res.error, function (index, value) {

            message += value;

            });
         errorMsg(message);
           

            }

            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }

        });
    }
    ));
    $(document).on('submit', 'form#allot_exam_student', function (e) {


        e.preventDefault(); // avoid to execute the actual submit of the form.
        var form = $(this);
        var $this = form.find("button[type=submit]:focus");
        var url = form.attr('action');
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function () {
                $this.button('loading');
            },
            success: function (res)
            {
                if (res.status == 1) {
                    successMsg(res.message);
                    $('#allotStudentModal').modal('hide');

                } else {
                    errorMsg(res.message);
                }

                $this.button('reset');
            },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");
                $this.button('reset');
            },
            complete: function () {
                $this.button('reset');
            }

        });
    }
    );

    $('#allotStudentModal').on('hidden.bs.modal', function () {
        $('form#allotStudentForm').find('select#class_id').prop("selectedIndex", 0);
        $('form#allotStudentForm').find('select#section_id').find('option:not(:first)').remove();
        $('#allotStudentModal').find('div.studentAllotForm').html("");
        $("span[id$='_error']").html("");
    });

    $(document).on('click', '.select_all', function (e) {

        if (this.checked) {
            $(this).closest('div.table-responsive').find('[type=checkbox]').prop('checked', true);
        } else {
            $(this).closest('div.table-responsive').find('[type=checkbox]').prop('checked', false);
        }
    });

    $(document).ready(function () {
        $('body').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });
    });

    function syncAbsentMarks($checkbox) {
        var marks = $checkbox.closest('tr').find('.marksssss');
        var isAbsent = $checkbox.prop('checked') && String($checkbox.val()).toLowerCase() === 'absent';
        if (isAbsent) {
            marks.val('').prop('disabled', true);
        } else {
            marks.prop('disabled', false);
        }
    }

    $(document).on('change', '.attendance_chk', function () {
        var current = $(this);
        current.closest('tr').find('.attendance_chk').not(current).prop('checked', false);
        syncAbsentMarks(current);
    });

    $(document).on('submit', '.exam-roster-form', function (e) {
        e.preventDefault();
        var form = $(this);
        $.post(form.attr('action'), form.serialize(), function (res) {
            if (res.status == 1) {
                $('.studentAllotForm').html(res.page);
                successMsg(res.message);
                return;
            }
            var message = '';
            $.each(res.error || {}, function (index, value) { message += value; });
            errorMsg(message || 'Roster could not be saved.');
        }, 'json');
    });

    $(document).on('click', '.sync-exam-roster', function () {
        var button = $(this);
        $.post('<?php echo site_url('admin/examgroup/syncroster'); ?>', {
            exam_id: button.data('exam-id'),
            class_id: button.data('class-id'),
            section_id: button.data('section-id')
        }, function (res) {
            if (res.status == 1) {
                $('.studentAllotForm').html(res.page);
                successMsg(res.message);
                return;
            }
            var message = '';
            $.each(res.error || {}, function (index, value) { message += value; });
            errorMsg(message || 'Roster could not be synced.');
        }, 'json');
    });

    $(document).on('click', '.roster-lifecycle', function () {
        var button = $(this);
        $.post('<?php echo site_url('admin/examgroup/updaterosterstate'); ?>', {
            exam_id: button.data('exam-id'),
            class_id: button.data('class-id'),
            section_id: button.data('section-id'),
            target_status: button.data('target-status')
        }, function (res) {
            if (res.status == 1) {
                $('.studentAllotForm').html(res.page);
                successMsg(res.message);
                return;
            }
            var message = '';
            $.each(res.error || {}, function (index, value) { message += value; });
            errorMsg(message || 'Roster lifecycle state could not be updated.');
        }, 'json');
    });

    $(document).on('shown.bs.modal', '#subjectModal', function () {
        $(this).find('.attendance_chk:checked').each(function () {
            syncAbsentMarks($(this));
        });
    });
</script>


<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', "#btnSubmit", function (event) {


            //stop submit the form, we will post it manually.
            event.preventDefault();
            var file_data = $('#my-file-selector').prop('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);

            $.ajax({
                url: baseurl + "/admin/examgroup/uploadfile",
                type: 'POST',
                dataType: 'JSON',
                data: form_data,
               contentType: false,
cache: false,
processData:false,
 beforeSend: function () {

                    $('#examfade,#exammodal').css({'display': 'block'});
            },
                success: function (data) {
$('#fileUploadForm')[0].reset();
  if (data.status == "0") {
           var message = "";
          $.each(data.error, function (index, value) {
            message += value;
         });
           errorMsg(message);
       } else {
           var arr = [];
                    $.each(data.student_marks, function (index) {

                        var s = JSON.parse(data.student_marks[index]);


                        arr.push({
                            adm_no: s.adm_no,
                            attendence: s.attendence,
                            marks: s.marks,
                            note: s.note
                        });


                    });
//===============
                    $.each(arr, function (index, value) {
                         var row=$('.marksEntryForm').find('table tbody').find('tr.std_adm_' + value.adm_no);
                       row.find("td input.marksssss").val(value.marks);
                       row.find("td input.note").val(value.note);

                       if(value.attendence == 1){
                         row.find("td input.attendance_chk").prop( "checked", true );
                     }else{

                         row.find("td input.attendance_chk").prop( "checked", false);
                     }

                    });

//=================
       }
                },
            error: function (xhr) { // if error occured
                alert("Error occured.please try again");

                    $('#examfade,#exammodal').css({'display': 'none'});
            },
            complete: function () {
$('#fileUploadForm')[0].reset();
                    $('#examfade,#exammodal').css({'display': 'none'});
            }

            });

        });

    });
</script>
