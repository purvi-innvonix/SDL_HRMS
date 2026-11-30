<script>
    var contents_error = false;
</script>
<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = array();

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$put_link = $cnt["url"] . "details_put/";
	$delete_link = $cnt["url"] . "details_delete/";
	$put_content_link = $cnt["url"] . "content_put/";
	$delete_content_link = $cnt["url"] . "content_delete/";
}
$is_update = FALSE;
$designation_list = get_designation_list();
$back = base_url() . "kra/kra/";
?>

<?php
//$erros = validation_errors();
$erros_details = form_error('functions');
$erros_details .= form_error('objective');
$erros_details .= form_error('weightage');

$erros = form_error('kra_details_id');
$erros .= form_error('content');
$erros .= form_error('description');
$erros .= form_error('check_point');
$erros .= form_error('methodology');
$erros .= form_error('critical_competencies');
$erros .= form_error('supportive_competencies');
$erros .= form_error('weightage_allotment');
if (isset($erros) && !empty($erros)) {
	?>
<script>
    contents_error = true;
</script>
<?php }?>
<style type="text/css">
    .accordion .panel:hover{background: transparent;}
    .accordion .panel {border: 1px solid #E6E9ED;margin-bottom: 20px;}
</style>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to delete this details</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to delete this content</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
           <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?> <small>(<?php echo $output_data['get_data']['sheet_title']; ?>)</small></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <div class="panel-heading">
    </div>
    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified" id="myTab">
            <li class="active"><a href="#tab_content1" data-toggle="tab"><i class="icon-notebook position-left"></i>Details</a></li>
            <li><a href="#tab_content2" data-toggle="tab"><i class="icon-book position-left"></i>Contents</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="tab_content1">
                <div class="panel-group panel-group-control content-group-lg" id="accordion-control">
                    <div class="panel panel-white">
                        <div class="panel-heading">
                            <h5 class="panel-title">
                                <a class="<?=(isset($erros_details) && !empty($erros_details) ? '' : 'collapsed')?>" data-toggle="collapse" data-parent="#accordion-control" href="#headingOne1">Add New Details</a>
                            </h5>
                        </div>
                        <div id="headingOne1" class="panel-collapse collapse <?=(isset($erros_details) && !empty($erros_details) ? 'in' : '')?>">
                            <div class="panel-body">
                                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                                    <div class="row">
                                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="functions">Function<span class="required">*</span></label>
                                                <?php
$field_value = NULL;
$temp_value = set_value('functions');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['functions'] : NULL);
}
?>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                    <input type="text" class="form-control" name="functions" id="functions" value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter function" placeholder="Function">
                                                    <?php echo form_error('functions'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="objective">Objective<span class="required">*</span></label>
                                        <?php
$field_value = NULL;
$temp_value = set_value('objective');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['objective'] : NULL);
}
?>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                    <textarea type="text" class="form-control" name="objective" id="objective" required="true" data-parsley-required-message="Please enter objective"><?php echo $field_value; ?></textarea>
                                                    <?php echo form_error('objective'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="weightage">Weightage<span class="required">*</span></label>
                                        <?php
$field_value = NULL;
$temp_value = set_value('weightage');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['weightage'] : NULL);
}
?>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input type="text" class="form-control validate-num" name="weightage" id="weightage" value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter weightage" placeholder="Weightage" autocomplete="off">
                                                    <?php echo form_error('weightage'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="ln_solid"></div>
                                            <div class="form-group text-left">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <button type="submit" class="btn btn-success" name="basic_details">Submit</button>
                                                    <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Function</th>
                            <th>Objective</th>
                            <th>Weightage</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {
	$count_d = 1;
	foreach ($output_data["get_details"] as $key => $value) {
		$edit_str = NULL;
		$delete_str = NULL;
		$view_str = NULL;
		$temp_put_link = "javascript:;";
		$id = $value["kra_details_id"];
		$title = $value["functions"];

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
//$edit_str = "<a title='Edit " . $title . "' class='' href='" . $temp_put_link . "'><i class='fa fa-edit fa-2x color_green icon_center' aria-hidden='true'></i></a>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete " . $title . "' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
		}

		echo '<tr data-id="' . $id . '">';
		echo "<td>" . $count_d++ . "</td>";
		echo "<td>" . $value["functions"] . "</td>";
		echo "<td>" . $value["objective"] . "</td>";
		echo "<td>" . $value["weightage"] . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane" id="tab_content2">
                <div class="panel-group panel-group-control content-group-lg" id="accordion-control1">
                    <div class="panel panel-white">
                        <div class="panel-heading">
                            <h5 class="panel-title">
                                <a class="<?=(isset($erros) && !empty($erros) ? '' : 'collapsed')?>" data-toggle="collapse" data-parent="#accordion-control1" href="#headingOne2">Add New Content</a>
                            </h5>
                        </div>
                        <div id="headingOne2" class="panel-collapse collapse <?=(isset($erros) && !empty($erros) ? 'in' : '')?>">
                            <div class="panel-body">
                                <form id="basic_detail_part_2_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                                    <div class="row">
                                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="desg_id">Function<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                    <select class="select2_group select form-control" name="kra_details_id" id="kra_details_id" required="" data-parsley-errors-container="#fun-error" data-placeholder="Select Function">
                                                                <?php
$user_group = set_value('kra_details_id');
if (!(isset($user_group) && !empty($user_group))) {
	echo "<option value='' selected='selected' disabled='disabled'>Select function</option>";
} else {
	echo "<option value='' disabled='disabled'>Select function</option>";
}
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {

	foreach ($output_data["get_details"] as $key => $details_value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($details_value['kra_details_id'])) ? "selected='selected'" : "") . "value='" . $details_value['kra_details_id'] . "'>" . $details_value['functions'] . "</option>";
	}
}?>
                                                    </select>
                                                    <?php echo form_error('kra_details_id'); ?>
                                                    <div id="fun-error"></div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="content">Content<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('content');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['content'] : NULL);
}
?>
                                                    <input type="text" class="form-control" name="content" id="content" value="<?php echo $field_value; ?>" required="" placeholder="Content">
                                                    <?php echo form_error('content'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="description">Description<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('description');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['description'] : NULL);
}
?>
                                                    <textarea type="text" class="form-control" name="description" id="description" data-parsley-errors-container="#desc-error" required=""  ><?php echo $field_value; ?></textarea>
                                                    <?php echo form_error('description'); ?>
                                                    <div id="desc-error"></div>

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="check_point">Check Point<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('check_point');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['check_point'] : NULL);
}
?>
                                                    <textarea type="text" class="form-control" name="check_point" id="check_point" data-parsley-errors-container="#check-error" required="required" ><?php echo $field_value; ?></textarea>
                                                    <?php echo form_error('check_point'); ?>
                                                    <div id="check-error"></div>

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="methodology">Methodology<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('methodology');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['methodology'] : NULL);
}
?>
                                                    <textarea type="text" class="form-control" name="methodology" id="methodology"><?php echo $field_value; ?></textarea>
                                                    <?php echo form_error('methodology'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="critical_competencies">Critical Competencies<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('critical_competencies');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['critical_competencies'] : NULL);
}
?>
                                                   <input type="text" class="form-control" name="critical_competencies" id="critical_competencies" value="<?php echo $field_value; ?>" required="" placeholder="Critical Competencies">
                                                    <?php echo form_error('critical_competencies'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="supportive_competencies">Supportive Competencies<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('supportive_competencies');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['supportive_competencies'] : NULL);
}
?>
                                                   <input type="text" class="form-control" name="supportive_competencies" id="supportive_competencies" value="<?php echo $field_value; ?>" required="" placeholder="Supportive Competencies">
                                                    <?php echo form_error('supportive_competencies'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="weightage_allotment">% Weightage Allotment<span class="required">*</span></label>
                                                <div class="col-md-9 col-sm-9 col-xs-12">
                                                <?php
$field_value = NULL;
$temp_value = set_value('weightage_allotment');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['weightage_allotment'] : NULL);
}
?>
                                                   <input type="text" class="form-control validate-num" name="weightage_allotment" id="weightage_allotment" value="<?php echo $field_value; ?>" required="" placeholder="% Weightage Allotment">
                                                    <?php echo form_error('weightage_allotment'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="ln_solid"></div>
                                            <div class="form-group text-left">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <button type="submit" class="btn btn-success" name="basic_contents">Submit</button>
                                                    <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <table id="all_user_list_1" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr. No</th>
                            <th>Function</th>
                            <th>Content</th>
                            <th>Description</th>
                            <th>Check Point</th>
                            <th>Methodology</th>
                            <th>Critical Competencies</th>
                            <th>Supportive Competencies</th>
                            <th>% Weightage Allotment</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {
	$count_content = 0;
	foreach ($output_data["get_details"] as $key => $details_value) {
		if (isset($details_value["contents"]) && !empty($details_value["contents"]) && count($details_value["contents"]) > 0) {
			$count_content++;
			foreach ($details_value["contents"] as $key => $value) {
				$edit_str = NULL;
				$delete_str = NULL;
				$view_str = NULL;
				$temp_put_link = "javascript:;";
				$id = $value["kra_content_id"];

				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
					$temp_put_link = $put_content_link . $id;
					//$edit_str = "<a title='Edit " . $title . "' class='' href='" . $temp_put_link . "'><i class='fa fa-edit fa-2x color_green icon_center' aria-hidden='true'></i></a>";
				}
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
					$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal1' title='Delete " . $title . "' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
				}
				echo '<tr data-id="' . $id . '">';
				echo "<td>" . $count_content . "</td>";
				echo "<td>" . $details_value["functions"] . "</td>";
				echo "<td>" . $value["content"] . "</td>";
				echo "<td>" . $value["description"] . "</td>";
				echo "<td>" . $value["check_point"] . "</td>";
				echo "<td>" . $value["methodology"] . "</td>";
				echo "<td>" . $value["critical_competencies"] . "</td>";
				echo "<td>" . $value["supportive_competencies"] . "</td>";
				echo "<td>" . $value["weightage_allotment"] . "</td>";
				echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
				echo '</tr>';
			}
		}
	}
}
?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="//cdn.rawgit.com/ashl1/datatables-rowsgroup/v1.0.0/dataTables.rowsGroup.js"></script>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var delete_user_id1 = null;
    var delete_user_row1 = null;
    var delete_table_select1 = null;

    $(document).ready(function(){
        var configShared = {
            // Define the toolbar groups as it is a more accessible solution.
            toolbarGroups: [
                { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
                { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
                { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
                { name: 'forms', groups: [ 'forms' ] },
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
                { name: 'links', groups: [ 'links' ] },
                { name: 'insert', groups: [ 'insert' ] },
                { name: 'styles', groups: [ 'styles' ] },
                { name: 'colors', groups: [ 'colors' ] },
                { name: 'tools', groups: [ 'tools' ] },
                 { name: 'others', groups: [ 'others' ] },
                { name: 'about', groups: [ 'about' ] }
            ],
            // Remove the redundant buttons from toolbar groups defined above.
            removeButtons: 'NewPage,Templates,Save,Source,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About,Table,Image',
        };
        config1 = CKEDITOR.tools.prototypedCopy(configShared);
        CKEDITOR.replace( 'objective',config1);
        CKEDITOR.replace( 'description',config1);
        CKEDITOR.replace( 'check_point',config1);
        CKEDITOR.replace( 'methodology',config1);

        $("button[name='basic_details']").click(function(){
            var desc = CKEDITOR.instances['objective'].getData();
            $("textarea#objective").val(desc);
            if($("textarea#objective").val() == ''){
            }
        });

        // $(document).on('click', 'button[name="basic_details"]', function () {
        //   $(event.target).remove()
        // });

        $("button[name='basic_contents']").click(function(){

            var desc = CKEDITOR.instances['description'].getData();
            $("textarea#description").val(desc);
            desc = CKEDITOR.instances['check_point'].getData();
            $("textarea#check_point").val(desc);
            desc = CKEDITOR.instances['methodology'].getData();
            $("textarea#methodology").val(desc);
            if($("textarea#check_point").val() == '' || $("textarea#check_point").val() == '' || $("textarea#methodology").val() == ''){
            }
        });

        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $('#basic_detail_part_2_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        var all_user_list = $('#all_user_list').DataTable({
            responsive: true,
            keys: true,
            //"order": [[4, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [0,4]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        var all_user_list_1 = $('#all_user_list_1').DataTable({
            responsive: true,
            keys: true,
            "order": [[0, "asc"]],
            rowsGroup: [0,1],
            'iDisplayLength': 25,
            columnDefs: [{orderable: false, targets: [9]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && (typeof delete_user_row != "undefined" && delete_user_row != null))
            {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                    all_user_list.row(delete_user_row).remove().draw(false);
                                }
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
        });
        $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });
        $("#priv_delete_modal1 button.confirm").on("click", function () {
            if (typeof delete_user_row1 != "undefined" && delete_user_row1 != null)
            {
                var url = "<?php echo $delete_content_link; ?>" + delete_user_id1;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                if((typeof delete_user_row1 != "undefined" && delete_user_row1 != null)){
                                    all_user_list_1.row(delete_user_row1).remove().draw(false);
                                }
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                            $("#priv_delete_modal1").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }ACTION
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
        });
        $(document).on("click", ".list_delete_btn1", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id1 = data;
                delete_user_row1 = $this.closest("tr");
                delete_table_select1 = $this.closest("table");
            } else {
                delete_user_id1 = null;
                delete_user_row1 = null;
                delete_table_select1 = null;
            }
        });

        if(contents_error){
            $('#myTab a[href="#tab_content2"]').tab('show');
        }

        $(".validate-num").keypress(function (e) {
             //if the letter is not digit then display error and don't type anything
             if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                return false;
            }
           });

    });
</script>