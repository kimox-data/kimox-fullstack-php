<?php

      class Comments extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('comments_mdl');
            }

            // Load comments
            public function index()
            {
                $data['title'] = "Comments";
                $data['comments'] = array_reverse($this->comments_mdl->get_all_comment_nomaly('tbl_blog_comments'));
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/comments', $data);
                $this->load->view('admin_templates/footer', $data);
            }


            // Read comment
            public function read_comment($comment_id){
                $data['comments'] = array_reverse($this->comments_mdl->get_all_comment_nomaly('tbl_blog_comments'));
                $data['comment'] = $this->comments_mdl->get_all_comment_nomaly('tbl_blog_comments', 'comment_id', $comment_id);
                $data['blog'] = $this->comments_mdl->get_all_comment_nomaly('tbl_blogs', 'blog_id', $data['comment']['blog_id']);
                $data['title'] = "Sender : ".$data['comment']['client_name'];

                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/read_comment', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Mark comment as approved
            public function mark_comment_as_approved($comment_id, $is_approved){
                $this->comments_mdl->mark_comment_as_approved('tbl_blog_comments', 'comment_id', $comment_id, $is_approved);
                redirect(base_url().'admin/comments/read_comment/'.$comment_id);
            }

            // Delete comment
            public function delete_selected_comment($comment_id){
                $this->comments_mdl->delete_selected_comment('tbl_blog_comments', 'comment_id', $comment_id);
                redirect(base_url().'admin/comments');
            }

            // Delete all comments
            public function delete_all_comments(){
                $this->comments_mdl->delete_all_comments('tbl_blog_comments');
                redirect(base_url().'admin/comments');
            }
      }