<?php

      class About extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('about_mdl');
            }

            // Load about_us
            public function index()
            {
                $data['title'] = "About us cotents";
                $data['refresh'] = "auth/about";
                $data['about_header'] = $this->about_mdl->single_row_table_data('tbl_about_header');
                $data['about'] = $this->about_mdl->single_row_table_data('tbl_about');
                $data['vision_header'] = $this->about_mdl->single_row_table_data('tbl_vision_and_mission');
                $data['vision'] = $this->about_mdl->single_row_table_data('tbl_vision');
                $data['mission'] = $this->about_mdl->single_row_table_data('tbl_mission');
                $data['values'] = $this->about_mdl->single_row_table_data('tbl_values');
                $data['testimonial_headers'] = $this->about_mdl->single_row_table_data('tbl_testimonials_header');
                $data['comments'] = $this->about_mdl->get_about_us_data('tbl_comments');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/about', $data);
                $this->load->view('auth_templates/footer', $data);
            }


            // Update about header
            public function update_about_header()
            {

                $this->form_validation->set_rules('about_header_title', 'Title', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('about_header_id');
                    $current_image = $this->input->post('current_image');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiabout.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send image for insertion
                        $this->about_mdl->update_about_header('tbl_about_header', $image, 'about_header_id', $id);
                        redirect('auth/about');
                }
                
            }

            // Update about no image
            public function update_no_image_data()
            {

                $this->form_validation->set_rules('vision_top_header', 'Vision top header', 'required');
                $this->form_validation->set_rules('vision_main_header', 'Vision main header', 'required');
                $this->form_validation->set_rules('vision_tab_text', 'Vision tab text', 'required');
                $this->form_validation->set_rules('mission_tab_text', 'Mission tab text', 'required');
                $this->form_validation->set_rules('values_tab_text', 'Values tab text', 'required');
                $this->form_validation->set_rules('vision_content_header', 'Vision content header', 'required');
                $this->form_validation->set_rules('mission_content_header', 'Mission content header', 'required');
                $this->form_validation->set_rules('values_content_header', 'Values content header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('id');
                    // Send data for insertion
                    $this->about_mdl->update_no_image_data('tbl_vision_and_mission', 'vision_id', $id);
                    redirect('auth/about');
                }
            }

            // Update about content
            public function update_about_content()
            {

                $this->form_validation->set_rules('about_top_title', 'Top title', 'required');
                $this->form_validation->set_rules('about_main_title', 'Main title', 'required');
                $this->form_validation->set_rules('about_main_description', 'Main description', 'required');
                $this->form_validation->set_rules('about_sub_description', 'Sub description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $about_id = $this->input->post('about_id');
                    $current_image = $this->input->post('current_image');

                    // Upload about image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robinson.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                            // die($image);
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die($image);
                        }
                        // Send image for insertion
                        $this->about_mdl->update_about_content('tbl_about', $image, 'about_id', $about_id);
                        redirect('auth/about');
                }
                
            }

            // Update update vision and mission data
            public function update_vision_and_mission_data()
            {

                $this->form_validation->set_rules('item_1', 'Item 1', 'required');
                $this->form_validation->set_rules('item_2', 'Item 2', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $current_image = $this->input->post('current_image');
                    $id = $this->input->post('id');
                    $column_name = $this->input->post('column_name');
                    $table_name = $this->input->post('table_name');
                    $image_path = $this->input->post('image_path');

                    // Upload about image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = $image_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'valAndmis.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                            // die($image);
                        }else{
                            $file = $image_path.$current_image;
                            if(file_exists($file)){
                                unlink($file);
                            }
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die($image);
                        }
                        // Send image for insertion
                        $this->about_mdl->update_vision_and_mission_data($table_name, $image, $column_name, $id);
                        redirect('auth/about');
                }
                
            }


            // Update testimonial headers
            public function update_testimonial_header()
            {

                $this->form_validation->set_rules('top_title', 'Top header', 'required');
                $this->form_validation->set_rules('main_title', 'Main header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('id');
                    // Send data for insertion
                    $this->about_mdl->update_testimonial_header('tbl_testimonials_header', 'testimonial_header_id', $id);
                    redirect('auth/about');
                }
            }

            // Delete selected comments
            public function delete_contact_comments(){
                $selected_comments = $this->input->post('cmt');
                $column_name = $this->input->post('column_name');
                $table_name = "tbl_comments";

                if($selected_comments){
                    $this->db->where_in($column_name, $selected_comments);
                    $this->db->delete($table_name);
                }
                // else{
                //     die('No comment selected');
                // }
                // $this->contact_mdl->delete_contact_comments('tbl_contact_comments', $column_name, $selected_comments);
                redirect('auth/about');
            }

            // Approve selected comments
            public function approve_comments(){
                $selected_comments = $this->input->post('cmt');
                $column_name = $this->input->post('column_name');
                $table_name = "tbl_comments";

                $approve = array(
                    'status' => 1,
                );
                if($selected_comments){
                    $this->db->where_in($column_name, $selected_comments);
                    $this->db->update($table_name, $approve);
                }
                redirect('auth/about');
            }

            // Disapprove selected comments
            public function disapprove_comments(){
                $selected_comments = $this->input->post('cmt');
                $column_name = $this->input->post('column_name');
                $table_name = "tbl_comments";

                $approve = array(
                    'status' => 0,
                );
                if($selected_comments){
                    $this->db->where_in($column_name, $selected_comments);
                    $this->db->update($table_name, $approve);
                }
                redirect('auth/about');
            }

            // Delete comment
            public function delete_comment($comment_id){
                $this->about_mdl->delete_comment('tbl_comments', 'comment_id', $comment_id);
                redirect('auth/about');
            }

            // approve or disapprove comment
            public function switch_comment($comment_id, $switch_data){
                $this->about_mdl->switch_comment('tbl_comments', 'comment_id', $comment_id, $switch_data);
                redirect('auth/about');
            }

      }