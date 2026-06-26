<?php

    class Friends extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('friends_mdl');
        }

        // profile / Main View
        public function add_friend(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }

            // $current_url = $this->input->post('tag');

            $friends_data = array(
                'user_id' => $this->session->userdata('user_id'),
                'friend_id' => $this->input->post('friend_id'),
                'full_name' => $this->input->post('full_name'),
                'friend_image' => $this->input->post('img'),
                'status' => 'Pending'
            );

            $this->friends_mdl->add_friend('tbl_friends', $friends_data);
            redirect($_SERVER['HTTP_REFERER']);
        }


        // Accept friend
        public function accept_friend(){

            // Log push user out if not logged in
            if(!$this->session->userdata('logged_in')){
                redirect('users/login');
            }

            // $current_url = $this->input->post('tag');
            $id = $this->input->post('id');
            $status = "Friends";
            $friends_data = array(
                'status' => $status
            );

            $this->friends_mdl->accept_friend('tbl_friends', 'id', $id, $friends_data);
            redirect($_SERVER['HTTP_REFERER']);
        }


    }