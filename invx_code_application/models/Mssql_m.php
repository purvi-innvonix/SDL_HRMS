<?php

if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

class Mssql_m extends CI_Model {
	private $another_db;
	function __construct() {
		parent::__construct();
		$this->another_db = $this->load->database('anotherdb', TRUE);
	}

	public function getSomething() {
		$data = [];
		//print_r($this->another_db);
		$this->another_db->select('*');
		$this->another_db->from('Users');
		$q = $this->another_db->get();
		if ($q->num_rows() > 0) {
			foreach ($q->result() as $row) {
				$data[] = $row;
			}
		} else {
			return FALSE;
		}
		echo "<pre>";
		print_r($data);
		//$this->another_db->close();
	}
}