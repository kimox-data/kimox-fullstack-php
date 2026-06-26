<?php

      class Contact_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get contact data
            public function get_contact_data($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get Shuffled data from here
            public function suffled_data()
            {

                  $data = array(
                        ['path' => 'catch-0.png', 'name' => "ziGcsD"],
                        ['path' => 'catch-1.png', 'name' => "cAtche"],
                        ['path' => 'catch-2.png', 'name' => "mbgcrs"],
                        ['path' => 'catch-3.png', 'name' => "nvbsjs"],
                        ['path' => 'catch-4.png', 'name' => "hd6sh7"],
                        ['path' => 'catch-5.png', 'name' => "gvds53"],
                        ['path' => 'catch-6.png', 'name' => "xs74fv"],
                        ['path' => 'catch-7.png', 'name' => "y3ury3"],
                        );
                        shuffle($data);

                        $my_slice = array_slice($data, 0, 1);
                        foreach($my_slice as $sls){
                        return $sls;
                        }

            }


            // Send contact messages
            public function send_contact_message($table_name, $name, $email, $message, $contact_number, $subject)
            {
                  $data = array(
                        'name' => $name,
                        'email' => $email,
                        'contact_number' => $contact_number,
                        'subject' => $subject,
                        'message' => $message,
                        'status' => 0,
                  );
                  $this->db->insert($table_name, $data);
                  return true;
            }
      }