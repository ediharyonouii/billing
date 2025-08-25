<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Billing extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('curl');
        $this->load->helper('url');
        
        
        				$this->load->model('token/token_uwm_model','tkn');//live1
        				$this->load->model('token/token_uwm_model_dev','tkn_dev');//dev     
        				
        				     				$this->load->model('billing/billing_model','billings');//dev  
    }

    public function index() {
    }
    
    ///angkat model:
        // Function to get billing data from the API LIVE!!!
        
public function get_tagihan_simak_live() {
    // Get the token and student ID
    $token = $this->tkn->token_simak();
    $id = $this->session->userdata('id');
    
    // Prepare data for the API request
    $request_data = array(
        'token' => $token,
        'mahasiswa_kode' => $id
    );
    $data_json = json_encode($request_data);

    // Log the data being sent to the API (for debugging)
    log_message('debug', 'Request Data: ' . $data_json);

    // Set up the API URL for the development environment
    $url_dev = 'https://api.widyamataram.ac.id/bil_billing/get_tagihan_simak'; 

    // Make the POST request using CURL
    $this->curl->create($url_dev);
    $this->curl->option(CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json', 
        'Content-Length: ' . strlen($data_json)
    ));
    $this->curl->post($data_json);
    $result = $this->curl->execute();

    // Decode the JSON response
    $response = json_decode($result, true);

    // Group the data by the last 6 digits of the key
    $grouped_data = [];
    if (!empty($response['data'])) {
        foreach ($response['data'] as $key => $bill) {
            // Get the last 6 digits of the key
            $last_6_digits = substr($key, -6);

            // Group by the last 6 digits
            if (!isset($grouped_data[$last_6_digits])) {
                $grouped_data[$last_6_digits] = [];
            }
            $grouped_data[$last_6_digits][$key] = $bill;
        }
    }

    // Pass grouped data to the view
    $data['grouped_data'] = $grouped_data;

    // Load the view
    $data['center'] = 'billing/index_final_live'; //update dari index1
   // $data['center'] = 'billing/index1_live'; //update dari index1    
    $this->load->view('dashboard/v_dashboard_univ', $data);
}
///

public function get_tagihan_lunas() {
    // Get the token and student ID
    $token = $this->tkn->token_simak();
    $id = $this->session->userdata('id');
    
    // Prepare data for the API request
    $request_data = array(
        'token' => $token,
        'mahasiswa_kode' => $id
    );
    $data_json = json_encode($request_data);

    // Log the data being sent to the API (for debugging)
    log_message('debug', 'Request Data: ' . $data_json);

    // Set up the API URL for the development environment
    $url_dev = 'https://api.widyamataram.ac.id/bil_billing/get_tagihan_simak'; 

    // Make the POST request using CURL
    $this->curl->create($url_dev);
    $this->curl->option(CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json', 
        'Content-Length: ' . strlen($data_json)
    ));
    $this->curl->post($data_json);
    $result = $this->curl->execute();

    // Decode the JSON response
    $response = json_decode($result, true);

    // Group the data by the last 6 digits of the key
    $grouped_data = [];
    if (!empty($response['data'])) {
        foreach ($response['data'] as $key => $bill) {
            // Get the last 6 digits of the key
            $last_6_digits = substr($key, -6);

            // Group by the last 6 digits
            if (!isset($grouped_data[$last_6_digits])) {
                $grouped_data[$last_6_digits] = [];
            }
            $grouped_data[$last_6_digits][$key] = $bill;
        }
    }

    // Pass grouped data to the view
    $data['grouped_data'] = $grouped_data;

    // Load the view
    $data['center'] = 'billing/index_tagihan_lunas'; //update dari index1
   // $data['center'] = 'billing/index1_live'; //update dari index1    
    $this->load->view('dashboard/v_dashboard_univ', $data);
}
///
////

