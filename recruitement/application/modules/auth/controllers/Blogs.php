<?php

      class Blogs extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('blogs_mdl');
            }

            // Load blogs
            public function index()
            {
                $data['title'] = "Blogs";
                $data['refresh'] = "auth/blogs";
                $data['blogs_header'] = $this->blogs_mdl->single_row_table_data('tbl_blogs_header');
                $data['blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/blogs', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update blogs header
            public function update_blogs_header()
            {

                $this->form_validation->set_rules('blogs_top_title', 'Top header', 'required');
                $this->form_validation->set_rules('blogs_main_title', 'Main header', 'required');
                $this->form_validation->set_rules('blogs_top_featured_header_1', 'Featured header 1', 'required');
                $this->form_validation->set_rules('blogs_top_featured_header_2', 'Featured header 2', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('blogs_header_id');
                    $current_image = $this->input->post('current_image');

                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/blogs/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiblogs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->blogs_mdl->update_blogs_header('tbl_blogs_header', $image, 'blogs_header_id', $id);
                        redirect('auth/blogs');
                }
            }

            // Update blogs data
            public function add_blogs(){

                $this->form_validation->set_rules('blog_title', 'Blog title', 'required');
                $this->form_validation->set_rules('blog_description', 'Blog description', 'required');
                $this->form_validation->set_rules('blog_date', 'Blog data', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // $id = $this->input->post('blogs_header_id');
                    // $current_image = $this->input->post('current_image');

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/blogs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiblogs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "blogs.png";
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->blogs_mdl->add_blogs('tbl_blogs', $image);
                        redirect('auth/blogs');

                }
            }

            // Update blogs
            public function update_blog()
            {

                $this->form_validation->set_rules('blog_title', 'Blog title', 'required');
                $this->form_validation->set_rules('blog_description', 'Blog description', 'required');
                $this->form_validation->set_rules('blog_date', 'Blog date', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $current_image = $this->input->post('current_image');
                    $id = $this->input->post('blog_id');

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/blogs/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robblogs.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                            // die('Not Selected');
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die('Selected');
                        }
                        // Send data for insertion
                        $this->blogs_mdl->update_blog('tbl_blogs', $image, 'blog_id', $id);
                        redirect('auth/blogs');
                }
            }

            // Delete blog
            public function delete_blog($blog_id){
                // Delete blog data
                $this->blogs_mdl->delete_blog('tbl_blogs', 'blog_id', $blog_id);
                redirect('auth/blogs');
            }

      }