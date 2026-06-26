<?php

    class Posts_mdl extends CI_Model{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->database();
        }

        // Get posts date
        public function get_posts_data()
        {
            return true;
        }

        // Get posts here
        public function get_posts($table_name, $column_name = FALSE, $value = FALSE)
        {
            if($column_name === FALSE){
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->result();
                return $query;
            }else{
                $this->db->select('*');
                $this->db->from($table_name);
                $this->db->where($column_name, $value);
                $this->db->join('tbl_users', 'tbl_users.user_id = tbl_posts.user_id');
                $query = $this->db->get()->row_array();
                return $query;
            }
        }

        // Get post comments
        public function get_post_comments($table_name, $column_name = FALSE, $value = FALSE)
        {
            $this->db->select('*');
            $this->db->from($table_name);
            $this->db->where($column_name, $value);
            $this->db->join('tbl_users', 'tbl_users.user_id = tbl_comments.user_id');
            $query = $this->db->get()->result();
            return $query;
        }

        // Upload post
        public function upload_post($table_name, $post_image, $user_id)
        {
            $data = array(
                'post_description' => $this->input->post('post_description'),
                'privacy' => $this->input->post('privacy'),
                'post_status' => 'active',
                'post_image' => $post_image,
                'user_id' => $user_id,
            );

            $this->db->insert($table_name, $data);
            return true;
        }

        // Comment on post here
        public function post_comment($table_name, $comment, $posts_table, $column, $post_id)
        {
            $this->db->insert($table_name, $comment);

            // Increas comments by 1 after inserting a new comment
            $comments_count = $this->input->post('c_count');
            $increase_comment = $comments_count+1;
            $post_data = array(
                'comments_count' => $increase_comment
            );
            $this->db->where($column, $post_id);
            $this->db->update($posts_table, $post_data);

            return true;
        }

        // Delete Comment here
        public function delete_comment($comment_table, $comment_id, $value, $posts_table, $post_id, $value2)
        {
            $this->db->where($comment_id, $value);
            $this->db->delete($comment_table);

            // Reduce comments by 1 after deleting a comment
            $comments_count = $this->input->post('c_count');
            $reduce_comment = $comments_count-1;
            $post_data = array(
                'comments_count' => $reduce_comment
            );
            $this->db->where($post_id, $value2);
            $this->db->update($posts_table, $post_data);

            return true;
        }

        // Delete post
        public function delete_post($table_name, $table_name_2, $column_name, $value)
        {
            // Delete Post
            $this->db->where($column_name, $value);
            $this->db->delete($table_name);

            // Delete comments too
            $this->db->where($column_name, $value);
            $this->db->delete($table_name_2);
            return true;
        }



        // public function toggle_like($user_id, $post_id) {
        //     if ($this->is_liked($user_id, $post_id)) {
        //         $this->unlike_post($user_id, $post_id);
        //         return 'unliked';
        //     } else {
        //         $this->like_post($user_id, $post_id);
        //         return 'liked';
        //     }
        // }
    
        // public function like_post($user_id, $post_id) {
        //     $this->db->insert('likes', ['user_id' => $user_id, 'post_id' => $post_id]);
        // }
    
        // public function unlike_post($user_id, $post_id) {
        //     $this->db->where(['user_id' => $user_id, 'post_id' => $post_id]);
        //     $this->db->delete('likes');
        // }
    
        // public function count_likes($post_id) {
        //     return $this->db->where('post_id', $post_id)->count_all_results('likes');
        // }
    
        // public function is_liked($user_id, $post_id) {
        //     $this->db->where(['user_id' => $user_id, 'post_id' => $post_id]);
        //     return $this->db->get('likes')->num_rows() > 0;
        // }


    }