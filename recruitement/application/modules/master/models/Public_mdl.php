<?php

      class Public_mdl extends CI_Model{
            // Constructor
            public function __construct(){
                parent:: __construct();
                $this->load->database();
            }

            // Get public data
            public function get_data($tabke_name){
                $this->db->select('*');
                $this->db->from($tabke_name);
                $this->db->limit(1);
                $query = $this->db->get();
                return $query->row_array();
            }

                // Load Catches
                public function catches()
                {
                    $catch_data = array(
                        ['path' => 'catch0.png', 'name' => "C8JRC3"],
                        ['path' => 'catch1.png', 'name' => "BJ7H1A"],
                        ['path' => 'catch2.png', 'name' => "VJ7K8Q"],
                        ['path' => 'catch3.png', 'name' => "B1ZP5V"],
                        ['path' => 'catch4.png', 'name' => "R6J1HC"],
                        ['path' => 'catch5.png', 'name' => "NS1V2S"],
                        ['path' => 'catch6.png', 'name' => "K3R1A5"],
                        ['path' => 'catch7.png', 'name' => "KV9S7G"],
                        ['path' => 'catch8.png', 'name' => "F7H1SA"],
                        ['path' => 'catch9.png', 'name' => "7SG1W5"],
                        ['path' => 'catch10.png', 'name' => "HG83H1"],
                    );
    
                    shuffle($catch_data);
    
                    $my_slice = array_slice($catch_data, 0, 1);
                    foreach($my_slice as $sls){
                        return $sls;
                    }
                }

                
      }