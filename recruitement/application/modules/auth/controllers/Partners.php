<?php

    class Partners extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('partners_mdl');
        }

        // Load partners
        public function index(){
            $data['title'] = "Our partners";
            $data['refresh'] = "auth/partners";
            $data['partners_header'] = $this->partners_mdl->get_single_row_data('tbl_partners_header');
            $data['partners'] = $this->partners_mdl->get_all_partners_data('tbl_master_companies', 'category_access', 1);

            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/partners', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update partners header
        public function update_partners_header()
        {

            $this->form_validation->set_rules('top_title', 'Page title', 'required');
            $this->form_validation->set_rules('partners_top_title', 'Top header', 'required');
            $this->form_validation->set_rules('partners_main_title', 'Main header', 'required');
            $this->form_validation->set_rules('partners_description', 'Description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('id');
                $current_image = $this->input->post('current_image');

                // Upload partner image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/partners/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robipartn.').$ext;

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
                    $this->partners_mdl->update_partners_header('tbl_partners_header', $image, 'partners_header_id', $id);
                    redirect('auth/partners');
            }
            
        }

        // Add partner
        public function add_partner()
        {

            $this->form_validation->set_rules('partner_name', 'Partner name', 'required');
            $this->form_validation->set_rules('tel_number', 'Tel Number', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('partner_description', 'Partner description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // Upload partner image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/partners/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robipartners.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "partner.png";
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->partners_mdl->add_partner('tbl_partners', $image);
                    redirect('auth/partners');
            }
            
        }

        // Update partners
        public function update_partner()
        {
            
            $this->form_validation->set_rules('partner_name', 'partner name', 'required');
            $this->form_validation->set_rules('tel_number', 'Tel Number', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('partner_description', 'partner description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('partner_id');
                $current_image = $this->input->post('current_image');

                // Upload partner image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/partners/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robipartners.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $current_image;
                        // die('No Image Selected');
                    }else{
                        $file = "./assets/img/partners/".$current_image;
                        if(file_exists($file)):
                            unlink($file);
                        endif;
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->partners_mdl->update_partner('tbl_partners', $image, 'partner_id', $id);
                    redirect('auth/partners');
            }
            
        }

        // Delete partner
        public function delete_partner($id, $partner_image){
            $file = "./assets/img/partners/".$partner_image;
            if(file_exists($file)):
                unlink($file);
            endif;
            $this->partners_mdl->delete_partner('tbl_partners', 'partner_id', $id);
            redirect('auth/partners');
        }
    }