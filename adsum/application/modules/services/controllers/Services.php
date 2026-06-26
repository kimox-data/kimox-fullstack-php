<?php

      class Services extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('services_mdl');
            }

            // load services
            public function index(){
                $data['metas'] = $this->services_mdl->get_services_data_single_row('tbl_adsum_settings');

                $data['services'] = $this->services_mdl->get_services_data('tbl_services');
                $data['countries'] = $this->services_mdl->get_services_data('tbl_countries');
                $data['services_headers'] = $this->services_mdl->get_services_data_single_row('tbl_services_headers');
                $data['contacts'] = $this->services_mdl->get_services_data_single_row('tbl_contacts');
                $data['home_services'] = $this->services_mdl->get_services_data('tbl_services');
                $data['home_blogs'] = $this->services_mdl->get_services_data('tbl_blogs');
                $data['title'] = $data['services_headers']['service_header_title'];

                $this->load->view('templates/header', $data);
                $this->load->view('services', $data);
                $this->load->view('templates/footer', $data);
            }

            // load service view
            public function view($service_id){
                $data['metas'] = $this->services_mdl->get_services_data_single_row('tbl_adsum_settings');
                
                $data['services_headers'] = $this->services_mdl->get_services_data_single_row('tbl_services_headers');
                $data['contacts'] = $this->services_mdl->get_services_data_single_row('tbl_contacts');
                $data['services'] = $this->services_mdl->get_services_data('tbl_services');
                $data['countries'] = $this->services_mdl->get_services_data('tbl_countries');
                $data['service'] = $this->services_mdl->get_services_data('tbl_services', 'service_id', $service_id);
                $data['home_services'] = $this->services_mdl->get_services_data('tbl_services');
                $data['home_blogs'] = $this->services_mdl->get_services_data('tbl_blogs');
                $data['title'] = $data['service']['service_title'];

                $this->load->view('templates/header', $data);
                $this->load->view('services/view', $data);
                $this->load->view('templates/footer', $data);
            }
      }