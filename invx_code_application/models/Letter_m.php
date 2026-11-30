<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Letter_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_5";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = $this->cnt["assets_key"];
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('letter_management');
			$this->db->where("letm_id", $id);
			$this->db->where("letm_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.letm_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.letm_id', $id);
		}
		$this->db->from('letter_management t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post($modal_data = NULL) {
		$return_value = FALSE;

		if (isset($modal_data) && intval($modal_data)) {
			$return_value = FALSE;
			$is_admin = $this->auth->is_admin();
			$user_id = $this->current_user["uacc_id"];

			$assets_list = $modal_data["assets_list"];
			$attribute_list = $modal_data["attribute_list"];
			$is_assets_available = $modal_data["is_assets_available"];
			$attribute_input_data = array();

			$letter_template = $modal_data["letter_template"];

			if (isset($attribute_list) && !empty($attribute_list)) {
				foreach ($attribute_list as $attr_key => $attr_value) {
					$field = strval($attr_value["aatb_id"]);
					$field_value = NULL;
					foreach ($_POST as $post_key => $post_value) {
						if (intval($field) === intval($post_key)) {
							$field_value = strval($this->input->post($field));
						}
					}
					array_push($attribute_input_data, array('field' => $field, 'field_value' => $field_value, 'field_user_key' => $attr_value["aatb_user_key"]));
				}
			}

			$user_data = array(
				'letm_title' => $this->input->post("letm_title"),
				'letm_letr_id' => $this->input->post("letm_letr_id"),
				'letm_uacc_id' => $this->input->post("letm_uacc_id"),
				'letm_created_by' => $user_id,
				'letm_updated_by' => $user_id,
				"letm_created_date" => date("Y-m-d H:i:s"),
				"letm_updated_date" => date("Y-m-d H:i:s"),
				'letm_assets_attribute_value' => serialize($attribute_input_data),
				"letm_is_active" => TRUE,
			);

			$return_value = $this->db->insert("letter_management", $user_data);
			$insert_id = $this->db->insert_id();
			if ($return_value) {
				if (isset($letter_template, $insert_id) && !empty($letter_template) && !empty($insert_id)) {
					if ($this->generate_letter_pdf($letter_template, $insert_id)) {
						$this->auth->set_status_message("letter pdf has been created");
					} else {
						$this->auth->set_error_message("Unable to update letter pdf information");
					}
				}
			} else {
				$this->auth->set_error_message("Server has been encounter an error during adding information");
				$return_value = false;
			}
		} else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}
		return $return_value;
	}

	function put($modal_data = NULL) {
		if (isset($modal_data) && intval($modal_data)) {
			$return_value = FALSE;
			$is_admin = $this->auth->is_admin();
			$user_id = $this->current_user["uacc_id"];

			$put_id = $modal_data["put_id"];
			$assets_list = $modal_data["assets_list"];
			$attribute_list = $modal_data["attribute_list"];
			$is_assets_available = $modal_data["is_assets_available"];
			$attribute_input_data = array();

			$letter_template = $modal_data["letter_template"];

			if (isset($attribute_list) && !empty($attribute_list)) {
				foreach ($attribute_list as $attr_key => $attr_value) {
					$field = strval($attr_value["aatb_id"]);
					$field_value = NULL;
					foreach ($_POST as $post_key => $post_value) {
						if (intval($field) === intval($post_key)) {
							$field_value = strval($this->input->post($field));
						}
					}
					array_push($attribute_input_data, array('field' => $field, 'field_value' => $field_value, 'field_user_key' => $attr_value["aatb_user_key"]));
				}
			}

			$user_data = array(
				'letm_title' => $this->input->post("letm_title"),
				'letm_uacc_id' => $this->input->post("letm_uacc_id"),
				'letm_updated_by' => $user_id,
				"letm_updated_date" => date("Y-m-d H:i:s"),
				'letm_assets_attribute_value' => serialize($attribute_input_data),
			);

			$this->db->where('letm_id', $put_id);
			$return_value = $this->db->update("letter_management", $user_data);
			if ($return_value) {
				if (isset($letter_template, $put_id) && !empty($letter_template) && !empty($put_id)) {
					if ($this->generate_letter_pdf($letter_template, $put_id)) {
						$this->auth->set_status_message("letter pdf information has been updated");
					} else {
						$this->auth->set_error_message("Unable to update letter pdf information");
					}
				}
			} else {
				$this->auth->set_error_message("Server has been encounter an error during adding information");
				$return_value = false;
			}
		} else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}

		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'letm_updated_by' => $user_id,
				"letm_updated_date" => date("Y-m-d H:i:s"),
				"letm_is_active" => FALSE,
			);

			$this->db->where('letm_id', $id);
			$this->db->update('letter_management', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

	function generate_letter_pdf($letter_template, $letter_template_data_id) {
		$return_value = FALSE;
		if (isset($letter_template, $letter_template_data_id) && !empty($letter_template_data_id) && !empty($letter_template_data_id)) {
			$letter_template_data = $this->index($letter_template_data_id);
			if (isset($letter_template_data) && !empty($letter_template_data)) {

				try {

					$letter_template_data = $letter_template_data[0];
					$this->load->library('Pdf');
					$this->load->library('parser');
					$user_letters_path = $this->config->item("user_letters_path");
					$parser_data = array();

					$letm_assets_attribute_value = unserialize($letter_template_data['letm_assets_attribute_value']);
					$parser_data += $letter_template_data;
					if (isset($letm_assets_attribute_value) && !empty($letm_assets_attribute_value)) {
						foreach ($letm_assets_attribute_value as $v_key => $v_value) {
							if (isset($v_value['field_user_key']) && !empty($v_value['field_user_key'])) {
								$parser_data[$v_value['field_user_key']] = $v_value["field_value"];
							}
						}
					}

					$message_string = $this->parser->parse_string($letter_template["letr_message"], $parser_data, TRUE);

					$desination_path = $user_letters_path . $letter_template_data["letm_id"] . ".pdf";
					if (file_exists($desination_path)) {
						unlink($desination_path);
					}

					$preference = get_preference_setting();
					$smtp_name = $preference['smtp_name'];

					$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
					$pdf->SetPrintHeader(false);
					$pdf->SetPrintFooter(false);
					$pdf->SetTitle($letter_template_data["letm_title"] . ' - ' . $smtp_name);
					//$pdf->SetHeaderMargin(30);
					$pdf->SetTopMargin(10);
					$pdf->setFooterMargin(20);
					$pdf->SetAutoPageBreak(true);
					$pdf->SetAuthor($smtp_name);
					$pdf->SetDisplayMode('real', 'default');
					$pdf->SetFont('helvetica', '', 10);
					$pdf->AddPage();

					$pdf->writeHTML($message_string, true, false, true, false, '');
					//ob_flush();
					//ob_end_clean();
					//$pdf->Output('example_001.pdf', 'I');
					$pdf->Output(FCPATH . $desination_path, 'F');
					$return_value = true;
				} catch (Exception $exc) {
					$return_value = FALSE;
				}
			}
		}
		return $return_value;
	}

}
