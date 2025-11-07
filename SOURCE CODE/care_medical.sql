-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 05:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `care_medical`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`) VALUES
(8, 151, 169, '2025-05-19', '15:49:00', 'Pending'),
(9, 151, 165, '2025-05-19', '14:54:00', 'Pending'),
(10, 147, 177, '2025-05-22', '12:39:00', 'Pending'),
(11, 147, 177, '2025-05-12', '23:41:00', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `city_name`) VALUES
(1, 'Lahore\r\n'),
(2, 'Islamabad\r\n'),
(3, 'Karachi'),
(4, 'Rawalpindi'),
(5, 'Peshawar');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(50) NOT NULL,
  `slug` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_id`, `dept_name`, `slug`) VALUES
(1, 'Dentistry', 'dentistry'),
(2, 'Cardiology', 'cardiology'),
(3, 'ENT Specialists', 'ent-Specialists'),
(4, 'Astrology', 'astrology'),
(7, 'Neuroanatomy', 'neuroanatomy'),
(8, 'Blood Screening', 'blood-screening');

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `disease_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `prevention` text DEFAULT NULL,
  `cure` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `profile_image` varchar(255) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `profile_details` text DEFAULT NULL,
  `availability_schedule` text DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `profile_image`, `specialization`, `profile_details`, `availability_schedule`, `city_id`, `dept_id`) VALUES
(152, 164, '1745995737_dr naveed.jpeg', 'General Physician, Rheumatologist, Diabetologist, Medical Specialist - جنرل فزیشن', 'MBBS, FCPS (Rheumatology), FCPS (Medicine), Specialty Certificate (Rheumatology)\r\n\r\nAssistant Professor\r\n\r\n301 Reviews\r\n20 Yrs Experience', 'Mon-Sat: 9AM-5PM', NULL, NULL),
(153, 165, '1745996152_dr sumera ajaz.jpeg', 'Medical Specialist - طب کے ماہر ڈاکٹر', 'MBBS, FCPS (General Medicine)\r\n\r\nM.O\r\n\r\n93 Reviews\r\n10 Yrs Experience', 'Mon-Fri: 10AM-1PM', NULL, NULL),
(155, 167, '1746455365_dr gohar saeed.jpeg', 'Cardiologist, Cardiologist - ماہر امراض دل', 'MBBS, Diplomate American Board Interventional Cardiology, Diplomate American Board Cardiovascular Disease\r\n\r\nConsultant\r\n\r\n435 Reviews\r\n20 Yrs Experience', 'Mon-Sat: 9AM-5PM', NULL, NULL),
(156, 169, '1746521147_drhamid.webp', 'Cardiologist, Cardiologist - ماہر امراض دل', 'MBBS, Diplomate American Board Interventional Card...', 'Mon-Sat: 9AM-5PM', NULL, 2),
(159, 173, '1746701262_muhammad-shoaib-ahmed-dentist.webp', 'Dentistry', 'Dentist - دانتوں کے سپیشلسٹ ڈاکٹر\r\n\r\nBDS (Gold Medalist) FCPS Res. (Orthodontics), RDS, C-IMPLANTS ( AIMS Academy Istanbul)\r\n\r\nPGR\r\n\r\n288 Reviews\r\n12 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm\r\n', NULL, 1),
(162, 176, '1746701736_dr-muhammad-akbar-chaudhry-cardiologist.webp', 'Cardiology', 'Cardiologist, General Physician, Diabetologist - ماہر امراض دل\r\n\r\nMBBS, MRCP (Cardiology), FACC (USA), FRCP (UK), FRCP (ED), F.PAMS\r\n\r\nProfessor\r\n\r\n36 Reviews\r\n45 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm\r\n', NULL, 2),
(163, 177, '1746701859_naveed-mahmood-cardiologist.webp', 'Cardiology', 'Cardiologist - ماہر امراض دل\r\n\r\nMBBS, FCPS (Cardiology), FCPS (Medicine), MRCP (UK), FRCP, Arab Board Of Health Specialization - Cardiovascular Diseases\r\n\r\nConsultant\r\n\r\n41 Reviews\r\n30 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm\r\n', NULL, 2),
(164, 178, '1746704748_dr-abdul-ahad-kurd cardiology.webp', 'Cardiology', 'General Physician, Cardiologist, Internal Medicine Specialist, Infectious Diseases - جنرل فزیشن\r\n\r\nMBBS, FCPS (Medicine) Fellowship In Cardiology\r\n\r\nConsultant\r\n\r\n18 Reviews\r\n25 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 2),
(165, 179, '1746704971_dr-sarah-rafiq-cardiologist.webp', 'Cardiology', 'Cardiologist - ماہر امراض دل\r\n\r\nMBBS, Diploma in Cardiologist\r\n\r\nConsultant\r\n\r\n19 Reviews\r\n13 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 2),
(166, 180, '1746705131_dr-junaid-zaffar-cardiologist.webp', 'Cardiology', 'Cardiologist - ماہر امراض دل\r\n\r\nMBBS, MCPS (Medicine), FCPS (Cardiology), FESC, FACC, FRCP (London)\r\n\r\nConsultant\r\n\r\n464 Reviews\r\n19 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 2),
(167, 181, '1746705378_dr-muhammad-riaz-ent-.webp', 'ENT', 'Ent Surgeon, Ent Specialist - ناک، کان اور گلے کے ماہر سرجن\r\n\r\nMBBS, FCPS, MD (USA)\r\n\r\nProfessor\r\n\r\n1,245 Reviews\r\n35 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 3),
(168, 182, '1746705534_dr-bakht-aziz-ent.webp', 'ENT', 'Ent Surgeon, Ent Specialist - ناک، کان اور گلے کے ماہر سرجن\r\n\r\nMBBS, FCPS (ENT), CMT (Liverpool, UK)\r\n\r\nAssociate Professor\r\n\r\n822 Reviews\r\n15 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 3),
(169, 183, '1746705682_dr-muhammad-ashraf-ent.webp', 'ENT', 'Ent Specialist - ناک،کان، گلہ کے سپیشلسٹ ڈاکٹر\r\n\r\nMBBS, D.L.O (Oto-Rhino-Laryngology), F.R.C.S (Ear, Nose & Throat), FCPS(Oto-Rhino-Laryngology)\r\n\r\nConsultant\r\n\r\n31 Reviews\r\n31 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 3),
(170, 184, '1746706218_dr-tarique-ali-sheikh-ent.webp', 'ENT', 'Ent Specialist, Ent Surgeon - ناک،کان، گلہ کے سپیشلسٹ ڈاکٹر\r\n\r\nMBBS, FCPS\r\n\r\nAssistant Professor\r\n\r\n403 Reviews\r\n15 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 3),
(171, 185, '1746706401_dr-muhammad-hafeez-ent.webp', 'ENT', 'Ent Specialist - ناک،کان، گلہ کے سپیشلسٹ ڈاکٹر\r\n\r\nMBBS , FCPS (Oto-Rhino-Laryngology)\r\n\r\nAssistant Professor\r\n\r\n92 Reviews\r\n20 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 3),
(172, 186, '1746706829_dr-syed-nadeem-mansoor-blood screening.webp', 'Blood Screening', 'MBBS, M.Phil. (Hematology), Diploma in Clinical Pathology\r\n\r\nProfessor\r\n\r\n154 Reviews\r\n42 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 8),
(173, 187, '1746707195_dr-mahwash-rashid blood screening.webp', 'Blood Screening', 'MBBS, M.Phil Haematology\r\n\r\nAssistant Professor\r\n\r\n16 Reviews\r\n10 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 8),
(174, 188, '1746707811_dr-samina-amanat-blood screening.webp', 'Blood Screening', 'MBBS, FCPS Hematology\r\n\r\nConsultant\r\n\r\n13 Reviews\r\n30 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 8),
(175, 189, '1746707954_dr-yasmeen-batool blood screening.webp', 'Blood Screening', 'MBBS, FCPS (Hematology)\r\n\r\nAssistant Professor\r\n\r\n75 Reviews\r\n14 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 8),
(176, 190, '1746708277_dr-zaffar-iqbal.webp', 'Blood Screening', 'MBBS, DIP (Hematology)\r\n\r\nConsultant\r\n\r\n359 Reviews\r\n40 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 8),
(177, 191, '1746717142_uroosa-talib-neuroanatomy.webp', 'Neuroanatomy', 'Neuro Psychiatrist, Psychiatrist - عصبی نفسیات کے ماہر ڈاکٹر\r\n\r\nMBBS, MCPS (Psychiatry), International Certified Addiction Professional (ICAP)\r\n\r\nConsultant', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 7),
(178, 192, '1746717579_dr-bilal-asghar-warraich-neuroanatomy.webp', 'Neuroanatomy', 'Neuro Psychiatrist - عصبی نفسیات کے ماہر ڈاکٹر\r\n\r\nMD\r\n\r\nConsultant', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 7),
(179, 193, '1746717921_dr-sharif-jan-neuroanatomy.webp', 'Neuroanatomy', 'Dr. Sharif Jan\r\nPMDC Verified\r\nNeuro Psychiatrist - عصبی نفسیات کے ماہر ڈاکٹر\r\n\r\n| MBBS | Diploma ( Clinical Neurology) |\r\n\r\nConsultant', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 7),
(180, 194, '1746718613_dr-wajid-jawaid-neuroanatomy.webp', 'Neuroanatomy', 'Dr. Wajid Jawaid\r\nNeurologist - دماغ کے سپیشلسٹ ڈاکٹر\r\n\r\nMBBS, FCPS (Neurology)\r\n\r\nConsultant', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 7),
(181, 195, '1746718914_dr-muhammad-rizwan-sheikh-neuroanatomy.webp', 'Neuroanatomy', 'Dr. Muhammad Rizwan Sheikh\r\nPMDC Verified\r\nNeurologist - دماغ کے سپیشلسٹ ڈاکٹر\r\n\r\n| MBBS | Diploma in Clinical Neurology |\r\n\r\nConsultant', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 7),
(182, 196, '1746720813_prof-dr-lal-muhammad-khan astrology.webp', 'Astrology', 'MBBS, FCPS (Orthopedic Surgery) , FICS (USA)\r\n\r\nProfessor\r\n\r\n312 Reviews\r\n25 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 4),
(183, 197, '1746721006_dr-rizwan-arshad astrology.webp', 'Astrology', 'MBBS, FCPS (Orthopaedic Surgery)\r\n\r\nConsultant\r\n\r\n73 Reviews\r\n10 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 4),
(184, 198, '1746721177_dr-muhammad-arif- astrology.webp', 'Astrology', 'MBBS, FCPS (Orthopedic Surgery)\r\n\r\nAssociate Professor\r\n\r\n199 Reviews\r\n25 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 4),
(185, 199, '1746721442_dr-abdul-hannan astrology.webp', 'Astrology', 'MBBS, FACS (USA), MS (Orthopedics)\r\n\r\nAssistant Professor\r\n\r\n375 Reviews\r\n15 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 4),
(187, 201, '1746821109_dr-asdaq-asim-dentist.webp', 'Dentistry', 'Dentist, Orthodontist - دانتوں کے سپیشلسٹ ڈاکٹر', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 1),
(188, 202, '', 'Dentistry', '\r\nDentist, Oral and Maxillofacial Surgeon, Orthodont...\r\n', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 1),
(189, 203, '1746822408_dr-asifa-iqbal-dentist.webp', 'Dentistry', 'Dentist, Oral and Maxillofacial Surgeon - دانتوں کے سپیشلسٹ ڈاکٹر', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 1),
(190, 204, '1746823387_dr-ayesha-khan-dentist.webp', 'Dentistry', 'Dentist, Cosmetic Dentist, Restorative Dentist, Pediatric Dentist, Implantologist - دانتوں کے سپیشلسٹ ڈاکٹر\r\n\r\nBDS , RDS , C-Endo, C-Ortho , C -Implants , C-Clear Aligners ,Certificate In Implantology\r\n\r\nGeneral Practitioner\r\n\r\n871 Reviews\r\n15 Yrs Experience', 'Monday to Saturday\r\n09:00am to 05:00pm', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `day` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date_posted` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dob` date DEFAULT NULL,
  `medical_history` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `dob`, `medical_history`) VALUES
(4, 147, '1998-04-21', '\"No known medical issues\"');

-- --------------------------------------------------------

--
-- Table structure for table `site_content`
--

CREATE TABLE `site_content` (
  `id` int(11) NOT NULL,
  `page` varchar(50) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','patient') NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city_id` int(11) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `medical_history` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `phone`, `address`, `city_id`, `dob`, `medical_history`) VALUES
