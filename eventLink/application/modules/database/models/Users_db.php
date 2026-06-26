<?php

class Users_db extends CI_Model{
    // Constructor
    public function __construct(){
        parent:: __construct();
        $this->load->database();
    }

    // Register Users from here
    public function enroll_user($table_name, $username, $user_email, $data)
    {
        // Check username
        $this->db->where('username', $username);
        $name = $this->db->get($table_name);
        if ($name->num_rows() > 0) {
            return 'name';
        }
    
        // Check email
        $this->db->where('user_email', $user_email);
        $email = $this->db->get($table_name);
        if ($email->num_rows() > 0) {
            return 'email';
        }
    
        // If both do not exist, insert
        if ($this->db->insert($table_name, $data)) {
            return 'inserted'; // Return a clear status
        } else {
            return 'error'; // Optional: return error if insert fails
        }
    }

    // Login here
    function user_login($uname,$pass)
    {
        $this->db->where('username',$uname);               
        $this->db->where('password',$pass);
        $qry=$this->db->get("tbl_users");
        if($qry->num_rows()>0)
        {
            $result=$qry->result_array();
            return $result;
            
        }
    }

        // Recover password
        function recover_password($username, $user_email,$new_password)
        {
            $this->db->where('username',$username);               
            $this->db->where('user_email',$user_email);
            $qry=$this->db->get("tbl_users");
            if($qry->num_rows()>0)
            {
                $result=$qry->result_array();
                $this->db->where('username', $username);
                $this->db->where('user_email', $user_email);
                $this->db->update('tbl_users', array('password' => $new_password));
                return $result;
                
            }
        }
    
}