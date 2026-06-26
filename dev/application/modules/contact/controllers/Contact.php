<?php

    class Contact extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('contact_mdl');
            $this->load->library('email');
        }

        // Load contact index
        public function index(){
            $data['title'] = "Contact";

            $data['home_data'] = $this->contact_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->contact_mdl->get_single_data('tbl_page_contacts');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['chatbot'] = $this->contact_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('templates/header', $data);
            $this->load->view('contact', $data);
            $this->load->view('templates/footer', $data);
        }

        // Send message here
        public function send_message(){
            // $data['message_id'] = $this->contact_mdl->send_message('tbl_contact_messages');
            $name = $this->input->post('name');
            $phone = $this->input->post('phone');
            $client_email = $this->input->post('email');
            $message = $this->input->post('message');

            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('phone', 'Phone', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('message', 'Message', 'required');
            
            $get_annswer = $this->input->post('answer');
            $answer = 8;

            if($get_annswer != $answer){
                redirect('contact');
            }else{

                $data['message_id'] = $this->contact_mdl->send_message('tbl_contact_messages');

                $email_key = "Code.Freelance@laravel.info";
                $email = "info@kimox.net";
                $contact = 'contact@kimox.net';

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
                $this->email->from($client_email);
                // $this->email->to('hakimbuyondo@gmail.com');
                $this->email->to($contact);
                $this->email->subject('MESSAGE FROM KIMO-X CONTACT');
                $this->email->message(
                    '<h4>'.$name.'</h4>'.
                    '<p>'.$message.'</p>'.
                    '<h4>'.$phone.'</h4>'
                );
                // $this->email->message('
                //                     <html>
                //                         <body>
                //                             <p>Hello,</p>
                //                             <p>Thank you for subscribing to <strong>EventLink</strong> – we\'re excited to have you on board! 🎊</p>
                //                             <p>From now on, you’ll be among the first to receive updates about <strong>new and exciting events</strong> posted on our platform.</p>
                //                             <p>Whether it\'s concerts, conferences, exhibitions, or exclusive VIP meetups — we’ve got something for everyone.</p>
                //                             <p>🔔 <strong>Stay tuned – your next unforgettable experience might just be one email away!</strong></p>
                                
                //                             <p><strong>Don’t forget!</strong></p>
                //                             <p>EventLink is more than just events – we also offer:</p>
                //                             <ul>
                //                                 <li>✅ Easy Event Creation</li>
                //                                 <li>✅ Smart Ticketing System (Standard, VIP, VVIP)</li>
                //                                 <li>✅ Secure Ticket Distribution</li>
                //                                 <li>✅ Email Notifications & QR Check-in</li>
                //                             </ul>
                                
                //                             <p>If you\'re planning an event, let us help you make it simple and professional.</p>
                                
                //                             <p>📧 Need help? Reach us at our <a href="mailto:event@kimox.net">Email</a><br>
                //                             🌐 Visit us: <a href="https://event.kimox.net"> website </a></p>
                                
                //                             <p>Thanks again, and welcome to the <strong>EventLink community</strong>! 🎟️</p>
                //                             <p><strong>Let’s create and celebrate, together.</strong></p>
                                
                //                             <br>
                //                             <p>Warm regards,<br><strong>The EventLink Team</strong></p>
                //                         </body>
                //                     </html>
                //                 ');
                // === Attach file ===
                $this->email->send();
                redirect($_SERVER['HTTP_REFERER']);

            }
        }

        public function get_quote()
        {
            // XSS-safe inputs
            $name         = $this->input->post('name', TRUE);
            $phone        = $this->input->post('phone', TRUE);
            $client_email = $this->input->post('email', TRUE);
            $subject      = $this->input->post('subject', TRUE);
            $message      = $this->input->post('message', TRUE);
            $get_answer   = $this->input->post('answer', TRUE);
        
            // Validation rules
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('phone', 'Phone', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('message', 'Message', 'required');
        
            if ($this->form_validation->run() === FALSE) {
                redirect($_SERVER['HTTP_REFERER']);
            }
        
            // Simple captcha check
            if ($get_answer != 8) {
                redirect($_SERVER['HTTP_REFERER']);
            }
        
            // Save message
            $data['message_id'] = $this->contact_mdl->get_quote('tbl_quick_contact');
        
            // Email credentials
            $email_key = "Code.Freelance@laravel.info";
            $from_email = "info@kimox.net";
            $contact    = "contact@kimox.net";
        
            $config = [
                'protocol'  => 'smtp',
                'smtp_host' => 'ssl://mail.kimox.net',
                'smtp_port' => 465,
                'smtp_user' => $from_email,
                'smtp_pass' => $email_key,
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'newline'   => "\r\n"
            ];
        
            /* ================= ADMIN EMAIL ================= */
            $this->email->initialize($config);
            $this->email->from($from_email, 'KimoX Website');
            $this->email->reply_to($client_email);
            $this->email->to($contact);
            $this->email->subject($subject);
            $this->email->message("
                <h4>$name</h4>
                <p>$message</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Email:</strong> $client_email</p>
            ");
        
            if ($this->email->send()) {
        
                /* ================= CLIENT AUTO-REPLY ================= */
                $this->email->initialize($config);
                $this->email->from($from_email, 'KimoX Team');
                $this->email->to($client_email);
                $this->email->subject('We received your request – KimoX');
                $this->email->message("
                    <html>
                        <body>
                            <p>Hello <strong>$name</strong>,</p>
        
                            <p>Thank you for contacting <strong>KimoX</strong>. We’ve received your request and our team is reviewing it.</p>
        
                            <ul>
                                <li><strong>Service:</strong> $subject</li>
                                <li><strong>Phone:</strong> $phone</li>
                                <li><strong>Email:</strong> $client_email</li>
                                <li><strong>Message:</strong><br>$message</li>
                            </ul>
        
                            <p>We’ll get back to you shortly with the relevant details.</p>
        
                            <p>
                                Email: <a href='mailto:$contact'>$contact</a><br>
                                Website: <a href='".base_url()."'> KimoX </a>
                            </p>
        
                            <p>Kind regards,<br><strong>KimoX Team</strong></p>
                        </body>
                    </html>
                ");
        
                $this->email->send();
            }
        
            redirect($_SERVER['HTTP_REFERER']);
        }
        


    }