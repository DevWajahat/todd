-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 23, 2025 at 09:32 PM
-- Server version: 8.0.41-32
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbdkooq8655gab`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.com', '$2y$10$qzngRntBxt6MRLkJULxY9OGfFGTv1F1hhS4QqLNCpn4xpgF3WYAB2', '1741215610.JPG', NULL, NULL, '2025-03-05 18:00:10');

-- --------------------------------------------------------

--
-- Table structure for table `become_clients`
--

CREATE TABLE `become_clients` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `become_clients`
--

INSERT INTO `become_clients` (`id`, `name`, `link`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Our practice uses ATHENA and we would like to establish an ATHENA relationship with TeleMate Health', 'https://marketplace.athenahealth.com/authorization-consent?product=TeleMateHealthBridgingHealthcareGapsCapabilities', 1, '2024-11-13 16:36:37', '2025-05-19 10:23:48'),
(6, 'I am a provider or hospital and want to send a referral for TeleMate Health services', 'https://form.jotform.com/231926328101146', 1, '2025-01-14 13:13:48', '2025-01-23 11:05:55'),
(7, 'I am a patient requesting information', 'https://form.jotform.com/250695738168168', 1, '2025-01-14 13:28:45', '2025-03-12 12:28:13'),
(10, 'Provider Amendment - New note, order(s), parameters, or documentation on existing patient', 'https://form.jotform.com/250155933925157', 0, '2025-03-05 18:06:00', '2025-04-01 12:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(10, '2014_10_12_000000_create_users_table', 1),
(11, '2014_10_12_100000_create_password_resets_table', 1),
(12, '2019_08_19_000000_create_failed_jobs_table', 1),
(13, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(14, '2022_08_25_145610_create_admin_table', 1),
(15, '2023_08_17_172635_create_options_table', 1),
(16, '2023_08_18_232654_create_sliders_table', 1),
(17, '2023_12_05_171205_create_reviews_table', 1),
(18, '2024_07_08_143514_create_teams_table', 1),
(19, '2024_09_23_162903_create_become_clients_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint UNSIGNED NOT NULL,
  `option` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `option`, `key`, `value`, `created_at`, `updated_at`) VALUES
(303, 'reviews', 'reviewsHeading', 'What Our Patients and Clients Say About Us', '2024-07-15 11:08:40', '2024-07-15 11:08:40'),
(1253, 'settings', 'contactPhone', '877-631-9660', '2025-02-15 13:58:05', '2025-02-15 13:58:05'),
(1254, 'settings', 'contactEmail', 'info@telematehealth.com', '2025-02-15 13:58:05', '2025-02-15 13:58:05'),
(1255, 'settings', 'headerLogo', 'settings/67b0e3bd54c51.ai', '2025-02-15 13:58:05', '2025-02-15 13:58:05'),
(1256, 'settings', 'footerLogo', 'settings/67b0e3bd55246.ai', '2025-02-15 13:58:05', '2025-02-15 13:58:05'),
(1257, 'about', 'secOneHeading', 'Healthcare is not just a business to us. Improving the quality of life for our patients is our purpose and priority.', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1258, 'about', 'secTwoHeading', 'On day one we made a decision.', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1259, 'about', 'secTwoSubHeading', 'If we put patients first, everything else will fall into place', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1260, 'about', 'visionText', '<div class=\"vission-text-area\">\r\n<p style=\"text-align: center;\" align=\"left\"><span style=\"color: #212529;\"><span style=\"font-size: large;\">To integrate into the patient\'s existing healthcare team, offering additional value to both patient and healthcare providrs.</span></span></p>\r\n</div>', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1261, 'about', 'missionText', '<div class=\"col-12\">\r\n<div class=\"vission-area\">\r\n<div class=\"vission-text-area\">\r\n<p style=\"text-align: center;\" align=\"left\">Our fundamental goal is to provide a level of monitoring and clinical intervention that is unique to healthcare and fills in the healthcare gaps.&nbsp;</p>\r\n<p style=\"text-align: center;\" align=\"left\">We deliver individualized holistic patient care while connecting in a way that&rsquo;s effective for the patient. We treat all patients with dignity and respect and pride ourselves on meeting all patients where they are in their healthcare journey.</p>\r\n</div>\r\n</div>\r\n</div>', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1262, 'about', 'coreValueOne', 'Patient centered healthcare: We put patients first, meet them where they are, and create accessibility to healthcare with innovative IT solutions to manage and improve their quality of life.', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1263, 'about', 'coreValueTwo', 'Strong Partnerships: Through integrity, teamwork, and trust, we cultivate strong partnerships with the ultimate goal of bridging the gap between the physician and patient. We advocate for high quality patient care by integrating patient autonomy and turnkey solutions for providers.', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1264, 'about', 'coreValueThree', 'Company Culture: We believe in a company culture that is grounded in positivity and thrives in collaboration. Employees are nurtured for success by strong leadership, challenging their skill set, allowing room for growth, and feeling valued and appreciated.', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1265, 'about', 'secOneImage', 'settings/668d973b1eba0.jpg', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1266, 'about', 'visionImage', 'settings/668d973b1f58e.png', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1267, 'about', 'missionImage', 'settings/668d973b1fd03.png', '2025-02-19 11:11:23', '2025-02-19 11:11:23'),
(1452, 'solutions', 'SoltionsSectionOneHeading', 'We are not just Remote Patient Monitoring; we are remote nursing and an extension of care between the provider and the patient.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1453, 'solutions', 'SoltionsSectionOneBoxOneHeading', 'Remote Patient Monitoring (RPM)', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1454, 'solutions', 'SoltionsSectionOneBoxOneDescription', 'We offer an innovative solution to improve patient care between office visits, decrease patient hospitalizations, and increase the care given across the healthcare continuum. With no out-of-pocket cost to the healthcare provider, our highly qualified team offers a turn-key service to provide remote patient monitoring, education and communication to patients while eliminating operational burdens to your current healthcare staff.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1455, 'solutions', 'SoltionsSectionOneBoxTwoHeading', 'Chronic Care Management (CCM)', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1456, 'solutions', 'SoltionsSectionOneBoxTwoDescription', 'Through our chronic care management program, patients are provided continuous and personalized care for their chronic conditions. Patients are educated on their disease processes in order to empower them to make informed decisions for their overall health and wellness. Additional patient needs are also identified through phone calls and carried out through our partners in the community.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1457, 'solutions', 'SoltionsSectionTwoHeading', 'TeleMate Health Devices', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1458, 'solutions', 'SoltionsSectionTwoSubHeading', 'Simple, Effective, Efficient', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1459, 'solutions', 'SoltionsSectionTwoBoxOneHeading', 'Medical Grade Devices allow providers to make and have confidence in clinical decisions', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1460, 'solutions', 'SoltionsSectionTwoBoxTwoHeading', 'Cellular based product that does not use an app.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1461, 'solutions', 'SoltionsSectionTwoBoxThreeHeading', 'Preprogrammed and ready to use out of the box', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1462, 'solutions', 'SoltionsSectionThreeMainHeading', 'EMR', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1463, 'solutions', 'SoltionsSectionThreeHeading', 'Integrated Software Platform', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1464, 'solutions', 'SoltionsSectionThreeSubHeading', 'Clinical Insights at a Glance', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1465, 'solutions', 'SoltionsSectionFourHeading', 'Interoperability Drives Clinical Quality in support of MIPS', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1466, 'solutions', 'SoltionsSectionFourPointOne', 'Referrals sent to TeleMate Health in minimal clicks.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1467, 'solutions', 'SoltionsSectionFourPointTwo', 'Patients eligible for RPM/CCM can be identified and flagged.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1468, 'solutions', 'SoltionsSectionFourPointThree', 'Documentation originates in TeleMate Health\'s EMR.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1469, 'solutions', 'SoltionsSectionFourPointFour', 'All results such as vital signs, in-home diagnostics, automated assessment tools, etc. can be delivered to one of the EMR\'s that are shown on the left.', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1470, 'solutions', 'SoltionsSectionTwoBoxOneImage', 'settings/668d9259ce104.png', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1471, 'solutions', 'SoltionsSectionTwoBoxTwoImage', 'settings/668d9259ce914.png', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1472, 'solutions', 'SoltionsSectionTwoBoxThreeImage', 'settings/668d9259cefc5.png', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1473, 'solutions', 'SoltionsSectionFourRightImage', 'settings/668d9259cf69f.png', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1474, 'solutions', 'SoltionsSectionFourLeftImage', 'settings/668d9259cfdf6.png', '2025-02-20 10:47:58', '2025-02-20 10:47:58'),
(1697, 'employment-opportunities', 'empSecOneHeading', 'Employment Opportunity Equals Success', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1698, 'employment-opportunities', 'empSecOneSubHeading', 'Why Work For TeleMate Health', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1699, 'employment-opportunities', 'empSecOneDescription', 'TeleMate Health team members are people-centric and exceed expectations in motivation, drive, and providing holistic patient care. As an employee you’ll work both individually and as a team player with all members focused on clinical outcomes and the patient\'s quality of life. We offer the opportunity for advancement and leadership development in a fast-paced and rapidly growing healthcare environment. TeleMate Health is determined to recruit, develop, retain, and reward dedicated and passionate team members.', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1700, 'employment-opportunities', 'empSecTwoHeading', 'Listening to every perspective.', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1701, 'employment-opportunities', 'empSecTwoSubHeading', 'Workspace That Fosters Diversity', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1702, 'employment-opportunities', 'empSecTwoDescription', 'TeleMate Health is a faith based, equal opportunity employer that is committed to providing a welcoming and inclusive environment where different perspectives, ideas, and innovative thinking are welcome. We conduct business ethically, honestly and with respect. We foster a safe and diverse work environment where all qualified applicants will receive consideration for employment.', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1703, 'employment-opportunities', 'empSecOneImage', 'settings/668d8f019157e.png', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1704, 'employment-opportunities', 'empSecTwoImage', 'settings/668d8f0191e2d.png', '2025-03-05 18:04:08', '2025-03-05 18:04:08'),
(1705, 'home', 'bannerHeading', 'Remote Patient Monitoring meets Remote Nursing Care', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1706, 'home', 'bannerSubHeading', 'TeleMate Health\'s <br> Virtual Healthcare <br> Platform', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1707, 'home', 'bannerDescription', 'TeleMate Health Inc. delivers an encrypted HIPAA-compliant virtual healthcare platform that provides comprehensive, turnkey solutions across the healthcare continuum. By implementing an alternative care delivery model, we ensure proactive, quality patient care in the safety of home settings, significantly enhancing healthcare accessibility, equity,  and operational efficiency for patients and providers alike. We empower hospitals, health systems, post acute primary care facilities,  primary care practices, ACO\'s, home health, and ALF’s to provide better care through our robust clinical and proprietary platform. FDA compliant cellular devices send encrypted data immediately to our EMR where our licensed nurses are able to identify trends and needs of intervention in real time.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1708, 'home', 'SectionTwoHeading', 'Real-time Improved Outcomes & Cost Savings', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1709, 'home', 'SecTwoBoxOneHeading', '2.2%', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1710, 'home', 'SecTwoBoxOneDescription', '30 Days Post Acute Readmission Rate', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1711, 'home', 'SecTwoBoxTwoHeading', '97.6%', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1712, 'home', 'SecTwoBoxTwoDescription', 'Provider Retention', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1713, 'home', 'SecTwoBoxThreeHeading', '98%', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1714, 'home', 'SecTwoBoxThreeDescription', 'Patient Satisfaction', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1715, 'home', 'SecTwoBoxFourHeading', '-19 mm Hg', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1716, 'home', 'SecTwoBoxFourDescription', 'Systolic Blood Pressure', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1717, 'home', 'SecTwoBoxFiveHeading', '-14 mm Hg', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1718, 'home', 'SecTwoBoxFiveDescription', 'Diastolic Blood Pressure', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1719, 'home', 'SecTwoBoxSixHeading', '78%', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1720, 'home', 'SecTwoBoxSixDescription', 'Improved A1C Average to 7.1%', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1721, 'home', 'SecTwoBoxSevenHeading', '-15.5 lbs', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1722, 'home', 'SecTwoBoxSevenDescription', '\"Get Fit Program\" <br> Weight Loss', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1723, 'home', 'SectionThreeHeading', 'Our Remote Patient Monitoring Solutions', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1724, 'home', 'SecThreeBoxOneHeading', 'Remote Patient Monitoring', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1725, 'home', 'SecThreeBoxTwoHeading', 'Chronic Care Management', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1726, 'home', 'SectionFourHeading', 'Who We Help', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1727, 'home', 'SecFourBoxOneHeading', 'Patients', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1728, 'home', 'SecFourBoxOneDescription', 'Our chronic care nurses can assist in identifying community resources for our patients. These resources may include:', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1729, 'home', 'SecFourBoxOnePointOne', 'Meal Delivery', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1730, 'home', 'SecFourBoxOnePointTwo', 'Home Health Care', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1731, 'home', 'SecFourBoxOnePointThree', 'Medication Delivery', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1732, 'home', 'SecFourBoxOnePointFour', 'Durable Medical Equipment', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1733, 'home', 'SecFourBoxOnePointFive', 'Appointment Transportation', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1734, 'home', 'SecFourBoxOnePointSix', 'Behavioral Health Therapy', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1735, 'home', 'SecFourBoxOnePointSeven', 'Respite Care', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1736, 'home', 'SecFourBoxOnePointEight', 'Primary Care or Specialist', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1737, 'home', 'SecFourBoxTwoHeading', 'Hospitals', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1738, 'home', 'SecFourBoxTwoDescription', 'Our remote patient monitoring program has proven to significantly impact a reduction in avoidable ER visits as well as a reduction in hospital admissions and readmissions.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1739, 'home', 'SecFourBoxTwoPointOne', 'With our hospital to home program, patients are called more frequently for the first thirty days after discharge to prevent an avoidable readmission.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1740, 'home', 'SecFourBoxTwoPointTwo', 'We meet with patients to educate on our equipment and prepare them for our program.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1741, 'home', 'SecFourBoxTwoPointThree', 'We empower patients to improve their health and adhere to their careplan.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1742, 'home', 'SecFourBoxThreeHeading', 'Physician Offices', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1743, 'home', 'SecFourBoxThreePointOne', 'Nurses identify variations in vital sign trends that may require intervention and escalate those concerns to the PCP or specialist.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1744, 'home', 'SecFourBoxThreePointTwo', 'Providers can receive reports in various ways including interoperatability, EMR access, or fax.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1745, 'home', 'SecFourBoxThreePointThree', 'The clinic-patient relationship is improved by increasing patient oversight and improving patient satisfaction and loyalty.', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1746, 'home', 'bannerImage', 'settings/668d9b4518cd8.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1747, 'home', 'SecTwoBoxOneImage', 'settings/668d9b45193dc.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1748, 'home', 'SecTwoBoxTwoImage', 'settings/668d9b4519ab8.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1749, 'home', 'SecTwoBoxThreeImage', 'settings/668d9b451a115.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1750, 'home', 'SecTwoBoxFourImage', 'settings/668d9b451a717.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1751, 'home', 'SecTwoBoxFiveImage', 'settings/668d9b451ad9a.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1752, 'home', 'SecTwoBoxSixImage', 'settings/668d9b451b398.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1753, 'home', 'SecTwoBoxSevenImage', 'settings/668d9b451cd46.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1754, 'home', 'SecThreeBoxOneImage', 'settings/668d9b451d35e.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1755, 'home', 'SecThreeBoxTwoImage', 'settings/668d9b451d98c.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1756, 'home', 'SectionFourBoxOneImage', 'settings/668d9b451e03b.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1757, 'home', 'SectionFourBoxTwoImage', 'settings/668d9b451e6d8.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1758, 'home', 'SectionFourBoxThreeImage', 'settings/668d9b451ed8e.png', '2025-03-06 12:21:41', '2025-03-06 12:21:41'),
(1759, 'why-telemate-health', 'WhyDoPatientsLoveUsHeading', 'Why Do Patients Love Us', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1760, 'why-telemate-health', 'WhyDoPatientsLoveUsOne', 'We only use cellular devices that are medical grade, FDA compliant, encrypted and HIPAA compliant, and come ready to use out of the box. We offer blood pressure cuffs, pulse oximeters, scales and glucometers.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1761, 'why-telemate-health', 'WhyDoPatientsLoveUsTwo', 'The patient has the same TeleMate Health nurse day-to-day. This continuity of care builds trust. Patients are more likely to contact their nurse with questions or when reassurance is needed. The result is avoidance of unnecessary and avoidable ER visits and ambulance calls.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1762, 'why-telemate-health', 'WhyDoPatientsLoveUsThree', 'TeleMate Health views the patient holistically and meets them where they are in their healthcare journey.  We integrate with the patient’s current healthcare team, closing any gaps that may exist.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1763, 'why-telemate-health', 'WhyDoPatientsLoveUsForth', 'We can help coordinate pharmacy delivery, food needs, medical equipment, DME, transportation, caregiver assistance, and appointments.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1764, 'why-telemate-health', 'WhyDoPatientsLoveUsFifth', 'For our aging population of patients, the equipment has been made very simple to use. Simply remove the equipment from the box and take a reading.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1765, 'why-telemate-health', 'WhyDoPatientsLoveUsSixth', 'TeleMate Health and home health work together so the patient has both benefits; a daily remote monitoring nurse, an in-home nurse, and home health therapy if needed.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1766, 'why-telemate-health', 'WhyDoPatientsLoveUsSeventh', 'The patient can have TeleMate Health services preventivley, during an acute exacerbation, after an acute exacerbation, or for life. The plan of care is individualized to the patient.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1767, 'why-telemate-health', 'WhyDoPatientsLoveUsEight', 'TeleMate Health can assist with reminders for medications, appointments, and vital sign testing.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1768, 'why-telemate-health', 'WhyDoPatientsLoveUsNinth', 'We provide medication and disease management education for the patient and caregiver. Reinforced education improves adherence to the provider\'s plan of care.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1769, 'why-telemate-health', 'WhyDoPatientsLoveUsTenth', 'The patient’s vital sign readings are received in real time. We triage readings and call patients as needed. We trend results for a comprehensive and clinically actionable report to the patient\'s providers.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1770, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsHeading', 'Why do insurance companies love us?', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1771, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsOnePoint', 'RPM and CCM are more cost effective than an ambulance transport, ED visit, hospital admission, or readmission. We specialize in preventable action to prevent unnecessary hospital costs.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1772, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsTwoPoint', 'RPM and CCM provide holistic actionable data for a provider to make medication changes preventing the onset of acute intervention.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1773, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsThirdPoint', 'Prevention, engagement, and empowerment for patients in their healthcare journey.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1774, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsForthPoint', 'Identify and coordinate community resources as needed.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1775, 'why-telemate-health', 'WhyDoProvidersLoveUsHeading', 'Why Do Providers Love Us?', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1776, 'why-telemate-health', 'WhyDoProvidersLoveUsOnePoint', 'NO cost to provider <br> NO equipment to purchase <br> NO extra burden to current staff', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1777, 'why-telemate-health', 'WhyDoProvidersLoveUsTwoPoint', 'Triage patient issues by decreasing the number of non billable calls to the clinic', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1778, 'why-telemate-health', 'WhyDoProvidersLoveUsThirdPoint', 'Education reinforcement on medications and disease processes, improving adherence to the provider’s plan of care', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1779, 'why-telemate-health', 'WhyDoProvidersLoveUsForthPoint', 'Provide accurate and actionable data to patients and providers', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1780, 'why-telemate-health', 'WhyDoProvidersLoveUsFifthPoint', 'Improve outcomes for patient health and quality reporting metrics', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1781, 'why-telemate-health', 'WhyDoProvidersLoveUsSixthPoint', 'Provide direct record access and monthly reporting', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1782, 'why-telemate-health', 'WhyDoHospitalsLoveUsHeading', 'Why do Hospitals love us?', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1783, 'why-telemate-health', 'WhyDoHospitalsLoveUsOnePoint', 'No equipment or staffing cost to the hospital.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1784, 'why-telemate-health', 'WhyDoHospitalsLoveUsTwoPoint', 'Initial readings obtained within the first 24-48 hours after hospital discharge.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1785, 'why-telemate-health', 'WhyDoHospitalsLoveUsThirdPoint', 'Reduce avoidable readmissions.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1786, 'why-telemate-health', 'WhyDoHospitalsLoveUsForthPoint', 'Seamless interoperability.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1787, 'why-telemate-health', 'WhyDoHospitalsLoveUsFifthPoint', 'Medication reconciliation completed and education reinforced on day one.', '2025-03-06 12:24:53', '2025-03-06 12:24:53'),
(1788, 'why-telemate-health', 'WhyDoInsuranceCompaniesLoveUsImage', 'settings/668d91d24daaa.png', '2025-03-06 12:24:53', '2025-03-06 12:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `review` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta` tinyint NOT NULL DEFAULT '0',
  `homepage` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `title`, `review`, `cta`, `homepage`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Philip W. Hunt, MD', 'I wholeheartedly recommend their RPM services to any medical practice seeking to enhance patient outcomes and streamline clinical work flows.', 0, 0, 1, '2024-07-09 09:23:04', '2024-07-31 19:57:47'),
