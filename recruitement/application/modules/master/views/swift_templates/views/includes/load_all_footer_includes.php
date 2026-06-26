

<?php
    // Enroll recruite modal
    $recruites_modal = "modals/recruites/enroll.php";
    include($recruites_modal);

    // Enroll staff modal
    $staff_modal = "modals/staff/enroll.php";
    include($staff_modal);

    // Add Job modal
    $add_job = "modals/jobs/add_job.php";
    include($add_job);

    // Add Country modal
    $add_country = "modals/jobs/add_country.php";
    include($add_country);

    // Add Base Country modal
    $base_country = "modals/jobs/add_base_country.php";
    include($base_country);

    // Update Base Country modal
    $update_base_country = "modals/jobs/update_base_country.php";
    include($update_base_country);

    // Register Company modal
    $register_company = "modals/companies/register.php";
    include($register_company);

    // Import Certificate modal
    $import = "modals/certificates/import_certificate.php";
    include($import);

    // Generate Certificate modal
    $generate = "modals/certificates/generate_cv.php";
    include($generate);

    // Customize Amounts modal
    $customize_amounts = "modals/amounts/customize_amounts.php";
    include($customize_amounts);

    // Customize Amounts modal
    $pay = "modals/amounts/pay.php";
    include($pay);

    // Accounts
    $accounts = "modals/accounts/accounts.php";
    include($accounts);

    // About
    $about = "modals/about/about_swift.php";
    include($about);
    

    
?>

<!-- wrapper-->
<?php
        $wrapper = "footer/wrapper.php";
        include($wrapper);
    ?>
<!-- wrapper-->

<!-- wrapper-->
<?php
        $js = "footer/js.php";
        include($js);
    ?>
<!-- wrapper-->