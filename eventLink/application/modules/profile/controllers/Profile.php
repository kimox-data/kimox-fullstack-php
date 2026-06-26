<?php

defined('BASEPATH') OR exit('No direct script access allowed');
    class Profile extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('profile_mdl');
            // $this->load->library('/application/third_party/dompdf/src/Dompdf.php');
            // $this->load->model('database/events_db');
        }

        // Load profile View
        public function my_tickets(){
            
            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            
            $data['title'] = "Welcome To EventLink";

            $user_id = $this->session->userdata('user_id');
            $data['tickets'] = $this->profile_mdl->get_my_tickets('tbl_tickets', 'user_id', $user_id);

            $this->load->view('templates/header', $data);
            $this->load->view('my_tickets', $data);
            $this->load->view('templates/footer', $data);
        }

        // Print ticket
        public function print_ticket($ticket_id){

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
            
            $data['title'] = "Welcome EventLink";

            $user_id = $this->session->userdata('user_id');
            $data['ticket'] = $this->profile_mdl->print_ticket($ticket_id);

            $this->load->view('templates/header', $data);
            $this->load->view('print_ticket', $data);
            $this->load->view('templates/footer', $data);
        }

        public function generate_image($ticket_id = 'TICKET123') {
            // include('image.php');
        }


        // use Dompdf\Dompdf;

        public function print_my_ticket($ticket_id, $event_id) {

            if(!$this->session->userdata('logged_in')){
                $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
                redirect($_SERVER['HTTP_REFERER']);
            }


            // Load string helper for random_string()
            $this->load->helper('string');
            // Generate a unique Ticket Code
            $ticket_code = 'TKT-' . time() . '-' . random_string('numeric', 4);

            $this->profile_mdl->update_charges('tbl_admin_charges', $event_id);
            $ticket_state = $this->profile_mdl->update_tickets('tbl_tickets', 'ticket_id', $ticket_code, $ticket_id);

            if($ticket_state === TRUE){

            $user_id = $this->session->userdata('user_id');
            $data['ticket'] = $this->profile_mdl->download_ticket($ticket_id);

            



                        // Load the PHP QR Code library // Generate QR Code
                        require_once APPPATH . 'libraries/phpqrcode.php';
        
                        // $text = $data['ticket']['ticket_code']; // TICKET CODE

                        $code = $data['ticket']['ticket_code'];
                        $text = base_url('tickets/use_ticket/' . $code);

                        $filename = strtolower(str_replace(' ', '_', $data['ticket']['username'])) . '.png';
                    
                        // Set the path to save the QR Code
                        $savePath = FCPATH . 'assets/img/tickets/qr/' . $filename;
                    
                        // Generate and save the QR code
                        QRcode::png($text, $savePath, QR_ECLEVEL_H, 5);
                    
                        // Check if file was created
                        // if (file_exists($savePath)) {
                        //     echo 'QR Code saved successfully: <img src="' . base_url('assets/img/tickets/qr/' . $filename) . '" />';
                        // } else {
                        //     echo 'Failed to save QR Code.';
                        // }



            

            // if (empty($ticket)) {
            //     show_error('Ticket not found or invalid ID');
            //     return;
            // }
            // $data['ticket'] = $ticket;
            
            // Load Dompdf
            require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true); // important!
            $dompdf = new \Dompdf\Dompdf($options);

            $full_path = FCPATH . 'assets/img/tickets/qr/' . $filename;
            $type = pathinfo($full_path, PATHINFO_EXTENSION);
            $d = file_get_contents($full_path);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($d);
            
            $qr_img_tag = '<img src="' . $base64 . '" width="80">';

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
                                        <th colspan="3">TICKET DETAILS</th>
                                        <th colspan="1">'.$qr_img_tag.'</th>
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
            // $dompdf->stream("ticket.pdf", array("Attachment" => false));

            // Output to browser (for testing)
            // $dompdf->stream(str_replace(' ', '_',$data['ticket']['username'].'_'.$this->session->userdata('user_id')) . ".pdf", array("Attachment" => false));

            // To save locally (optional)
            file_put_contents(FCPATH . 'assets/img/tickets/tickets/' . str_replace(' ', '_',$data['ticket']['username'].'_'.$this->session->userdata('user_id')) . '.pdf', $dompdf->output());

            $email_key = "Code.Freelance@laravel.event";
            $email = "event@kimox.net";

                // Prepare to send email for approval
                $config = array(
                    'protocol'     => 'smtp',
                    'smtp_host'    => 'ssl://mail.kimox.net', // use SSL for port 465
                    'smtp_port'    => 465,
                    'smtp_user'    => $email,     // example: event@kimox.net
                    'smtp_pass'    => $email_key, // your email password
                    'mailtype'     => 'html',
                    'charset'      => 'utf-8',
                    'newline'      => "\r\n",
                    'wordwrap'     => TRUE
                );
        
                $this->email->initialize($config);
                $this->email->from($email, 'EVENT TICKET DOWNLOADED');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($data['ticket']['user_email']. ',hakimbuyondo@gmail.com');
                $this->email->subject('EVENT TICKET DOWNLOADED');
                $this->email->message('
                                    <html>
                                        <head>
                                            <style>
                                                body { font-family: Arial, sans-serif; color: #333; }
                                                p { line-height: 1.6; }
                                            </style>
                                        </head>
                                        <body>
                                            <p>Dear Valued User,</p>
                                            <p>Thank you for booking with <strong>EventLink</strong>! 🎉</p>
                                            <p>Your ticket has been successfully processed and sent to you.</p>
                                            <p>You can now attend the event at your convenience. Please make sure to carry your ticket (digital or printed) with you.</p>
                                            <p>We appreciate you for choosing EventLink for your event experience.</p>
                                            <p>Looking forward to seeing you at more exciting events!</p>
                                            <br>
                                            <p>Warm regards,</p>
                                            <p><strong>The EventLink Team</strong></p>
                                        </body>
                                    </html>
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