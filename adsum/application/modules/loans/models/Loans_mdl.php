<?php

      class Loans_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Apply a loan
            public function applicant_data($table_name, $data)
            {
                  $this->db->insert($table_name, $data);
                  if ($this->db->affected_rows() > 0) {
                        // Return the ID of the inserted row
                        return $this->db->insert_id();
                    } else {
                        // Return false if no rows were affected
                        return false;
                    }
            }

            // Apply a loan
            public function submit_application($table_name, $data)
            {
                  $this->db->insert($table_name, $data);
                  return true;
            }

            // Drop all tables data
            public function drop_all_tables_data()
            {
                  $this->db->empty_table('tbl_applicant');
                  $this->db->empty_table('tbl_next_of_kin');
                  $this->db->empty_table('tbl_educations');
                  $this->db->empty_table('tbl_collateral_details');
                  $this->db->empty_table('tbl_referees');
                  $this->db->empty_table('tbl_employers');
                  $this->db->empty_table('tbl_self_employed');
                  $this->db->empty_table('tbl_other_loan_facilities');
                  $this->db->empty_table('tbl_purpose_of_loan');
                  $this->db->empty_table('tbl_how_do_you_know_us');
                  return true;
            }

      }