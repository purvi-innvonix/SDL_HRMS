<?php 

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Generate_tds extends My_CI_controller{

    public function __construct(){
        parent::__construct();
        if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("administrative/generate_tds_m");

		$this->load->library('form_validation');
	
		if (!($this->auth->is_privileged($this->generate_tds_m->cnt["privilege_key"], $this->generate_tds_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    public function index() {
		$cnt = $this->generate_tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = NULL;
      
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$preference_setting = get_preference_setting();
			$quarter_year_limit = $preference_setting['quarter_year_limit'];
			$start_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));
			$count = 0;
			$temp = 0;
			$year_list = array();
			$quarter_temp = array();
			$current_year = date('Y');
			if(in_array(date('m'), [1,2,3])){
				$current_year = $current_year - 1;
			}
			$quarter_array = array_combine(range($current_year, $start_quarter), range($current_year, $start_quarter));

			foreach ($quarter_array as $key => $value) {
				$quarter_temp[$count] = $value;
				$count++;
			}

			foreach ($quarter_temp as $key => $value) {
				$year_list[$temp] = $value . ' - ' . ($value + 1);
				$temp++;
			}
			if (isset($_GET) && !empty($_GET)) {
				$quarter = (isset($_GET['financialyear'])) ? $_GET['financialyear'] : '';
				$show_quarter = str_replace(' ', '', $quarter);
			} else {
				$show_quarter = str_replace(' ', '', $year_list[0]);
			}

			if($show_quarter){
				$getYear = explode("-",$show_quarter);
				
				if($getYear){
					$startYear = $getYear[0];
					$endYear = $getYear[1];
				}
			}
			if($_GET["tds_uacc_id"]){
				$uacc_id = $_GET["tds_uacc_id"];
				$output_data["view_data"] = $this->generate_tds_m->get_all_tds_user_detail($uacc_id ,$startYear, $endYear);
			}else{
				$output_data["view_data"] = $this->generate_tds_m->get_all_tds_user_detail(NULL,$startYear, $endYear);
			}
			// echo "<pre>";
			// print_r($output_data["view_data"]);die;
		
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		
		$output_data["year_list"] = $year_list;
		$output_data["tds_uacc_id"] = $uacc_id;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		
		$data['main_content'] = "administrative/generate_tds_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put() {
		$cnt = $this->generate_tds_m->cnt;
        $cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$success = NULL;  
		$is_success = FALSE;
		$editableData = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			  $amount = isset($_POST['tds_amount']) ? $_POST['tds_amount'] :'';
			  $uacc_id= isset($_POST['uacc_id']) ?  $_POST['uacc_id'] :'';
			  $editid= isset($_POST['editid']) ? $_POST['editid'] :'';
			  $startYear= isset($_POST['tds_startyear_id']) ? $_POST['tds_startyear_id'] :'';
			  $endYear= isset($_POST['tds_endyear_id']) ? $_POST['tds_endyear_id'] :'';
			  $editableData= isset($_POST['editableData']) ? $_POST['editableData'] :'';
			  $message = NULL;
			  $is_success = FALSE;
			  if (empty($editid)) {
					$result = $this->generate_tds_m->update_amount($uacc_id, NULL, $amount, $startYear, $endYear , $editableData);
					if ($result) {
						$message = "All months TDS has been created.";
						$is_success = TRUE;
					} else {
						$message = "Failed to update All months TDS!";				
					}
					$this->auth->clear_messages();
					echo json_encode(array("is_success" => $is_success, "message" => $message));
					return;   
			  }else{
					$result = $this->generate_tds_m->update_amount($uacc_id, $editid ,$amount);
					if ($result) {
						$is_success = TRUE;
						$message = "TDS amount updated successfully!";
					} else {
						$message = "Failed to update TDS amount!";
					}
				
					$this->auth->clear_messages();
					echo json_encode(array("is_success" =>$is_success, "message" => $message));
					return;
			  }
			}else{
				echo json_encode(array("is_success" => $is_success, "message" => $message));
				return;  
			}
		}else{
			echo json_encode(["is_success" => false, "message" => "Unauthorized access"]);
			return;
		}

	}

	public function generteTDSData(){
		$start_year = $_GET['start'];
		$endYear = $_GET['end'];
		$return = FALSE;

		$sql_select = array("t1.uacc_id");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.is_admin', FALSE);
		$user_list = $this->db->get()->result_array();

		if($user_list){
			$return = GenerateTDSYear($start_year, $endYear , $user_list , NULL);
		}else{
			echo "Failed to generate data";die;
		}

		if($return == TRUE){
			echo "TDS data generated succesfully";die;
		}
	}
	
}
?>