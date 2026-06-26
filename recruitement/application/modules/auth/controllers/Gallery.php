<?php

    class Gallery extends Rec{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('gallery_mdl');
        }

        // Load gallery
        public function index(){
            $data['title'] = "Our gallery";
            $data['refresh'] = "auth/gallery";
            $data['gallery_header'] = $this->gallery_mdl->get_single_row_data('tbl_gallery_header');
            $data['gallery'] = $this->gallery_mdl->get_all_gallery_data('tbl_gallery');

            $this->load->view('auth_templates/header', $data);
            $this->load->view('auth/gallery', $data);
            $this->load->view('auth_templates/footer', $data);
        }

        // Update gallery header
        public function update_gallery_header()
        {

            $this->form_validation->set_rules('main_header', 'Main title', 'required');
            $this->form_validation->set_rules('sub_header', 'Sub header', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('id');
                $current_image = $this->input->post('current_image');

                // Upload gall image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/gallery/bg/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robigall.').$ext;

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
                    $this->gallery_mdl->update_gallery_header('tbl_gallery_header', $image, 'gallery_header_id', $id);
                    redirect('auth/gallery');
            }
            
        }

        // Add gall
        public function add_gallery()
        {

            $this->form_validation->set_rules('legend_title', 'Legend title', 'required');
            $this->form_validation->set_rules('legend_description', 'Legend description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{

                // Upload gall image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/gallery/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robigallery.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = "gallery.png";
                        // die('No Image Selected');
                    }else{
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];
                        // die('Image Selected');
                    }
                    // Send image for insertion
                    $this->gallery_mdl->add_gallery('tbl_gallery', $image);
                    redirect('auth/gallery');
            }
            
        }

        // Update gallery
        public function update_gallery()
        {

            $this->form_validation->set_rules('legend_title', 'Legend title', 'required');
            $this->form_validation->set_rules('legend_description', 'Legend description', 'required');

            if($this->form_validation->run() === FALSE){
                die(validation_errors());
            }else{
                $id = $this->input->post('gallery_id');
                $current_image = $this->input->post('current_image');

                // Upload gall image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/gallery/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|html";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'robigallery.').$ext;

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
                    $this->gallery_mdl->update_gallery('tbl_gallery', $image, 'gallery_id', $id);
                    redirect('auth/gallery');
            }
            
        }

        // Delete gall
        public function delete_gallery($id, $gallery_image){
            $file = "./assets/img/gallery/".$gallery_image;
            if(file_exists($file)):
                unlink($file);
            endif;
            $this->gallery_mdl->delete_gallery('tbl_gallery', 'gallery_id', $id);
            redirect('auth/gallery');
        }
    }