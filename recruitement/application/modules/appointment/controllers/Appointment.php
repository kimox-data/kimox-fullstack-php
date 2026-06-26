<?php

      class Appointment extends Rec{
            // Constructor
            public function __construct(){
                parent:: __construct();
            }

            // Set appointment
            public function book_appointment($redirect)
            {
                $data = array(
                    'full_name' => $this->input->post('full_name'),
                    'phone_number' => $this->input->post('phone_number'),
                    'email' => $this->input->post('email'),
                    'date' => $this->input->post('date'),
                    'time' => $this->input->post('time'),
                    'message' => $this->input->post('message'),
                );

                $this->set_appointment($data);
                redirect($redirect);
            }
      }