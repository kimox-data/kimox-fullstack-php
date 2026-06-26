<?php

      class Users_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
                $this->load->model('db/users_db');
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

                $key = date('H:i:s');
                $k = str_replace(':', '', $key);
                    $data = array(
                        'user_access' => $this->input->post('user_access'),
                        'security_key' => "swift".$k,
                        'username' => $this->input->post('username'),
                        'user_image' => $stf_img,
                        'full_name' => $this->input->post('full_name'),
                        'password' => $enc_password,
                        'login' => 0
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
                $qry=$this->db->get("tbl_master_users");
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
                $this->users_db->update_user_here('tbl_master_users', 'user_id', $user_id, $data);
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

            // login here
            function logout($table_name)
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

      }