<?php

    class How_we_work extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('how_we_work_mdl');
            }

            // Load about_us
            public function index()
            {
                $data['title'] = "How we work";
                $data['refresh'] = "auth/how_we_work";
                $data['headers'] = $this->how_we_work_mdl->single_row_table_data('tbl_how_we_work_headers');
                $data['item_counter'] = $this->how_we_work_mdl->single_row_table_data('tbl_how_we_work_headers');
                $data['moments'] = $this->how_we_work_mdl->single_row_table_data('tbl_moments_of_joy_headers');
                $data['stories'] = $this->how_we_work_mdl->single_row_table_data('tbl_our_history_headers');
                $data['pricing'] = $this->how_we_work_mdl->single_row_table_data('tbl_pricing_tables_header');
                $data['moments_of_joy'] = $this->how_we_work_mdl->get_data('tbl_moments_of_joy');
                $data['our_history'] = $this->how_we_work_mdl->get_data('tbl_history');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/how_we_work', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update header
            public function update_main_header()
            {

                $this->form_validation->set_rules('how_we_work_title', 'Title', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $id = $this->input->post('how_we_work_id');
                    $current_image = $this->input->post('current_image');

                    // Upload h image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/how_we_work/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robihowwework.').$ext;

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
                        $this->how_we_work_mdl->update_main_header('tbl_how_we_work_headers', $image, 'how_we_work_id', $id);
                        redirect('auth/how_we_work');
                }
                
            }


            // Update headers no image
            public function update_no_image_headers()
            {

                $this->form_validation->set_rules('top_title', 'Moments of joy top header', 'required');
                $this->form_validation->set_rules('main_title', 'Moments of joy main header', 'required');
                $this->form_validation->set_rules('top_header', 'Successful stories top header', 'required');
                $this->form_validation->set_rules('main_header', 'Successful stories main header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $moments_id = $this->input->post('moments_id');
                    $moments_column = $this->input->post('moments_column');
                    $moments_table = $this->input->post('moments_table');

                    $stories_id = $this->input->post('stories_id');
                    $stories_column = $this->input->post('stories_column');
                    $stories_table = $this->input->post('stories_table');

                    $pricing_id = $this->input->post('pricing_id');
                    $pricing_column = $this->input->post('pricing_column');
                    $pricing_table = $this->input->post('pricing_table');

                    // Send data for insertion
                    $this->how_we_work_mdl->update_no_image_headers($moments_table, $moments_column, $moments_id, $stories_table, $stories_column, $stories_id, $pricing_table, $pricing_column, $pricing_id);
                    redirect('auth/how_we_work');
                }
                
            }

            // Add a moment of joy
            public function add_moment_of_joy()
            {

                $this->form_validation->set_rules('moment_title', 'Title', 'required');
                $this->form_validation->set_rules('moment_description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Upload image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/moments_of_joy/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robimoments.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "moment.png";
                            // die($image);
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die($image);
                        }
                        // Send image for insertion
                        $this->how_we_work_mdl->add_moment_of_joy('tbl_moments_of_joy', $image);
                        redirect('auth/how_we_work');
                }
                
            }

            // Update moments of joy
            public function update_moment_of_joy()
            {

                $this->form_validation->set_rules('moment_title', 'Title', 'required');
                $this->form_validation->set_rules('moment_description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $moment_id = $this->input->post('moment_id');
                    $current_image = $this->input->post('current_image');

                    // Upload image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/moments_of_joy/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robimoments.').$ext;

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
                        $this->how_we_work_mdl->update_moment_of_joy('tbl_moments_of_joy', $image, 'moment_id', $moment_id);
                        redirect('auth/how_we_work');
                }
                
            }

            // Delete moment of joy
            public function delete_moment_of_joy($moment_id){
                $this->how_we_work_mdl->delete_moment_of_joy('tbl_moments_of_joy', 'moment_id', $moment_id);
                redirect('auth/how_we_work');
            }

            // Add our history
            public function add_our_history()
            {

                $this->form_validation->set_rules('history_title', 'Title', 'required');
                $this->form_validation->set_rules('history_description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // Upload image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/history/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robihistory.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "history.png";
                            // die($image);
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                            // die($image);
                        }
                        // Send image for insertion
                        $this->how_we_work_mdl->add_our_history('tbl_history', $image);
                        redirect('auth/how_we_work');
                }
                
            }

            // Update our history
            public function update_our_history()
            {

                $this->form_validation->set_rules('history_title', 'Title', 'required');
                $this->form_validation->set_rules('history_description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $current_image = $this->input->post('current_image');
                    $history_id = $this->input->post('history_id');

                    // Upload image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/about/history/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                    $config['max_size'] = "1000000";
                    $config['max_width'] = "1000000";
                    $config['max_height'] = "1000000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robihistory.').$ext;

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
                        $this->how_we_work_mdl->update_our_history('tbl_history', $image, 'history_id', $history_id);
                        redirect('auth/how_we_work');
                }
                
            }

            // Delete our history
            public function delete_our_history($history_id){
                $this->how_we_work_mdl->delete_our_history('tbl_history', 'history_id', $history_id);
                redirect('auth/how_we_work');
            }

            // Update counters
            public function update_counters()
            {

                $current_image = $this->input->post('current_image');
                $id = $this->input->post('how_we_work_id');

                // Upload image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/about/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robicounter.').$ext;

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
                    $this->how_we_work_mdl->update_counters('tbl_how_we_work_headers', $image, 'how_we_work_id', $id);
                    redirect('auth/how_we_work');
                
                
            }

    }