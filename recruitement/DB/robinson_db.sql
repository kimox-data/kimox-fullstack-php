-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 17, 2025 at 08:38 AM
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
-- Database: `robinson_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about`
--

CREATE TABLE `tbl_about` (
  `about_id` int(11) NOT NULL,
  `about_top_title` varchar(255) NOT NULL,
  `about_main_title` varchar(255) NOT NULL,
  `about_main_description` text NOT NULL,
  `about_sub_description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `about_button_text` varchar(100) NOT NULL,
  `about_button_url` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about`
--

INSERT INTO `tbl_about` (`about_id`, `about_top_title`, `about_main_title`, `about_main_description`, `about_sub_description`, `image`, `about_button_text`, `about_button_url`) VALUES
(1, 'About Robinson Recruitment', 'Empowering Careers, Connecting Global Talent', '<p><b>COMPANY OVERVIEW </b></p><p align=\"justify\">Robinson Recruitment Solutions (RRS) is a registered labour export and international placement agency with origin in Uganda, with growth aspiration regionally, with a boundless geographical spread. At RRS, we identify, recruit competent, skilled, and reliable employable resources who are keen to cease employment opportunities in diverse parts of the World. RRS is steadfast to linking individuals with employment opportunities to create an interplay for employers and prospective employees achieve their ambition and vision. We display an agile outlook towards the 21st-century and the next generation challenges of unemployment.</p>', '<!-- <div align=\"justify\">RRS operational excellence is our superintendent principle, ensuring unmatched services delivery with our partners, clients and existing prospective talent from diverse outfit. We take pride in cultivating global partnerships, extending our reach and impact to different parts of the world. Our focus is to consolidate presence with our partners in the Finland, Luxembourg, United Kingdom, Canada, United States, UAE, and the Scandinavian nations of Sweden, Norway, and Denmark. This extensive network will position RRS as leaders, providing innovative solutions and elevating the recruitment experience.<br></div><div align=\"justify\">Our team of experienced recruiters is committed to providing personalized service and support to ensure a seamless and rewarding experience for all parties involved. Whether you need a large workforce solution, we provide you hard working, reliable, flexible and scalable personnel for all your work requirements. We identify and recruit competent and skilled Ugandans to take up the lucrative opportunities abroad. Our quest towards the presence in the international market remain a foundation of RRS intentions and remains the foundation of our continued growth and success and our focus extends beyond borders, navigating regulatory landscapes and ensuring compliance with international labour laws. If you are eager to be part of a transformative journey in workforce dynamics, RRS invites you to explore opportunities that transcend borders and redefine the future of global talent acquisition.</div> -->', 'about-main.jpg', 'Read More', 'about');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_header`
--

CREATE TABLE `tbl_about_header` (
  `about_header_id` int(11) NOT NULL,
  `about_header_title` varchar(100) NOT NULL,
  `about_header_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_about_header`
--

INSERT INTO `tbl_about_header` (`about_header_id`, `about_header_title`, `about_header_image`) VALUES
(1, 'About Us', 'bg-01.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appointments`
--

CREATE TABLE `tbl_appointments` (
  `appointment_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone_number` varchar(30) NOT NULL,
  `email` text NOT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `message` text NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_appointments`
--

INSERT INTO `tbl_appointments` (`appointment_id`, `full_name`, `phone_number`, `email`, `date`, `time`, `message`, `date_created`) VALUES
(1, 'Hakim Buyondo', '+256788015374', 'hakimbuyondo@gmail.com', '2024-04-23', '11:11:00', 'redirect', '2024-04-12 21:55:19'),
(2, 'Administrator Hakim', '+256788015374', 'hakimbuyondo@gmail.com', '2024-04-22', '13:30:00', 'insert_data', '2024-04-12 21:56:47'),
(3, '', '', '', '0000-00-00', '00:00:00', '', '2025-09-05 00:59:30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attributes`
--

CREATE TABLE `tbl_attributes` (
  `attribute_id` int(11) NOT NULL,
  `attribute_title` varchar(255) NOT NULL,
  `attribute_description` text NOT NULL,
  `attribute_bg_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_attributes`
--

INSERT INTO `tbl_attributes` (`attribute_id`, `attribute_title`, `attribute_description`, `attribute_bg_image`, `date_created`) VALUES
(15, 'Expertise', '<p align=\"justify\">Robinson Recruitment will specialize Labor export to UAE with intentions to penetrate latent virgin geographical spread in USA, Canada, and Europe among others with extensive knowledge and experience in international recruitment.<br></p>', 'attributes.png', '2024-05-25 11:32:38'),
(16, 'Personalized Service', '<p align=\"justify\">We offer tailored recruitment solutions to meet the unique needs ofeach client and candidate.<br></p>', 'attributes.png', '2024-05-25 11:34:19'),
(17, 'Proven Track Record', '<p align=\"justify\">Our successful placements and client testimonials demonstrate oureffectiveness and commitment to delivering results.<br></p>', 'attributes.png', '2024-05-25 11:35:04'),
(18, 'Compliance', '<p align=\"justify\">We ensure strict adherence to local and international laws, regulations, andethical standards in recruitment.<br></p>', 'attributes.png', '2024-05-25 11:35:42'),
(19, 'Global Network', '<p align=\"justify\">Our extensive network of contacts and partners enables us to source top talent and provide comprehensive support.<br></p>', 'attributes.png', '2024-05-25 11:36:23'),
(20, 'Candidate Care', '<p align=\"justify\">We prioritize candidate well-being, offering guidance and support throughout the recruitment and deployment process.<br></p>', 'attributes.png', '2024-05-25 11:37:21'),
(21, 'Client Focus', '<p align=\"justify\">Our dedicated team works closely with clients to understand their specific requirements and deliver targeted solutions.<br></p>', 'attributes.png', '2024-05-25 11:37:56'),
(22, 'Innovative Solutions', '<p align=\"justify\">We stay up to date with industry trends and best practices, offering creative and effective recruitment strategies.<br></p>', 'attributes.png', '2024-05-25 11:38:34'),
(23, 'Transparency', '<p align=\"justify\">We maintain open communication and transparency throughout the entire recruitment process.<br></p>', 'attributes.png', '2024-05-25 11:39:09'),
(24, 'Commitment to Quality', '<p align=\"justify\">Our goal is to build long-term relationships with clients and candidates, ensuring exceptional service and outcomes.<br></p>', 'attributes.png', '2024-05-25 11:39:48');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attribute_header`
--

CREATE TABLE `tbl_attribute_header` (
  `attribute_header_id` int(11) NOT NULL,
  `header_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL,
  `attribute_top_title` varchar(100) NOT NULL,
  `attribute_main_title` varchar(255) NOT NULL,
  `attribute_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_attribute_header`
--

INSERT INTO `tbl_attribute_header` (`attribute_header_id`, `header_title`, `header_bg`, `attribute_top_title`, `attribute_main_title`, `attribute_description`) VALUES
(1, 'Our Ten Attributes', '202405251716635964robiAttributes.jpg', 'Our Ten Attributes', 'Ten Attributes Of (RRS) On Recruitment', '<div align=\"justify\">At Robinson Recruitment Services (RRS), our approach to recruitment is \r\ndefined by a set of core attributes that ensure we provide exceptional \r\nservice to both clients and candidates. These attributes represent our \r\ncommitment to excellence, innovation, and personalized service in the \r\nrecruitment industry. By leveraging our extensive expertise, rigorous \r\nscreening processes, and deep industry insights, we consistently match \r\ntop-tier talent with the right opportunities. Below, we detail the ten \r\nkey attributes that underpin our recruitment philosophy and drive our \r\nsuccess in helping businesses and professionals thrive.</div>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_benefits`
--

CREATE TABLE `tbl_benefits` (
  `benefit_id` int(11) NOT NULL,
  `benefit` text NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_benefits`
--

INSERT INTO `tbl_benefits` (`benefit_id`, `benefit`, `date_created`) VALUES
(1, 'Free Meals ', '2024-03-21 14:52:16'),
(3, 'Free Accomodation ', '2024-03-21 14:52:16'),
(4, 'Free Hralth Insurance', '2024-03-21 14:52:16'),
(5, 'Free Transport & Uniforms ', '2024-03-21 14:52:16'),
(6, 'Free Return Air Ticket after 2 years. ', '2024-03-21 14:52:16'),
(7, 'Valid Covid-19 Certificate ', '2024-03-21 14:52:16'),
(8, 'Valid Interpol Certificate', '2024-03-21 14:52:16'),
(9, 'Yellow Fever Certificate ', '2024-03-21 14:52:16');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blogs`
--

CREATE TABLE `tbl_blogs` (
  `blog_id` int(11) NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `blog_description` text NOT NULL,
  `blog_image` varchar(100) NOT NULL,
  `blog_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blogs`
--

INSERT INTO `tbl_blogs` (`blog_id`, `blog_title`, `blog_description`, `blog_image`, `blog_date`, `date_created`) VALUES
(1, 'Navigating Remote Work: Tips for Success', 'Explore strategies for thriving in a remote work environment, from maintaining productivity to fostering team collaboration.', 'blog-01.jpg', '2024-04-08', '2024-02-19 19:52:39'),
(2, 'The Future of Work: Trends to Watch', 'Discover emerging trends shaping the future of work, including remote work, automation, and the gig economy.', 'blog-02.jpg', '2024-02-21', '2024-02-19 19:52:39'),
(3, 'Mastering the Art of Networking', 'Learn effective networking strategies to expand your professional connections and advance your career.', 'blog-03.jpg', '2024-04-03', '2024-02-19 19:52:39'),
(4, 'Resume Writing 101: Crafting a Winning Resume', 'Get expert tips for creating a standout resume that highlights your skills and experiences to potential employers.', 'blog-04.jpg', '2024-02-13', '2024-02-19 19:52:39'),
(5, 'Interview Success: Strategies for Acing Your Job Interview', 'Prepare for your next job interview with confidence by mastering proven interview techniques and strategies.', 'blog-05.jpg', '2024-04-04', '2024-02-19 19:52:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blogs_header`
--

CREATE TABLE `tbl_blogs_header` (
  `blogs_header_id` int(11) NOT NULL,
  `blogs_top_title` varchar(100) NOT NULL,
  `blogs_main_title` varchar(255) NOT NULL,
  `blogs_top_featured_header_1` varchar(100) NOT NULL,
  `blogs_top_featured_header_2` varchar(100) NOT NULL,
  `blogs_top_featured_header_3` varchar(100) NOT NULL,
  `blogs_background_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_blogs_header`
--

INSERT INTO `tbl_blogs_header` (`blogs_header_id`, `blogs_top_title`, `blogs_main_title`, `blogs_top_featured_header_1`, `blogs_top_featured_header_2`, `blogs_top_featured_header_3`, `blogs_background_image`) VALUES
(1, 'Explore Our Latest Blogs', 'Stay', 'Informed with Our Updates', 'Inspired with Our Blogs', '', 'blogs.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_comments`
--

CREATE TABLE `tbl_comments` (
  `comment_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `section` varchar(100) NOT NULL,
  `item_id` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_comments`
--

INSERT INTO `tbl_comments` (`comment_id`, `name`, `email`, `comment`, `section`, `item_id`, `status`, `date_created`) VALUES
(5, 'Charlize Theron', 'elen@gmail.com', 'Their personalized approach ensured that my career aspirations were fully realized. Highly recommend!', 'JOBS', 5, 1, '2024-06-02'),
(6, 'Sarah Johnson', 'info@bpkarlassociates.com', 'Robinson Recruitment made the recruitment process seamless and stress-free.', 'JOBS', 5, 1, '2024-06-02'),
(7, 'Kagonyera Frank', 'info@bpkarlassociates.comd', 'They truly went above and beyond to ensure we found the perfect candidate for our finance team.', 'JOBS', 5, 1, '2024-06-02'),
(8, 'Lugonvu Daniel', 'info@bpkarlassociates.com', 'They delivered candidates who were highly skilled and a great cultural fit. Highly recommend!', 'JOBS', 5, 1, '2024-06-02'),
(9, 'Mulondo Jovia', 'info@bpkarlassociates.comd', 'Robinson Recruitment\'s dedication and expertise helped us find top-tier talent that perfectly fit our needs.', 'JOBS', 5, 1, '2024-06-02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_header`
--

CREATE TABLE `tbl_contact_header` (
  `contact_header_id` int(11) NOT NULL,
  `main_header` varchar(255) NOT NULL,
  `address_title` varchar(100) NOT NULL,
  `phones_title` varchar(100) NOT NULL,
  `emails_title` varchar(100) NOT NULL,
  `contact_form_top_header` varchar(255) NOT NULL,
  `contact_form_main_header` varchar(255) NOT NULL,
  `contact_form_button_text` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact_header`
--

INSERT INTO `tbl_contact_header` (`contact_header_id`, `main_header`, `address_title`, `phones_title`, `emails_title`, `contact_form_top_header`, `contact_form_main_header`, `contact_form_button_text`, `header_bg`) VALUES
(1, 'Contact', 'Location', 'Phone Contacts', 'Email Addresses', 'Contact us', 'Get In Touch', 'Send Message', '202404101712764216robicontact.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact_messages`
--

CREATE TABLE `tbl_contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_number` varchar(30) NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employers`
--

CREATE TABLE `tbl_employers` (
  `employer_id` int(11) NOT NULL,
  `employer_name` varchar(255) NOT NULL,
  `employer_email` varchar(255) NOT NULL,
  `employer_phone` varchar(50) NOT NULL,
  `employer_address` text NOT NULL,
  `employer_description` text NOT NULL,
  `employer_logo` varchar(100) NOT NULL,
  `country` text NOT NULL,
  `employer_contacts` int(11) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_employers`
--

INSERT INTO `tbl_employers` (`employer_id`, `employer_name`, `employer_email`, `employer_phone`, `employer_address`, `employer_description`, `employer_logo`, `country`, `employer_contacts`, `date_created`) VALUES
(1, 'EuroTech Solutions Ltd.', 'info@eurotechsolutions.eu', '+44 20 1234 5678', '123 High Street, London, UK', 'EuroTech Solutions Ltd. is a leading technology firm based in London, \r\nUnited Kingdom. Specializing in software development and IT solutions, \r\nwe leverage cutting-edge technologies and innovative strategies to \r\ndeliver bespoke solutions tailored to the unique needs of our clients \r\nacross Europe. With a proven track record of excellence and a commitment\r\n to client satisfaction, EuroTech Solutions Ltd. stands at the forefront\r\n of the digital revolution, driving innovation and transformation in the\r\n technology sector.', 'employer-0.jpg', 'United Kingdom', 0, '2024-04-07'),
(2, 'Alpine Finance Group', 'contact@alpinefinancegroup.ch', '+41 22 9876 5432', '456 Mountain View Road, Zurich, Switzerland', 'Alpine Finance Group, headquartered in Zurich, Switzerland, is a trusted\r\n name in the financial services industry. As a leading provider of \r\ninvestment and advisory services, we empower individuals and businesses \r\nto achieve their financial goals with confidence and clarity. Our team \r\nof seasoned professionals combines expertise with personalized service \r\nto deliver innovative solutions and superior outcomes for our clients \r\nacross Europe.', 'employer-1.jpg', 'Switzerland', 0, '2024-04-07'),
(4, 'Nordic Pharma AG', 'contact@nordicpharma.de', '+49 30 8765 4321', '789 Pharma Street, Berlin, Germany', '<p>Nordic Pharma AG, headquartered in Berlin, Germany, is a renowned \r\npharmaceutical company dedicated to improving global health through \r\ninnovation and excellence. With a diverse portfolio of high-quality \r\nhealthcare products, we serve patients and healthcare professionals \r\nacross Europe with integrity and compassion. Committed to scientific \r\nrigor and ethical principles, Nordic Pharma AG is a trusted partner in \r\nhealthcare innovation and patient care.</p>', '202404081712548094robiemployers.jpg', 'Germany', 0, '2024-04-08'),
(5, 'French Fashion Group', 'info@frenchfashiongroup.fr', '+33 1 2345 6789', '101 Rue de la Mode, Paris, France', '<p>French Fashion Group, headquartered in Paris, France, is a prestigious \r\nconglomerate at the forefront of the global fashion industry. With an \r\nillustrious history and a portfolio of iconic luxury brands, we shape \r\nthe future of style and elegance in Europe and beyond. Committed to \r\ncreativity and craftsmanship, French Fashion Group celebrates the \r\nartistry of fashion while embracing innovation and sustainability to \r\ncreate a more beautiful world.</p>', '202404081712548221robiemployers.jpeg', 'France', 0, '2024-04-08'),
(6, 'Italian Automotive Solutions', 'info@italianautomotive.it', '+39 02 3456 7890', '123 Autostrada Avenue, Milan, Italy', '<p>Italian Automotive Solutions, headquartered in Milan, Italy, is a \r\nleading provider of automotive engineering and manufacturing services. \r\nWith a legacy of excellence and a passion for innovation, we collaborate\r\n with automotive companies across Europe to develop cutting-edge \r\nsolutions that drive industry advancement and shape the future of \r\nmobility. Committed to quality, reliability, and sustainability, Italian\r\n Automotive Solutions is a trusted partner in automotive excellence.</p>', '202404081712548315robiemployers.jpg', 'Italy', 0, '2024-04-08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employers_header`
--

CREATE TABLE `tbl_employers_header` (
  `companies_header_id` int(11) NOT NULL,
  `header_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL,
  `employers_top_title` varchar(100) NOT NULL,
  `employers_main_title` varchar(255) NOT NULL,
  `employers_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_employers_header`
--

INSERT INTO `tbl_employers_header` (`companies_header_id`, `header_title`, `header_bg`, `employers_top_title`, `employers_main_title`, `employers_description`) VALUES
(1, 'Employers', 'employers.png', 'Our Valued Employers', 'Learn About the Companies We Proudly Serve', '<div align=\"justify\">Discover the esteemed companies that have entrusted us with their recruitment needs. From small businesses to multinational corporations, our diverse portfolio of employers showcases our ability to meet the hiring requirements of organizations across various industries. Explore our list of valued employers and learn why they choose Robinson Recruitment as their trusted recruitment partner.</div>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(11) NOT NULL,
  `legend_title` varchar(255) NOT NULL,
  `legend_description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`gallery_id`, `legend_title`, `legend_description`, `image`, `date_created`) VALUES
(4, ' MR. ROBINSON BERNARD [MAGULU, FCCA, CPA]  Founder & Chief Executive Officer', '<p>MR. ROBINSON BERNARD [MAGULU, FCCA, CPA]&nbsp; Founder &amp; Chief Executive Officer<br></p>', '202404171713355299robigallery.jpg', '2024-04-17'),
(5, 'MR. BUYONDO ABDUL HAKIM, Websites and Systems Developer', '<p>MR. BUYONDO ABDUL HAKIM, Websites and Systems Developer<br></p>', '202404171713355506robigallery.jpg', '2024-04-17'),
(6, 'Ms. JOSEPHINE M. KABAGA', '<div>\r\n                                <h4 class=\"h5\"><span><span style=\"font-weight: normal;\">Shareholder/Director: Governance, Risk and Compliance Robinson Recruitment Solutions</span></span><span style=\"font-weight: normal;\">\r\n                            </span></h4></div><p></p>', '202405281716890202robigallery.png', '2024-05-28'),
(7, 'Mr. JOSEPH SENFUKA', '<div>\r\n                                <h4 class=\"h5\"><span><span style=\"font-weight: normal;\">Chief Finance Officer (CFO) Technical Manager for Robinson Recruitment Solutions</span></span><span style=\"font-weight: normal;\">\r\n                            </span></h4></div><p></p>', '202405281716890321robigallery.png', '2024-05-28'),
(8, 'Mr. GEORGE OKELLO OPIO', '<div>\r\n                                <h4 class=\"h5\"><span style=\"font-weight: normal;\">Chief Executive Officer cum Executive Director and Senior Technical Consultant for Robinson Recruitm</span>\r\n                            </h4></div><p></p>', '202405281716890365robigallery.png', '2024-05-28'),
(9, 'Mr. ARTHUR ANANTHAN', '<div>\r\n                                <h4 class=\"h5\"><span style=\"font-weight: normal;\">Sales and Marketing Manager for Robinson Recruitment Solutions</span>\r\n                            </h4></div><p></p>', '202405281716890397robigallery.png', '2024-05-28'),
(10, 'Mr. STEPHEN KYASA', '<div>\r\n                                <h4 class=\"h5\"><span style=\"font-weight: normal;\">Head of Operations for Robinson Recruitment Solutions</span>\r\n                            </h4></div><p></p>', '202405281716890430robigallery.png', '2024-05-28'),
(11, 'Ms. ANISHA NABUNYA', '<div>\r\n                                <h4 class=\"h5\"><span style=\"font-weight: normal;\">AI and Innovations Strategist/Manager for Robinson Recruitment Solutions</span>\r\n                            </h4></div><p></p>', '202405301717077501robigallery.jpeg', '2024-05-28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery_header`
--

CREATE TABLE `tbl_gallery_header` (
  `gallery_header_id` int(11) NOT NULL,
  `main_header` varchar(255) NOT NULL,
  `sub_header` varchar(255) NOT NULL,
  `header_bg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery_header`
--

INSERT INTO `tbl_gallery_header` (`gallery_header_id`, `main_header`, `sub_header`, `header_bg`) VALUES
(1, 'Gallery', 'Gallery', '202404071712527011robigall.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_history`
--

CREATE TABLE `tbl_history` (
  `history_id` int(11) NOT NULL,
  `history_title` varchar(100) NOT NULL,
  `history_description` text NOT NULL,
  `date_of_event` date DEFAULT NULL,
  `history_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_history`
--

INSERT INTO `tbl_history` (`history_id`, `history_title`, `history_description`, `date_of_event`, `history_image`, `date_created`) VALUES
(1, 'Founding of the Company', '<div align=\"justify\">The inception of our company marks the beginning of our journey, laying the foundation for our vision and values.</div>', '2010-02-01', 'history0.jpg', '2024-02-20 12:55:15'),
(2, 'Expansion into New Markets', '<div align=\"justify\">We ventured into new markets, broadening our reach and establishing a presence beyond our initial location.</div>', '2013-02-02', 'history1.jpg', '2024-02-20 12:55:15'),
(3, 'Acquisition of Key Partnerships', '<div align=\"justify\">We solidified strategic partnerships with key stakeholders, enhancing collaboration and driving mutual success.</div>', '2015-02-03', 'history2.jpg', '2024-02-20 12:55:15'),
(4, 'Milestone Achievement in Sales', '<div align=\"justify\">Achieved a significant milestone in sales, demonstrating our team\'s dedication and effectiveness in serving our clients.</div>', '2017-02-04', 'history3.jpg', '2024-02-20 12:55:15'),
(5, 'Recognition for Innovation', '<div align=\"justify\">Received industry recognition for our innovative solutions and \r\ncommitment to excellence, further establishing our reputation in the \r\nmarket.</div>', '2019-02-05', 'history4.jpg', '2024-02-20 12:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_home_header`
--

CREATE TABLE `tbl_home_header` (
  `home_header_id` int(11) NOT NULL,
  `home_top_header` varchar(255) NOT NULL,
  `home_main_header` varchar(255) NOT NULL,
  `home_featured_header_1` varchar(100) NOT NULL,
  `home_featured_header_2` varchar(100) NOT NULL,
  `home_button_text` varchar(100) NOT NULL,
  `home_button_url` varchar(100) NOT NULL,
  `home_background_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_home_header`
--

INSERT INTO `tbl_home_header` (`home_header_id`, `home_top_header`, `home_main_header`, `home_featured_header_1`, `home_featured_header_2`, `home_button_text`, `home_button_url`, `home_background_image`) VALUES
(1, 'Connecting Ugandan Talent with Global Opportunities', 'Welcome to Robinson Recruitment', 'Solutions', 'Agency', 'Read more', 'about', '3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_how_we_work_headers`
--

CREATE TABLE `tbl_how_we_work_headers` (
  `how_we_work_id` int(11) NOT NULL,
  `how_we_work_title` varchar(100) NOT NULL,
  `how_we_work_bg_image` varchar(100) NOT NULL,
  `how_we_work_counter_bg_image` varchar(100) NOT NULL,
  `placements_number` int(11) NOT NULL,
  `placements_text` varchar(100) NOT NULL,
  `partners_number` int(11) NOT NULL,
  `partners_text` varchar(100) NOT NULL,
  `jobs_number` int(11) NOT NULL,
  `jobs_text` varchar(100) NOT NULL,
  `destinations_number` int(11) NOT NULL,
  `destinations_text` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_how_we_work_headers`
--

INSERT INTO `tbl_how_we_work_headers` (`how_we_work_id`, `how_we_work_title`, `how_we_work_bg_image`, `how_we_work_counter_bg_image`, `placements_number`, `placements_text`, `partners_number`, `partners_text`, `jobs_number`, `jobs_text`, `destinations_number`, `destinations_text`) VALUES
(1, 'How we work', 'bg-01.jpg', 'counter-bg.png', 42, 'Placements', 32, 'Partners', 67, 'Available Jobs', 26, 'Destinations');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jobs`
--

CREATE TABLE `tbl_jobs` (
  `job_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `job_description` text NOT NULL,
  `job_image` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_jobs`
--

INSERT INTO `tbl_jobs` (`job_id`, `job_title`, `job_description`, `job_image`, `category_id`, `date_created`) VALUES
(1, 'Doctors', 'Doctors are medical professionals responsible for diagnosing, treating, and managing a wide range of illnesses and injuries. They conduct physical exams, review medical histories, order and interpret diagnostic tests, and prescribe treatments or medications. Doctors also provide preventive care by advising patients on healthy lifestyle choices and administering vaccinations. They educate patients about their health conditions and treatment options, ensuring clear and compassionate communication.\r\n\r\nDoctors often work in collaboration with other healthcare professionals, such as nurses and specialists, to provide comprehensive care. They maintain detailed medical records and stay current with medical advancements through continuous education and research. Their work environments vary, including hospitals, clinics, private practices, research institutions, and educational settings.', '202405281716897986robiUJobs.png', 1, '2024-02-22 09:32:21'),
(2, 'Nurses', 'Nurses are essential healthcare professionals who provide direct patient care, support medical treatments, and contribute to overall patient well-being. Their responsibilities encompass a wide range of clinical and administrative tasks, depending on their specialty and work environment.\r\n\r\nNurses administer medications, monitor vital signs, and manage patient care plans. They conduct thorough assessments of patients\' conditions, assist with medical procedures, and educate patients and their families about health conditions and post-hospital care. They maintain accurate patient records and coordinate with other healthcare providers to ensure comprehensive care.', '202405281716898002robiUJobs.png', 1, '2024-02-22 09:32:21'),
(3, 'Midwives', 'Midwives are specialized healthcare professionals who provide care to women during pregnancy, childbirth, and the postpartum period. They offer comprehensive support, focusing on normal childbirth and reproductive health. Midwives conduct prenatal exams, monitor the health of the mother and baby, and provide guidance on pregnancy and childbirth.\r\n\r\nDuring labor and delivery, midwives assist with the birth, manage complications, and ensure the safety of both mother and baby. They offer pain management techniques, emotional support, and advocacy for the mother\'s birthing plan. Postpartum, midwives provide care for the mother and newborn, including breastfeeding support and recovery guidance.', '202405281716898209robiUJobs.png', 1, '2024-02-22 09:32:21'),
(4, 'Software Engineers', 'Software engineers are technology professionals who design, develop, test, and maintain software applications and systems. They apply engineering principles to the software development process, ensuring the creation of reliable, efficient, and scalable software solutions.\r\n\r\nSoftware engineers work on various tasks, including writing code, debugging software, and collaborating with other engineers and stakeholders to define project requirements. They use programming languages such as Java, Python, C++, and JavaScript to build software applications for different platforms, including desktop, web, and mobile.', '202405281716898355robiUJobs.png', 2, '2024-02-22 09:32:21'),
(5, 'Data Scientists', 'Data scientists are analytical experts who utilize their skills in both technology and social science to find trends and manage data. They use industry knowledge, contextual understanding, and skepticism of existing assumptions to uncover solutions to business challenges. Data scientists are involved in the extraction, analysis, and interpretation of large datasets to help organizations make informed decisions.\r\n\r\nData scientists collect large amounts of structured and unstructured data, cleaning and organizing it. They apply advanced statistical techniques, machine learning, and predictive modeling to analyze the data and generate insights. They also create algorithms and data models to forecast outcomes and identify patterns or trends.', '202405281716898553robiUJobs.png', 2, '2024-02-22 09:32:21'),
(6, 'Cybersecurity Experts', 'Cybersecurity experts, also known as information security analysts or cybersecurity specialists, are professionals responsible for protecting an organization\'s computer systems, networks, and data from cyber threats and attacks. They play a crucial role in safeguarding sensitive information and ensuring the integrity, confidentiality, and availability of data.\r\n\r\nCybersecurity experts design, implement, and manage security measures to protect against unauthorized access, data breaches, malware, and other cyber threats. They conduct risk assessments and vulnerability analyses to identify potential security weaknesses and develop strategies to mitigate these risks. Additionally, they monitor networks for security breaches and respond to incidents, conducting forensic investigations to determine the cause and scope of the breach.\r\n\r\nKey responsibilities include configuring and managing security software and tools, such as firewalls, intrusion detection systems, and encryption protocols. They also develop and enforce security policies and procedures, educate employees about cybersecurity best practices, and stay updated on the latest security trends and threat intelligence.', '202405281716898656robiUJobs.png', 2, '2024-02-22 09:32:21'),
(7, 'IT Project Managers', 'IT project managers are professionals responsible for planning, executing, and closing projects related to information technology within an organization. They ensure that IT projects are completed on time, within budget, and according to specified requirements. IT project managers coordinate the efforts of team members, manage resources, and communicate with stakeholders to achieve project goals.\r\n\r\nKey responsibilities include defining project scope, objectives, and deliverables, developing detailed project plans, and managing project budgets and timelines. They identify and mitigate risks, handle project changes, and ensure that project goals align with the organization’s strategic objectives. IT project managers also facilitate communication between technical teams and non-technical stakeholders, ensuring everyone is aligned and informed.\r\n\r\nIT project managers use project management methodologies such as Agile, Scrum, or Waterfall to guide their projects. They often utilize project management software to track progress, manage resources, and document project activities. They conduct regular status meetings, prepare progress reports, and ensure that project documentation is complete and up-to-date.\r\n\r\nKey qualities of IT project managers include strong leadership and organizational skills, excellent communication and interpersonal abilities, and a deep understanding of IT systems and technologies. They must be adept at problem-solving, decision-making, and conflict resolution to navigate the complexities of IT projects.', '202405281716898922robiUJobs.png', 2, '2024-02-22 09:32:21'),
(8, 'Bookkeeping', 'Bookkeepers are financial professionals responsible for maintaining accurate and organized financial records for businesses and organizations. They play a crucial role in tracking financial transactions, managing accounts, and ensuring compliance with financial regulations.\r\n\r\nKey responsibilities of bookkeepers include recording daily financial transactions such as sales, purchases, receipts, and payments. They use accounting software or spreadsheets to input and categorize transactions, reconcile bank statements, and generate financial reports.\r\n\r\nBookkeepers also handle accounts payable and accounts receivable tasks, including invoicing clients, processing payments, and managing vendor payments. They may assist with payroll processing, calculating employee wages, taxes, and benefits, and ensuring timely payments.', '202405281716899074robiUJobs.png', 3, '2024-02-22 09:32:21'),
(9, 'Accountants', 'Accountants are financial professionals responsible for managing and analyzing financial data, preparing financial reports, and ensuring compliance with regulatory requirements. They play a critical role in helping businesses, organizations, and individuals make informed financial decisions and maintain financial health.\r\n\r\nKey responsibilities of accountants include recording financial transactions, such as sales, purchases, receipts, and payments, in accordance with generally accepted accounting principles (GAAP) or international financial reporting standards (IFRS). They use accounting software to organize and classify transactions, maintain accurate ledgers, and reconcile accounts.\r\n\r\nAccountants also prepare financial statements, such as balance sheets, income statements, and cash flow statements, to provide insights into an organization\'s financial performance and position. They analyze financial data to identify trends, discrepancies, and opportunities for improvement, and provide recommendations to management based on their findings.', '202405281716899240robiUJobs.png', 3, '2024-02-22 09:32:21'),
(10, 'Financial Analysts', 'Financial analysts are professionals who assess the financial performance and prospects of companies, industries, and investment opportunities. They analyze financial data, economic trends, and market conditions to provide insights and recommendations to businesses, investors, and financial institutions.\r\n\r\nKey responsibilities of financial analysts include gathering and interpreting financial data from company reports, financial statements, and market research. They use financial modeling techniques to forecast future performance, evaluate investment opportunities, and assess the risk-return profile of various assets.\r\n\r\nFinancial analysts also conduct industry research and competitor analysis to understand market dynamics, identify growth opportunities, and assess competitive positioning. They prepare financial reports, presentations, and investment memos to communicate their findings and recommendations to stakeholders.', '202405281716899344robiUJobs.png', 3, '2024-02-22 09:32:21'),
(11, 'Risk Management Specialists', 'Risk management specialists are professionals who identify, assess, and mitigate risks to help organizations achieve their objectives while minimizing potential losses and disruptions. They play a crucial role in analyzing and managing risks across various areas of an organization, including financial, operational, strategic, and compliance-related risks.\r\n\r\nKey responsibilities of risk management specialists include conducting risk assessments and developing risk management strategies to address identified risks. They analyze internal and external factors that could impact an organization\'s ability to achieve its goals and recommend measures to mitigate these risks effectively.\r\n\r\nRisk management specialists also design and implement risk management processes, policies, and procedures to ensure consistent and systematic risk identification, assessment, and response. They collaborate with key stakeholders, including senior management, department heads, and external partners, to communicate risk insights and drive risk-aware decision-making.', '202405281716899474robiUJobs.png', 3, '2024-02-22 09:32:21'),
(12, 'Hotel Managers', 'Hotel managers are hospitality professionals responsible for overseeing the daily operations and overall performance of hotels and lodging establishments. They play a key role in ensuring that guests have a positive experience and that the hotel runs smoothly and efficiently.\r\n\r\nKey responsibilities of hotel managers include managing staff, including hiring, training, scheduling, and evaluating employees to ensure high standards of service and guest satisfaction. They set performance goals, provide guidance and support, and handle disciplinary issues when necessary.\r\n\r\nHotel managers also oversee hotel operations, including front desk services, housekeeping, food and beverage services, maintenance, and security. They ensure that rooms are clean and well-maintained, that guests receive prompt and courteous service, and that facilities meet health, safety, and cleanliness standards.', '202405281716899544robiUJobs.png', 4, '2024-02-22 09:32:21'),
(14, 'Chefs', 'Chefs are culinary professionals responsible for creating and preparing food in restaurants, hotels, catering companies, and other food service establishments. They play a central role in designing menus, managing kitchen operations, and ensuring the quality and presentation of dishes.\r\n\r\nKey responsibilities of chefs include planning and developing menus that meet customer preferences, dietary restrictions, and budgetary constraints. They select ingredients, design recipes, and oversee the preparation and cooking of dishes to ensure consistency, flavor, and presentation.\r\n\r\nChefs also manage kitchen staff, including hiring, training, scheduling, and supervising cooks, sous chefs, and other kitchen personnel. They delegate tasks, monitor performance, and provide feedback to ensure that the kitchen operates smoothly and efficiently.', '202405281716899593robiUJobs.png', 4, '2024-05-25 21:35:25'),
(15, 'Tour Guides', 'Tour guides are professionals who provide guided tours to visitors, offering information, insights, and interpretation of historical sites, cultural landmarks, natural attractions, and other points of interest. They play a vital role in enhancing the travel experience by sharing knowledge, storytelling, and facilitating memorable experiences for tourists.\r\n\r\nKey responsibilities of tour guides include conducting guided tours for individuals or groups, leading them through various locations while providing commentary and explanations. They share historical facts, cultural anecdotes, and local insights to educate and engage tourists, enhancing their understanding and appreciation of the destination.\r\n\r\nTour guides also handle logistical aspects of tours, including coordinating transportation, managing schedules, and ensuring that visitors adhere to safety guidelines and regulations. They may arrange special activities, such as meals, performances, or hands-on experiences, to enrich the tour experience and create lasting memories for participants.', '202405281716899673robiUJobs.png', 4, '2024-05-25 21:35:56'),
(16, 'Travel Industry Professionals', 'Travel industry professionals encompass a diverse range of roles and responsibilities within the travel and tourism sector. They work in various capacities to facilitate and enhance travel experiences for individuals, families, and businesses, contributing to the overall success and growth of the industry.', '202405281716899731robiUJobs.png', 4, '2024-05-25 21:36:37'),
(17, 'Teachers', 'Teachers are educational professionals who guide students through learning processes, create engaging lesson plans, assess student progress, and maintain positive classroom environments. They provide individualized support, collaborate with parents and communities, and continually enhance their skills to foster student success.', '202405281716899951robiUJobs.png', 5, '2024-05-25 21:37:18'),
(18, 'Lecturers', 'Lecturers are academic professionals who play a central role in higher education institutions by delivering educational content, facilitating learning, and contributing to scholarly research and academic discourse. They typically hold advanced degrees in their field of expertise and are responsible for teaching courses, conducting lectures, and guiding students in their academic pursuits.', '202405281716900007robiUJobs.png', 5, '2024-05-25 21:37:49'),
(19, 'Professors', 'Professors are esteemed academic professionals who hold advanced degrees in their field of expertise and play a pivotal role in higher education institutions. They are responsible for teaching courses, conducting research, and contributing to the scholarly community through publications, presentations, and academic service. Professors typically hold the highest academic rank within their discipline and are recognized for their contributions to teaching, research, and service.', '202405281716900077robiUJobs.png', 5, '2024-05-25 21:38:10'),
(20, 'Education Administrators', 'Education administrators are professionals who oversee the operations and management of educational institutions, including schools, colleges, universities, and other educational organizations. They play a crucial role in ensuring the smooth functioning and success of educational programs, policies, and initiatives.', '202405281716900204robiUJobs.png', 5, '2024-05-25 21:38:43'),
(21, 'Electricians', 'Electricians are skilled professionals who install, maintain, and repair electrical systems in various settings, including residential, commercial, and industrial buildings. They ensure the safe and efficient operation of electrical infrastructure, providing essential services that power homes, businesses, and communities. From wiring installations to troubleshooting electrical problems, electricians play a crucial role in ensuring the safety, functionality, and reliability of electrical systems. They undergo extensive training, including apprenticeships and ongoing education, to obtain the necessary skills and qualifications for the trade. Electricians are essential contributors to maintaining the integrity of electrical infrastructure and promoting safety in the built environment.', '202405281716900283robiUJobs.png', 6, '2024-05-25 21:39:17'),
(22, 'Plumbers', 'Plumbers are skilled professionals who specialize in installing, repairing, and maintaining plumbing systems in residential, commercial, and industrial settings. They play a critical role in ensuring the proper functioning of water supply, drainage, and sewage systems, essential for sanitation, hygiene, and comfort.\r\n\r\nPlumbers are responsible for a wide range of tasks, including installing and repairing pipes, fixtures, and appliances such as sinks, toilets, showers, and water heaters. They diagnose and fix leaks, clogs, and other plumbing issues, ensuring that water flows smoothly and efficiently throughout a building. Additionally, plumbers may work on gas lines, water treatment systems, and irrigation systems, depending on their specialization and expertise.\r\n\r\nWith their extensive training and experience, plumbers possess the skills and knowledge necessary to navigate complex plumbing systems and troubleshoot problems effectively. They often work in collaboration with other tradespeople, such as electricians and HVAC technicians, to ensure the seamless integration of various building systems.', '202405281716900368robiUJobs.png', 6, '2024-05-25 21:40:08'),
(23, 'Doctors', '<p>Doctors are medical professionals responsible for diagnosing, treating, and managing a wide range of illnesses and injuries. They conduct physical exams, review medical histories, order and interpret diagnostic tests, and prescribe treatments or medications. Doctors also provide preventive care by advising patients on healthy lifestyle choices and administering vaccinations. They educate patients about their health conditions and treatment options, ensuring clear and compassionate communication. Doctors often work in collaboration with other healthcare professionals, such as nurses and specialists, to provide comprehensive care. They maintain detailed medical records and stay current with medical advancements through continuous education and research. Their work environments vary, including hospitals, clinics, private practices, research institutions, and educational settings.</p>', '202509161758009517jobimg.jpg', 1, '2024-05-25 21:40:30'),
(24, 'Agricultural Scientists', 'Agricultural scientists are professionals who specialize in the study and application of scientific principles to improve agricultural practices, increase crop yields, enhance food production, and promote sustainable farming methods. They play a critical role in addressing global challenges such as food security, environmental sustainability, and climate change resilience.\r\n\r\nAgricultural scientists engage in a wide range of research activities, including plant breeding, genetics, soil science, crop physiology, pest management, and agricultural engineering. They conduct experiments, analyze data, and develop innovative solutions to optimize agricultural productivity, minimize environmental impact, and ensure the health and safety of agricultural workers and consumers.', '202405281716900598robiUJobs.png', 7, '2024-05-25 21:41:00'),
(25, 'Farm Managers', 'Farm managers are responsible for overseeing the daily operations of agricultural establishments, ensuring efficient production, and managing resources to achieve optimal yields and profitability. They play a crucial role in planning, organizing, and coordinating farm activities to meet production goals, maintain sustainability, and ensure the welfare of farm personnel and livestock.', '202405281716900656robiUJobs.png', 7, '2024-05-25 21:41:24'),
(26, 'Agricultural Workers', 'Agricultural workers are essential laborers who perform a variety of tasks related to crop production, livestock care, and farm maintenance. They play a crucial role in the agricultural industry, contributing to the planting, harvesting, and processing of crops, as well as the care and management of livestock and poultry.', '202405281716900720robiUJobs.png', 7, '2024-05-25 21:41:53'),
(27, 'Customer Service Representatives', 'Customer service representatives (CSRs) serve as the front line of communication between a company and its customers. They are responsible for handling inquiries, resolving issues, and providing assistance to ensure customer satisfaction. CSRs interact with customers through various channels such as phone calls, emails, live chats, and social media platforms. They listen actively to customer concerns, provide accurate information, and offer solutions tailored to individual needs. CSRs play a crucial role in building positive relationships with customers, promoting brand loyalty, and contributing to the overall success of the company.', '202405281716900813robiUJobs.png', 8, '2024-05-25 21:42:36'),
(28, 'Call Center Managers', 'Call center managers oversee the daily operations of call centers, ensuring efficient performance, high-quality customer service, and achievement of organizational goals. They play a critical role in managing teams of customer service representatives (CSRs) and optimizing call center processes to deliver exceptional customer experiences.', '202405281716900860robiUJobs.png', 8, '2024-05-25 21:43:04'),
(29, 'Telemarketing Professionals', 'Telemarketing professionals are skilled individuals who specialize in reaching out to potential customers over the phone to promote products or services. They excel in building rapport with prospects, understanding their needs, and effectively communicating the value of what they offer. Telemarketers engage in meaningful conversations, address inquiries, and handle objections to ultimately secure sales or appointments. Their role involves not only selling but also nurturing relationships with customers, ensuring a positive experience at every touchpoint. Telemarketing professionals are adept at adapting their approach based on individual preferences and feedback, making them essential contributors to sales and marketing efforts.', '202405281716901218robiUJobs.png', 8, '2024-05-25 21:43:48'),
(30, 'Medical support workers', 'Medical support workers play a pivotal role in the healthcare system, offering crucial assistance to medical professionals and ensuring patients receive quality care. Their duties encompass a broad spectrum, from aiding with daily tasks like bathing and feeding to providing emotional support and facilitating medical procedures. These professionals are the backbone of healthcare facilities, contributing to patient comfort, safety, and well-being. They work closely with doctors, nurses, and other healthcare professionals, collaborating as part of a team to deliver comprehensive care. With their dedication and compassion, medical support workers make invaluable contributions to the healthcare field, impacting the lives of patients and their families every day.', '202405281716901681robiUJobs.png', 0, '2024-05-25 21:44:10'),
(31, 'Home Risk Managers', 'A Home Risk Manager is a multifaceted professional responsible for not only managing risks associated with homeownership but also overseeing various household duties to ensure the smooth and safe operation of a household. These individuals blend the roles of a risk manager, house manager, and personal assistant, providing a wide range of services from risk assessment and emergency preparedness to daily household chores like cleaning, childcare, and cooking.', '202405281716902478robiJobs.png', 9, '2024-05-28 13:21:19'),
(32, 'Doctors', '<p>Doctors are medical professionals responsible for diagnosing, treating, and managing a wide range of illnesses and injuries. They conduct physical exams, review medical histories, order and interpret diagnostic tests, and prescribe treatments or medications. Doctors also provide preventive care by advising patients on healthy lifestyle choices and administering vaccinations. They educate patients about their health conditions and treatment options, ensuring clear and compassionate communication. Doctors often work in collaboration with other healthcare professionals, such as nurses and specialists, to provide comprehensive care. They maintain detailed medical records and stay current with medical advancements through continuous education and research. Their work environments vary, including hospitals, clinics, private practices, research institutions, and educational settings.</p>', '202509161758009517jobimg.jpg', 1, '2025-09-16 07:58:37');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jobs_header`
--

CREATE TABLE `tbl_jobs_header` (
  `jobs_header_id` int(11) NOT NULL,
  `header_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL,
  `jobs_top_title` varchar(100) NOT NULL,
  `jobs_main_title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_jobs_header`
--

INSERT INTO `tbl_jobs_header` (`jobs_header_id`, `header_title`, `header_bg`, `jobs_top_title`, `jobs_main_title`) VALUES
(1, 'Our Jobs', 'jobs-bg.jpg', 'Explore Our Latest Job Opportunities', 'Find Your Next Career Move with Robinson Recruitment');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_job_categories`
--

CREATE TABLE `tbl_job_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_job_categories`
--

INSERT INTO `tbl_job_categories` (`category_id`, `category_name`, `date_created`) VALUES
(1, 'Healthcare Professionals', '2024-05-27'),
(2, 'AI, Tech, and IT', '2024-05-27'),
(3, 'Finance and Accounting', '2024-05-27'),
(4, 'Hospitality and Tourism', '2024-05-27'),
(5, 'Education and Teaching', '2024-05-27'),
(6, 'Skilled Trades', '2024-05-27'),
(7, 'Agriculture and Farming', '2024-05-27'),
(8, 'Customer Service and Call Center', '2024-05-27'),
(9, 'Home Risk Managers', '2024-05-27');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mission`
--

CREATE TABLE `tbl_mission` (
  `miss_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `item_1` text NOT NULL,
  `item_2` text NOT NULL,
  `item_3` text NOT NULL,
  `item_4` text NOT NULL,
  `item_5` text NOT NULL,
  `item_6` text NOT NULL,
  `item_7` text NOT NULL,
  `item_8` text NOT NULL,
  `item_9` text NOT NULL,
  `item_10` text NOT NULL,
  `button_text` varchar(100) NOT NULL,
  `button_url` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_mission`
--

INSERT INTO `tbl_mission` (`miss_id`, `image`, `item_1`, `item_2`, `item_3`, `item_4`, `item_5`, `item_6`, `item_7`, `item_8`, `item_9`, `item_10`, `button_text`, `button_url`) VALUES
(1, 'mission.jpg', '<div align=\"justify\">Connecting talent seeking opportunity enabling seamless matches and providing comprehensive employment support. Thus, promoting transparency, and fairness cultivating lasting partnerships that will drive global impact.</div>', 'Seamless Candidate Experience', 'Strategic Partnership Cultivation', 'Market Insight Integration', 'Quality Service Delivery', 'Continuous Improvement Focus', '', '', '', '', 'Learn more', 'mission');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_moments_of_joy`
--

CREATE TABLE `tbl_moments_of_joy` (
  `moment_id` int(11) NOT NULL,
  `moment_title` varchar(100) NOT NULL,
  `moment_description` text NOT NULL,
  `moment_image` varchar(100) NOT NULL,
  `date_of_moment` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_moments_of_joy`
--

INSERT INTO `tbl_moments_of_joy` (`moment_id`, `moment_title`, `moment_description`, `moment_image`, `date_of_moment`, `date_created`) VALUES
(1, 'Expansion into New Markets', '<div align=\"justify\">Successfully expanded our operations into new markets, broadening our reach and impact.</div>', 'joy-3.jpg', '2024-02-20', '2024-02-19 23:46:45'),
(2, 'Industry Recognition Award', '<div align=\"justify\">Received prestigious industry recognition for excellence in service and innovation.</div>', 'joy-2.jpg', '2023-02-23', '2024-02-19 23:46:45'),
(3, 'Record-Breaking Sales Achievement', '<div align=\"justify\">Achieved record-breaking sales figures, demonstrating our team\'s dedication and effectiveness.</div>', 'joy-1.jpg', '2023-09-20', '2024-02-19 23:46:45'),
(4, 'Community Outreach Initiative', '<div align=\"justify\">Launched a successful community outreach initiative, making a positive impact on local communities.</div>', 'joy-0.jpg', '2023-12-20', '2024-02-19 23:46:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_moments_of_joy_headers`
--

CREATE TABLE `tbl_moments_of_joy_headers` (
  `moments_of_joy_header_id` int(11) NOT NULL,
  `top_title` varchar(100) NOT NULL,
  `main_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_moments_of_joy_headers`
--

INSERT INTO `tbl_moments_of_joy_headers` (`moments_of_joy_header_id`, `top_title`, `main_title`) VALUES
(1, 'Inspiring Moments of Triumph', 'Celebrating Our Victories');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_offers`
--

CREATE TABLE `tbl_offers` (
  `offer_id` int(11) NOT NULL,
  `offer` text NOT NULL,
  `job_id` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_offers`
--

INSERT INTO `tbl_offers` (`offer_id`, `offer`, `job_id`, `date_created`) VALUES
(1, 'Free Air Ticket & Visa for Maids\r\nto Saudi Arabia.', 1, '2024-03-21 15:03:10'),
(2, '2 Years Renewable Contract ', 1, '2024-03-21 15:03:10'),
(5, 'Opportunities for career advancement', 0, '2024-04-08 03:34:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_our_history_headers`
--

CREATE TABLE `tbl_our_history_headers` (
  `history_header_id` int(11) NOT NULL,
  `top_header` varchar(100) NOT NULL,
  `main_header` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_our_history_headers`
--

INSERT INTO `tbl_our_history_headers` (`history_header_id`, `top_header`, `main_header`) VALUES
(1, 'Exploring the Milestones and Memories That Define Us', 'Tracing the Path of Our Growth and Success');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_page_contacts`
--

CREATE TABLE `tbl_page_contacts` (
  `page_contacts_id` int(11) NOT NULL,
  `contact_image` varchar(100) NOT NULL,
  `phone_1` varchar(30) NOT NULL,
  `phone_2` varchar(30) NOT NULL,
  `phone_3` varchar(30) NOT NULL,
  `phone_4` varchar(30) NOT NULL,
  `phone_5` varchar(30) NOT NULL,
  `phone_6` varchar(30) NOT NULL,
  `phone_7` varchar(30) NOT NULL,
  `phone_8` varchar(30) NOT NULL,
  `phone_9` varchar(30) NOT NULL,
  `phone_10` varchar(30) NOT NULL,
  `email_1` text NOT NULL,
  `email_2` text NOT NULL,
  `email_3` text NOT NULL,
  `email_4` text NOT NULL,
  `email_5` text NOT NULL,
  `email_6` text NOT NULL,
  `email_7` text NOT NULL,
  `email_8` text NOT NULL,
  `email_9` text NOT NULL,
  `email_10` text NOT NULL,
  `address_1` text NOT NULL,
  `address_2` text NOT NULL,
  `address_3` text NOT NULL,
  `address_4` text NOT NULL,
  `address_5` text NOT NULL,
  `address_6` text NOT NULL,
  `whatsapp_number_1` varchar(30) NOT NULL,
  `whatsapp_number_2` varchar(30) NOT NULL,
  `whatsapp_number_3` varchar(30) NOT NULL,
  `facebook_1` text NOT NULL,
  `facebook_2` text NOT NULL,
  `youtube_1` text NOT NULL,
  `youtube_2` text NOT NULL,
  `linkedin_1` text NOT NULL,
  `linkedin_2` text NOT NULL,
  `twitter_1` text NOT NULL,
  `twitter_2` text NOT NULL,
  `whatsapp_1_message` text NOT NULL,
  `whatsapp_2_message` text NOT NULL,
  `whatsapp_3_message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_page_contacts`
--

INSERT INTO `tbl_page_contacts` (`page_contacts_id`, `contact_image`, `phone_1`, `phone_2`, `phone_3`, `phone_4`, `phone_5`, `phone_6`, `phone_7`, `phone_8`, `phone_9`, `phone_10`, `email_1`, `email_2`, `email_3`, `email_4`, `email_5`, `email_6`, `email_7`, `email_8`, `email_9`, `email_10`, `address_1`, `address_2`, `address_3`, `address_4`, `address_5`, `address_6`, `whatsapp_number_1`, `whatsapp_number_2`, `whatsapp_number_3`, `facebook_1`, `facebook_2`, `youtube_1`, `youtube_2`, `linkedin_1`, `linkedin_2`, `twitter_1`, `twitter_2`, `whatsapp_1_message`, `whatsapp_2_message`, `whatsapp_3_message`) VALUES
(1, '202404101712755264robicontact.jpg', '+256 780 137487', '+256 200 912406', '', '', '', '', '', '', '', '', 'info@robinson-recruitment.com', '', '', '', '', '', '', '', '', '', 'Plot 135, Kira Road (opp. Kira Road police station) P.O Box 145472 Kampala (U)', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_partners`
--

CREATE TABLE `tbl_partners` (
  `partner_id` int(11) NOT NULL,
  `partner_name` varchar(255) NOT NULL,
  `tel_number` varchar(30) NOT NULL,
  `email` text NOT NULL,
  `partner_logo` varchar(100) NOT NULL,
  `partner_description` text NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_partners`
--

INSERT INTO `tbl_partners` (`partner_id`, `partner_name`, `tel_number`, `email`, `partner_logo`, `partner_description`, `date_created`) VALUES
(2, 'Alpine Marketing Solutions', '', '', '202405271716845169robipartners.png', '<div align=\"justify\">Alpine Marketing Solutions is a dynamic marketing agency headquartered \r\nin Zurich, Switzerland. With expertise in digital marketing, branding, \r\nand market research, we collaborate with businesses across Europe to \r\nbuild strong brands, engage customers, and drive results.</div>', '2024-03-21'),
(3, 'Nordic Legal Services', '', '', '202405271716845143robipartners.png', 'Nordic Legal Services is a reputable law firm based in Berlin, Germany, \r\nproviding expert legal advice and representation to clients across \r\nEurope. With a focus on integrity, professionalism, and client \r\nsatisfaction, we deliver tailored legal solutions to meet the diverse \r\nneeds of our clients.', '2024-03-21'),
(4, 'French Financial Advisors', '', '', '202405271716845213robipartners.png', 'French Financial Advisors is a trusted financial advisory firm located \r\nin Paris, France. Offering comprehensive financial planning, investment \r\nmanagement, and retirement planning services, we partner with \r\nindividuals and businesses across Europe to achieve their financial \r\ngoals with confidence.', '2024-03-21'),
(5, 'Italian Tech Innovations', '', '', '202405271716845246robipartners.png', '<div align=\"justify\">Italian Tech Innovations is a leading technology company based in Milan,\r\n Italy, specializing in software development, AI solutions, and IoT \r\ntechnologies. With a focus on innovation and excellence, we collaborate \r\nwith partners across Europe to drive digital transformation and \r\ntechnological advancement.</div>', '2024-03-21'),
(6, 'Scandinavian Design Studio', '', '', '202405271716845277robipartners.png', '<div align=\"justify\">Scandinavian Design Studio is a renowned design agency headquartered in \r\nStockholm, Sweden. Specializing in interior design, product design, and \r\nbranding, we partner with clients across Europe to create timeless and \r\ninnovative design solutions that elevate brands and enhance experiences.\r\n With a focus on Scandinavian aesthetics and craftsmanship, we bring a \r\nfresh and modern perspective to every project we undertake.</div>', '2024-03-21'),
(8, 'Hakim Buyondo Hakim', '+256788015374', 'hakimbuyondo@gmail.com', '202407041720096558robipatners.jpg', 'nqwjygdfkyef qeufiquwf qiefqelifeqlf weipf;q f;eipf7;eqfwe\r\nf\r\nfuigwfoqhef;bwfi;equfwnfw wfiuef wfiwef wrfoaef wfwopf wrfp  woifeqdfoiqef e\r\nfwejfnaekfj ', '2024-07-04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_partners_header`
--

CREATE TABLE `tbl_partners_header` (
  `partners_header_id` int(11) NOT NULL,
  `top_title` varchar(100) NOT NULL,
  `partners_bg` varchar(100) NOT NULL,
  `partners_top_title` varchar(100) NOT NULL,
  `partners_main_title` varchar(100) NOT NULL,
  `partners_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_partners_header`
--

INSERT INTO `tbl_partners_header` (`partners_header_id`, `top_title`, `partners_bg`, `partners_top_title`, `partners_main_title`, `partners_description`) VALUES
(1, 'Our Patners', 'partners.png', 'Our Partners', 'Explore Our Trusted Partners and Clients', ' As an employers, we ensure we sieave through our vast database of well sourced candidates for the best talent that will add value to you and meet your expectations.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_places`
--

CREATE TABLE `tbl_places` (
  `place_id` int(11) NOT NULL,
  `place_title` varchar(255) NOT NULL,
  `place_description` text NOT NULL,
  `place_sub_description` text NOT NULL,
  `place_image` varchar(100) NOT NULL,
  `place_button_text` varchar(100) NOT NULL,
  `date_created` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_places`
--

INSERT INTO `tbl_places` (`place_id`, `place_title`, `place_description`, `place_sub_description`, `place_image`, `place_button_text`, `date_created`) VALUES
(1, 'UNITED STATES OF AMERICA', '<div align=\"justify\"><font color=\"#efefef\"><b>The United States of America boasts a vast and diverse job market, offering opportunities across numerous industries and sectors. From the bustling tech hubs of Silicon Valley to the iconic financial institutions of Wall Street, from the innovative healthcare sector to the dynamic fields of entertainment and media, the U.S. provides a wealth of career paths for individuals with diverse skills and ambitions. Whether in manufacturing, education, energy, or public service, the American job market is characterized by its breadth, depth, and commitment to fostering innovation, entrepreneurship, and professional growth.</b></font></div>', '', '202404071712445494robiplace.jpg', 'Explore More About United States', '2024-03-21'),
(2, 'CANADA', '<p align=\"justify\"><b><font color=\"#efefef\">Canada, the second-largest country globally, is renowned for its vast natural beauty, spanning from rugged coastlines to majestic mountain ranges, pristine lakes, and expansive forests. This land of diverse landscapes serves as a backdrop to a multicultural society that celebrates tolerance, equality, and inclusion. From indigenous heritage to waves of immigrants, Canada\'s cultural fabric is rich and vibrant.</font></b></p><p align=\"justify\"><b><font color=\"#efefef\">Its cities, including Toronto, Montreal, and Vancouver, are dynamic hubs of innovation, culture, and commerce, reflecting the country\'s economic prowess. With a thriving mix of industries, including natural resources, advanced technology, and services, Canada boasts a high standard of living and a strong social safety net.</font></b></p><p align=\"justify\"><b><font color=\"#efefef\">Committed to environmental sustainability, Canada preserves its natural treasures through national parks and sustainable practices, while also championing global cooperation on issues like climate change and human rights.</font></b></p>', '', '202404071712447025robiplace.jpg', 'Explore More About Canada', '2024-04-07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_places_header`
--

CREATE TABLE `tbl_places_header` (
  `places_header_id` int(11) NOT NULL,
  `main_header` varchar(255) NOT NULL,
  `sub_header` varchar(255) NOT NULL,
  `header_bg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_places_header`
--

INSERT INTO `tbl_places_header` (`places_header_id`, `main_header`, `sub_header`, `header_bg`) VALUES
(1, 'Our Places', 'Explore our Places', '202404071712442252robiplace.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pricing_tables_header`
--

CREATE TABLE `tbl_pricing_tables_header` (
  `pricing_tables_id` int(11) NOT NULL,
  `top_title` varchar(100) NOT NULL,
  `main_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pricing_tables_header`
--

INSERT INTO `tbl_pricing_tables_header` (`pricing_tables_id`, `top_title`, `main_title`) VALUES
(1, 'Priicing Plans', 'Choose the Perfect Plan for Your Needs');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_process`
--

CREATE TABLE `tbl_process` (
  `process_id` int(11) NOT NULL,
  `process_title` varchar(255) NOT NULL,
  `process_description` text NOT NULL,
  `process_bg_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_process`
--

INSERT INTO `tbl_process` (`process_id`, `process_title`, `process_description`, `process_bg_image`, `date_created`) VALUES
(2, 'Initial Consultation', '<div align=\"justify\">Begin your journey with Robinson Recruitment by scheduling an initial consultation. During this meeting, we\'ll discuss your hiring needs or career aspirations in detail to understand your requirements and goals.</div>', 'process-1.jpg', '2024-02-22 12:02:58'),
(3, 'Candidate Screening', '<div align=\"justify\">Once we have a clear understanding of your requirements, our team will conduct thorough screening processes to identify qualified candidates who match your criteria or career preferences.</div>', 'process-2.jpg', '2024-02-22 12:02:58'),
(4, 'Skill Assessment', '<div align=\"justify\">We assess candidates\' skills and competencies through various methods, ensuring that they possess the necessary qualifications and capabilities to excel in the desired roles.</div>', 'process-3.jpg', '2024-02-22 12:02:58'),
(5, 'Interview Preparation', '<div align=\"justify\">Candidates undergo comprehensive interview preparation to equip them with the knowledge and confidence needed to excel in interviews with potential employers.</div>', 'process-4.jpg', '2024-02-22 12:02:58'),
(6, 'Client Presentation', '<div align=\"justify\">We present shortlisted candidates to our clients, providing detailed insights and recommendations to facilitate informed decision-making.</div>', 'process-5.jpg', '2024-02-22 12:02:58'),
(7, 'Interview Coordination', '<div align=\"justify\">We coordinate interview schedules between clients and candidates, ensuring a seamless and efficient process for both parties.</div>', 'process-6.jpg', '2024-02-22 12:02:58'),
(9, 'Feedback Collection', '<div align=\"justify\">Following interviews, we collect feedback from both clients and candidates to gain valuable insights and refine our selection process.</div>', 'process.png', '2024-04-08 03:16:51'),
(10, 'Offer Negotiation', '<div align=\"justify\">We assist in negotiating offers between clients and candidates, striving to achieve mutually beneficial agreements that meet the needs of both parties.</div>', 'process.png', '2024-04-08 03:17:12'),
(11, 'Onboarding Support', '<div align=\"justify\">After successful placement, we provide onboarding support to ensure a smooth transition for candidates into their new roles.</div>', 'process.png', '2024-04-08 03:17:31'),
(12, 'Follow-up and Support', '<div align=\"justify\">Our commitment to your success doesn\'t end after placement. We provide ongoing support and follow-up to ensure satisfaction and address any further needs or concerns.</div>', 'process.png', '2024-04-08 03:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_process_header`
--

CREATE TABLE `tbl_process_header` (
  `process_header_id` int(11) NOT NULL,
  `header_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL,
  `process_top_title` varchar(100) NOT NULL,
  `process_main_title` varchar(255) NOT NULL,
  `process_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_process_header`
--

INSERT INTO `tbl_process_header` (`process_header_id`, `header_title`, `header_bg`, `process_top_title`, `process_main_title`, `process_description`) VALUES
(1, 'Our Process', 'process-bg.jpg', 'Our working Process', 'Streamlined Steps to Success', '<div align=\"justify\">At Robinson Recruitment, we follow a meticulously crafted process designed to ensure the success of our clients and candidates. From initial consultation to final placement, our streamlined approach emphasizes transparency, efficiency, and personalized attention. We leverage our expertise and industry insights to guide you through every step of the journey, making the recruitment process smooth and rewarding. Discover how our proven process can help you achieve your career or hiring goals today.</div>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_requirements`
--

CREATE TABLE `tbl_requirements` (
  `requirement_id` int(11) NOT NULL,
  `requirement` text NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_requirements`
--

INSERT INTO `tbl_requirements` (`requirement_id`, `requirement`, `date_created`) VALUES
(1, 'Registration - Medical & X-ray Fees - UGX. 250,000/-', '2024-03-21 14:57:08'),
(2, 'Valid Ugandan Passport', '2024-03-21 14:57:08'),
(3, ' 20 Colored Passport sized Photos', '2024-03-21 14:57:08'),
(4, 'Academic Documents', '2024-03-21 14:57:08'),
(5, 'CV / Resume', '2024-03-21 14:57:08'),
(6, 'Valid Covid-19 Certificate', '2024-03-21 14:57:08'),
(7, 'Valid Interpol Certificate', '2024-03-21 14:57:08'),
(8, 'Yellow Fever Certificate', '2024-03-21 14:57:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_requirements_header`
--

CREATE TABLE `tbl_requirements_header` (
  `requirement_header_id` int(11) NOT NULL,
  `main_title` varchar(255) NOT NULL,
  `requirements_title` varchar(100) NOT NULL,
  `benefits_title` varchar(100) NOT NULL,
  `offers_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_requirements_header`
--

INSERT INTO `tbl_requirements_header` (`requirement_header_id`, `main_title`, `requirements_title`, `benefits_title`, `offers_title`, `header_bg`) VALUES
(1, 'Applicant Requirements, Benefits, and Offers', 'Requirements', 'Benefits', 'Offers', '202404041712254573robirequi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services`
--

CREATE TABLE `tbl_services` (
  `service_id` int(11) NOT NULL,
  `service_title` varchar(255) NOT NULL,
  `service_description` text NOT NULL,
  `service_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services`
--

INSERT INTO `tbl_services` (`service_id`, `service_title`, `service_description`, `service_image`, `date_created`) VALUES
(1, 'Recruitment Services', 'Our comprehensive recruitment services encompass sourcing, screening, \r\nand placement to ensure you find the right talent for your \r\norganization\'s needs. With a focus on quality and efficiency, we \r\nstreamline the hiring process to deliver exceptional results.', '0.jpg', '2024-02-22 07:24:01'),
(2, 'Talent Acquisition Consultation', 'Benefit from personalized consultation services tailored to your talent \r\nacquisition strategy. Our experts provide guidance and support to \r\noptimize your recruitment processes, helping you attract and retain top \r\ntalent effectively.', '1.jpg', '2024-02-22 07:24:01'),
(3, 'Job Placement Assistance', 'Receive personalized assistance in securing your dream job. From resume \r\nrefinement to interview preparation, we equip you with the tools and \r\nresources needed to stand out in today\'s competitive job market.', '2.jpg', '2024-02-22 07:24:01'),
(4, 'International Job Opportunities', 'Explore exciting career opportunities abroad with our international job \r\nplacement services. Whether you\'re seeking new challenges or expanding \r\nyour horizons, we connect you with rewarding roles in diverse locations \r\nworldwide.', '3.jpg', '2024-02-22 07:24:01'),
(5, 'Career Counseling', 'Our career counseling sessions provide personalized guidance and support\r\n to help you navigate your career path. From exploring new opportunities\r\n to advancing in your current role, we empower you to make informed \r\ndecisions for your professional growth.', '4.jpg', '2024-02-22 07:24:01'),
(6, 'Resume Writing Services', 'Stand out from the competition with a professionally crafted resume \r\ntailored to showcase your skills and experience. Our resume writing \r\nservices ensure your resume accurately reflects your strengths and \r\naccomplishments, increasing your chances of landing interviews.', '5.jpg', '2024-02-22 07:24:01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services_header`
--

CREATE TABLE `tbl_services_header` (
  `service_header_id` int(11) NOT NULL,
  `header_title` varchar(100) NOT NULL,
  `header_bg` varchar(100) NOT NULL,
  `services_top_title` varchar(100) NOT NULL,
  `services_main_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services_header`
--

INSERT INTO `tbl_services_header` (`service_header_id`, `header_title`, `header_bg`, `services_top_title`, `services_main_title`) VALUES
(1, 'Our Services', 'service-bg.png', 'Discover Our Services', 'Tailored Solutions to Meet Your Needs');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_settings`
--

CREATE TABLE `tbl_settings` (
  `setting_id` int(11) NOT NULL,
  `footer_title` varchar(255) NOT NULL,
  `primary_logo` varchar(100) NOT NULL,
  `secondary_logo` varchar(100) NOT NULL,
  `footer_address_title` varchar(100) NOT NULL,
  `footer_contacts_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_settings`
--

INSERT INTO `tbl_settings` (`setting_id`, `footer_title`, `primary_logo`, `secondary_logo`, `footer_address_title`, `footer_contacts_title`) VALUES
(1, 'Unlock Your Next Career Adventure', 'robin-logo-0.png', 'robin-logo-1.png', 'Address', 'Contacts');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team`
--

CREATE TABLE `tbl_team` (
  `team_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rol` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `sub_description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `contact_number` varchar(50) NOT NULL,
  `contact_email` varchar(255) NOT NULL,
  `show_contacts` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team`
--

INSERT INTO `tbl_team` (`team_id`, `name`, `rol`, `description`, `sub_description`, `image`, `contact_number`, `contact_email`, `show_contacts`, `date_created`) VALUES
(1, 'MR. ROBINSON B. MAGULU', 'Founder and Board Chairman/Director: Robinson Recruitment Solutions', '<h4 align=\"left\" class=\"\">MR. ROBINSON B. MAGULU, BBAM (UMU), BSC (UK), MIB (UK), FCCA (UK), CPA (U), M, IoD, (UK)</h4><p class=\"\" align=\"justify\"><b>Robinson B. MAGULU</b> is the Founder and Chairman, Robinson Recruitment (RRS), an agile Labour Export Company with aspirations to cultivate partnership arrangements with USA, Canada, Finland, Countries in continental Europe and UAE.</p><p class=\"\" align=\"justify\">Bernard has the role of stewardship to drive transformational leadership and strategy. He is the apex of driving the RRS success, growth, and reputation in the labour export recruitment industry.</p><p class=\"\" align=\"justify\">Bernard is currently the Managing Partner/Chief Executive Office at <b>BP KARL ASSOCIATES</b>, Certified Public Accountants, and a Financial Advisor of grade Chinese Manufacturing Group with net-worth up to $60m. In December 2023, he was appointed to the position of Non-Executive Director (NED) at Green Shares, a Ugandan Social Enterprise that is aimed at unlocking the small-holder farmers for scalable yield production and incomes leveraging digital platforms.</p>', '<div align=\"justify\">President and Board Chairman, Executive Board, and a Think Thank \r\nLeadership Transformation cohort team Lead of Uganda Martyrs University \r\nAlumni Association. A CEO Apprentice Club member of CEO summit and \r\nStrathmore Business School. An Alumnus of the Wharton Business School; \r\nOpen-Source Innovation Maven Panel of Experts at the University of \r\nPennsylvania, USA, and at Harvard Business School at Boston.</div><div align=\"justify\"><br></div><div align=\"justify\">Bernard an astute profound leader, consummate, hands-on Executive Banker. He has held forte as the Executive Director and Board member at the Bank of Africa and I&M (formally Orient Bank) He is a tested Chartered Accountant with experience in East and West Africa with diverse interplay in European markets. Bernard’s foray spans over 25 years of experience in Financial Sector Agile Management, Forensic Accounting, Business regeneration, and Strategy Execution. A thought and practical Leader of the contemporary time, and a discernible practitioner of Corporate Governance.</div><div align=\"justify\"><br></div><div align=\"justify\">Bernard’s has directly and indirectly impacted positively companies like; Bank of Uganda; Centenary Bank, I&M Bank (formerly Orient Bank) and United Bank for Africa (UBA). He is part of the European resource expert; he shares experience of top-notch players like; British Airways Group’s in London; British Home Stores (BHS); BMW in London and Southampton.</div><div align=\"justify\"><br></div><div align=\"justify\">The Vice-Chairman Emeritus of the UK - Ugandan Convention, an Investment Forum, and an accredited member of the European Economic Community (EEC) Business Forum, and Commonwealth Business Council (CBC). Bernard has received meritorious proficiency accolades on account of designing the practical approach to crafting the Cost Reduction Strategies for British Airways Group for its East African operations.</div><div align=\"justify\"><br></div><div align=\"justify\">He earned a First Class/Distinction Master of Management and International Business, in International Finance and Corporate Strategy from Southampton Business School, UK. A 2.2.1 graduate of Business Administration and Management from Uganda Martyrs University; and<br>holds a Bachelor of Science Degree (In Applied Accounting) from Oxford Brookes University. He is currently a PHD/Dual Research Fellow at the Monarch Business School in Switzerland.<br></div>', '202405271716814655robiteam.jpg', '+256774534533', 'bmagulu@robinson-recruitment.com', 0, '2024-02-22 08:36:38'),
(2, 'Mr. BUYONDO ABDUL HAKIM', 'Websites and Systems Developer', '<div align=\"justify\">Abdul Hakim Buyondo is a proficient Websites and Systems Developer with extensive experience in both web development and systems architecture. With a robust background in programming, Abdul specializes in designing, developing, and maintaining dynamic websites and comprehensive system solutions. He excels at integrating various technologies to create seamless user experiences and efficient backend systems.</div><div align=\"justify\">Abdul\'s expertise encompasses front-end technologies such as HTML, CSS, and JavaScript, as well as back-end frameworks like Node.js, Python, and PHP. His skill set includes working with databases (SQL and NoSQL), developing APIs, and ensuring system security and performance. Abdul is adept at managing the full software development lifecycle, from initial concept and design through to deployment and maintenance.<br></div>', '<p style=\"margin-left: 25px;\" align=\"justify\">As a key member of our development team, Abdul has successfully led numerous projects, delivering innovative solutions that drive business growth and enhance operational efficiency. His ability to troubleshoot complex problems and implement scalable solutions makes him an invaluable asset to our team.</p><p style=\"margin-left: 25px;\" align=\"justify\">Abdul is also committed to staying up-to-date with the latest industry trends and technologies. He actively participates in professional development opportunities, ensuring that his skills and knowledge remain at the forefront of the industry. His dedication to continuous improvement and passion for technology are evident in the high-quality work he produces.</p><p style=\"margin-left: 25px;\" align=\"justify\">In addition to his technical expertise, Abdul is a strong communicator and collaborator. He works closely with clients and stakeholders to understand their needs and deliver solutions that exceed expectations. His approachability and willingness to share his knowledge make him a mentor to junior developers and a respected member of the team.</p><p style=\"margin-left: 25px;\" align=\"justify\">Outside of his professional life, Abdul enjoys exploring new technological innovations, contributing to open-source projects, and engaging in community tech events. His enthusiasm for technology and commitment to excellence drive his success and inspire those around him.<br></p><p style=\"margin-left: 25px;\" align=\"justify\"></p>', '202405271716836343robiteam.png', '+256788015374', 'hakimbuyondo@gmail.com', 0, '2024-02-22 08:36:38'),
(3, 'Ms. JOSEPHINE M. KABAGA', 'Shareholder/Director: Governance, Risk and Compliance Robinson Recruitment Solutions', '<h4 class=\"\">Ms. Josephine M. KABAGA; BSC. Agri. Economics (MUK), MBA (Leicester, UK), FCCA (UK), CPA (U).</h4><p class=\"\" align=\"justify\">Ms. Josephine M. KABAGA is an astute judicious seasoned Banker, a Chartered Accountant, and a Banking professional. She has extensive experience as a career banker traversing over 25 years; 14 of which have been in leadership positions. She is knowledgeable in practical risk and controls management. She is academically competent and pervades ability to share and transfer knowledge by building effective<br>and execution working teams with an impeccable track record.</p><p class=\"\" align=\"justify\">Josephine holds Fellowship status of the Association of Certified Chartered Accountant of England, (FCCA), a Master of Business Administration from, Leicester University, United Kingdom. She is a graduate of Makerere University with a Bachelor of Science in Agriculture majoring Agric Economics, and a Certified Public Accountant (CPA) and member of the Institute of Public Accountants of Uganda (ICPAU).</p>', '<p align=\"justify\">An agile multifaceted leader, resilient, results oriented, a good \r\nlistener and appreciates diversity and thrives in stressful demanding environments while ensuring accountability to deliver desired results. \r\nJosephine is proactive, has business acumen and is collaborative \r\nprofessional with knowledge of good corporate governance. She has \r\ndeveloped and managed intricate and diverse stakeholder relationships \r\nwith grit across the divide.</p><p align=\"justify\">Her role is crucial in maintaining the agency\'s integrity, reputation, and legal standing in the<br>Robinson Recruitment the labor agency industry with key salient elements as below:<br><b>1.</b> Ensuring regulatory compliance: She ensures the agency adheres to relevant labour laws, regulations, and industry standards. <b>2.</b> Risk management: Identifying and mitigating potentialrisks to the agency\'s reputation, finances, and operations. <b>3.</b> Governance: Overseeing the development and implementation of policies, procedures, and ethical standards. <b>4.</b> Compliance raining: Educating employees on regulatory requirements and company policies. <b>5.</b> Audit and compliance monitoring: Conducting regular reviews to ensure adherence to standards. <b>6.</b> Strategic decision-making: Providing guidance on risk and compliance matters to inform business decisions. <b>7.</b> Stakeholder engagement: Communicating with shareholders, regulators, and<br>external parties on governance and compliance matters.</p><p align=\"justify\">She is married, with three boys. During her free time, she offers pro-bono services and a Practice compliance BP KARL ASSOCIATES.<br></p>', '202405281716885196robiteam.png', '+256', 'example@email', 0, '2024-02-22 08:36:38'),
(4, 'Mr. JOSEPH SENFUKA', 'Chief Finance Officer (CFO) Technical Manager for Robinson Recruitment Solutions', '<h4 class=\"\">Mr. Joseph Senfuka; MA Accounting (MUK), MBA (Leicester, UK), FCCA (UK), CPA (U), PIIA</h4><p class=\"\" align=\"justify\"><b>Mr. Joseph Senfuka FCCA</b> is the <b><font color=\"#e76363\">Chief Finance Officer (CFO) Technical Manager and</font></b> technical Finance Manager for Robinson Recruitment Solutions. Senfuka is prized with 19 years of Finance management and analysis experience in Public and Private sector. His areas of specialisation engross Corporate Governance, Internal Control assessment, financial management, Value for Money assessment, and Risk Based audits. He has participated in setting up companies like Kobil Uganda Limited and Oryx Oil Uganda limited. He worked as<br>finance Manager for Kobil Uganda limited for 8 years, Finance Manager at Reime Uganda Limited and Finance Manager of Oryx Oil Uganda Limited.<br></p>', '<p align=\"justify\">At Kobil Uganda Limited, Joseph was involved in implementing and training of Oracle based accounting software, and in Oryx Oil Uganda Limited Joseph was the lead implementer of Accpac Accounting Software and he was part of Management who guided those organizations’ growth. Several high-profile audits on key sectors of government that include Agriculture, Water, Tourism and Transport.</p><p align=\"justify\">Joseph did the risk Management strategy and guidelines for EASSI. He an accomplished financial consultant who consulted with St Catherine’s Hospital in Internal controls, system management, report making and finance analysis. At BP KARL Associates, Joseph carried over the role of Director Audit, for Outsourcing and Accounting Services.</p><p align=\"justify\">Joseph Holds a master’s degree in business administration from Eastern and Southern Management Institute (ESAMI).<br></p>', '202405281716885238robiteam.png', '+256', 'example@email', 0, '2024-02-22 08:36:38'),
(7, 'Mr. GEORGE OKELLO OPIO', 'Chief Executive Officer cum Executive Director and Senior Technical Consultant for Robinson Recruitm', '<h4 class=\"\">GEORGE OKELLO OPIO; DIP People Management (CIPD), MA Organizational<br>Psychology (MUK), PGD in HRM (MUK) BA Arts, MUK.</h4><p align=\"justify\">George Okello Opio is the Chief Executive Officer cum Executive Director and Senior Technical Consultant for Robinson Recruitment Solutions. He plays a pivotal role in shaping the strategic direction and operational excellence of the organization. With over two decades of experience and a diverse background in finance, human resources, and organizational development, George brings a wealth of expertise to his role. He is known for his strategic vision, leadership acumen, and commitment to driving success through effective communication, stakeholder engagement, and team leadership. Under his guidance, Robinson Recruitment continues to thrive as a key player in the labour export industry, delivering exceptional service and value to clients worldwide.</p><p align=\"justify\"><br></p>', '<p align=\"justify\">Throughout his career, he has demonstrated a strong ability to lead and manage teams, drive organizational growth, and develop strategic plans to achieve business objectives. He has held various leadership positions, including Manager Performance Management & Organization Development at Kampala Capital City Authority, Deputy Director Administration & Human Resource at Kampala Capital City Authority, Head of Human Capital at Orient Bank Limited, and Principal Human Resource Officer at Centenary Bank.</p><p align=\"justify\">George\'s expertise extends beyond traditional leadership roles, as he has completed various consultancy assignments, including HR audits, restructuring, and organizational development projects. He has also undertaken numerous short courses and training programs, enhancing his skills in strategic planning, communication, measurement, and implementation. His membership in professional bodies, such as the International Association of Applied Psychologists and the Human Resource Managers Association of Uganda, demonstrates his commitment to staying updated on industry best practices and networking with fellow professionals.</p><p align=\"justify\">He holds an Associate Diploma in People Management from the Chartered Institute of Personal & Development (CIPD), a Master of Organizational Psychology from Makerere University, a Post-Graduate Diploma in HRM from Business Skills Trust, and a Bachelor of Arts from Makerere University.<br></p>', '202405281716889504robiteam.png', '+256', 'example@email', 0, '2024-05-28 08:43:43'),
(8, 'Mr. ARTHUR ANANTHAN', 'Sales and Marketing Manager for Robinson Recruitment Solutions', '<h4 class=\"\">Arthur Ananthan; BA in Procurement and Supply Chain Management (MUK)</h4><p class=\"\" align=\"justify\">Arthur Ananthan is a results-driven marketing professional with a proven track record of developing and executing impactful marketing strategies that drive business growth and revenue increase. Currently serving as the Sales and Marketing Manager at Robinson Recruitment Services, he plays a pivotal role in shaping the company\'s marketing initiatives and driving its sales efforts. He leverages his expertise to provide strategic guidance and implement effective marketing strategies tailored to the recruitment industry. Arthur works closely with cross-functional teams to develop comprehensive marketing plans aligned with Robinson Recruitment\'s organizational goals, ensuring measurable results and success in achieving business objectives.</p>', '<p align=\"justify\">Arthur holds a Bachelor\'s degree in Procurement and Supply Chain Management from Makerere University, Uganda, which has provided him with a solid foundation in business and marketing principles.</p><p align=\"justify\">As a marketing professional, Arthur provides strategic guidance and implements impactful marketing strategies for clients, working closely with diverse teams to develop comprehensive marketing plans and ensure alignment with organizational goals and deliver measurable results. He has a strong background in overseeing and managing paid<br>search and paid social campaigns across various performance channels, developing innovative collateral to support branding objectives, and collaborating with digital agencies to optimize campaign strategy based on performance data.</p><p align=\"justify\">Arthur is skilled in managing conversion funnels, including landing page design, ad copy, and A/B testing, and setting up and managing analytics and marketing tags through Google Meta Tag. His accomplishments include contributing to significant increases in sales productivity and profitability, playing a key role in the post-covid digital strategy, increasing alternative channel penetration, leading successful market launches of new products, generating new income streams, and successfully planning and launching a thematic campaign that reawakened the brand within the public domain after a period of absence.</p><p align=\"justify\">Arthur is confident in his ability to leverage his skills and experience to drive sales and marketing success in all that he does.<br></p>', '202405281716886434robiTeam.png', '+256', 'example@email', 0, '2024-05-28 08:53:54'),
(9, 'Mr. STEPHEN KYASA', 'Head of Operations for Robinson Recruitment Solutions', '<h4 class=\"\">Mr. Stephen Kyasa; BA in Procurement and Supply Chain Management (MUBS)</h4><p align=\"justify\">Stephen Kyasa currently serves as the Head of Operations at Robinson Recruitment. In this role, he is responsible for monitoring all operations of the company, ensuring operational efficiency, and leading dynamic teams to success. With five years of experience in human resource management and sales, Stephen has developed a unique blend of technical, communication, and project management skills that enable him to effectively coordinate and deliver projects, facilitate seamless communication, and ensure high-quality standards.</p><p align=\"justify\"><br></p>', '<p align=\"justify\">Throughout his professional journey, Stephen has demonstrated expertise in managing negotiations, diverse landscapes, and innovative ideas, and has a proven ability to excel in fast-paced environments. As a skilled leader,<br>he has a track record of resolving staff conflicts, improving employee relations, and increasing profits.</p><p align=\"justify\">With his expertise in financial management, job inspection, contract management, staff management, policy development, market intelligence, and strategic planning, Stephen is confident in his ability to make a positive impact in any organization. He is a team player, a quick learner, and an innovative problem solver, always seeking opportunities to learn and grow.</p><p align=\"justify\">Stephen is excited to leverage his skills, experience, and passion for execution management to drive success and make a meaningful difference in the world. He is committed to continuously developing his skills and knowledge to stay up to date with the latest industry advancements and make a positive impact in the industry.<br></p>', '202405281716887207robiTeam.png', '+256', 'example@email', 0, '2024-05-28 09:06:48'),
(10, 'Ms. ANISHA NABUNYA', 'AI and Innovations Strategist/Manager for Robinson Recruitment Solutions', '<h4 class=\"\">Ms. Anisha Nabunya; BA in Procurement and Supply Chain Management (MUBS)</h4><p align=\"justify\">Anisha Nabunya currently serves as the AI and Innovations Strategist/Manager at Robinson Recruitment. She focuses on integrating AI solutions to optimize processes and enhance service delivery. Leveraging her diverse skill set, Anisha plays a pivotal role in driving the company\'s technological advancements and ensuring that Robinson Recruitment stays at the forefront of innovation in the industry. She works closely with various teams to implement cutting-edge AI strategies, streamline operations, and deliver high-quality outcomes for clients.</p>', '<p align=\"justify\">Anisha is dedicated and motivated with a passion for technology and its impact on society. With a strong background in communication, project coordination, and team collaboration, she excels in dynamic environments and drives success through her skills and enthusiasm. Her experience spans wealth management, ecommerce, IT solutions, and project supervision, honing her skills in effective communication and stakeholder engagement, project coordination and timely delivery, team management and leadership, IT support and services, digital marketing, graphics design basics, and networking and problem-solving.</p><p align=\"justify\">As a Volunteer at the Uganda National Chamber of Commerce and Industry, Anisha supported receptionist duties and IT department tasks. Additionally, she worked as an Offline Activation Strategist at Mudaala Uganda, an ecommerce website, where she managed seller recruitment, product evaluation, and customer relations. Furthermore, she supervised projects at Octopic Hub Uganda, an IT solutions company, ensuring timely delivery and customer satisfaction. Moreover, she completed an internship at Dipo Technologies Limited, gaining hands on experience in IT support and services.</p><p align=\"justify\">Her skill set includes proficiency in Microsoft Office, networking basics, HTML, Bootstrap, CSS, and Visual Studio. Anisha holds a bachelor’s degree in information technology from Kampala International University, providing her with a solid foundation in her field. She excels in project coordination and management and is an effective communicator and team player with a keen focus on innovation and quality standards. Anisha is committed to leveraging her skills and experience to drive technological advancements and deliver exceptional results at Robinson Recruitment.<br></p>', '202405281716897454robiteam.jpeg', '+256', 'example@email', 0, '2024-05-28 09:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team_header`
--

CREATE TABLE `tbl_team_header` (
  `team_header_id` int(11) NOT NULL,
  `team_title` varchar(100) NOT NULL,
  `team_bg` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team_header`
--

INSERT INTO `tbl_team_header` (`team_header_id`, `team_title`, `team_bg`) VALUES
(1, 'Robinson Recruitment Team', '202405271716802955robiteam.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonials`
--

CREATE TABLE `tbl_testimonials` (
  `testimonial_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_rol` varchar(100) NOT NULL,
  `client_image` varchar(100) NOT NULL,
  `comment` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_testimonials`
--

INSERT INTO `tbl_testimonials` (`testimonial_id`, `client_name`, `client_rol`, `client_image`, `comment`) VALUES
(1, 'Charlize Theron', 'Renowned Actress', 'avt.png', 'Their personalized approach ensured that my career aspirations were fully realized. Highly recommend!'),
(2, 'Sarah Johnson', 'Marketing Coordinator, Bright Ideas Co', 'avt.png', 'Robinson Recruitment made the recruitment process seamless and stress-free.'),
(3, 'Kagonyera Frank', 'Finance Lead, MegaCorp Local Branch', 'avt.png', 'They truly went above and beyond to ensure we found the perfect candidate for our finance team.'),
(4, 'Lugonvu Daniel', 'HR Manager, Regional Enterprises Ltd', 'avt.png', 'They delivered candidates who were highly skilled and a great cultural fit. Highly recommend!'),
(5, 'Mulondo Jovia', 'Managing Director, Local Tech Solutions', 'avt.png', 'Robinson Recruitment\'s dedication and expertise helped us find top-tier talent that perfectly fit our needs.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonials_header`
--

CREATE TABLE `tbl_testimonials_header` (
  `testimonial_header_id` int(11) NOT NULL,
  `top_title` varchar(100) NOT NULL,
  `main_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_testimonials_header`
--

INSERT INTO `tbl_testimonials_header` (`testimonial_header_id`, `top_title`, `main_title`) VALUES
(1, 'Client Testimonials', 'Explore Client Experiences and Feedback');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `user_access` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `security_key` varchar(50) NOT NULL,
  `user_image` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_registered` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `user_access`, `username`, `email`, `phone`, `security_key`, `user_image`, `full_name`, `password`, `date_registered`) VALUES
(20, 4, 'admin', 'admin@admin.php', '+256788015374', 'RobinSON', 'avt.png', 'Buyondo Abdul Hakim', '899b4021ccb327367afb95dcfcc4b2f8', '2024-05-28 10:19:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_values`
--

CREATE TABLE `tbl_values` (
  `value_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `item_1` text NOT NULL,
  `item_2` text NOT NULL,
  `item_3` text NOT NULL,
  `item_4` text NOT NULL,
  `item_5` text NOT NULL,
  `item_6` text NOT NULL,
  `item_7` text NOT NULL,
  `item_8` text NOT NULL,
  `item_9` text NOT NULL,
  `item_10` text NOT NULL,
  `button_text` varchar(100) NOT NULL,
  `button_url` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_values`
--

INSERT INTO `tbl_values` (`value_id`, `image`, `item_1`, `item_2`, `item_3`, `item_4`, `item_5`, `item_6`, `item_7`, `item_8`, `item_9`, `item_10`, `button_text`, `button_url`) VALUES
(1, '202405251716656515valAndmis.jpg', '<p class=\"\" align=\"justify\">We give our commitment to <b>STELLAR SERVICE</b> to our clients at all times.<b><br></b></p><div align=\"justify\"><b>Integrity:</b> upholding honesty, transparency, and ethical conduct in all dealings with clients, candidates, and partners.<br></div><div align=\"justify\"><b>Reliability:</b> delivering dependable and consistent recruitment solutions, meeting deadlines, and exceeding expectations.<br><b>Relationships:</b> building strong, enduring relationships with clients, candidates, and stakeholders based on trust, respect, and open communication.<br><b>Excellence:</b> striving for excellence in every aspect of our service delivery, continuously seeking improvement and innovation.<br><b>Confidentiality:</b> safeguarding the privacy and confidentiality of all parties involved, maintaining utmost discretion with sensitive information.<br><b>Accountability:</b> taking ownership of our actions and decisions, and being accountable for the outcomes, both positive and negative.</div><div align=\"justify\"><br>These values guide us in providing quality employment opportunities and fostering meaningful connections within the community.</div>', 'Seamless Candidate Experience', 'Strategic Partnership Cultivation Hakim', 'Market Insight Integration', 'Quality Service Delivery', 'Continuous Improvement Focus', '', '', '', '', 'Learn more', 'mission');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vision`
--

CREATE TABLE `tbl_vision` (
  `vis_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `item_1` text NOT NULL,
  `item_2` text NOT NULL,
  `item_3` text NOT NULL,
  `item_4` text NOT NULL,
  `item_5` text NOT NULL,
  `item_6` text NOT NULL,
  `item_7` text NOT NULL,
  `item_8` text NOT NULL,
  `item_9` text NOT NULL,
  `item_10` text NOT NULL,
  `button_text` varchar(100) NOT NULL,
  `button_url` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vision`
--

INSERT INTO `tbl_vision` (`vis_id`, `image`, `item_1`, `item_2`, `item_3`, `item_4`, `item_5`, `item_6`, `item_7`, `item_8`, `item_9`, `item_10`, `button_text`, `button_url`) VALUES
(1, 'vision.jpg', '<div align=\"justify\">Empowering global talent, fostering diversity and inclusion, facilitating professional growth building sustainable careers driving economic empowerment cultivating global leaders.</div>', 'Talent Development Initiatives', 'Innovative Recruitment Solutions', 'Diversity and Inclusion Advocacy', 'Client-Centric Approach', 'Technological Advancement', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vision_and_mission`
--

CREATE TABLE `tbl_vision_and_mission` (
  `vision_id` int(11) NOT NULL,
  `vision_top_header` varchar(100) NOT NULL,
  `vision_main_header` varchar(100) NOT NULL,
  `vision_tab_text` varchar(100) NOT NULL,
  `mission_tab_text` varchar(100) NOT NULL,
  `vision_content_header` varchar(100) NOT NULL,
  `mission_content_header` varchar(100) NOT NULL,
  `values_tab_text` varchar(100) NOT NULL,
  `values_content_header` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vision_and_mission`
--

INSERT INTO `tbl_vision_and_mission` (`vision_id`, `vision_top_header`, `vision_main_header`, `vision_tab_text`, `mission_tab_text`, `vision_content_header`, `mission_content_header`, `values_tab_text`, `values_content_header`) VALUES
(1, 'Our Vision, Mission and Values', 'Empowering Careers Globally', 'OUR VISION', 'OUR MISSION', 'Our Vision for Empowering Careers Globally', 'Connecting Talent and Opportunities Worldwide', 'OUR VALUES', 'Our Values');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_why_choose_us`
--

CREATE TABLE `tbl_why_choose_us` (
  `choose_us_id` int(11) NOT NULL,
  `item_title` varchar(255) NOT NULL,
  `item_description` text NOT NULL,
  `item_image` varchar(100) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_why_choose_us`
--

INSERT INTO `tbl_why_choose_us` (`choose_us_id`, `item_title`, `item_description`, `item_image`, `date_created`) VALUES
(1, 'Unparalleled Expertise', '<div align=\"justify\">Leverage our years of experience and deep industry knowledge in global talent acquisition. Our seasoned team of professionals ensures precision and efficiency in matching the right candidates with the right opportunities.</div>', 'icon-01.png', '2024-02-19 19:16:51'),
(2, 'Tailored Solutions for Your Success', '<div align=\"justify\">Experience personalized service tailored to your unique needs. We understand that every client and candidate is different, which is why we offer customized solutions that address specific requirements and preferences.</div>', 'icon-02.png', '2024-02-19 19:16:51'),
(3, 'Global Reach, Local Touch', '<div align=\"justify\">Unlock opportunities around the world with our extensive global network of employers and candidates. Our localized approach ensures that we connect you with the right opportunities, wherever they may be.</div>', 'icon-03.png', '2024-02-19 19:16:51'),
(4, 'Excellence in Every Detail', '<div align=\"justify\">Experience our unwavering commitment to excellence throughout your journey with us. From the initial consultation to the final placement, we uphold the highest standards of quality and professionalism, ensuring your satisfaction every step of the way.</div>', 'icon-04.png', '2024-02-19 19:16:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_why_choose_us_headers`
--

CREATE TABLE `tbl_why_choose_us_headers` (
  `choose_us_header_id` int(11) NOT NULL,
  `choose_top_header` varchar(100) NOT NULL,
  `choose_main_header` varchar(255) NOT NULL,
  `choose_rolling_text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_why_choose_us_headers`
--

INSERT INTO `tbl_why_choose_us_headers` (`choose_us_header_id`, `choose_top_header`, `choose_main_header`, `choose_rolling_text`) VALUES
(1, 'Why Choose Robinson Recruitments?', 'Your Global Talent Solution Experts', '- Robinson Recruitment Solutions - LTD');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_about`
--
ALTER TABLE `tbl_about`
  ADD PRIMARY KEY (`about_id`);

--
-- Indexes for table `tbl_about_header`
--
ALTER TABLE `tbl_about_header`
  ADD PRIMARY KEY (`about_header_id`);

--
-- Indexes for table `tbl_appointments`
--
ALTER TABLE `tbl_appointments`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `tbl_attributes`
--
ALTER TABLE `tbl_attributes`
  ADD PRIMARY KEY (`attribute_id`);

--
-- Indexes for table `tbl_attribute_header`
--
ALTER TABLE `tbl_attribute_header`
  ADD PRIMARY KEY (`attribute_header_id`);

--
-- Indexes for table `tbl_benefits`
--
ALTER TABLE `tbl_benefits`
  ADD PRIMARY KEY (`benefit_id`);

--
-- Indexes for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  ADD PRIMARY KEY (`blog_id`);

--
-- Indexes for table `tbl_blogs_header`
--
ALTER TABLE `tbl_blogs_header`
  ADD PRIMARY KEY (`blogs_header_id`);

--
-- Indexes for table `tbl_comments`
--
ALTER TABLE `tbl_comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `tbl_contact_header`
--
ALTER TABLE `tbl_contact_header`
  ADD PRIMARY KEY (`contact_header_id`);

--
-- Indexes for table `tbl_contact_messages`
--
ALTER TABLE `tbl_contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `tbl_employers`
--
ALTER TABLE `tbl_employers`
  ADD PRIMARY KEY (`employer_id`);

--
-- Indexes for table `tbl_employers_header`
--
ALTER TABLE `tbl_employers_header`
  ADD PRIMARY KEY (`companies_header_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_gallery_header`
--
ALTER TABLE `tbl_gallery_header`
  ADD PRIMARY KEY (`gallery_header_id`);

--
-- Indexes for table `tbl_history`
--
ALTER TABLE `tbl_history`
  ADD PRIMARY KEY (`history_id`);

--
-- Indexes for table `tbl_home_header`
--
ALTER TABLE `tbl_home_header`
  ADD PRIMARY KEY (`home_header_id`);

--
-- Indexes for table `tbl_how_we_work_headers`
--
ALTER TABLE `tbl_how_we_work_headers`
  ADD PRIMARY KEY (`how_we_work_id`);

--
-- Indexes for table `tbl_jobs`
--
ALTER TABLE `tbl_jobs`
  ADD PRIMARY KEY (`job_id`);

--
-- Indexes for table `tbl_jobs_header`
--
ALTER TABLE `tbl_jobs_header`
  ADD PRIMARY KEY (`jobs_header_id`);

--
-- Indexes for table `tbl_job_categories`
--
ALTER TABLE `tbl_job_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_mission`
--
ALTER TABLE `tbl_mission`
  ADD PRIMARY KEY (`miss_id`);

--
-- Indexes for table `tbl_moments_of_joy`
--
ALTER TABLE `tbl_moments_of_joy`
  ADD PRIMARY KEY (`moment_id`);

--
-- Indexes for table `tbl_moments_of_joy_headers`
--
ALTER TABLE `tbl_moments_of_joy_headers`
  ADD PRIMARY KEY (`moments_of_joy_header_id`);

--
-- Indexes for table `tbl_offers`
--
ALTER TABLE `tbl_offers`
  ADD PRIMARY KEY (`offer_id`);

--
-- Indexes for table `tbl_our_history_headers`
--
ALTER TABLE `tbl_our_history_headers`
  ADD PRIMARY KEY (`history_header_id`);

--
-- Indexes for table `tbl_page_contacts`
--
ALTER TABLE `tbl_page_contacts`
  ADD PRIMARY KEY (`page_contacts_id`);

--
-- Indexes for table `tbl_partners`
--
ALTER TABLE `tbl_partners`
  ADD PRIMARY KEY (`partner_id`);

--
-- Indexes for table `tbl_partners_header`
--
ALTER TABLE `tbl_partners_header`
  ADD PRIMARY KEY (`partners_header_id`);

--
-- Indexes for table `tbl_places`
--
ALTER TABLE `tbl_places`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_places_header`
--
ALTER TABLE `tbl_places_header`
  ADD PRIMARY KEY (`places_header_id`);

--
-- Indexes for table `tbl_pricing_tables_header`
--
ALTER TABLE `tbl_pricing_tables_header`
  ADD PRIMARY KEY (`pricing_tables_id`);

--
-- Indexes for table `tbl_process`
--
ALTER TABLE `tbl_process`
  ADD PRIMARY KEY (`process_id`);

--
-- Indexes for table `tbl_process_header`
--
ALTER TABLE `tbl_process_header`
  ADD PRIMARY KEY (`process_header_id`);

--
-- Indexes for table `tbl_requirements`
--
ALTER TABLE `tbl_requirements`
  ADD PRIMARY KEY (`requirement_id`);

--
-- Indexes for table `tbl_requirements_header`
--
ALTER TABLE `tbl_requirements_header`
  ADD PRIMARY KEY (`requirement_header_id`);

--
-- Indexes for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `tbl_services_header`
--
ALTER TABLE `tbl_services_header`
  ADD PRIMARY KEY (`service_header_id`);

--
-- Indexes for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `tbl_team`
--
ALTER TABLE `tbl_team`
  ADD PRIMARY KEY (`team_id`);

--
-- Indexes for table `tbl_team_header`
--
ALTER TABLE `tbl_team_header`
  ADD PRIMARY KEY (`team_header_id`);

--
-- Indexes for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  ADD PRIMARY KEY (`testimonial_id`);

--
-- Indexes for table `tbl_testimonials_header`
--
ALTER TABLE `tbl_testimonials_header`
  ADD PRIMARY KEY (`testimonial_header_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_values`
--
ALTER TABLE `tbl_values`
  ADD PRIMARY KEY (`value_id`);

--
-- Indexes for table `tbl_vision`
--
ALTER TABLE `tbl_vision`
  ADD PRIMARY KEY (`vis_id`);

--
-- Indexes for table `tbl_vision_and_mission`
--
ALTER TABLE `tbl_vision_and_mission`
  ADD PRIMARY KEY (`vision_id`);

--
-- Indexes for table `tbl_why_choose_us`
--
ALTER TABLE `tbl_why_choose_us`
  ADD PRIMARY KEY (`choose_us_id`);

--
-- Indexes for table `tbl_why_choose_us_headers`
--
ALTER TABLE `tbl_why_choose_us_headers`
  ADD PRIMARY KEY (`choose_us_header_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_about`
--
ALTER TABLE `tbl_about`
  MODIFY `about_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_about_header`
--
ALTER TABLE `tbl_about_header`
  MODIFY `about_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_appointments`
--
ALTER TABLE `tbl_appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_attributes`
--
ALTER TABLE `tbl_attributes`
  MODIFY `attribute_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_attribute_header`
--
ALTER TABLE `tbl_attribute_header`
  MODIFY `attribute_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_benefits`
--
ALTER TABLE `tbl_benefits`
  MODIFY `benefit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_blogs`
--
ALTER TABLE `tbl_blogs`
  MODIFY `blog_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_blogs_header`
--
ALTER TABLE `tbl_blogs_header`
  MODIFY `blogs_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_comments`
--
ALTER TABLE `tbl_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_contact_header`
--
ALTER TABLE `tbl_contact_header`
  MODIFY `contact_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_contact_messages`
--
ALTER TABLE `tbl_contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_employers`
--
ALTER TABLE `tbl_employers`
  MODIFY `employer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_employers_header`
--
ALTER TABLE `tbl_employers_header`
  MODIFY `companies_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_gallery_header`
--
ALTER TABLE `tbl_gallery_header`
  MODIFY `gallery_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_history`
--
ALTER TABLE `tbl_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_home_header`
--
ALTER TABLE `tbl_home_header`
  MODIFY `home_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_how_we_work_headers`
--
ALTER TABLE `tbl_how_we_work_headers`
  MODIFY `how_we_work_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_jobs`
--
ALTER TABLE `tbl_jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_jobs_header`
--
ALTER TABLE `tbl_jobs_header`
  MODIFY `jobs_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_job_categories`
--
ALTER TABLE `tbl_job_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_mission`
--
ALTER TABLE `tbl_mission`
  MODIFY `miss_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_moments_of_joy`
--
ALTER TABLE `tbl_moments_of_joy`
  MODIFY `moment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_moments_of_joy_headers`
--
ALTER TABLE `tbl_moments_of_joy_headers`
  MODIFY `moments_of_joy_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_offers`
--
ALTER TABLE `tbl_offers`
  MODIFY `offer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_our_history_headers`
--
ALTER TABLE `tbl_our_history_headers`
  MODIFY `history_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_page_contacts`
--
ALTER TABLE `tbl_page_contacts`
  MODIFY `page_contacts_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_partners`
--
ALTER TABLE `tbl_partners`
  MODIFY `partner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_partners_header`
--
ALTER TABLE `tbl_partners_header`
  MODIFY `partners_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_places`
--
ALTER TABLE `tbl_places`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_places_header`
--
ALTER TABLE `tbl_places_header`
  MODIFY `places_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_pricing_tables_header`
--
ALTER TABLE `tbl_pricing_tables_header`
  MODIFY `pricing_tables_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_process`
--
ALTER TABLE `tbl_process`
  MODIFY `process_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_process_header`
--
ALTER TABLE `tbl_process_header`
  MODIFY `process_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_requirements`
--
ALTER TABLE `tbl_requirements`
  MODIFY `requirement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_requirements_header`
--
ALTER TABLE `tbl_requirements_header`
  MODIFY `requirement_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_services`
--
ALTER TABLE `tbl_services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_services_header`
--
ALTER TABLE `tbl_services_header`
  MODIFY `service_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_team`
--
ALTER TABLE `tbl_team`
  MODIFY `team_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_team_header`
--
ALTER TABLE `tbl_team_header`
  MODIFY `team_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_testimonials`
--
ALTER TABLE `tbl_testimonials`
  MODIFY `testimonial_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_testimonials_header`
--
ALTER TABLE `tbl_testimonials_header`
  MODIFY `testimonial_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_values`
--
ALTER TABLE `tbl_values`
  MODIFY `value_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_vision`
--
ALTER TABLE `tbl_vision`
  MODIFY `vis_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_vision_and_mission`
--
ALTER TABLE `tbl_vision_and_mission`
  MODIFY `vision_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_why_choose_us`
--
ALTER TABLE `tbl_why_choose_us`
  MODIFY `choose_us_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_why_choose_us_headers`
--
ALTER TABLE `tbl_why_choose_us_headers`
  MODIFY `choose_us_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
