<?php

      class About extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('about_mdl');
            }

            // load about
            public function index(){
                
                $data['metas'] = $this->about_mdl->get_about_data_single_row('tbl_adsum_settings');

                $data['about_data'] = $this->about_mdl->get_about_data_single_row('tbl_about_us');
                $data['contacts'] = $this->about_mdl->get_about_data_single_row('tbl_contacts');
                $data['vission_and_mission'] = $this->about_mdl->get_about_data_multi_rows('tbl_vission_and_mission');
                $data['countries'] = $this->about_mdl->get_about_data_multi_rows('tbl_countries');
                // $data['about'] = $this->home_mdl->get_home_data_single_row('tbl_about_us'); // Single row data
                $data['home_services'] = $this->about_mdl->get_about_data_multi_rows('tbl_services');
                $data['home_blogs'] = $this->about_mdl->get_about_data_multi_rows('tbl_blogs');
                $data['title'] = $data['about_data']['about_us_title'];

                $this->load->view('templates/header', $data);
                $this->load->view('about', $data);
                $this->load->view('templates/footer', $data);
            }
      }