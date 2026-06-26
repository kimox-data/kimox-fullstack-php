<?php

      class Services extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('services_mdl');
                $this->load->library('image_lib');
            }

            // Load Services
            public function index()
            {
                $data['title'] = "Services Content";
                $data['services_header'] = $this->services_mdl->single_row_table_data('tbl_services_headers'); // Data from single row table
                $data['services'] = $this->services_mdl->get_services_data('tbl_services'); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/services', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Add service here
            public function add_service()
            {
                $data['title'] = "Add Service";
                $data['services_header'] = $this->services_mdl->single_row_table_data('tbl_services_headers'); // Data from single row table
                $data['services'] = $this->services_mdl->get_services_data('tbl_services'); // Data from multi rows table

                $this->form_validation->set_rules('service_title', 'Service Title', 'required');
                $this->form_validation->set_rules('service_description', 'Service Description', 'required');

                if($this->form_validation->run() === FALSE){

                    $this->load->view('admin_templates/header', $data);
                    $this->load->view('admin/add_service', $data);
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
                          'service_image'   => $dataInfo[0]['file_name'],
                          'service_sub_image' => $dataInfo[1]['file_name'],
                          'service_featured_image' => $dataInfo[2]['file_name'],
                          'service_title'    => $this->input->post('service_title'),
                          'service_sub_title'    => $this->input->post('service_sub_title'),
                          'interest_rate'    => $this->input->post('interest_rate'),
                          'service_interest_rates_title'    => $this->input->post('service_interest_rates_title'),
                          'service_description'    => $this->input->post('service_description'),
                          'service_sub_description'    => $this->input->post('service_sub_description'),
                          'service_features_description'    => $this->input->post('service_features_description'),
                    );

                    $result_set = $this->services_mdl->add_service('tbl_services', $data);
                    redirect(base_url().'admin/services');
                }
                

            }

            // Edit service here
            public function edit_service($service_id)
            {
                $data['title'] = "Edit Service";
                $data['service'] = $this->services_mdl->get_services_data('tbl_services', 'service_id', $service_id); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/edit_service', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            // Update service header
            public function update_service_header($header_image = FALSE)
            {

                $this->form_validation->set_rules('service_header_title', 'Service header', 'required');
                $this->form_validation->set_rules('service_header', 'Service header', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $header_id = $this->input->post('header_id');
                    // Upload service image here
                    $pic = explode('.', $_FILES['userfile']['name']);
                    $ext = end($pic);
                    $config['upload_path'] = "./assets/img/services/bg/";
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
                        $this->services_mdl->update_services_heaher_to_db('tbl_services_headers', $image, 'service_header_id', $header_id);
                        redirect(base_url().'admin/services');
                }
            }

            // Update service data
            public function update_service()
            {

                $this->form_validation->set_rules('service_title', 'Service Title', 'required');
                $this->form_validation->set_rules('service_description', 'Service Descripttion', 'required');

                if($this->form_validation->run() === FALSE){
                    die(validation_errors());
                }else{
                    $service_id = $this->input->post('service_id');
                    // Send image for insertion
                    $this->services_mdl->update_service('tbl_services', 'service_id', $service_id);
                    redirect(base_url().'admin/services');
                }
            }

            // Update service data image
            public function update_service_image($service_image = FALSE)
            {

                $service_id = $this->input->post('service_id');
                $selected_image = $this->input->post('img');
                // Upload service image here
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/services/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsumUpdt.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $image = $service_image;
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $image = $config['file_name'];

                    }
                    // Send image for insertion
                    $this->services_mdl->update_service_image('tbl_services', $image, 'service_id', $service_id, $selected_image);
                    redirect(base_url().'admin/services');
                
            }

            // Delete row from the db
            public function delete_service($service_id)
            {
                $this->services_mdl->delete_row_from_services('tbl_services', 'service_id', $service_id);
                redirect(base_url().'admin/services');
            }


                // Load Image Properties
                private function set_upload_options()
                {   
                      //upload an image options
                      $pic = explode('.', $_FILES['userfile']['name']);
                      $ext = end($pic);
                      $config = array();
                      $config['upload_path'] = './assets/img/services';
                      $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                      $config['max_size']      = '0';
                      $config['overwrite']     = FALSE;
                      $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;
    
                      return $config;
                }


            // Load Image Properties
            // public function set_upload_options()
            // {   
            //     // Upload image options
            //     $pic = explode('.', $_FILES['userfile']['name']);
            //     $ext = end($pic);
            //     $config = array();
            //     $config['upload_path'] = './assets/img/services';
            //     $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            //     $config['max_size'] = '0';
            //     $config['overwrite'] = FALSE;
            //     $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'adsum.').$ext;
            
            //     // Image cropping options
            //     $crop_config = array();
            //     $crop_config['image_library'] = 'gd2'; // You can also use 'imagemagick', 'netpbm', or 'gd2' based on your server configuration.
            //     $crop_config['source_image'] = $config['upload_path'] . '/' . $config['file_name'];
            //     $crop_config['new_image'] = $config['upload_path'] . '/' . $config['file_name'];
            //     $crop_config['maintain_ratio'] = FALSE; // Set to FALSE to enable cropping
            //     $crop_config['width'] = 200; // Width of the cropped image
            //     $crop_config['height'] = 200; // Height of the cropped image
            //     $crop_config['x_axis'] = 50; // X-coordinate for the starting point of the crop
            //     $crop_config['y_axis'] = 50; // Y-coordinate for the starting point of the crop
            
            //     // Load the image_lib library and initialize it with cropping options
            //     $this->load->library('image_lib', $crop_config);
            //     $this->image_lib->initialize($crop_config);
            
            //     // Perform cropping
            //     if (!$this->image_lib->crop()) {
            //         echo $this->image_lib->display_errors();
            //     }
            
            //     return $config;
            // }
      }

