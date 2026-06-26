<?php

    class Home extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('home_mdl');
        }

        public function index() {
            $data['title'] = "Homepage";
        
            // Navigation icons
            $data['home_link_icon'] = "data-scroll-nav='0'";
            $data['about_link_icon'] = "";
            $data['services_link_icon'] = "";
            $data['projects_link_icon'] = "";
            $data['contact_link_icon'] = "";
        
            // Fetch data for views
            $data['home_data'] = $this->home_mdl->get_home_data('tbl_home');
            $data['page_contacts'] = $this->home_mdl->get_home_data('tbl_page_contacts');
            $data['services'] = $this->home_mdl->get_mutiple_data('tbl_services');
            $data['home_sliders'] = $this->home_mdl->get_home_sliders('tbl_home_head_sliders');
            $data['t_header'] = $this->home_mdl->get_home_testimonial_headers('tbl_testimonial_headers');
            $data['testimonials'] = $this->home_mdl->get_testimonials('tbl_testimonials');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['chatbot'] = $this->home_mdl->get_chatbot_data('tbl_chatbot_data');
        
            // Visitor Info Collection
            $ip_address = $this->input->ip_address(); // Get IP address
            $hostname = gethostbyaddr($ip_address); // Get Hostname
        
            // Get Location Data from External API
            $api_url = "http://ip-api.com/json/";
            // $api_url = "http://ip-api.com/json/{$ip_address}";
            $response = file_get_contents($api_url);
            $location_data = json_decode($response, true);
        
            if ($location_data && $location_data['status'] === 'success') {
                $country = $location_data['country'];
                $city = $location_data['city'];
                $region = $location_data['regionName'];
                $latitude = $location_data['lat'];
                $longitude = $location_data['lon'];
            } else {
                $country = $city = $region = "Unknown";
                $latitude = $longitude = 0;
            }
        
            // Store Visitor Data into Database
            $visitor_data = [
                'ip_address' => $ip_address,
                'hostname' => $hostname,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'visit_time' => date("Y-m-d H:i:s")
            ];
            
            $this->db->insert('visitor_logs', $visitor_data);
        
            // Load views
            $this->load->view('templates/header', $data);
            $this->load->view('home', $data);
            $this->load->view('templates/footer', $data);
        }
        
    }