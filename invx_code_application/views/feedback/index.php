<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$round = "tech";
$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$post_link = base_url() . "feedback/post/";
	$put_link = base_url() . "candidate/feedback/put_feedback/";
	$delete_link = base_url() . "feedback/delete/";

	if (isset($output_data['round']) && !empty($output_data['round'])) {
		$round = $output_data['round'];
	}
}
?>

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
                <p>Are you sure you want to remove candidate?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php //echo "yo"."<pre>"; print_r($child); exit; ?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["short_title"]) : NULL; ?></span></h3>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <div class="panel-heading">
    </div>
    <div class="tabbable">
        <?php  /* ?><ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
            <li class="<?=($round == 'tech' ? 'active' : '')?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>Technical</a></li>
            <li class="<?=($round == 'pract' ? 'active' : '')?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-laptop position-left"></i>Practical</a></li>
        </ul><?php */ ?>
        <div class="tab-content">
            <div class="tab-pane <?=($round == 'tech' ? 'active' : '')?>" id="colored-justified-tab1">
                <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>

                            <th>Full Name</th>
                            <th>Contact Detail</th>
                            <th>Apply For</th>
                            <th>Level</th>
                            <th>Assign To</th>
                            <th class='text-center'>Round</th>
                            <th>Interview Date</th>
                            <th class='text-center'>ACTION</th>
                            <th>createddate</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
