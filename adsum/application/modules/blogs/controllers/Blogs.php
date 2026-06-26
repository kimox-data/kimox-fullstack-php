<?php

      class Blogs extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('blogs_mdl');
            }

            // load blogs
            public function index(){
                $data['title'] = "Blogs";
                $data['metas'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_adsum_settings');

                $data['blogs_data'] = $this->blogs_mdl->get_blogs_data('tbl_blogs');
                $data['countries'] = $this->blogs_mdl->get_blogs_data('tbl_countries');
                $data['home_services'] = $this->blogs_mdl->get_blogs_data('tbl_services');
                $data['home_blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs');
                $data['blog_headers'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_blog_headers');
                $data['contacts'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_contacts');

                $this->load->view('templates/header', $data);
                $this->load->view('blogs', $data);
                $this->load->view('templates/footer', $data);
            }

            // load blogs view
            public function view($blog_id){
                $data['metas'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_adsum_settings');

                $data['blogs_data'] = array_reverse($this->blogs_mdl->get_blogs_data('tbl_blogs'));
                $data['blog'] = $this->blogs_mdl->get_blogs_data('tbl_blogs', 'blog_id', $blog_id);
                $data['blog_categories'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories');
                $data['countries'] = $this->blogs_mdl->get_blogs_data('tbl_countries');
                $data['blog_comments'] = $this->blogs_mdl->get_comments_for_each_blog('tbl_blog_comments', 'comment_id', 'blog_id', $blog_id);
                $data['count_blog_comments'] = $this->blogs_mdl->get_comments_for_each_blog('tbl_blog_comments', 'comment_id', 'blog_id', $blog_id, 1);
                $data['blog_category'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories', 'category_id', $data['blog']['category_id']);
                $data['home_services'] = $this->blogs_mdl->get_blogs_data('tbl_services');
                $data['home_blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs');
                $data['blog_headers'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_blog_headers');
                $data['contacts'] = $this->blogs_mdl->get_blogs_data_single_row('tbl_contacts');

                $data['title'] = $data['blog']['blog_title'];


                $this->load->view('templates/header', $data);
                $this->load->view('blogs/view', $data);
                $this->load->view('templates/footer', $data);
            }

            // Send blog comment
            public function send_blog_comment(){
                $blog_id = $this->input->post('blog_id');
                $is_approved = $this->input->post('is_approved');
                $this->blogs_mdl->send_blog_comment('tbl_blog_comments', $blog_id, $is_approved);
                redirect(base_url().'blogs/view/'.$blog_id);
            }
      }