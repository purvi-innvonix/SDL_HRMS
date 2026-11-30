<?php

/**
 * Amazon S3 Upload PHP class
 *
 * @version 0.1
 */
class S3_upload {

	function __construct(){

		$this->CI =& get_instance();
		//for cache file AWS s3 bucket
		//$cache_folder_path = FCPATH ."invx_code_application/cache/";
		//@chmod($cache_folder_path, 0777);
		if (!$this->CI->cache->file->get('aws_cache_file')){
			$get_aws_data = $this->CI->db->select('access_key,secret_key,bucket_name,region')->get_where('preferences', array('pref_id' => 1))->row_array();
			$this->CI->cache->file->save('aws_cache_file', $get_aws_data, 10080);
		}else{
			$get_aws_data = $this->CI->cache->file->get('aws_cache_file');
		}
		
		if(empty($get_aws_data['access_key']) || empty($get_aws_data['secret_key']) || empty($get_aws_data['bucket_name']) || empty($get_aws_data['region']) ){
			$this->CI->auth->set_error_message("Please first fill the AWS S3 Bucket details in Admin preferences");
			$this->CI->session->set_flashdata($this->CI->auth->get_messages_array());
			redirect(base_url()."administrative/preference/aws_bucket/");
		}

		$this->CI->load->library('s3', $get_aws_data);
		$this->CI->config->load('s3', TRUE);
		$s3_config = $this->CI->config->item('s3');

		$this->folder_name = $s3_config['folder_name'];
		$this->pro_docs_folder_name = $s3_config['pro_docs_folder_name'];
		//$this->applicant_folder_name = $s3_config['applicant_folder_name'];
		$this->bucket_name = $get_aws_data['bucket_name'];
		$this->region = $get_aws_data['region'];
		$this->s3_url = "https://".$this->bucket_name.".s3.".$this->region.".amazonaws.com/";
	}

	//upload file to s3 bucket
	function upload_file($file_path, $folder_name=NULL, $s3_file=NULL, $already_file=NULL){
		if(!empty($already_file) && isset($already_file)){
			//$delete = $this->CI->s3->deleteObject($this->bucket_name,$this->applicant_folder_name.$folder_name.$already_file);
			$delete = $this->CI->s3->deleteObject($this->bucket_name,$folder_name.$already_file);	
		}
		$mime_type = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file_path);
		$saved = $this->CI->s3->putObjectFile(
			$file_path,
			$this->bucket_name,
			$folder_name.$s3_file,
			S3::ACL_AUTHENTICATED_READ,
			array(),
			$mime_type
		);
		if ($saved) {
			return true;
		}
	}

	//Get file from s3 bucket
	function get_file($s3_file){
		//$get = $this->CI->s3->getObject($this->bucket_name,$this->applicant_folder_name.$s3_file);
		$get = $this->CI->s3->getObject($this->bucket_name, $s3_file);
		return $get;
	}

	//copy s3 file
	function copy_s3_file($src_s3_file, $dest_s3_file){
		$copy_file = $this->CI->s3->copyObject($this->bucket_name, $src_s3_file, $this->bucket_name, $dest_s3_file);
		return $copy_file;
	}

	//Delete s3 file
	function delete_s3_file($s3_file){
		$delete = $this->CI->s3->deleteObject($this->bucket_name,$s3_file);
		return $delete;
	}

	//Save File to specific location
	function getSaveFileLocation($s3_file, $saveTo = NULL ){
		$get = $this->CI->s3->getObject($this->bucket_name, $s3_file, $saveTo);
		return $get;
	}

	//upload file to s3 bucket
	function upload_aws_file($file_path, $folder_name=NULL, $s3_file=NULL){
		$mime_type = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file_path);
		$saved = $this->CI->s3->putObjectFile(
			$file_path,
			$this->bucket_name,
			$folder_name.$s3_file,
			S3::ACL_AUTHENTICATED_READ,
			array(),
			$mime_type
		);
		if ($saved) {
			return true;
		}	
	}

	//Get project document
	function get_aws_file($s3_file){
		$get = $this->CI->s3->getObject($this->bucket_name,$this->folder_name.$s3_file);
		return $get;
	}

	//upload project document file
	function upload_docs_file($file_path, $s3_file){
		$mime_type = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file_path);
		$saved = $this->CI->s3->putObjectFile(
			$file_path,
			$this->bucket_name,
			$s3_file,
			S3::ACL_AUTHENTICATED_READ,
			array(),
			$mime_type
		);
		if ($saved) {
			return true;
		}
	}

	//get project folder and files
	function get_docs_file($s3_file){
		$get = $this->CI->s3->getObject($this->bucket_name,$s3_file);
		return $get;
	}

	//Delete Project Document from bucket
	function delete_docs_file($s3_file){
		$delete = $this->CI->s3->deleteObject($this->bucket_name,$s3_file);
		if ($delete) {
			return true;
		}
	}

	//function added to get the aws file url for the payment sheet
	// public function get_file_url($key, $expires = '+5 minutes') {
	// 	$cmd = $this->s3->getCommand('GetObject', [
	// 		'Bucket' => $this->bucket_name,
	// 		'Key' => $key
	// 	]);
	// 	$request = $this->s3->createPresignedRequest($cmd, $expires);
	// 	return (string) $request->getUri();
	// }


}

