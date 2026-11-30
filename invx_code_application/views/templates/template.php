<?php

$template_data = array();
$template_data['current_user'] = array();
$template_data['user_session'] = array();


if ($this->auth->is_logged_in()) {
    $template_data['current_user'] = $this->load->get_var("current_user");
    $template_data['user_session'] = $this->session->userdata($this->config->item('session_name'));
}

if (isset($main_content) && !empty($main_content)) {
    $template_data['page_name'] = $main_content;
    if (isset($page_title) && !empty($page_title)) {
        $template_data['page_title'] = $page_title;
    } else {
        $template_data['page_title'] = NULL;
    }

    if (isset($output_data) && !empty($output_data) && is_array($output_data) && count($output_data) > 0) {
        $template_data['output_data'] = $output_data;
    }

    
    //   echo '<pre>';
    //   print_r($template_data);
    //   echo '</pre>';
    //   exit();
    
    $this->load->view('templates/header', $template_data);
    $this->load->view($main_content, $template_data);
    $this->load->view('templates/timesheet_lock_popup', $template_data);
    $this->load->view('templates/common_footer_2', $template_data);
} else {
    $template_data['page_title'] = '404';
    $this->load->view('errors/html/error_404', $template_data);
}
?>