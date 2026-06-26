-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 05, 2024 at 01:17 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adsum_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_us`
--

CREATE TABLE `tbl_about_us` (
  `about_id` int(11) NOT NULL,
  `about_us_title` varchar(100) NOT NULL,
  `about_us_header_image` varchar(100) NOT NULL,
  `about_us_header` varchar(255) NOT NULL,
  `about_us_description` text NOT NULL,
  `about_us_message_1` text NOT NULL,
  `about_us_switch_1_text` varchar(100) NOT NULL,
  `about_us_message_2` text NOT NULL,
  `about_us_switch_2_text` varchar(100) NOT NULL,
  `about_us_main_image` varchar(100) NOT NULL,
  `about_us_sub_image` varchar(100) NOT NULL,
  `about_us_years_of_experience_number` int(11) NOT NULL,
  `about_us_years_of_experience_text` varchar(255) NOT NULL,
  `about_us_founder_image` varchar(100) NOT NULL,
  `about_us_founder_name` varchar(100) NOT NULL,
  `about_us_founder_rol` varchar(100) NOT NULL,
  `about_us_button_text` varchar(100) NOT NULL,
  `about_us_button_url` text NOT NULL,
  `about_us_video_bg` varchar(100) NOT NULL,
  `about_us_video_header` varchar(255) NOT NULL,
  `about_us_video` varchar(100) NOT NULL,
  `vission_title` varchar(100) NOT NULL,
  `vission_header` varchar(255) NOT NULL,
  `vission_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about_us`
--

INSERT INTO `tbl_about_us` (`about_id`, `about_us_title`, `about_us_header_image`, `about_us_header`, `about_us_description`, `about_us_message_1`, `about_us_switch_1_text`, `about_us_message_2`, `about_us_switch_2_text`, `about_us_main_image`, `about_us_sub_image`, `about_us_years_of_experience_number`, `about_us_years_of_experience_text`, `about_us_founder_image`, `about_us_founder_name`, `about_us_founder_rol`, `about_us_button_text`, `about_us_button_url`, `about_us_video_bg`, `about_us_video_header`, `about_us_video`, `vission_title`, `vission_header`, `vission_description`) VALUES
(1, 'About Us', '202402011706790356adsum.jpg', 'Empowering Your Financial Journey with Adsum', 'Adsum, a beacon in the financial landscape, is more than just a financial institution; it\'s a partner in your journey towards economic empowerment. With a commitment to personalized solutions, Adsum strives to redefine financial experiences. From tailored loans to strategic investments, Adsum\'s comprehensive suite of services is designed to meet your unique needs. Backed by a client-centric philosophy, Adsum combines efficiency, transparency, and expertise to navigate the complexities of personal and business finance. Choose Adsum for a trusted ally in your pursuit of financial success.', 'Discover the Adsum Advantage with our professional team. Industry experts committed to guiding you through the financial landscape with precision, transparency, and unwavering support. Your success is our mission.', 'Professional Team', 'Experience swift and efficient transactions with Adsum\'s Quick Payments. Our streamlined process ensures prompt and hassle-free payment solutions. Trust Adsum for seamless financial transactions that prioritize speed, reliability, and your convenience.', 'Quick Payments', '202402011706791044adsum.jpg', '202402011706791145adsum.jpg', 10, 'Years of Experience', '202402031706999576adsum.jpg', 'MR. ROBINSON BERNARD [MAGULU, FCCA, CPA]', 'Founder & Chief Executive Officer', 'Read More', 'about', '202402031707001067adsum.png', 'See how we work with touch of experience', '202402041707001600adsum.mov', 'Mission, Vision & Values', 'Help your team what you are seeking to achieve', 'Advances at appealing financing costs with higher credit qualification and lower EMI. credit is the loaning of cash by at least one people, associations, or different substances to others, associations. Apply now to get snappy endorsement of best advance administrations.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blogs`
--