public function get_tagihan_simak() {
    // Get the token and student ID
    $token = $this->tkn_dev->token_simak();
    $id = $this->session->userdata('id');
    
    // Prepare data for the API request
    $request_data = array(
        'token' => $token,
        'mahasiswa_kode' => $id
    );
    $data_json = json_encode($request_data);

    // Log the data being sent to the API (for debugging)
    log_message('debug', 'Request Data: ' . $data_json);

    // Set up the API URL for the development environment
    $url_dev = 'http://202.162.33.122:10001/bil_billing/get_tagihan_simak'; 

    // Make the POST request using CURL
    $this->curl->create($url_dev);
    $this->curl->option(CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json', 
        'Content-Length: ' . strlen($data_json)
    ));
    $this->curl->post($data_json);
    $result = $this->curl->execute();

    // Decode the JSON response
    $response = json_decode($result, true);

    // Group the data by the last 6 digits of the key
    $grouped_data = [];
    if (!empty($response['data'])) {
        foreach ($response['data'] as $key => $bill) {
            // Get the last 6 digits of the key
            $last_6_digits = substr($key, -6);

            // Group by the last 6 digits
            if (!isset($grouped_data[$last_6_digits])) {
                $grouped_data[$last_6_digits] = [];
            }
            $grouped_data[$last_6_digits][$key] = $bill;
        }
    }

    // Pass grouped data to the view
    $data['grouped_data'] = $grouped_data;

    // Load the view
    $data['center'] = 'billing/index1'; //update dari index1
    $this->load->view('dashboard/v_dashboard_univ', $data);
}

    ////
    //detail tagihanxxxxx
    public function detail_tagihan() {
     $id = $this->session->userdata('id');//dev
        // Get the billing data from the model
        $data = $this->billings->get_billing_data($id);

        // Check if data was returned successfully
        if (isset($data['kode']) && $data['kode'] == 200) {
            // Load the view and pass the data
            $this->load->view('billing/index', array('data' => $data));
        } else {
            // If there's an error or no data, load the error view
            $this->load->view('billing/error');
        }
    
    }
    /////
    public function get_list_dev() {
        // Ganti dengan token dan ID mahasiswa yang sesuai
        $token = $this->tkn->token_simak();
        $token_dev = $this->tkn_dev->token_simak();
            
        //$id = '123';//dev
        $id = $this->session->userdata('id');//dev
        
        $mytoken = array(
            'token' => $token_dev,
            'mahasiswa_kode' => $id
        );
        $data_manual = json_encode($mytoken);
        log_message('debug', 'Data Manual: ' . $data_manual);

        // Set up CURL request
        //$url = 'https://api.widyamataram.ac.id/bil_billing/get_list';
        //$url_dev = 'http://202.162.33.122:10001/bil_billing/get_list';  
        $url_dev = 'http://202.162.33.122:10001/bil_billing/get_tagihan'; 
     
        $this->curl->create($url_dev);
        $this->curl->option(CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data_manual)));
        $this->curl->post($data_manual);
        $result = $this->curl->execute();

//echo $result;
        // Decode the JSON response
        $data['result'] = json_decode($result, true);

        // Load the view and pass the data
        
       // $this->load->view('simkeu/billing_view', $data);//live
       //	$data['center']='simkeu/billing_view_dev'; //get_list
       	      	$data['center']='simkeu/billing_tagihan_dev'; //get_tagihan
    	$this->load->view('dashboard/v_dashboard_univ',$data);
                //$this->load->view('simkeu/billing_view', $data); //dev
                
    }
    

    
public function get_list() {
    // Ganti dengan token dan ID mahasiswa yang sesuai
    $token = $this->tkn->token_simak();
    $id = $this->session->userdata('id');

    $mytoken = array(
        'token' => $token,
        'mahasiswa_kode' => $id
    );
    $data_manual = json_encode($mytoken);
    log_message('debug', 'Data Manual: ' . $data_manual);

    // Set up CURL request
    $url = 'https://api.widyamataram.ac.id/bil_billing/get_tagihan';
    
    $this->curl->create($url);
    $this->curl->option(CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data_manual)));
    $this->curl->post($data_manual);
    $result = $this->curl->execute();

    // Decode the JSON response
    $data['result'] = json_decode($result, true);

    // Cek apakah response berhasil
    if (isset($data['result']['kode']) && $data['result']['kode'] == "200") {
        // Ambil presensi dari response
        $data_view['presensinya'] = $data['result']['data'];

        // Ambil tahun ajaran yang unik berdasarkan un_tahun_ajaran_id
        $data_view['tahun_ajaran'] = [];
        foreach ($data_view['presensinya'] as $store) {
            // Memastikan data yang didapat dari get_unique_tahun_ajaran
            $tahun_ajaran_data = $this->tkn->get_unique_tahun_ajaran($store['un_tahun_ajaran_id']);
            if (!empty($tahun_ajaran_data)) {
                $data_view['tahun_ajaran'][$store['un_tahun_ajaran_id']] = $tahun_ajaran_data[0]->tahun_ajaran_judul; // Ambil judul tahun ajaran
            }
        }
        
        // Load the view and pass the data
        $data_view['center'] = 'simkeu/billing_tagihan_x'; // Set tampilan
        $this->load->view('dashboard/v_dashboard_univ', $data_view);
    } else {
        // Tangani error jika kode tidak 200
        log_message('error', 'Response Error: ' . json_encode($data['result']));
        // Tampilkan halaman error atau redirect sesuai kebutuhan
    }

    $this->curl->close(); // Pastikan untuk menutup CURL
}    
    
}