(147, 'aneeqa', 'aneeqa@gmail.com', '$2y$10$36V1nW/PVcYdXnQTk/i8AucVMBqOKjaoQWB6DJ72Xc4uly92j5UxC', 'patient', '03019876543', 'gulberg town,karachi', 3, '2015-04-21', '\"No known medical issues\"'),
(151, 'Ali Usman', 'aliusman@care.pk', '$2y$10$ehWtCrlDYl/r6FhSEfopnuJaxSru84R6U6Ew8jNj3l.QP0gBZsPKW', 'admin', '03203214007', 'bahria town, Karachi', 3, NULL, NULL),
(164, 'Asst. Prof. Dr. Naveed Aslam Lashari', 'naveed@care.pk', '$2y$10$Q/O3LqE99ZUdCPpCQnkMfOQNICQof5IECHVzb42/PC/d13/ZtzYF.', 'doctor', '03001234569', 'bahria town, Karachi', 3, NULL, NULL),
(165, 'Dr. Sumera Ijaz', 'sumera@care.pk', '$2y$10$wihio1fOKoFPhGuoIDJk7.3rIf87x0ww1WsyULXJ0emlTRBs.Zj7S', 'doctor', '03019876543', 'DHA, Karachi', 3, NULL, NULL),
(166, '<br /><b>Warning</b>:  Trying to access array offset on value of type null in <b>C:xampphtdocscare_m', 'aziz@care.pk', '$2y$10$ib2Jj78Zc3Xe.b/L0E34P.yDcLIucUPDDG1IPiHU/7LJuYKMUzv1.', 'doctor', '<br /><b>Warning</b>', '<br /><b>Warning</b>:  Trying to access array offset on value of type null in <b>C:xampphtdocscare_medicalcare_php_backendDoctoredit_profile.php</b> on line <b>58</b><br />', 1, NULL, NULL),
(167, 'Dr. Gohar Saeed', 'goharsaeed@care.pk', '$2y$10$uMcQQWaACYUf3HmHviarq.C2HijkY.5qjbZQRP6On3VQLSVus5x8C', 'doctor', '03019876543', 'five star, karachi', 3, NULL, NULL),
(169, 'Dr. Hamid Mahmood', 'hamidmahmood@care.pk', '$2y$10$YPhM7rZf/uzH5olDZieivO2gfYeJ1nBEBRmeXDxdF.IKDVn15iUtq', 'doctor', '03214567321', 'bufferzone , Karachi', 3, NULL, NULL),
(173, 'Dr. Muhammad Shoaib Ahmed', 'shoaibahmed@care.pk', '$2y$10$wg4i/SsQdOLgir9wRgIA3.KsbZV5HLGBd0ezkmKxcrCQOnTocKw2.', 'doctor', '03214530127', 'Johar Town Lahore', 1, NULL, NULL),
(176, 'Dr. Muhammad Akbar Chaudhry', 'muhammadakbar@care.pk', '$2y$10$KW.NSU9Y3ZXIebvmLYIOv.8LOjC.rjfI21MyClRr6jLgdqUkU/Cnm', 'doctor', '03214530149', 'Area Askari 10, Lahore', 1, NULL, NULL),
(177, 'Dr. Naveed Mahmood', 'naveedmahmood@care.pk', '$2y$10$rKPsSFEg6A3upL.PIAeVaO5H3NA0jCwQ8yOeq7W4AKYMco87bc7sy', 'doctor', '03214530155', 'Johar Town Lahore', 1, NULL, NULL),
(178, ' Dr. Abdul Ahad Kurd', 'abdulahadkurd@care.pk', '$2y$10$uKrdXCiU.rL82/6KqSxdROR1HFgQW6oRmRGAAMreT3STfG8a.dopm', 'doctor', '03214530161', 'Peshawar', 5, NULL, NULL),
(179, ' Dr. Sarah Rafiq', 'sarahrafiq@care.pk', '$2y$10$Rwwt35ouN0XTaN3RlC6fWepNlrAw2S1nx3s3UmOlgrVcFbzBusKdG', 'doctor', '03214530172', 'Clifton Karachi', 3, NULL, NULL),
(180, ' Dr. Junaid Zaffar', 'junaidzaffar@care.pk', '$2y$10$n170idgHwgYBoUFRtpOTyuv5YFelDpMDUAfnoyiI5MgO6V5xsq4k6', 'doctor', '03214530183', 'Garden Town Lahore ', 1, NULL, NULL),
(181, 'Dr. Muhammad Riaz Chaudhry', 'muhammadriaz@care.pk', '$2y$10$vrRdm4WnnoydayPERjMxQ.YEoiGaoMRiJxTuvLZ78dYtHZeJJ.6a.', 'doctor', '03214530194', 'Area Markaz f/10 Islamabad', 2, NULL, NULL),
(182, ' Dr. Bakht Aziz', 'bakhtaziz@care.pk', '$2y$10$uHAtUnLJscWc6SwWc1W9WeNR0sSErO9bbTBb/CfRaoIEYU/M56tXS', 'doctor', '03214530105', 'DHA Phase 4, Lahore', 1, NULL, NULL),
(183, ' Dr. Muhammad Ashraf', 'muhammadashraf@care.pk', '$2y$10$RG6GFfpMYgg4ogD4HGmjme9mK2FM2M2SfcWE3FFyk.LK/wmhLGMpG', 'doctor', '03214530100', 'Johar Town Karachi', 3, NULL, NULL),
(184, 'Dr. Tarique Ali Sheikh', 'tariquealisheikh@care.pk', '$2y$10$S6Makf0t.QLPyjAYi65IM.o/U9q2mDuo.1rbTJAl2aE1v015w9LDu', 'doctor', '03214530101', 'DHA , Islamabad', 2, NULL, NULL),
(185, 'Dr. Muhammad Hafeez', 'muhammadhafeez@care.pk', '$2y$10$Po6gNMYjk8HDXq8tgIrG5u9aI6yaKavI/LBBxkzbpm/APyMH2Kk2q', 'doctor', '03214530102', 'Area Dabgari Garden Peshawar', 5, NULL, NULL),
(186, ' Dr. Syed Nadeem Mansoor', 'syednadeemmansoor@care.pk', '$2y$10$1NV9zXKMsRcsMcb9lwyqW.BSXj6g8JXZQe77.7zAH9mxpT/h0ozF2', 'doctor', '03214530103', 'Area Shalimar Link Road,  Lahore', 1, NULL, NULL),
(187, 'Dr. Mahwash Rashid', 'mahwashrashid@care.pk', '$2y$10$3RZPMsHpoJ78NpuGts6WsuT18/S6By21LDrNGS9Os9BYEBOp9P9u.', 'doctor', '03214530104', 'Area Islamabad', 2, NULL, NULL),
(188, 'Dr. Samina Amanat', 'saminaamanat@care.pk', '$2y$10$bcLvW1fu7Dg7h6wfbT.hvO16J8gdtndKotytpLRga5uOGjoqVlutO', 'doctor', '03214530105', 'Area G-8 Markaz Islamabad', 2, NULL, NULL),
(189, ' Dr. Yasmeen Batool', 'yasmeenbatool@care.pk', '$2y$10$o4wcqu2wM/tOZfWtXy5DROCpV1qhcB9mTexMSxx5jVC3mpzYDLEFq', 'doctor', '03214530106', 'Area Rawalpindi', 4, NULL, NULL),
(190, 'Dr. Zaffar Iqbal', 'zaffariqbal@care.pk', '$2y$10$j6apopwKasheXX5TjGUMh.b9FzL/qj4GgrVHxYeX7qtHkp3NjHldm', 'doctor', '03214530106', 'area , rawalpindi', 4, NULL, NULL),
(191, ' Dr. Uroosa Talib', 'uroosa@care.pk', '$2y$10$.bEKh5ucEeuNNpndWbF1m.r7PfPJShKhHLbTvSi.5qXFOWaGxcgSG', 'doctor', '03414567434', 'Clifton Karachi', 3, NULL, NULL),
(192, 'Bilal Asghar Warraich', 'bilalasghar@care.pk', '$2y$10$H8GTA4cW3FdulSVaPqRHfOYECDL5BLN1qzhP6Uao8UAeD8CKqQ5FS', 'doctor', '03414567421', 'Lahore', 1, NULL, NULL),
(193, 'Dr. Sharif Jan', 'sharifjan@care.pk', '$2y$10$gLRolvMHjIztA1TVEELKdu0lORK.9d1MvCQzQus0E24mP2/Ra5OtC', 'doctor', '03414567496', 'Shahrah-e-Faisal , Karachi', 3, NULL, NULL),
(194, 'Dr. Wajid Jawaid ', 'wajidjawaid@care.pk', '$2y$10$PHsDff3L1oLMRgdf6IhnHu/pet7pJHFfe3cFm4uzww2vUhiI81i1q', 'doctor', '03414567425', 'North Nazmabad Karachi', 3, NULL, NULL),
(195, 'Dr. Muhammad Rizwan Sheikh', 'rizwansheikh@care.pk', '$2y$10$I1BfPOuaB2wRNxAR3kH2PueNsxOuv4Q26FC6I5iIGC5k3Rwtb6ahG', 'doctor', '03414567481', 'Rawalpindi', 4, NULL, NULL),
(196, 'Dr. Lal Muhammad Khan', 'lalmuhammadkhan@care.pk', '$2y$10$IgkDsc3bHEh.gytr1bn4iu.aAvgreu1zSgmi.3UdUq8n1mQxVYB9C', 'doctor', '03214530107', 'DHA , Karachi', 3, NULL, NULL),
(197, 'Dr. Rizwan Arshad', 'rizwanarshad@care.pk', '$2y$10$TxRJrASzjt95b5VzZf3TEeKKz9pUkQIHw7FETtxxIfal70tUwSMWi', 'doctor', '03214530108', 'Garden Karachi', 3, NULL, NULL),
(198, ' Dr. Muhammad Arif', 'muhammadarif@care.pk', '$2y$10$ijxEL4nNIKHRGkzfTj3L2OZiHdh2j4UcYQFT/4L4kkUNqcrZsSVgG', 'doctor', '03214530109', 'Islamabad', 2, NULL, NULL),
(199, 'Dr. Abdul Hannan', 'abdulhannan@care.pk', '$2y$10$NyTtzUDoGMEtsQsi6BbjXOe8OJgne0V/U9wlw8DVKolpQkoRoxBAe', 'doctor', '03214530100', 'Area Askari 10, Lahore', 1, NULL, NULL),
(201, 'Dr. Asdaq Asim', 'asdaq@care.pk', '$2y$10$MrP36z2CVp6VK8wpKfX2T.Fz3Or6gz9N4RXajTYCj5ho9Y8bY9ySy', 'doctor', '03001234568', 'DHA ,Lahore', 1, NULL, NULL),
(202, 'Mohammad Ibrahim', 'mohammadIbrahim@care.pk', '$2y$10$Rb7ol.jgfYZ4QHDIAQtrEOiHQ7jKy8RK/qB7K/W9yV4LsKvHoQ366', 'doctor', '03019876542', 'Area Rawalpindi', 4, NULL, NULL),
(203, 'Dr. Asifa Iqbal', 'asifaiqbal@care.pk', '$2y$10$YskX8dfWtSoDCAJOPL5Tr.kdm/0CFDhCf2E3S0WJTpMj5HIRxVWDi', 'doctor', '03214530138', 'Johar Town Lahore', 1, NULL, NULL),
(204, 'Dr. Ayesha Khan', 'ayesha@care.pk', '$2y$10$ve72hdtop8BvBnF.l54B3.lW00cPnYGDFE5B/Es/9w00.I9WQJjXC', 'doctor', '03019876542', 'Area Markaz f/10 Islamabad', 2, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `fk_patient_user` (`patient_id`),
  ADD KEY `fk_doctor_user` (`doctor_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`disease_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_doctor_city` (`city_id`),
  ADD KEY `department_id` (`dept_id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `site_content`
--
ALTER TABLE `site_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `city_id` (`city_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `disease_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `site_content`
--
ALTER TABLE `site_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_doctor_user` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_patient_user` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`dept_id`),
  ADD CONSTRAINT `fk_doctor_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD CONSTRAINT `doctor_availability_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
