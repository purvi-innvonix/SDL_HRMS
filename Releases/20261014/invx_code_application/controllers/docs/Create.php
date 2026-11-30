<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Create extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('documents');
		$this->load->model("docs/create_m");
		$this->load->model("docs/share_m");
		$this->load->model("docs/other_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		
		$employee_ndocs_request = ($this->router->fetch_method() === 'page_filter_data' && $this->input->is_ajax_request() && (int) $this->input->post('employee_uacc_id') > 0);
		if (!$employee_ndocs_request && !($this->auth->is_privileged($this->create_m->cnt["privilege_key"], $this->create_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// Convert an internal document path (which contains folder slugs) into a readable folder path.
	private function document_history_path_label($path) {
		$path = trim((string) $path, '/');
		if ($path === '') {
			return 'Root';
		}

		$is_ndocs = strpos($path . '/', 'documents/ndocs/') === 0;
		$root_path = $is_ndocs ? 'documents/ndocs' : 'documents/project-documents';
		$labels = array();
		$current_path = $path;

		while (strpos($current_path, $root_path) === 0 && $current_path !== $root_path) {
			$this->db->select('name');
			$this->db->from('document_masters');
			$this->db->where('type', FALSE);
			// Deleted folders are included so older history remains readable.
			$this->db->where("CONCAT(path, slug) = " . $this->db->escape($current_path), NULL, FALSE);
			$folder = $this->db->get()->row();
			if ($folder && !empty($folder->name)) {
				array_unshift($labels, $folder->name);
			}
			$current_path = dirname($current_path);
		}

		array_unshift($labels, $is_ndocs ? 'NDocs' : 'Project Documents');
		return implode(' / ', $labels);
	}

	// Return the readable name of the folder an activity happened in, as it was named AT the time of the event.
	// Falls back to the currently-viewed document name when no parent id is recorded.
	private function document_history_parent_name($parent_id, $fallback_name = NULL, $at_datetime = NULL) {
		$parent_id = (int) $parent_id;
		if ($parent_id > 0) {
			// Deleted folders are included so their children's history stays readable.
			$this->db->select('name');
			$this->db->from('document_masters');
			$this->db->where('id', $parent_id);
			$folder = $this->db->get()->row();
			if ($folder && !empty($folder->name)) {
				$current_name = $folder->name;

				// If a timestamp is given and the rename log is available, resolve the
				// historical name: walk all renames for this folder in chronological order
				// and find which name was active at $at_datetime.
				if (!empty($at_datetime)
					&& $this->db->table_exists('document_activity_logs')
					&& $this->db->field_exists('old_item_name', 'document_activity_logs')
				) {
					$this->db->select('item_name, old_item_name, created_date');
					$this->db->from('document_activity_logs');
					$this->db->where('document_id', $parent_id);
					$this->db->where('action', 'renamed');
					$this->db->order_by('created_date', 'ASC');
					$renames = $this->db->get()->result_array();

					if (!empty($renames)) {
						// Before the first ever rename, the folder had the old_item_name of that rename.
						$name_at_time = !empty($renames[0]['old_item_name']) ? $renames[0]['old_item_name'] : $current_name;
						foreach ($renames as $rename) {
							if ($rename['created_date'] <= $at_datetime) {
								// This rename had already happened by the event time — adopt its new name.
								$name_at_time = $rename['item_name'];
							} else {
								break;
							}
						}
						return $name_at_time;
					}
				}

				return $current_name;
			}
		}
		return !empty($fallback_name) ? $fallback_name : 'this folder';
	}

	// Return the recorded create and last-update activity for a document or folder.
	public function document_history() {
		$is_success = FALSE;
		$message = NULL;
		$response = array();
		$current_user = $this->create_m->current_user['uacc_id'];

		if (!$this->input->is_ajax_request()) {
			redirect(base_url());
			return;
		}

		header('Content-Type: application/json');
		$doc_id = (int) $this->input->post('doc_id');
		if ($doc_id <= 0) {
			echo json_encode(array('is_success' => FALSE, 'msg_string' => 'Invalid document.'));
			return;
		}

		$this->db->select("t1.id, t1.name, t1.type, t1.uacc_id, t1.created_date, t1.updated_date, CONCAT(created_user.first_name, ' ', created_user.last_name) AS created_by_name, CONCAT(updated_user.first_name, ' ', updated_user.last_name) AS updated_by_name", FALSE);
		$this->db->from('document_masters t1');
		$this->db->join('user_accounts created_user', 'created_user.uacc_id = t1.created_by', 'left');
		$this->db->join('user_accounts updated_user', 'updated_user.uacc_id = t1.updated_by', 'left');
		$this->db->where('t1.id', $doc_id);
		$this->db->where('t1.is_delete', FALSE);
		$document = $this->db->get()->row();

		if (!$document) {
			$message = 'Document not found.';
		} elseif (!$this->auth->is_admin() && (int) $document->uacc_id !== (int) $current_user) {
			$message = $this->config->item('access_right_msg');
		} else {
			$response[] = array(
				'action' => 'Created',
				'user_name' => !empty($document->created_by_name) ? trim($document->created_by_name) : 'Unknown user',
				'event_date' => $document->created_date,
				'item_name' => 'this ' . ((int) $document->type === 0 ? 'folder' : 'file'),
			);
			if ($this->db->table_exists('document_activity_logs')) {
				// Select the table's actual columns so databases created before old_item_name remain compatible.
				$this->db->select("t1.*, t1.created_date AS event_date, CONCAT(t2.first_name, ' ', t2.last_name) AS user_name", FALSE);
				$this->db->from('document_activity_logs t1');
				$this->db->join('user_accounts t2', 't2.uacc_id = t1.performed_by', 'left');
				// Each item owns its timeline (renamed, deleted, moved).
				// 'created' events are intentionally excluded from the item's own history because
				// they are only meant to appear on the parent folder's timeline.
				// Deleted/created children are surfaced on the parent folder's timeline.
				$this->db->where('((t1.document_id = ' . $this->db->escape($doc_id) . " AND t1.action != 'created') OR (t1.parent_document_id = " . $this->db->escape($doc_id) . " AND t1.action IN ('deleted','created')))", NULL, FALSE);
				$displayed_move_events = array();
				foreach ($this->db->get()->result_array() as $activity) {
					// Earlier versions stored one move row per source/destination parent.
					// Keep one entry when those duplicate rows are read back.
					if ($activity['action'] === 'moved') {
						$move_key = implode('|', array(
							$activity['document_id'],
							$activity['performed_by'],
							$activity['source_path'],
							$activity['destination_path'],
							$activity['created_date'],
						));
						if (isset($displayed_move_events[$move_key])) {
							continue;
						}
						$displayed_move_events[$move_key] = TRUE;
					}
					$response[] = array(
						'action' => ucfirst($activity['action']),
						'user_name' => !empty($activity['user_name']) ? trim($activity['user_name']) : 'Unknown user',
						'event_date' => $activity['event_date'],
						'item_name' => $activity['item_name'] . ' (' . $activity['item_type'] . ')',
						'old_item_name' => isset($activity['old_item_name']) ? $activity['old_item_name'] : NULL,
						'new_item_name' => $activity['item_name'],
						'source_path' => $this->document_history_path_label($activity['source_path']),
						'destination_path' => $this->document_history_path_label($activity['destination_path']),
						// Folder the action happened in (e.g. "Test Folder") so the view can show a
						// friendly "deleted the test.jpg from Test Folder" message. Deleted parents
						// still resolve their name here, so history stays readable after removal.
						'parent_name' => $this->document_history_parent_name(
							isset($activity['parent_document_id']) ? $activity['parent_document_id'] : NULL,
							isset($document->name) ? $document->name : NULL,
							$activity['event_date']
						),
					);
				}
			}
			usort($response, function ($first, $second) {
				return strtotime($second['event_date']) - strtotime($first['event_date']);
			});
			$is_success = TRUE;
		}

		echo json_encode(array(
			'is_success' => $is_success,
			'msg_string' => $message,
			'document_name' => isset($document->name) ? $document->name : '',
			'document_type' => isset($document->type) && (int) $document->type === 0 ? 'folder' : 'file',
			'items' => $response,
		));
	}

	//Documents Listing Page
	public function index() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["docs_data"] = $this->create_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/index";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords($this->create_m->cnt["short_title"]);
		$this->load->view('templates/template', $data);
	}

	//Data display using data table
	public function filter_data() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$cnt_url = $cnt["url"];
		$list = $this->create_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$pro_id = $project_auto_id = $project_name = $get_pro_slug = $project_slug = $project_created_by = $project_created_date = $project_update_date = $pro_folder_url = $fav_status = $fav_star = NULL;
			$current_user = $this->create_m->current_user["uacc_id"];
			$pro_id = $value->project_id;
			$project_auto_id = $value->project_auto_id;
			$project_name = $value->project_name;
			$get_pro_slug = $value->slug;
			$fav_status = $value->fav_status;
			if($get_pro_slug){
				$project_slug = rtrim($get_pro_slug, '/') . '/';
			}else{
				$project_slug = preg_replace('/\s+/', '-', $project_name);
				$project_slug = strtolower($project_slug)."/";
			}
			if($fav_status == intval(1)){
				$fav_star ="<i class='icon-star-full2 fave-select-pass' data-id='".$pro_id."'>";
			}else{
				$fav_star = "<i class='icon-star-empty3 fave-select-pass' data-id='".$pro_id."'>";
			}

			$project_created_by = $value->created_by_username;
			$created_date_ts = strtotime($value->project_created_date);
			$project_created_date = date("d-M-Y", $created_date_ts);
			$project_update_date = $value->project_update_date;
			$prepand_slug = $this->document_path.$this->pro_doc_path;
			$pro_folder_url = $cnt_url."all/".$pro_id."?slug=".$prepand_slug.$project_slug;

			if($project_auto_id){
				$auto_show = "<a class='main-docs-click text-blue' href='".$pro_folder_url."'>".$project_auto_id."</a>";
			}else{
				$auto_show = "<a class='main-docs-click text-blue' href='".$pro_folder_url."'>INVX-PRJ-".sprintf('%05u', $pro_id)."</a>";
			}

			$row[] = $fav_star;
			$row[] = $auto_show;
			//$row[] = "<a class='main-docs-click text-blue' href='".$pro_folder_url."'>INVX-PRJ-".$pro_id."</a>";
			$row[] = $project_name;
			$row[] = $project_created_by;
			$row[] = $project_created_date;
			$row[] = $project_update_date;
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->create_m->count_all(),
			"recordsFiltered" => $this->create_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//Document display folder,sub folder and files
	public function all($pro_id=NULL){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = NULL;
		$project_name = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$project_data = $this->create_m->get_project_data($pro_id);
			if($project_data){
				$project_name = $project_data->project_name;
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		//Check valid project id, project permission, valid url for document path
		if(is_numeric($pro_id) && !empty($pro_id) && is_exists_project($pro_id)){
			if( (is_project_permission($pro_id) && is_project_share_permission($pro_id)) || $is_admin){
				$get_slug = $_GET['slug'];
				$get_slug = rtrim($get_slug, '/') . '/';
				if(isset($get_slug) && !empty($get_slug)){
					$remove_last_slash = rtrim($get_slug, '/');
					$exp_slug = explode("/",$remove_last_slash);
					if(count($exp_slug) > 3){
						$full_path = rtrim($get_slug, '/') . '/';
						$specific_slug = end($exp_slug);
						$path_response = isExistsDocUseSlug($full_path, $specific_slug, $pro_id);
						if($path_response){
							//check is file permission
							if(!$is_admin && !is_file_sharing_permission($full_path, $specific_slug, $current_user_id)){
								$this->auth->set_error_message($this->config->item("access_right_msg"));
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect(base_url()."docs/create/");
							}
						}else{
							$this->auth->set_error_message("Invalid url");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}else{
						$get_project_data = $this->create_m->get_project_data($pro_id);
						$project_name = $get_project_data->project_name;
						$project_slug = preg_replace('/\s+/', '-', $project_name);
						$project_slug = strtolower($project_slug);
						$project_slug = rtrim($project_slug, '/') . '/';
						$page_url_slug = $this->document_path.$this->pro_doc_path.$project_slug;
						if($page_url_slug != $get_slug){
							$this->auth->set_error_message("Invalid url");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}
				}else{
					$this->auth->set_error_message("Invalid url");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url()."docs/create/");
				}
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."docs/create/");
			}
		}else{
			$this->auth->set_error_message("Project id is invalid");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."docs/create/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['page_type'] = "doc_page";
		$data['current_user_data'] = $this->create_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/all";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords($this->create_m->cnt["short_title"]);
		$data['project_name'] = ucwords($project_name);
		$data['is_permission'] = get_path_permission($full_path, $current_user_id, $pro_id);
		$this->load->view('templates/template', $data);
	}

	public function ndocs(){
		$cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = NULL;
		$project_name = $specific_slug = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$project_data = $this->create_m->get_project_data($pro_id);
			if($project_data){
				$project_name = $project_data->project_name;
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$get_slug = $_GET['slug'];
		if(isset($get_slug) && !empty($get_slug)){
			$other_slug = rtrim($get_slug, '/') . '/';
			$get_specific_slug = rtrim($other_slug, '/');
			$exp_slug = explode("/",$get_specific_slug);
			$specific_slug = end($exp_slug);
		}else{
			$other_slug = "ndocs/";
		}

		if(isExistsDocUseSlug($other_slug, $specific_slug, NULL, $is_other_documents=TRUE)){
			//check is file permission
			if(!$is_admin && !is_file_sharing_permission($other_slug, $specific_slug, $current_user_id)){
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."docs/ndocs/");
			}
		}else{
			$this->auth->set_error_message("Invalid url");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."docs/ndocs/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['page_type'] = "other_page";
		$data['current_user_data'] = $this->create_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/all";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords("NDocs");
		$data['project_name'] = ucwords($project_name);
		$data['is_permission'] = get_path_permission($other_slug, $current_user_id, NULL, TRUE);
		$this->load->view('templates/template', $data);
	}

	//Document display folder,sub folder and files
	public function page_filter_data() {
		$output = array();
		$this->load->model("docs/favorites_m");
		$is_view = $this->is_view;
		$is_edit = $this->is_edit;
		$is_insert = $this->is_insert;

		//Document page delete permission
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$doc_edit = $cnt_child["cnt_26_1_3"];
		$doc_delete = $cnt_child["cnt_26_1_4"];

		//favorites page permission
		$cnt2 = $this->favorites_m->cnt;
		$cnt_child2 = $cnt2["childs"];
		$cnt_key2 = "cnt_26_2_1";
		$child2 = $cnt_child2[$cnt_key2];
		$favo_doc_edit = $cnt_child2["cnt_26_2_3"];
		$favo_doc_delete = $cnt_child2["cnt_26_2_4"];

		//Other page delete permission
		$cnt3 = $this->other_m->cnt;
		$cnt_child3 = $cnt3["childs"];
		$cnt_key3 = "cnt_26_3_1";
		$child3 = $cnt_child3[$cnt_key3];
		$other_doc_edit = $cnt_child3["cnt_26_3_3"];
		$other_doc_delete = $cnt_child3["cnt_26_3_4"];

		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		$page_type = trim($_POST['page_type']);

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$cnt_url = $cnt["url"];
		$doc_handler_url = base_url()."docs/create/";
		$list = $this->create_m->get_datatables_docs();
		$data = array();
		$no = $_POST['start'];

		if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
			foreach ($list as $value) {
				$no++;
				$row = array();
				$doc_id = $doc_type = $doc_field = $uacc_id = $pro_id = $doc_name = $doc_path = $doc_slug = $project_created_by = $doc_created_date = $doc_update_date = $pro_folder_url = $download_str = $doc_download_url = $edit_str = $share_str = $member_permissions_str = $history_str = $delete_str = $view_str = $doc_delete_url = $favourite = $fav_star = $fav_status = $fav_uacc_id = $other_doc = $share_id = $doc_permission = NULL;

				$doc_id = $value->id;
				$doc_type = $value->type;
				$other_doc = $value->other_doc;
				$uacc_id = $value->uacc_id;
				$pro_id = $value->pro_id;
				$doc_name = $value->name;
				$doc_path = $value->path;
				$doc_slug = $value->slug;
				$fav_status = $value->fav_status;
				$fav_uacc_id = $value->fav_uacc_id;
				$share_id = $value->share_id;
				$doc_permission = intval($value->doc_permission);
				$doc_created_by = $value->created_by_username;
				$created_date_ts = strtotime($value->created_date);
				$doc_created_date = date("d-M-Y", $created_date_ts);
				$doc_update_date = $value->updated_date;
				$pro_folder_url = $cnt_url."all/".$doc_id."/";
				$pro_main_url =  $cnt_url."all/".$pro_id."?slug=".$doc_path.$doc_slug."/";
				$doc_download_url = $doc_handler_url."get_aws_file/".$doc_id;
				$doc_view_url = $doc_handler_url."aws_file/".$doc_id;
				//$doc_delete_url = $cnt_url."delete/".$doc_id;

				//On favorite page if user don't have other page permission then not allow to show data if user before add into favourites it
				if($page_type == "fav_page"){
					if($other_doc && !$this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])){
						continue;
					}
				}
				
				if($other_doc){
					$pro_main_url =  $cnt_url."?slug=".$doc_path.$doc_slug."/";
				}else{
					$pro_main_url =  $cnt_url."all/".$pro_id."?slug=".$doc_path.$doc_slug."/";
				}

				if($doc_type == intval(0)){
					$doc_field = "<a href='".$pro_main_url."' data-id= '".$doc_id."' title='".$doc_name."' class='main-docs-click text-blue doc-title-display' ><i class='icon-folder4' style='padding-right:5px;'></i> ".$doc_name."</a>";

					if ($is_admin || in_array(intval($doc_permission), $this->canEditArray) || ($this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]) && $uacc_id == $current_user)){
						$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-doc-listing' data-id= '".$doc_id."' data-type='0' href='javascript:void(0);'><i class='icon-pencil7 theme-color' style='padding-right: 3px;'></i></a></li>";
					}

				}else{
			
					$doc_field = "<label class='text-blue' style='margin-bottom: 0px;' title='".$doc_name."'><i class='icon-file-text2' style='padding-right:5px;'></i>".$doc_name."</label>";
					
					if ($is_admin || $uacc_id == $current_user || in_array(intval($doc_permission), $this->canViewArray)){
						$download_str = "<li><a download title='Download'  data-id= '".$doc_id."'  data-popup='tooltip'  href='".$doc_download_url."'><i class='icon-download4 theme-color' style='padding-right: 3px;'></i></a></li>";
					}

					if ($is_admin || $uacc_id == $current_user || in_array(intval($doc_permission), $this->canViewArray)){
						$view_str = "<li><a title='View' target='_blank' data-id= '".$doc_id."'  data-popup='tooltip'  href='".$doc_view_url."'><i class='icon-eye theme-color' style='padding-right: 3px;'></i></a></li>";
					}

					// NDocs (other_doc): allow file rename with same edit permission as folders
					if ($other_doc && ($is_admin || in_array(intval($doc_permission), $this->canEditArray) || ($this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]) && $uacc_id == $current_user))) {
						$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-doc-listing' data-id= '".$doc_id."' data-type='1' href='javascript:void(0);'><i class='icon-pencil7 theme-color' style='padding-right: 3px;'></i></a></li>";
					}
				}
				
				if($is_admin || $uacc_id == $current_user){
					$share_str = "<li><a title='Share' data-title='".$doc_name."' data-id= '".$doc_id."'  data-popup='tooltip' class='share-docs-list' href='javascript:void(0);'><i class='icon-share3 theme-color' style='padding-right: 3px;'></i></a></li>";
					$member_permissions_str = "<li><a title='Member permissions' data-title='".$doc_name."' data-id='".$doc_id."' data-popup='tooltip' class='member-permissions-list' href='javascript:void(0);'><i class='icon-users4 theme-color' style='padding-right: 3px;'></i></a></li>";
					$history_str = "<li><a title='History' data-id='".$doc_id."' data-popup='tooltip' class='document-history-action-button' href='javascript:void(0);'><i class='icon-history theme-color' style='padding-right: 3px;'></i></a></li>";
				}

				if($is_admin || $uacc_id == $current_user){
					$delete_str = "<li><a data-id= '".$doc_id."' data-type= '".$doc_type."' data-toggle='modal' data-target='#docs_delete_modal' title='Delete' data-popup='tooltip' class='docslist_delete_btn text-danger' ><i class='icon-bin'></i></a></li>";
				}

					$can_delete = $is_admin;
					if(!$can_delete){
						if($page_type == "other_page"){
							$can_delete = $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]);
						}elseif($page_type == "fav_page"){
							if($other_doc){
								$can_delete = $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]);
							}else{
								$can_delete = $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]);
							}
						}else{
							$can_delete = $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]);
						}
					}

				/*if(($page_type == "other_page" && $this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"])) || ($page_type == "doc_page" && $this->auth->is_privileged($doc_edit["privilege_key"], $doc_edit["privilege_require"]))){
					$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon'></i></a></li>";
				}elseif($page_type == "fav_page"){
					if($other_doc){
						if($this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]) || $this->auth->is_privileged($doc_edit["privilege_key"], $doc_edit["privilege_require"])){
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon'></i></a></li>";
						}
					}else{
						if($this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]) || $this->auth->is_privileged($doc_edit["privilege_key"], $doc_edit["privilege_require"])){
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon'></i></a></li>";
						}
					}
				}*/
				/*if($doc_type == intval(0)){
					if(($page_type == "other_page" && $this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]) ) || ($page_type == "doc_page" && $this->auth->is_privileged($doc_edit["privilege_key"], $doc_edit["privilege_require"]))){
						$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-doc-listing' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-icon-doc'></i></a></li>";
					}elseif($page_type == "fav_page"){
						if( ($other_doc && $this->auth->is_privileged($other_doc_edit["privilege_key"], $other_doc_edit["privilege_require"]))  || (!$other_doc && $this->auth->is_privileged($doc_edit["privilege_key"], $doc_edit["privilege_require"]) ) ){
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-doc-listing' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-icon-doc'></i></a></li>";
						}
					}
				}*/

				/*if(($page_type == "other_page" && $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]) ) || ($page_type == "doc_page" && $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]))){
					$delete_str = "<li><a data-id= '".$doc_id."' data-type= '".$doc_type."' data-toggle='modal' data-target='#docs_delete_modal' title='Delete' data-popup='tooltip' class='docslist_delete_btn text-danger' ><i class='icon-bin font-icon-doc'></i></a></li>";
				}elseif($page_type == "fav_page"){
					if( ($other_doc && $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]))  || (!$other_doc && $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]) ) ){
						$delete_str = "<li><a data-id= '".$doc_id."' data-type= '".$doc_type."' data-toggle='modal' data-target='#docs_delete_modal' title='Delete' data-popup='tooltip' class='docslist_delete_btn text-danger' ><i class='icon-bin font-icon-doc'></i></a></li>";
					}
				}*/

				$row[] = $can_delete ? "<input type='checkbox' class='case' name='case' value='".$doc_id."' />" : "";
				//$row[] = $fav_star;
				$row[] = $doc_field;
				$row[] = $doc_created_by;
				$row[] = $doc_created_date;
				$employee_ndocs_view = isset($_POST['employee_uacc_id']) && (int) $_POST['employee_uacc_id'] > 0;
				if ($employee_ndocs_view) {
					$edit_str = $share_str = $member_permissions_str = $history_str = $delete_str = '';
				}
				$row[] = "<ul class='icons-list'>" .$view_str . $download_str . $edit_str . $share_str . $member_permissions_str . $history_str . $delete_str . "</ul>";
				$row[] = $doc_type;
				$data[] = $row;
			}
			$output = array(
				"draw" => $_POST['draw'],
				"recordsTotal" => $this->create_m->count_all_docs(),
				"recordsFiltered" => $this->create_m->count_filtered_docs(),
				"data" => $data,
			);
		}	
			//output to json format
			echo json_encode($output);
	}

	//on validation ajax request check folder name exist in selected project
	public function folderNameExists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$folder_name = trim($_POST['folder_name']);
			$pro_id = trim($_POST['pro_id']);
			$loc_path = trim($_POST['loc_path']);
			$doc_id = trim($_POST['doc_id']);
			//$slug = generate_slug($folder_name);
			if (isset($folder_name) && !empty($folder_name) && isset($pro_id) && !empty($pro_id) && isset($loc_path) && !empty($loc_path)) {
				$this->db->select('id');
				$this->db->from('document_masters');
				$this->db->where("name", $folder_name);
				$this->db->where('pro_id', $pro_id);
				//$this->db->where("slug", $slug);
				$this->db->where("path", $loc_path);
				$this->db->where("is_delete", FALSE);
				$this->db->where("type", FALSE);
				if(!empty($doc_id)){
					$this->db->where_not_in('id', $doc_id);
				}
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$message = "Folder name ".$folder_name." already existed";
					$is_success = TRUE;
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}
	
	//Folder already exists or not on selected project
	public function folderExists() {
		$folder_name = trim($this->input->post('folder_name'));
		$pro_id = trim($this->input->post('pro_id'));
		$loc_path = trim($this->input->post('loc_path'));
		$doc_id = trim($_POST['edit_doc_id']);
		//$slug = generate_slug($folder_name);
		$this->db->select('id');
        $this->db->from('document_masters');
		$this->db->where("name", $folder_name);
		$this->db->where('pro_id', $pro_id);
		//$this->db->where("slug", $slug);
		$this->db->where("path", $loc_path);
		$this->db->where("is_delete", FALSE);
		$this->db->where("type", FALSE);
		if(!empty($doc_id)){
			$this->db->where_not_in('id', $doc_id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('folderExists',"Folder name ".$folder_name." already existed");
			return False;
		} else {
			return true;
		}
	}

	//File already exists or not on selected path
	public function fileExists($s3_file=NULL) {
		$pro_id = trim($this->input->post('pro_id'));
		$loc_path = trim($this->input->post('loc_path'));
		$this->db->select('id');
        $this->db->from('document_masters');
		$this->db->where("name", $s3_file);
		$this->db->where('other_doc', FALSE);
		$this->db->where("path", $loc_path);
		$this->db->where("is_delete", FALSE);
		$this->db->where("type", TRUE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//create new folder
	public function folder_post(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST['create_folder_submit'])) {
					$validation_rules = array(
						array('field' => 'folder_name', 'label' => 'folder name', 'rules' => 'trim|required|callback_folderExists'),
						array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$loc_path = trim($this->input->post("loc_path"));
						$pro_id = trim($this->input->post("pro_id"));
						$is_permission = get_path_permission($loc_path, $current_user, $pro_id);
						if ($is_admin || in_array($is_permission, $this->canEditArray)){
							if($this->create_m->folder_post()){
								$is_success = TRUE;
								$message = "Folder has been successfully created";
							} else {
								$message = $this->auth->set_error_message("Error while creating folder");
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message =  "Server encounter an error";
				}
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}

	//Update folder name
	public function folder_put(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
	
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'edit_doc_id', 'label' => 'document id', 'rules' => 'trim|required|numeric'),
					array('field' => 'folder_name', 'label' => 'folder name', 'rules' => 'trim|required|callback_folderExists'),
					array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					$doc_id = trim($this->input->post("edit_doc_id"));
					$is_permission = is_document_permission($doc_id, $current_user);
					if ($is_admin || in_array($is_permission, $this->canEditArray)){
						if($this->create_m->folder_put()){
							$is_success = TRUE;
							$message = "Folder name has been successfully updated";
						} else {
							$message = $this->auth->set_error_message("Error while updating folder name");
						}
					}else{
						$message = $this->config->item("access_right_msg");
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Upload file
	function file_upload_post(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST["upload_file_submit"])) {
						$validation_rules = array(
							array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
							array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							$loc_path = trim($this->input->post("loc_path"));
							$pro_id = trim($this->input->post("pro_id"));
							//check permission of parent folder permission
							$is_permission = get_path_permission($loc_path, $current_user, $pro_id);
							if ($is_admin || in_array($is_permission, $this->canInsertArray)){
								if(!empty($_FILES['doc_file']['name']) && count(array_filter($_FILES['doc_file']['name'])) > 0){
									$filesCount = count($_FILES['doc_file']['name']);
									for($i = 0; $i < $filesCount; $i++){
										$_FILES['file']['name']     = $_FILES['doc_file']['name'][$i]; 
										$_FILES['file']['type']     = $_FILES['doc_file']['type'][$i]; 
										$_FILES['file']['tmp_name'] = $_FILES['doc_file']['tmp_name'][$i]; 
										$_FILES['file']['error']     = $_FILES['doc_file']['error'][$i]; 
										$_FILES['file']['size']     = $_FILES['doc_file']['size'][$i];
					
										$dir = dirname($_FILES["file"]["tmp_name"]);
										$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
										rename($_FILES["file"]["tmp_name"], $destination);
										$file = pathinfo($destination);
										//$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
										$s3_file = $file['filename'].'.'.strtolower($file['extension']);
										$s3_file = str_replace(' ', '_', $s3_file);
										//Check file already existed or not
										if($this->fileExists($s3_file)){
											$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
											$s3_file = str_replace(' ', '_', $s3_file);
											// $message = "File name ".$s3_file." already existed in current folder";
											// $this->auth->clear_messages();
											// echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											// return;
										}
										$s3_file = trim(strtolower(str_replace(' ', '_', $s3_file)));
										$loc_path = trim($this->input->post("loc_path"));
										$loc_path = preg_replace('/\s+/', '-', $loc_path);
										$loc_path = trim(strtolower(str_replace(' ', '_', $loc_path)));
										$s3_file_path = $loc_path.$s3_file;
										$s3_file_path = trim(strtolower(str_replace(' ', '_', $s3_file_path)));
										$upload = $this->s3_upload->upload_docs_file($destination, $s3_file_path);
										if($upload){
											$_POST['doc_file'][$i] = $s3_file;
											$_POST['loc_path'] = $loc_path;
										}else{
											$message = "File not uploaded";
											$this->auth->clear_messages();
											echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											return;
										}
									}
								}
								if($this->create_m->file_upload_post()){
									$is_success = TRUE;
									$message = "File has been successfully uploaded";
								} else {
									$message = $this->auth->set_error_message("Error while uploading file");
								}
							}else{
								$message = $this->config->item("access_right_msg");
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}else {
						$message =  "Server encounter an error";
					}
				}else {
					$message =  "Server encounter an error";
				}
			/*} else {
				$message = $this->config->item("access_right_msg");
			}*/
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Drag and Drop File upload
	function drag_file_upload(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$loc_path = trim($this->input->post("loc_path"));
						$pro_id = trim($this->input->post("pro_id"));						
						//check permission of parent folder permission
						$is_permission = get_path_permission($loc_path, $current_user, $pro_id);
						if ($is_admin || in_array($is_permission, $this->canInsertArray)){
							if(!empty($_FILES['file']['name'])){
								$_FILES['file']['name']     = $_FILES['file']['name']; 
								$_FILES['file']['type']     = $_FILES['file']['type']; 
								$_FILES['file']['tmp_name'] = $_FILES['file']['tmp_name']; 
								$_FILES['file']['error']     = $_FILES['file']['error']; 
								$_FILES['file']['size']     = $_FILES['file']['size'];
			
								$dir = dirname($_FILES["file"]["tmp_name"]);
								$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
								rename($_FILES["file"]["tmp_name"], $destination);
								$file = pathinfo($destination);
								$s3_file = $file['filename'].'.'.strtolower($file['extension']);
								$s3_file = str_replace(' ', '', $s3_file);
								//Check file already existed or not
								if($this->fileExists($s3_file)){
									$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
									$s3_file = str_replace(' ', '', $s3_file);
								}
								$s3_file = trim(strtolower(str_replace(' ', '', $s3_file)));
								$loc_path = trim($this->input->post("loc_path"));
								$loc_path = preg_replace('/\s+/', '-', $loc_path);
								$loc_path = trim(strtolower(str_replace(' ', '', $loc_path)));
								$s3_file_path = $loc_path.$s3_file;
								$s3_file_path = trim(strtolower(str_replace(' ', '', $s3_file_path)));
								$upload = $this->s3_upload->upload_docs_file($destination, $s3_file_path);
								if($upload){
									$_POST['doc_file'] = $s3_file;
									$_POST['loc_path'] = $loc_path;
									$inserted_doc_id = $this->create_m->drag_file_insert();
								}else{
									$message = "File not uploaded";
									$this->auth->clear_messages();
									echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
									return;
								}
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message =  "Server encounter an error";
				}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Upload file
	function drag_file_upload_button(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$loc_path = trim($this->input->post("loc_path"));
						$pro_id = trim($this->input->post("pro_id"));
						//check permission of parent folder permission
						$is_permission = get_path_permission($loc_path, $current_user, $pro_id);
						if ($is_admin || in_array($is_permission, $this->canInsertArray)){
							if(!empty($_FILES['doc_file']['name']) && count(array_filter($_FILES['doc_file']['name'])) > 0){
								$filesCount = count($_FILES['doc_file']['name']);

								for($i = 0; $i < $filesCount; $i++){
									$_FILES['file']['name']     = $_FILES['doc_file']['name'][$i]; 
									$_FILES['file']['type']     = $_FILES['doc_file']['type'][$i]; 
									$_FILES['file']['tmp_name'] = $_FILES['doc_file']['tmp_name'][$i]; 
									$_FILES['file']['error']     = $_FILES['doc_file']['error'][$i]; 
									$_FILES['file']['size']     = $_FILES['doc_file']['size'][$i];

									$dir = dirname($_FILES["file"]["tmp_name"]);
									$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
									rename($_FILES["file"]["tmp_name"], $destination);
									$file = pathinfo($destination);
									$s3_file = $file['filename'].'.'.strtolower($file['extension']);
									$s3_file = str_replace(' ', '', $s3_file);
									//Check file already existed or not
									if($this->fileExists($s3_file)){
										$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
										$s3_file = str_replace(' ', '', $s3_file);
									}
									$s3_file = trim(strtolower(str_replace(' ', '', $s3_file)));
									$loc_path = trim($this->input->post("loc_path"));
									$loc_path = preg_replace('/\s+/', '-', $loc_path);
									$loc_path = trim(strtolower(str_replace(' ', '', $loc_path)));
									$s3_file_path = $loc_path.$s3_file;
									$s3_file_path = trim(strtolower(str_replace(' ', '', $s3_file_path)));
									$upload = $this->s3_upload->upload_docs_file($destination, $s3_file_path);
									if($upload){
										$_POST['doc_file'][$i] = $s3_file;
										$_POST['loc_path'] = $loc_path;
									}else{
										$message = "File not uploaded";
										$this->auth->clear_messages();
										echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
										return;
									}
								}
							}
							if($this->create_m->file_upload_post()){
								$is_success = TRUE;
								$message = "File has been successfully uploaded";
							} else {
								$message = $this->auth->set_error_message("Error while uploading file");
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message =  "Server encounter an error";
				}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Directly Download Aws file
	function get_aws_file($doc_id=NULL){
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		if(isset($_SERVER['HTTP_REFERER'])){
			if(is_numeric($doc_id) && !empty($doc_id)){
				$is_permission = is_document_permission($doc_id, $current_user);
				if ($is_admin || in_array($is_permission, $this->canViewArray)){
					$s3_doc_path = $this->pro_doc_path;
					$get_doc_data = get_pro_doc_details($doc_id);
					if($get_doc_data){
						$s3_file_path = $get_doc_data->path;
						$s3_file_type = $get_doc_data->type;
						$s3_pro_id = $get_doc_data->pro_id;
						$s3_other_doc = $get_doc_data->other_doc;
						if($s3_file_type == intval(1)){
							$s3_slug_file_name = $get_doc_data->name;
							$s3_file = $s3_file_path.$s3_slug_file_name;
							$object = $this->s3_upload->get_file($s3_file);
							//header("Content-Type: application/octet-stream");
							header('Content-Description: File Transfer');
							header('Content-Type: ' . $object->ContentType);
							header('Content-Disposition: attachment; filename=' . $s3_slug_file_name);
							header('Expires: 0');
							header('Cache-Control: must-revalidate');
							header('Pragma: public');
							echo $object->body;exit;
						}else{
							$this->auth->set_error_message("Folder Not allow to Download");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}else{
						$this->auth->set_error_message("File not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."docs/create/");
					}
				}else{
					$this->auth->set_error_message($this->config->item("access_right_msg"));
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url()."docs/create/");
				}
			}else{
				$this->auth->set_error_message("Invalid document id");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Open Aws file
	function aws_file($doc_id=NULL){
		
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		if(isset($_SERVER['HTTP_REFERER'])){
			if(is_numeric($doc_id) && !empty($doc_id)){
				$is_permission = is_document_permission($doc_id, $current_user);
				if ($is_admin || in_array($is_permission, $this->canViewArray) ||  $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
					$s3_doc_path = $this->pro_doc_path;
					$get_doc_data = get_pro_doc_details($doc_id);
					$s3_file_path = $get_doc_data->path;
					$s3_file_type = $get_doc_data->type;
					$s3_pro_id = $get_doc_data->pro_id;
					$s3_other_doc = $get_doc_data->other_doc;
					if($s3_file_type == intval(1)){
						$s3_slug_file_name = $get_doc_data->name;
						$s3_file = $s3_file_path.$s3_slug_file_name;
						$object = $this->s3_upload->get_file($s3_file);
						header('Content-Type: */*');
						echo $object->body;exit;
					}else{
						$this->auth->set_error_message("Folder Not allow to view");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."docs/create/");
					}
				}else{
					$this->auth->set_error_message($this->config->item("access_right_msg"));
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url()."docs/create/");
				}
			}else{
				$this->auth->set_error_message("Invalid document id");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Delete Aws File
	function delete($doc_id=NULL, $is_delete=NULL){
		$output_data = array();
		//if delete for other document page then request go in if condition otherwise in else condition
		if($is_delete == 3){
			$cnt = $this->other_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_3_4";
			$child = $cnt_child[$cnt_key];
		}else{
			$cnt = $this->create_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_1_4";
			$child = $cnt_child[$cnt_key];
		}
		$other_doc_delete_permission = $cnt_child["cnt_26_3_4"];
		$message = NULL;
		$is_success = FALSE;
		$delete_file = TRUE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				if (isset($doc_id) && !empty($doc_id) && isExistsDocs($doc_id) && is_numeric($doc_id)) {
					$full_slug = "";
					$get_pro_doc_details = get_pro_doc_details($doc_id);
					$s3_doc_path = $this->pro_doc_path;
					$s3_project_id = $get_pro_doc_details->pro_id;
					$s3_file_path = $get_pro_doc_details->path;
					$s3_file_type = $get_pro_doc_details->type;
					$s3_other_doc = $get_pro_doc_details->other_doc;
					$s3_created_by = $get_pro_doc_details->uacc_id;
					if($is_admin || $s3_created_by == $current_user ){
					}else{
						$message = $this->config->item("access_right_msg");
						$this->auth->clear_messages();
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
						return;
						return false;
					}

					if($s3_file_type == intval(0)){
						$doc_name = "Folder";
						$s3_slug_file_name = $get_pro_doc_details->slug;
						$create_path_slug = $s3_file_path.$s3_slug_file_name;
						$create_path_slug = rtrim($create_path_slug, '/') . '/';
						$get_docs_file_list = $this->create_m->get_folder_docs_list($create_path_slug, $s3_project_id, $s3_slug_file_name, $s3_other_doc);
						if($get_docs_file_list){
							foreach ($get_docs_file_list as $key => $value) {
								if($is_delete == 3){
									$s3_file = $value['path'].$value['name'];
								}else{
									$s3_file = $s3_doc_path.$value['path'].$value['name'];
								}
								$delete_file = $this->s3_upload->delete_s3_file($s3_file);
							}
						}
					}else{
						$doc_name = "File";
						$s3_slug_file_name = $get_pro_doc_details->name;
						if($is_delete == 3){
							$s3_file = $s3_file_path.$s3_slug_file_name;
						}else{
							$s3_file = $s3_doc_path.$s3_file_path.$s3_slug_file_name;
						}
						
						$delete_file = $this->s3_upload->delete_s3_file($s3_file);
					}
					
					if($delete_file){
						if ($this->create_m->delete($doc_id)) {
							$message = ucfirst($doc_name) . " has been removed";
							$is_success = TRUE;
						} else {
							$message = "Error into removing " . $doc_name;
						}
					}else{
						$message = "Error into removing " . $doc_name. " on AWS s3 bucket";
					}			
				} else {
					$message = "Document has been not found";
				}
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Delete Selected Files
	function delete_selected_files(){
		$output_data = array();
		$page_type = $_POST['page_type_no'];

		//if delete for other document page then request go in if condition otherwise in else condition
		if($page_type == 3){
			$cnt = $this->other_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_3_4";
			$child = $cnt_child[$cnt_key];
		}else{
			$cnt = $this->create_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_1_4";
			$child = $cnt_child[$cnt_key];
		}
		$other_doc_delete_permission = $cnt_child["cnt_26_3_4"];
		$message = NULL;
		$is_success = FALSE;
		$delete_file = TRUE;
		$is_admin = $this->auth->is_admin();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'docs_ids[]', 'label' => 'documents id', 'rules' => 'trim|required'),
						array('field' => 'page_type_no', 'label' => 'page_type_no', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$docs_ids = trim($this->input->post("docs_ids"));
						$page_type = trim($this->input->post("page_type_no"));
						$docs_list = explode(",", $docs_ids);
						if(!empty($docs_list)){
							foreach ($docs_list as $key => $doc_id) {
								if(isExistsDocs($doc_id) && is_numeric($doc_id)){
									$get_pro_doc_details = get_pro_doc_details($doc_id);
									$s3_doc_path = $this->pro_doc_path;
									$s3_project_id = $get_pro_doc_details->pro_id;
									$s3_file_path = $get_pro_doc_details->path;
									$s3_file_type = $get_pro_doc_details->type;
									$s3_other_doc = $get_pro_doc_details->other_doc;

									//for project check project permission then allow delete
									/*if($s3_project_id){
										if(!is_project_permission($s3_project_id) && !$is_admin){
											continue;
											$message = $this->config->item("access_right_msg");
											$this->auth->clear_messages();
											$is_success = FALSE;
											echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											return;
										}
									}else{
										//for other document check other page permisssion then allow to delete
										if($this->auth->is_privileged($other_doc_delete_permission["privilege_key"], $this->load->get_var("can_delete") )){
										}else{
											continue;
											$message = $this->config->item("access_right_msg");
											$this->auth->clear_messages();
											$is_success = FALSE;
											echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											return;
										}
									}*/

									if($s3_file_type == intval(0)){
										$s3_slug_file_name = $get_pro_doc_details->slug;
										$create_path_slug = $s3_file_path.$s3_slug_file_name;
										$create_path_slug = rtrim($create_path_slug, '/') . '/';
										$get_docs_file_list = $this->create_m->get_folder_docs_list($create_path_slug, $s3_project_id, $s3_slug_file_name, $s3_other_doc);
										if($get_docs_file_list){
											foreach ($get_docs_file_list as $key => $value) {
												if($page_type == 3){
													$s3_file = $value['path'].$value['name'];
												}else{
													$s3_file = $s3_doc_path.$value['path'].$value['name'];
												}
												
												$delete_file = $this->s3_upload->delete_s3_file($s3_file);
											}
										}
									}else{
										$s3_slug_file_name = $get_pro_doc_details->name;
										if($page_type == 3){
											$s3_file = $s3_file_path.$s3_slug_file_name;
										}else{
											$s3_file = $s3_doc_path.$s3_file_path.$s3_slug_file_name;
										}
										$delete_file = $this->s3_upload->delete_s3_file($s3_file);
									}
									if($delete_file){
										if ($this->create_m->delete($doc_id)) {
											$message = "Selected documents has been removed";
											$is_success = TRUE;
										} else {
											$message = "Error into removing selected documents";
										}
									}else{
										$message = "Error into removing " . $doc_name. " on AWS s3 bucket";
									}
								}
							}
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else{
					$message =  "Server encounter an error";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//move folder or file to other folder
	public function move_selected_files(){
		$output_data = $destinationFolderId = $sharedDetialsDestinatioDoc = $sharedDetialsOldDoc = array();
		$page_type = $_POST['page_type_no']; //get Nodcs or project docs.
		$folderSlug = $_POST['folderSlug']; //get move folder selected path slug.
		$destinationProId = $_POST['destinationProId']; //destination project Id

		//if delete for other document page then request go in if condition otherwise in else condition
		if($page_type == 3){
			$cnt = $this->other_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_3_4";
			$child = $cnt_child[$cnt_key];
		}else{
			$cnt = $this->create_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_3_4";
			$child = $cnt_child[$cnt_key];
		}
		$other_doc_delete_permission = $cnt_child["cnt_26_3_4"];
		$message = $getDestinationFolderId = NULL;
		$is_success = FALSE;
		$delete_file = TRUE;
		$is_admin = $this->auth->is_admin();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'docs_ids[]', 'label' => 'documents id', 'rules' => 'trim|required'),
						array('field' => 'page_type_no', 'label' => 'page_type_no', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						//get destination folder id
						$destinationFolderId = getDestinationFolderDetail($folderSlug, NULL, NULL, $destinationProId);
						$getDestinationFolderId = $destinationFolderId[0]['id']; //get destination doc id 

						$sharedDetialsDestinatioDoc = $this->share_m->get_shared_details($getDestinationFolderId, NULL, NULL, $isMoveFlag = 1); //get destination folder permission user

						// Add destination folder owner to sharing details if not already present
						$dest_owner_id = $destinationFolderId[0]['uacc_id'];
						$is_dest_owner_shared = false;
						if (!empty($sharedDetialsDestinatioDoc)) {
							foreach ($sharedDetialsDestinatioDoc as $share) {
								if ($share['to_uacc_id'] == $dest_owner_id) {
									$is_dest_owner_shared = true;
									break;
								}
							}
						}
						if (!$is_dest_owner_shared) {
							$sharedDetialsDestinatioDoc[] = array(
								'to_uacc_id' => $dest_owner_id,
								'from_uacc_id' => $dest_owner_id,
								'doc_permission' => 3, // Full access
								'created_by' => $dest_owner_id,
								'updated_by' => $dest_owner_id
							);
						}

						$docs_ids = trim($this->input->post("docs_ids"));
						$page_type = trim($this->input->post("page_type_no"));
						$newSlugDocUrl = rtrim(trim($this->input->post("slug")), '/') . '/';
						$docs_list = explode(",", $docs_ids);
						if(!empty($docs_list)){
							$is_set = NULL;
							//Check moved file exits in fronm destination path
							foreach ($docs_list as $key => $doc_id) {
								$fileExits = array();
								if(isExistsDocs($doc_id) && is_numeric($doc_id)){
									$get_pro_doc_details = get_pro_doc_details($doc_id);
									$s3_doc_path = $this->pro_doc_path;
									$s3_project_id = $get_pro_doc_details->pro_id;
									$s3_file_path = $get_pro_doc_details->path;
									$s3_file_type = $get_pro_doc_details->type;
									$s3_other_doc = $get_pro_doc_details->other_doc;

									if($s3_file_type == intval(0)){	
										/**Folder with this files move in selected destination path */
										$s3_slug_file_name = $get_pro_doc_details->slug;
										$create_path_slug = $s3_file_path.$s3_slug_file_name;
										$create_path_slug = rtrim($create_path_slug, '/') . '/';
										if (strpos($newSlugDocUrl, $create_path_slug) === 0) {
											$is_success = FALSE;
											$message = "Cannot move a folder into itself";
											echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											return;
										}
										$get_docs_file_list = $this->create_m->get_folder_docs_list($create_path_slug, $s3_project_id, $s3_slug_file_name, $s3_other_doc); //get old document folder and id structure

										if($get_docs_file_list){
											foreach ($get_docs_file_list as $doc_row) {
												$target_parent = $this->moved_item_parent_path($doc_row['path'], $doc_row['slug'], $s3_slug_file_name, $create_path_slug, $newSlugDocUrl);
												$fileExits = getDestinationFolderDetail(NULL, $target_parent, $doc_row['name']);
												if(isset($fileExits) && !empty($fileExits)){
													$same_item = (count($fileExits) === 1 && isset($fileExits[0]['id']) && (int) $fileExits[0]['id'] === (int) $doc_row['id']);
													if (!$same_item) {
														$is_success = FALSE;
														$message = "Selected file already exits so unable to move document";
														echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
														return;
													}
												}
											}
										}
										/**End this */
									}else{
										$s3_slug_file_name = $get_pro_doc_details->name;
										$fileExits = getDestinationFolderDetail(NULL, $newSlugDocUrl, $s3_slug_file_name);//file already exits in destination location
										if(isset($fileExits) && !empty($fileExits)){
											$is_success = FALSE;
											$message = "Selected file already exits so unable to move document";
											echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
											return;
										}
									}
								}else{
									$is_success = FALSE;
									$message = "Document not exists";
									echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
									return;
								}
							}

							foreach ($docs_list as $key => $doc_id) {
								if(isExistsDocs($doc_id) && is_numeric($doc_id)){
									$get_pro_doc_details = get_pro_doc_details($doc_id);
									$s3_doc_path = $this->pro_doc_path;
									$s3_project_id = $get_pro_doc_details->pro_id;
									$s3_file_path = $get_pro_doc_details->path;
									$s3_file_type = $get_pro_doc_details->type;
									$s3_other_doc = $get_pro_doc_details->other_doc;

									if($s3_file_type == intval(0)){
										/**Folder with this files move in selected destination path */
										$s3_slug_file_name = $get_pro_doc_details->slug;
										$create_path_slug = $s3_file_path.$s3_slug_file_name;
										$create_path_slug = rtrim($create_path_slug, '/') . '/';
										$get_docs_file_list = $this->create_m->get_folder_docs_list($create_path_slug, $s3_project_id, $s3_slug_file_name, $s3_other_doc);

										if($get_docs_file_list){
											foreach ($get_docs_file_list as $doc_row) {
												$passUrl = $this->moved_item_parent_path($doc_row['path'], $doc_row['slug'], $s3_slug_file_name, $create_path_slug, $newSlugDocUrl);
												$storeId = $doc_row['id'];
												$src_s3_file = $doc_row['path'].$doc_row['name'];
												$dest_s3_file = $passUrl.$doc_row['name'];
												$remove_aws_file = 0;

												if(!empty($doc_row['slug'])){
													// Folders are stored by parent path + slug. Only files exist on S3.
													$remove_aws_file = 1;
												}else{
													$copy_aws_file = $this->s3_upload->copy_s3_file($src_s3_file, $dest_s3_file);
													if($copy_aws_file){
														$remove_aws_file = $this->s3_upload->delete_s3_file($src_s3_file);
													}
												}

												if($remove_aws_file){
													$result = $this->share_m->deletePermissions($storeId);
													if($result){
														foreach ($sharedDetialsDestinatioDoc as $share) {
															$inserArr = array(
																'doc_id' => $storeId,
																'ref_doc_id' => $storeId,
																'to_uacc_id' => $share['to_uacc_id'],
																'from_uacc_id' => $share['from_uacc_id'],
																'doc_permission'=> $share['doc_permission'],
																'created_by' => $share['created_by'],
																'updated_by' => $share['updated_by'],
																'created_date' => date("Y-m-d H:i:s"),
																'updated_date' => date("Y-m-d H:i:s"),
																'is_delete' => intval(0)
															);
															$this->share_m->insertNewDestinationPermission($inserArr);
														}
													}
													$is_set = $this->create_m->update_moved_item_path($storeId, $passUrl, $destinationProId);
												}
											}
										}
										/**End this */
									}else{
										/**Only selected file move with selected destination path */
										$s3_slug_file_name = $get_pro_doc_details->name;
										//ndocs to run if and project doc to run else part.
										if($page_type == 3){
											$src_s3_file = $s3_file_path.$s3_slug_file_name;
											$dest_s3_file = $newSlugDocUrl.$s3_slug_file_name;
											$oldPath = $s3_file_path;
										}else{
											$src_s3_file = $s3_file_path.$s3_slug_file_name;
											$dest_s3_file = $newSlugDocUrl.$s3_slug_file_name;
											$oldPath = $s3_file_path;
										}
										$copy_aws_file = $this->s3_upload->copy_s3_file($src_s3_file, $dest_s3_file); //copy file to destination location
										if($copy_aws_file){
											//remove file to old path
											$remove_aws_file = $this->s3_upload->delete_s3_file($src_s3_file); //delete old file
										}

										/**Permission change code */
										if($remove_aws_file){
											$result = $this->share_m->deletePermissions($doc_id);
											if($result){
												foreach ($sharedDetialsDestinatioDoc as $key => $value) {
													$inserArr = array(
														'doc_id' => $doc_id,
														'ref_doc_id' => $doc_id,
														'to_uacc_id' => $value['to_uacc_id'],
														'from_uacc_id' => $value['from_uacc_id'],
														'doc_permission'=> $value['doc_permission'],
														'created_by' => $value['created_by'],
														'updated_by' => $value['updated_by'],
														'created_date' => date("Y-m-d H:i:s"),
														'updated_date' => date("Y-m-d H:i:s"),
														'is_delete' => intval(0)
													);
													$returnData = $this->share_m->insertNewDestinationPermission($inserArr);
												}
											}
										} /**End */

										$is_set = $this->create_m->update_moved_item_path($doc_id, $newSlugDocUrl, $destinationProId); //update Database path (single file only; must NOT bulk-rewrite siblings, or the whole source ndocs tree gets dragged into the destination)
										/**End */
									}

									//do update this files
									if($remove_aws_file){
										if($is_set == true){
											$message = "Selected documents has been moved to selected path";
											$is_success = TRUE;
										} else {
											$message = "Error into moving selected documents";
										}
									}else{
										$message = "Error into moving " . $doc_name. " on AWS s3 bucket";
									}
								}
							}
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else{
					$message = "Server encounter an error";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//favourite update value
	public function favorites_update(){
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($_POST['fav_doc_id']) && !empty($_POST['fav_doc_id'])) {
				$response = $this->create_m->favorites_update();
				if($response){
					$is_success = TRUE;
				} else {
					$message = $this->auth->set_error_message("Data not found");
				}
			} else {
				$message =  "project has been not found";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//get folder name
	public function get_folder_name(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				$doc_id = trim($this->input->post("doc_id"));
				//check document exists or not
				if(is_numeric($doc_id) && isExistsDocs($doc_id)){
					$get_folder_data = get_pro_doc_details($doc_id);
					
					if($get_folder_data){
						$uacc_id=$get_folder_data->uacc_id;
						$folder_name = $get_folder_data->name;
						$doc_type = $get_folder_data->type;
						$is_permission = is_document_permission($doc_id, $current_user);
						if($is_admin || $uacc_id == $current_user || intval($is_permission) == $this->is_edit || in_array(intval($is_permission), $this->canEditArray) || $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
							
							if($doc_type == intval(0)){
								$is_success = TRUE;
								$response['name'] = $folder_name;
								$response['type'] = 0;
								$response['extension'] = '';
							}elseif($doc_type == intval(1) && intval($get_folder_data->other_doc) == 1){
								// NDocs files only: rename basename, keep extension locked
								$path_info = pathinfo($folder_name);
								$is_success = TRUE;
								$response['name'] = isset($path_info['filename']) ? $path_info['filename'] : $folder_name;
								$response['extension'] = isset($path_info['extension']) ? $path_info['extension'] : '';
								$response['type'] = 1;
								$response['full_name'] = $folder_name;
							}else{
								$message =  "Edit allow for only folder name";
							}
						}else{
							$message = $this->config->item("access_right_msg");
							//$this->auth->set_error_message($this->config->item("access_right_msg"));
							//$this->session->set_flashdata($this->auth->get_messages_array());
							//redirect(base_url());
						}
					}else{
						$message =  "Error while getting folder details";
					}
				}else{
					$message =  "Folder has been not found";
				}
			// }else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//insert entry past project, created temporery function
	public function past_project_folder_insert(){
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->from('project_master t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$get_project_data = $sql_query->result_array();
				$admin_id = get_admin_id();
				if($get_project_data){
					foreach ($get_project_data as $key => $v) {
						$folder_data = array();
						$pro_id = $v['project_id'];
						$project_name = $v['project_name'];
						$project_slug = preg_replace('/\s+/', '-', $project_name);
						$project_slug = strtolower($project_slug)."/";
						$doc_pro_folder_path = $this->document_path.$this->pro_doc_path.$project_slug;
						$project_folders = array(
							array("name" => "Commercial", "slug" => "commercial", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "Scope", "slug" => "scope", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "Design", "slug" => "design", "path" => $doc_pro_folder_path,  "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "Development", "slug" => "development", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),
		
							array("name" => "CR", "slug" => "cr", "path" => $doc_pro_folder_path."commercial/", "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "Wireframe", "slug" => "wireframe", "path" => $doc_pro_folder_path."scope/", "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "Graphics", "slug" => "graphics", "path" => $doc_pro_folder_path."design/", "type" => intval(0), "other_doc" => intval(0)),
							array("name" => "HTML", "slug" => "html", "path" => $doc_pro_folder_path."design/", "type" => intval(0), "other_doc" => intval(0)),
						);

						foreach ($project_folders as $key => $pro_folder_data) {
							$folder_data[] = array(
								'pro_id' => $pro_id,
								'name' => $pro_folder_data['name'],
								'slug' => $pro_folder_data['slug'],
								'path' => $pro_folder_data['path'],
								'type' => $pro_folder_data['type'],
								'other_doc' => $pro_folder_data['other_doc'],
								'uacc_id' => $admin_id,
								'created_by' => $admin_id,
								'updated_by' => $admin_id,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);
						}
						if($folder_data){
							$response = $this->db->insert_batch('document_masters', $folder_data);
							if($response){
								echo "Successs";
							}
						}
					}
				}
			}
		}else{
			$this->auth->set_error_message("Can't access");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// Keep each moved item under its real parent instead of chaining every folder slug.
	private function moved_item_parent_path($item_path, $item_slug, $moved_slug, $source_prefix, $destination_path){
		$item_path = (string) $item_path;
		$item_slug = (string) $item_slug;
		if ($item_slug !== '' && $item_slug === $moved_slug && strpos($item_path, $source_prefix) !== 0) {
			return $destination_path;
		}
		$relative = '';
		if (strpos($item_path, $source_prefix) === 0) {
			$relative = substr($item_path, strlen($source_prefix));
		}
		return $destination_path . $moved_slug . '/' . $relative;
	}

	/**get parent folders of the file */
	public function get_parent_folder(){
		$output_data = array();
		$page_type = $_POST['page_type_no'];
		$oldPath = $_POST['doc_slug'];
		//if delete for other document page then request go in if condition otherwise in else condition
		if($page_type == 3){
			$cnt = $this->other_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_3_4";
			$child = $cnt_child[$cnt_key];
		}else{
			$cnt = $this->create_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_26_1_4";
			$child = $cnt_child[$cnt_key];
		}
		$other_doc_delete_permission = $cnt_child["cnt_26_3_4"];
		$message = NULL;
		$is_success = FALSE;
		$delete_file = TRUE;
		$getData = array();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				$getData = $this->create_m->get_parent_doc();
				if(isset($getData) && !empty($getData)){
					$is_success = TRUE;
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response"=> $getData, "oldPath"=>$oldPath));
					return;
				}else{
					$is_success = FALSE;
					$message = "No any sub folder of current selected folder";
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response"=> $getData, "oldPath"=> $oldPath));
					return;
				}
			}else {
				$message = $this->config->item("access_right_msg");
				return;
			}
		}
	}

}
