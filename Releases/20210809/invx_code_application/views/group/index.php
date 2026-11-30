<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$isAllowDelete = FALSE; 
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$is_cnt_settings = TRUE;
}
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
    $isAllowDelete = TRUE;
}

$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";

?>
<!--script for sweet confirm box-->
<style>
.pointer {
    cursor: pointer;
    font-size: 15px;
}
</style>
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/jquery-confirm.min.css';?>">
<script src="<?php echo base_url() . 'assets/js/jquery-confirm.min.js';?>"></script>
<!--end script-->

<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove role?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm">Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></a>
            </div>
        </div>
        <?php
}
?>

    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <table id="group_privilege_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
                <tr>
                    <th>Users In Role</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Privilege</th>
                    <th>Default Role</th>
                    <th>Created Date</th>
                    <th class='text-center'>ACTION</th>
                </tr>
                </thead>
                <tbody>
                <?php
$group_list = $this->auth->get_group_with_privilege_detail();

if (isset($group_list) && !empty($group_list) && count($group_list) > 0) {
	foreach ($group_list as $key => $value) {
		$id = $value["ugrp_id"];
		$title = $value["ugrp_name"];
		$created_date_ts = strtotime($value["created_date"]);
		$created_date = date('j M, Y', $created_date_ts);

		$edit_str = NULL;
		$delete_str = NULL;
        $default_role = NULL;
		$temp_put_link = "javascript:;";
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}

		$privilege_str = NULL;
		if (isset($value["privilege"]) && !empty($value["privilege"]) && count($value["privilege"]) > 0) {
			$i = 1;
			foreach ($value["privilege"] as $privilege_key => $privilege_value) {
				$privilege_str .= '<label class="label label-primary margin_all_5 list_label">' . $privilege_value["upriv_title"] . '</label>';
				if (($i % 3) == 0) {
					//$privilege_str .= '<br/>';
				}
				$i++;
			}
		} else {
			$privilege_str = "Privilege not assign";
			if ($value["ugrp_admin"]) {
				$privilege_str = "All privileges are assigned";
			}
		}

        if($value['ugrp_default']){
            $default_role = "Assign";
        }else{
            $default_role = "Not Assign";
        }

		echo '<tr data-id="' . $id . '">';
        echo "<td class='user_by_role' id='". $id ."'></td>";
		echo "<td><a href='" . $temp_put_link . "'>" . $title . "</a></td>";
		echo "<td>" . $value["ugrp_desc"] . "</td>";
		echo "<td>" . $privilege_str . "</td>";
        echo "<td>" . $default_role . "</td>";
		echo "<td class='created_date_display' data-order='" . $created_date_ts . "'>" . $created_date . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
                </tbody>
    </table>
</div>


<script type="text/javascript">

    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var isAllowDelete = "<php echo $isAllowDelete; ?>";

    $(document).ready(function () {

            var group_privilege_list = $('#group_privilege_list').DataTable({
                keys: true,
                "order": [[5, "desc"]],
                'iDisplayLength': 10,
                columnDefs: [{orderable: false, targets: [0,2,6]}],
            });
            $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });

            // Add event listener for opening and closing details
                $('#group_privilege_list tbody').on('click', 'td.user_by_role', function () {
                    var group_id = $(this).attr('id');
                    var tr = $(this).closest('tr');
                    var row = group_privilege_list.row( tr );
             
                    if ( row.child.isShown() ) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    }
                    else {
                        // Open this row
                        if (typeof group_id != "undefined" && group_id != null ) {
                            var url = "<?php echo $cnt["url"]; ?>" + "get_user_by_role/";
                            $.ajax({
                                url: url,
                                type: "POST",
                                data: {group_id: group_id},
                                success: function (returnData) {
                                    if (typeof returnData != "undefined") {
                                        if (returnData.is_success) {
                                            var tr_str = "";
                                                var action = "";
                                                var actionTh = "";
                                                var inc = 1;
                                                $.each(returnData.response, function (i,v) {
                                                    var uaccId = v.ugrpu_uacc_fk;
                                                    var ugrpId = v.ugrpu_ugrp_fk;
                                                    var firstName = v.first_name;
                                                    var lastName =  v.last_name;
                                                    //if(isAllowDelete){
                                                        action = '<td class="text-center"><i class="glyphicon glyphicon-remove pointer icon-list popupdata" title="Remove" data-id="'+uaccId+'" data-role="'+ugrpId+'"></i></td>';
                                                        actionTh='<th class="text-center">Action</th>';
                                                    //}
                                                    tr_str += '<tr>'+
                                                        '<td class="text-center">'+inc +'</td>'+
                                                        '<td class="text-center">'+firstName.charAt(0).toUpperCase() + firstName.substr(1).toLowerCase() + " "+ lastName.charAt(0).toUpperCase() + lastName.substr(1).toLowerCase() +'</td>'+
                                                        '<td class="text-center">'+v.desg_name +'</td>'+
                                                        '<td class="text-center">'+v.uacc_email +'</td>'+
                                                        action+
                                                    '</tr>';
                                                    inc++;
                                                });

                                                var store_record = '<table class="table"><thead><tr><th class="text-center">Sr No.</th><th class="text-center">Name</th><th class="text-center">Designation</th><th class="text-center">Email</th>'+actionTh+'</tr></thead>'+
                                                                    tr_str+
                                                                '</table>';

                                                row.child( store_record ).show();
                                                tr.addClass('shown');
                                        } else {
                                            var no_data = "<b><center>No any emplyee assign for this role</center></b>";
                                            row.child( no_data ).show();
                                            tr.addClass('shown');
                                            //show_stack('warning',returnData.msg_string);
                                        }
                                        $("#priv_delete_modal").modal('hide');
                                    } else {
                                        show_stack('error','Server encounter an error');
                                    }
                                },
                                error: function (xhr, ajaxOptions, thrownError) {return "error";
                                    show_stack('error','Server encounter an error');
                                },
                                complete: function () {return "complete";
                                    $(this).removeAttr("disabled");
                                }
                            });
                        }
                    }
                } );

        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null) {
                var url = "<?php echo $cnt["url"]; ?>" + "delete/" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined") {
                            if (returnData.is_success) {
                                if (delete_table_select.attr("id") == "group_privilege_list") {
                                    group_privilege_list.row(delete_user_row).remove().draw(false);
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
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });

        /*Script for delete emoloyee role*/
        $(document).on("click", ".popupdata", function () {
            $this = $(this);
            var uaccId=$this.attr("data-id");
            var agrpId=$this.attr("data-role");
            var removeRoleTr = $this.closest("tr");
                        swal({
                            title: "Are you sure you want to remove employee from this role?",
                            type: "success",
                            showCancelButton: true,
                            confirmButtonColor: "#28a745",
                            confirmButtonText: "Yes",
                            cancelButtonText: "Cancel",
                            closeOnConfirm: false,
                        },
                        function(param){
                            if(param == false){
                                return false;
                            }

                            var url = base_url + "group/removeRole/" + uaccId+"/"+agrpId;
                            $.ajax({
                                url: url,
                                type: "GET",
                                async:false,
                                success: function (returnData) {
                                    if (typeof returnData != "undefined"){
                                        if (returnData.is_success){
                                            removeRoleTr.remove();
                                            swal({
                                                title: returnData.msg_string,
                                                confirmButtonColor: "#66BB6A",
                                                type: "success"
                                            });
                                        } else {
                                            swal({
                                                title: returnData.msg_string,
                                                confirmButtonColor: "#66BB6A",
                                                type: "warning"
                                            });
                                        }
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
                        });
        });
    });
</script>
<!-- /for datatable code -->