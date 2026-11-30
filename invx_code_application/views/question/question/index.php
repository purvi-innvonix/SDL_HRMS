<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/put/";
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
                <div class="col-md-12" id="user_delete_msg_log" style="display:none;">

                </div>
                <p>Are you sure you want to remove question?</p>
            </div>
            <div class="modal-footer">
    <input type="hidden" id="deleteid">
                <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-top:5px;">Close</button>
                <button type="submit" class="btn btn-primary confirm" id="del_user">Remove</button>
            </div>
        </div>
    </div>
</div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($child["short_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ucwords($cnt["full_title"]) ?></a>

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
    <div class="panel-heading">
            <form action="<?php echo base_url(); ?>question/index/1" method="post" id="catform" class="form-horizonta">
                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="selected_qcat" style="font-size: 19px;">Category</label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <select class="select" name="selected_qcat" id="selected_qcat" value="" data-placeholder="All">
                        <option disabled="true" selected>All</option>
                        <?php
$category_applied = get_all_question_category(true);
foreach ($category_applied as $key => $value) {
	echo "<option value='" . $value['cat_id'] . "'>" . $value['category_name'] . "</option>";
}
?>
                        </select>
                    </div>
                </div>
            </form>
            <button class="btn theme-bg-color btn-labeled" id="reset_filter"><b><i class="icon-reset"></i></b>Reset Filter</button>
    </div>

    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
                        <tr>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th class="text-center">ACTION</th>
                            <th>id</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

$all_user_detail = get_all_question_detail();

if (isset($all_user_detail) && !empty($all_user_detail) && count($all_user_detail) > 0) {
	foreach ($all_user_detail['question_detail'] as $key => $value) {
		$value_user_accounts = $value;
		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";
		$active_str = NULL;
		$suspend_str = NULL;

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $value_user_accounts["id"];
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' data-id='" . $value_user_accounts["id"] . "' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}
		echo '<tr data-id="' . $value_user_accounts["id"] . '">';
		echo "<td>" . $value_user_accounts["category_name"] . "</td>";
		echo "<td>" . $value_user_accounts["question_type"] . "</td>";
		echo "<td>" . htmlspecialchars_decode($value_user_accounts["question_text"]) . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo "<td>" . $value_user_accounts["id"] . "</td>";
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
    var user_unblock_btn = '<a href="javascript:;" class="color_green user_unblock"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>';
    var user_block_btn = '<a href="javascript:;" class="color_red user_block"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
    var user_intive_btn = '<a href="javascript:;" class="color_green user_inactive"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>'
    var user_active_btn = '<a href="javascript:;" class="color_red user_active"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';

    $(document).ready(function (){
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[4, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [2, 3]},{visible: false,searchable:false, targets: [4]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });


      $('body').on("click", ".list_delete_btn", function () {
            $('#deleteid').val($(this).attr("data-id"));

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

        $(document).on("click", "#del_user", function () {
            $this = $(this);
            var selected_id= $('#deleteid').val();
            if (typeof selected_id != "undefined" && selected_id != null)
            {
                var url = "<?php echo $cnt['url']; ?>" + "delete/" + selected_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        returnData = $.parseJSON(returnData);
                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {

                                all_user_list.row(delete_user_row).remove().draw(false);
                                show_stack('success',returnData.msg_string);
                            } else {
                               show_stack('error','Server encounter an error');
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


        $("#search_result").on("keyup", function() {
    var value = $(this).val();

    $("#all_user_list tr").each(function(index) {
        if (index !== 0) {

            $row = $(this);

            var id = $row.find("td:nth-child(4)").text();

            if (id.indexOf(value) !== 0) {
                $row.hide();
            }
            else {
                $row.show();
            }
        }
    });
        });


  $('#selected_qcat').change(function(){
            $.ajax({
                url : '<?php echo base_url(); ?>question/question/getQuestionByCategory/1',
                data : {'selected_qcat':$(this).val()},
               dataType:'json',
                method:'POST',
                success:function(data){

                    var html = '<thead><tr><th>Question Category</th><th>Question Type</th><th>Question Description</th><th>Action</th>id</tr></thead><tbody>';
                    var c=1;

                    //console.log(data.question_detail.length);
                    if(data.question_detail.length > 0)
                    {
                     for(i=0;i<data.question_detail.length;i++)
                     {

                        var edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='<?php echo base_url(); ?>question/question/put/"+data.question_detail[i].id+"'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                        var delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' data-id='"+data.question_detail[i].id+"' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                            html+= '<tr data-id="' + data.question_detail[i].id + '">';
                            html+= "<td>" +  data.question_detail[i].category_name  + "</td>";
                            html+= "<td>" + data.question_detail[i].question_type + "</td>";
                           html+= "<td>" + decodeEntities(data.question_detail[i].question_text) + "</td>";
                            html+= "<td  class='text-center'><ul class='icons-list'>" + edit_str + delete_str + "</ul></td>";
                            html+= "<td>" + data.question_detail[i].id + "</td>";
                            html+= '</tr>';
                     }
                     html += '</tbody>';
                 }else{
                        //html += "<tr><td align='center' colspan='6'><span style='color:red'>No Question Found of such Category..!!</span></td></tr>";
                 }
                    $('#all_user_list').html(html);
                    $('#all_user_list_paginate').hide();
                    $('#all_user_list_info').hide();
                     $('.dataTables_length').hide();
                    $('#all_user_list_filter').hide();

                    $('#all_user_list').DataTable({
                        keys: true,
                        destroy: true,
                        "aLengthMenu": [[10, 20, 50, -1], [10, 20, 50, "All"]],
                        "order": [[4, "desc"]],
                        'iDisplayLength': 10,
                        columnDefs: [{orderable: false, targets: [2, 3]},{visible: false,searchable:false, targets: [4]}],
                    });
                    $('.dataTables_length select').select2({
                            minimumResultsForSearch: Infinity,
                            width: 'auto'
                        });



                },
                error:function(){
                        $('#all_user_list').html();
                }

            });
        });

  $('#reset_filter').click(function(){
    location.reload();
  });

  function decodeEntities(encodedString) {
    var div = document.createElement('div');
    div.innerHTML = encodedString;
    return div.textContent;
    }

});
</script>
<!-- /for datatable code -->