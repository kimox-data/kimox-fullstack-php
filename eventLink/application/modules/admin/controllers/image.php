
<?php
                // Create a blank image (600x300)
                $image = imagecreatetruecolor(600, 300);
        
                // Allocate colors
                $white     = imagecolorallocate($image, 255, 255, 255);
                $black     = imagecolorallocate($image, 0, 0, 0);
                $gray      = imagecolorallocate($image, 128, 128, 128);
                $lightGray = imagecolorallocate($image, 211, 211, 211);
                $red       = imagecolorallocate($image, 255, 0, 0);
                $green     = imagecolorallocate($image, 0, 128, 0);
                $lightGreen = imagecolorallocate($image, 144, 238, 144);
                $blue      = imagecolorallocate($image, 0, 0, 255);
                $lightBlue = imagecolorallocate($image, 173, 216, 230);
                $navyBlue  = imagecolorallocate($image, 0, 0, 128);
                $skyBlue   = imagecolorallocate($image, 135, 206, 235);
                $orange    = imagecolorallocate($image, 255, 165, 0);
                $yellow    = imagecolorallocate($image, 255, 255, 0);
                $gold      = imagecolorallocate($image, 255, 215, 0);
                $purple    = imagecolorallocate($image, 128, 0, 128);
                $violet    = imagecolorallocate($image, 238, 130, 238);
                $pink      = imagecolorallocate($image, 255, 192, 203);
                $brown     = imagecolorallocate($image, 139, 69, 19);
                $cyan      = imagecolorallocate($image, 0, 255, 255);
                $teal      = imagecolorallocate($image, 0, 128, 128);
            
                // Fill background with light gray
                imagefilledrectangle($image, 0, 0, 600, 300, $lightGray);
            
                // Path to your TTF font file
                $font_path = FCPATH . 'assets/fonts/arialB.ttf'; // Ensure this file exists
                $font_size = 14;
            
                // Write text onto the image
                imagettftext($image, $font_size + 4, 0, 20, 50, $black, $font_path, '🎫 Event Ticket');
                imagettftext($image, $font_size, 0, 20, 100, $blue, $font_path, 'Ticket ID: ' . $ticket_id);
                imagettftext($image, $font_size, 0, 20, 140, $black, $font_path, 'Name: John Doe');
                imagettftext($image, $font_size, 0, 20, 180, $black, $font_path, 'Date: ' . date('Y-m-d'));
                imagettftext($image, $font_size, 0, 20, 220, $black, $font_path, 'Seat: A12');
            
                // Ensure directory exists
                $dir_path = FCPATH . 'assets/img/tickets/';
                if (!file_exists($dir_path)) {
                    mkdir($dir_path, 0755, true);
                }
            
                // Save image as PNG
                $file_name = 'ticket_' . $ticket_id . '.png';
                $save_path = $dir_path . $file_name;
                imagepng($image, $save_path);
                imagedestroy($image);
            
                // Output image in browser
                echo '<h3>Ticket Image Generated:</h3>';
                echo '<img src="' . base_url('assets/img/tickets/' . $file_name) . '" style="max-width:100%; height:auto;" />';
            
                // Optional: Send via email (commented out)
                /*
                $this->load->library('email');
                $this->email->from('your@email.com', 'Your Name');
                $this->email->to('recipient@email.com');
                $this->email->subject('Your Event Ticket');
                $this->email->message('Here is your ticket.');
                $this->email->attach($save_path);
                $this->email->send();
                */