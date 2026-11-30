<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
	$cnt_url = $cnt_settings['cnt']['url'];
}

$this->load->view("templates/flash_messages");
?>
<div class="page-header page-header-default">
    <div class="breadcrumb-line pass-breadcrumb">
        <ul class="breadcrumb">
        	<li><a href='#'><i class='position-left'></i> Projects</a></li>
        	<li class='active'>Dancero</li>
        </ul>
    </div>
</div>
<div class="ajax-alert"></div>
<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="col-md-4 col-sm-4 col-xs-4 pro-status-content">
			<b><h6>Dancero</h6></b><span id="pro_status_header">Active</span>
		</div>
		<div class="col-md-4 col-sm-4 col-xs-4 pro-check-div">
			<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" id="pr-status" for="project_auto_id">Private:</label>
			<div class="col-md-4 col-sm-4 col-xs-4">
	            <label class="switch">
	              <input type="checkbox" name="publish_status" id="publish_status" value="1">
	              <span class="slider round"></span>
	            </label>
	        </div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12 pro-main-content" id="basic_detail_part_1_form">
		<div class="panel">
			<div class="panel-body pro-header-panel">
				<div class="tabbable">
					<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-left-content">
						<ul class="nav nav-tabs nav-tabs-highlight navbar-tabs nav-pills nav-stacked emp-tab-list-side">
							<li class="active general-header"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>Details</a></li>
							<li><a href="#colored-justified-tasks-tab" data-toggle="tab"><i class="icon-task position-left"></i>Tasks</a></li>
							<li><a href="#colored-justified-members-tab" data-toggle="tab"><i class="icon-users4 position-left"></i>Members</a></li>
							<li><a href="#colored-justified-costs-tab" data-toggle="tab"><i class="icon-cash2 position-left"></i>Costs</a></li>
							<li><a href="#colored-justified-incidents-tab" data-toggle="tab"><i class="icon-info3 position-left"></i>Incidents</a>
							</li>
							<li><a href="#colored-justified-docs-tab" data-toggle="tab"><i class=" icon-files-empty position-left"></i>Documents</a></li>
							<li><a href="#colored-justified-crs-tab" data-toggle="tab"><i class="icon-pencil3 position-left"></i>Change Requests</a>
						</ul>
					</div>
					<div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pro-right-content">
						<div class="tab-pane" id="colored-justified-doc-tab">
		                  	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-rightside-content">
		                    	<div class="panel panel-white">
		                        	<div class="panel-heading">
		                           		<h4 class="text-semibold panel-title theme-color">
		                              		Details
		                           		</h4>
		                        	</div>
			                        <div class="panel-body">
			                           <div class="form-group">
			                           </div>
			                        </div>
		                     	</div>
		                  	</div>
		            	</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
