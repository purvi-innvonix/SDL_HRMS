<?php     
$back = base_url() . "assets_management/"; 
?>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : "User Assets"); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back;?>" class="btn btn-labeled theme-bg-color"><b><i class="icon-arrow-left15"></i></b>Back To List</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
    </div>
    <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">

            <div class="assets-page_contain">                        
            </div>

            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var is_asset_page = "<?php echo $is_asset_page; ?>" ;
    var load_assets_page = '<?php echo base_url() . "user/load_assets_page/"; ?>';

    $( document ).ready(function() {
        loadUserAssets();
    });

    function loadUserAssets(){
        waitingDialog.show('Please Wait...');
        $.when().done(function() {
            var assetsPara = {'emp_edit':1,'is_asset_page':is_asset_page}
            $(".assets-page_contain").load(load_assets_page, {
                'assets_para' : assetsPara
            });
            waitingDialog.hide();
        });
    }
</script>