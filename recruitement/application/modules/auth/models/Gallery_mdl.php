<?php

    class Gallery_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get single row data
        public function get_single_row_data($table_name)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->limit(1);
            $query = $this->db->get();
            return $query->row_array();
        }

        // Get all gallery data
        public function get_all_gallery_data($table_name, $column_name = FALSE, $value =FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get();
                return $query->result();
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get();
                return $query->row_array();
            }
        }

        // Update gallery header
        public function update_gallery_header($table_name, $image, $column_name, $id)
        {
            $data = array(
                'main_header' => $this->input->post('main_header'),
                'sub_header' => $this->input->post('sub_header'),
                'header_bg' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('Header updated');
            return true;
        }

        // Add gallery
        public function add_gallery($table_name, $image)
        {
            $data = array(
                'legend_title' => $this->input->post('legend_title'),
                'legend_description' => $this->input->post('legend_description'),
                // 'gallery_data' => 0,
                'image' => $image,
            );
            $this->db->insert($table_name, $data);
            // die('gall added');
            return true;
        }

        // Update gallery
        public function update_gallery($table_name, $image, $column_name, $id)
        {
            $data = array(
                'legend_title' => $this->input->post('legend_title'),
                'legend_description' => $this->input->post('legend_description'),
                // 'gallery_data' => 0,
                'image' => $image,
            );

            $this->db->where($column_name, $id);
            $this->db->update($table_name, $data);
            // die('gall updated');
            return true;
        }

        // Delete gallery
        public function delete_gallery($table_name, $column_name, $id)
        {
            $this->db->where($column_name, $id);
            $this->db->delete($table_name);
            return true;
        }
    }