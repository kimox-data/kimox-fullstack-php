<?php

      class Loans extends Adsum{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->model('loans_mdl');
                $this->load->library('tcpdf');
            }

            // Load Loan applictions
            public function index()
            {
                $data['title'] = "Loan Application";
                $data['loans_data'] = $this->loans_mdl->get_loans_data('tbl_applicant'); // Data from multi rows table
                $data['new_applicant'] = $this->loans_mdl->get_new_loans_data('tbl_applicant', 'applicant_id', 'DESC', 1); // Data from multi rows table
                
                $this->load->view('admin_templates/header', $data);
                $this->load->view('admin/loans', $data);
                $this->load->view('admin_templates/footer', $data);
            }

            public function create_application_pdf($applicant_id){
                $data['borrower'] = $this->loans_mdl->get_loans_data('tbl_applicant', 'applicant_id', $applicant_id);
                $data['kin'] = $this->loans_mdl->get_loans_data('tbl_next_of_kin', 'applicant_id', $applicant_id);
                $data['educations'] = $this->loans_mdl->get_loans_data('tbl_educations', 'applicant_id', $applicant_id);
                $data['collateral'] = $this->loans_mdl->get_loans_data('tbl_collateral_details', 'applicant_id', $applicant_id);
                $data['referees'] = $this->loans_mdl->get_loans_data('tbl_referees', 'applicant_id', $applicant_id);
                $data['employer'] = $this->loans_mdl->get_loans_data('tbl_employers', 'applicant_id', $applicant_id);
                $data['self_emp'] = $this->loans_mdl->get_loans_data('tbl_self_employed', 'applicant_id', $applicant_id);
                $data['facilities'] = $this->loans_mdl->get_loans_data('tbl_other_loan_facilities', 'applicant_id', $applicant_id);
                $data['purpose'] = $this->loans_mdl->get_loans_data('tbl_purpose_of_loan', 'applicant_id', $applicant_id);
                $data['how'] = $this->loans_mdl->get_loans_data('tbl_how_do_you_know_us', 'applicant_id', $applicant_id);

                // Create new TCPDF object
                $pdf = new TCPDF();

                // Set document information
                $pdf->SetCreator(PDF_CREATOR);
                $pdf->SetAuthor('Buyondo Hakim');
                $pdf->SetTitle('');
                $pdf->SetSubject('AdSUM LOANS PDF');
                $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

                // Add a page
                $pdf->AddPage();

                // Include Bootstrap CSS file
                $htmlContent = '<head>';
                $htmlContent .= $this->load->view('includes/pdf_css', $data, TRUE);
                $htmlContent .= '</head>';

                // Add content using writeHTML() method to include Bootstrap styles
                // $htmlContent .= '<div class="container">';
                // // $htmlContent .= '<h1 class="text text-danger">'.$data['record']['borrower_surname']." ".$data['record']['borrower_names'].'</h1>';
                // $htmlContent .= '<table>';
                // $htmlContent .= '<tr>';
                // $htmlContent .= '<td><p class="table_items">Applicant Name</p></td>';
                // $htmlContent .= '<td><p class="table_items">'.$data['record']['borrower_surname']." ".$data['record']['borrower_names'].'</p></td>';
                // $htmlContent .= '</tr>';
                // $htmlContent .= '<tr>';
                // $htmlContent .= '<td><p class="table_items">Applicant ID Number</p></td>';
                // $htmlContent .= '<td><p class="table_items">'.$data['record']['borrower_id_number'].'</p></td>';
                // $htmlContent .= '</tr>';
                // $htmlContent .= '</table>';
                // $htmlContent .= '</div>';

                $pdf->writeHTML($htmlContent, true, false, true, false, '');

                // Output the PDF to browser
                $pdf->Output('ADSUM-LOANS-APPLICATION.pdf', 'I');
            }
      }