<?php

    class Blogs extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('auth_blogs_mdl');
        }


        // Load blog
        public function index(){
            $data['title'] = "Blog Posts";

            $data['blogs'] = $this->auth_blogs_mdl->get_blogs_data('tbl_blogs');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('blogs/blogs', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load blog
        public function blog_view($blog_id){
            $data['title'] = "Blog Posts";

            $data['blog'] = $this->auth_blogs_mdl->get_blogs_data('tbl_blogs', 'blog_id', $blog_id);
            $data['main_blogs'] = $this->auth_blogs_mdl->get_blogs_data('tbl_blogs');
            $data['blog_categories'] = $this->auth_blogs_mdl->get_nomal_data('tbl_categories');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('blogs/blog_view', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Add Blogs 
        public function blog_add($add = FALSE){

            if($add === FALSE){
                $data['title'] = "Blog Add";
                
                $data['main_blogs'] = $this->auth_blogs_mdl->get_blogs_data('tbl_blogs');
                $data['blog_categories'] = $this->auth_blogs_mdl->get_nomal_data('tbl_categories');

                $this->load->view('dev_templates/header', $data);
                $this->load->view('blogs/blog_add', $data);
                $this->load->view('dev_templates/footer', $data);

            }else{
            // Upload blog image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./sss/blogs/images/news/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devBlogIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = 'noImage.png';
                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_blogs_mdl->blog_add('tbl_blogs', $image);
                redirect(base_url().'auth/blogs');
            }
        }


        // Update Blogs 
        public function blog_update($blog_id){

            // $blog_id = $this->input->post('blog_id');
            $current_image = $this->input->post('img');
            // Upload blog image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./sss/blogs/images/news/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devBlogIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = $current_image;
                }else{
                    $file = "./sss/blogs/images/news/".$current_image;
                    if(file_exists($file)){
                        unlink($file);
                    }
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_blogs_mdl->blog_update('tbl_blogs', $image, 'blog_id', $blog_id);
                redirect(base_url().'auth/blogs');
        }

        // Delete Blogs post 
        public function blog_delete($blog_id, $current_image){
            $file = "./sss/blogs/images/news/".$current_image;
            if(file_exists($file)){
                unlink($file);
            }
            $data['deleted_id'] = $this->auth_blogs_mdl->blog_delete('tbl_blogs', 'blog_id', $blog_id);
            redirect('auth/blogs');
        }

    }