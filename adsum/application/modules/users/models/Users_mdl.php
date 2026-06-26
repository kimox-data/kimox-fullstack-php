<?php

      class Users_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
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
            public function register_user($table_name, $enc_password, $stf_img){
                $this->load->model('db/users_db');

                    $data = array(
                        'user_access' => $this->input->post('user_access'),
                        'security_key' => $this->input->post('security_key'),
                        'username' => $this->input->post('username'),
                        'user_image' => $stf_img,
                        'full_name' => $this->input->post('full_name'),
                        'password' => $enc_password
                    );

                    $access = $this->input->post('user_access');
                    $name = $this->input->post('username');
                    $user_access = $this->users_db->block_user_by_access($table_name)->num_rows();
                    $u_name = $this->users_db->block_user_by_username($table_name, $name)->num_rows();

                        if($user_access == 1 and $access == 1){
                            return FALSE;
                        }elseif($u_name > 0){
                            return "name_failed";
                        }else{

                            $this->users_db->register_users_data($table_name, $data);
                            return true;
                            
                        }
    



            }

            // Login here
            function logindata($un,$pw)
            {
                $this->db->where('username',$un);               
                $this->db->where('password',$pw);
                $qry=$this->db->get("tbl_adsum_users");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }

            // Worker login here
            function staff_logindata($staff_id, $staff_phone)
            {
                $this->db->where('phone', $staff_phone);
                $this->db->where('staff_id', $staff_id);
                $qry=$this->db->get("tbl_staff");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }

            // Request New Password
            public function request_new_password($table_name){
                $username = $this->input->post('username');
                $security_key = $this->input->post('security_key');

                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('username', $username);
                $this->db->where('security_key', $security_key);
                $query = $this->db->get()->row_array();
                if(empty($query)){
                    return FALSE;
                }else{
                    $data = array(
                        'password' => md5('password'),
                    );
                    $this->db->where('username', $query['username']);
                    $this->db->where('security_key', $query['security_key']);
                    $this->db->update($table_name, $data);
                    return true;
                }
                
            }

            
            // // User Login here
            // public function login($username, $password){
            //     // validate
            //     $this->db->where('username', $username);
            //     $this->db->where('password', $password);
                
            //     $results = $this->db->get('users');

            //         if ($results->num_rows() == 1) {
            //             return $results->row(0)->user_id;
            //         }
            //         else{
            //             return false;
            //         }
            // }

            // Check username if it is exists
            // public function check_username_exists($username){
            //     $query = $this->db->get_where('users', array('username' => $username));

            //         if(empty($query->row_array())){
            //             return true;
            //         }else{
            //             return false;
            //         }
            // }
      }