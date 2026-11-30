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
    $letter_type_url = base_url()."administrative/letter_type/";
    $letter_temp_url = base_url()."administrative/letter_temp/";
    $letter_type_permission = $cnt_child["cnt_12_9_5"];
    $letter_temp_permission = $cnt_child["cnt_12_9_6"];
}
?>
<style type="text/css">
    .tabbable .nav.nav-tabs .active a {
        color: #333333;
    }
    .tabbable .nav.nav-tabs .active{
        background-color: transparent !important;
    }
    .tabbable .nav.nav-tabs li:nth-child(even), .tabbable .nav.nav-tabs li:nth-child(odd) {
        border-bottom: 0px;
    }
    .nav-tabs{
        margin-bottom: 6px;
    }
    .panel.panel-flat{
        border: none;
    }
    .letter-home-a{
        border-top-color: transparent !important;
        font-size: larger;
    }
</style>    

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="panel panel-flat">
    <div class="panel-body1">
        <div class="tabbable">
            <ul class="nav nav-tabs nav-tabs-highlight">
                <?php 
                if($this->auth->is_privileged($letter_type_permission["privilege_key"], $this->load->get_var("can_view"))){ ?>
                    <li class="active"><a href="#css-animate-tab1" class="letter-home-a text-bold" id="let_type_tab" data-toggle="tab">Letter Type </a></li>
                <?php 
                }    
                ?>
                <?php 
                if($this->auth->is_privileged($letter_temp_permission["privilege_key"], $this->load->get_var("can_view")) ){ ?>
                    <li><a href="#css-animate-tab2" class="letter-home-a text-bold" data-toggle="tab" id="let_temp_tab">Letter Template</a></li>
                <?php 
                }    
                ?>    
            </ul>
            <div class="tab-content">
                <div class="tab-pane animated bounceIn active" id="css-animate-tab1">
                </div>
                <div class="tab-pane animated fadeInUp" id="css-animate-tab2">
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$( document ).ready(function() {
    var letter_type_url = "<?php echo $letter_type_url; ?>";
    var letter_temp_url = "<?php echo $letter_temp_url; ?>";

    load_letter_type();

    $('body').on('click', '#let_temp_tab', function(){
        load_letter_template();
    });

    $('body').on('click', '#let_type_tab', function(){
        load_letter_type();
    });

    //Letter type load
    function load_letter_type(){
        waitingDialog.show('Please Wait...');
        $("#css-animate-tab1").load(letter_type_url, {'letter_type':1}, function(data, status, jqXGR) { waitingDialog.hide(); });
    }

    //Letter Template load
    function load_letter_template(){
        waitingDialog.show('Please Wait...');
        $("#css-animate-tab2").load(letter_temp_url, {'letter_type':1}, function(data, status, jqXGR) { waitingDialog.hide(); });
    }
});


</script>