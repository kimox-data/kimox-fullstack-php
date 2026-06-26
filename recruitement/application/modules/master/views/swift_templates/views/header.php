<?php

        // Log push user out if not logged in
        if(!$this->session->userdata('master_logged_in')){
            redirect('master_users/login');
        }

        // Log push user out if not logged in
        if(!$this->session->userdata('user_access') == 1){
            redirect('master_users/login');
        }

?>

<!-- Load all includes from here -->
    <?php
        $load_all_header_includes = "includes/load_all_header_includes.php";
        include($load_all_header_includes);
    ?>
<!-- Load all includes from here -->

