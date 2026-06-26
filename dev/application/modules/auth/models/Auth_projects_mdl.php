<?php

    class Auth_projects_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }


        // Get project data from here
        public function get_projects_data($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $query = $this->db->get()->row_array();
                return $query;
            }
        }


        // update project post 
        public function project_add($table_name, $image)
        {
            $data = array(
                'project_name' => $this->input->post('project_name'),
                'has_url' => $this->input->post('has_url'),
                'project_url' => $this->input->post('project_url'),
                'project_icon' => $this->input->post('project_icon'),
                'project_description' => $this->input->post('project_description'),
                'project_image' => $image,

            );
            $this->db->insert($table_name, $data);
            return true;
        }


        // update project post 
        public function project_update($table_name, $image, $column_name, $project_id)
        {
            $data = array(
                'project_name' => $this->input->post('project_name'),
                'has_url' => $this->input->post('has_url'),
                'project_url' => $this->input->post('project_url'),
                'project_icon' => $this->input->post('project_icon'),
                'project_description' => $this->input->post('project_description'),
                'project_image' => $image,

            );
            $this->db->where($column_name, $project_id);
            $this->db->update($table_name, $data);
            return true;
        }


        // Delete project posts from here
        public function project_delete($table_name, $column_name, $project_id)
        {
            $this->db->where($column_name,$project_id);
            $this->db->delete($table_name);
            return true;
        }

    }