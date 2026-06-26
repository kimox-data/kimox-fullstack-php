<?php

    class Events extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('events_mdl');
            // $this->load->model('database/events_db');
        }

        // Load events View
        public function index(){
            $data['title'] = "";
            
                $data['recent_events'] = $this->events_mdl->get_all_events('tbl_events');
                if(!empty($data['recent_events'])):
                    $data['title'] = "All Events";
                else:
                    $data['title'] = "No Events";
                endif;
            
            $this->load->view('templates/header', $data);
            $this->load->view('events', $data);
            $this->load->view('templates/footer', $data);
        }

        // Load old events View
        public function historical(){
            $data['title'] = "";
            
                $data['old_events'] = $this->events_mdl->get_old_events('tbl_events');
                if(!empty($data['old_events'])):
                    $data['title'] = "Historical Timeline";
                else:
                    $data['title'] = "Archive Is Empty";
                endif;
            
            $this->load->view('templates/header', $data);
            $this->load->view('old_events', $data);
            $this->load->view('templates/footer', $data);
        }

        // Filter Event
        public function filter_e($search_event){
            $data['title'] = "";

            $data['recent_events'] = $this->events_mdl->search_event('tbl_events', 'event_id', $search_event);
                if(!empty($data['recent_events'])):
                    $data['title'] = "Event Results";
                else:
                    $data['title'] = "<small>This event was removed or expired</small>";
                endif;

            $this->load->view('templates/header', $data);
            $this->load->view('events', $data);
            $this->load->view('templates/footer', $data);
        }

        // Load my events View
        public function my_events(){

            // Log out logged in
            if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'Organizer'){
                $this->session->set_flashdata('not_organizer', 'You\'re not logged in as Organizer ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $data['title'] = "My Events";
            $data['categories'] = $this->events_mdl->get_event_categories('tbl_categories');
            $data['recent_events'] = $this->events_mdl->get_all_events('tbl_events', 'organizer_id', $this->session->userdata('user_id'));

            $this->load->view('templates/header', $data);
            $this->load->view('my_events', $data);
            $this->load->view('templates/footer', $data);
        }

        // Add Event here
        public function add_event(){

            // Log out logged in
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $data['title'] = "Add Event - EventLink";
            $data['categories'] = $this->events_mdl->get_event_categories('tbl_categories');

            $this->load->view('templates/header', $data);
            $this->load->view('add_event', $data);
            $this->load->view('templates/footer', $data);
        }

        // Upload Event data
        public function upload_event_data(){

            // Log out logged in
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $data['title'] = "Add Event - EventLink";
            // $data['categories'] = $this->events_mdl->get_event_categories('tbl_categories');
            $subscribers = $this->events_mdl->get_public_subscribers('tbl_public_subscription');
            


            $this->form_validation->set_rules('event_title', 'Event Title', 'required');
            $this->form_validation->set_rules('event_description', 'Event Description', 'required');
            
            $this->form_validation->set_rules('event_location', 'Event Location', 'required');
            $this->form_validation->set_rules('event_start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('event_end_date', 'End Date', 'required');
            $this->form_validation->set_rules('event_start_time', 'Start Time', 'required');
            $this->form_validation->set_rules('event_end_time', 'End Time', 'required');
            
            $this->form_validation->set_rules('standard_tickets_quantity', 'Standard Ticket Quantity', 'required');
            $this->form_validation->set_rules('vip_tickets_quantity', 'VIP Ticket Quantity', 'required');
            $this->form_validation->set_rules('vvip_tickets_quantity', 'VVIP Ticket Quantity', 'required');
            
            $this->form_validation->set_rules('standard_ticket_price', 'Standard Ticket Price', 'required');
            $this->form_validation->set_rules('vip_ticket_price', 'VIP Ticket Price', 'required');
            $this->form_validation->set_rules('vvip_ticket_price', 'VVIP Ticket Price', 'required');
            
            $this->form_validation->set_rules('account_number', 'Account Number', 'required');
            $this->form_validation->set_rules('account_names', 'Account Names', 'required');

            if($this->form_validation->run() == FALSE){
                $this->session->set_flashdata('fields_missing', 'Sorry some fields are missing ...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{


                $user_id = $this->session->userdata('user_id');


                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/events/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                $config['max_size'] = "1000000";
                $config['max_width'] = "1000000";
                $config['max_height'] = "1000000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'EventPoster.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata('image_missing', 'Sorry but the image / poster is missing ...');
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        
                        $data = array('upload_data' => $this->upload->data());
                        $poster = $config['file_name'];

                    }
                    $this->events_mdl->upload_event_data('tbl_events', $poster);

                    $this->load->library('email');
                    $email_key = "Code.Freelance@laravel.event";
                    $email = "event@kimox.net";
        
                        // Prepare to send email for approval
                        $config = array(
                            'protocol'  => 'smtp',
                            'smtp_host' => 'ssl://mail.kimox.net',
                            'smtp_port' => 465,
                            'smtp_user' => $email,
                            'smtp_pass' => $email_key,
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                            // 'smtp_crypto' => 'tls'
                        );
                
                    $this->email->initialize($config);
                    foreach ($subscribers as $subscriber) {
                        $this->email->from($email, 'EventLink');
                        $this->email->to($subscriber->email); // send to actual subscriber
                        $this->email->subject('Welcome to EventLink!');
                        $this->email->message('
                            <html>
                                <body>
                                    <p>Hello,</p>
                                    <p>🎉 A new event has just been posted on <strong>EventLink</strong> – and as one of our valued subscribers, you\'re among the first to know!</p>
                                    <p>Don\'t miss out! Visit our platform now to explore the latest event and secure your spot before tickets run out.</p>
                    
                                    <p><strong>While you\'re there, remember:</strong></p>
                                    <ul>
                                        <li>✅ You can easily create and manage your own events</li>
                                        <li>✅ We offer smart ticketing (Standard, VIP, VVIP)</li>
                                        <li>✅ All tickets are securely generated, stored, and sent via email after confirmation</li>
                                    </ul>
                    
                                    <p>🌐 <a href="https://event.kimox.net">event.kimox.net</a> <br>
                                    📧 For help or inquiries: <a href="mailto:event@kimox.net">event@kimox.net</a></p>
                    
                                    <p>Thank you for staying connected with EventLink. Let’s keep creating and celebrating – together!</p>
                    
                                    <br>
                                    <p>Warm regards, <br><strong>The EventLink Team</strong></p>
                                </body>
                            </html>
                        ');
                        $this->email->send();
                        $this->email->clear(TRUE); // Reset email data for next loop
                        // die($subscriber->email);
                    $this->session->set_flashdata('data_uploaded', 'Event data have been uploaded Successfully...');
                    // $this->session->set_userdata('logged_in', TRUE);
                    redirect($_SERVER['HTTP_REFERER']);


            }
        }
        
        
        }

        // Update Event data
        public function update_event_data(){

            // Log out logged in
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $data['title'] = "Update Event - EventLink";

            $event_id = $this->input->post('event_id');
            $event_image = $this->input->post('event_image');

            $this->form_validation->set_rules('event_title', 'Event Title', 'required');
            $this->form_validation->set_rules('event_description', 'Event Description', 'required');
            
            $this->form_validation->set_rules('event_location', 'Event Location', 'required');
            $this->form_validation->set_rules('event_start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('event_end_date', 'End Date', 'required');
            $this->form_validation->set_rules('event_start_time', 'Start Time', 'required');
            $this->form_validation->set_rules('event_end_time', 'End Time', 'required');
            
            // $this->form_validation->set_rules('standard_tickets_quantity', 'Standard Ticket Quantity', 'required');
            // $this->form_validation->set_rules('vip_tickets_quantity', 'VIP Ticket Quantity', 'required');
            // $this->form_validation->set_rules('vvip_tickets_quantity', 'VVIP Ticket Quantity', 'required');
            
            $this->form_validation->set_rules('standard_ticket_price', 'Standard Ticket Price', 'required');
            $this->form_validation->set_rules('vip_ticket_price', 'VIP Ticket Price', 'required');
            $this->form_validation->set_rules('vvip_ticket_price', 'VVIP Ticket Price', 'required');
            
            $this->form_validation->set_rules('account_number', 'Account Number', 'required');
            $this->form_validation->set_rules('account_names', 'Account Names', 'required');

            if($this->form_validation->run() == FALSE){
                $this->session->set_flashdata('fields_missing', 'Sorry some fields are missing ...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{


                $user_id = $this->session->userdata('user_id');


                //  Upload Post image
                $pic = explode('.', $_FILES['userfile']['name']);
                $ext = end($pic);
                $config['upload_path'] = "./assets/img/events/";
                $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
                $config['max_size'] = "100000";
                $config['max_width'] = "100000";
                $config['max_height'] = "100000";
                $config['file_name'] = str_replace('-', '', date('Y-m-d').time().'EventPoster.').$ext;

                    $this->load->library('upload', $config);
                    if(!$this->upload->do_upload()){
                        $errors = array('error' => $this->upload->display_errors());
                        $poster = $event_image;
                    }else{
                        
                        $file = './assets/img/events/'.$event_image;
                        if(file_exists($file)){
                            unlink($file);
                        }
                        $data = array('upload_data' => $this->upload->data());
                        $poster = $config['file_name'];

                    }
                    $this->events_mdl->update_event_data('tbl_events', 'event_id', $event_id, $poster);
                    // Set Flash Message
                    $this->session->set_flashdata('data_uploaded', 'Event data have been uploaded Successfully...');
                    // $this->session->set_userdata('logged_in', TRUE);
                    redirect($_SERVER['HTTP_REFERER']);


            }
        
        
        }
        
    }