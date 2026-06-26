<?php

      class Application extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('application_mdl');
            }

            // index
            // public function index(){
                
            //       $data['title'] = "Application";
            //       $data['count_services'] = $this->dashboard_mdl->count_dashboard_content('tbl_services');
            //       $data['count_blogs'] = $this->dashboard_mdl->count_dashboard_content('tbl_blogs');
            //       $data['count_blog_categories'] = $this->dashboard_mdl->count_dashboard_content('tbl_blog_categories');
            //       $data['count_blog_comments'] = $this->dashboard_mdl->count_dashboard_content('tbl_blog_comments');
            //       $data['count_faqs'] = $this->dashboard_mdl->count_dashboard_content('tbl_faqs');
            //       $data['count_requirements'] = $this->dashboard_mdl->count_dashboard_content('tbl_requirements');
            //       $data['count_eligibility'] = $this->dashboard_mdl->count_dashboard_content('tbl_eligibility');

            //       $this->load->view('admin_templates/header', $data);
            //       $this->load->view('dashboard', $data);
            //       $this->load->view('admin_templates/footer', $data);
                  
            // }

            // Apply
            public function apply()
            {
                $data['application'] = $this->application_mdl->apply('tbl_loan_application');
                redirect(base_url());
            }

      }