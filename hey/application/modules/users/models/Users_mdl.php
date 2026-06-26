<?php

      class Users_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
                // $this->load->model('db/users_db');
            }


            //  Get all related data and use it
            public function get_all_data($table_name, $id = FALSE){
                $this->load->model('db/db_connector');

                if($id === FALSE){
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $query = $this->db->get_where('departments', array('dep_id' => $id));
                    return $query;
            }

            // Register Users from here
            public function register_user($table_name, $enc_password, $normal_password){
                $this->load->model('db/users_db');

                $now = new DateTime();
                $key = $now->format('Y-m-d H:i:s.u');
                $chars = array(':', '.', ' ');
                $replaces = array('@', '*', '%');
                $k = str_replace($chars, $replaces, $key);
                    $data = array(
                        'first_name' => ucfirst($this->input->post('first_name')),
                        'last_name' => ucfirst($this->input->post('last_name')),
                        'email' => $this->input->post('email'),
                        'gender' => $this->input->post('gender'),
                        'birth_date' => $this->input->post('birth_date'),
                        'hey_key' => "U-".$k,
                        'profile_image' => "no_image.jpg",
                        'password' => $enc_password,
                        'user_style' => 'style',
                        'normal_password' => $normal_password,
                        'is_login' => 0
                    );

                    $this->users_db->register_users_data($table_name, $data);
                    return true;
    
            }


            // Register Companies from here
            public function company_register($table_name, $enc_password, $normal_pass){
                $this->load->model('db/users_db');

                $now = new DateTime();
                $key = $now->format('Y-m-d H:i:s.u');
                $chars = array(':', '.', ' ');
                $replaces = array('@', '*', '%');
                $k = str_replace($chars, $replaces, $key);
                    $data = array(
                        'company_name' => $this->input->post('company_name'),
                        'company_email' => $this->input->post('company_email'),
                        'company_role' => $this->input->post('company_role'),
                        'company_hey_key' => "COMP-".$k,
                        'company_logo' => "thumbnail1.png",
                        'company_image' => "thumbnail1.png",
                        'company_style' => "style",
                        'password' => $enc_password,
                        'normal_password' => $normal_pass,
                    );

                    $this->users_db->register_users_data($table_name, $data);
                    return true;
    
            }

            // Master Login here
            function master_login($em,$pw)
            {
                $this->db->where('master_email',$em);               
                $this->db->where('master_password',$pw);
                $qry=$this->db->get("tbl_master_accounts");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }

            // Login here
            function logindata($em,$pw)
            {
                $this->db->where('email',$em);               
                $this->db->where('password',$pw);
                $qry=$this->db->get("tbl_users");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }

            // Company Login here
            function company_login($em,$pw)
            {
                $this->db->where('company_email',$em);               
                $this->db->where('password',$pw);
                $qry=$this->db->get("tbl_companies");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }

            // update login column
            public function last_seen($user_access, $user_id, $security_key){
                $data = array(
                    'login' => 1,
                    'last_seen' => "Staff Online"
                );
                $this->users_db->update_user_here('tbl_users', 'user_id', $user_id, $data);
            }

            // Request New Password
            public function request_new_password($table_name){
                $hey_key = $this->input->post('hey_key');

                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('hey_key', $hey_key);
                $query = $this->db->get();
                $k = $query->row_array();
                $count = $query->num_rows();
                if($count != 1){
                    return FALSE;
                }else{
                    $key = date('H:i:s');
                    $k = str_replace(':', '@', $key);

                    $data = array(
                        // 'password' => md5('HEY-'.$k),
                        'password' => md5($hey_key),
                        'normal_password' => $hey_key
                    );
                    $this->db->where('hey_key', $hey_key);
                    $this->db->update($table_name, $data);
                    return $h;
                }
                
            }

            // Request New Company Password
            public function request_new_company_password($table_name){
                $company_hey_key = $this->input->post('company_hey_key');

                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('company_hey_key', $company_hey_key);
                $query = $this->db->get();
                $k = $query->row_array();
                $count = $query->num_rows();
                if($count != 1){
                    return FALSE;
                }else{
                    $key = date('H:i:s');
                    $k = str_replace(':', '@', $key);

                    $data = array(
                        // 'password' => md5('HEY-'.$k),
                        'password' => md5($company_hey_key),
                    );
                    $this->db->where('company_hey_key', $company_hey_key);
                    $this->db->update($table_name, $data);
                    return TRUE;
                }
                
            }

            // logout here
            public function logout($table_name)
            {
                $this->load->model('db/users_db');
                    $last_hour = date('Y-m-d H:i:s', strtotime('2hours'));

                    $data = array(
                        'login' => 0,
                        'last_seen' => $last_hour,
                    );

                    $this->users_db->update_user_by_self($table_name, 'user_id', $this->session->userdata('user_id'), $data);
                    return true;
            }

            // Load Catches
            public function catches()
            {
                $catch_data = array(
                    ['path' => 'catch0.png', 'name' => "C8JRC3"],
                    ['path' => 'catch1.png', 'name' => "BJ7H1A"],
                    ['path' => 'catch2.png', 'name' => "VJ7K8Q"],
                    ['path' => 'catch3.png', 'name' => "B1ZP5V"],
                    ['path' => 'catch4.png', 'name' => "R6J1HC"],
                    ['path' => 'catch5.png', 'name' => "NS1V2S"],
                    ['path' => 'catch6.png', 'name' => "K3R1A5"],
                    ['path' => 'catch7.png', 'name' => "KV9S7G"],
                    ['path' => 'catch8.png', 'name' => "F7H1SA"],
                    ['path' => 'catch9.png', 'name' => "7SG1W5"],
                    ['path' => 'catch10.png', 'name' => "HG83H1"],
                );

                shuffle($catch_data);

                $my_slice = array_slice($catch_data, 0, 1);
                foreach($my_slice as $sls){
                    return $sls;
                }
            }

      }