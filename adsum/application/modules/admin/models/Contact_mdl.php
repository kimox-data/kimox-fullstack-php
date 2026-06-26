<?php

      class Contact_mdl extends CI_Model{
            // constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
                // $this->load->model('database/admin_db');
            }
            
            // Get all contact data from here
            public function get_contact_data($table_name, $colum_name = FALSE, $value = FALSE)
            {
                if($colum_name === FALSE){
                    $query = $this->admin_db->get_data_nomally($table_name);
                    return $query;
                }else{
                    $query = $this->admin_db->get_data_nomally($table_name, $colum_name, $value);
                    return $query;
                }
            }

            // Single row table data
            public function single_row_table_data($table_name)
            {
                $this->db->select('*');
                $this->db->from($table_name);
                $query = $this->db->get();
                return $query->row_array();
            }

            // Update contact header to db
            public function update_contact_heaher($table_name, $image, $colum_name, $contact_header_id)
            {
                $data = array(
                    'contact_header_title' => $this->input->post('contact_header_title'),
                    'contact_header_main_header' => $this->input->post('contact_header_main_header'),
                    'contact_header_main_description' => $this->input->post('contact_header_main_description'),
                    'contact_header_form_title' => $this->input->post('contact_header_form_title'),
                    'contact_header_form_header' => $this->input->post('contact_header_form_header'),
                    'contact_header_form_description' => $this->input->post('contact_header_form_description'),
                    'contact_header_background_image' => $image,
                );
                // Send data to db modem
                $this->db->where($colum_name, $contact_header_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Update contact header to db
            public function update_contacts($table_name, $colum_name, $contact_id)
            {
                $data = array(
                    'addresses_title' => $this->input->post('addresses_title'),
                    'address_1' => $this->input->post('address_1'),
                    'address_2' => $this->input->post('address_2'),
                    'address_3' => $this->input->post('address_3'),
                    'address_4' => $this->input->post('address_4'),
                    'address_5' => $this->input->post('address_5'),
                    'phones_title' => $this->input->post('phones_title'),
                    'phone_1' => $this->input->post('phone_1'),
                    'phone_2' => $this->input->post('phone_2'),
                    'phone_3' => $this->input->post('phone_3'),
                    'phone_4' => $this->input->post('phone_4'),
                    'phone_5' => $this->input->post('phone_5'),
                    'phone_6' => $this->input->post('phone_6'),
                    'contact_emails_title' => $this->input->post('contact_emails_title'),
                    'email_1' => $this->input->post('email_1'),
                    'email_2' => $this->input->post('email_2'),
                    'email_3' => $this->input->post('email_3'),
                    'email_4' => $this->input->post('email_4'),
                    'email_5' => $this->input->post('email_5'),
                    'email_6' => $this->input->post('email_6'),
                    'contact_websites_title' => $this->input->post('contact_websites_title'),
                    'website_1' => $this->input->post('website_1'),
                    'website_2' => $this->input->post('website_2'),
                    'website_3' => $this->input->post('website_3'),
                    'website_4' => $this->input->post('website_4'),
                    'contact_social_accounts_title' => $this->input->post('contact_social_accounts_title'),
                    'facebook_url_1' => $this->input->post('facebook_url_1'),
                    'facebook_url_2' => $this->input->post('facebook_url_2'),
                    'twiiter_url_1' => $this->input->post('twiiter_url_1'),
                    'twiiter_url_2' => $this->input->post('twiiter_url_2'),
                    'instagram_url_1' => $this->input->post('instagram_url_1'),
                    'instagram_url_2' => $this->input->post('instagram_url_2'),
                    'youtube_url_1' => $this->input->post('youtube_url_1'),
                    'youtube_url_2' => $this->input->post('youtube_url_2'),
                    'linkedin_url_1' => $this->input->post('linkedin_url_1'),
                    'linkedin_url_2' => $this->input->post('linkedin_url_2'),
                    'whatsapp_number_1' => $this->input->post('whatsapp_number_1'),
                    'whatsapp_message' => $this->input->post('whatsapp_message'),

                );
                // Send data to db modem
                $this->db->where($colum_name, $contact_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Contact messages
            public function get_all_messages_nomaly($table_name, $colum_name = FALSE, $message_value = FALSE)
            {
                if($colum_name === FALSE){
                    $this->db->select('*');
                    $this->db->from($table_name);
                    $query = $this->db->get();
                    return $query->result();
                }else{
                    $this->db->select();
                    $this->db->from($table_name);
                    $this->db->where($colum_name, $message_value);
                    $query = $this->db->get();
                    return $query->row_array();
                }
            }

            // Mark message as read
            public function mark_message_as_read($table_name, $colum_name, $contact_message_id, $value)
            {
                $data = array(
                    'status' => 1
                );
                $this->db->where($colum_name, $contact_message_id);
                $this->db->update($table_name, $data);
                return true;
            }

            // Delete contact message
            public function delete_selected_contact_message($table_name, $colum_name, $contact_message_id)
            {
                $this->db->where($colum_name, $contact_message_id);
                $this->db->delete($table_name);
                return true;
            }

            // Delete all contact messages
            public function delete_all_contact_messages($table_name)
            {
                $this->db->empty_table($table_name);
                return true;
            }
      }