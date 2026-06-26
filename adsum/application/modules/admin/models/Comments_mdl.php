<?php

      class Comments_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
                // $this->load->model('database/admin_db');
            }
            
            // Contact messages
            public function get_all_comment_nomaly($table_name, $colum_name = FALSE, $comment_value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select();
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $comment_value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Mark comment as approved
            public function mark_comment_as_approved($table_name, $colum_name, $comment_id, $is_approved)
            {
                $data = array(
                    'is_approved' => $is_approved
                );

                $this->db->where($colum_name, $comment_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete selected comment
            public function delete_selected_comment($table_name, $colum_name, $comment_id)
            {
                $this->db->where($colum_name, $comment_id);
                $this->db->delete($table_name);
                return true;
            }

            // Delete all comments
            public function delete_all_comments($table_name)
            {
                $this->db->empty_table($table_name);
                return true;
            }
      }