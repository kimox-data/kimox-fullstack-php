<?php

defined('BASEPATH') OR exit('No direct script access allowed');
    class Admin extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('admin_mdl');
            // $this->load->library('/application/third_party/dompdf/src/Dompdf.php');
            // $this->load->model('database/events_db');
        }

        // Load dashboard
        public function index(){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            
            $data['title'] = "DASHBOARD";
            $user_id = $this->session->userdata('user_id');

            // if($this->session->userdata('role' == 'Admin')){
                $data['count_events'] = $this->admin_mdl->count_all_data('tbl_events');
                $data['count_users'] = $this->admin_mdl->count_all_data('tbl_users');
                $data['count_event_categories'] = $this->admin_mdl->count_all_data('tbl_categories');
                $data['count_public_subscriptions'] = $this->admin_mdl->count_all_data('tbl_public_subscription');
                $data['all_events'] = $this->admin_mdl->all_events('tbl_events');
                $data['all_users'] = $this->admin_mdl->all_events('tbl_users');
                $data['all_categories'] = $this->admin_mdl->all_events('tbl_categories');
                $data['public_subscriptions'] = $this->admin_mdl->all_events('tbl_public_subscription');
            // }
            // if($this->session->userdata('role' == 'Organizer')){
                $data['count_organizer_events'] = $this->admin_mdl->count_organizer_data('tbl_events', 'organizer_id', $user_id);
                $data['amounts'] = $this->admin_mdl->get_total_tickets('tbl_events', 'organizer_id', $user_id);
                // $data['count_soled_tickets'] = $this->admin_mdl->count_soled_tickets('tbl_tickets', 'organizer_id', $user_id);
            // }

            

            $this->load->view('templates/header', $data);
            $this->load->view('dashboard', $data);
            $this->load->view('templates/footer', $data);
        }

        // Add Category
        public function add_category(){

            if($this->session->userdata('role') !== 'Admin'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->add_category('tbl_categories');
            $this->session->set_flashdata('category_added', 'Category added successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Add Category
        public function set_ticket_charges(){

            if($this->session->userdata('role') !== 'Admin'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->set_ticket_charges('tbl_ticket_charges');
            $this->session->set_flashdata('charges_updated', 'Ticket Charges have been updated successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete Category
        public function delete_category($category_id){

            if($this->session->userdata('role') !== 'Admin'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->delete_category('tbl_categories', 'category_id', $category_id);
            $this->session->set_flashdata('category_deleted', 'Category Deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete Subscription
        public function delete_subscription($id){

            if($this->session->userdata('role') !== 'Admin'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->delete_subscription('tbl_public_subscription', 'public_sub_id', $id);
            $this->session->set_flashdata('sub_deleted', 'Subscription record Deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Activate Event
        public function activate_event($event_id){

            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'Organizer'){
                $this->session->set_flashdata('organizer_and_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->activate_event('tbl_events', 'event_id', $event_id);
            $this->session->set_flashdata('event_activated', 'Event Activated successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Load profile View
        public function change_role($role, $user_id){

            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'Organizer'){
                $this->session->set_flashdata('organizer_and_admin', 'You\'re not permited to perfom this action ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            $this->admin_mdl->change_role('tbl_users', 'role', 'user_id', $role, $user_id);
            $this->session->set_flashdata('role_changed', 'User Role changed successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete User
        public function delete_user($user_id){

            if($this->session->userdata('role') !== 'Admin'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect('/');
            }
            $this->admin_mdl->delete_user('tbl_users', 'user_id', $user_id);
            $this->session->set_flashdata('user_deleted', 'User Deleted successfully ...');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete User
        public function delete_event($event_id, $img){

            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'Organizer'){
                // die('Not Admin');
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect('/');
            }else{
                // die('Admin');
                $file = './assets/img/events/'.$img;
                if(file_exists($file)){
                    unlink($file);
                }
                $this->admin_mdl->delete_event('tbl_events', 'event_id', $event_id);
                $this->session->set_flashdata('event_deleted', 'User Deleted successfully ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

        }

        // Add entrence staff
        public function add_entrence_staff(){

            if($this->session->userdata('role') !== 'Admin' and $this->session->userdata('role') !== 'Organizer'){
                $this->session->set_flashdata('for_admin', 'You\'re not permited to perfom this action ...');
                redirect('/');
            }

            $organizer_id = $this->session->userdata('user_id');
            $result = $this->admin_mdl->add_entrence_staff('tbl_events', $organizer_id);
            if($result == FALSE){
                $this->session->set_flashdata('staff_unknown', 'We could not find any record for this user, user might not be on the list ...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                $this->session->set_flashdata('staff_added', 'Entrence staff added successfully ...');
                redirect($_SERVER['HTTP_REFERER']);
            }

        }



        // Load profile View
        public function tickets(){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            
            $data['title'] = "All Tickets";

            $user_id = $this->session->userdata('user_id');
            $data['tickets'] = $this->admin_mdl->get_tickets('tbl_tickets');

            $this->load->view('templates/header', $data);
            $this->load->view('tickets', $data);
            $this->load->view('templates/footer', $data);
        }

        // Grant ticket
        public function grant_ticket_record(){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            $user_id = $this->input->post('user_id');
            $ticket_id = $this->input->post('ticket_id');
            $user = $this->admin_mdl->get_user('tbl_users', 'user_id', $user_id);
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
            $this->email->to($user['user_email'].',hakimbuyondo@gmail.com');
            $this->email->subject('TICKET\'S APPROVED');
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
                        <p>We are pleased to inform you that your ticket has been <strong>approved</strong> ✅ and is now available for download.</p>
                        <p>You can easily access your ticket from your account or email. Please remember to carry it (digital or printed) with you for verification at the entrance.</p>
                        <p>Thank you for choosing <strong>EventLink</strong> for your event experience 🎉. We can’t wait to see you at the event!</p>
                        <br>
                        <p>Warm regards,</p>
                        <p><strong>The EventLink Team</strong></p>
                    </body>
                </html>
            ');
            $this->email->send();

            $this->admin_mdl->grant_ticket_record('tbl_tickets', 'ticket_id', $ticket_id);
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Cancel ticket
        public function cancel_ticket_record($ticket_id){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            $this->admin_mdl->grant_ticket_record('tbl_tickets', 'ticket_id', $ticket_id);
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Mark as used
        public function used_ticket_record($ticket_id){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            $this->admin_mdl->grant_ticket_record('tbl_tickets', 'ticket_id', $ticket_id);
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Delete ticket
        public function delete_ticket_record($ticket_id){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }
            $this->admin_mdl->delete_ticket_record('tbl_tickets', 'ticket_id', $ticket_id);
            redirect($_SERVER['HTTP_REFERER']);
        }

        public function generate_image($ticket_id = 'TICKET123') {
            // include('image.php');
        }


        // use Dompdf\Dompdf;

        public function print_my_ticket($ticket_id) {

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect('/');
            }


            $ticket_state = $this->profile_mdl->update_tickets('tbl_tickets', 'ticket_id', $ticket_id);

            if($ticket_state === TRUE){

            $user_id = $this->session->userdata('user_id');
            $data['ticket'] = $this->profile_mdl->download_ticket($ticket_id);

            // if (empty($ticket)) {
            //     show_error('Ticket not found or invalid ID');
            //     return;
            // }
            // $data['ticket'] = $ticket;
            
            // Load Dompdf
            require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');
            $dompdf = new \Dompdf\Dompdf();

            // Your HTML content
            $html = '
            <html>
                <head>
                <style>
                    .ticket-table {
                        width: 100%;
                        border-collapse: collapse;
                        font-family: Arial, sans-serif;
                        margin-bottom: 20px;
                    }
                    .ticket-table th, .ticket-table td {
                        padding: 10px 14px;
                        font-size: 14px;
                        border: 1px solid #ccc;
                    }
                    .ticket-table th {
                        background-color: #9c4b19;
                        color: #ffffff;
                        text-align: left;
                    }
                    .ticket-table td {
                        background-color: #f9f9f9;
                        color: #333333;
                    }
                    .ticket-table .title-row th {
                        background-color: #1d3742;
                        color: #ffffff;
                        font-size: 16px;
                        text-align: center;
                        border: none;
                    }
                    .content-color {
                        color: red;
                        font-weight: bold;
                    }

                </style>
                </head>
                <body>
                    <div class="ticket">
                        <div class="info">
                        <div class="card">
                            <table class="ticket-table">
                                <thead>
                                    <tr class="title-row">
                                        <th colspan="4">TICKET DETAILS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th colspan="">FULL NAME:</th>
                                        <td colspan="2" class="content-color">'.strtoupper($this->session->userdata('full_name')).'</td>
                                        <th  style="background-color: #1d7841; color: #ffffff;"><center>'.strtoupper($this->session->userdata('role')).'</center></th>
                                    </tr>
                                    <tr>
                                        <th colspan="">EVENT TITLE:</th>
                                        <td colspan="3" class="content-color">'.strtoupper($data['ticket']['event_title']).'</td>
                                    </tr>
                                    <tr>
                                        <th>START DATE:</th>
                                        <td class="content-color">'.$data['ticket']['event_start_date'].'</td>
                                        <th>START TIME:</th>
                                        <td class="content-color"><center>'.$data['ticket']['event_start_time'].'</center></td>
                                    </tr>
                                    <tr>
                                        <th>END DATE:</th>
                                        <td class="content-color">'.$data['ticket']['event_end_date'].'</td>
                                        <th>END TIME:</th>
                                        <td class="content-color"><center>'.$data['ticket']['event_end_time'].'</center></td>
                                    </tr>
                                    <tr>
                                        <th>VENUE:</th>
                                        <td colspan="3" class="content-color">'.strtoupper($data['ticket']['event_location']).'</td>
                                    </tr>
                                    <tr>
                                        <th>TICKET CODE:</th>
                                        <td style="background-color: #1d7841; color: #ffffff;"><center>'.strtoupper($data['ticket']['ticket_code']).'</center></td>
                                        <th>TICKET TYPE:</th>
                                        <td style="background-color: #1d7841; color: #ffffff;"><center>'.strtoupper($data['ticket']['ticket_type']).'</center></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="background-color: #1d3742; color: #ffffff;"><center> <small>-- Reach EventLink at: event@kimox.net or Call: +256 788 015 374 --</small></center></td>
                                        <td style="background-color: #1d7841; color: #ffffff;"><center>'.strtoupper($data['ticket']['status']).'</center></td>
                                    </tr>
                                </tbody>
                            </table>
                    </div> 
                        </div>
                    </div>
                </body>
            </html>';

            
            // echo $html;
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A5', 'landscape'); // A5 for a ticket feel
            $dompdf->render();

            // Output to browser (for testing)
            // $dompdf->stream(str_replace(' ', '_',$data['ticket']['username'].'_'.$this->session->userdata('user_id')) . ".pdf", array("Attachment" => false));

            // To save locally (optional)
            file_put_contents(FCPATH . 'assets/img/tickets/tickets/' . str_replace(' ', '_',$data['ticket']['username'].'_'.$this->session->userdata('user_id')) . '.pdf', $dompdf->output());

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
                $this->email->from($email, 'EVENT TICKET PRINTED');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to('hakimbuyondo@gmail.com');
                $this->email->subject('EVENT TICKET PRINTED');
                $this->email->message('
                            <p>Dear User,</p>

                            <p>Your Ticket has been sent, and you can go</p>
                            <p>and attend the event: anytime you want:</p>
                            <p>Thank you for Using EventLink:</p>
                        ');
                // === Attach file ===
                $this->email->attach('assets/img/tickets/tickets/'.str_replace(' ', '_',$data['ticket']['username'].'_'.$this->session->userdata('user_id')) . '.pdf');
                $this->email->send();
                $this->session->set_flashdata('ticket_sent', 'Your Ticket was sent to your Email: ...');
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                $this->session->set_flashdata('no_ticket_sent', 'Oop, Looks like you have no more tickets left: ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        
        
    }