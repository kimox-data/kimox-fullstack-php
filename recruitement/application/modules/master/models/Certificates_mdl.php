<?php

      class Certificates_mdl extends CI_Model{
            // Constructor
            public function __constructor(){
                parent:: __constructor();
                $this->load->database();
            }

            // Get all certificates data from here
            public function get_main_certificates_data($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');

                if($column_name === FALSE){
                    $this->db->join('tbl_master_recruites', 'tbl_master_recruites.rec_id = tbl_master_certificates.rec_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $this->db->join('tbl_master_recruites', 'tbl_master_recruites.rec_id = tbl_master_certificates.rec_id');
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Get all data from other tables
            public function get_certificate_other_tables($table_name, $column_name = FALSE, $caller_value = FALSE){
                $this->load->model('db/db_connector');

                if($column_name === FALSE){
                    if($table_name === "tbl_master_jobs"){
                        $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                        $query = $this->db_connector->get_swift_data_nomally($table_name);
                        return $query;
                    }
                    $query = $this->db_connector->get_swift_data_nomally($table_name);
                    return $query;
                }
                    $query = $this->db_connector->get_swift_data_nomally($table_name, $column_name, $caller_value);
                    return $query;
            }

            // Joining Jobs and Our Countries
            public function join_jobs_and_our_coutries($table_name){
                $this->load->model('db/db_connector');
                $this->db->join('tbl_master_our_countries', 'tbl_master_our_countries.our_country_id = tbl_master_jobs.our_country_id');
                $this->db->join('tbl_master_companies', 'tbl_master_companies.company_id = tbl_master_jobs.company_id');
                $query = $this->db_connector->get_swift_data_nomally($table_name);
                return $query; 
            }

            // Get CV Data only from here
            public function get_cv_data_only($table_name){
                $this->load->model('db/db_connector');
                $query = $this->db_connector->get_cv_data_only($table_name, 1);
                return $query;
            }

            // Import Certificate
            public function import_certificate($table_name, $certificate){
                $this->load->model('db/db_connector');
                    $data = array(
                        'certificate_title' => $certificate,
                        'rec_id' => $this->input->post('rec_id'),
                    );
                    $this->db_connector->addDataNomally($table_name, $data);
                    return true;
            }

            // Update Certificate
            public function update_certificate($table_name, $certificate){
                $this->load->model('db/db_connector');
                    $column_name =  $this->input->post('column_name');
                    $caller_value = $this->input->post('caller_value');
                    $data = array(
                        'certificate_title' => $certificate,
                    );
                    $this->db_connector->update_data_nomally($table_name, $column_name, $caller_value, $data);
                    return true;
            }

            // Delete Certificate from here
            public function delete_certificate($table_name, $certificate_id){
                $this->load->model('db/db_connector');
                $column_name = "certificate_id";
                $this->db_connector->deleteDataNomallyWithID($table_name, $column_name, $certificate_id);
                return true;
            }

            // Generate Certificate from here
            public function generate_certificate($info, $skills, $exp, $edu, $lang, $ref, $respons, $proj, $certificate){
                $this->load->model('db/db_connector');

                $info_data = array(
                    'name' => $this->input->post('name'),
                    'image' => $certificate,
                    'gender' => $this->input->post('gender'),
                    'date_of_birth' => $this->input->post('date_of_birth'),
                    'nationality' => $this->input->post('nationality'),
                    'passport_number' => $this->input->post('passport_number'),
                    'mobile' => $this->input->post('mobile'),
                    'email' => $this->input->post('email'),
                    'career_objective' => $this->input->post('career_objective'),
                ); // Personal Info content
                $skills_data = array(
                    'skill_1_title' => $this->input->post('skill_1_title'),
                    'skill_2_title' => $this->input->post('skill_2_title'),
                    'skill_3_title' => $this->input->post('skill_3_title'),
                    'skill_4_title' => $this->input->post('skill_4_title'),
                    'skill_5_title' => $this->input->post('skill_5_title'),
                    'skill_6_title' => $this->input->post('skill_6_title'),
                    'skill_7_title' => $this->input->post('skill_7_title'),
                    'skill_1_description' => $this->input->post('skill_1_description'),
                    'skill_2_description' => $this->input->post('skill_2_description'),
                    'skill_3_description' => $this->input->post('skill_3_description'),
                    'skill_4_description' => $this->input->post('skill_4_description'),
                    'skill_5_description' => $this->input->post('skill_5_description'),
                    'skill_6_description' => $this->input->post('skill_6_description'),
                    'skill_7_description' => $this->input->post('skill_7_description'),
                ); // Skills Content
                $exp_data = array(
                    'experience_1_title' => $this->input->post('experience_1_title'),
                    'experience_2_title' => $this->input->post('experience_2_title'),
                    'experience_3_title' => $this->input->post('experience_3_title'),
                    'experience_4_title' => $this->input->post('experience_4_title'),
                    'experience_5_title' => $this->input->post('experience_5_title'),
                    'experience_6_title' => $this->input->post('experience_6_title'),
                    'experience_7_title' => $this->input->post('experience_7_title'),
                    'experience_1_date_from' => $this->input->post('experience_1_date_from'),
                    'experience_2_date_from' => $this->input->post('experience_2_date_from'),
                    'experience_3_date_from' => $this->input->post('experience_3_date_from'),
                    'experience_4_date_from' => $this->input->post('experience_4_date_from'),
                    'experience_5_date_from' => $this->input->post('experience_5_date_from'),
                    'experience_6_date_from' => $this->input->post('experience_6_date_from'),
                    'experience_7_date_from' => $this->input->post('experience_7_date_from'),
                    'experience_1_date_to' => $this->input->post('experience_1_date_to'),
                    'experience_2_date_to' => $this->input->post('experience_2_date_to'),
                    'experience_3_date_to' => $this->input->post('experience_3_date_to'),
                    'experience_4_date_to' => $this->input->post('experience_4_date_to'),
                    'experience_5_date_to' => $this->input->post('experience_5_date_to'),
                    'experience_6_date_to' => $this->input->post('experience_6_date_to'),
                    'experience_7_date_to' => $this->input->post('experience_7_date_to'),
                    'experience_1_description' => $this->input->post('experience_1_description'),
                    'experience_2_description' => $this->input->post('experience_2_description'),
                    'experience_3_description' => $this->input->post('experience_3_description'),
                    'experience_4_description' => $this->input->post('experience_4_description'),
                    'experience_5_description' => $this->input->post('experience_5_description'),
                    'experience_6_description' => $this->input->post('experience_6_description'),
                    'experience_7_description' => $this->input->post('experience_6_description'),
                ); // Experience Content
                $edu_data = array(
                    'primary_school_name' => $this->input->post('primary_school_name'),
                    'primary_date_from' => $this->input->post('primary_date_from'),
                    'primary_date_to' => $this->input->post('primary_date_to'),
                    'secondary_school_name' => $this->input->post('secondary_school_name'),
                    'secondary_date_from' => $this->input->post('secondary_date_from'),
                    'secondary_date_to' => $this->input->post('secondary_date_to'),
                    'certification_title' => $this->input->post('certification_title'),
                    'certification_date' => $this->input->post('certification_date'),                
                ); // Education Content
                $lang_data = array(
                    'first_language' => $this->input->post('first_language'),                
                    'second_language' => $this->input->post('second_language'),                
                ); // Languages Content
                $ref_data = array(
                    'reference_1_company' => $this->input->post('reference_1_company'),                
                    'reference_2_company' => $this->input->post('reference_2_company'),                
                    'reference_3_company' => $this->input->post('reference_3_company'),                
                    'reference_4_company' => $this->input->post('reference_4_company'),                
                    'reference_5_company' => $this->input->post('reference_5_company'),                
                    'reference_6_company' => $this->input->post('reference_6_company'),                
                    'reference_7_company' => $this->input->post('reference_7_company'),                
                    'reference_1_admin' => $this->input->post('reference_1_admin'),                
                    'reference_2_admin' => $this->input->post('reference_2_admin'),                
                    'reference_3_admin' => $this->input->post('reference_3_admin'),                
                    'reference_4_admin' => $this->input->post('reference_4_admin'),                
                    'reference_5_admin' => $this->input->post('reference_5_admin'),                
                    'reference_6_admin' => $this->input->post('reference_6_admin'),                
                    'reference_7_admin' => $this->input->post('reference_7_admin'),                
                    'reference_1_contacts' => $this->input->post('reference_1_contacts'),                
                    'reference_2_contacts' => $this->input->post('reference_2_contacts'),                
                    'reference_3_contacts' => $this->input->post('reference_3_contacts'),                
                    'reference_4_contacts' => $this->input->post('reference_4_contacts'),                
                    'reference_5_contacts' => $this->input->post('reference_5_contacts'),                
                    'reference_6_contacts' => $this->input->post('reference_6_contacts'),                
                    'reference_7_contacts' => $this->input->post('reference_7_contacts'),                
                ); // Reference Content
                $respons_data = array(               
                    'responsibility_title_1' => $this->input->post('responsibility_title_1'),                
                    'responsibility_title_2' => $this->input->post('responsibility_title_2'),                
                    'responsibility_title_3' => $this->input->post('responsibility_title_3'),                
                    'responsibility_title_4' => $this->input->post('responsibility_title_4'),                
                    'responsibility_title_5' => $this->input->post('responsibility_title_5'),                
                    'responsibility_title_6' => $this->input->post('responsibility_title_6'),                
                    'responsibility_title_7' => $this->input->post('responsibility_title_7'),                
                    'responsibility_description_1' => $this->input->post('responsibility_description_1'),                
                    'responsibility_description_2' => $this->input->post('responsibility_description_2'),                
                    'responsibility_description_3' => $this->input->post('responsibility_description_3'),                
                    'responsibility_description_4' => $this->input->post('responsibility_description_4'),                
                    'responsibility_description_5' => $this->input->post('responsibility_description_5'),                
                    'responsibility_description_6' => $this->input->post('responsibility_description_6'),                
                    'responsibility_description_7' => $this->input->post('responsibility_description_7'),                
                ); // Responsibility Content
                $proj_data = array(               
                    'project_title_1' => $this->input->post('project_title_1'),                
                    'project_title_2' => $this->input->post('project_title_2'),                
                    'project_title_3' => $this->input->post('project_title_3'),                
                    'project_title_4' => $this->input->post('project_title_4'),                
                    'project_title_5' => $this->input->post('project_title_5'),                
                    'project_title_6' => $this->input->post('project_title_6'),                
                    'project_title_7' => $this->input->post('project_title_7'),                
                    'project_description_1' => $this->input->post('project_description_1'),                
                    'project_description_2' => $this->input->post('project_description_2'),                
                    'project_description_3' => $this->input->post('project_description_3'),                
                    'project_description_4' => $this->input->post('project_description_4'),                
                    'project_description_5' => $this->input->post('project_description_5'),                
                    'project_description_6' => $this->input->post('project_description_6'),                
                    'project_description_7' => $this->input->post('project_description_7'),                
                ); // Project Content
                $this->db_connector->addCertificateDataOnly($info,$info_data, $skills,$skills_data, $exp,$exp_data, $edu,$edu_data, $lang,$lang_data, $ref,$ref_data, $respons,$respons_data, $proj,$proj_data);
                return true;
            }

            // Change Certificate Colors
            public function change_certificate_colors($table_name){
                $this->load->model('db/db_connector');
                $column_name = $this->input->post('column_name');
                $caller_value = $this->input->post('caller_value');
                $data = array(
                    'header_color' => $this->input->post('header_color'),
                    'sub_header_color' => $this->input->post('sub_header_color'),
                    'text_color' => $this->input->post('text_color'),
                    'link_color' => $this->input->post('link_color'),
                );
                $this->db_connector->update_data_nomally($table_name, $column_name, $caller_value, $data);
                return true;
            }

            // Delete Generated Certificates from here
            public function delete_generated_cv($info, $skills, $exp, $edu, $lang, $ref, $respons, $proj){
                $this->load->model('db/db_connector');
                $this->db_connector->delete_generated_cv_only($info, $skills, $exp, $edu, $lang, $ref, $respons, $proj);
                return true;
            }
      }