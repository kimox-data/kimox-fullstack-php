<?php

    class Loans_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get loans data here
        public function get_loans_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_next_of_kin', 'tbl_next_of_kin.applicant_id = tbl_applicant.applicant_id');
                $this->db->join('tbl_employers', 'tbl_employers.applicant_id = tbl_applicant.applicant_id', 'left');
                $this->db->join('tbl_self_employed', 'tbl_self_employed.applicant_id = tbl_applicant.applicant_id', 'left');
                $this->db->join('tbl_other_loan_facilities', 'tbl_other_loan_facilities.applicant_id = tbl_applicant.applicant_id', 'left');
                $this->db->join('tbl_purpose_of_loan', 'tbl_purpose_of_loan.applicant_id = tbl_applicant.applicant_id');
                $this->db->join('tbl_how_do_you_know_us', 'tbl_how_do_you_know_us.applicant_id = tbl_applicant.applicant_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                // $this->db->join('tbl_next_of_kin', 'tbl_next_of_kin.applicant_id = tbl_applicant.applicant_id');
                // // $this->db->join('tbl_employers', 'tbl_employers.applicant_id = tbl_applicant.applicant_id');
                // $this->db->join('tbl_self_employed', 'tbl_self_employed.applicant_id = tbl_applicant.applicant_id');
                // $this->db->join('tbl_other_loan_facilities', 'tbl_other_loan_facilities.applicant_id = tbl_applicant.applicant_id');
                // $this->db->join('tbl_purpose_of_loan', 'tbl_purpose_of_loan.applicant_id = tbl_applicant.applicant_id');
                // $this->db->join('tbl_how_do_you_know_us', 'tbl_how_do_you_know_us.applicant_id = tbl_applicant.applicant_id');
                return $query;
            }
        }

        // Get new loans data
        public function get_new_loans_data($table_name, $column_name = FALSE, $value = FALSE, $limit = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->order_by($column_name, $value);
            $this->db->limit($limit);
            $query = $this->db->get()->row_array();
            return $query;
        }
    }