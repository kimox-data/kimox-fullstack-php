<?php

defined('BASEPATH') OR exit('No direct script access allowed');
    class Subscription extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('subscription_mdl');
            // $this->load->library('/application/third_party/dompdf/src/Dompdf.php');
            // $this->load->model('database/events_db');
        }

        // Save subscribed emails
        public function subscribe() {

            // if(!$this->session->userdata('logged_in')){
            //     $this->session->set_flashdata('not_logged_in', 'You\'re not logged in ...');
            //     redirect($_SERVER['HTTP_REFERER']);
            // }

            $subscription_email = $this->input->post('email');

            $this->subscription_mdl->subscribe('tbl_public_subscription', $subscription_email);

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
                $this->email->from($email, 'YOU HAVE SUBSCRIBED TO EVENTLINK');
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($subscription_email);
                $this->email->subject('YOU HAVE SUBSCRIBED TO EVENTLINK');
                $this->email->message('
                                    <html>
                                        <body>
                                            <p>Hello,</p>
                                            <p>Thank you for subscribing to <strong>EventLink</strong> – we\'re excited to have you on board! 🎊</p>
                                            <p>From now on, you’ll be among the first to receive updates about <strong>new and exciting events</strong> posted on our platform.</p>
                                            <p>Whether it\'s concerts, conferences, exhibitions, or exclusive VIP meetups — we’ve got something for everyone.</p>
                                            <p>🔔 <strong>Stay tuned – your next unforgettable experience might just be one email away!</strong></p>
                                
                                            <p><strong>Don’t forget!</strong></p>
                                            <p>EventLink is more than just events – we also offer:</p>
                                            <ul>
                                                <li>✅ Easy Event Creation</li>
                                                <li>✅ Smart Ticketing System (Standard, VIP, VVIP)</li>
                                                <li>✅ Secure Ticket Distribution</li>
                                                <li>✅ Email Notifications & QR Check-in</li>
                                            </ul>
                                
                                            <p>If you\'re planning an event, let us help you make it simple and professional.</p>
                                
                                            <p>📧 Need help? Reach us at our <a href="mailto:event@kimox.net">Email</a><br>
                                            🌐 Visit us: <a href="https://event.kimox.net"> website </a></p>
                                
                                            <p>Thanks again, and welcome to the <strong>EventLink community</strong>! 🎟️</p>
                                            <p><strong>Let’s create and celebrate, together.</strong></p>
                                
                                            <br>
                                            <p>Warm regards,<br><strong>The EventLink Team</strong></p>
                                        </body>
                                    </html>
                                ');
                // === Attach file ===
                $this->email->send();
                
                $this->session->set_flashdata('subscribes', 'Subscription email was sent to EventLink Team: ...');
                redirect($_SERVER['HTTP_REFERER']);
            }
        
        
    }