<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exchange_USD extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Exchange_m');
        $this->load->helper('url');
    }

    public function fetch_usd_rate() {
        // API URL
        $api_url = "https://api.freecurrencyapi.com/v1/latest?apikey=fca_live_qHye4crBSGb50DWisxGwazVpebNzVdnGBkfVg6k8";
        
        // Use cURL to make API call
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        // Execute and decode response
        $response = curl_exec($ch);
        curl_close($ch);
    
        if ($response) {
            $data = json_decode($response, true);
            
            if (isset($data['data']['INR'])) { 
                $usd_rate = $data['data']['INR']; 
                if ($this->Exchange_m->save_usd_rate($usd_rate)) {
                    log_message('info', "USD rate saved successfully: $usd_rate");
                } else {
                    log_message('error', "Failed to save USD rate to the database.");
                }
            } else {
                log_message('error', "USD rate not found in API response.");
            }
        } else {
            log_message('error', "Failed to fetch USD rate from API.");
        }
    }
    
}
