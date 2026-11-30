<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Seminar_m extends CI_Model {

	public function __construct() {
		parent::__construct();
	}

	public function post() {
		if(isset($_POST)){
			try {
				$return_value = FALSE;
				$this->db->trans_begin();

				$email_id = $this->input->post("email");
				$this->db->select('canda_id');
				$this->db->where('canda_email', $email_id);
				$this->db->from('candidate_apply');
				$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$result = $sql_query->row();
						$seminar_id = $result->canda_id;
							$user_data = array(
								"canda_first_name" => $this->input->post("firstName"),
								'canda_last_name' => $this->input->post("lastName"),
								'canda_email' => $this->input->post("email"),
								'canda_contact_number' => $this->input->post("contactno"),
								'canda_gender' => $this->input->post("gender"),
								'canda_apply_for' => $this->input->post("canda_apply_for"),
								'canda_relevant_exp_year' => ($this->input->post("exp_year") != "" ? $this->input->post("exp_year") : NULL),
								'canda_relevant_exp_month' => ($this->input->post("exp_month") != "" ? $this->input->post("exp_month") : NULL),
								'canda_linkedin_profile' => $this->input->post("linkedin_profile"),
								"canda_status" => 12,
								"canda_updated_date" => date("Y-m-d H:i:s"),
								"canda_is_delete" => FALSE,
								"canda_is_website" => FALSE,
							);

							$this->db->where('canda_id',$seminar_id);
							$this->db->update('candidate_apply', $user_data);
					}else{

						$user_data = array(
							"canda_first_name" => $this->input->post("firstName"),
							'canda_last_name' => $this->input->post("lastName"),
							'canda_email' => $this->input->post("email"),
							'canda_contact_number' => $this->input->post("contactno"),
							'canda_gender' => $this->input->post("gender"),
							'canda_apply_for' => $this->input->post("canda_apply_for"),
							'canda_relevant_exp_year' => ($this->input->post("exp_year") != "" ? $this->input->post("exp_year") : NULL),
							'canda_relevant_exp_month' => ($this->input->post("exp_month") != "" ? $this->input->post("exp_month") : NULL),
							'canda_linkedin_profile' => $this->input->post("linkedin_profile"),
							"canda_status" => 12,
							"canda_created_date" => date("Y-m-d H:i:s"),
							"canda_updated_date" => date("Y-m-d H:i:s"),
							"canda_is_delete" => FALSE,
							"canda_is_website" => FALSE,
						);

						$this->db->insert("candidate_apply", $user_data);

					}

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into saving");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			} catch (Exception $e) {
				echo $e->getMessage();
			}	
		}
	}

	public function seminar_status(){
		$return_data = FALSE;
		$sql_select = array("seminar_link_status");
		$this->db->select($sql_select);
		$this->db->where('seminar_link_status', TRUE);
		$this->db->where('pref_id', 1);
		$this->db->from('preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = TRUE;
		}
		return $return_data;
	}
	
}	
?>