<?php
//if current is admin and get current user id
$is_admin = $this->auth->is_admin();
$current_user_id = $current_user_data['uacc_id'];
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
    
    $password_permission = $cnt_child["cnt_24_1"];
    $group_permission = $cnt_child["cnt_24_5"];
    $all_password_permission = $cnt_child["cnt_24_6"];
    $all_group_permission = $cnt_child["cnt_24_7"];
}

?>

			<!-- Secondary sidebar -->
			<div class="sidebar sidebar-secondary sidebar-default">
				<div class="sidebar-content">

			
					<div class="sidebar-category">
						<div class="category-title pass-side-title">
							<span class="title">Snowflakes</span>
						</div>
					</div>

				<?php 
					//if password view permission previlidge then dispaly this section
					if($this->auth->is_privileged($password_permission["privilege_key"], $this->load->get_var("can_view"))){
				 ?>
					<div class="sidebar-category">
						<div class="category-content no-padding">
							<ul class="navigation navigation-alt navigation-accordion">
								<?php  if($this->auth->is_privileged($all_password_permission["privilege_key"], $this->load->get_var("can_view")) || $this->auth->is_privileged($all_group_permission["privilege_key"], $this->load->get_var("can_view")) ){ ?>
									<li title="All Passwords" class="all-passwords"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/all/"; ?>"><i class="icon-lock2 menu-pass-icon"></i> All Passwords </a></li>
									<hr class="hr-pass-menu">
								<?php }  ?>	

								<li  class="all-items-li pass_li_menu"><a class="side-list-menu-a" title="All Items" style="display: inline-block; width:70%;" href="<?php echo base_url() . "password/create/"; ?>"><i class="icon-list menu-pass-icon"></i> All Items</a>

								<?php  if($this->auth->is_privileged($password_permission["privilege_key"], $this->load->get_var("can_add") )){ ?>	
									<button type="button"  data-toggle="modal" data-target="#pass_create_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip" class="btn btn-primary create_pass_btn">Create</button>
								<?php } ?>	

								</li>
								<li title="Items I Own" class="items-i-own-li"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/own/"; ?>"><i class="icon-user menu-pass-icon"></i> Items I Own </a></li>
								<li title="Items I've Shared" class="i-shared-li"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/ishared/"; ?>"><i class="icon-share2 menu-pass-icon"></i> Items I've Shared </a></li>
								<li title="Shared with me" class="shared-with-me-li"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/shared/"; ?>"><i class="icon-share3 menu-pass-icon"></i> Shared with me </a></li>

								<?php $get_shared_data = get_assign_user_id($current_user_id); //only assign user to show this menu
								if(!empty($get_shared_data) || $is_admin){ ?>
									<li title="Assign with me" class="assign-with-me-li"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/assignBy"; ?>"><i class="icon-users2 menu-pass-icon"></i> Assign with me </a></li>
								<?php } ?>
								
								<li title="Favorites" class="favorites-li"><a class="side-list-menu-a" href="<?php echo base_url() . "password/create/favorites/"; ?>"><i class="icon-star-full2 menu-pass-icon"></i> Favorites </a></li>
							</ul>
						</div>
						<hr class="hr-pass-menu">	
					</div>
				<?php } ?>	

				<?php
				//if group view permission then display group section
				if ($this->auth->is_privileged($group_permission["privilege_key"], $this->load->get_var("can_view"))){  
				?>	
					<div class="sidebar-category">
						<div class="category-content no-padding">
							<ul class="navigation navigation-alt navigation-accordion" style= "padding-top: 0px !important; padding-bottom: 6px !important;">
								<li  class="group-li pass_li_menu"><a title="Groups" style="display: inline-block; width:72%; font-size:16px;cursor: default;"><i class="icon-users4 menu-pass-icon" style="font-size:15px;"></i> <b>Groups</b></a>

								<?php if ($this->auth->is_privileged($group_permission["privilege_key"], $this->load->get_var("can_add"))){ ?>	
									<button type="submit" data-toggle="modal" data-target="#group_create_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip" class="btn btn-primary create_group_btn">Create</button>
								<?php } ?>	

								</li>
							</ul>
						</div>
						<div class="category-content" style= "padding-top: 0px !important; padding-bottom: 0px !important;">
							<form action="#">
								<div class="has-feedback has-feedback-left" style= "padding-top: 0px !important; padding-bottom: 0px !important;">
									<select class="select-remote-data group_search_box" id="group_search_box">
			                            <option value="" selected="selected"><i class="icon-search4 text-size-base text-muted"></i>Search</option>
			                        </select>
								</div>
							</form>
						</div>
						<div class="sidebar_group_listing">
							<ul class="navigation navigation-alt navigation-accordion group_list_ul">
								<?php
								/*
									if user is admin then display all group other wise display current user involve group
								*/	
								$group_list = array();
									if($is_admin){
										$group_list = get_group_details();
									}else{
										$user_involve_group_list = get_user_groups_list($current_user_id);
										if(!empty($user_involve_group_list)){
											$group_list = get_group_details(NULL, $user_involve_group_list); 
										}else{
											echo "<b><center>No any group found</center></b>";
										}
									}

									if(!empty($group_list)){
										foreach ($group_list as $key => $group_data) {
											$group_link = base_url() . "password/create/group/".$group_data['id'];
											echo "<li class='group-list-li'><a class='group-list-link' href='".$group_link."'><i class='icon-users2 menu-pass-icon'></i>".ucfirst($group_data['title'])."</a></li>";			
										}
									}
								?>
								
									<div class="load-more spinner-group" lastID="<?php echo $group_data['id']; ?>" style="display: none;"><i class="icon-spinner9 spinner position-left"></i>   Please Wait...
								    </div>							    
							</ul>
						</div>
					</div>
				<?php } ?>	

				</div>
			</div>
			<!-- /secondary sidebar --> 			

<!-- create password popup modal -->
<?php $this->load->view('password_management/popup_modal'); ?>
<!-- End code -->	

<!-- load group modal file -->
<?php $this->load->view('password_management/group_modal'); ?>
<!-- End code -->

<!-- load Share password modal file -->
<?php $this->load->view('password_management/share_modal'); ?>
<!-- End code -->			

<!-- contex password js code -->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/password_contex_menu.js?v=<?php echo $this->config->item('curr_ver')?>"></script>
<!-- End code -->			
<script type="text/javascript">
    $('body').addClass('sidebar-xs');
</script>