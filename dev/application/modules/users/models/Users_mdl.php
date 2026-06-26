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
                $this->db->where('email',$un);               
                $this->db->where('password',$pw);
                $qry=$this->db->get("tbl_users");
                if($qry->num_rows()>0)
                {
                    $result=$qry->result_array();
                    return $result;
                    
                }
            }


      }