<?php

      class Rec extends MX_Controller{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Global model
            public function global($table = FALSE)
            {
                  $data = $this->load->model('global/global_data');
                  $data = $this->global_data->get_global_data_single_row($table);
                  $data = $this->global_data->get_global_data_single_row($table);
                  return $data;
            }

            // Home model
            public function home()
            {
                  $this->load->model('home_mdl');
                  $data['home_header'] = $this->home_mdl->get_home_header_data('tbl_home_header');
                  $data['blogs_header'] = $this->home_mdl->get_home_header_data('tbl_blogs_header');
                  $data['choose_us_header'] = $this->home_mdl->get_home_header_data('tbl_why_choose_us_headers');
                  $data['about'] = $this->home_mdl->get_home_header_data('tbl_about');
                  $data['choose_us'] = $this->home_mdl->get_home_data_nomally('tbl_why_choose_us');
                  $data['blogs'] = $this->home_mdl->get_blogs_data_nomally('tbl_blogs', 'blog_id');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // About model
            public function about()
            {
                  $this->load->model('about_mdl');
                  $data['about_header'] = $this->about_mdl->get_about_header_data('tbl_about_header');
                  $data['about'] = $this->about_mdl->get_about_data('tbl_about');

                  $data['vision_and_mission'] = $this->about_mdl->get_about_header_data('tbl_vision_and_mission');
                  $data['vision'] = $this->about_mdl->get_about_header_data('tbl_vision');
                  $data['mission'] = $this->about_mdl->get_about_header_data('tbl_mission');
                  $data['values'] = $this->about_mdl->get_about_header_data('tbl_values');
                  $data['testimonial_header'] = $this->about_mdl->get_about_header_data('tbl_testimonials_header');
                  $data['partners_header'] = $this->about_mdl->get_about_header_data('tbl_partners_header');
                  $data['testimonials'] = $this->about_mdl->testimonials('tbl_comments');
                  $data['partners'] = $this->about_mdl->partners('tbl_master_companies');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }
            // About model how we work
            public function work()
            {
                  $data['mdl'] = $this->load->model('about_mdl');
                  $data['work_header'] = $this->about_mdl->get_about_header_data('tbl_how_we_work_headers');
                  $data['pricing_header'] = $this->about_mdl->get_about_header_data('tbl_pricing_tables_header');
                  $data['moments_header'] = $this->about_mdl->get_about_header_data('tbl_moments_of_joy_headers');
                  $data['history_header'] = $this->about_mdl->get_about_header_data('tbl_our_history_headers');

                  $data['moments'] = $this->about_mdl->get_moments_of_joy('tbl_moments_of_joy');
                  $data['history_data'] = $this->about_mdl->get_history_data('tbl_history');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Services
            public function services()
            {
                  $data['mdl'] = $this->load->model('services_mdl');
                  $data['services_header'] = $this->services_mdl->get_services_header_data('tbl_services_header');
                  $data['services'] = $this->services_mdl->get_services_data('tbl_services');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }
            // Service view
            public function service_view($id)
            {
                  $data['title'] = "Services";
                  $data['mdl'] = $this->load->model('services_mdl');
                  $data['services'] = $this->services_mdl->get_services_data('tbl_services');
                  $data['service'] = $this->services_mdl->get_services_data('tbl_services', 'service_id', $id);

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Team
            public function team()
            {
                  $data['mdl'] = $this->load->model('team_mdl');
                  $data['team_header'] = $this->team_mdl->get_team_header_data('tbl_team_header');
                  $data['team'] = $this->team_mdl->get_team_data('tbl_team');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Team details
            public function team_details($team_id)
            {
                  $data['mdl'] = $this->load->model('team_mdl');
                  $data['team_header'] = $this->team_mdl->get_team_header_data('tbl_team_header');
                  $data['team'] = $this->team_mdl->get_team_data('tbl_team');
                  $data['details'] = $this->team_mdl->get_team_data('tbl_team', 'team_id', $team_id);

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Process
            public function process()
            {
                  $data['title'] = "Our Process";
                  $data['mdl'] = $this->load->model('process_mdl');
                  $data['process_header'] = $this->process_mdl->get_process_header_data('tbl_process_header');
                  $data['process'] = $this->process_mdl->get_process_data('tbl_process');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Attributes
            public function attributes()
            {
                  $data['title'] = "Our Ten Attributes";
                  $data['mdl'] = $this->load->model('attributes_mdl');
                  $data['attribute_header'] = $this->attributes_mdl->get_attributes_header_data('tbl_attribute_header');
                  $data['attributes'] = $this->attributes_mdl->get_attributes_data('tbl_attributes');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }


            // Jobs
            public function jobs()
            {
                  $data['mdl'] = $this->load->model('jobs_mdl');
                  $data['jobs_header'] = $this->jobs_mdl->get_jobs_header_data('tbl_jobs_header');
                  $data['jobs'] = $this->jobs_mdl->get_jobs_data('tbl_master_jobs');
                  $data['categories'] = $this->jobs_mdl->get_categories_data('tbl_job_categories');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Job details
            public function job_view($jod_id)
            {
                  $data['mdl'] = $this->load->model('jobs_mdl');
                  $data['job'] = $this->jobs_mdl->get_jobs_data('tbl_master_jobs', 'job_id', $jod_id);
                  $data['jobs'] = $this->jobs_mdl->get_jobs_data('tbl_master_jobs');
                  $data['categories'] = $this->jobs_mdl->get_categories_data('tbl_job_categories');
                  $data['selected_catch'] = $this->jobs_mdl->suffled_data();
                  $data['jobs_header'] = $data['job']['job_title'];

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Send job comments
            public function add_job_comment()
            {
                  $data['mdl'] = $this->load->model('jobs_mdl');
                  $comment = $this->input->post('comment');
                  $name = $this->input->post('name');
                  $email = $this->input->post('email');
                  $section = $this->input->post('section');
                  $catch = $this->input->post('get_catch');
                  $job_id = $this->input->post('job_id');
                  $catch_name = $this->input->post('catch_name');

                  if($catch_name === $catch){
                        $data = $this->jobs_mdl->add_job_comment('tbl_comments', $name, $email, $comment, $section, $job_id);
                  }else{
                        $data = die('Catch is invalid');
                  }
                  return $data;
            }

            // Reqirements
            public function requirements()
            {
                  $data['title'] = "Requirements and Benefits";
                  $data['mdl'] = $this->load->model('requirements_mdl');
                  $data['requirements'] = $this->requirements_mdl->get_requirements_data('tbl_requirements');
                  $data['benefits'] = $this->requirements_mdl->get_requirements_data('tbl_benefits');
                  $data['offers'] = $this->requirements_mdl->get_requirements_data('tbl_offers');
                  $data['requrements_header'] = $this->requirements_mdl->get_requirements_header('tbl_requirements_header');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Employer
            public function employers()
            {
                  $data['title'] = "Employers";
                  $data['mdl'] = $this->load->model('employers_mdl');
                  $data['employers_header'] = $this->employers_mdl->get_employers_header_data('tbl_employers_header');
                  $data['employers'] = $this->employers_mdl->get_employers_data('tbl_employers');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Employer view
            public function employer_view($id)
            {
                  $data['title'] = "Employers View";
                  $data['mdl'] = $this->load->model('employers_mdl');
                  $data['employers_header'] = $this->employers_mdl->get_employers_header_data('tbl_employers_header');
                  $data['employers'] = $this->employers_mdl->get_employers_data('tbl_employers');
                  $data['partners'] = $this->employers_mdl->get_employers_data('tbl_partners');
                  $data['employer'] = $this->employers_mdl->get_employers_data('tbl_employers', 'employer_id', $id);
                  $data['partners_header'] = $this->employers_mdl->get_employers_header_data('tbl_partners_header');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Partners
            public function partners()
            {
                  $data['title'] = "Partners";
                  $data['mdl'] = $this->load->model('partners_mdl');
                  $data['partners_header'] = $this->partners_mdl->get_partners_header_data('tbl_partners_header');
                  $data['partners'] = $this->partners_mdl->get_partners_data('tbl_master_companies', 'category_access', 1);

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Partner view
            public function partner_view($id)
            {
                  $data['title'] = "Partners View";
                  $data['mdl'] = $this->load->model('partners_mdl');
                  $data['partners_header'] = $this->partners_mdl->get_partners_header_data('tbl_partners_header');
                  $data['partners'] = $this->partners_mdl->get_partners_data('tbl_master_companies', 'category_access', 1);
                  $data['partner'] = $this->partners_mdl->get_partners_data('tbl_master_companies', 'category_access', 1, 'company_id', $id);

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Become our partner
            public function partner($error = FALSE)
            {
                  $data['er'] = $error;
                  $data['title'] = "Become a Partner";
                  $data['mdl'] = $this->load->model('partners_mdl');
                  $data['mdl'] = $this->load->model('contact/contact_mdl');
                  $data['partners_header'] = $this->partners_mdl->get_partners_header_data('tbl_partners_header');
                  $data['partners'] = $this->partners_mdl->get_partners_data('tbl_master_companies', 'category_access', 2);
                  $data['selected_catch'] = $this->contact_mdl->suffled_data();

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Gallery
            public function gallery()
            {
                  $data['title'] = "Gallery";
                  $data['mdl'] = $this->load->model('gallery_mdl');
                  $data['gallery'] = $this->gallery_mdl->get_gallery_data('tbl_gallery');
                  $data['team'] = $this->gallery_mdl->get_gallery_data('tbl_team');
                  $data['gallery_header'] = $this->gallery_mdl->get_gallery_header('tbl_gallery_header');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Contact
            public function contact()
            {
                  $data['title'] = "Contact";
                  $data['mdl'] = $this->load->model('contact_mdl');
                  $data['contact_header'] = $this->contact_mdl->get_contact_data('tbl_contact_header');
                  $data['selected_catch'] = $this->contact_mdl->suffled_data();

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Send contact message
            public function send_contact_message()
            {
                  $data['mdl'] = $this->load->model('contact_mdl');
                  $message = $this->input->post('message');
                  $name = $this->input->post('name');
                  $email = $this->input->post('email');
                  $contact_number = $this->input->post('contact_number');
                  $subject = $this->input->post('subject');
                  $catch = $this->input->post('get_catch');
                  $catch_name = $this->input->post('catch_name');

                  if($catch_name === $catch){
                        $data = $this->contact_mdl->send_contact_message('tbl_contact_messages', $name, $email, $message, $contact_number, $subject);
                  }else{
                        $data = die('Catch is invalid');
                  }
                  return $data;
            }

            // Places
            public function places()
            {
                  $data['title'] = "Our Places";
                  $data['mdl'] = $this->load->model('places_mdl');
                  $data['places_header'] = $this->places_mdl->get_places_header('tbl_places_header');
                  $data['places'] = $this->places_mdl->get_places_data('tbl_places');

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // Set appointment
            public function set_appointment($insert_data){
                  $data['mdl'] = $this->load->model('appointment_mdl');
                  $this->appointment_mdl->set_appointment('tbl_appointments', $insert_data);

                  $data['global_data'] = $this->global('tbl_page_contacts'); // Global Contacts
                  $data['settings'] = $this->global('tbl_settings'); // Global Settings
                  return $data;
            }

            // System data
            public function system_data()
            {
                  $this->load->model('partners_mdl');
                  $data['system_name'] = $this->partners_mdl->get_system_data('tbl_master_settings');
                  return $data['system_name'];
            }

            // Soon model
            public function soon()
            {
                  $data = $this->load->model('soon_mdl');
                  return $data;
            }
            
      }