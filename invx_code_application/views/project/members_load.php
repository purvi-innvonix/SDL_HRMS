<?php
$project_detail_data = $label_error  = NULL;
$allow_edit = $allow_add = FALSE;

if($cnt_settings && !empty($cnt_settings)){
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt["childs"];
    $is_cnt_settings = TRUE;
    $is_add = $child["cnt_17_1_2"];
    $is_edit = $child["cnt_17_1_3"];
    if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add")) || $roles[0]['is_insert'] == IS_PROJECT_INSERT){
        $allow_add = TRUE;
    }
    if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update")) || $roles[0]['is_update'] == IS_PROJECT_UPDATE){
        $allow_edit = TRUE;
    }
    if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
        $allow_edit_super = TRUE;
    }
}
if(isset($get_members_list) && !empty($get_members_list)){
    $member_get_data = $get_members_list[0];
    $project_name = $member_get_data['project_name'];
    $member_count = $member_get_data['member_count'];
}

$put_detail_link = $cnt["url"]."put_detail_link/";
$inactive_project_member = $cnt["url"]."inactive_project_member/";
$active_project_member = $cnt["url"]."active_project_member/";
$back = $cnt["url"];
// $currentMonth = date('Y-m');
// $projectActualCosting = projectActualCosting($pro_id, $currentMonth, $costArray=TRUE);
// $projectActualCosting = get_new_actual_cost($pro_id, $costArray=TRUE);
// $projectIdealCosting = get_new_ideal_cost($pro_id, $costArray=TRUE);
$projectActualCosting = getMembersCosting($pro_id);

 
?>

