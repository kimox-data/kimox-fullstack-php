<?php

      class Loans extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('loans_mdl');
                $this->load->library('tcpdf');
            }

            // Submit borrower details
            public function submit_loan_application(){

                    $verify = $this->input->post('verify');
                    if($verify == 9){
                        $table_name  = $this->input->post('table_name');
                        $check_table = $this->input->post('table_check');


                    $loan_amount = $this->input->post('loan_amount');
                    $fixed_fee = $this->get_fixed_fee($loan_amount);
                    $arrangement_fee = max(0.01 * $loan_amount, 40000);
                    // Applicant
                    $applicant = array(
                        'borrower_surname' => $this->input->post('borrower_surname'),
                        'borrower_names' => $this->input->post('borrower_names'),
                        'borrower_id_number' => $this->input->post('borrower_id_number'),
                        'borrower_country' => strtoupper($this->input->post('select_borrower_country')),
                        'borrower_address' => $this->input->post('borrower_address'),
                        'borrower_house_number' => $this->input->post('borrower_house_number'),
                        'borrower_estate' => $this->input->post('borrower_estate'),
                        'borrower_area' => $this->input->post('borrower_area'),
                        'borrower_street' => $this->input->post('borrower_street'),
                        'borrower_town' => $this->input->post('borrower_town'),
                        'borrower_age' => $this->input->post('borrower_age'),
                        'borrower_marital_status' => $this->input->post('borrower_marital_status'),
                        'borrower_pobox' => $this->input->post('borrower_pobox'),
                        'borrower_postal_code' => $this->input->post('borrower_postal_code'),
                        'borrower_postal_town' => $this->input->post('borrower_postal_town'),
                        'borrower_phone_number_1' => $this->input->post('borrower_phone_number_1'),
                        'borrower_phone_number_2' => $this->input->post('borrower_phone_number_2'),
                        'borrower_email_address' => $this->input->post('borrower_email_address'),
                        'loan_amount' => $loan_amount,
                        'fixed_fee' => $fixed_fee,
                        'arrangement_fee' => $arrangement_fee,
                        'crb_number' => $this->input->post('crb_number'),
                        'borrower_image' => 'img.png',
                    );
                    $data['applicant_id'] = $this->loans_mdl->applicant_data('tbl_applicant', $applicant);
                    // echo $data['applicant_id'];
                    
                    // Educations
                    $educations = array(
                        'disbursment_fees' => $this->input->post('disbursment_fees'),
                        // 'processing_fee' => $this->input->post('processing_fee'),
                        'chattels' => $this->input->post('chattels'),
                        'tracking_installation' => $this->input->post('tracking_installation'),
                        'legal_fees' => $this->input->post('legal_fees'),
                        'applicant_id' => $data['applicant_id'],
                    );

                    // Collateral details
                    $have_car  = $this->input->post('have_car');
                    if($have_car === 'yes'){
                        $collateral_details = array(
                            'registered_owner' => $this->input->post('registered_owner'),
                            'other_names' => $this->input->post('other_names'),
                            'vehicle_make' => $this->input->post('vehicle_make'),
                            'reg_number' => $this->input->post('reg_number'),
                            'body_type' => $this->input->post('body_type'),
                            'color' => $this->input->post('color'),
                            'engine_number' => $this->input->post('engine_number'),
                            'chassis_number' => $this->input->post('chassis_number'),
                            'policy_number' => $this->input->post('policy_number'),
                            'insurer' => $this->input->post('insurer'),
                            'value' => $this->input->post('value'),
                            'valued_by' => $this->input->post('valued_by'),
                            'tracked_by' => $this->input->post('tracked_by'),
                            'applicant_id' => $data['applicant_id'],
                        );
                        $this->loans_mdl->submit_application('tbl_collateral_details', $collateral_details);
                    }

                    // Referees
                    $referees = array(
                        'ref_1' => $this->input->post('ref_1'),
                        'ref_mobile_1' => $this->input->post('ref_mobile_1'),
                        'ref_house_phone_1' => $this->input->post('ref_house_phone_1'),
                        'ref_2' => $this->input->post('ref_2'),
                        'ref_mobile_2' => $this->input->post('ref_mobile_2'),
                        'ref_house_phone_2' => $this->input->post('ref_house_phone_2'),
                        'applicant_id' => $data['applicant_id'],
                    );

                    // Next of kin
                    $next_of_kin = array(
                        'kin_surname' => $this->input->post('kin_surname'),
                        'kin_names' => $this->input->post('kin_names'),
                        'kin_id_number' => $this->input->post('kin_id_number'),
                        'kin_country' => strtoupper($this->input->post('select_kin_country')),
                        'kin_address' => $this->input->post('kin_address'),
                        'kin_house_number' => $this->input->post('kin_house_number'),
                        'kin_estate' => $this->input->post('kin_estate'),
                        'kin_area' => $this->input->post('kin_area'),
                        'kin_street' => $this->input->post('kin_street'),
                        'kin_town' => $this->input->post('kin_town'),
                        'kin_age' => $this->input->post('kin_age'),
                        'kin_marital_status' => $this->input->post('kin_marital_status'),
                        'kin_pobox' => $this->input->post('kin_pobox'),
                        'kin_postal_code' => $this->input->post('kin_postal_code'),
                        'kin_postal_town' => $this->input->post('kin_postal_town'),
                        'kin_phone_number_1' => $this->input->post('kin_phone_number_1'),
                        'kin_phone_number_2' => $this->input->post('kin_phone_number_2'),
                        'kin_email_address' => $this->input->post('kin_email_address'),
                        'applicant_id' => $data['applicant_id'],
                        'kin_image' => 'img.png',
                    );


                    // Employment details
                    $employment_type  = $this->input->post('choose_employment_type');
                    if($employment_type === 'employed'){
                        $employer = array(
                            'employer' => $this->input->post('employer'),
                            'employer_pobox' => $this->input->post('employer_pobox'),
                            'employer_code' => $this->input->post('employer_code'),
                            'employer_town' => $this->input->post('employer_town'),
                            'employer_tell' => $this->input->post('employer_tell'),
                            'employer_fax' => $this->input->post('employer_fax'),
                            'date_employed' => $this->input->post('date_employed'),
                            'current_position' => $this->input->post('current_position'),
                            'employer_physical_address' => $this->input->post('employer_physical_address'),
                            'net_salary' => $this->input->post('net_salary'),
                            'other_income' => $this->input->post('other_income'),
                            'total_income' => $this->input->post('total_income'),
                            'employer_total_monthly_expenses' => $this->input->post('employer_total_monthly_expenses'),
                            'applicant_id' => $data['applicant_id'],
                        );
                        $this->loans_mdl->submit_application('tbl_employers', $employer);
                    }elseif($employment_type === 'own_business'){
                        $self_emp = array(
                            'business_name' => $this->input->post('business_name'),
                            'physical_business_address' => $this->input->post('physical_business_address'),
                            'products' => $this->input->post('products'),
                            'self_monthly_income' => $this->input->post('self_monthly_income'),
                            'self_monthly_rent' => $this->input->post('self_monthly_rent'),
                            'self_monthly_expenses' => $this->input->post('self_monthly_expenses'),
                            'number_of_years_in_operation' => $this->input->post('number_of_years_in_operation'),
                            'number_of_employees' => $this->input->post('number_of_employees'),
                            'applicant_id' => $data['applicant_id'],
                        );
                        $this->loans_mdl->submit_application('tbl_self_employed', $self_emp);
                    }else{
                        die('You need to spacify you\'re either employed by a company or you\' working for your self...');
                    }

                    // Loan facilities
                    if($this->input->post('select_facility') === 'yes'){
                        $facilities = array(
                            'lender' => $this->input->post('lender'),
                            'amount' => $this->input->post('amount'),
                            'current_status_of_loan' => $this->input->post('current_status_of_loan'),
                            'other_loan' => $this->input->post('select_facility'),
                            'applicant_id' => $data['applicant_id'],
                        );
                        $this->loans_mdl->submit_application('tbl_other_loan_facilities', $facilities);
                    }else{
                        $facilities = array(
                            'lender' => "None",
                            'amount' => 0,
                            'current_status_of_loan' => "None",
                            'other_loan' => $this->input->post('select_facility'),
                            'applicant_id' => $data['applicant_id'],
                        );
                        $this->loans_mdl->submit_application('tbl_other_loan_facilities', $facilities);
                    }


                    // Purpose data
                    if($this->input->post('purpose')){
                        $pupose_selected = $this->input->post('purpose')[0];
                    }else{
                        $pupose_selected = "No purpose selected";
                        die($pupose_selected);
                    }
                    $purpose = array(
                        'purpose' => $pupose_selected,
                        'applicant_id' => $data['applicant_id'],
                    );

                    // How did you know
                    if($this->input->post('how_did_you_know_us')){
                        $know_selected = $this->input->post('how_did_you_know_us')[0];
                    }else{
                        $know_selected = "No Platform selected";
                        die($know_selected);
                    }
                    $you_know = array(
                        'from_where' => $know_selected,
                        'which_date' => $this->input->post('which_date'),
                        'applicant_id' => $data['applicant_id'],
                    );

                    // Submit loans data
                    $this->loans_mdl->submit_application('tbl_referees', $referees);
                    $this->loans_mdl->submit_application('tbl_educations', $educations);
                    $this->loans_mdl->submit_application('tbl_next_of_kin', $next_of_kin);
                    $this->loans_mdl->submit_application('tbl_purpose_of_loan', $purpose);
                    $this->loans_mdl->submit_application('tbl_how_do_you_know_us', $you_know);
                    redirect(base_url());
                }

            }

            private function get_fixed_fee($amount) {
                if ($amount >= 500000 && $amount <= 3000000) {
                    return 20000;
                } elseif ($amount > 3000000 && $amount <= 10000000) {
                    return 30000;
                } elseif ($amount > 10000000) {
                    return 50000;
                } else {
                    return 0;
                }
            }

            // Delete all data in these tables
            public function drop_data(){
                $this->loans_mdl->drop_all_tables_data();
                redirect('/');
            }

      }