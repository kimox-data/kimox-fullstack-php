<?php

    class Tickets extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('tickets_mdl');
            // $this->load->model('database/events_db');
        }

        // Load main View
        public function index(){
            $data['title'] = "Welcome EventLink";
            $data['recent_events'] = $this->main_mdl->get_recent_events('tbl_events', 'event_id', 1);

            $this->load->view('templates/header', $data);
            $this->load->view('main', $data);
            $this->load->view('templates/footer', $data);
        }



        // Book Ticket
        public function book_ticket()
        {
            // Ensure user is logged in
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            // Validate form inputs
            $this->form_validation->set_rules('ticket_type', 'Ticket Type', 'required');
            $this->form_validation->set_rules('ticket_quantity', 'Ticket Quantity', 'required');
            $this->form_validation->set_rules('transaction_id', 'Transaction ID', 'required');

            if($this->form_validation->run() == FALSE){
                $this->session->set_flashdata('missing_fields', 'Make sure all fields are filled ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            // Load string helper for random_string()
            $this->load->helper('string');
            // Generate unique Ticket Code
            $ticket_code = 'TKT-' . time() . '-' . random_string('numeric', 4);

            $user_id = $this->session->userdata('user_id');
            $organizer_id = $this->input->post('organizer_id');
            $organizer = $this->tickets_mdl->get_organizer('tbl_users', 'user_id', $organizer_id);
            // ================= Upload Screenshot =================
            $config['upload_path']   = "./assets/img/tickets/transactions/";
            $config['allowed_types'] = "jpg|jpeg|gif|png|webp|pdf";
            $config['max_size']      = "100000"; // ~100MB
            $config['file_name']     = str_replace('-', '', date('Y-m-d').time().'EventLinkScreenshot');

            $this->load->library('upload', $config);

            if(!$this->upload->do_upload('userfile')){
                $this->session->set_flashdata('no_image', 'No image uploaded - you have to Upload one ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $upload_data   = $this->upload->data();
            $screenshot    = $upload_data['file_name'];
            $screenshot_path = $upload_data['full_path'];

            // ================= Email Configuration =================
            $email_key = "Code.Freelance@laravel.event"; // your real email password
            $email     = "event@kimox.net";

            $config = array(
                'protocol'     => 'smtp',
                'smtp_host'    => 'ssl://mail.kimox.net', // use SSL for port 465
                'smtp_port'    => 465,
                'smtp_user'    => $email,
                'smtp_pass'    => $email_key,
                'mailtype'     => 'html',
                'charset'      => 'utf-8',
                'newline'      => "\r\n",
                'wordwrap'     => TRUE
            );

            $this->email->initialize($config);
            $this->email->from($email, 'EVENTLINK');
            $this->email->to($organizer['user_email'].',hakimbuyondo@gmail.com');
            $this->email->subject('TICKED BOOKED');
            $this->email->message('
                <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; color: #333; }
                            p { line-height: 1.1; }
                        </style>
                    </head>
                    <body>
                        <p>Dear Valued User,</p>
                        <p>Thank you for booking with <strong>EventLink</strong>! 🎉</p>
                        <p>Your ticket has been successfully processed and sent to you.</p>
                        <p>Please make sure to carry your ticket (digital or printed) with you.</p>
                        <p>We appreciate you for choosing EventLink for your event experience.</p>
                        <p>Looking forward to seeing you at more exciting events!</p>
                        <br>
                        <p>Warm regards,</p>
                        <p><strong>The EventLink Team</strong></p>
                    </body>
                </html>
            ');

            // === Attach Screenshot (uploaded image) ===
            $this->email->attach($screenshot_path);

            // === Attach Generated Ticket PDF (if exists) ===
            $screen_short_path = FCPATH.'./assets/img/tickets/transactions/'.str_replace(' ', '_', $config['file_name'].$user_id).$ext;
            if(file_exists($screen_short_path)){
                $this->email->attach($screen_short_path);
            }

            // ================= Save Ticket to Database =================
            $this->tickets_mdl->book_ticket('tbl_tickets', $user_id, $ticket_code, $screenshot);
            $this->email->send();


            // Success message
            $this->session->set_flashdata('ticket_booked', 'Ticket booked successfully...');
            redirect($_SERVER['HTTP_REFERER']);
        }


        // Verify ticket
        public function use_ticket($code) {

            $ticket = $this->tickets_mdl->get_by_code('tbl_used_tickets', 'ticket_code', $code);
        
            if (!$ticket) {
                $this->session->set_flashdata('invalid_code', 'This code is invalid, please ...');

                // $this->load->view('templates/header', $data);
                $this->load->view('invalid');
                // $this->load->view('templates/footer', $data);
            }else{

            // Log out logged in
            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'On_door'){
                $this->session->set_flashdata('not_organizer', 'Only Admin / Organiser can approve this ticket ...');
                redirect('/');
            }

            $this->events_db->use_ticket('tbl_used_tickets', 'ticket_code', $code);
            $this->session->set_flashdata('correct_code', 'Ticket is Approved Attendee is allowed to enter the event ...');
            redirect('/');
        }
        }

        // Mark tickets as used
        // public function use_ticket($table_name, $column_name, $code){
        //     $this->events_db->use_ticket($table_name, $column_name, $code);
        //     return TRUE;
        // }


        public function scanner() {

            // Log out logged in
            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'On_door'){
                $this->session->set_flashdata('no_task', 'Only Admin / Organiser can perform this task ...');
                redirect('/');
            }

            $this->load->view('scanner');
        }
    
        public function submit() {

            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'On_door'){
                $this->session->set_flashdata('not_organizer', 'Only Admin / Organiser can perform this task ...');
                redirect('/');
            }
        
            $qrData = $this->input->post('qr_data');
            $tCode = substr($qrData, -19);

            if ($this->session->userdata('role') == 'On_door') {
                $staff = $this->tickets_mdl->check_event_staff('tbl_events', 'staff_id', $this->session->userdata('user_id'));
            
                if ($staff === 'ticket_unmatch') {
                    $data['title'] = 'Unmatch Ticket';
                    $data['description'] = 'Sorry, this ticket is not for this event.';
                    $data['color'] = 'danger';
                    $this->load->view('result', $data);

                } elseif ($staff === 'go_on') {
                    // ✅ Execute the code for 'go_on' case here
                    // Example:
                    $result = $this->tickets_mdl->check_ticket_validity('tbl_tickets', 'ticket_code', $tCode);
                    switch ($result) {
                        case 'not_found':
                            // Set flash message or return response
                            $data['title'] = 'Ticket not found';
                            $data['description'] = 'Ticket in not found on the list.';
                            $data['color'] = 'danger';
                            $this->load->view('result',  $data);
                            break;
                    
                        case 'ticket_expired':
                            $data['title'] = 'Ticket expired';
                            $data['description'] = 'This Ticket got expired.';
                            $data['color'] = 'danger';
                            $this->load->view('result',  $data);
                            break;
                    
                        case 'ticket_pending':
                            $data['title'] = 'Ticket is Pending';
                            $data['description'] = 'Ticket is pending. Not yet booked.';
                            $data['color'] = 'warning';
                            $this->load->view('result',  $data);
                            break;
                    
                        case 'ticket_booked':
                            $this->load->view('scanner', ['qr_data' => $qrData]);
                            break;
                    
                        case 'ticket_granted':
                            $data['title'] = 'Ticket is granted';
                            $data['description'] = 'Ticket is granted and still valid.';
                            $data['color'] = 'success';
                            $this->load->view('result',  $data);
                            break;
                    
                        default:
                            $data['title'] = 'Ticket unknown';
                            $data['description'] = 'This Ticket is unknown, or it might be expired.';
                            $data['color'] = 'danger';
                            $this->load->view('result',  $data);
                            break;
                    }
                }
            } else {
                // ✅ This runs if role is NOT 'On_door'
                // Put your alternative logic here
                
                $result = $this->tickets_mdl->check_ticket_validity('tbl_tickets', 'ticket_code', $tCode);
                switch ($result) {
                    case 'not_found':
                        // Set flash message or return response
                        $data['title'] = 'Ticket not found';
                        $data['description'] = 'Ticket in not found on the list.';
                        $data['color'] = 'danger';
                        $this->load->view('result',  $data);
                        break;
                
                    case 'ticket_expired':
                        $data['title'] = 'Ticket expired';
                        $data['description'] = 'This Ticket got expired.';
                        $data['color'] = 'danger';
                        $this->load->view('result',  $data);
                        break;
                
                    case 'ticket_pending':
                        $data['title'] = 'Ticket is Pending';
                        $data['description'] = 'Ticket is pending. Not yet booked.';
                        $data['color'] = 'warning';
                        $this->load->view('result',  $data);
                        break;
                
                    case 'ticket_booked':
                        $this->load->view('scanner', ['qr_data' => $qrData]);
                        break;
                
                    case 'ticket_granted':
                        $data['title'] = 'Ticket is granted';
                        $data['description'] = 'Ticket is granted and still valid.';
                        $data['color'] = 'success';
                        $this->load->view('result',  $data);
                        break;
                
                    default:
                        $data['title'] = 'Ticket unknown';
                        $data['description'] = 'This Ticket is unknown, or it might be expired.';
                        $data['color'] = 'danger';
                        $this->load->view('result',  $data);
                        break;
                }
            }
            

            // ❌ This line is wrong:
            // $this->load->view('scanner', $qrData); // This passes a string, not an array
        
            // ✅ Correct this line:
        }
        
    }