(3, 'Pam (patient)', 'I had to sit down and reevaluate my life and my health issues. I made the decision to go forward and not backwards. I owe a lot of my staying on task to TeleMate Health.', 0, 0, 1, '2024-07-09 09:23:37', '2024-07-31 19:57:47'),
(4, 'J. Watkins (patient)', 'I\'m glad we are your patients that benefit from this!! My husband and I grew up in the fifties when doctors and nurses made house calls! Now we have that same personal approach from YOU by long distance!', 0, 0, 1, '2024-07-09 09:23:57', '2024-07-31 19:57:47'),
(5, 'Michael McClellan, NP', 'I am a primary care provider for elderly, homebound patients and I have been using TeleMate Health  for remote patient monitoring for two years. It has been a blessing to both me and my patients. I am able to easily monitor my patient\'s vital signs from the comfort of their home. No more excuses of white coat syndrome! TeleMate Health is prompt at contacting me if my patient\'s vital signs are outside the parameters that I have set. The referral process is simple and their website is easy to navigate to review vital signs. The staff that sets up the equipment are friendly, knowledgeable and take their time to train the patient and family how to properly use the equipment I have ordered. They are a great partner and have made taking care of elderly patients at home much easier. I would highly recommend them for chronic care management or remote patient monitoring.', 0, 0, 1, '2024-07-09 09:24:18', '2024-07-31 19:57:47'),
(6, 'Judy (patient)', 'I always feel so grateful to have a nurse and a friend that genuinely cares and truly tries to put positive thoughts into my mind that I can get through any situation if I put my mind to it.', 0, 0, 1, '2024-07-09 09:24:36', '2024-07-31 19:57:47'),
(7, 'Dana Colie, LPN', 'It helps A LOT that I have a company that encourages us to take the time to get to know our clients, not to be rushed, and NEVER feel the need to just check a box and move on.', 0, 0, 1, '2024-07-09 09:25:04', '2024-07-31 19:57:47'),
(8, 'Scott B (patient)', 'The Get Fit Program through TeleMate Health has empowered me to take charge of my health. I\'ve maintained my weight, my blood pressure is under control, and I feel more energetic than ever. This program has been an absolute game changer.', 0, 1, 1, '2024-07-09 13:04:09', '2024-07-31 19:57:47'),
(9, 'Kim Phillips, MPS/LBSW Social Worker', 'I have worked in the senior health care arena my entire career and have rarely found professionals who truly have the best interest of their patients as their focus. In the past few years I worked hands on with Christina to connect patients to remote patient monitoring services. These services were able to identify issues (such as high blood pressure readings) that the patient was not aware they were experiencing. The TeleMate Health staff were then able to assist the patient in obtaining necessary healthcare to address the issues which made a difference in their quality of life. They are true professionals who want to help people be the best versions of themselves by empowering the patient to be in control of their own healthcare.', 0, 0, 1, '2024-07-31 19:54:39', '2024-07-31 19:57:47');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint UNSIGNED NOT NULL,
  `text` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `text`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Level of Care: Patients are grouped by the level of care needed, so the nursing team delivers targeted and patient-centered care.', '1720554109.png', 1, '2024-07-09 09:41:49', '2024-07-16 20:01:44'),