CREATE TABLE `tbl_blogs` (
  `blog_id` int(11) NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `blog_description` text NOT NULL,
  `blog_sub_description` text NOT NULL,
  `blog_quote` text NOT NULL,
  `blog_image` varchar(100) NOT NULL,
  `blog_feature_image_1` varchar(100) NOT NULL,
  `blog_feature_image_2` varchar(100) NOT NULL,
  `blog_date` date DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blogs`
--

INSERT INTO `tbl_blogs` (`blog_id`, `blog_title`, `blog_description`, `blog_sub_description`, `blog_quote`, `blog_image`, `blog_feature_image_1`, `blog_feature_image_2`, `blog_date`, `category_id`, `date_created`) VALUES
(1, 'Navigating the World of Personalized Loans: A Guide by Adsum Capital', 'Explore the world of personalized loans and understand how Adsum \r\nCapital\'s tailored approach revolutionizes the lending landscape, \r\nproviding individuals with the financial flexibility they need.', 'Delve into the details of how personalized loans from Adsum Capital go \r\nbeyond the one-size-fits-all approach, empowering borrowers to meet \r\ntheir specific financial goals with confidence.', 'At Adsum Capital, we believe in financial solutions as unique as you \r\nare. Explore the possibilities of personalized loans tailored to your \r\ndreams and aspirations.', '202402031706977157adsum.png', '202402031706977247adsum.png', '202402031706977281adsum.png', '2024-01-24', 3, '2024-01-28 16:18:05'),
(2, 'Strategic Investments Demystified: Adsum Capital\'s Approach to Wealth Growth', 'Demystify the realm of strategic investments as we unveil Adsum \r\nCapital\'s innovative approach to wealth growth. Learn how our expertise \r\ntransforms investment journeys into successful financial endeavors.', 'Gain insights into the strategic thinking behind Adsum Capital\'s \r\ninvestment solutions, offering a comprehensive guide to maximizing \r\nreturns and securing a prosperous financial future.', 'Invest with purpose. Join us on a journey to demystify strategic \r\ninvestments and discover the Adsum difference in growing and \r\nsafeguarding your wealth.', '202402031706977328adsum.png', '202402031706977350adsum.png', '202402031706977371adsum.png', '2023-11-18', 1, '2024-01-28 16:18:05'),
(3, 'The Adsum Advantage: How Our Client-Centric Approach Redefines Financial Services', ' Discover the unique advantages of Adsum Capital\'s client-centric \r\napproach, redefining the landscape of financial services. Explore how \r\nour commitment to excellence transforms your financial experience.', 'Uncover the pillars of the Adsum Advantage – personalized service, \r\nefficient processes, and a relentless commitment to client success – as \r\nwe redefine what it means to partner with a financial institution.', 'Your success is our priority. Experience the Adsum Advantage as we \r\nredefine financial services with personalized solutions and unwavering \r\ncommitment.', '202402031706977560adsum.png', '202402031706977586adsum.png', '202402031706977652adsum.png', '2023-07-03', 1, '2024-01-28 16:18:05'),
(4, 'Unlocking Financial Goals: A Success Story with Adsum Capital', '     <p>Immerse yourself in a real success story as we showcase how Adsum \r\nCapital\'s personalized financial solutions played a pivotal role in \r\nunlocking a client\'s financial goals.</p>', '<p>Journey through the client\'s experience, highlighting the tailored \r\nstrategies and support provided by Adsum Capital, illustrating how \r\nfinancial aspirations can become reality with the right partner.</p>', '<p>Realize your financial dreams with Adsum Capital. Explore our success \r\nstory series and see how personalized strategies transform aspirations \r\ninto achievements.</p>', '202402031706978243adsum.png', '202402031706978274adsum.png', '202402031706978317adsum.png', '2024-03-30', 7, '2024-03-31 07:41:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blog_categories`
--

CREATE TABLE `tbl_blog_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blog_categories`
--

INSERT INTO `tbl_blog_categories` (`category_id`, `category_name`, `date_created`) VALUES
(1, 'Business', '2024-01-31 11:51:48'),
(3, 'Creative Design', '2024-01-31 12:12:04'),
(4, 'Agency', '2024-01-31 12:12:14'),
(5, 'Photography', '2024-01-31 12:12:23'),
(6, 'Science', '2024-01-31 12:12:32'),
(7, 'Marketing', '2024-01-31 12:12:40'),
(8, 'Keyword Research', '2024-01-31 12:12:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blog_comments`
--

CREATE TABLE `tbl_blog_comments` (
  `comment_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_image` varchar(50) NOT NULL,
  `client_email` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `blog_id` int(11) NOT NULL,
  `is_approved` int(11) NOT NULL,
  `comment_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blog_comments`
--

INSERT INTO `tbl_blog_comments` (`comment_id`, `client_name`, `client_image`, `client_email`, `comment`, `blog_id`, `is_approved`, `comment_date`) VALUES
(1, 'Lwanyaga Chris', 'client_avt.png', 'lwanyagac@example.com', 'Adsum Capital made my dream home a reality with their seamless mortgage process. Highly recommended for anyone looking for a stress-free homebuying experience!', 4, 0, '2024-01-31'),
(2, 'Mugula Emma', 'client_avt.png', 'lwanyagac@example.com', 'The personalized loans from Adsum are a game-changer. The team understands your needs and crafts solutions that truly work for you. Exceptional service!', 4, 1, '2024-01-31'),
(3, 'Mugerwa Derick', 'client_avt.png', 'lwanyagac@example.com', 'Adsum\'s blog is a wealth of financial knowledge. The articles are insightful and always relevant. I\'ve learned so much about strategic investments!', 3, 0, '2024-02-01'),
(4, 'Usuf Semmambo', 'client_avt.png', 'dominichayes@example.com', 'Kudos to Adsum for their client-centric approach. It\'s refreshing to work with a financial institution that genuinely cares about your success.', 2, 1, '2024-02-01'),
(5, 'Kikomeko Edris', 'client_avt.png', 'dominichayes@example.com', 'The Adsum Advantage is real! Efficient processes, personalized service, and a commitment to excellence – everything you\'d want in a financial partner.', 1, 1, '2024-02-01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blog_headers`
--

CREATE TABLE `tbl_blog_headers` (
  `blog_header_id` int(11) NOT NULL,
  `blog_header_title` varchar(100) NOT NULL,
  `blog_header` varchar(255) NOT NULL,
  `blog_header_background_image` varchar(100) NOT NULL,
  `blog_other_recent_blog_title` varchar(100) NOT NULL,
  `blog_categories_title` varchar(100) NOT NULL,
  `blog_tags_title` varchar(100) NOT NULL,
  `blog_media_title` varchar(100) NOT NULL,
  `blog_comments_title` varchar(100) NOT NULL,
  `blog_reply_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blog_headers`
--

INSERT INTO `tbl_blog_headers` (`blog_header_id`, `blog_header_title`, `blog_header`, `blog_header_background_image`, `blog_other_recent_blog_title`, `blog_categories_title`, `blog_tags_title`, `blog_media_title`, `blog_comments_title`, `blog_reply_title`) VALUES
(1, 'Blogs', 'We\'re here to share story and news', '202401311706698486adsum.jpg', 'Recent Posts', 'Popular Categories', 'Relevant Tags', 'Follow Us Here', 'Comments', 'Leave a Repply');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contacts`
--

CREATE TABLE `tbl_contacts` (
  `contact_id` int(11) NOT NULL,
  `addresses_title` varchar(100) NOT NULL,
  `address_1` text NOT NULL,
  `address_2` text NOT NULL,
  `address_3` text NOT NULL,
  `address_4` text NOT NULL,
  `address_5` text NOT NULL,
  `phones_title` varchar(100) NOT NULL,
  `phone_1` varchar(20) NOT NULL,
  `phone_2` varchar(20) NOT NULL,
  `phone_3` varchar(20) NOT NULL,
  `phone_4` varchar(20) NOT NULL,
  `phone_5` varchar(20) NOT NULL,
  `phone_6` varchar(20) NOT NULL,
  `contact_emails_title` varchar(100) NOT NULL,
  `email_1` varchar(100) NOT NULL,
  `email_2` varchar(100) NOT NULL,
  `email_3` varchar(100) NOT NULL,
  `email_4` varchar(100) NOT NULL,
  `email_5` varchar(100) NOT NULL,
  `email_6` varchar(100) NOT NULL,
  `contact_websites_title` varchar(100) NOT NULL,
  `website_1` text NOT NULL,
  `website_2` text NOT NULL,
  `website_3` text NOT NULL,
  `website_4` text NOT NULL,
  `contact_social_accounts_title` varchar(100) NOT NULL,
  `facebook_url_1` text NOT NULL,
  `facebook_url_2` text NOT NULL,
  `twiiter_url_1` text NOT NULL,
  `twiiter_url_2` text NOT NULL,
  `instagram_url_1` text NOT NULL,
  `instagram_url_2` text NOT NULL,
  `youtube_url_1` text NOT NULL,
  `youtube_url_2` text NOT NULL,
  `linkedin_url_1` text NOT NULL,
  `linkedin_url_2` text NOT NULL,
  `whatsapp_number_1` varchar(20) NOT NULL,
  `whatsapp_message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contacts`
--

INSERT INTO `tbl_contacts` (`contact_id`, `addresses_title`, `address_1`, `address_2`, `address_3`, `address_4`, `address_5`, `phones_title`, `phone_1`, `phone_2`, `phone_3`, `phone_4`, `phone_5`, `phone_6`, `contact_emails_title`, `email_1`, `email_2`, `email_3`, `email_4`, `email_5`, `email_6`, `contact_websites_title`, `website_1`, `website_2`, `website_3`, `website_4`, `contact_social_accounts_title`, `facebook_url_1`, `facebook_url_2`, `twiiter_url_1`, `twiiter_url_2`, `instagram_url_1`, `instagram_url_2`, `youtube_url_1`, `youtube_url_2`, `linkedin_url_1`, `linkedin_url_2`, `whatsapp_number_1`, `whatsapp_message`) VALUES
(1, 'Address', 'Plot 135, Kira Road\r\n(Opp. Kira Rd Police Station)\r\nP.O Box 3541 Kampala (U)', '', '', '', '', 'Phones', '+256 776 410 559', '+256 744 410 559', '', '', '', '', 'Emails', 'info@bpkarlassociates.com', '', '', '', '', '', 'Websites', 'www.bpkarlassociates.com', '', '', '', 'Social Media Accounts', 'http://www.facebook.com', 'http://www.facebook.com', 'http://www.twiiter.com', 'http://www.twiiter.com', 'http://www.instagram.com', 'http://www.instagram.com', 'http://www.youtube.com', 'http://www.youtube.com', 'http://www.linkedin.com', 'http://www.linkedin.com', '+256 776 410 559', 'Hello ADSUM CAPITAL i really need your help in terms of money...');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_headers`
--

CREATE TABLE `tbl_contact_headers` (
  `contact_header_id` int(11) NOT NULL,
  `contact_header_title` varchar(100) NOT NULL,
  `contact_header_background_image` varchar(100) NOT NULL,
  `contact_header_main_header` varchar(255) NOT NULL,
  `contact_header_main_description` text NOT NULL,
  `contact_header_form_title` varchar(100) NOT NULL,
  `contact_header_form_header` varchar(255) NOT NULL,
  `contact_header_form_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_headers`
--

INSERT INTO `tbl_contact_headers` (`contact_header_id`, `contact_header_title`, `contact_header_background_image`, `contact_header_main_header`, `contact_header_main_description`, `contact_header_form_title`, `contact_header_form_header`, `contact_header_form_description`) VALUES
(1, 'Contact Us', 'contact0.jpg', 'Contact Adsum for Tailored Financial Solutions.', 'Connect effortlessly with Adsum through our Contact Page. Whether you have inquiries about our services or need personalized financial guidance, our team is ready to assist you. Experience seamless communication and explore the financial solutions that align with your unique needs. Your journey to financial success starts with a simple contact.', 'Get In Touch', 'Call us or fill the form', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_messages`
--

CREATE TABLE `tbl_contact_messages` (
  `contact_message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `status` int(11) NOT NULL,
  `message_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_eligibility`
--

CREATE TABLE `tbl_eligibility` (
  `eligibility_id` int(11) NOT NULL,
  `eligibility_title` varchar(255) NOT NULL,
  `eligibility_description` text NOT NULL,
  `eligibility_icon` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faqs`
--

CREATE TABLE `tbl_faqs` (
  `faq_id` int(11) NOT NULL,
  `faq_question` varchar(255) NOT NULL,
  `faq_answer` text NOT NULL,
  `faq_status` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_faqs`
--

INSERT INTO `tbl_faqs` (`faq_id`, `faq_question`, `faq_answer`, `faq_status`, `date_created`) VALUES
(1, 'How quick will my credit be subsidized?', 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable.There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised. ', 'show', '2024-01-27 19:51:29'),
(2, 'What is outsourced financial support?', 't is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. ', '', '2024-01-27 19:51:29'),
(3, 'How long is an affirmed financing cost and credit offer substantial?', 'Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like). ', '', '2024-01-27 19:51:29'),
(4, 'What sorts of commercial enterprise financing do you offer?', 'It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. ', '', '2024-01-27 19:51:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faqs_headers`
--

CREATE TABLE `tbl_faqs_headers` (
  `faqs_header_id` int(11) NOT NULL,
  `faqs_header_title` varchar(100) NOT NULL,
  `faqs_header` varchar(255) NOT NULL,
  `faqs_description` text NOT NULL,
  `faqs_header_background_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_faqs_headers`
--

INSERT INTO `tbl_faqs_headers` (`faqs_header_id`, `faqs_header_title`, `faqs_header`, `faqs_description`, `faqs_header_background_image`) VALUES
(1, 'Faqs', 'Frequently asked questions', 'Frequently asked questions', '202402011706805913adsum.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_home_headers`
--

CREATE TABLE `tbl_home_headers` (
  `home_header_id` int(11) NOT NULL,
  `home_sub_header` varchar(255) NOT NULL,
  `home_main_header` varchar(255) NOT NULL,
  `home_main_background` varchar(100) NOT NULL,
  `home_button_text` varchar(100) NOT NULL,
  `home_button_url` text NOT NULL,
  `home_what_we_offer_title` varchar(100) NOT NULL,
  `home_what_we_offer_header` varchar(255) NOT NULL,
  `home_what_we_offer_description` text NOT NULL,
  `home_apply_process_title` varchar(100) NOT NULL,
  `home_apply_process_header` varchar(255) NOT NULL,
  `home_apply_process_description` text NOT NULL,
  `home_apply_process_background_image` varchar(100) NOT NULL,
  `home_quick_notes_title` varchar(100) NOT NULL,
  `home_quick_notes_header` varchar(255) NOT NULL,
  `home_quick_notes_description` text NOT NULL,
  `home_quick_notes_image` varchar(100) NOT NULL,
  `home_quick_notes_question_1` varchar(255) NOT NULL,
  `home_quick_notes_answer_1` text NOT NULL,
  `home_quick_notes_question_2` varchar(255) NOT NULL,
  `home_quick_notes_answer_2` text NOT NULL,
  `home_quick_notes_question_3` varchar(255) NOT NULL,
  `home_quick_notes_answer_3` text NOT NULL,
  `home_testimonials_title` varchar(100) NOT NULL,
  `home_testimonials_header` varchar(255) NOT NULL,
  `home_blogs_title` varchar(100) NOT NULL,
  `home_blogs_header` varchar(255) NOT NULL,
  `home_blogs_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_home_headers`
--

INSERT INTO `tbl_home_headers` (`home_header_id`, `home_sub_header`, `home_main_header`, `home_main_background`, `home_button_text`, `home_button_url`, `home_what_we_offer_title`, `home_what_we_offer_header`, `home_what_we_offer_description`, `home_apply_process_title`, `home_apply_process_header`, `home_apply_process_description`, `home_apply_process_background_image`, `home_quick_notes_title`, `home_quick_notes_header`, `home_quick_notes_description`, `home_quick_notes_image`, `home_quick_notes_question_1`, `home_quick_notes_answer_1`, `home_quick_notes_question_2`, `home_quick_notes_answer_2`, `home_quick_notes_question_3`, `home_quick_notes_answer_3`, `home_testimonials_title`, `home_testimonials_header`, `home_blogs_title`, `home_blogs_header`, `home_blogs_description`) VALUES
(1, 'Your Gateway to Financial Empowerment and Success!', 'Welcome to Adsum Capital', 'home0.jpg', 'Read More', 'about', 'What We Offer', 'Diverse Financial Solutions to Meet Your Unique Needs', 'At Adsum Capital, we tailor financial solutions to your unique needs. From personalized loans to strategic investments, our services empower your financial journey. Explore precision-crafted offerings with our commitment to excellence. Your goals are our priority at Adsum Capital.', 'Adsum Features', 'Here are four fictional features of Adsum', 'Embark on a seamless and hassle-free financial journey with Adsum Capital, where achieving your financial goals is made simple through our user-friendly four-step application process', '202402031707000988adsum.png', 'Adsum Loans Quick Overview', 'Empowering Your Financial Journey with Hassle-Free Solutions', 'Explore the simplicity and empowerment offered by Adsum Loans through this quick overview', '202402031707000865adsum.png', 'Range of Products', 'Offers various loan products tailored to diverse needs.', 'Application Process', 'Simple four-step process: Apply Online, Complete Form, Submit Form, Get Approved.', 'Adsum Promise', 'Partner with Adsum Loans for accessible and efficient financial assistance.', 'What Our Clients Say', 'Voices of Satisfaction and Success', 'Our Latest Blog Adventures', 'Navigating Finance with Expertise and Innovation', 'Stay informed and inspired with our latest blogs, offering insights into financial trends, expert tips, and relatable stories. Dive into a wealth of knowledge designed to empower your financial journey. Let us guide you with valuable insights for informed decisions and goal achievement.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_requirements`
--

CREATE TABLE `tbl_requirements` (
  `requirement_id` int(11) NOT NULL,
  `requirement_title` varchar(255) NOT NULL,
  `requirement_description` text NOT NULL,
  `requirement_icon` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services`
--

CREATE TABLE `tbl_services` (
  `service_id` int(11) NOT NULL,
  `service_title` varchar(255) NOT NULL,
  `service_sub_title` varchar(255) NOT NULL,
  `interest_rate` double NOT NULL,
  `service_description` text NOT NULL,
  `service_sub_description` text NOT NULL,
  `service_features_description` text NOT NULL,
  `service_image` varchar(100) NOT NULL,
  `service_sub_image` varchar(100) NOT NULL,
  `service_featured_image` varchar(100) NOT NULL,
  `service_interest_rates_title` varchar(100) NOT NULL,
  `show_featured_images` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services`
--

INSERT INTO `tbl_services` (`service_id`, `service_title`, `service_sub_title`, `interest_rate`, `service_description`, `service_sub_description`, `service_features_description`, `service_image`, `service_sub_image`, `service_featured_image`, `service_interest_rates_title`, `show_featured_images`, `date_created`) VALUES
(1, 'Adsum Personal Loan', 'Adsum Personal Loan', 7.5, ' Adsum Personal Loans redefine the borrowing experience, offering a \r\ntailored solution to meet your unique financial needs. Whether you\'re \r\nplanning a major life event, consolidating debt, or pursuing a personal \r\nproject, our loans are designed to provide the financial flexibility you\r\n require. With competitive rates and transparent terms, Adsum is your \r\ntrusted partner for turning aspirations into reality', 'Embark on a hassle-free loan journey with Adsum. Our user-friendly \r\napplication process ensures efficiency, while our dedicated team is \r\ncommitted to guiding you through every step. Enjoy the peace of mind \r\nthat comes with a personalized loan solution crafted to align with your \r\ngoals. Experience the difference with Adsum Personal Loans – where your \r\nfinancial aspirations take center stage.', '', '202402031706966469adsum.png', '202402031706966501adsum.png', '202402031706966572adsum.png', 'Interest Rates', 0, '2024-01-27 14:27:38'),
(2, 'Adsum Business Loan', 'Adsum Business Loan', 11.65, ' Adsum Business Loans are crafted to fuel the growth and success of your \r\nenterprise. Whether you\'re expanding operations, investing in \r\ntechnology, or navigating cash flow challenges, Adsum provides tailored \r\nbusiness financing solutions. Our commitment to supporting your business\r\n aspirations is reflected in competitive rates, flexible terms, and a \r\nstreamlined application process, making Adsum the strategic financial \r\npartner your business deserves.', 'Adsum Business Loans are crafted to fuel the growth and success of your \r\nenterprise. Whether you\'re expanding operations, investing in \r\ntechnology, or navigating cash flow challenges, Adsum provides tailored \r\nbusiness financing solutions. Our commitment to supporting your business\r\n aspirations is reflected in competitive rates, flexible terms, and a \r\nstreamlined application process, making Adsum the strategic financial \r\npartner your business deserves.', '', '202402031706968400adsum.png', '202402031706968441adsum.png', '202402031706968479adsum.png', 'Interest Rates', 0, '2024-01-27 14:55:07'),
(3, 'Adsum Education Loan', 'Adsum Education Loan', 7.75, ' Adsum Education Loans open the doors to academic pursuits without \r\nfinancial constraints. Tailored to meet the diverse needs of students \r\nand their families, our education loans cover tuition, living expenses, \r\nand more. At Adsum, we believe in the power of education, and our \r\ncommitment is reflected in competitive interest rates, flexible \r\nrepayment options, and a straightforward application process. Invest in \r\nyour future with Adsum Education Loans.', 'Embark on your educational journey with confidence through Adsum\'s \r\nEducation Loan services. Our team understands the financial \r\nconsiderations associated with education, offering a supportive and \r\ntransparent loan experience. With Adsum, you can focus on your studies \r\nwhile we take care of the financial aspects. Explore the Adsum Advantage\r\n for education financing that aligns with your ambitions. Choose Adsum –\r\n where your academic dreams find financial support.', '', '202402031706968593adsum.png', '202402031706968636adsum.png', '202402031706968681adsum.png', 'Interest Rates', 0, '2024-01-27 14:55:07'),
(5, 'Adsum Home Improvement Loan', 'Adsum Home Improvement Loan', 12.2, 'Transform your living space with Adsum\'s Home Improvement Loan. Tailored\r\n for renovations, upgrades, or additions, our loan provides the \r\nfinancial flexibility you need to create your dream home.', '<p>Elevate your living experience hassle-free with Adsum\'s Home Improvement\r\n Loan. Benefit from competitive rates and expert guidance throughout \r\nyour renovation journey. Choose Adsum for a home that reflects your \r\nvision.</p>', '', '202402031706968827adsum.png', '202402031706968872adsum.png', '202402031706968911adsum.png', 'Interest rate', 0, '2024-02-01 00:38:26'),
(6, 'Adsum Auto Loan', 'Adsum Auto Loan', 9.3, 'Hit the road with Adsum\'s Auto Loan – your key to driving the car of \r\nyour dreams. Whether it\'s a new purchase or refinancing an existing \r\nloan, our tailored solutions and competitive rates make vehicle \r\nownership a smooth ride.', '<p>Navigate the road to car ownership seamlessly with Adsum\'s Auto Loan. \r\nOur team ensures a straightforward application process and personalized \r\nsupport. Experience the joy of driving with Adsum by your side.</p>', '', '202402031706968976adsum.png', '202402031706969007adsum.png', '202402031706969042adsum.png', 'Interest rate', 0, '2024-02-01 00:42:09'),
(7, 'Adsum Small Business Expansion Loan', 'Adsum Small Business Expansion Loan', 8.9, 'Fuel the growth of your small business with Adsum\'s Expansion Loan. \r\nWhether it\'s scaling operations, marketing initiatives, or adding \r\ninventory, our loan is designed to meet the unique needs of small \r\nenterprises.', '<p>Propel your small business to new heights with Adsum\'s Expansion Loan. \r\nEnjoy flexible terms, competitive rates, and personalized guidance from \r\nour team. Choose Adsum for financing that aligns with your \r\nentrepreneurial vision.</p>', '', '202402031706976195adsum.png', '202402031706976240adsum.png', '202402031706976336adsum.png', 'Interest rate', 0, '2024-02-01 00:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services_headers`
--

CREATE TABLE `tbl_services_headers` (
  `service_header_id` int(11) NOT NULL,
  `service_header_title` varchar(100) NOT NULL,
  `service_header` varchar(255) NOT NULL,
  `service_header_background_image` varchar(100) NOT NULL,
  `service_header_description` text NOT NULL,
  `service_header_eligibility_title` varchar(100) NOT NULL,
  `service_header_requirements_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services_headers`
--

INSERT INTO `tbl_services_headers` (`service_header_id`, `service_header_title`, `service_header`, `service_header_background_image`, `service_header_description`, `service_header_eligibility_title`, `service_header_requirements_title`) VALUES
(1, 'Our Services', 'Come to our services, and let\'s get it quick done.', '202402011706779240adsum.jpg', '', 'Eligibility Criteria', 'Documents Required');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonials`
--

CREATE TABLE `tbl_testimonials` (
  `testimonial_id` int(11) NOT NULL,
  `client_name` varchar(50) NOT NULL,
  `client_rol` varchar(255) NOT NULL,
  `client_image` varchar(50) NOT NULL,
  `testimonial` text NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_testimonials`
--

INSERT INTO `tbl_testimonials` (`testimonial_id`, `client_name`, `client_rol`, `client_image`, `testimonial`, `date_created`) VALUES
(1, 'Musinguzi Emma', 'Small Business Owner', 'client_avt.png', 'Adsum Capital\'s personalized loans fueled my business expansion seamlessly. Highly recommended for their understanding and efficient process!', '2024-01-31 23:39:09'),
(2, 'Agaba Arnold', 'Investor', 'client_avt.png', 'Adsum Capital transformed my wealth management. Their strategic solutions increased returns significantly. Trustworthy, reliable, and a pleasure to work with.', '2024-01-31 23:39:09'),
(3, 'Luguza John', 'Financial Planning Client', 'client_avt.png', 'Adsum Capital understood my financial goals, crafting a tailored plan that reflects their commitment to excellence. Now, I have a clear roadmap for a secure financial future.', '2024-01-31 23:39:09'),
(4, 'Naluyima Emily', 'First-time Homebuyer', 'client_avt.png', 'Securing a mortgage with Adsum Capital was stress-free. Their clear guidance instilled confidence. Now a happy homeowner, I\'m grateful to Adsum!', '2024-01-31 23:39:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `user_access` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `security_key` varchar(50) NOT NULL,
  `user_image` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_registered` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `user_access`, `username`, `security_key`, `user_image`, `full_name`, `password`, `date_registered`) VALUES
(4, 1, 'admin', 'admin123', '202308041691147600recimg.JPG', 'Administrator', '0192023a7bbd73250516f069df18b500', '2023-08-02 07:49:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vission_and_mission`
--

CREATE TABLE `tbl_vission_and_mission` (
  `vission_id` int(11) NOT NULL,
  `vission_title` varchar(100) NOT NULL,
  `vission_description` text NOT NULL,
  `vission_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vission_and_mission`
--

INSERT INTO `tbl_vission_and_mission` (`vission_id`, `vission_title`, `vission_description`, `vission_image`, `date_created`) VALUES
(1, 'Our Vision', 'At Adsum, our vision is to be the catalyst for positive change in \r\nfinancial landscapes. We aspire to elevate financial futures by \r\nproviding innovative and personalized solutions. Guided by integrity, \r\ntransparency, and a client-centric approach, we envision a world where \r\nindividuals and businesses thrive, empowered by their financial journey \r\nwith Adsum.', '202402011706812103adsum.png', '2024-01-27 12:34:37'),
(2, 'Our Mission', 'At Adsum, our mission is to empower individuals and businesses on their \r\nunique financial journeys. We strive to achieve this by providing \r\ntailored solutions that prioritize transparency, education, and \r\nunwavering support. Our dedicated team is committed to navigating the \r\ncomplexities of personal and business finance, ensuring that every \r\ninteraction reflects our core values of integrity, innovation, and \r\nclient satisfaction. With Adsum, your financial success is our \r\nunwavering commitment.', '202402011706812262adsum.jpg', '2024-01-27 12:34:37'),
(3, 'Our Purpose', 'At Adsum, our purpose goes beyond financial transactions; it\'s about \r\nenabling dreams and transforming lives. We exist to create meaningful \r\nimpact by providing innovative and personalized financial solutions. \r\nThrough our commitment to excellence, integrity, and client empowerment,\r\n we aim to be the driving force behind the realization of aspirations, \r\nfostering positive change in the financial well-being of individuals and\r\n businesses alike.', '202402011706812585adsum.jpg', '2024-01-27 12:34:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  ADD PRIMARY KEY (`about_id`);

--
-- Indexes for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  ADD PRIMARY KEY (`blog_id`);

--
-- Indexes for table `tbl_blog_categories`
--
ALTER TABLE `tbl_blog_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_blog_comments`
--
ALTER TABLE `tbl_blog_comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `tbl_blog_headers`
--
ALTER TABLE `tbl_blog_headers`
  ADD PRIMARY KEY (`blog_header_id`);

--
-- Indexes for table `tbl_contacts`
--
ALTER TABLE `tbl_contacts`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `tbl_contact_headers`
--
ALTER TABLE `tbl_contact_headers`
  ADD PRIMARY KEY (`contact_header_id`);

--
-- Indexes for table `tbl_contact_messages`
--
ALTER TABLE `tbl_contact_messages`
  ADD PRIMARY KEY (`contact_message_id`);

--
-- Indexes for table `tbl_eligibility`
--
ALTER TABLE `tbl_eligibility`
  ADD PRIMARY KEY (`eligibility_id`);

--
-- Indexes for table `tbl_faqs`
--
ALTER TABLE `tbl_faqs`
  ADD PRIMARY KEY (`faq_id`);

--
-- Indexes for table `tbl_faqs_headers`
--
ALTER TABLE `tbl_faqs_headers`
  ADD PRIMARY KEY (`faqs_header_id`);

--
-- Indexes for table `tbl_home_headers`
--
ALTER TABLE `tbl_home_headers`
  ADD PRIMARY KEY (`home_header_id`);

--
-- Indexes for table `tbl_requirements`
--
ALTER TABLE `tbl_requirements`
  ADD PRIMARY KEY (`requirement_id`);

--
-- Indexes for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `tbl_services_headers`
--
ALTER TABLE `tbl_services_headers`
  ADD PRIMARY KEY (`service_header_id`);

--
-- Indexes for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  ADD PRIMARY KEY (`testimonial_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_vission_and_mission`
--
ALTER TABLE `tbl_vission_and_mission`
  ADD PRIMARY KEY (`vission_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  MODIFY `about_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  MODIFY `blog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_blog_categories`
--
ALTER TABLE `tbl_blog_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_blog_comments`
--
ALTER TABLE `tbl_blog_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_blog_headers`
--
ALTER TABLE `tbl_blog_headers`
  MODIFY `blog_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contacts`
--
ALTER TABLE `tbl_contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contact_headers`
--
ALTER TABLE `tbl_contact_headers`
  MODIFY `contact_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contact_messages`
--
ALTER TABLE `tbl_contact_messages`
  MODIFY `contact_message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_eligibility`
--
ALTER TABLE `tbl_eligibility`
  MODIFY `eligibility_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_faqs`
--
ALTER TABLE `tbl_faqs`
  MODIFY `faq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_faqs_headers`
--
ALTER TABLE `tbl_faqs_headers`
  MODIFY `faqs_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_home_headers`
--
ALTER TABLE `tbl_home_headers`
  MODIFY `home_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_requirements`
--
ALTER TABLE `tbl_requirements`
  MODIFY `requirement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_services`
--
ALTER TABLE `tbl_services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_services_headers`
--
ALTER TABLE `tbl_services_headers`
  MODIFY `service_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  MODIFY `testimonial_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_vission_and_mission`
--
ALTER TABLE `tbl_vission_and_mission`
  MODIFY `vission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
