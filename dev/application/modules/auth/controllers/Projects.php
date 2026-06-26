<?php

    class Projects extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('auth_projects_mdl');
        }


        // Load project
        public function index(){
            $data['title'] = "Projects";

            $data['projects'] = $this->auth_projects_mdl->get_projects_data('tbl_projects');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('projects/projects', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Load project
        public function project_view($project_id){
            $data['title'] = "Projects: Project View";

            $data['project'] = $this->auth_projects_mdl->get_projects_data('tbl_projects', 'project_id', $project_id);
            // $data['main_projects'] = $this->auth_projects_mdl->get_projects_data('tbl_projects');

            $this->load->view('dev_templates/header', $data);
            $this->load->view('projects/project_view', $data);
            $this->load->view('dev_templates/footer', $data);
        }

        // Add projects 
        public function project_add($add = FALSE){

            if($add === FALSE){
                $data['title'] = "Projects: Add Project";
                
                $data['main_projects'] = $this->auth_projects_mdl->get_projects_data('tbl_projects');

                $this->load->view('dev_templates/header', $data);
                $this->load->view('projects/project_add', $data);
                $this->load->view('dev_templates/footer', $data);

            }else{
            // Upload project image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./assets/images/projects/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devProjectIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = 'noImage.png';
                }else{
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_projects_mdl->project_add('tbl_projects', $image);
                redirect('auth/projects');
            }
        }


        // Update projects 
        public function project_update($project_id){

            // $project_id = $this->input->post('project_id');
            $current_image = $this->input->post('img');
            // Upload project image here
            $pic = explode('.', $_FILES['userfile']['name']);
            $ext = end($pic);
            $config['upload_path'] = "./assets/images/projects/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
            $config['max_size'] = "100000";
            $config['max_width'] = "100000";
            $config['max_height'] = "100000";
            $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'devProjectIMG.').$ext;

                $this->load->library('upload', $config);
                if(!$this->upload->do_upload()){
                    $errors = array('error' => $this->upload->display_errors());
                    $image = $current_image;
                }else{
                    $file = "./assets/images/projects/".$current_image;
                    if(file_exists($file)){
                        unlink($file);
                    }
                    $data = array('upload_data' => $this->upload->data());
                    $image = $config['file_name'];
                }
                // Send image for insertion
                $this->auth_projects_mdl->project_update('tbl_projects', $image, 'project_id', $project_id);
                redirect('auth/projects');
        }

        // Delete projects post 
        public function project_delete($project_id, $current_image){
            $file = "./assets/images/projects/".$current_image;
            if(file_exists($file)){
                unlink($file);
            }
            $data['deleted_id'] = $this->auth_projects_mdl->project_delete('tbl_projects', 'project_id', $project_id);
            redirect('auth/projects');
        }

    }