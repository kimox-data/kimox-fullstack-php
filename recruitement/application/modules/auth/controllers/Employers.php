<?php

    class Employers extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('employers_mdl');
        }

        // Load employers
        public function index(){
            $data['title'] = "Our employers";
            $data['refresh'] = "auth/employers";
            $data['employers_header'] = $this->employers_mdl->get_single_row_data('tbl_employers_header');
            $data['employers'] = $this->employers_mdl->get_all_employers_data('tbl_master_companies', 'category_access', 2);

            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/employers', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update employers header
        public function update_employers_header()
        {

            $this->form_validation->set_rules('header_title', 'Page title', 'required');
            $this->form_validation->set_rules('employers_top_title', 'Top header', 'required');
            $this->form_validation->set_rules('employers_main_title', 'Main header', 'required');
            $this->form_validation->set_rules('employers_description', 'Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('id');
                $current_image = $this->input->post('current_image');

                // Upload employer image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/employers/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiemp.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->employers_mdl->update_employers_header('tbl_employers_header', $image, 'companies_header_id', $id);
                    redirect('auth/employers');
            }
            
        }

        // Add employer
        public function add_employer()
        {

            $this->form_validation->set_rules('employer_name', 'Employer name', 'required');
            $this->form_validation->set_rules('employer_email', 'Employer email', 'required');
            $this->form_validation->set_rules('employer_phone', 'Employer phone', 'required');
            $this->form_validation->set_rules('employer_address', 'Employer address', 'required');
            $this->form_validation->set_rules('employer_description', 'Employer description', 'required');
            $this->form_validation->set_rules('country', 'Country', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // Upload employer image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/employers/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiemployers.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "employer.png";
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->employers_mdl->add_employer('tbl_employers', $image);
                    redirect('auth/employers');
            }
            
        }

        // Update employers
        public function update_employer()
        {

            $this->form_validation->set_rules('employer_name', 'Employer name', 'required');
            $this->form_validation->set_rules('employer_email', 'Employer email', 'required');
            $this->form_validation->set_rules('employer_phone', 'Employer phone', 'required');
            $this->form_validation->set_rules('employer_address', 'Employer address', 'required');
            $this->form_validation->set_rules('employer_description', 'Employer description', 'required');
            $this->form_validation->set_rules('country', 'Country', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('employer_id');
                $current_image = $this->input->post('current_image');

                // Upload employer image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/employers/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robiemployers.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->employers_mdl->update_employer('tbl_employers', $image, 'employer_id', $id);
                    redirect('auth/employers');
            }
            
        }

        // Delete employer
        public function delete_employer($id, $employer_image){
            $file = "./assets/img/employers/".$employer_image;
            if(file_exists($file)):
                unlink($file);
            endif;
            $this->employers_mdl->delete_employer('tbl_employers', 'employer_id', $id);
            redirect('auth/employers');
        }
    }