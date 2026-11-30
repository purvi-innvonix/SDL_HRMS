<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exchange_m extends CI_Model {
    
    /**
     * Saves the current USD exchange rate in the cost_settings table.
     * The method copies the expense_per_head value from the most recent row
     * in the cost_settings table and inserts a new row with the current date,
     * the given USD exchange rate, and the copied expense_per_head value.
     * 
     * @param float $rate The USD exchange rate to be saved
     * @return bool True if the operation is successful, false otherwise
     */
    public function save_usd_rate($rate) {
        $adjusted_rate = max(0, $rate - 0.75);// Calculate the adjusted rate for buffer of 0.75
        $this->db->trans_start();
        $new_date = "01-".$get_date;
		$date = date("Y-m-d", strtotime($new_date));
    
        // Fetch the last inserted row
        $last_row = $this->db
            ->select('*')
            ->from('cost_settings')
            ->order_by('id', 'DESC') // Assuming 'id' is the primary key
            ->limit(1)
            ->get()
            ->row_array();
    
        if (!$last_row) {
            log_message('error', 'No existing rows found in cost_settings to copy values.');
            $this->db->trans_rollback();
            return false;
        }
    
        // Prepare the data for the new row
        $data = [
            'usd_exchange_rate' => $adjusted_rate, 
            'expense_per_head' => $last_row['expense_per_head'], 
            'date' => date('Y-m-d'), 
            'created_by' => $last_row['created_by'], 
            'updated_by' => $last_row['updated_by'], 
            'created_date' => date('Y-m-d H:i:s'), 
            'updated_date' => date('Y-m-d H:i:s'), 
        ];
    
        // Insert the new row into the database
        $this->db->insert('cost_settings', $data);
    
        // Complete the transaction
        $this->db->trans_complete();
    
        // Check the transaction status
        if ($this->db->trans_status() === FALSE) {
            // Transaction failed, roll back
            log_message('error', 'Failed to insert USD exchange rate into cost_settings.');
            return false;
        } else {
            // Transaction successful
            log_message('info', 'USD exchange rate inserted successfully into cost_settings.');
            return true;
        }
    }
}
