<?php
// application/hooks/ExpirationCheck.php

class ExpirationCheck extends CI_Controller
{
    public function __construct()
    {
        // Load CodeIgniter instance
        $this->CI = &get_instance();

        // Check expiration
        $this->checkExpiration();
    }

    public function checkExpiration()
    {
        // Load the installation date from the configuration
        $installationDate = $this->CI->config->item('installation_date');

        // Calculate the expiration timestamp (2 weeks = 14 days)
        // $expirationTimestamp = $installationDate + (14 * 24 * 60 * 60);
        $expirationTimestamp = $installationDate + (14 * 24 * 60 * 60);

        // Current timestamp
        $currentTimestamp = time();

        // Check if the project has expired
        if ($currentTimestamp > $expirationTimestamp) {
            // Redirect or handle expiration accordingly
            die('Project has expired.');
        }
    }
}
