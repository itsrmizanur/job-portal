-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 12:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `abcjob`
--

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `company_name` text NOT NULL,
  `address` text NOT NULL,
  `post_name` text NOT NULL,
  `job_position` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `salary` varchar(255) NOT NULL,
  `posted_on` date NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `company_name`, `address`, `post_name`, `job_position`, `website`, `salary`, `posted_on`, `description`) VALUES
(2, 'Tech Innovators Ltd.', 'Apartment 5B, Block D, Niketon, Gulshan, Dhaka', 'Financial Accountant', 'Full-Time', 'www.globalexports.com', '50000', '2025-09-28', 'Manage all financial transactions, including general ledger reconciliation, bank statements, and month-end closing procedures. The role requires meticulous attention to detail and adherence to local and international accounting standards. You will prepare financial reports and assist with internal and external audits. Requires a BBA/MBA in Accounting and 3+ years of experience with accounting software like Tally or QuickBooks. Due to the sensitive nature of financial data, this is an exclusively in-house position at our Dhaka headquarters.'),
(3, 'Tafol IT and Training Center', '1/2 Halim Uddin Road, Katashur, Dhaka', 'Web Developer', 'Full-Time', 'www.tafolit.com/jobs/23', '30000', '2025-09-29', 'Tafol IT and Training Center is seeking a dedicated Web Developer to join our team in Dhaka. The ideal candidate will be proficient in HTML5, CSS3, JavaScript, and at least one server-side framework like Laravel or Django. Your primary responsibilities will include developing and maintaining educational portal features, optimizing website performance across various devices, and collaborating with the design team to implement responsive user interfaces. You will also assist in troubleshooting complex technical issues and ensuring the integration of back-end services with the front-end application. We require a minimum of 1 year of professional experience or equivalent project work demonstrating strong coding standards and problem-solving skills. This is a full-time, in-house position, crucial for supporting our expanding online training initiatives and providing a stable learning environment for our students and staff. A passion for education and technology is a strong plus.'),
(4, 'Enterprise Software Solutions', 'House 22, Road 5, Mirpur, Dhaka', 'Senior Java Developer', 'Full-Time', 'www.enterprisesoftware.com', '95000', '2025-09-29', 'We are seeking an experienced Java Developer to lead the design and implementation of new features for our core financial applications. You will be responsible for building robust, high-volume services using Spring Boot and Hibernate. Requires 5+ years of professional experience, a strong understanding of microservices, and proficiency in PostgreSQL. The role involves mentoring junior staff and ensuring code quality through comprehensive unit and integration testing. This is a crucial full-time position in our main development center.'),
(5, 'Creative Canvas Studio', 'Flat 1A, Block C, Halishahar, Chittagong', 'Part-Time Graphic Designer', 'Part-Time', 'www.creativecanvas.net', '25000', '2025-09-29', 'Looking for a talented part-time designer (20 hours/week) to create marketing materials, social media assets, and website graphics. Proficiency in Adobe Creative Suite (Photoshop, Illustrator, InDesign) is essential. The role demands creativity, attention to brand guidelines, and quick turnaround times. Ideal for students or freelancers looking for stable, ongoing work. Please provide a portfolio with your application.'),
(6, 'Digital Growth Masters', 'Office 3B, Tower B, Agrabad, Chittagong', 'SEO Specialist Intern', 'Internship', 'www.digitalgrowth.co', '10000', '2025-09-28', 'A paid, 3-month internship focused on hands-on Search Engine Optimization (SEO). You will assist the marketing team with keyword research, content gap analysis, link building, and performance monitoring using Google Analytics. This is a fantastic opportunity for career starters to learn technical and on-page SEO strategies. Must be proficient in Excel and demonstrate a strong passion for digital marketing. Full support and mentorship will be provided throughout the internship period.'),
(7, 'People & Culture Dynamics', 'Road 7, Block E, Banani, Dhaka', 'Senior HR Manager', 'Full-Time', 'www.peoplecultured.org', '80000', '2025-09-27', 'Lead all Human Resources functions, including recruitment, training, compensation, and employee relations for a staff of 150+. You will be responsible for strategic HR planning and ensuring compliance with all local labor laws. Requires 7+ years of progressive HR experience, with proven leadership skills. Must possess deep knowledge of performance management systems and organizational development. This is a key leadership role reporting directly to the CEO.'),
(8, 'Ecom FastTrack', '15/A, Kalabagan Road, Dhanmondi, Dhaka', 'Customer Support Agent', 'Part-Time', 'www.ecomfasttrack.net', '20000', '2025-09-26', 'Provide exceptional customer service via email and live chat regarding order tracking, product returns, and general inquiries. You must be patient, articulate, and able to handle multiple conversations efficiently. Shifts are flexible, primarily covering evening hours (approx. 25 hours/week). Requires excellent written English and prior experience in a customer-facing role. Training on our e-commerce platform will be provided.'),
(9, 'Predictive Analytics Co.', 'House 50, Sector 12, Uttara, Dhaka', 'Mid-Level Data Scientist', 'Full-Time', 'www.predictiveanalytics.ai', '115000', '2025-09-25', 'Design and implement statistical models and machine learning algorithms to drive business intelligence. You will analyze large, complex datasets to identify trends and provide actionable insights to product teams. Requires strong proficiency in Python (Pandas, Scikit-learn), R, and SQL. A Master’s degree in a quantitative field (Statistics, CS) is preferred, along with 3+ years of professional experience building predictive models.'),
(10, 'Content Crafters Agency', '202, East Bypass Road, Kadamtali, Sylhet', 'Content Writer Intern', 'Internship', 'www.contentcrafters.com', '8000', '2025-09-24', 'A three-month opportunity for aspiring writers to gain experience drafting blog posts, social media captions, and website copy. You will conduct research, assist with content editing, and learn SEO best practices for digital media. Strong grammar and a genuine enthusiasm for creating engaging narratives are a must. This internship offers flexible hours and the chance to build a professional writing portfolio.'),
(11, 'Manufacturing Excellence BD', 'Warehouse D, Industrial Zone, Gazipur', 'Senior Factory Accountant', 'Full-Time', 'www.manufacturingexcel.bd', '60000', '2025-09-23', 'Responsible for cost accounting, inventory valuation, financial analysis, and reconciliation within the factory setting. You will prepare detailed reports on production efficiency and variance analysis. Requires 5+ years of accounting experience, preferably in the manufacturing sector. Must be highly proficient in ERP systems and have a solid grasp of cost control methodologies. This role is based full-time at the Gazipur factory location.'),
(12, 'UX Innovations Lab', 'Road 10, Block F, Dhanmondi, Dhaka', 'Frontend Developer (React)', 'Part-Time', 'www.uxinnovations.io', '35000', '2025-09-22', 'We need a dedicated part-time developer (20 hours/week) experienced in React and modern JavaScript to implement and style user interfaces from Figma designs. Responsibilities include building reusable components, optimizing load times, and ensuring cross-browser compatibility. Ideal candidate has 2+ years of experience and a passion for responsive design and UI/UX best practices. Great opportunity for someone seeking flexible hours on an advanced project.'),
(13, 'Power Grid Solutions', 'Office 505, Main Road, Khulna Sadar, Khulna', 'Project Electrical Engineer', 'Full-Time', 'www.powergridsol.bd', '75000', '2025-09-21', 'Manage the design, planning, and execution of small to medium-sized electrical projects. Responsibilities include preparing technical specifications, calculating loads, overseeing site installations, and ensuring safety compliance. Requires a B.Sc. in Electrical Engineering and 4+ years of project experience. Must be proficient in AutoCAD and have strong communication skills for liaising with site teams and clients. Based primarily in our Khulna office with occasional site visits.'),
(14, 'HealthTech Futures', 'House 12, Road 3, Banani, Dhaka', 'Marketing Research Intern', 'Internship', 'www.healthtechfutures.com', '12000', '2025-09-20', 'Join our marketing team for a 4-month internship focused on market analysis, competitive research, and gathering user feedback for our new health application. You will prepare detailed reports and contribute ideas for go-to-market strategies. This is a full-time, in-office role offering hands-on experience in a fast-paced technology startup. Ideal for business or marketing students seeking practical experience in the health technology sector.'),
(15, 'EduStream Media', 'Office 7A, Green Tower, Stadium Para, Rajshahi', 'Part-Time Video Editor', 'Part-Time', 'www.edustream.net', '28000', '2025-09-19', 'Edit educational video content for online platforms (YouTube, proprietary LMS). Responsibilities include cutting footage, adding motion graphics, ensuring brand consistency, and optimizing output for various streaming formats. Proficiency in Adobe Premiere Pro and After Effects is mandatory. This contract role requires approximately 20-30 hours per week, with flexible scheduling to accommodate our content pipeline.'),
(16, 'FinTech Secure Solutions', 'Plot 45, Avenue 6, Sector 10, Uttara, Dhaka', 'Software QA Tester', 'Full-Time', 'www.fintechsecure.com', '55000', '2025-09-18', 'Execute comprehensive test plans, identify and document software defects, and verify fixes for our financial trading platform. You will work closely with developers in an Agile environment, focusing on both manual and automated testing processes. Experience with testing tools like Selenium or Cypress is a major advantage. Requires a strong analytical mindset and meticulous attention to detail.'),
(17, 'Urban Infrastructure Builders', 'Building 101, SK Mujib Road, Agrabad, Chittagong', 'Site Civil Engineer', 'Full-Time', 'www.urbaninfra.bd', '70000', '2025-09-17', 'Oversee daily construction activities on site, ensuring work aligns with project blueprints, timelines, and quality specifications. You will manage labor, coordinate material delivery, and conduct daily safety inspections. Requires a B.Sc. in Civil Engineering and 2+ years of site experience. Must be physically fit and willing to work extended hours on the Chittagong site.'),
(18, 'B2B Solutions Firm', 'Holding No. 34/A, New Market Area, Cumilla', 'Business Development Intern', 'Internship', 'www.b2bsolutions.com', '10000', '2025-09-16', 'A 4-month internship supporting the sales and business development team. You will focus on lead generation, cold calling, market research, and assisting with sales presentations. This role provides excellent training in sales techniques and client management. Ideal for highly motivated individuals with strong communication skills and a desire to pursue a career in B2B sales.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
