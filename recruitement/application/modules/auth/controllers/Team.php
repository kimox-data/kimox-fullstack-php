<?php

      class Team extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('team_mdl');
            }

            // Load team
            public function index()
            {
                $data['title'] = "Team";
                $data['refresh'] = "auth/team";
                $data['team_header'] = $this->team_mdl->single_row_table_data('tbl_team_header');
                $data['team'] = $this->team_mdl->get_team_data('tbl_team');
                
                $this->load->view('auth_templates/header', $data);
                $this->load->view('auth/team', $data);
                $this->load->view('auth_templates/footer', $data);
            }

            // Update team header
            public function update_team_header()
            {

                $this->form_validation->set_rules('team_title', 'Team header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('team_header_id');
                    $current_image = $this->input->post('current_image');

                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/team/bg/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiteam.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->team_mdl->update_team_header('tbl_team_header', $image, 'team_header_id', $id);
                        redirect('auth/team');
                }
            }

            // Add team data
            public function add_team(){

                $this->form_validation->set_rules('name', 'Members name', 'required');
                $this->form_validation->set_rules('rol', 'Members rol', 'required');
                $this->form_validation->set_rules('contact_number', 'Members phone', 'required');
                $this->form_validation->set_rules('description', 'Description', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    // $id = $this->input->post('team_header_id');
                    // $current_image = $this->input->post('current_image');

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/team/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiTeam.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = "team.png";
                        }else{
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->team_mdl->add_team('tbl_team', $image);
                        redirect('auth/team');

                }
            }


            // Update team data
            public function update_team(){

                $this->form_validation->set_rules('name', 'Members name', 'required');
                $this->form_validation->set_rules('rol', 'Members rol', 'required');
                $this->form_validation->set_rules('contact_number', 'Members phone', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{

                    $id = $this->input->post('team_id');
                    $current_image = $this->input->post('current_image');

                    // Upload blog image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/team/";
                    $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                    $config['max_size'] = "100000";
                    $config['max_width'] = "100000";
                    $config['max_height'] = "100000";
                    $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiteam.').$ext;

                        $this->load->library('upload', $config);
                        if(!$this->upload->do_upload()){
                            $errors = array('error' => $this->upload->display_errors());
                            $image = $current_image;
                        }else{
                            $file = "./assets/img/team/".$current_image;
                            if(file_exists($file)){
                                unlink($file);
                            }
                            $data = array('upload_data' => $this->upload->data());
                            $image = $config['file_name'];
                        }
                        // Send data for insertion
                        $this->team_mdl->update_team('tbl_team', $image, 'team_id', $id);
                        redirect('auth/team');

                }
            }


            // Delete blog
            public function delete_team($team_id){
                // Delete blog data
                $this->team_mdl->delete_team('tbl_team', 'team_id', $team_id);
                redirect('auth/team');
            }

      }