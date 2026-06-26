<?php

    class Projects extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('projects_mdl');
            $this->load->library('email');
        }

        // Load projects index
        public function index(){
            $data['title'] = "Projects";

            $data['home_data'] = $this->projects_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->projects_mdl->get_single_data('tbl_page_contacts');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['projects'] = $this->projects_mdl->get_projects_data('tbl_projects');
            $data['chatbot'] = $this->projects_mdl->get_chatbot_data('tbl_chatbot_data');
            $data['title'] = "My Professional Projects";

            $this->load->view('templates/header', $data);
            $this->load->view('projects', $data);
            $this->load->view('templates/footer', $data);
        }

        // Load projects view
        public function view($project_id){

            $data['home_data'] = $this->projects_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->projects_mdl->get_single_data('tbl_page_contacts');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['projects'] = $this->projects_mdl->get_projects_data('tbl_projects');
            $data['comments'] = $this->projects_mdl->get_comments('tbl_testimonials');

            $data['quote'] = $this->projects_mdl->get_quotes('tbl_quotes');
            $data['project'] = $this->projects_mdl->get_projects_data('tbl_projects', 'project_id', $project_id);
            $data['chatbot'] = $this->projects_mdl->get_chatbot_data('tbl_chatbot_data');
            $data['title'] = $data['project']['project_name'];

            $this->load->view('templates/header', $data);
            $this->load->view('view', $data);
            $this->load->view('templates/footer', $data);
        }

        // Drop A Commend here
        public function drop_comment(){
            $this->load->model('projects_mdl');

            $comment = $this->input->post('comment', TRUE);
            $client_name = $this->input->post('client_name', TRUE);
            $client_email = $this->input->post('email', TRUE);

            $reply = $this->projects_mdl->drop_comment('tbl_testimonials', $comment, $client_name, $client_email);

            if($reply == true){
                $email_key = "Code.Freelance@laravel.info";
                $email = "info@kimox.net";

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
                $this->email->to($email);
                $this->email->subject('COMMENT FROM PROJECTS');
                $this->email->message(
                    '<p>'.$comment.'</p>'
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

            }else{
                // die('NO DATA');
                redirect($_SERVER['HTTP_REFERER']);
            }

        }
    }