<?php

      class Appointment_mdl extends CI_Model{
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

            // Set appointment
            public function set_appointment($table_name, $data){
                  $this->db->insert($table_name, $data);
                  // die('Inserted');
                  return true;
            }

      }