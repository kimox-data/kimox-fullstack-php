<?php

    class Users_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            // $this->load->database();
            $this->load->model('database/users_db');
        }

        // Register Users from here
        public function enroll_user($table_name, $username, $user_email, $enc_password){
            $data = array(
                'full_name' => $this->input->post('full_name'),
                'username' => $username,
                'user_email' => $user_email,
                'gender' => $this->input->post('gender'),
                'role' => $this->input->post('role'),
                'password' => $enc_password,
            );

            $query = $this->users_db->enroll_user($table_name, $username, $user_email, $data);
            return $query;

        }

        // Add Entrence Staff
        public function add_entrence_staff($table_name, $username, $user_email, $enc_password, $user_id){
            $data = array(
                'full_name' => $this->input->post('full_name'),
                'username' => $username,
                'user_email' => $user_email,
                'gender' => $this->input->post('gender'),
                'role' => $this->input->post('role'),
                'ref_id' => $user_id,
                'password' => $enc_password,
            );

            $query = $this->users_db->enroll_user($table_name, $username, $user_email, $data);
            return $query;

        }
        
        // Login here
        function user_login($uname,$pass)
        {
            $result = $this->users_db->user_login($uname, $pass);
            return $result;

        }

        // Recover password
        function recover_password($username, $user_email, $new_password)
        {
            $result = $this->users_db->recover_password($username, $user_email, $new_password);
            return $result;

        }

    }