(2, 'Clinically Prioritized Nurse Actions: Our technology alerts the monitoring nurse when a patient’s vital sign reading is out-of-range and allows for mitigation resulting in optimal outcomes.', '1720554126.png', 1, '2024-07-09 09:42:06', '2024-09-26 16:49:52'),
(3, 'Setting Reminders: Our aging population may have difficulty remembering time sensitive information. We have an automated tool providing reminders to the patient improving clinical compliance.', '1720554143.png', 1, '2024-07-09 09:42:23', '2024-09-26 17:01:32'),
(4, 'Automated assessment tool: Holistic view of the patient’s overall wellbeing and potential chronic care management needs enables assessments pre-identifying and mitigating acute exacerbation.', '1720554165.png', 1, '2024-07-09 09:42:45', '2024-09-26 16:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint UNSIGNED NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `linkedin` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `position`, `name`, `email`, `linkedin`, `image`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CEO', 'Tamara Griffin, RN, BSN', 'tamara@telematehealth.com', 'https://www.linkedin.com/in/tamara-griffin-b9702154/', '1720555486.png', 'Tamara has worked in multiple healthcare facets inclusive of hospital direct patient care and hospital supervisor, home health subject matter expert leading to Administrator and CEO, and assisted living facility Director of Business Development and Executive Director. Tamara is uniquely qualified and experienced to understand and mitigate the void in healthcare when transitioning from acute care and into the patients\' home environment. Her knowledge throughout multiple roles has made her a proven leader in the healthcare field. Tamara’s passion is providing added care for the patient, beyond their existing healthcare team and bringing healthcare to the underserved population. Tamara’s desire is to build teams and partnerships focused on innovative solutions and growth in the healthcare industry.', 1, '2024-07-09 10:04:46', '2024-07-09 10:04:46'),
(2, 'CMO', 'Frank Kurzynske, MD', 'chad@telematehealth.com', '#', '1720555527.png', 'Dr. Kurzynske is a board-certified internal medicine physician since 2015 who specializes in primary care. He trained at Loma Linda Univ School of Medicine and completed an Internal Medicine residency at the Medical Univ of South Carolina. He has worked in outpatient and inpatient clinical settings, has coordinated physician graduate medical education, and served as a hospice medical director. His passion is for whole person care, and he feels that TeleMate Health furthers the goal of giving patient centered healthcare.', 1, '2024-07-09 10:05:27', '2024-07-09 10:05:27'),
(3, 'COO', 'Todd Griffin, LPN, MMSc-BMI', 'todd@telematehealth.com', 'https://www.linkedin.com/in/toddgriffinpmp/', '1720555730.png', 'Todd was a combat medic in the US Army and graduated nursing school while serving. Todd has 30+ years of acute care clinical experience and 20+ years of clinical IT experience. He has spent the last 15+ years designing, architecting, and implementing EMR’s into various sized clinical environments. One of his larger projects was implementing Cerner into the University of Indiana health system.', 1, '2024-07-09 10:08:50', '2024-07-09 10:08:50'),
(4, 'Chief of Staff', 'TriciaClare Williams, MBA', 'triciaclare@telematehealth.com', 'https://www.linkedin.com/in/triciaclare-griffin/', '1720555771.jpg', 'TriciaClare is committed to driving the mission and vision of TeleMate Health forward. Prior to her role as Chief of Staff, TriciaClare held leadership positions in healthcare administration, where she gained valuable experience in driving organizational change. TriciaClare holds a Masters in Business Administration with a concentration in Healthcare Management from Union University. Outside of her professional and educational endeavors, TriciaClare is a strong Christian and passionate about medical ministry. She believes that everyone deserves access to quality healthcare and is committed to leveraging her skills and expertise to make a positive impact in the lives of others. TriciaClare is grateful to work for a company that supports and shares her desire for providing quality healthcare to a wide variety of patient demographics.', 1, '2024-07-09 10:09:31', '2024-12-03 16:21:14'),
(5, 'VP of Clinical Operations', 'Christina Whitley', 'christina@telematehealth.com', '#', '1720555821.jpeg', 'As a native of Nashville, TN Christina is a graduate of Father Ryan High School, Volunteer State Community College and Middle TN State University. Christina brings over 15 years of experience in patient care as a Physical Therapist Assistant and business development in a variety of settings. Her passion for patient care and innovative thinking have led her to a career focused on establishing ways to better serve the community and their healthcare needs.', 1, '2024-07-09 10:10:21', '2024-07-09 10:10:21'),
(6, 'Director of Clinical Operations', 'Dana Coile', 'dana@telematehealth.com', '#', '1720555866.jpg', 'Dana Coile serves the team as the Director of Clinical Operations, leading her team of nurses with positivity and experience from 25 plus years in health care. She is a graduate of Jackson Regional School of Nursing. Her leadership experience includes Geriatrics, Pediatric Trauma, Home Health, Long Term Care, & Hospice. Her extended education certifications have included wound care, ventilator, tracheostomy, and emergency field trauma. Her strength is in critical thinking and problem solving. Dana is able to assess a complex situation and develop a resolution for the most positive outcome. Dana provides a wealth of knowledge and experience using that to take every opportunity to turn challenges into teachable moments. She is dedicated to providing compassionate and holistic patient care. With a desire to serve, this health care role definitely \"makes her heart smile\".', 1, '2024-07-09 10:11:06', '2024-07-09 10:11:06'),
(7, 'Director of Business Development', 'Sheila Vantrease', 'sheila@telematehealth.com', 'https://www.linkedin.com/in/sheila-vantrease-b2634852/', '1720555899.png', 'Sheila comes to TeleMate Health as a seasoned Senior Sales Executive with over 17 years of experience in the Home Health care industry. Sheila has spent her career in marketing and business development with experience as a clinical liaison in hospitals, skilled nursing facilities, assisted livings, independent livings, and working closely with physician’s office and staff. Her passion has always been to work in a healthcare role, making a difference in the lives of others. As a native of Nashville, Tennessee, Sheila graduated from John Overton High School and earned her Bachelor of Science degree in Business Administration, Cum Laude, from Aquinas College.', 1, '2024-07-09 10:11:39', '2024-07-09 10:11:39'),
(8, 'Director of Integration', 'Bill Noffsinger', 'bill@telematehealth.com', 'https://www.linkedin.com/in/bill-noffsinger-480446a1/', '1720555954.jpeg', 'Bill has over 25 years of Business Development experience with a demonstrated history of working in the pharmaceutical, home care, and home health industries. He is highly skilled in Sales, Management, Marketing Strategy, and Training.  Bill is from Mt. Juliet, TN and a graduate of the University of Tennessee. While at UT, he served as captain of the Tennessee VOLS cheerleading team, and is also an honorably discharged veteran of the United States Marine Corps.', 1, '2024-07-09 10:12:34', '2024-10-31 18:58:16'),
(9, 'Director of Revenue Cycle Management', 'Ashley Lich', 'ashley@telematehealth.com', 'https://www.linkedin.com/in/ashley-lich-8b932ab1/', '1732633519.png', 'Ashley has worked in many aspects within the medical field. She first began her career as a nurse then furthered her career in revenue cycle management. Ashley graduated from Cumberland University and worked as a nurse for ten years before continuing her education and received her degree in Medical Coding and Billing from Everest University. Her knowledge throughout multiple roles has made her a proven leader in the healthcare field. She has spent the last fourteen years dedicated in managing and optimizing the financial health of healthcare organizations.  Outside of her professional career, Ashley is a passionate Christian, who loves to serve her community. Ashley is appreciative to work for a company that supports her goals for providing outstanding patient care.', 1, '2024-11-26 10:05:19', '2024-11-26 10:07:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `become_clients`
--
ALTER TABLE `become_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `become_clients`
--
ALTER TABLE `become_clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1789;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
