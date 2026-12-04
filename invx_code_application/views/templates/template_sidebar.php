<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$cnt_settings = $this->config->item("cnt_settings");
$sing_url = '';
if (isset($current_user['profile_picture']) && !is_null($current_user['profile_picture'])) {
	$sing_url = base_url() . $this->config->item("profile_path") . $current_user['profile_picture'];
} else {
	$sing_url = base_url() . "assets/images/" . "pic_profile.jpg";
}
if ($this->auth->is_admin()) {
	$sing_url = base_url() . "assets/images/" . "pic_profile.jpg";
}
?>
<!-- sidebar menu -->
<!-- Main sidebar -->
<div class="sidebar sidebar-main scroll-main-css">
	<div class="sidebar-content scrollcss">

	<!-- User menu -->
	<!-- <div class="sidebar-user">
		<div class="category-content">
			<div class="media">
				<a href="#" class="media-left"><img src="<?php echo $sing_url; ?>" class="img-circle img-sm" alt=""></a>
				<div class="media-body">
					<span class="media-heading text-bold user-name"><?php echo ucwords($current_user["first_name"] . " " . $current_user["last_name"]); ?></span> -->
					<!-- <div class="text-size-mini text-muted">
						<i class="icon-pin text-size-small"></i> &nbsp;A'bad, Gujrat
					</div> -->
				<!-- </div>
			</div>
		</div>
	</div> -->
	<!-- /user menu -->


	<!-- User menu -->
	<div class="sidebar-user">
		<div class="category-content">
			<div class="media">
				<a href="#" class="media-left"><img src="<?php echo $sing_url; ?>" class="img-circle img-sm" alt=""></a>
				<div class="media-body">
					<span class="media-heading text-bold user-name"><?php echo ucwords($current_user["first_name"] . " " . $current_user["last_name"]); ?></span>
					<!-- <div class="text-size-mini text-muted">
						<i class="icon-pin text-size-small"></i> &nbsp;A'bad, Gujrat
					</div> -->
				</div>
			</div>
		</div>
	</div>
	<!-- /user menu -->


		<!-- Main navigation -->
		<div class="sidebar-category sidebar-category-visible">
			<div class="category-content ">
				<ul class="navigation navigation-main navigation-accordion">
					<!-- Main -->

					<li class="">
						<a href="<?php echo base_url_cnt(); ?>"><i class="icon-home2"></i>
                    	<span><?php echo custom_excerpt("Dashboard", SIDEBAR_TITLE_LENGTH); ?></span></a>
					</li>


<?php
$cnt_settings1 = get_site_menu();
if (isset($cnt_settings1) && !empty($cnt_settings1) && count($cnt_settings1) > 0) {

	$active_menu_key = $this->load->get_var("active_menu_key");
	$is_active_menu_update = boolval($this->load->get_var("is_active_menu_update"));
	foreach ($cnt_settings1 as $key => $value) {
		$is_menu = ((isset($value["is_menu"]) && boolval($value["is_menu"])) ? boolval($value["is_menu"]) : FALSE);
		$is_update = ((isset($value["is_update"]) && boolval($value["is_update"])) ? boolval($value["is_update"]) : FALSE);
		$url = ((isset($value["url"]) && !empty($value["url"])) ? $value["url"] : NULL);
		$privilege_key = ((isset($value["privilege_key"]) && !empty($value["privilege_key"])) ? $value["privilege_key"] : NULL);
		$privilege_require = ((isset($value["privilege_require"]) && !empty($value["privilege_require"])) ? $value["privilege_require"] : NULL);
		$full_title = ((isset($value["full_title"]) && !empty($value["full_title"])) ? $value["full_title"] : NULL);
		$short_title = ((isset($value["short_title"]) && !empty($value["short_title"])) ? $value["short_title"] : NULL);
		$icon = ((isset($value["icon"]) && !empty($value["icon"])) ? $value["icon"] : NULL);
		$active_menu = ((isset($value["active_menu"]) && !empty($value["active_menu"])) ? $value["active_menu"] : array());
		$child = ((isset($value["child"]) && !empty($value["child"])) ? $value["child"] : NULL);
		$is_current = FALSE;
		$is_update_menu = FALSE;

		if ($is_active_menu_update && $is_update) {
			if (isset($active_menu, $active_menu_key) && !empty($active_menu_key) && !empty($active_menu) && count($active_menu) > 0) {
				if (in_array($active_menu_key, $active_menu)) {
					$is_update_menu = TRUE;
					$url = current_full_url();
				}
			}
		}

		if (($is_menu || $is_update_menu) && $this->auth->is_privileged($privilege_key, $privilege_require)) {
			if (isset($active_menu, $active_menu_key) && !empty($active_menu_key) && !empty($active_menu) && count($active_menu) > 0) {
				if (in_array($active_menu_key, $active_menu)) {
					$is_current = TRUE;
				}
			}
			if (isset($child) && !empty($child)) {
				?>
                            <li <?php echo (($is_current) ? 'class="active"' : NULL); ?>>
                                <a title="<?php echo ucwords($full_title); ?>">
                                    <?php if ($icon) {?>
                                        <i class="<?php echo $icon; ?>"></i>
                                    <?php }?>
                                    <span><?php echo custom_excerpt(ucwords($full_title), SIDEBAR_TITLE_LENGTH); ?></span>
                                </a>
                                <ul <?php echo (($is_current) ? 'style="display: block;"' : NULL); ?>>
                                    <?php display_menu_child_node($child);?>
                                </ul>
                            </li>
                            <?php
} else {
				?>
                            <li <?php echo (($is_current) ? 'class="active"' : NULL); ?>>
                                <a title="<?php echo ucwords($full_title); ?>" href="<?php echo $url; ?>">
                                    <?php if ($icon) {?>
                                        <i class="<?php echo $icon; ?>"></i>
                                    <?php }?>
                                    <span><?php echo custom_excerpt(ucwords($full_title), SIDEBAR_TITLE_LENGTH); ?></span>
                                </a>
                            </li>
                            <?php
}
		}
	}
} else {
	?>
                <?php
}
?>






				</ul>
			</div>
		</div>
		<!-- /main navigation -->
	</div>
</div>
<!-- /main sidebar -->