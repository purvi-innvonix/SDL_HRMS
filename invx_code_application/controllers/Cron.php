<?php

class Cron extends CI_Controller {
	// public function __construct() {
	// 	parent::__construct();
	// 	//$this->load->model("cron_m");
	// }
	// public function inout() {
	// 	$message = $cron_code_data = "";
	// 	$this->put_log(__FUNCTION__, __FILE__, __LINE__);

	// 	$cron_code_data = get_cron_code();
	// 	if ($_GET["code"] == $cron_code_data->cron_code) {
	// 		try {
	// 			//$date = date('Y-m-d', strtotime(' -1 day'));
	// 			//$file_name = "INOUT_" . $date . ".json";
	// 			//$file_new_name = "INOUT_R_" . $date . ".json";

	// 			$this->load->helper('directory');
	// 			$in_out_time_path = $this->config->item('in_out_time_path');
	// 			$dir_path = FCPATH . $in_out_time_path;
	// 			$dir_move_path = FCPATH . $in_out_time_path . 'archive/';
	// 			$allfiles = directory_map($dir_path, 1, false);
	// 			$extenstion = ['json', 'JSON'];

	// 			$user_lists = get_user_active_short_list();
	// 			$allfiles = array_diff($allfiles, array('archive/', 'index.html'));
	// 			if (isset($allfiles) && !empty($allfiles)) {
	// 				foreach ($allfiles as $file_name) {
	// 					$file = $dir_path . $file_name;
	// 					$ext = pathinfo($file, PATHINFO_EXTENSION);
	// 					if (in_array($ext, $extenstion) && file_exists($file)) {
	// 						$message .= "File found, ";
	// 						$string = file_get_contents(base_url() . $in_out_time_path . $file_name);
	// 						$jsonRS = json_decode($string, true);
	// 						$attendance_data = array();

	// 						if (isset($jsonRS) && !empty($jsonRS) && is_array($jsonRS)) {
	// 							foreach ($jsonRS as $rs) {
	// 								$out = $in = $total = $date = null;
	// 								$In_Out_Time = new DateTime($rs["In_Out_Time"]);
	// 								$Attn_Dt = new DateTime($rs["Attn_Dt"]);
	// 								$date = $In_Out_Time->format('Y-m-d');
	// 								if ($rs['Mode'] == 'OUT') {
	// 									$out = $In_Out_Time->format('H:i:s');
	// 								} else if ($rs['Mode'] == 'IN') {
	// 									$in = $In_Out_Time->format('H:i:s');
	// 								}

	// 								if (in_array($rs["CardNO"], array_column($attendance_data, 'hrm_card_id'))) {
	// 									$found_key = array_search($rs["CardNO"], array_column($attendance_data, 'hrm_card_id'));
	// 									if ($found_key !== false) {
	// 										$datas = $attendance_data[$found_key]['date'];

	// 										if (in_array($date, array_column($datas, 'date'))) {
	// 											$found_dt_key = array_search($date, array_column($datas, 'date'));
	// 											if ($found_dt_key !== false) {
	// 												$in_out = $attendance_data[$found_key]['date'][$found_dt_key]['in_out'];
	// 												$count_inout = count($in_out) - 1;
	// 												$in_out = $in_out[$count_inout];
	// 												if ($in_out['in'] != null && $in_out['out'] == null && $out != null) {
	// 													$in_time = $attendance_data[$found_key]['date'][$found_dt_key]['in_out'][$count_inout]['in'];
	// 													$attendance_data[$found_key]['date'][$found_dt_key]['in_out'][$count_inout]['out'] = $out;

	// 													$since_start = $In_Out_Time->diff(new DateTime($date . $in_time));
	// 													$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
	// 													$attendance_data[$found_key]['date'][$found_dt_key]['in_out'][$count_inout]['total'] = $total;
	// 												} else {
	// 													$attendance_data[$found_key]['date'][$found_dt_key]['in_out'][] = array('in' => $in, 'out' => $out, 'total' => $total);
	// 												}
	// 											}
	// 										} else {
	// 											$attendance_data[$found_key]['date'][] = array('date' => $date, 'in_out' => array(['in' => $in, 'out' => $out, 'total' => $total]));
	// 										}
	// 									}
	// 								} else {
	// 									$uacc_id = null;
	// 									if (in_array($rs["CardNO"], array_column($user_lists, 'hrm_card_id'))) {
	// 										$found_key_uacc = array_search($rs["CardNO"], array_column($user_lists, 'hrm_card_id'));
	// 										if ($found_key_uacc !== false) {
	// 											$uacc_id = $user_lists[$found_key_uacc]['uacc_id'];
	// 										}
	// 									}

	// 									$attendance_data[] = array('hrm_card_id' => $rs["CardNO"], 'uacc_id' => $uacc_id, 'date' => [['date' => $date, 'in_out' => [['in' => $in, 'out' => $out, 'total' => $total]]]]);
	// 								}
	// 							}

	// 							if (isset($attendance_data) && !empty($attendance_data)) {
	// 								foreach ($attendance_data as $attd) {
	// 									if (!empty($attd['uacc_id'])) {
	// 										if (isset($attd['date']) && !empty($attd['date'])) {
	// 											foreach ($attd['date'] as $date) {
	// 												if (isset($date['in_out']) && !empty($date['in_out'])) {
	// 													$status = 1;
	// 													$found_key_in = array_search("", array_column($date['in_out'], 'in'));
	// 													$found_key_out = array_search("", array_column($date['in_out'], 'out'));
	// 													if ($found_key_in !== false || $found_key_out !== false) {
	// 														$status = 0;
	// 													}
	// 													$this->db->where('uacc_id', $attd['uacc_id']);
	// 													$this->db->where('date', $date['date']);
	// 													$this->db->delete('in_out_time');

