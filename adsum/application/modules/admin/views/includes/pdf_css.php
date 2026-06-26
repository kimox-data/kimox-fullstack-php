<!-- <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/logos/favic.png">
    <link rel="apple-touch-icon" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="72x72" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="114x114" href="<?php echo base_url();?>assets/img/logos/apple-touch-icon-114x114.png">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/plugins.css">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/search/search.css">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/quform/css/base.css">
    <link href="<?php echo base_url();?>assets/css/styles.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets/css/mine/custom.css" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->


<style>
    .img-container {
        text-align: center;
    }

    .img-container img {
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    .file_header{
        color: #FD652A;
        text-align: center;
    }

    table, td, th {
        border: 1px solid black;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th {
        height: 70px;
    }
    .header-rows{
        background-color: black;
        color: white;
    }
    .table-text{
        color: #032993;
        /* color: #FD652A; */
    }
    .table-value{
        /* color: #032993; */
        /* color: #FD652A; */
    }
    .table-column-size{
      height: 28px;
    }
</style>
</head>
<body>

<div class="img-container">
    <img src="<?php echo base_url();?>assets/img/logos/hello.png" width="100px;" alt="">
</div>

<h1 class="text text-danger file_header">ADSUM LOAN APPLICATION FORM</h1>
<table>
<?php if(!empty($borrower) && !empty($kin)): ?>
  <tr>
    <th class="header-rows" colspan="2">-: BORROWER'S DETAILS</th>
    <th class="header-rows" colspan="2">-: NEXT OF KIN DETAILS</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Surname:</strong> <span class="table-value"><?php echo $borrower['borrower_surname']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Surname:</strong> <span class="table-value"><?php echo $kin['kin_surname']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Names:</strong> <span class="table-value"><?php echo $borrower['borrower_names']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Names:</strong> <span class="table-value"><?php echo $kin['kin_names']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text"><?php if(strtolower($borrower['borrower_country']) != "uganda"){ echo "Passport Number:";}else{echo "ID Number:"; } ?></strong> <span class="table-value"><?php echo $borrower['borrower_id_number']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text"><?php if(strtolower($kin['kin_country']) != "uganda"){ echo "Passport Number:";}else{echo "ID Number:"; } ?></strong> <span class="table-value"><?php echo $kin['kin_id_number']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Address:</strong> <span class="table-value"><?php echo $borrower['borrower_address']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Address:</strong> <span class="table-value"><?php echo $kin['kin_address']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">House/LR No:</strong> <span class="table-value"><?php echo $borrower['borrower_house_number']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">House/LR No:</strong> <span class="table-value"><?php echo $kin['kin_house_number']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Estate:</strong> <span class="table-value"><?php echo $borrower['borrower_estate']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Estate:</strong> <span class="table-value"><?php echo $kin['kin_estate']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size"><strong class="table-text">Area:</strong> <span class="table-value"><?php echo $borrower['borrower_area']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Street:</strong> <span class="table-value"><?php echo $borrower['borrower_street']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Area:</strong> <span class="table-value"><?php echo $kin['kin_area']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Street:</strong> <span class="table-value"><?php echo $kin['kin_street']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size"><strong class="table-text">Town:</strong> <span class="table-value"><?php echo $borrower['borrower_town']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Age:</strong> <span class="table-value"><?php echo $borrower['borrower_age']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Town:</strong> <span class="table-value"><?php echo $kin['kin_town']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Age:</strong> <span class="table-value"><?php echo $kin['kin_age']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Marital Status:</strong> <span class="table-value"><?php echo $borrower['borrower_marital_status']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Marital Status:</strong> <span class="table-value"><?php echo $kin['kin_marital_status']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Country:</strong> <span class="table-value"><?php echo $borrower['borrower_country']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Country:</strong> <span class="table-value"><?php echo $kin['kin_country']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">CRB Number:</strong> <span class="table-value"><?php echo $borrower['crb_number']; ?></span></td>
  </tr>
  <tr>
    <td class="header-rows" colspan="2" style="text-align: center;"> - BORROWER'S POSTAL ADDRESS</td>
    <td class="header-rows" colspan="2" style="text-align: center;"> - NEXT OF KIN'S POSTAL ADDRESS</td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">P.O Box:</strong> <span class="table-value"><?php echo $borrower['borrower_pobox']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">P.O Box:</strong> <span class="table-value"><?php echo $kin['kin_pobox']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size"><strong class="table-text">Code:</strong> <span class="table-value"><?php echo $borrower['borrower_postal_code']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Town:</strong> <span class="table-value"><?php echo $borrower['borrower_postal_town']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Code:</strong> <span class="table-value"><?php echo $kin['kin_postal_code']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Town:</strong> <span class="table-value"><?php echo $kin['kin_postal_town']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size"><strong class="table-text">Phone 1:</strong> <span class="table-value"><?php echo $borrower['borrower_phone_number_1']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Phone 2:</strong> <span class="table-value"><?php echo $borrower['borrower_phone_number_2']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Phone 1:</strong> <span class="table-value"><?php echo $kin['kin_phone_number_1']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Phone 2:</strong> <span class="table-value"><?php echo $kin['kin_phone_number_2']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Email:</strong> <span class="table-value"><?php echo $borrower['borrower_email_address']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Email:</strong> <span class="table-value"><?php echo $kin['kin_email_address']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Requested Amount:</strong> <span class="table-value"><?php echo $borrower['loan_amount']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Arrangement Fee:</strong> <span class="table-value"><?php echo $borrower['arrangement_fee']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Fixed Fee:</strong> <span class="table-value"><?php echo $borrower['fixed_fee']; ?></span></td>
  </tr>
  <?php endif; ?>



  <!-- Educations  -->
  <?php if(!empty($educations)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: EDUCATIONS </th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Disbursment Fees:</strong> <span class="table-value"><?php echo $educations['disbursment_fees']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Tracking Installation:</strong> <span class="table-value"><?php echo $educations['tracking_installation']; ?></span></td>
    <!-- <td class="table-column-size" colspan="2"><strong class="table-text">Processing Fee:</strong> <span class="table-value"><?php echo $educations['processing_fee']; ?></span></td> -->
  </tr>
  <tr>
    <!-- <td class="table-column-size" colspan="2"><strong class="table-text">Tracking Installation:</strong> <span class="table-value"><?php echo $educations['tracking_installation']; ?></span></td> -->
    <td class="table-column-size" colspan="2"><strong class="table-text">Chattels:</strong> <span class="table-value"><?php echo $educations['chattels']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Legal Fees:</strong> <span class="table-value"><?php echo $educations['legal_fees']; ?></span></td>
  </tr>
  <?php endif; ?>
  <!-- Educations  -->

  <!-- Collateral Details  -->
  <?php if(!empty($collateral)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: COLLATERAL DETAILS - VEHICLE LOG </th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Registered Owner:</strong> <span class="table-value"><?php echo $collateral['registered_owner']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Other Names:</strong> <span class="table-value"><?php echo $collateral['other_names']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Vehicle Make:</strong> <span class="table-value"><?php echo $collateral['vehicle_make']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Reg. Number:</strong> <span class="table-value"><?php echo $collateral['reg_number']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Body Type:</strong> <span class="table-value"><?php echo $collateral['body_type']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Color:</strong> <span class="table-value"><?php echo $collateral['color']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Engine Number:</strong> <span class="table-value"><?php echo $collateral['engine_number']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Chassis Number:</strong> <span class="table-value"><?php echo $collateral['chassis_number']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Policy Number:</strong> <span class="table-value"><?php echo $collateral['policy_number']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="3"><strong class="table-text">Insurer:</strong> <span class="table-value"><?php echo $collateral['insurer']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Value:</strong> <span class="table-value"><?php echo $collateral['value']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Valued By:</strong> <span class="table-value"><?php echo $collateral['valued_by']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Tracked By:</strong> <span class="table-value"><?php echo $collateral['tracked_by']; ?></span></td>
  </tr>
  <?php endif; ?>
  <!-- Collateral Details  -->



  <!-- Referees  -->
  <?php if(!empty($educations)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: REFEREES </th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">1 Name:</strong> <span class="table-value"><?php echo $referees['ref_1']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">1-Mobile Tel:</strong> <span class="table-value"><?php echo $referees['ref_mobile_1']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">1-House Phone:</strong> <span class="table-value"><?php echo $referees['ref_house_phone_1']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">2 Name:</strong> <span class="table-value"><?php echo $referees['ref_2']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">2-Mobile Tel:</strong> <span class="table-value"><?php echo $referees['ref_mobile_2']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">2-House Phone:</strong> <span class="table-value"><?php echo $referees['ref_house_phone_2']; ?></span></td>
  </tr>
  <?php endif; ?>
  <!-- Referees  -->



  <!-- Employer Details are here  -->
  <?php if(!empty($employer)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: EMPLOYMENT DETAILS</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Employer:</strong> <span class="table-value"><?php echo $employer['employer']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">P.O Box:</strong> <span class="table-value"><?php echo $employer['employer_pobox']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size"><strong class="table-text">Code:</strong> <span class="table-value"><?php echo $employer['employer_code']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Town:</strong> <span class="table-value"><?php echo $employer['employer_town']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Tel:</strong> <span class="table-value"><?php echo $employer['employer_tell']; ?></span></td>
    <td class="table-column-size"><strong class="table-text">Fax:</strong> <span class="table-value"><?php echo $employer['employer_fax']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Physical Location:</strong> <span class="table-value"><?php echo $employer['employer_physical_address']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Date Employed:</strong> <span class="table-value"><?php echo $employer['date_employed']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Current Position:</strong> <span class="table-value"><?php echo $employer['current_position']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Net Salary:</strong> <span class="table-value"><?php echo $employer['net_salary']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Other Income:</strong> <span class="table-value"><?php echo $employer['other_income']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Total Income:</strong> <span class="table-value"><?php echo $employer['total_income']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Monthly Expense:</strong> <span class="table-value"><?php echo $employer['employer_total_monthly_expenses']; ?></span></td>
  </tr>
  <?php endif; ?>
  <!-- Employer Details end here  -->

  <!-- Self Employed Details here  -->
  <?php if(!empty($self_emp)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: SELF EMPLOYED / BUSINESS OWNER</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Business Name:</strong> <span class="table-value"><?php echo $self_emp['business_name']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Business Address:</strong> <span class="table-value"><?php echo $self_emp['physical_business_address']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Products or Service you Offer:</strong> <span class="table-value"><?php echo $self_emp['products']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Monthly Income:</strong> <span class="table-value"><?php echo $self_emp['self_monthly_income']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Monthly Rent:</strong> <span class="table-value"><?php echo $self_emp['self_monthly_rent']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Monthly Expense:</strong> <span class="table-value"><?php echo $self_emp['self_monthly_expenses']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Number of years in Operation:</strong> <span class="table-value"><?php echo $self_emp['number_of_years_in_operation']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Number Of Employees (Management):</strong> <span class="table-value"><?php echo $self_emp['number_of_employees']; ?></span></td>
  </tr>
  <?php endif; ?>
  <!-- Self Employed Details ends here  -->

  <?php if(!empty($purpose)): ?>
  <?php if($facilities['other_loan'] === 'yes'): ?>
  <tr>
    <th class="header-rows" colspan="4">-: OTHER LOAN FACILITIES</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Lender:</strong> <span class="table-value"><?php echo $facilities['lender']; ?></span></td>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">Loan Amount:</strong> <span class="table-value"><?php echo $facilities['amount']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Current Loan Status:</strong> <span class="table-value"><?php echo $facilities['current_status_of_loan']; ?></span></td>
  </tr>
  <?php endif; ?>
  <?php endif; ?>

  <!-- Loan purpose -->
  <?php if(!empty($purpose)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: PURPOSE OF THE LOAN</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="4"><strong class="table-text">Loan Purpose:</strong> <span class="table-value"><?php echo $purpose['purpose']; ?></span></td>
  </tr>
  <?php endif; ?>

  <!-- How did you know about AdSUM capital -->
  <?php if(!empty($how)): ?>
  <tr>
    <th class="header-rows" colspan="4">-: HOW DID YOU GET TO KNOW ABOUT ADSUM CAPITAL ?</th>
  </tr>
  <tr>
    <td class="table-column-size" colspan="2"><strong class="table-text">How did you know:</strong> <span class="table-value"><?php echo $how['from_where']; ?></span></td>
    <td class="table-column-size" colspan="2"><strong class="table-text">Date:</strong> <span class="table-value"><?php echo $how['which_date']; ?></span></td>
  </tr>
  <?php endif; ?>

</table>

<!-- <img src="<?php //echo base_url();?>assets/img/logos/adsum-logo-0.png" alt=""> -->