<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = NULL;
	$is_cnt_settings = TRUE;
}
/*back*/
$generate_token_url = base_url() . "administrative/Preference/generate_token";
$link = base_url() . "administrative/preference/punch_machine";
?>

<style type="text/css">
    .static-footer-btn.sticky {
        width: calc(100% - 440px);
    }
    .control-label{
        text-align: right !important;
    }
    /* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($output_data["title"]) ? ucwords($output_data["title"]) : NULL; ?>
            </span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                 <table id="all_user_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Token Id</th>
                            <th>Date</th>
                            <th> </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($output_data["update_data"] as $row): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <a type="password" class="pass-val-list copy-text pass-copy-val pa-c-v" id="tokenId" value="<?php echo $row['token_id']; ?>">  
                            </td>
                            <?php 
                                $timestamp = strtotime($row['date']);
                                $formattedDate = date("d M, Y", $timestamp);
                            ?>
                            <td><?php echo $formattedDate; ?></td>
                        <td><button class="btn btn-primary generate-token" id="generateToken"data-id="<?php echo $row['id']; ?>">Generate Token</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>    
                </table>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('.generate-token').on('click', function() {
        var id = $(this).data('id');
        var url= "<?php echo $generate_token_url ; ?>"; 
        $.ajax({
            url: url,
            type: 'POST',
            data: { id: id },
            success: function(response) {
                
                if (response.is_success) {
                     show_stack('success',response.message);
                    setTimeout(function(){
                        window.location.reload();
                        $(".alert.bg-success").remove();
                    },3000);
                } else { 
                    show_stack('error',"Token Generate error");
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                }
            },
            error: function(xhr, status, error) {
                // Handle the error if any
                // console.log(xhr.responseText);
            }
        });
    });
});

$(document).ready(function() {
  // Attach click event handler to the <a> tag with class "copy-link"
  $("a.copy-text").click(function(event) {
    event.preventDefault();
    // Get the value to copy from the <a> tag
    var copiedValue =  $(this).attr('value');
    // Create an AJAX call to send the copied value to CodeIgniter
    $.ajax({
      url: "<?php echo site_url('administrative/Preference/copyValue'); ?>",
      type: "POST",
      data: { value: copiedValue },
      success: function(response) {
        // Display a toaster message on success
        navigator.clipboard.writeText(response);
        show_stack('success','Value copied: Success');
        setTimeout(function(){
            $(".alert.bg-success").remove();
        },3000);
        // toastr.success("Value copied: Success");
      },
      error: function(xhr, status, error) {
        // Display a toaster message on error
        // toastr.error("Error occurred", "Error");
        show_stack('error',"Error occurred", "Error");
        setTimeout(function(){
            $(".alert.alert-styled-left").remove();
        },3000);
      }
    });
  });
});
</script>