	// 													foreach ($date['in_out'] as $time) {
	// 														$row = [
	// 															'uacc_id' => $attd['uacc_id'],
	// 															'hrm_card_id' => $attd['hrm_card_id'],
	// 															'date' => $date['date'],
	// 															'in_time' => $time['in'],
	// 															'out_time' => $time['out'],
	// 															'total_time' => $time['total'],
	// 															'status' => $status,
	// 															'created_date' => date("Y-m-d H:i:s"),
	// 															'updated_date' => date("Y-m-d H:i:s"),
	// 														];
	// 														$this->db->insert("in_out_time", $row);
	// 													}
	// 												}
	// 											}
	// 										}
	// 									}
	// 								}
	// 								$message .= "Added " . $file_name . " file data, ";
	// 								chmod($dir_path . $file_name, 0755);
	// 								chmod($dir_move_path, 0755);
	// 								copy($dir_path . $file_name, $dir_move_path . $file_name);
	// 								unlink($dir_path . $file_name);
	// 							} else {
	// 								$message .= "No any In-Out data found,";
	// 							}
	// 						} else {
	// 							$message .= "Something went wrong in Json file.";
	// 						}
	// 					} else {
	// 						$message .= "No such any json file found.";
	// 					}
	// 				}
	// 			} else {
	// 				$message .= "No such any json file found.";
	// 			}
	// 		} catch (Exception $e) {

	// 		}

	// 		echo $message;
	// 		$user_data = array(
	// 			'date' => date('Y-m-d'),
	// 			'text' => $message,
	// 			'datetimess' => date("Y-m-d H:i:s"),
	// 		);
	// 		$this->db->insert("cron_call", $user_data);
	// 	}
	// 	exit;
	// }

	// public function inout_archive() {
	// 	$this->put_log(__FUNCTION__, __FILE__, __LINE__);
	// 	$message = $cron_code_data = "";
	// 	$cron_code_data = get_cron_code();
	// 	if ($_GET["code"] == $cron_code_data->cron_code) {
	// 		try {
	// 			$date = date('Y-m-d', strtotime('-2 month'));
	// 			$this->db->select("*");
	// 			$this->db->from('in_out_time t1');
	// 			$this->db->where('t1.date <=', $date);
	// 			$sql_query = $this->db->get();
	// 			if ($sql_query->num_rows() > 0) {
	// 				$return_data = $sql_query->result_array();
	// 				$this->db->trans_begin();
	// 				foreach ($return_data as $row) {
	// 					$id = $row['id'];
	// 					unset($row['id']);
	// 					$this->db->insert("in_out_time_archive", $row);

	// 					$this->db->where('id', $id);
	// 					$this->db->delete('in_out_time');
	// 				}
	// 				if ($this->db->trans_status() === FALSE) {
	// 					$this->db->trans_rollback();
	// 				} else {
	// 					$this->db->trans_commit();
	// 				}
	// 				$message .= "IN-OUT Data archived successfully before this date" . $date;
	// 			} else {
	// 				$message .= "IN-OUT Data not found for archive " . $date;
	// 			}
	// 		} catch (Exception $e) {
	// 		}
	// 		echo $message;
	// 		$user_data = array(
	// 			'date' => date('Y-m-d'),
	// 			'text' => $message,
	// 			'datetimess' => date("Y-m-d H:i:s"),
	// 		);
	// 		$this->db->insert("cron_call", $user_data);
	// 	}
	// 	exit;
	// }

	// public function applicant_archive() {
	// 	$this->put_log(__FUNCTION__, __FILE__, __LINE__);
	// 	$message = $cron_code_data = "";
	// 	$cron_code_data = get_cron_code();
	// 	if ($_GET["code"] == $cron_code_data->cron_code) {
	// 		try {
	// 			$date = date('Y-m-d', strtotime('-2 month'));
	// 			$this->db->select("*");
	// 			$this->db->from('candidate_apply');
	// 			$this->db->where('date(canda_created_date) <=', $date);
	// 			$sql_query = $this->db->get();
	// 			if ($sql_query->num_rows() > 0) {
	// 				$return_data = $sql_query->result_array();
	// 				$this->db->trans_begin();
	// 				foreach ($return_data as $row) {
	// 					$id = $row['id'];
	// 					unset($row['id']);
	// 					$this->db->insert("candidate_apply_archive", $row);

	// 					$this->db->where('canda_id', $id);
	// 					$this->db->delete('candidate_apply');
	// 				}
	// 				if ($this->db->trans_status() === FALSE) {
	// 					$this->db->trans_rollback();
	// 				} else {
	// 					$this->db->trans_commit();
	// 				}
	// 				$message .= "Applicant Data archived successfully before this date" . $date;
	// 			} else {
	// 				$message .= "Applicant Data not found for archive " . $date;
	// 			}
	// 		} catch (Exception $e) {
	// 		}
	// 		echo $message;
	// 		$user_data = array(
	// 			'date' => date('Y-m-d'),
	// 			'text' => $message,
	// 			'datetimess' => date("Y-m-d H:i:s"),
	// 		);
	// 		$this->db->insert("cron_call", $user_data);
	// 	}
	// 	exit;
	// }

	// public function put_log($function, $errorfilename, $line) {
	// 	$filename = "logs.txt";
	// 	$file = fopen($filename, "a");
	// 	if ($file == false) {
	// 		echo ("Error in opening new file");
	// 		exit();
	// 	}
	// 	fwrite($file, "<br />Log Stored for " . $errorfilename . " for Method " . $function . " Line " . $line);
	// 	fclose($file);
	// }
}