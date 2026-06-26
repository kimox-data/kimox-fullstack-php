<?php

    class Chatbot_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }


        // Get chatbot data from here
        public function get_chatbot_data($table_name, $column_name = FALSE, $value = FALSE)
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

        // Get nomal data
        public function get_nomal_data($table_name, $column_name = FALSE, $value = FALSE)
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



        // // Get chatbot data from here
        // public function get_chatbot_data($table_name, $column_name = FALSE, $value = FALSE)
        // {
        //     if($column_name === FALSE){
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $query = $this->db->get()->result();
        //         return $query;
        //     }else{
        //         $data = array(
        //             'status' => 1
        //         );
        //         $this->db->where($column_name, $value);
        //         $this->db->update($table_name, $data);
        //         $this->db->select('*');
        //         $this->db->from($table_name);
        //         $this->db->where($column_name, $value);
        //         $query = $this->db->get()->row_array();
        //         return $query;
        //     }
        // }


        // update chatbot post 
        public function chatbot_add($table_name)
        {
            $data = array(
                'message' => $this->input->post('message'),
                'message2' => $this->input->post('message2'),
                'message3' => $this->input->post('message3'),
                'reply' => $this->input->post('reply'),
            );
            $this->db->insert($table_name, $data);
            return true;
        }


        // update chatbot data 
        public function chatbot_update($table_name, $column_name, $chat_id)
        {
            $data = array(
                'message' => $this->input->post('message'),
                'message2' => $this->input->post('message2'),
                'message3' => $this->input->post('message3'),
                'reply' => $this->input->post('reply'),
            );
            $this->db->where($column_name, $chat_id);
            $this->db->update($table_name, $data);
            return true;
        }


        // Delete chatbot data from here
        public function chatbot_delete($table_name, $column_name, $chat_id)
        {
            $this->db->where($column_name,$chat_id);
            $this->db->delete($table_name);
            return true;
        }

    }