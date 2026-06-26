<?php

      class Home extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('home_mdl');
            }

            // load home
            public function index(){
                $data['title'] = "Home";
                $data['metas'] = $this->home_mdl->get_home_data_single_row('tbl_adsum_settings');

                $data['home_headers'] = $this->home_mdl->get_home_data_single_row('tbl_home_headers'); // Single row data
                $data['about'] = $this->home_mdl->get_home_data_single_row('tbl_about_us'); // Single row data
                $data['contacts'] = $this->home_mdl->get_home_data_single_row('tbl_contacts');
                $data['home_services'] = $this->home_mdl->get_home_data_multi_rows('tbl_services');
                $data['countries'] = $this->home_mdl->get_home_data_multi_rows('tbl_countries');
                $data['adsum_features'] = $this->home_mdl->get_home_data_multi_rows('tbl_adsum_features');
                $data['testimonials'] = $this->home_mdl->get_home_data_multi_rows('tbl_blog_comments');
                // $data['footer_services'] = $this->home_mdl->get_home_data_number_of_rows('tbl_services', 'service_id');
                $data['home_blogs'] = $this->home_mdl->get_home_data_multi_rows('tbl_blogs');
                $data['blogs_data'] = $this->home_mdl->get_home_data_number_of_rows('tbl_blogs', 'blog_id');

                $this->load->view('templates/header', $data);
                $this->load->view('home', $data);
                $this->load->view('templates/footer', $data);
            }

      }