<?php

      class Users_db extends CI_Model{
        // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            public function block_user_by_access($table_name){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('user_access', 1);
                $query = $this->db->get();
                return $query;
            }

            public function block_user_by_username($table_name, $name){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('username', $name);
                $query = $this->db->get();
                return $query;
            }

            public function block_user_by_dep_id($table_name, $id){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where('dep_id', $id);
                $query = $this->db->get();
                return $query;
            }

            public function register_users_data($table_name, $data){
                $this->db->insert($table_name, $data);
                return true;
            }

            // Update Logins from here
            public function update_logins($table_name, $username, $old_pasword, $data){
                $this->db->where('username', $username);
                $this->db->where('password', $old_pasword);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update Users here
            public function update_user_here($table_name, $column_name, $user_id, $data){
                $this->db->where($column_name, $user_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update user by self
            public function update_user_by_self($table_name, $column_name, $user_id, $data){
                $this->db->where($column_name, $user_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete User data fro here
            public function delete_user_data($table_name, $column_name, $user_id){
                $this->db->where($column_name, $user_id);
                $this->db->delete($table_name);
                return true;
            }

            // Reset Users here
            public function reset_user_data($table_name, $column_name, $user_id, $data){
                $this->db->where($column_name, $user_id);
                $this->db->update($table_name, $data);
                return true;
            }
      }