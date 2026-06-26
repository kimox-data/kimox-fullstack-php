<?php

      class Blogs extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('blogs_mdl');
            }

            // Load blogs
            public function index()
            {
                $data['title'] = "blogs Content";
                $data['blogs_header'] = $this->blogs_mdl->single_row_table_data('tbl_blog_headers'); // Data from single row table
                $data['blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs'); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/blogs', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Load blog categories
            public function blog_categories()
            {
                $data['title'] = "Blogs Categories";
                $data['blog_categories'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories'); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/blog_categories', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Add blog category
            public function add_blog_category()
            {
                $this->blogs_mdl->add_blog_category('tbl_blog_categories');
                redirect(base_url().'admin/blogs/blog_categories');
            }

            // Add blog here
            public function add_blog()
            {
                $data['title'] = "Add blog";
                // $data['blog_headers'] = $this->blogs_mdl->single_row_table_data('tbl_blog_headers'); // Data from single row table
                $data['blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs'); // Data from multi rows table
                $data['blog_categpries'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories'); // Data from multi rows table

                $this->form_validation->set_rules('blog_title', 'Blog Title', 'required');
                $this->form_validation->set_rules('blog_description', 'Blog Description', 'required');

                if($this->form_validation->run() === FALSE){

                    $this->load->view('admin_templates/header', $data);
                    $this->load->view('admin/add_blog', $data);
                    $this->load->view('admin_templates/footer', $data);

                }else{

                    $this->load->library('upload');
                    $dataInfo = array();
                    $files = $_FILES;
                    $cpt = count($_FILES['userfile']['name']);
                    for($i=0; $i<$cpt; $i++)
                    {           
                          $_FILES['userfile']['name']= $files['userfile']['name'][$i];
                          $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                          $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                          $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                          $_FILES['userfile']['size']= $files['userfile']['size'][$i];    

                          $this->upload->initialize($this->set_upload_options());
                          $this->upload->do_upload('userfile');
                          $dataInfo[] = $this->upload->data();
                    }
                    $data = array(
                          'blog_image'   => $dataInfo[0]['file_name'],
                          'blog_feature_image_1' => $dataInfo[1]['file_name'],
                          'blog_feature_image_2' => $dataInfo[2]['file_name'],
                          'blog_title'    => $this->input->post('blog_title'),
                          'blog_date'    => $this->input->post('blog_date'),
                          'blog_description'    => $this->input->post('blog_description'),
                          'blog_sub_description'    => $this->input->post('blog_sub_description'),
                          'blog_quote'    => $this->input->post('blog_quote'),
                          'category_id'    => $this->input->post('category_id'),
                    );

                    $result_set = $this->blogs_mdl->add_blog('tbl_blogs', $data);
                    redirect(base_url().'admin/blogs');
                }
                

            }

            // Edit blog category
            public function edit_blog_category($category_id)
            {
                $data['blog'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories', 'category_id', $category_id); // Data from multi rows table
                $data['title'] = $data['blog']['category_name'];
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/edit_blog_category', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Edit blog here
            public function edit_blog($blog_id)
            {
                $data['title'] = "Edit blog";
                $data['blog'] = $this->blogs_mdl->get_blogs_data('tbl_blogs', 'blog_id', $blog_id); // Data from multi rows table
                $data['blog_categpries'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories'); // Data from multi rows table
                $data['current_category'] = $this->blogs_mdl->get_blogs_data('tbl_blog_categories', 'category_id', $data['blog']['category_id']); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/edit_blog', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update blog header
            public function update_blog_header($header_image = FALSE)
            {

                $this->form_validation->set_rules('blog_header_title', 'Blog header', 'required');
                $this->form_validation->set_rules('blog_header', 'Blog header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $header_id = $this->input->post('blog_header_id');
                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/blogs/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $header_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];

                        }
                        // Send image for insertion
                        $this->blogs_mdl->update_blogs_heaher_to_db('tbl_blog_headers', $image, 'blog_header_id', $header_id);
                        redirect(base_url().'admin/blogs');
                }
            }

            // Update blog category data
            public function update_blog_category($category_id)
            {
                // Send image for insertion
                $this->blogs_mdl->update_blog_category('tbl_blog_categories', 'category_id', $category_id);
                redirect(base_url().'admin/blogs/blog_categories');
            }

            // Update blog data
            public function update_blog()
            {

                $this->form_validation->set_rules('blog_title', 'Blog Title', 'required');
                $this->form_validation->set_rules('blog_description', 'Blog Descripttion', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $blog_id = $this->input->post('blog_id');
                    // Send image for insertion
                    $this->blogs_mdl->update_blog('tbl_blogs', 'blog_id', $blog_id);
                    redirect(base_url().'admin/blogs');
                }
            }

            // Update blog data image
            public function update_blog_image($blog_image = FALSE)
            {

                $blog_id = $this->input->post('blog_id');
                $selected_image = $this->input->post('img');
                // Upload blog image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/blogs/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $blog_image;
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];

                    }
                    // Send image for insertion
                    $this->blogs_mdl->update_blog_image('tbl_blogs', $image, 'blog_id', $blog_id, $selected_image);
                    redirect(base_url().'admin/blogs');
                
            }

            // Delete row from blog categorie
            public function delete_blog_category($category_id)
            {
                $this->blogs_mdl->delete_row_from_blogs('tbl_blog_categories', 'category_id', $category_id);
                redirect(base_url().'admin/blogs/blog_categories');
            }

            // Delete row from the db
            public function delete_blog($blog_id)
            {
                $this->blogs_mdl->delete_row_from_blogs('tbl_blogs', 'blog_id', $blog_id);
                redirect(base_url().'admin/blogs');
            }


                        // Load Image Properties
                        private function set_upload_options()
                        {   
                              //upload an image options
                              $pic = explode('.', $_FILES['userfile']['name']);
                              $ext = end($pic);
                              $config = array();
                              $config['upload_path'] = './assets/img/blogs';
                              $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                              $config['max_size']      = '0';
                              $config['overwrite']     = FALSE;
                              $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;
            
                              return $config;
                        }
      }

