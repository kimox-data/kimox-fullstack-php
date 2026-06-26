<?php

    class Posts extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('posts_mdl');
        }

        // posts / Main View
        public function view_post($post_id){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }

            $data['title'] = "Post Overview";
            $data['posts_data'] = $this->posts_mdl->get_posts_data();
            $data['posts'] = array_reverse($this->posts_mdl->get_posts('tbl_posts'));
            $data['post'] = $this->posts_mdl->get_posts('tbl_posts', 'post_id', $post_id);
            $data['comments'] = $this->posts_mdl->get_post_comments('tbl_comments', 'post_id', $post_id);

            // Global data
            $data['job_categories'] = $this->jobs_mdl->get_job_categories('tbl_job_categories');

            $this->load->view('main_temp/header', $data);
            $this->load->view('view_post', $data);
            $this->load->view('main_temp/footer', $data);
        }

        // Comment on a post
        public function post_comment(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }

            $comment = array(
                'user_id'       => $this->session->userdata('user_id'),
                'post_id'       => $this->input->post('post_id'),
                'post_comment'  => $this->input->post('post_comment')
            );

            $post_id = $this->input->post('post_id');
            $this->posts_mdl->post_comment('tbl_comments', $comment, 'tbl_posts', 'post_id', $post_id);
            $this->session->set_flashdata('comment_added', 'Your comment was added ...');
            redirect($_SERVER['HTTP_REFERER']);
        }


        // Delete Comment here
        public function delete_comment(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }

            $post_id = $this->input->post('post_id');
            $comment_id = $this->input->post('comment_id');

            $this->posts_mdl->delete_comment('tbl_comments', 'comment_id', $comment_id, 'tbl_posts', 'post_id', $post_id);
            $this->session->set_flashdata('comment_deleted', 'Comment was deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }


        // Delete post
        public function delete_post(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }
            $post_id = $this->input->post('post_id');
            $img = $this->input->post('img');
            $file = "assets/img/posts/".$img;
            if(file_exists($file) && "assets/img/posts/default_post.jpg"){
                unlink($file);
            }
            $this->posts_mdl->delete_post('tbl_posts','tbl_comments', 'post_id', $post_id);
            $this->session->set_flashdata('post_deleted', 'Post was deleted successfully ...');
            redirect('/home');
        }

        // Delete my post
        public function delete_my_post(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }
            $post_id = $this->input->post('post_id');
            $img = $this->input->post('img');
            $file = "assets/img/posts/".$img;
            if(file_exists($file) && "assets/img/posts/default_post.jpg"){
                unlink($file);
            }
            $this->posts_mdl->delete_post('tbl_posts','tbl_comments', 'post_id', $post_id);
            $this->session->set_flashdata('post_deleted', 'Post was deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }


        // public function likes($post_id) {
        //     $user_id = $this->session->userdata('user_id');
    
        //     if ($this->posts_mdl->is_liked($user_id, $post_id)) {
        //         $this->posts_mdl->unlike_post($user_id, $post_id);
        //     } else {
        //         $this->posts_mdl->like_post($user_id, $post_id);
        //     }
    
        //     redirect('post/view/' . $post_id); // or use AJAX instead
        // }



    }