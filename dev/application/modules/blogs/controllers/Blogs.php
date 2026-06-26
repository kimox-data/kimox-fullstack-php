<?php

    class Blogs extends Master{
        // Constructor
        public function __construct(){
            parent:: __construct();
            $this->load->model('blogs_mdl');
        }

        // Load blogs index
        public function index(){
            $data['title'] = "blogs";
            $data['home_link_icon'] = "";
            $data['about_link_icon'] = "";
            $data['services_link_icon'] = "";
            $data['blogs_link_icon'] = "data-scroll-nav='2'";
            $data['projects_link_icon'] = "";
            $data['contact_link_icon'] = "";

            $data['home_data'] = $this->blogs_mdl->get_single_data('tbl_home');
            $data['page_contacts'] = $this->blogs_mdl->get_single_data('tbl_page_contacts');

            $data['blogs'] = array_reverse($this->blogs_mdl->get_blogs_data('tbl_blogs'));
            $data['blogs_view_count'] = $this->blogs_mdl->get_blogs_view_count('tbl_blogs', 'views_count', 'DESC');
            $data['categories'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_categories');
            $data['top_ads'] = $this->blogs_mdl->get_ads('tbl_top_ads');


            $data['technology'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'technology');
            $data['lifestyle'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'lifestyle');
            $data['health'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'health');
            $data['politics'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'politics');
            $data['business'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'business');
            $data['travel'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'travel');
            $data['sports'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'sports');
            $data['entertainment'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'entertainment');
            $data['education'] = $this->blogs_mdl->get_blogs_by_tab_id('tbl_blogs', 'tab_id', 'education');
            $data['general_services'] = $this->services_mdl->general_services('tbl_services');

            $data['chatbot'] = $this->blogs_mdl->get_chatbot_data('tbl_chatbot_data');

            $this->load->view('blog_templates/header', $data);
            $this->load->view('blogs', $data);
            $this->load->view('blog_templates/footer', $data);
        }

            // Load blog view
            public function blog_view($blog_id){
                $data['title'] = "blogs";
                $blog_count = $this->upload_blogs_count($blog_id);
                $data['blog'] = $this->blogs_mdl->get_blogs_data('tbl_blogs', 'blog_id', $blog_id);
                $data['blogs'] = array_reverse($this->blogs_mdl->get_blogs_data('tbl_blogs'));
                $data['quotes'] = $this->blogs_mdl->get_blog_quotes('tbl_blog_quotes');
                $data['blog_comments'] = array_reverse($this->blogs_mdl->get_blogs_by_tab_id('tbl_comments'));
                $data['blogs_view_count'] = $this->blogs_mdl->get_blogs_view_count('tbl_blogs', 'views_count', 'DESC');
                $data['page_contacts'] = $this->blogs_mdl->get_single_data('tbl_page_contacts');
                $data['count_comments'] = $this->blogs_mdl->count_comments('tbl_comments');
                $data['top_ads'] = $this->blogs_mdl->get_ads('tbl_top_ads');
                $data['general_services'] = $this->services_mdl->general_services('tbl_services');

                $data['chatbot'] = $this->blogs_mdl->get_chatbot_data('tbl_chatbot_data');
                $data['image'] = $data['blog']['blog_image'];
    
                // $data['blogs'] = $this->blogs_mdl->get_blogs_data('tbl_blogs');
    
                $this->load->view('blog_templates/header', $data);
                $this->load->view('blog_view', $data);
                $this->load->view('blog_templates/footer', $data);
            }

            // Update blogs count
            public function upload_blogs_count($blog_id){
                $data['blogs_count'] = $this->blogs_mdl->upload_blogs_count('tbl_blogs', 'blog_id', $blog_id);
                return $data;
            }

            // Add Comment
            public function add_comment(){
                $common = "NeWz";
                $chars = $this->input->post('chars');
                $blog_id = $this->input->post('blog_id');
                $data['blog'] = $this->blogs_mdl->get_blogs_data('tbl_blogs', 'blog_id', $blog_id);
                $combine = $common.$data['blog']['blog_id']; // Should be equal to the $chars+ blog id number

                // die($combine);
                if($chars != $combine){
                    die('Please type in the note as it is bellow in red! ');
                }else{
                    $data['added_id'] = $this->blogs_mdl->add_comment('tbl_comments');
                    redirect('blogs/blog_view/'.$data['blog']['blog_id']);
                }

            }

    }