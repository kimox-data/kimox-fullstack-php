<?php

      class Contact_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
                $this->load->library('email');
            }

            // Get contact data single row
            public function get_contact_data_single_row($table_name)
            {
                  $this->db->select('*');
                  $this->db->from($table_name);
                  $this->db->limit(1);
                  $query = $this->db->get();
                  return $query->row_array();
            }

            // Get contact data multi rows
            public function get_contact_data($table_name, $column_name = FALSE, $caller_value = FALSE)
            {
                  if($column_name === FALSE){
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $query = $this->db->get();
                        return $query->result();
                  }else{
                        $this->db->select('*');
                        $this->db->from($table_name);
                        $this->db->where($column_name, $caller_value);
                        $query = $this->db->get();
                        return $query->row_array();
                  }
            }

            // Get Shuffled data from here
            public function suffled_data(){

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

            // Send contact message from here
            public function send_contact_message($table_name){
                  $data = array(
                        'name' => $this->input->post('name'),
                        'email' => $this->input->post('email'),
                        'subject' => $this->input->post('subject'),
                        'phone' => $this->input->post('phone'),
                        'message' => $this->input->post('message'),
                        'status' => 0,
                  );
                  $this->db->insert($table_name, $data);

                  // Send email to yourself
                  $this->email->from($data['email'], $data['name']);
                  $this->email->to('info@adsum-capital.com'); // your email address
                  $this->email->subject('New Form Submission');

                  // Construct the email message using form data
                  $message = "Name: {$data['name']}\n";
                  $message .= "Email: {$data['email']}\n";
                  $message .= "Subject: {$data['subject']}\n";
                  $message .= "Phone: {$data['phone']}\n";
                  $message .= "Message: {$data['message']}";

                  $this->email->message($message);

                  // Uncomment the line below to send the email
                  $this->email->send();

                  return true;
            }
      }