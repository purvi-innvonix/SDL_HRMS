<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Update_ytd extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
	}

    //function need to call
    /*public function index(){
        $is_admin = $this->auth->is_admin();
        if($is_admin){
            $user_list = $this->get_jan_sal_gen_user();
            if($user_list){
                $this->get_update_total_in_ytd($user_list);
            }
        }else{
            $this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
        }
    }*/

    //Get january-2021 salary generated user list
    /*public function get_jan_sal_gen_user(){
        //get 01-2021 data
        $return_data = NULL;
        $this->db->select('uacc_id');
        $this->db->from('salary_master');
        $this->db->where("salm_month_id", 01);
        $this->db->where("salm_year_id", 2021);
        $this->db->order_by("salm_employee_name", "asc");
        $sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
       return $return_data;
    }*/

    //get and update total ytd fields from 04-2020 to 01-2021
    /*public function get_update_total_in_ytd($user_list){
        if($user_list){
            $generate_y = 2021;
            $generate_pre_y = 2020;
            $generate_m = 01;
            $generate_pre_m = 04;
            //Get 04-2020 to 01-2021 month data
            $count = 1;
            foreach ($user_list as $key => $u) {
                $uacc_id = NULL;
                $update_sal_record = array();
                $get_ear_basic = $get_ear_conveyance = $get_ear_hra = $get_ear_lta = $get_ear_medical = $get_ear_special = $get_ear_perform_allow = $get_ear_perform_bonus = $get_ear_deduction_credit = $get_ear_el_encash_amount = $get_ear_professional_tax = $get_ear_provident_fund = $get_ear_leave_ded = 0;

                $uacc_id = $u['uacc_id'];

                //Get 04-2020 to 01-2021 Record
                $this->db->select('*');
                $this->db->from('salary_master');
                $this->db->where("uacc_id", $uacc_id);
                $where = '((salm_year_id = ' . $generate_y . ' AND salm_month_id <= ' . $generate_m . ') OR (salm_year_id = ' . $generate_pre_y . ' AND salm_month_id >= ' .$generate_pre_m. '))';
                $this->db->where($where);
                $temp_total_credited_amount = $this->db->get();
                if ($temp_total_credited_amount->num_rows() > 0) {
                    $total_credited_amount = $temp_total_credited_amount->result_array();
                    foreach ($total_credited_amount as $key => $value) {
                        $get_ear_basic += $value['salm_ear_basic'];
                        $get_ear_hra += $value['salm_ear_hra'];
                        $get_ear_lta += $value['salm_ear_lta'];
                        $get_ear_conveyance += $value['salm_ear_conveyance'];
                        $get_ear_medical += $value['salm_ear_medical'];
                        $get_ear_special += $value['salm_ear_special'];
                        $get_ear_perform_allow += $value['salm_ear_perform_allow'];
                        $get_ear_perform_bonus += $value['salm_ear_perform_bonus'];
                        $get_ear_deduction_credit += $value['salm_ear_deduction_credit'];
                        $get_ear_el_encash_amount += $value['salm_ear_el_encash_amount'];
                        $get_ear_professional_tax += $value['salm_ded_professional_tax'];
                        $get_ear_provident_fund += $value['salm_ded_provident_fund'];
                        $get_ear_leave_ded += $value['salm_ded_leave_ded'];
                    }

                    $update_sal_record = array(
                        'salm_total_basic' => $get_ear_basic,
                        'salm_total_hra' => $get_ear_hra,
                        'salm_total_lta' => $get_ear_lta,
                        'salm_total_conveyance' => $get_ear_conveyance,
                        'salm_total_medical' => $get_ear_medical,
                        'salm_total_special' => $get_ear_special,
                        'salm_total_perform_allow' => $get_ear_perform_allow,
                        'salm_total_perform_bonus' => $get_ear_perform_bonus,
                        'salm_total_deduction_credit' => $get_ear_deduction_credit,
                        'salm_total_encash_amount' => $get_ear_el_encash_amount,
                        'salm_total_professional_tax' => $get_ear_professional_tax,
                        'salm_total_provident_fund' => $get_ear_provident_fund,
                        'salm_total_leave_ded' => $get_ear_leave_ded,
                    );

                    $this->db->where("salm_year_id", $generate_y);
                    $this->db->where("salm_month_id", $generate_m);
                    $this->db->where("uacc_id", $uacc_id);
                    if($this->db->update('salary_master', $update_sal_record)){
                        echo $count. "---". $uacc_id ."<br/>";
                    }
                } 
                $count++;
            }
        }
    }*/

    //Generate salary slip for single user
    public function pay_slip_single_user(){
        $return_value = FALSE;
        try {
            $uacc_id = 162;
            $generate_y = 2020;
            $generate_m = 12;
            $user_active_value = get_user_profile($uacc_id);
            $first_name = ucfirst($user_active_value["first_name"]);
            $last_name = ucfirst($user_active_value["last_name"]);

            $this->db->select('*');
            $this->db->from('salary_master');
            $this->db->where("uacc_id", $uacc_id);
            $this->db->where("salm_year_id", $generate_y);
            $this->db->where("salm_month_id", $generate_m);
            $temp_salary_master_data1 = $this->db->get();
            if ($temp_salary_master_data1->num_rows() > 0) {
                $this->load->library('Pdf');
                $salary_master_data = $temp_salary_master_data1->row_array();
                $user_documents_path = $this->config->item("user_documents_path");

                $desination_path = $user_documents_path . $generate_y . "/";
                if (!file_exists($desination_path)) {
                    mkdir($desination_path);
                }
                $desination_path = $desination_path . $generate_m . "/";
                if (!file_exists($desination_path)) {
                    mkdir($desination_path);
                }
                $desination_path = $desination_path . $uacc_id . "-" . $first_name . "-" . $last_name . ".pdf";
                if (file_exists($desination_path)) {
                    unlink($desination_path);
                }
                $pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
                $pdf->SetPrintHeader(false);
                $pdf->SetPrintFooter(false);
                $pdf->SetTitle('Innvonix Techonology');
                //$pdf->SetHeaderMargin(30);
                $pdf->SetTopMargin(10);
                $pdf->setFooterMargin(20);
                $pdf->SetAutoPageBreak(true);
                $pdf->SetAuthor("Salary slip " . $salary_master_data["salm_month_year_title"] . ' - Innvonix Techonology');
                $pdf->SetDisplayMode('real', 'default');
                $pdf->SetFont('helvetica', '', 10);
                $pdf->AddPage();
                $html = $this->load->view('templates/salary_temp_tpl', $salary_master_data, TRUE);
                // output the HTML content
                $pdf->writeHTML($html, true, false, true, false, '');
                $pdf->Output(FCPATH . $desination_path, 'F');
                $return_value = true;
            }
            if ($return_value) {
                echo "Salary slip has been generated";exit;
            } else {
                echo "Error into generating salary";exit;
            }
        } catch (Exception $exc) {
            echo "ERROR";exit;
        }
    }

}