<?php

      class Faqs extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('faqs_mdl');
            }

            // load faqs
            public function index(){
                $data['metas'] = $this->faqs_mdl->get_faqs_data_single_row('tbl_adsum_settings');

                $data['faqs_data'] = $this->faqs_mdl->get_faqs_data('tbl_faqs');
                $data['home_services'] = $this->faqs_mdl->get_faqs_data('tbl_services');
                $data['home_blogs'] = $this->faqs_mdl->get_faqs_data('tbl_blogs');
                $data['countries'] = $this->faqs_mdl->get_faqs_data('tbl_countries');
                $data['faqs_header'] = $this->faqs_mdl->get_faqs_data_single_row('tbl_faqs_headers');
                $data['contacts'] = $this->faqs_mdl->get_faqs_data_single_row('tbl_contacts');
                $data['title'] = $data['faqs_header']['faqs_header_title'];

                $this->load->view('templates/header', $data);
                $this->load->view('faqs', $data);
                $this->load->view('templates/footer', $data);
            }
      }