<?php  if($allow_add){ ?>
<div id="member_tab_head">
    <a title="Add Members" pro-id="<?= $pro_id; ?>" pro-name="<?= ucwords($project_name) ?>" pro-count="<?=$member_count; ?>" data-popup="tooltip" class="btn theme-bg-color btn-labeled member-count-listing"><b><i class="icon-plus3"></i></b>Add Members</a>
</div>
<?php } ?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group col-xs-11 col-md-11">
            <div class="form-group share-user-list">
                <div class="panel panel-white panel-height group-panel-height">    
                    <div class="panel-heading group-members-heading">
                        <h6 class="panel-title text-bold">Members (<?=$member_count; ?>) <span class="pro-act-status"><b>Active</b></span></h6>
                    </div>
                    <div class="panel-body members-tab-list-body">
                        <table class='table pro-list-tbl-cls' id="active-member_list">
                            <tbody>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Logged Hours</th>
                                    <?php if($allow_edit_super){ ?>
                                    <th>Actual Cost</th>
                                    <th>Ideal Cost</th>
                                    <?php } ?>
                                    <th>Action</th> 
                                </tr>
                                <?php
                                
                                $current_user = $this->current_user["uacc_id"];
                                if(isset($get_members_list) && !empty($get_members_list)){
                                    $active_count = 1;
                                    $remove_icon = "";
                                    
                                    foreach ($get_members_list as $key => $active_value) {
                                        $storeUaccId = $active_value['uacc_id']; 
                                        $displayRow = TRUE;
                                        if($active_value['status'] == 1){
                                            if($allow_edit){ 
                                                if($current_user == $storeUaccId){
                                                    $remove_icon = "<td></td>";
                                                }else{
                                                    $remove_icon = ($active_value['user_role']) == 1 ? "<td></td>" : "<td><i class='icon-cancel-circle2 remove-active-user' title='Remove'></i></td>";
                                                }
                                            }
                                            echo "<tr data-id='".$active_value['uacc_id']."'>";
                                            echo "<td>".$active_count."</td>";
                                            echo "<td class='active-member-name'>".ucwords($active_value['member_name'])."</td>";
                                            echo "<td>".$active_value['desg_name']."</td>";
                                            foreach ($projectActualCosting as $key => $costingVal) {
                                                if($active_value['uacc_id'] == $costingVal['uacc_id']){
                                                    $displayRow = FALSE;
                                                    echo "<td> ".$costingVal['total_logged_hours']." h</td>";
                                                    if($allow_edit_super){
                                                        echo "<td> ".$costingVal['total_actual']."</td>";     
                                                    }else{
                                                        echo "<td> </td>"; 
                                                    } 
                                                }
                                            }
                                            foreach ($projectActualCosting as $key => $costingVal) {
                                                if($active_value['uacc_id'] == $costingVal['uacc_id']){
                                                    if($allow_edit_super){
                                                        $storeIdealCost = !empty($costingVal['total_ideal']) ? $costingVal['total_ideal'] : 0;  
                                                        echo "<td> ".$storeIdealCost."</td>";     
                                                    }  
                                                }
                                            }
                                            if($displayRow){
                                                echo "<td>0 h</td>";
                                                echo "<td></td>";
                                                if($allow_edit_super){
                                                    echo "<td>0 </td>";
                                                    // echo "<td>0 </td>";
                                                }
                                            }
                                            echo $remove_icon;
                                            echo "</tr>";
                                            $active_count++;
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
        <div class="form-group col-xs-11 col-md-11">
            <div class="form-group share-user-list">
                <div class="panel panel-white panel-height group-panel-height">    
                    <div class="panel-heading group-members-heading">
                        <h6 class="panel-title text-bold">Previous Members</h6>
                    </div>
                    <div class="panel-body create-member-list-body">
                        <table class='table pro-list-tbl-cls project-previous-user' id="active-member_list">
                            <tbody>
                                <?php
                                if(isset($get_members_list) && !empty($get_members_list)){
                                    $previous_count = 1;
                                    $remove_icon = "";
                                    foreach ($get_members_list as $key => $active_value) {
                                        $displayRow = TRUE;
                                        if($active_value['status'] == 0){
                                            if($allow_edit){
                                                $remove_icon = ($active_value['user_role']) == 1 ? "<td></td>" : "<td><i class='icon-add active-previous-user' title='Add Back'></i></td>";
                                            }
                                            echo "<tr data-id='".$active_value['uacc_id']."'>";
                                            echo "<td>".$previous_count."</td>";
                                            echo "<td class='pre-member-name'>".ucwords($active_value['member_name'])."</td>";
                                            echo "<td>".$active_value['desg_name']."</td>";
                                            if($allow_edit_super){
                                                foreach ($projectActualCosting as $key => $costingVal) {
                                                    if($active_value['uacc_id'] == $costingVal['uacc_id']){
                                                        $displayRow = FALSE;
                                                        echo "<td> ".$costingVal['total_logged_hours']." h</td>";
                                                        echo "<td> ".$costingVal['total_actual']."</td>";       
                                                    }
                                                }
                                            }
                                            if($displayRow){
                                                echo "<td>0 h</td>";
                                                if($allow_edit_super){
                                                    echo "<td>0 </td>";
                                                    echo "<td>0 </td>";
                                                }
                                            }
                                            echo $remove_icon;
                                            echo "</tr>";
                                            $previous_count++;
                                        }       
                                    }
                                }
                                if($previous_count == 1){
                                    echo "<p class='no-previous-member'>No any member available</p>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>    
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function () {
var pro_id = "<?php echo $pro_id; ?>";
    //click on remove icon user remove and make display it in previous user list
    $('.remove-active-user').on({'click': function(e, state) {   
        $this = $(this);
        var uacc_id = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
        var member_name = selected_row.find('.active-member-name').text();

        if (uacc_id){
            swal({
                title: "Are you sure you want to remove <b>"+member_name+"</b> from project ?",
                type: "success",
                html: true,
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
                var url = "<?php echo $inactive_project_member; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {pro_id: pro_id, uacc_id: uacc_id},
                    async:false,
                    beforeSend: function () {
                        $(this).attr("disabled", true);
                    },
                    success: function (returnData) {
                        if (returnData.is_success){
                            $(selected_row).remove();
                            swal({
                                title: member_name+" removed successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {
                                //Members page load after get success response
                                waitingDialog.show('Please Wait...');
                                var pro_para = {'pro_id': pro_id}
                                $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                    waitingDialog.hide();
                                });
                            });
                        } else {
                            show_stack('error',returnData.msg_string);
                            $( ".cancel" ).trigger( "click" );
                            //Member page load after get error message
                            waitingDialog.show('Please Wait...');
                            var pro_para = {'pro_id': pro_id}
                            $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                waitingDialog.hide();
                            });
                        }                       
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                        $( ".cancel" ).trigger( "click" );
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });


            });
        }
      }, //end state
    });

    //click on return back icon user entry make in Active project list
    $('.active-previous-user').on({'click': function(e, state) {   
        $this = $(this);
        var uacc_id = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
        var member_name = selected_row.find('.pre-member-name').text();

        if (uacc_id){
            swal({
                title: "Are you sure you want to add back <b>"+member_name+"</b> in project ?",
                type: "success",
                html: true,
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
                var url = "<?php echo $active_project_member; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {pro_id: pro_id, uacc_id: uacc_id},
                    async:false,
                    beforeSend: function () {
                        $(this).attr("disabled", true);
                    },
                    success: function (returnData) {
                        if (returnData.is_success){
                            $(selected_row).remove();
                            swal({
                                title: member_name+" added successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {
                                //Members page load after get success response
                                waitingDialog.show('Please Wait...');
                                var pro_para = {'pro_id': pro_id}
                                $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                    waitingDialog.hide();
                                });
                            });
                        } else {
                            show_stack('error',returnData.msg_string);
                            $( ".cancel" ).trigger( "click" );
                            //Member page load after get error message
                            waitingDialog.show('Please Wait...');
                            var pro_para = {'pro_id': pro_id}
                            $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                waitingDialog.hide();
                            });
                        }                       
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                        $( ".cancel" ).trigger( "click" );
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            });
        }
      }, //end state
    });

});  
</script>