$store_cand_id = array();
if (isset($output_data, $output_data["all_candidate_data"]) && !empty($output_data["all_candidate_data"]) && count($output_data["all_candidate_data"]) > 0) {

	foreach ($output_data["all_candidate_data"] as $key => $value) {
        if(!in_array($value["cand_id"], $store_cand_id)){
            $store_cand_id[] = $value["cand_id"];
    		$id = $value["cand_id"];
    		$title = NULL;
            $prac_data = "";
    		$title = $td1_str = ucfirst($value["cand_first_name"]) . " " . ucfirst($value["cand_last_name"]);
    		$td2_str = $value["cand_email"] . "<br/>" . $value["cand_contact_no_1"] . ((isset($value["cand_contact_no_2"]) && !empty($value["cand_contact_no_2"])) ? " , " . $value["cand_contact_no_2"] : NULL);
    		$td3_str = $value["car_name"];
    		$td4_value = $value["cand_level"];
    		$td4_str = NULL;
    		$td4_data = $this->config->item("app_settings_5");
    		if (isset($td4_data) && !empty($td4_data) && count($td4_data) > 0) {
    			foreach ($td4_data as $td_key => $td_value) {
    				if (intval($td_value["key"]) == intval($td4_value)) {
    					$td4_str = $td_value["value"];
    				}
    			}
    		}
            //Display Technical and practical assign user name
            if($is_admin){
                $cand_taken_by_list = get_user_name($value["cand_taken_by"]);
                if($value["practical_taken_by"]){
                    $cand_taken_prac_list = get_user_name($value["practical_taken_by"]);
                    $prac_data= "<br/>Practical: ".ucfirst($cand_taken_prac_list->first_name)." ".ucfirst($cand_taken_prac_list->last_name);
                }
                $td5_str = "Technical: ".ucfirst($cand_taken_by_list->first_name)." ".ucfirst($cand_taken_by_list->last_name).$prac_data;
            }else{
                $td5_str = $value["cand_taken_by_first_name"] . " " . $value["cand_taken_by_last_name"];
            }

    		$td6_data = new DateTime($value["cand_interview_date"]);
    		$td6_str = $td6_data->format('d/m/Y g:i A');
    		$created_date_data = new DateTime($value["cand_created_date"]);

    		$edit_str = NULL;
    		$delete_str = NULL;
    		$temp_put_link = "javascript:;";
    		$active_str = NULL;
    		$suspend_str = NULL;
    		$round_str = NULL;
    		$cfbk_is_technical_str = NULL;
            $resume_cand = "";

            /*For Technical round display*/
    		if ($value["cfbk_is_technical"] == 1) {
                $cfbk_is_technical_str = '<span class="color_gray list_result_btn" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Technical Round<br/>Status: <b>New</b>"><i class="icon-new large" aria-hidden="true"></i></span>';
    			//$cfbk_is_technical_str = '<span class="color_gray list_result_btn" data-original-title="Technical New" data-popup="tooltip"><i class="icon-new large" aria-hidden="true"></i></a></span>';
    		}

    		if ($value["cfbk_is_technical"] == 3) {
                $cfbk_is_technical_str = '<span class="text-success-600" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Technical Round<br/>Status: <b>Cleared</b>"><i class="icon-checkmark4" aria-hidden="true" ></i></span>';
    			//$cfbk_is_technical_str = '<span class="text-success-600" data-original-title="Technical Cleared" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true" ></i></span>';
    		}
    		if ($value["cfbk_is_technical"] == 2) {
                $cfbk_is_technical_str = '<span class="text-danger-600" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Technical Round<br/>Status: <b>Not Cleared</b>"><i class="icon-cross2" aria-hidden="true"></i></span>';
    			//$cfbk_is_technical_str = '<span class="text-danger-600" data-original-title="Technical Not Cleared" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i></a></span>';
    		}
    		if ($value["cfbk_is_technical"] == 5) {
                $cfbk_is_technical_str = '<span class="color_gray" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Technical Round<br/>Status: <b>On Hold</b>"><i class="icon-pause" aria-hidden="true"></i></span>';
    			//$cfbk_is_technical_str = '<span class="color_gray" data-original-title="Technical On Hold" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a></span>';
    		}

            /*For practicle round display*/
            if ($value["cfbk_is_practical"] == 1) {
                $cfbk_is_practical_str = '<span class="color_gray" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Practical Round<br/>Status: <b>New</b>"><i class="icon-new large" aria-hidden="true"></i></span>';
                //$cfbk_is_practical_str = '<span class="color_gray" data-original-title="Practicle New" data-popup="tooltip"><i class="icon-new large" aria-hidden="true"></i></a></span>';
            }
            if ($value["cfbk_is_practical"] == 3) {
                $cfbk_is_practical_str = '<span class="text-success-600" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Practical Round<br/>Status: <b>Cleared</b>"><i class="icon-checkmark4" aria-hidden="true"></i></span>';
                //$cfbk_is_practical_str = '<span class="text-success-600" data-original-title="Practicle Cleared" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"></i></span>';
            }
            if ($value["cfbk_is_practical"] == 2) {
                $cfbk_is_practical_str = '<span class="text-danger-600" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Practical Round<br/>Status: <b>Not Cleared</b>"><i class="icon-cross2" aria-hidden="true"></i></span>';
                //$cfbk_is_practical_str = '<span class="text-danger-600" data-original-title="Practicle Not Cleared" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i></a></span>';
            }
            if ($value["cfbk_is_practical"] == 5) {
                $cfbk_is_practical_str = '<span class="color_gray" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Practical Round<br/>Status: <b>On Hold</b>"><i class="icon-pause" aria-hidden="true"></i></span>';
                //$cfbk_is_practical_str = '<span class="color_gray" data-original-title="Practicle On Hold" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a></span>';
            }

            if ($value["cfbk_is_practical"] == 6) {
                $cfbk_is_practical_str = '<span class="color_gray" data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content="Practical Round<br/>Status: <b>New</b>"><i class="icon-minus3" aria-hidden="true"></span>';
                //$cfbk_is_practical_str = '<span class="color_gray" data-original-title="Practical" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
            }

    		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
                $temp_put_link = $put_link . $id;
    			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
    		}
    		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
    			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
    		}

            $candidate_resume = $value['cand_resume'];
            if(!empty($candidate_resume)){
                $cand_aws_folder = $value['cand_aws_folder'];
                $aws_file_url = "candidate/feedback/get_aws_file/".$cand_aws_folder.$candidate_resume;
                $resume_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Resume'><i class='icon-profile font-lg theme-color'></i></a>";
            }

            // $applicant_resume_path = $this->config->item("applicant_resume");
            // $candidate_resume = $value['cand_resume'];
            // if(!empty($candidate_resume)){
            //     if(file_exists($applicant_resume_path . $candidate_resume)){
            //         $resume_cand = "<li><a href='".base_url() .$applicant_resume_path . $candidate_resume."' target='_blank' title='Resume'><i class='icon-profile font-lg theme-color'></i></a></li>";
            //     }else{
            //         $aws_file_url = "candidate/feedback/get_aws_file/".$candidate_resume;
            //         $resume_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Resume'><i class='icon-profile font-lg theme-color'></i></a>";
            //     }
            // }

    		echo '<tr data-id="' . $id . '">';
    		echo "<td><a href='" . $temp_put_link . "'>" . $td1_str . "</a></td>";
    		echo "<td>" . $td2_str . "</td>";
    		echo "<td>" . $td3_str . "</td>";
    		echo "<td>" . $td4_str . "</td>";
    		echo "<td>" . $td5_str . "</td>";
    		echo "<td class='text-center'>" . $cfbk_is_technical_str . "  ".$cfbk_is_practical_str ."</td>";
    		echo "<td data-order='" . $td6_data->getTimestamp() . "'>" . $td6_data->format('j M, Y') . "</td>";
    		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $resume_cand . "</ul></td>";
    		echo "<td  data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_data->format('j M, Y') . "</td>";
    		echo '</tr>';
        }
	}
}
?>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane <?=($round == 'pract' ? 'active' : '')?>" id="colored-justified-tab2">
            <?php /* ?>    <table id="all_user_list_Practical" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Contact Detail</th>
                            <th>Apply For</th>
                            <th>Level</th>
                            <th>Assign To</th>
                            <th class='text-center'>Round</th>
                            <th>Interview Date</th>
                            <th class='text-center'>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($output_data, $output_data["get_candidate_data_prac"]) && !empty($output_data["get_candidate_data_prac"]) && count($output_data["get_candidate_data_prac"]) > 0) {
	foreach ($output_data["get_candidate_data_prac"] as $key => $value) {
		$id = $value["cand_id"];
		$title = NULL;
		$title = $td1_str = $value["cand_first_name"] . " " . $value["cand_last_name"];
		$td2_str = $value["cand_email"] . "<br/>" . $value["cand_contact_no_1"] . ((isset($value["cand_contact_no_2"]) && !empty($value["cand_contact_no_2"])) ? " , " . $value["cand_contact_no_2"] : NULL);
		$td3_str = $value["car_name"];
		$td4_value = $value["cand_level"];
		$td4_str = NULL;
		$td4_data = $this->config->item("app_settings_5");
		if (isset($td4_data) && !empty($td4_data) && count($td4_data) > 0) {
			foreach ($td4_data as $td_key => $td_value) {
				if (intval($td_value["key"]) == intval($td4_value)) {
					$td4_str = $td_value["value"];
				}
			}
		}
		$td5_str = $value["cand_taken_by_first_name"] . " " . $value["cand_taken_by_last_name"];
		$td6_data = new DateTime($value["cand_interview_date"]);
		$td6_str = $td6_data->format('d/m/Y g:i A');
		$created_date_data = new DateTime($value["cand_created_date"]);

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";
		$active_str = NULL;
		$suspend_str = NULL;
		$cfbk_is_practical_str = NULL;

		if ($value["cfbk_is_practical"] == 1) {
			$cfbk_is_practical_str = '<span class="color_gray" data-original-title="New" data-popup="tooltip"><i class="icon-new large" aria-hidden="true"></i></a></span>';
		}
		if ($value["cfbk_is_practical"] == 3) {
			$cfbk_is_practical_str = '<span class="text-success-600" data-original-title="Cleared" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"></i></span>';
		}
		if ($value["cfbk_is_practical"] == 2) {
			$cfbk_is_practical_str = '<span class="text-danger-600" data-original-title="Not Cleared" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i></a></span>';
		}
		if ($value["cfbk_is_practical"] == 5) {
			$cfbk_is_practical_str = '<span class="color_gray" data-original-title="On Hold" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a></span>';
		}

		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$pract_time = date("Y-m-d H:i:s", strtotime($value["cfbk_is_practical_time"]));
			$date = date("Y-m-d H:i:s");
			$temp_put_link = $put_link . $id . "/pract";
			if (($date < $pract_time) || ($value["cfbk_is_practical_time"] == NULL)) {
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' disabled><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			} else {
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
		}
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}
		echo '<tr data-id="' . $id . '">';
		echo "<td><a href='" . $temp_put_link . "'>" . $td1_str . "</a></td>";
		echo "<td>" . $td2_str . "</td>";
		echo "<td>" . $td3_str . "</td>";
		echo "<td>" . $td4_str . "</td>";
		echo "<td>" . $td5_str . "</td>";
		echo "<td class='text-center'>" . $cfbk_is_practical_str . "</td>";
		echo "<td data-order='" . $td6_data->getTimestamp() . "'>" . $td6_data->format('j M, Y') . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "</ul></td>";
		echo "<td  data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_data->format('j M, Y') . "</td>";
		echo '</tr>';
	}
}
?>
                    </tbody>
                </table><?php */ ?>
            </div>

        </div>
    </div>
</div>


<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>



<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var user_unblock_btn = '<a href="javascript:;" class="color_green user_unblock"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>';
    var user_block_btn = '<a href="javascript:;" class="color_red user_block"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
    var user_intive_btn = '<a href="javascript:;" class="color_green user_inactive"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>'
    var user_active_btn = '<a href="javascript:;" class="color_red user_active"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';

    $(document).ready(function () {

        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[8, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [5,7]},{visible : false, targets : [8]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
        /*var all_user_list_Practical = $('#all_user_list_Practical').DataTable({
            keys: true,
            "order": [[8, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [5,7]},{visible : false, targets : [8]}],
        });*/
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = base_url + "candidate/delete/" + delete_user_id;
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

                                all_user_list.row(delete_user_row).remove().draw(false);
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
    });
</script>
<!-- /for datatable code -->