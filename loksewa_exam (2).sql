-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Nov 17, 2026 at 08:05 AM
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
-- Database: `loksewa_exam`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_mcq_exam`
--

CREATE TABLE `active_mcq_exam` (
  `id` int(11) NOT NULL,
  `set_id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` enum('Scheduled','Completed') DEFAULT 'Scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `active_mcq_exam`
--

INSERT INTO `active_mcq_exam` (`id`, `set_id`, `start_datetime`, `end_datetime`, `status`, `created_at`) VALUES
(26, 8, '2026-08-17 19:42:00', '2026-08-17 20:42:00', 'Scheduled', '2026-08-17 13:57:54'),
(27, 9, '2026-08-18 10:00:00', '2026-08-18 11:00:00', 'Scheduled', '2026-08-18 04:15:39'),
(28, 10, '2026-08-18 18:58:00', '2026-08-18 19:00:00', 'Scheduled', '2026-08-18 13:13:29'),
(38, 11, '2026-08-18 21:47:00', '2026-08-18 23:47:00', 'Scheduled', '2026-08-18 14:02:59'),
(39, 10, '2026-08-18 19:54:00', '2026-08-18 12:54:00', 'Scheduled', '2026-08-18 14:09:22'),
(40, 8, '2026-10-27 18:49:00', '2026-10-28 10:49:00', 'Scheduled', '2026-10-27 13:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `active_theory_exam`
--

CREATE TABLE `active_theory_exam` (
  `id` int(11) NOT NULL,
  `set_id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` enum('Scheduled','Completed') DEFAULT 'Scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `active_theory_exam`
--

INSERT INTO `active_theory_exam` (`id`, `set_id`, `start_datetime`, `end_datetime`, `status`, `created_at`) VALUES
(1, 1, '2026-06-04 12:42:00', '2026-06-04 13:42:00', 'Scheduled', '2026-06-04 06:57:41'),
(2, 1, '2026-06-04 12:53:00', '2026-06-04 13:53:00', 'Scheduled', '2026-06-04 07:08:22'),
(3, 1, '2026-06-04 16:36:00', '2026-06-04 17:36:00', 'Scheduled', '2026-06-04 10:51:21'),
(4, 1, '2026-06-04 18:48:00', '2026-06-04 19:48:00', 'Scheduled', '2026-06-04 13:03:21'),
(5, 1, '2026-06-04 19:53:00', '2026-06-04 20:53:00', 'Scheduled', '2026-06-04 14:08:16'),
(6, 1, '2026-06-06 20:45:00', '2026-06-06 20:50:00', 'Scheduled', '2026-06-06 15:00:22'),
(7, 1, '2026-06-09 14:14:00', '2026-06-09 16:14:00', 'Scheduled', '2026-06-09 08:29:19'),
(8, 1, '2026-06-11 19:42:00', '2026-06-11 20:42:00', 'Scheduled', '2026-06-11 13:57:43'),
(9, 3, '2026-06-11 19:49:00', '2026-06-11 19:50:00', 'Scheduled', '2026-06-11 14:04:47'),
(10, 1, '2026-06-14 22:15:00', '2026-06-14 23:15:00', 'Scheduled', '2026-06-14 16:30:51'),
(11, 2, '2026-08-18 19:55:00', '2026-08-18 20:55:00', 'Scheduled', '2026-08-18 14:10:45'),
(12, 2, '2026-08-18 19:56:00', '2026-08-18 23:56:00', 'Scheduled', '2026-08-18 14:11:55');

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` int(11) NOT NULL,
  `chapter_name` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `chapter_name`, `image_path`, `created_at`) VALUES
(4, 'Surveying Methodology & Mapping', '../uploads/chapters/1787064678_6a847166ba2b8.jpeg', '2026-08-18 14:51:18');

-- --------------------------------------------------------

--
-- Table structure for table `exam_sessions`
--

CREATE TABLE `exam_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_ids` text DEFAULT NULL,
  `submitted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_sessions`
--

INSERT INTO `exam_sessions` (`id`, `user_id`, `question_ids`, `submitted`, `created_at`) VALUES
(1, 3, '29,81,30,46,31,5,11,92,100,58,35,79,38,53,95,64,17,32,91,27,43,44,52,28,23,8,36,59,57,77,39,99,2,3,65,70,84,37,74,18,69,55,61,51,63,60,9,87,10,1', 1, '2026-06-04 06:57:45'),
(3, 3, '40,20,63,93,74,21,71,3,55,26,87,16,48,52,47,84,53,8,51,6,35,44,49,38,30,100,82,94,23,10,36,24,98,89,76,96,22,54,88,69,12,90,92,61,29,15,13,86,66,43', 1, '2026-06-04 10:51:47'),
(4, 5, '60,78,51,53,33,77,86,21,49,37,20,76,68,22,75,14,85,95,9,39,15,13,71,62,99,44,6,43,97,63,2,17,69,36,24,50,45,25,55,96,23,16,27,91,34,67,19,94,59,64', 1, '2026-06-04 13:02:09'),
(5, 5, '75,3,97,20,34,9,14,41,55,8,17,67,57,85,61,1,31,29,90,32,71,19,66,81,59,84,6,63,95,37,77,53,99,58,65,15,12,79,21,60,24,11,27,43,23,83,72,47,56,46', 1, '2026-06-04 14:00:10'),
(6, 7, '75,66,43,38,35,29,80,74,62,84,27,53,65,55,31,15,32,11,40,25,49,5,24,20,86,3,45,26,90,93,60,33,82,22,63,77,94,78,69,59,73,34,21,50,39,4,28,88,57,9', 1, '2026-06-06 15:00:30'),
(7, 6, '23,9,10,53,70,87,43,6,11,99,17,93,20,26,29,14,82,42,12,51,68,92,46,19,96,41,65,88,24,86,97,89,1,66,8,64,84,40,4,38,25,27,5,78,15,85,72,37,45,63', 1, '2026-06-09 08:30:00'),
(8, 6, '76,11,50,19,89,10,81,35,13,93,47,30,94,51,90,4,44,53,18,23,73,97,96,57,87,5,64,67,33,17,95,40,78,55,88,27,85,8,22,82,48,74,42,75,9,98,38,56,16,41', 1, '2026-06-09 08:40:46'),
(9, 6, '88,30,12,85,50,39,29,36,70,22,98,68,82,5,46,76,18,60,20,80,84,33,67,7,16,19,73,11,86,79,71,92,59,66,64,34,26,3,44,35,48,41,49,9,89,40,54,97,78,100', 1, '2026-06-11 14:15:25'),
(10, 8, '36,22,4,99,77,88,61,68,59,94,30,3,82,53,38,65,17,37,18,95,41,33,71,60,91,20,15,78,92,72,9,80,70,29,25,63,39,54,56,11,81,43,66,84,79,24,48,40,74,86', 1, '2026-06-14 16:32:59'),
(11, 8, '64,88,42,69,72,25,35,10,97,50,28,51,1,99,3,94,60,91,16,20,19,11,63,13,78,57,68,53,52,65,90,14,85,73,70,29,6,27,9,22,7,21,49,31,24,5,95,54,40,55', 1, '2026-06-28 15:37:43'),
(12, 3, '86,15,48,87,59,76,18,82,72,41,52,81,31,2,44,83,9,91,6,80,88,27,100,74,94,71,23,55,62,51,29,77,78,16,11,56,75,42,33,1,50,20,45,21,84,40,5,43,24,67', 1, '2026-06-30 14:03:48'),
(13, 6, '49,85,20,76,33,3,32,13,27,89,31,21,78,92,54,81,68,52,69,30,97,67,83,98,37,44,73,41,6,53,90,82,63,66,84,10,8,100,25,46,11,88,47,5,56,70,91,93,7,15', 1, '2026-07-04 13:13:40'),
(14, 8, '9,85,67,21,98,31,87,61,41,48,33,43,90,84,94,11,97,20,81,15,75,64,26,16,92,65,82,32,38,13,46,69,78,51,36,88,74,25,10,37,68,57,23,22,17,40,4,66,1,12', 1, '2026-07-04 13:17:32'),
(15, 6, '96,92,60,1,82,13,91,24,51,83,34,78,62,31,46,7,47,63,17,72,54,57,50,75,79,27,88,74,28,15,71,58,89,56,4,99,87,23,20,25,39,10,49,73,84,16,70,40,8,76', 1, '2026-07-04 13:29:44'),
(16, 8, '97,21,29,70,54,91,42,81,77,17,43,33,95,19,5,100,8,84,56,37,14,62,12,90,44,46,51,82,53,79,58,28,67,88,32,78,59,30,13,57,10,24,76,74,80,52,93,31,27,55', 1, '2026-07-08 13:24:01'),
(17, 8, '94,60,45,83,30,50,1,58,43,75,16,65,11,77,19,39,78,85,74,42,82,2,52,59,35,100,61,67,36,73,28,68,66,81,34,54,8,62,18,21,98,15,12,57,4,47,13,79,96,90', 1, '2026-07-08 13:33:54'),
(18, 6, '19,23,47,97,16,91,42,3,49,53,4,100,87,64,31,18,15,82,36,92,94,5,46,12,38,27,95,28,84,89,39,67,75,88,78,32,8,76,33,90,24,58,30,50,2,43,85,93,14,56', 1, '2026-07-08 13:50:31'),
(19, 6, '51,37,66,34,5,8,69,64,47,33,58,74,15,18,32,80,55,92,84,4,20,26,23,86,43,25,71,9,63,14,3,42,79,83,38,30,28,24,91,61,11,27,65,45,44,41,10,72,2,76', 1, '2026-07-08 13:52:58'),
(20, 8, '15,97,65,99,13,83,88,19,60,67,7,51,68,77,79,76,12,20,27,53,36,29,75,87,1,30,41,94,11,47,54,78,63,42,74,40,59,90,33,26,22,72,3,69,37,32,85,44,100,73', 1, '2026-07-08 13:53:45'),
(21, 6, '37,19,8,31,59,93,55,65,35,85,56,7,98,67,82,49,73,91,68,94,27,61,58,51,10,24,14,52,80,64,57,26,78,90,99,100,20,81,54,86,83,69,5,23,3,36,11,66,6,40', 1, '2026-07-13 04:28:21'),
(22, 6, '20,114,245,131,69,248,66,134,76,19,46,44,174,227,143,189,162,27,7,52,205,3,206,149,84,165,89,220,63,148,231,150,238,11,145,90,239,24,106,33,104,77,26,147,98,115,247,133,158,79', 1, '2026-08-17 13:58:29'),
(23, 6, '219,152,77,191,149,88,110,235,31,4,210,242,164,68,139,40,188,53,144,135,104,175,78,246,20,62,70,196,64,162,8,107,18,45,124,114,14,94,65,157,165,167,85,213,150,155,137,216,41,15', 1, '2026-08-17 14:23:48'),
(24, 8, '56,167,102,25,1,135,93,224,114,6,182,247,81,69,10,237,250,50,85,204,71,78,223,168,242,62,75,20,159,55,158,22,14,43,213,44,200,233,234,137,24,99,199,147,2,11,31,86,107,52', 1, '2026-08-17 14:24:20'),
(25, 5, '41,51,163,239,39,201,162,123,184,167,110,46,72,37,216,153,116,146,176,81,26,93,196,246,186,13,147,219,124,237,210,98,249,183,71,209,135,105,150,10,74,57,108,211,62,15,159,208,60,194', 1, '2026-08-17 14:27:03'),
(26, 5, '23,102,126,66,192,134,250,5,131,94,9,169,115,165,154,232,226,151,3,247,60,237,204,38,225,97,41,132,73,234,42,188,113,109,187,105,44,77,34,141,35,63,197,48,189,15,107,16,166,158', 0, '2026-08-17 14:32:13'),
(27, 6, '211,239,145,228,1,117,74,114,181,94,137,233,18,176,110,97,195,95,204,189,143,212,29,170,25,223,186,62,235,51,89,172,139,248,242,224,92,16,102,22,119,32,7,109,64,141,83,155,10,66', 0, '2026-08-18 04:16:47');

-- --------------------------------------------------------

--
-- Table structure for table `mcq_questions`
--

CREATE TABLE `mcq_questions` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` char(1) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `set_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mcq_questions`
--

INSERT INTO `mcq_questions` (`id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `feedback`, `created_at`, `set_id`) VALUES
(1, 'Which of the below is not a temporary adjustment of prismatic compass?', 'centring', 'levelling', 'Focusing prism', 'adjusting sight vane', 'D', 'Adjust that can apply during field are tempory adjustment where sight vane adjustment is permanent adjustment, which cannot adjust during field survey', '2026-06-04 06:39:15', 0),
(2, 'The area of an irregular suface on map can measrued with…..', 'Pantograph', 'Sextant', 'Clinometer', 'Planimeter', 'D', 'Pantograph: enlargement & reduction, sextant:Angle, Clinometer: v angle, Planimeter: Area measurement on map with grid.', '2026-06-04 06:39:15', 0),
(3, 'On digtal cadastral survey using TS, the temporary parcel nubmer in sketch is given by………color.', 'Black', 'Blue', 'Red', 'Green', 'C', 'Digital SOP,2072, Section-5.', '2026-06-04 06:39:15', 0),
(4, 'If 10 man can do a work in 4 days. How many days will it taken 20 men to do the work correctly?', '25', '30', '20', '10', 'C', 'm1*d1 = m2*d2   , 10*40 = 20* d2 ,  d2 = 20', '2026-06-04 06:39:15', 0),
(5, 'The coordinate of A are 100 N  & 200 E. Whereas that of B are 100 S & 200 E, The length of AB is ……', '200', '250', '350', '300', 'A', 'd = √((E2-E1)2+(N2-N1)2)', '2026-06-04 06:39:15', 0),
(6, 'In truely level theodolite, the relation between vertical axis and  plumb line is…….?', 'Concide', 'parallel', 'perpendicular', 'Non relation', 'A', 'In adjusted theodolite, both axis must coinside.', '2026-06-04 06:39:15', 0),
(7, '१६ औँ आवधिक योजनाको अन्त्यसम्म कति प्रतिशत आर्थिक वृद्धिको लक्ष्य लिइएको छ ?', '७.३', '७.५', '१०.३', '८.५', 'A', '७) A', '2026-06-04 06:39:15', 0),
(8, 'नगरपालिकाले नगर कार्यपालिका बनाउँदा दलित वा अल्पसङ्ख्यक समुदायबाट नगरसभाले कति जना निर्वाचित गर्दछ ?', '३', '४', '२', '७', 'C', '८) C', '2026-06-04 06:39:15', 0),
(9, 'आरोग्य तत्व अन्तर्गत तलको मध्ये कुन पर्दैन?', 'संस्थाको नीति तथा प्रशासन', 'व्यक्तिगत जीवन', 'चुनौतीपूर्ण कार्य', 'तलब भत्ता', 'C', '९) C', '2026-06-04 06:39:15', 0),
(10, 'प्रशासन सञ्चालनका लागि जङ्गबहादुर राणाको शासन कालमा तयार पारिएको पहिलो दस्तावेज कुन हो ?', 'प्रशासन सेवा सञ्चालन ऐन, २०१४', 'नेपालको मुलुकी ऐन, १९१०', 'माथिका दुवै', 'कुनै पनि होइन', 'B', '१०) B', '2026-06-04 06:39:15', 0),
(11, 'The value of the quantity which is absotuly free all type of error is known as', 'True value', 'observed value', 'Most probable value', 'Residual value', 'A', 'Error:Measured Value-true value, True value = measured value+correction. Observed value:- mesured value of the quantity, Most probable value:- The closest a most reliable value of the quantity. Residual value:- Difference between measured value and most probable value.', '2026-06-04 06:39:15', 0),
(12, 'Pick out the correct statements (s) \n(i) Direct Leveling is more precise than indirect leveling \n(ii) Trigonometric Leveling gives better result than spirit leveling \n(iii) Barometric leveling gives the best results.', 'only (I) is correct', 'only (ii) is correct', 'only (iii) is correct', 'Both (i) & (ii) are correct', 'A', 'Direct/sprit/geodatic levelling in most precise method of levelling.', '2026-06-04 06:39:15', 0),
(13, 'Which one of the following is large scale?', '1cm = 10km', '1cm=100m', '1cm = 500km', '1cm=1000m', 'B', 'Convert all sacle in RF & compare them, 1cm = 100 m , 1:10000', '2026-06-04 06:39:15', 0),
(14, 'What does the symbol of two lines behind figure like 20 indicate in your survey work?', 'Second', 'Degree', 'Minutes', 'Guns', 'A', 'Degree = 20°, minutes= 20\', Second =20\".', '2026-06-04 06:39:15', 0),
(15, 'For the precision of work, the surface of the bench-marks should be', 'Horizontal', 'Undulation', 'Spherical', 'All of the above', 'C', 'Spherical surface has only one RL on top surface & also provide accurate position.', '2026-06-04 06:39:15', 0),
(16, 'Third order Triangulation कार्यका लागि कति सेट Reading गर्नु पर्छ ?', '३ सेट', '६ सेट', '९ सेट', '१२ सेट', 'B', 'Basic first orders: special measurements, 1st orders : 12 sets., 2nd  orders: 9 sets, 3rd orders: 6 sets, 4th order : 3 sets', '2026-06-04 06:39:15', 0),
(17, 'Trigonometrical points हरूमध्ये सबैभन्दा परिशुद्ध कुन हो ?', 'Basic first Order', 'First Order', 'Second Order', 'All of the above', 'A', 'Accuracy: Basic first orders > first order> second order> 3rd> 4th', '2026-06-04 06:39:15', 0),
(18, 'Theodolite सर्वेक्षण गर्दा लेफ्ट फेस र राइट फेस दुवै पढ्नुको कारण के हो ?', 'कोलिमेसन एरर कम', 'जियोमेट्रिकल करेक्सन गर्न', 'ट्रेभर्स एड्जस्टमेन्ट', 'प्वाइन्ट पोजिसनिङ', 'A', 'Eliminate collimation error', '2026-06-04 06:39:15', 0),
(19, 'Precise levelling गर्दा यन्त्रबाट स्टाफको दुरी अधिकतम कति मिटरसम्मको हुनुपर्छ ?', '२५ मिटरसम्मको', '३० मिटरसम्मको', '३५ मिटरसम्मको', '४० मिटरसम्मको', 'A', 'first order / precise levelling: 25m,  2nd order: 30m, Third order: 35 m', '2026-06-04 06:39:15', 0),
(20, 'Temporary bench Mark कसलाई भनिन्छ ?', '२ वर्ष रहने', 'सधैँका लागि स्थिर रहने', 'काम सकिनासाथ उखेलिने', 'कमसे कम क्षेत्रीय कार्य अवधिसम्म रहने', 'D', 'TBM:- Bench mark which is maintained at least for completion of field work.', '2026-06-04 06:39:15', 0),
(21, 'स्थलरूप नक्सामा होचाइ अग्लाइ देखाउने सबैभन्दा परिशुद्ध विधि कुन हो ?', 'Contouring', 'Hachuring', 'Hill shading', 'Smearing', 'A', 'Contouring method is most precise & easy method of height representation.', '2026-06-04 06:39:15', 0),
(22, 'Trig control points का आधारमा सर्वप्रथम कुन जिल्लामा कित्ता नापी गरिएको थियो ?', 'भक्तपुर', 'धनकुटा', 'मकवानपुर', 'कास्की', 'C', 'While completion of cadastral survey: Trig: 37 Districts, free sheet: 38 Districts.', '2026-06-04 06:39:15', 0),
(23, 'What do you mean by \"Mutation\" in cadastral Survey?', 'Sub- division of land parcels', 'amalgamation of two parcles into one', 'Change of ownership overland parcels', 'All of the above', 'A', 'Mutation : कित्ताकाट (sub-division of Land parcels), कित्ता एकीकरण :- Amalgamation of two parcels into one.', '2026-06-04 06:39:15', 0),
(24, 'In Chain Survey, नापी क्षेत्रको लिङ्कबाट करिब बीच भागबाट गएको सबै भन्दा लामो रेखालाई के भनिन्छ ?', 'Chain line', 'Check line', 'Ice line', 'All of the above', 'A', 'Chain line: Longest line in whole survey area, main survey line is called chain line. Check line: Line which run in the field to Check accuracy of field work.', '2026-06-04 06:39:15', 0),
(25, 'कित्ता नापीको समयमा आवश्यक control Station हरू छनोटका लागि निम्नलिखित मध्ये कुन सर्वेक्षण तरिका अपनाइन्छ ?', 'Trilateration', 'Triangulation', 'Traversing', 'all of above', 'D', 'All method can be used but major CP are establish by Geodatic Division & minor points can densify by Survey Toli office.', '2026-06-04 06:39:15', 0),
(26, 'जग्गा (नापजाँच) ऐन २०१९ अनुसार जग्गाको क्षेत्रफल कायम गर्दा कुन हिसाबले गर्नुपर्दछ ?', '१ हेक्टर बराबर १०,००० वर्ग मिटर', '१ हेक्टर बराबर २०,००० वर्ग मिटर', '१ हेक्टर बराबर ३०,००० वर्ग मिटर', '१ हेक्टर बराबर ४१०,००० वर्ग मिटर', 'A', 'Hector & Sq.m, ऐन को दफा ४-(१) बमोजिम क्षेत्रफल कायम गर्दा Hector & sq.m वर्गमिटरमा राख्ने, दशमलव पछाडि २ अङ्कसम्म राख्ने ।', '2026-06-04 06:39:15', 0),
(27, 'तलका मध्ये कुन चाहिँ Three point problem अन्तर्गत को तरिका हो ?', 'Tracing paper method', 'Bassel’s Method', 'Trial and error method', 'All of the above method', 'D', 'Method of PT Orientation after resection by three points : i) Tracing paper method  ii) bassel\'s method  iii) Trial & Error method', '2026-06-04 06:39:15', 0),
(28, 'जिल्लास्थित नापीशाखा कार्यालयमा जग्गाको रेकर्ड अध्यावधिक राख्ने अभिलेख कुन हो ?', 'फिल्डबुक', 'रोक्का रजिष्टर', 'प्लट रजिष्टर', 'लालपुर्जा', 'C', 'Only plot register are updated, field book never update after handover while Rokka register are in LRO & Ownership certificates are with land owner.', '2026-06-04 06:39:15', 0),
(29, 'Read the following two statements and select the correct answer. \n(i) MUTM projection system is adopted by Nepal \n(ii) MUTM used secant projection', 'Only (i) is correct', 'Only (ii) is correct', 'Both are Correct', 'none are Correct', 'C', 'MUTM projection system is used by Nepal, Which utilize conformal, cylindrical, secant & transverse projection, While recently published political & administrative map of Nepal used LCC projection system.', '2026-06-04 06:39:15', 0),
(30, 'कुनै एक अर्ध गोलाकार चित्रमा केन्द्रको एक छेउबाट अन्त सम्म कोणीय दुरी नाप्दा जम्मा कति डिग्री नाप गर्न सकिन्छ ?', '3600', '1800', '900', '450', 'B', 'Whole circle is 3600, Half part of circle = 3600/2= 1800', '2026-06-04 06:39:15', 0),
(31, 'In zenithal System Theodolite, the faces left and face right relation in vertical circle Reading is', 'Difference is 1800', 'Sum is 3600', 'Sum is 2700', 'Difference', 'B', 'In zenithal angle, sum of L & R face reading is 3600 except wild T3 has 1800 .', '2026-06-04 06:39:15', 0),
(32, '1:500 मान नापमा ५० × ५० सेन्टिमिटर किनारा (ग्रिड) भएको नक्साले कति क्षेत्रफल ढाक्छ ?', '०.०६२५ वर्ग किलो मिटर', '०.२५०० वर्ग किलो मिटर', '६२५ वर्ग किलो मिटर', '२५०० वर्ग किलो मिटर', 'A', '250m * 250m = 62500/1000000 km2 = 0.0625 km2', '2026-06-04 06:39:15', 0),
(33, 'The shrinkage factor of an old Map is 24/25 and RF is 1/2400, then distorted scale of the Map is', '1/2400', '1/2600', '1/2500', '1/3200', 'C', '24/25*(1/2400) = 1/2500', '2026-06-04 06:39:15', 0),
(34, 'निम्नलिखित मान मापकरू मध्ये कुन चाहिँ प्लानको मानमान हुन सक्छ ?', '1:20000', '1:10000', '1:1500', '1:250', 'D', 'Plan has large scale (1:250 large scale among four options)', '2026-06-04 06:39:15', 0),
(35, 'तलका सर्वेक्षण मध्ये कुन चाहिँ जमिन सर्वेक्षणको किसिममा पर्दैन ?', 'टोपोग्राफिकल सर्वेक्षण', 'कित्ता नापी', 'सहरी सर्वेक्षण', 'भवन सर्वेक्षण', 'D', 'Building Survey is not assiciated with land survey.', '2026-06-04 06:39:15', 0),
(36, 'सप्तकोशीको नदीको सबैभन्दा ठुलो सहायक नदी कुन हो ?', 'तमोर', 'अरुण', 'लिखु', 'तामाकोशी', 'B', '३६) B', '2026-06-04 06:39:15', 0),
(37, 'लुम्बिनी गुरुयोजनाका डिजाइनर को हुन् ?', 'वि फोर्न', 'केन्जो टाङ्गे', 'लुकाङ', 'जेम्स हवन', 'B', '३७) B', '2026-06-04 06:39:15', 0),
(38, '१५ औँ योजनाको अन्त्यमा नेपालको आर्थिक वृद्धिदर कति हुने अनुमान गरिएको हो ?', '१०.३%', '१०.५%', '९%', '१०%', 'A', '३८) A', '2026-06-04 06:39:15', 0),
(39, 'विश्व सिमसार दिवस कहिले मनाइन्छ ?', 'फेब्रुअरी २', 'जनवरी २', 'मार्च २', 'डिसेम्बर २', 'A', '३९) A', '2026-06-04 06:39:15', 0),
(40, 'चट्टानसम्बन्धी अध्ययन गर्ने विज्ञानलाई के भनिन्छ ?', 'Neurology', 'Cosmology', 'Petrology', 'Ornithology', 'C', '४०) C', '2026-06-04 06:39:15', 0),
(41, 'Ascorbic acid कुन भिटामिनको वैज्ञानिक नाम के हो ?', 'Vitamin A', 'Vitamin B', 'Vitamin C', 'Vitamin D', 'C', '४१) C', '2026-06-04 06:39:15', 0),
(42, 'नेपालको संविधानको अनुसूची ९ मा रहेको सङ्घ, प्रदेश र स्थानीय तहको अधिकारको साझा सूचीमा कतिवटा अधिकारका विषयहरू रहेका छन् ?', '३५', '२५', '१५', '२२', 'C', '४२) C', '2026-06-04 06:39:15', 0),
(43, 'संयुक्त राष्ट्र सङ्घको मोटो (motto) के रहेको छ ? (Motto of United Nations Organization (UNO) is?)', 'It’s your world', 'One vision, One identity, one Community', 'United in diversity', 'Agenda for development', 'A', '४३) A', '2026-06-04 06:39:15', 0),
(44, 'नेपालमा जिन्सी श्रेस्ता (Inventory record or Store record) राख्ने कार्यको सुरुवात कहिले भएको थियो ?', 'वि.सं. २०२० मा १', 'वि.सं. २०२० पुस ११', 'वि.सं. २०२० असोज १', 'वि.सं. २०२० वैशाख १', 'A', '४४) A', '2026-06-04 06:39:15', 0),
(45, 'सचिव र मुख्य सचिवको पदलाई कस्तो प्रकारको पद भनिन्छ ?', 'प्रथम श्रेणी', 'द्वितीय श्रेणी', 'तृतीय श्रेणी', 'विशिष्ट श्रेणी', 'D', '४४) D', '2026-06-04 06:39:15', 0),
(46, 'निजामती कर्मचारीहरू कति वर्षसम्म सेवामा बहाल रहन सक्छन् ?', '५५ वर्ष', '५८ वर्ष', '६० वर्ष', '६२ वर्ष', 'B', '४६) B', '2026-06-04 06:39:15', 0),
(47, 'नेपालको संविधानको भाग १० को कति धारामा सङ्घीय सरकारको राजस्व र व्यय सम्बन्धी व्यवस्था रहेको छ ?', 'धारा ११५', 'धारा ११९', 'धारा १२५', 'धारा १३०', 'B', '४७) B', '2026-06-04 06:39:15', 0),
(48, 'वैज्ञानिक व्यवस्थापनका पिता भनेर कसलाई चिनिन्छ ?', 'फ्रेडरिक टेलर', 'हेनरी फेयोल', 'एडम स्मिथ', 'एल्टन मायो', 'A', '४८) A', '2026-06-04 06:39:15', 0),
(49, 'नेपालमा क्षतिपूर्ति सहितको नागरिक बडापत्रको सुरुवात कहिले गरिएको थियो ?', 'वि.सं. २०७० वैशाख १', 'वि.सं. २०७० वैशाख २', 'वि.सं. २०६९ वैशाख १', 'वि.सं. २०६९ वैशाख २', 'B', '४९) B', '2026-06-04 06:39:15', 0),
(50, 'Outsourcing, Contracting out, Joint venture, E-bidding, nodal officer, Toll free telephone number आदि सार्वजनिक सेवा प्रवाहका …… अभ्यासहरू हुन् ।', 'नवीन', 'परम्परागत', 'खराब', 'कुनै पनि होइन', 'A', '५०) A', '2026-06-04 06:39:15', 0),
(51, 'The imaginary line passing through the intersection of cross hair, the optical center of the objective & it’s elongation is known as..?', 'line of sight', 'line of collimation', 'Axis of Telescope', 'both a & b', 'D', 'Also called line collimation, axis of telescope only passes through eye pieces & objective optical center.', '2026-06-04 06:39:27', 0),
(52, 'System of measurement in which the angle is measured in radians called the..?', 'Circular system', 'sexagesimal system', 'MKS system', 'CGS system', 'A', 'Radian(π) is one of method of angular measurement & also called Circular system.', '2026-06-04 06:39:27', 0),
(53, 'If the vertical angle of a line of sight is positive, it indicated that...', 'Line sight above horizontal plane', 'Line of sight on horizontal plane', 'line of sight below horizontal plane', 'line of sight towards to nadir', 'A', 'Line of sight above horizontal plane : +ve , Below: -ve & on: 0', '2026-06-04 06:39:27', 0),
(54, 'In digital Cadastral survey, the difference between reading of angular measurement on left & right face in T.S is….?', '± 5ccg', '± 50ccg', '± 25ccg', '75ccg', 'C', 'Digital SoP, 2072, Section – 3. L-R = 200g ± 50 ccg.', '2026-06-04 06:39:27', 0),
(55, 'If a businessman sells 40% of his dragon fruits & has 420 left, how many Dragon fruits did he have initially?', '553', '660', '550', '700', 'D', '60% = 420 , 100% = 700', '2026-06-04 06:39:27', 0),
(56, 'दुई अलग अलग बजेट पेस गर्ने मुलुक तलका मध्ये कुन हो ?', 'फ्रान्स', 'भारत', 'बेलायत', 'कुनै पनि होइन', 'B', '६) भारत', '2026-06-04 06:39:27', 0),
(57, '१६ औँ आवधिक योजनाले योजनाको अन्त्य सम्ममा सुरक्षित रूपमा व्यवस्थित सरसफाइ सेवाबाट लाभान्वित जनसङ्ख्या कति प्रतिशत पुर्‍याउने लक्ष्य लिएको छ ?', '६५', '७६', '८५', '९९', 'A', '७) ६५%', '2026-06-04 06:39:27', 0),
(58, 'तलका भनाइहरू विचार गर्नुहोस् (गलत पहिचान गर्नुहोस्) :', 'SMS: Short Message System', 'CFL: Compact Fluorescent Lamp', 'DNS: Domain Name software', 'IP: Internet protocol', 'C', '८) DNS को सही रूप Domain Name System हो (Software होइन) ।', '2026-06-04 06:39:27', 0),
(59, 'A Piece Rate System, Shop Management, On the Art of Cutting Metals, The Principles of Scientific Management नामका कृतिहरूका लेखक को हुन् ?', 'F.W. Taylor', 'H. Fayol', 'Weber', 'Peter Drucker', 'A', '९) F.W. Taylor', '2026-06-04 06:39:27', 0),
(60, 'नेपालमा ४जी (4G) सेवाको सुरुवात कहिले देखि भएको हो ?', 'वि.सं. २०७३ पुस १९', 'वि.सं. २०७४ पुस १९', 'वि.सं. २०७३ पुस १७', 'वि.सं. २०७४ माघ १७', 'C', '१०) वि.सं. २०७३ पुस १७', '2026-06-04 06:39:27', 0),
(61, 'Back–sight and fore–sight distances are made equal for:', 'balancing the line', 'minimizing the source of error', 'Speeding of the work', 'none of these', 'B', 'BS & FS made equal (Balancing of sight) to minimizing the sources of error.', '2026-06-04 06:39:27', 0),
(62, 'Leveling is the process of determination of:', 'Vertical angle', 'horizontal angle', 'Difference of height', 'Distance', 'C', 'Method of measuring vertical distance (height difference) in vertical plane or about H-plane.', '2026-06-04 06:39:27', 0),
(63, 'Who is responsible for the maintenance of control points?', 'geodetic survey', 'cadastral survey headquarter', 'survey section in self', 'none of them', 'A', 'Geodetic Division under DoS responsible for regular maintenance of CP.', '2026-06-04 06:39:27', 0),
(64, 'Trilateration मा side हरूको नाप लिन कुन यन्त्रको प्रयोग गरिन्छ ?', 'distomat', 'geodimeter', 'tellurometer', 'all of these', 'D', 'All are the types of EDM so all can use.', '2026-06-04 06:39:27', 0),
(65, 'चौथो दर्जाको नियन्त्रण बिन्दुको नाप कुन सर्वेक्षण को कार्यमा गरिन्छ ?', 'Geodetic', 'cadastral survey', 'Topographical survey', 'All', 'B', '4th order points are use on cadastral purpose while 5th are used on engineering works, 2nd & 3rd are used on topographical mapping purpose.', '2026-06-04 06:39:27', 0),
(66, '1 Hectare = ? Square meter', '10000', '15000', '1000', '0.1', 'A', '1 Hectare: 10000 sq.m = 1.48 Bigha = 590.61 Dhur = 29.53 Kattha. 1 Hectare: 19.66 Ropani = 314.5 Aana = 1258.02 Paisa = 5032.06 Dam.', '2026-06-04 06:39:27', 0),
(67, 'नेपाल सरकार नापी विभागबाट केही समय अगाडि तयार पारिएको सगरमाथा अङ्कित Topographical map sheet कुन मानमानमा छापिएको छ ?', '१:५००००', '१:१००००', '१:२५०००', 'माथिका कुनै पनि होइन', 'B', 'Sagarmatha map & Kathmandu valley maps are prepared in 1:10000 scale.', '2026-06-04 06:39:27', 0),
(68, 'On the basis of developable surface which is not the type of projection', 'Transverse', 'cylindrical', 'Conical', 'planar', 'A', 'Property being preserved: i) conformal, ii) Equivalent iii) Equidistant. Developable Surface: i) Cylindrical ii) Conical iii) Planar/Azimuthal. Based on case: i) Normal/Tangent ii) Secant. Based on Orientation: i) Normal ii) Transverse iii) Oblique', '2026-06-04 06:39:27', 0),
(69, 'Which projection is adopted in Nepal to represent the sphere of the earth in plan sheet of paper?', 'Conical projection', 'Cylindrical Projection', 'U.T.M. (Universal Transverse Mercator)', 'None of these', 'B', 'Conformal, cylindrical, secant, transverse projection with MUTM system is used. (Note: Hint specifies Cylindrical type)', '2026-06-04 06:39:27', 0),
(70, 'Land-owner deserves compensation for the control point fixed by survey. Choose any of the following area he deserves compensation', 'Area determined by the Scale of Map', 'area covered by trig - point', '1.55 Meter of land all around the point', 'none of these', 'C', 'Land survey & measurement act, 2019, section:6(4). 1.55 m radius or area 7.55 m2', '2026-06-04 06:39:27', 0),
(71, 'Which Survey prepares Map on Largest Scale?', 'Marine Survey', 'Cadastral Survey', 'Topographical Survey', 'Geodetic Survey', 'B', 'Cadastral Survey (1:1250, 1:500, 1:2500)', '2026-06-04 06:39:27', 0),
(72, 'Which material is used for accurate linear measurement?', 'Steel', 'Copper', 'Invar', 'Brass', 'C', 'Invar tape: Made of alloy of 36% Nickel & 64% steel.', '2026-06-04 06:39:27', 0),
(73, 'सर्वेक्षणमा कति किसिमका गल्ती हुने गरेका छन् ?', '२', '३', '४', '५', 'B', 'Mistake/Blunder, Systematic/Cumulative & Random/Compensative.', '2026-06-04 06:39:27', 0),
(74, 'कोण नाप्ने कति किसिमका एकाइहरू छन् ?', '२', '३', '४', '५', 'D', '360° = 400g = 24 hr = 2π radian = 6400 mils (5 units)', '2026-06-04 06:39:27', 0),
(75, 'टेरुरोमिटर (Tellurometer) यन्त्रबाट शुद्धताका साथ कति दुरीसम्म नाप्न सकिन्छ ?', '१० किलो मिटर', '५० किलो मिटर', '१०० किलो मिटर', '२००० किलो मिटर', 'C', 'Tellurometer can measure upto 100 km on ideal condition', '2026-06-04 06:39:27', 0),
(76, 'Declination of 3° east means', 'Magnetic north is 3° east of true north', 'Magnetic north is 3° west of true north', 'True north is 3° east of magnetic', 'None of these', 'A', 'Magnetic meridian is east than true meridian, -ve for west & + ve for east.', '2026-06-04 06:39:27', 0),
(77, 'Survey is preferred with reference to true meridians because these:-', 'Converge at pole', 'Do not change with time', 'Facilitate plotting', 'All of these', 'B', 'Do not change with time.', '2026-06-04 06:39:27', 0),
(78, 'What will be the correction for curvature for a distance of 1000m?', '1.0673m', '0.0785 m', '0.785 m', '0.00785 m', 'B', '0.0785 D^2 m , Where D = Distance in KM so 0.0785*(1)^2 = 0.0785 m', '2026-06-04 06:39:27', 0),
(79, 'Optical square is based on the principle of:', 'Reflection', 'Refraction', 'Double reflection', 'Double refraction', 'C', 'Based on Double reflection not refraction, Two mirror set on 45° so incident & reflected rays intersect on 90°', '2026-06-04 06:39:27', 0),
(80, 'यदि अक्षांशको सुरु बिन्दु रेखा भूमध्यरेखा हो भने देशान्तरको सुरु कुन रेखा हो ?', 'मकर रेखा', 'अन्तर्राष्ट्रिय तिथि रेखा', 'ग्रीनविच रेखा', 'माथिका कुनै पनि होइन', 'C', 'Greenwich meridian assumed as the origin for longitude line.', '2026-06-04 06:39:27', 0),
(81, 'If Sinβ = cosβ then β becomes?', '0 degree', '45 degree', '90 degree', '180 degree', 'B', 'Sinβ = Cosβ, Sinβ/Cosβ = 1, Tanβ = Tan45°, β = 45°', '2026-06-04 06:39:27', 0),
(82, 'नापी विभागको स्थापना कहिले भयो ?', 'वि.सं. २०१४', 'वि.सं. १९९६', 'वि.सं. २०१५', 'वि.सं. २०१६', 'A', 'वि.सं. २०१४-०२-१४ अर्थ मन्त्रालय अन्तर्गत स्थापना भएको ।', '2026-06-04 06:39:27', 0),
(83, 'Which sheet lies east of 102-1240-4?', '102-1240-4', '102-1241-3', '157-1201-3', 'none of these', 'C', 'Divisible by 2 so -3, 1240 divisible by 40 so lies on 1:2500 sheet margin so subtract 39 & 102 is also divisible by 6 so lies on zone edge so add 55.', '2026-06-04 06:39:27', 0),
(84, 'यदि कुनै १:१००,००० मानमान नक्सामा ५० से.मी. × ५० से.मी. क्षेत्रफल प्रतिनिधित्व गरेको छ भने उक्त नक्साले कति क्षेत्रफल ढाकेको हुन्छ ?', '१०० वर्ग कि.मी.', '५,००० वर्ग कि.मी.', '१,५०० वर्ग कि.मी.', '२,५०० वर्ग कि.मी.', 'D', '50000m * 50000m = 2500000000 m2 = 2500 km2', '2026-06-04 06:39:27', 0),
(85, 'Which is not the segment of GNSS….', 'Space', 'Control', 'User', 'Satellite', 'D', 'Segment/Components/system Architecture: i) Space, ii) Control, iii) User Segment.', '2026-06-04 06:39:27', 0),
(86, 'पहाडी क्षेत्रको चुरे पर्वत श्रेणीलाई Water recharge in Terai भनेर चिनिन्छ भने Hill station of Nepal भनेर केलाई चिनिन्छ ?', 'भित्री मधेस', 'भावर प्रदेश', 'महाभारत पर्वत', 'मध्यभूमि', 'C', '३६) महाभारत पर्वत', '2026-06-04 06:39:27', 0),
(87, 'जनताको घरको धुरीबाट धुवाँ ननिस्केसम्म भोजन नगर्ने राजा को हुन् ?', 'महेन्द्र मल्ल', 'यक्ष मल्ल', 'प्रताप मल्ल', 'अरि मल्ल', 'A', '३७) महेन्द्र मल्ल', '2026-06-04 06:39:27', 0),
(88, 'छैटौँ कृषि गणना अनुसार नेपालको सबैभन्दा बढी धान फल्ने जिल्ला कुन हो ?', 'मोरङ', 'झापा', 'सुनसरी', 'बारा', 'B', '३८) झापा', '2026-06-04 06:39:27', 0),
(89, 'दिगो विकासको लक्ष्यहरू मध्ये लक्ष्य नं. ४ मा के रहेको छ ?', 'गरीबीको अन्त्य', 'भोकभरीको अन्त्य', 'स्वस्थ र समुन्नत समाज', 'गुणस्तरीय शिक्षा', 'D', '३९) गुणस्तरीय शिक्षा', '2026-06-04 06:39:27', 0),
(90, 'Prince of experiment भनेर कसलाई चिनिन्छ ?', 'न्यूटन', 'जोन डाल्टन', 'माइकल फाराडे', 'चार्ल्स डार्विन', 'C', '४०) माइकल फाराडे', '2026-06-04 06:39:27', 0),
(91, 'अक्सिजनको शरीरमा सञ्चार कसले गर्दछ ?', 'RBC', 'WBC', 'Platelets', 'Both A and B', 'A', '४१) RBC', '2026-06-04 06:39:27', 0),
(92, 'वि.सं. २०७२ सालको नेपालको संविधान कति औँ संविधान हो ?', '५', '६', '७', '९', 'C', '४२) ७', '2026-06-04 06:39:27', 0),
(93, 'SAARC को स्थापना कहिले भएको हो ?', '1985 dec 6', '1985 dec 8', '1985 dec 10', '1985 dec 12', 'B', '४३) 1985 dec 8', '2026-06-04 06:39:27', 0),
(94, 'विदेशी राष्ट्रसँग भएको सम्झौता कहिले सम्ममा धुल्याउन (Destroy) सकिन्छ ?', 'काम तामेल भएको १ वर्षमा', 'काम तामेल भएको ५ वर्षमा', 'काम तामेल भएको १० वर्षमा', 'कहिले धुल्याउन सकिन्न', 'D', '४४) कहिले धुल्याउन सकिन्न', '2026-06-04 06:39:27', 0),
(95, 'सन्देश प्रेरक, माध्यम, प्रापक, प्रत्युत्तर जस्ता शब्दावलीहरू निम्नमध्ये कुन विषय अन्तर्गत पर्दछन् ?', 'सञ्चारका गुणहरू', 'सञ्चारका तत्व वा अवयवहरू', 'सञ्चारको प्रक्रिया', 'सञ्चारको प्रत्युत्तर', 'B', '४५) सञ्चारका तत्व वा अवयवहरू', '2026-06-04 06:39:27', 0),
(96, 'नेपालको संविधानको कति धारामा निजामती सेवाको पदको परिभाषा गरिएको छ ?', 'धारा २४१', 'धारा २४२', 'धारा २४३', 'धारा २४४', 'C', '४६) धारा २४३', '2026-06-04 06:39:27', 0),
(97, 'एक निश्चित अवधिको लागि तयार गरिएको सरकारको अनुमानित आय र व्ययको विवरण…....हो।', 'लेखा', 'लेखापरीक्षण', 'बेरुजू', 'बजेट', 'D', '४७) बजेट', '2026-06-04 06:39:27', 0),
(98, 'सरकार र सरकारका साझेदारले राज्यका तर्फबाट आफ्ना नागरिकहरूलाई सशुल्क, निःशुल्क वा अन्य कुनै प्रकारले उपलब्ध गराउने सेवा सुविधा तथा सद्भावको समष्टिगत रूपलाई…....भनिन्छ ।', 'सार्वजनिक सेवा प्रवाह', 'राज्य सेवा प्रवाह', 'सार्वजनिक प्रशासन', 'सार्वजनिक व्यवस्थापन', 'A', '४८) सार्वजनिक सेवा प्रवाह', '2026-06-04 06:39:27', 0),
(99, 'सेवा प्रदायक सार्वजनिक निकायहरूले आफूले प्रवाह गर्ने सेवा र सेवा प्राप्तिको प्रक्रियाको सम्पूर्ण जानकारी भएको लिखित प्रतिबद्धतालाई के भनिन्छ ?', 'प्रतिबद्धता', 'घोषणापत्र', 'नागरिक बडापत्र वा सार्वजनिक बडापत्र', 'कार्यविधि', 'C', '४९) नागरिक बडापत्र वा सार्वजनिक बडापत्र', '2026-06-04 06:39:27', 0),
(100, 'व्यवस्थापनले देहायका कुन विषयमा सरोकार राख्दछ ?', 'आन्तरिक वातावरण', 'बाह्य वातावरण', 'आन्तरिक तथा बाह्य वातावरण', 'कुनै पनि होइन', 'C', '५०) आन्तरिक तथा बाह्य वातावरण', '2026-06-04 06:39:27', 0),
(101, 'Which meridian can be established with the help of a magnetic compass?', 'True meridian', 'Magnetic meridian', 'Arbitrary meridian', 'All of the above', 'B', 'Magnetic meridian is provided by a freely suspended magnetic needle.', '2026-07-17 08:30:02', 0),
(102, 'The inclination of GPS orbits are...?', '55°', '65°', '60°', '70°', 'A', 'The angle between the equator and orbit is the inclination, which is 55 degrees for GPS.', '2026-07-17 08:30:02', 0),
(103, 'Which section describes the land use zoning according to the Land Use Act 2076?', '4', '2', '6', '7', 'A', 'Section 4: Land use zoning.', '2026-07-17 08:30:02', 0),
(104, 'What is the permissible error for index error while observing vertical or zenithal angles?', '200ccg', '500ccg', '300ccg', '600ccg', 'B', 'Triangulation and Digital Cadastre both have a limit of 0.005g (5cg or 500ccg) for index error.', '2026-07-17 08:30:02', 0),
(105, 'An assumed surface to which the elevation of points are measured is called?', 'Level surface', 'Horizontal surface', 'Datum surface', 'Vertical surface', 'C', 'An imaginary surface with zero elevation is the datum surface.', '2026-07-17 08:30:02', 0),
(106, 'सार्वजनिक निजी साझेदारी (PPP) अवधारणामा सञ्चालित एक गाउँ एक उत्पादन कार्यक्रम कुन देशबाट शुरु भएको हो?', 'थाइल्याण्ड', 'जापान', 'चीन', 'नर्वे', 'B', 'One Village One Product (OVOP) originated in Japan.', '2026-07-17 08:30:02', 0),
(107, 'कुनै निजामती कर्मचारीलाई पदस्थापन नगरी कति अवधिभन्दा बढी राख्न पाइँदैन?', '२ महिना', '३ महिना', '४ महिना', '५ महिना', 'A', 'Civil servants cannot be kept without a posting for more than 2 months.', '2026-07-17 08:30:02', 0),
(108, 'हालसम्म नेपालमा सबै मौसममा सञ्चालन हुन सक्ने कालोपत्रे गरिएका विमानस्थलहरूको संख्या कति रहेको छ?', '५३ वटा', '४१ वटा', '३३ वटा', '३५ वटा', 'B', 'There are currently 41 all-weather blacktopped airports in Nepal.', '2026-07-17 08:30:02', 0),
(109, 'राष्ट्रिय कृषि जनगणना २०७८ अनुसार माटो परीक्षण गराउने कुल कृषकको संख्या कति रहेको छ?', '३%', '४%', '९%', '११%', 'A', 'According to the 2078 census, only 3% of farmers have tested their soil.', '2026-07-17 08:30:02', 0),
(110, '१६ औं आवधिक योजनाले योजनाको अन्त्यसम्ममा स्मार्ट सहरको निर्माण संख्या कति वटा पुर्याउने लक्ष्य लिएको छ?', '१०', '१२', '१३', '१५', 'C', 'The 16th plan targets the construction of 13 smart cities.', '2026-07-17 08:30:02', 0),
(111, 'दुई एकै मानका समोच्च रेखाहरू आपसमा नमिल्दासम्म विपरीत दिशातर्फ मोडिएमा कुन कुरालाई जनाउँछ?', 'भञ्ज्याङ (Saddle)', 'टाकुरा', 'पानी ढलो', 'खाडल', 'A', 'A saddle or pass has lines of equal elevation curving in opposite directions.', '2026-07-17 08:30:02', 0),
(112, 'Which of the following sheets has the map scale of 1:500?', '115-0040-11', '2785-05C', '2785-05-03', 'None of the above', 'A', 'Scales: 1:500 (115-0040-11), 1:1250 (115-0040-5), 1:2500 (115-0040).', '2026-07-17 08:30:02', 0),
(113, 'Contour line is defined as:', 'An imaginary line joining the points of equal bearing', 'An imaginary line joining the points of equal northing', 'An imaginary line joining the points of equal elevations', 'None of the above', 'C', 'A contour line joins points of equal elevation from a reference datum.', '2026-07-17 08:30:02', 0),
(114, 'Map face / map body को चारैतिर घेरिएको line लाई के भनिन्छ?', 'Frame line', 'Neat line', 'Border line', 'Marginal line', 'B', 'The neat line is the line that specifically encloses the map face.', '2026-07-17 08:30:02', 0),
(115, 'The sum of exterior angles of a hexagon is:', '720', '1440', '90', '60', 'B', 'Sum of exterior angles = (2n + 4) * 90 = (2*6 + 4) * 90 = 1440 degrees.', '2026-07-17 08:30:02', 0),
(116, 'कुनै वस्तुको मूल्य २२० छ भने १० प्रतिशतले वृद्धि कति हुन्छ?', '२४२', '२४०', '२४४', '२२०', 'A', 'Calculation: 220 + (220 * 10%) = 220 + 22 = 242.', '2026-07-17 08:30:02', 0),
(117, 'यदि ७४ feet * ७४ feet = १ रोपनी हुन्छ भने ३७ feet * ३७ feet = कति हुन्छ?', '१ रोपनी', '८ आना', '४ आना', 'माथिका कुनै पनि होइन', 'C', 'If dimensions are halved, area is divided by 4. 16 anna / 4 = 4 anna.', '2026-07-17 08:30:02', 0),
(118, 'One hectare is:', '100 square meter', '1000 square meter', '10000 square meter', 'None of the above', 'C', '1 hectare = 10,000 square meters.', '2026-07-17 08:30:02', 0),
(119, 'तलका मध्ये कुन बिन्दु Origin बाट सबैभन्दा टाढा पर्दछ?', '(2, 4)', '(1, 2)', '(0, 3)', '(0, 4)', 'A', 'Use the distance formula √x²+y². (2,4) results in √20, which is the largest.', '2026-07-17 08:30:02', 0),
(120, 'Total horizontal angle between any two objects can vary from:', '0 to 90', '0 to 360', '0 to 180', 'None of the above', 'B', 'Horizontal angles can span the full circle of 360 degrees.', '2026-07-17 08:30:02', 0),
(121, 'यदि D km दुई बिन्दु A र B बिचको दूरी छ र बिन्दु A मा Level instrument राखिएको छ र B मा Staff राखि reading लिइएको छ भने कति curvature correction लगाउनु पर्ला?', '0.011112D²', '0.0785D²', '0.06735D²', '0.00112D²', 'B', 'Curvature correction formula is 0.0785D² meters.', '2026-07-17 08:30:02', 0),
(122, 'Levelling मा height of instrument (HI) भन्नाले के बुझिन्छ?', 'BM देखि line of sight सम्मको उचाइ', 'Datum देखि line of sight सम्मको उचाइ', 'जमीनदेखि line of sight सम्मको उचाइ', 'Level instrument को उचाइ', 'B', 'In levelling, HI is the elevation of the line of sight above the datum.', '2026-07-17 08:30:02', 0),
(123, 'Which figure is the best for triangulation?', 'Braced quadrilaterals', 'Central polygons', 'Simple triangles', 'Normal chains', 'A', 'Braced quadrilaterals provide the highest strength and best checks.', '2026-07-17 08:30:02', 0),
(124, 'Line of collimation is defined as:', 'Imaginary line joining the intersection of cross-hairs and optical centre of objective', 'Line joining the centre of eye piece and objective', 'Line tangential to the longitudinal curve of bubble tube', 'Inclined line of sight', 'A', 'It passes through the optical centre of the objective and the intersection of cross-hairs.', '2026-07-17 08:30:02', 0),
(125, 'कुन compass मा vertical angle समेत पढ्न सकिन्छ?', 'Prismatic compass', 'Surveyors compass', 'Brunton’s compass', 'Trough compass', 'C', 'Brunton’s Compass has an attached clinometer for vertical angle measurements.', '2026-07-17 08:30:02', 0),
(126, 'The bearing of a line in the opposite direction of the progress of survey is known as:', 'Fore bearing', 'Back bearing', 'Reduced bearing', 'Arbitrary bearing', 'B', 'The bearing taken in the direction of progress is Fore Bearing; the opposite is Back Bearing.', '2026-07-17 08:30:02', 0),
(127, 'The three-point problem fails when an instrument station lies:', 'On the great circle', 'In the segment formed by the great triangle', 'On the ortho center', 'Both B and C', 'A', 'If the station lies on the great circle (danger circle), the solution is indeterminate.', '2026-07-17 08:30:02', 0),
(128, 'Plane table survey कुन सिद्धान्तमा आधारित छ?', 'Principle of parallelism', 'Principle of intersection', 'Principle of bisection', 'Principle of resection', 'A', 'The fundamental principle is that the lines on the map are kept parallel to the lines on the ground.', '2026-07-17 08:30:02', 0),
(129, 'Tachometric survey गर्दा staff intercept कति बेला minimum हुन्छ?', 'Line of sight र staff normal भएको बेला', 'Staff observer तर्फ ढल्किएको बेला', 'Staff observer बाट टाढा ढल्किएको बेला', 'Staff perfectly vertical नभएको बेला', 'A', 'The intercept is minimal when the line of sight is perpendicular to the staff.', '2026-07-17 08:30:02', 0),
(130, 'पूर्वेक्षण (Reconnaissance) मा तलका मध्ये कुन कार्य गरिदैन?', 'सर्वेक्षण गर्नुपर्ने क्षेत्रफलको निरीक्षण', 'सर्भे स्टेशनको लागि उपयुक्त स्थानको छनौट', 'सर्भे स्टेशनको निर्माण (Monumentation)', 'सर्भे स्टेशनको Intervisibility check', 'C', 'Monumentation (building the station) is done after reconnaissance is completed.', '2026-07-17 08:30:02', 0),
(131, 'The smallest length that can be drawn on a map is:', '0.25mm of scale', '0.50mm of scale', '10mm of scale', '15mm of scale', 'A', 'Standard drafting accuracy is limited to 0.25mm on paper.', '2026-07-17 08:30:02', 0),
(132, 'सुन जोख्ने तराजु नुन जोख्न प्रयोग गरेमा सर्भे कुन सिद्धान्तको विरुद्ध हुन जान्छ?', 'शुद्धताको वचत (Economy of accuracy)', 'काममा एकरुपता (Consistency)', 'पूर्णबाट अंश (Whole to part)', 'स्वतन्त्र जाँच (Independent check)', 'A', 'Using high-precision tools for low-precision work violates the economy of accuracy.', '2026-07-17 08:30:02', 0),
(133, 'What is the full form of GPS?', 'Gravity Permanent station', 'Global Positioning System', 'Geological positioning system', 'Geographic position system', 'B', 'GPS stands for Global Positioning System.', '2026-07-17 08:30:02', 0),
(134, 'जग्गा (नापजाँच) नियमावली, २०५८ अनुसार जग्गाको किसिम वर्गीकरण गर्ने अधिकारी को हो?', 'नापी कार्यालयको प्रमुख', 'नापी गर्ने अमीन', 'नापी टोली प्रमुख', 'नापी विभागको प्रमुख', 'C', 'Rule 20(3) states that the Survey Team Leader (नापी टोली प्रमुख) classifies the land type.', '2026-07-17 08:30:02', 0),
(135, 'नेपाल राज्य भर जग्गा नाप जाँच गर्ने আদেশ जारी गर्ने निकाय कुन हो?', 'नेपाल सरकार', 'नापी विभाग', 'नापी गोश्वारा', 'नापी कार्यालय', 'A', 'The Government of Nepal issues orders for nationwide land surveys per the Land Act 2019.', '2026-07-17 08:30:02', 0),
(136, 'नेपालको उत्तरी बिन्दु भनेर कुन ठाउँलाई चिनिन्छ?', 'हुम्लाको च्याङ्ग्ला', 'झापाको लोदावरी', 'ताप्लेजुङको ओलाङचुङगोला', 'कञ्चनपुरको चाँदनी दोधारा', 'A', 'The northernmost point of Nepal is Changla in Humla.', '2026-07-17 08:30:02', 0),
(137, 'नेपालको इतिहासमा प्राचीन काल भनेर कुन समय अवधिलाई चिनिन्छ?', 'प्रारम्भदेखि वि.सं. ९३६ सम्म', 'प्रारम्भदेखि वि.सं. ८३६ सम्म', 'प्रारम्भदेखि वि.सं. १८२५ सम्म', 'प्रारम्भदेखि हालसम्म', 'A', 'The ancient period is considered from the beginning until 936 BS.', '2026-07-17 08:30:02', 0),
(138, 'नेपालमा पहिलो कृषि गणना कहिले सुरु भएको हो?', 'वि.सं. १९८८', 'वि.सं. २००८', 'वि.सं. २०१८', 'वि.सं. २०२८', 'C', 'The first agriculture census in Nepal was conducted in 2018 BS.', '2026-07-17 08:30:02', 0),
(139, 'विश्व समुद्र दिवस कहिले मनाइन्छ?', 'जुन ५', 'जुन ६', 'जुन ७', 'जुन ८', 'D', 'World Oceans Day is celebrated on June 8.', '2026-07-17 08:30:02', 0),
(140, 'ग्यालिलियो ग्यालिलीको जन्म कहाँ भएको थियो?', 'ग्रीस', 'इटाली', 'इङ्ल्याण्ड', 'फ्रान्स', 'B', 'Galileo Galilei was born in Italy.', '2026-07-17 08:30:02', 0),
(141, 'WHO को स्थापना कहिले भएको हो?', 'सन् १९४७ जुन ७', 'सन् १९४८ अप्रिल ७', 'सन् १९४७ मार्च ७', 'सन् १९४७ जुलाई ७', 'B', 'World Health Organization was established on April 7, 1948.', '2026-07-17 08:30:02', 0),
(142, 'वि.सं. २०७२ असोज ३ गते जारी भएको संविधानलाई के भनिन्छ?', 'नेपालको अधिराज्यको संविधान', 'नेपालको अन्तरिम संविधान', 'नेपालको संविधान', 'नेपालको वैधानिक कानुन', 'C', 'The current constitution is simply called \"The Constitution of Nepal\" (नेपालको संविधान).', '2026-07-17 08:30:02', 0),
(143, 'संयुक्त राष्ट्र संघका कति वटा अंगहरू रहेका छन्?', '३', '४', '५', '६', 'D', 'The United Nations has 6 principal organs.', '2026-07-17 08:30:02', 0),
(144, 'एक व्यक्तिको बुझाइ, ज्ञान, सीप, धारणा, विचार, जानकारी अर्को व्यक्ति वा संस्था समक्ष आदानप्रदान गर्ने प्रक्रियालाई के भनिन्छ?', 'समन्वय', 'वक्तव्य', 'नियन्त्रण', 'सञ्चार', 'D', 'The process of exchanging information is called Communication (सञ्चार).', '2026-07-17 08:30:02', 0),
(145, 'वि.सं. २०७९ भदौ २२ मा मनाइएको निजामती दिवस कति औं निजामती दिवस हो?', '१५ औं', '१८ औं', '१९ औं', '२२ औं', 'C', 'The Civil Service Day in 2079 BS was the 19th one.', '2026-07-17 08:30:02', 0),
(146, 'संसारमा सर्वप्रथम बजेट बेलायतका प्रधानमन्त्री वालपोलले कहिले पेश गरे?', 'सन् १७३३', 'सन् १८३३', 'सन् १९३३', 'सन् १६३३', 'A', 'Robert Walpole presented the first budget in 1733.', '2026-07-17 08:30:02', 0),
(147, 'सार्वजनिक सेवा प्रवाहको बारेमा कुन भनाइ गलत रहेको छ?', 'सार्वजनिक सेवा प्रवाहबाट जनताले राज्यको महसुस गर्दछ ।', 'यो राज्य र जनता जोड्ने सेतु हो ।', 'सार्वजनिक सेवा प्रवाहमा सरकार र साझेदारहरूले सेवा प्रवाह गर्दछन् ।', 'सार्वजनिक सेवा प्रवाहले निःशुल्क रूपमा हुने सेवा प्रवाहलाई मात्र जनाउँछ ।', 'D', 'Public service delivery includes both free and paid services; it is not limited to free ones.', '2026-07-17 08:30:02', 0),
(148, 'सार्वजनिक वडा पत्र (Citizen Charter) को अवधारणा सर्वप्रथम लागू गर्ने मुलुक कुन हो?', 'अमेरिका', 'बेलायत', 'रुस', 'अष्ट्रेलिया', 'B', 'The Citizen\'s Charter originated in the United Kingdom.', '2026-07-17 08:30:02', 0),
(149, 'प्रशासकीय व्यवस्थापनका पिता भनेर कसलाई चिनिन्छ?', 'फ्रेडरिक टेलर', 'हेनरी फायोल', 'एडम स्मिथ', 'एल्टन मायो', 'B', 'Henri Fayol is known as the father of administrative management.', '2026-07-17 08:30:02', 0),
(150, 'नेपालको संविधानको कति धारामा नागरिकको कर्तव्य उल्लेख गरिएको छ?', 'धारा ४', 'धारा ४६', 'धारा ४२', 'धारा ४८', 'D', 'Article 48 of the Constitution of Nepal details the duties of citizens.', '2026-07-17 08:30:02', 0),
(151, 'In Beaman stadia arc, if the v-scale reading is - 25, it indicates', 'Depression', 'Elevation', 'That the horizontal distance is 45', 'That the vertical distance is 45 m', 'A', '0: Horizontal, +ve: Elevation, -ve: Depression.', '2026-07-17 08:43:51', 0),
(152, 'The smallest length that can be drawn on a map is... ?', '0.25 mm of SF', '0.60 m of SF', '10 mm of SF', '15 mm of SF', 'A', '1/4 th mm of S.F or 0.25 mm of S.F.', '2026-07-17 08:43:51', 0),
(153, 'The difference between both face observations on a Theodolite survey in H angle is 20°03\'00\", then the error is...', '45\"', '1\'30\"', '3\'', '0\'', 'B', 'Error is half of the difference, since correction must apply in both face readings.', '2026-07-17 08:43:51', 0),
(154, 'What is the loss percent if someone sells a radio costing 1600 rupees for 1200 rupees?', '15%', '20%', '25%', '30%', 'C', 'Loss % = ((1600 - 1200)/1600) * 100% = 25%', '2026-07-17 08:43:51', 0),
(155, 'Which of the following services is not delivered by every district survey office?', 'Map updating', 'Parcel sub-division', 'Registration', 'Field check', 'C', 'Registration is done by LRO while Initial registration is done by \'ka\' & \'kha\' categories Survey Offices but not by all Survey Offices.', '2026-07-17 08:43:51', 0),
(156, '१५ औं पञ्चवर्षीय योजनाले योजनाको अन्त्य सम्ममा संघीय संसदमा महिला प्रतिनिधिद्वत्व कति प्रतिशत पुर्याउने लक्ष्य लिएको छ ?', '५०%', '४०%', '३५.६%', '३३.६%', 'B', 'The 15th five-year plan aims to increase women representation in the federal parliament to 40%.', '2026-07-17 08:43:51', 0),
(157, 'त्रिशूली र तादी नदीको दोभानस्थल तलका मध्ये कुन हो ?', 'देवीघाट नुवाकोट', 'मुग्लिन', 'देवघाट', 'बेनीघाट धादिङ', 'A', 'The confluence (Dobhan) of Trishuli and Tadi rivers is located at Devighat, Nuwakot.', '2026-07-17 08:43:51', 0),
(158, '१०४ वर्षे इतिहासमा अन्तिम राणा प्रधानमन्त्री को थिए ?', 'जंग बहादुर राणा', 'मोहन शमशेर', 'देव शमशेर राणा', 'भीम शमशेर राणा', 'B', 'Mohan Shumsher was the last Rana Prime Minister of Nepal.', '2026-07-17 08:43:51', 0),
(159, 'राष्ट्रदीप मानपदवीको आदर्श वाक्य के हो ?', 'माता समान मातृभूमि', 'राष्ट्र उत्पादनको विन्दु राष्ट्र प्रेम', 'सेवा नै परम धर्म', 'राष्ट्रभक्ति अमूल्य शक्ति', 'D', 'The motto of the Rashtradeep medal is \'Rastrabhakti Amulya Shakti\'.', '2026-07-17 08:43:51', 0),
(160, 'विश्व पर्यटन संगठन (UNWTO) को प्रधान कार्यालय कहाँ स्थापना गरिएको छ ?', 'स्पेन म्याड्रिड', 'रोम इटाली', 'जेनेभा स्विट्जरल्याण्ड', 'पेरिस फ्रान्स', 'A', 'The headquarters of UNWTO is located in Madrid, Spain.', '2026-07-17 08:43:51', 0),
(161, 'Which is the first district which was surveyed using trigonometrical control points in Nepal?', 'Makawanpur', 'Kavre', 'Kaski', 'Kathmandu', 'A', 'Started in 2028 BS from Makawanpur district. A total of 37 districts were surveyed in a single survey framework.', '2026-07-17 08:43:51', 0),
(162, 'Which of the following sheets has the east of the given sheet 054-1200-05?', '054-1200-01', '054-1161-01', '109-1161-01', 'None of the above', 'C', 'Divisible by 5 means it lies on the edge of the 1:500 sheet & 1:2500 changes, so subtract by 4. 1200 is divisible by 40 so it lies on the edge of the grid sheet, hence subtract 39. Since 54 is also divisible by 6, the zone also changes, then add 55 to get 109.', '2026-07-17 08:43:51', 0),
(163, 'Isoclinic line is defined as:', 'An imaginary line joining the points of equal bearing', 'An imaginary line joining the points of northing', 'An imaginary line joining the points of elevations', 'An imaginary line joining the equal dip', 'D', 'A- means Zero, Iso- means equal. Clinic refers to the angle of dip, and Gonic refers to the angle of declination.', '2026-07-17 08:43:51', 0),
(164, 'In MUTM projection system, the longitudinal zone width is:', '6 degree', '3 degree', '8 degree', 'None', 'B', 'Zone: 3°/3°. Central Meridians are numbered as 0.5, 1, 1.5... Nepal lies in 44, 44.5, 45. Total zones = 120.', '2026-07-17 08:43:51', 0),
(165, 'In the present map of Nepal, which information is not in the border area?', 'Next destination', 'Grid value', 'Revision history', 'Graticule value', 'C', 'Grid value, Graticule value & next destination on highways are placed on the margins, but Revision History is not.', '2026-07-17 08:43:51', 0),
(166, 'How many 1:500 scale sheets are there in a single sheet of scale 1:2500?', '25', '5', '10', 'None', 'A', 'Calculated as: (2500 / 500)^2 = 5^2 = 25 sheets.', '2026-07-17 08:43:51', 0),
(167, 'Lines drawn based on latitude and longitude when preparing maps are:', 'Vertical lines', 'Grid lines', 'Central lines', 'Graticule', 'A', 'Lines corresponding to latitude and longitude form the graticule framework, represented here via vertical/meridian systems.', '2026-07-17 08:43:51', 0),
(168, 'What is the area of ground having a length of 100m and a breadth of 100m?', '1 Ropani', '1 Hectare', '1 Bigha', '1 Acre', 'B', '1 Ropani = 74 ft x 74 ft, 1 Hectare = 100m x 100m, 1 Bigha = 270 ft x 270 ft.', '2026-07-17 08:43:51', 0),
(169, 'Telescopic alidade के नाप्न प्रयोग हुन्छ ?', 'Distance', 'Height', 'Direction', 'All of the above', 'D', 'Telescopic alidade is used to measure direction in Plane Table surveying, while the stadia diaphragm also provides Horizontal Distance & Vertical Distance using staff readings.', '2026-07-17 08:43:51', 0),
(170, 'Which cadastral survey method is more precise?', 'Plane table with telescope', 'Cadastral survey with geodetic point and total station', 'Compass and tape with alidade', 'Chain survey', 'B', 'A hybrid method using GNSS and Total Stations tied to geodetic control points is the most precise, economic, and fast method for modern cadastre.', '2026-07-17 08:43:51', 0),
(171, 'A building is an:', 'Obstacle for chaining but not for ranging', 'Obstacle for both chaining and ranging', 'Obstacle for ranging but not for chaining', 'Not an Obstacle to chaining or ranging', 'B', 'Hill/Rock: obstacles in ranging but not in chaining. Rivers/Ponds: obstacles in chaining but not in ranging. Tall Buildings: obstacles in both ranging and chaining.', '2026-07-17 08:43:51', 0),
(172, 'With a rise in temperature, the sensitivity of the bubble tube:', 'Decreases', 'Increases', 'Remains unaffected', 'No change', 'A', 'With either a significant rise or decrease away from the optimal temperature, the liquid expands/contracts unpredictably, causing sensitivity to decrease.', '2026-07-17 08:43:51', 0),
(173, 'The direct method of contouring is:', 'A quick method', 'An accurate method', 'Used for very large areas', 'None of the above', 'B', 'The direct method is highly accurate but takes much more time and labor compared to indirect methods.', '2026-07-17 08:43:51', 0),
(174, 'What do you call the cadastral record system of Nepal?', 'Fiscal cadastre', 'Legal cadastre', 'Multipurpose cadastre', 'All of the above', 'B', 'Initially, Nepal\'s cadastre was established for fiscal purposes. Presently, it operates as a legal cadastre and is heading toward becoming a multipurpose cadastre.', '2026-07-17 08:43:51', 0),
(175, 'Factors determining the classification of land for cadastre purpose are the following. Choose the dominant factor for mountainous terrain:', 'Soil', 'Water', 'Temperature', 'Altitude', 'D', 'In mountainous terrain, altitude serves as the dominant factor for land classification.', '2026-07-17 08:43:51', 0),
(176, 'Protection of trig control points falls under the responsibility of:', 'Land owner', 'Government of Nepal', 'District administration', 'Revenue office', 'A', 'Establishment & Maintenance: Geodetic Division. Protection: Land owners / Tenants occupying the land.', '2026-07-17 08:43:51', 0),
(177, 'तलका मध्ये कुन चाँहि नियन्त्रण बिन्दु सर्वेक्षण (Control Survey) अन्तर्गत पर्दछ ?', 'समतलन सर्वेक्षण (Levelling)', 'भू–मापन सर्वेक्षण', 'टेकियोमेट्रिक सर्वेक्षण', 'फोटोग्रामेट्रिक सर्वेक्षण', 'A', 'Levelling (समतलन) is one of the methods used for vertical control surveys.', '2026-07-17 08:43:51', 0),
(178, 'Full form of LRIMS is:', 'Land Record Information Management Support', 'Land Revenue Information Management Support', 'Land Record Information Management System', 'Land Revenue Information Management System', 'B', 'LRIMS stands for Land Revenue Information Management System, which is an online platform used by the Department of Land Management and Archive.', '2026-07-17 08:43:51', 0),
(179, 'What does B.M. represent in surveying?', 'Permanent point helpful to fix other points', 'Point representing the height from the sea level', 'Point representing the height of a place from sea-level', 'All of the above', 'D', 'Bench marks (B.M.) are vertical control points with a known height relative to a specific datum (mean sea level).', '2026-07-17 08:43:51', 0),
(180, 'Updating of topographic maps falls under the authority of:', 'Nepal Government', 'Survey Office', 'Topographical Survey Branch', 'Survey Officer', 'C', 'The Topographical Survey and Land Use Management Division under the Survey Department is responsible for the updating and maintenance of topographic base maps.', '2026-07-17 08:43:51', 0),
(181, 'Which scale is the largest?', '1:500', '1:1000', '1 inch = 100 feet', '1m = 100m', 'D', 'Convert all scales into Representative Fractions (RF). 1m = 100m simplifies to 1:100, which features the smallest denominator and is therefore the largest scale.', '2026-07-17 08:43:51', 0),
(182, 'Which statement is true regarding the mapping system of Nepal?', 'The map of Nepal is drawn into three zones each zone having 3 degree latitude and longitude.', 'Five zones each having 2 degree latitude and longitude.', 'Four zones each having 3 degree latitude and longitude.', 'None of the above', 'D', 'The map of Nepal is drawn based on 3-degree longitude zones (MUTM system) and framed by the equator in latitude.', '2026-07-17 08:43:51', 0),
(183, 'In cadastral survey land classification, what does 2(ga) / 2(s) mean?', 'Agriculture area', 'Urban area', 'Commercial or residential area', 'Both a and b', 'C', 'In land grading classification, 1 indicates agricultural land while 2 signifies commercial or residential zones.', '2026-07-17 08:43:51', 0),
(184, 'The coordinates of point A are 100 Northing and 200 Easting whereas that of B are 100 Southing and 200 Easting. The length of AB is:', '200', '282.84', '244.94', '400', 'A', 'A = (200, 100) and B = (200, -100). Distance = sqrt((200-200)^2 + (-100-100)^2) = sqrt(0 + (-200)^2) = 200.', '2026-07-17 08:43:51', 0),
(185, 'Choose the correct statement: i) The effect of curvature of the earth causes an object to appear low. ii) The effect of refraction causes an object to appear higher.', 'Only (i) is correct', 'Only (ii) is correct', 'Both (i) and (ii) are correct', 'None are correct', 'C', 'Curvature causes objects to appear lower than they actually are, while refraction bends light to make them appear higher.', '2026-07-17 08:43:51', 0),
(186, 'नेपालले भारतको कति वटा प्रदेशलाई छुन्छ ?', '५', '४', '३', '२', 'A', 'Nepal shares borders with 5 Indian states: Uttarakhand, Uttar Pradesh, Bihar, West Bengal, and Sikkim.', '2026-07-17 08:43:51', 0),
(187, 'नेपालको इतिहासमा मध्यकाल भनेर कुन समय अवधिलाई चिनिन्छ ?', 'प्रारम्भदेखि वि.सं. ९३६ सम्म', 'वि.सं. ९३६ देखि १८२५ सम्म', 'प्रारम्भदेखि वि.सं. १८२५ सम्म', 'प्रारम्भदेखि हालसम्म', 'B', 'The Medieval period (मध्यकाल) of Nepal is categorized from 936 BS (commencement of Nepal Sambat) to 1825 BS.', '2026-07-17 08:43:51', 0),
(188, 'नेपालमा चिया दिवस कहिले मनाइन्छ ?', 'वैशाख ५', 'वैशाख १०', 'वैशाख १५', 'वैशाख २०', 'C', 'National Tea Day is celebrated in Nepal on Baisakh 15 every year.', '2026-07-17 08:43:51', 0),
(189, 'विश्व जैविक विविधता दिवस कहिले मनाइन्छ ?', 'मार्च १५', 'अप्रिल २२', 'मार्च २१', 'मे २२', 'D', 'International Day for Biological Diversity is celebrated globally on May 22.', '2026-07-17 08:43:51', 0),
(190, 'सर आइज्याक न्यूटनको जन्म कहाँ भएको थियो ?', 'इङ्गल्याण्ड', 'ग्रीस', 'इटाली', 'फ्रान्स', 'A', 'Sir Isaac Newton was born in Woolsthorpe-by-Colsterworth, Lincolnshire, England.', '2026-07-17 08:43:51', 0),
(191, 'World Earth Day कहिले पर्दछ ?', 'March 22', 'April 22', 'May 22', 'June 22', 'B', 'World Earth Day is celebrated annually on April 22.', '2026-07-17 08:43:51', 0),
(192, 'नेपालको संविधानमा कति भाग, धारा र अनुसूची रहेका छन् ?', '३५ भाग, ३०८ धारा, ८ अनुसूची', '३५ भाग, ३०५ धारा, ९ अनुसूची', '३५ भाग, ३०८ धारा, ९ अनुसूची', '३२ भाग, ३०८ धारा, ९ अनुसूची', 'C', 'The Constitution of Nepal consists of 35 Parts, 308 Articles, and 9 Schedules.', '2026-07-17 08:43:51', 0),
(193, 'संयुक्त राष्ट्रसंघको सर्वाधिक सफल अङ्ग कुन अङ्गलाई मानिन्छ ?', 'महासभा', 'सुरक्षा परिषद', 'सचिवालय', 'जिम्मा जमानी परिषद', 'D', 'The Trusteeship Council (जिम्मा जमानी परिषद) is considered the most successful organ because it fully accomplished its mandate and suspended operations after all trust territories gained independence.', '2026-07-17 08:43:51', 0),
(194, 'स्वामित्वको आधारमा वर्गीकरण गरिएको कार्यालयहरूमा तलका मध्ये कुन कार्यालय पर्दैन ?', 'सरकारी कार्यालय', 'अर्ध सरकारी कार्यालय', 'निजी कार्यालय', 'मुख्यमन्त्रीको कार्यालय', 'D', 'Government, Semi-Government, and Private are classifications based on ownership. Chief Minister\'s office is a functional/structural administrative classification.', '2026-07-17 08:43:51', 0);
INSERT INTO `mcq_questions` (`id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `feedback`, `created_at`, `set_id`) VALUES
(195, 'वि.सं. २०७९ भदौ २२ गते मनाइएको १९ औं निजामती सेवा दिवसको नारा के थियो ?', 'व्यवसायिक र सिर्जनशील प्रशासन: विकास, समृद्धि र सुशासन', 'सेवामैत्री प्रशासन, संघीयतामा सुशासन', 'सिर्जनशील प्रशासन: विकास र सुशासन', 'सिर्जनशील प्रशासन र सुशासन', 'A', 'The slogan for the 19th Civil Service Day in 2079 BS was \'Professional and Creative Administration: Development, Prosperity and Good Governance\'.', '2026-07-17 08:43:51', 0),
(196, 'नेपालमा सर्वप्रथम कहिले बजेट प्रस्तुत भएको थियो ?', 'वि.सं. २००८ माघ २१', 'वि.सं. २००८ असार १', 'वि.सं. २०१३ भदौ २२', 'वि.सं. २०१५ माघ २१', 'A', 'The first national budget of Nepal was presented by Prime Minister Matrika Prasad Koirala and Finance Minister Subarna Shumsher Rana on Magh 21, 2008 BS.', '2026-07-17 08:43:51', 0),
(197, 'शान्ति, सुरक्षा, रक्षा, राजस्व जस्ता विषयका सेवा प्रवाह कस्तो प्रकारको सार्वजनिक सेवा प्रवाह अन्तर्गत पर्दछन् ?', 'आकस्मिक सेवा', 'आधारभूत सेवा', 'परम्परागत सेवा', 'कल्याणकारी सेवा', 'C', 'Core state functions like security, defense, and revenue collection fall under traditional public services (परम्परागत सेवा).', '2026-07-17 08:43:51', 0),
(198, 'सेवा प्रदायक सार्वजनिक निकायहरूले आफूले प्रवाह गर्ने सेवा र सेवा प्राप्तिको प्रक्रियाको सम्पूर्ण जानकारी भएको लिखित प्रतिबद्धतालाई के भनिन्छ ?', 'प्रतिवद्धता', 'घोषणापत्र', 'नागरिक वडापत्र वा सार्वजनिक वडापत्र', 'कार्यविधि', 'C', 'A formal written commitment detailing service delivery terms by public agencies is called a Citizen Charter (नागरिक वडापत्र).', '2026-07-17 08:43:51', 0),
(199, 'POSDCORB लाई व्यवस्थापनका कार्यहरूको रूपमा अघि सार्ने व्यक्ति को हुन् ?', 'एल्टन मायो', 'लुथर गुलिक', 'एफ. डब्लु. टेलर', 'टेरी', 'B', 'The acronym POSDCORB was coined by Luther Gulick and Lyndall Urwick to describe executive management functions.', '2026-07-17 08:43:51', 0),
(200, 'नेपालको संविधानमा उल्लेख गरिएको नागरिकको कर्तव्यमा कुन पर्दैन ?', 'राष्ट्रप्रति निष्ठावान हुँदै नेपालको राष्ट्रियता, सार्वभौमसत्ता र अखण्डताको रक्षा गर्नु', 'संविधान र कानुनको पालना गर्नु', 'राज्यले चाहेका बखत अनिवार्य सेवा गर्नु', 'राज्यलाई अनिवार्य कर तिर्नु', 'D', 'Paying taxes (कर तिर्नु) is an implied legal duty under separate legislation, but it is not explicitly listed among the four fundamental civic duties framework in Article 48 of the Constitution of Nepal.', '2026-07-17 08:43:51', 0),
(201, 'To find the height of point, it is necessary to ...', 'know the vertical angle between two points', 'distance between two points', 'know the height of the instrument', 'All of the above', 'D', 'Vertical angle, Horizontal Distance (H.D) & Height of Instrument (H.I) are essential to determine the Reduced Level (RL) of a point.', '2026-07-17 08:50:02', 0),
(202, 'यदि कुनै वस्तुको मूल्य रु. २०० रहेको छ भने चाडपर्व विशेषमा यसको मूल्यमा ५ प्रतिशत छुट दिइएको छ भने उक्त सामानको मूल्य कति होला ?', '२१०', '१८०', '१९०', '१९५', 'C', 'Calculation: 200 - (200 * 5%) = 200 - 10 = 190.', '2026-07-17 08:50:02', 0),
(203, 'Surveys which are carried out to depict details are known as ...', 'Cadastral survey', 'city survey', 'Topographical survey', 'Hydrographical survey', 'C', 'Topographical surveys incorporate all physical details, both man-made and natural features.', '2026-07-17 08:50:02', 0),
(204, 'Which sheet lies in the east of sheet 102 ?', '157', '103', '156', '102', 'A', 'Grid sheet lies on the edge of the zone (divisible by 6), so add 55 to establish adjacent regional tracking.', '2026-07-17 08:50:02', 0),
(205, 'The price of a commodity increased by 10% per year. What is the percentage increase in price after 2 years? (Corrected typo from 12)', '20%', '21%', '22%', '25%', 'B', 'Compounded value calculation tracking for a 2-year interval (10% standard formula yielding 21%).', '2026-07-17 08:50:02', 0),
(206, 'In Map making process, the lines drawn based in latitude & longitude are called', 'vertical line', 'Grid lines', 'Graticules lines', 'Both b & c', 'C', 'Latitude & longitude coordinates are mapped based on Graticules, while Easting & Northing values in meters are based on Grid networks.', '2026-07-17 08:50:02', 0),
(207, 'आर्थिक सर्वेक्षण २०८०/८१ अनुसार इन्टरनेट पहुँच पुगेका स्थानीय तहको संख्या कति रहेको छ ?', '७५३', '७५२', '८३०', '७५१', 'A', 'As per the Economic Survey, internet connectivity spans across all 753 local levels.', '2026-07-17 08:50:02', 0),
(208, 'भौगोलिक क्षेत्र अनुसार सबैभन्दा बढी आदिवासी बसोबास रहेको क्षेत्र कुन हो ?', 'पहाडमा', 'हिमालमा', 'तराईमा', 'भित्री मधेसमा', 'A', 'The highest population concentration of indigenous nationalities (Adivasi/Janajati) resides in the Hilly (Pahad) region.', '2026-07-17 08:50:02', 0),
(209, 'कालो हिमालको उपनामले चिनिने हिमाल कुन हो ?', 'चोयु', 'मनास्लु', 'धौलागिरी', 'मकालु', 'D', 'Mount Makalu is famously recognized by its nickname \"Kalo Himal\" (The Black Mountain).', '2026-07-17 08:50:02', 0),
(210, 'विश्वको सर्वोच्च स्थानमा रहेको झरना कुन हो ?', 'पाउली झरना', 'पुरन्धारा झरना', 'बैकुण्ठ झरना', 'जङ्गे झरना', 'A', 'Pauli Waterfall (Suligad/Pauli) holds the geographical distinction for elevation profile contexts.', '2026-07-17 08:50:02', 0),
(211, '२५०० को २.५ प्रतिशत बराबर कति हुन्छ ?', '६२.५', '६२५', '६.२५', '०.६२५', 'A', 'Calculation: 2500 * (2.5 / 100) = 62.5.', '2026-07-17 08:50:02', 0),
(212, '१/५ को १/५ बराबर कति हुन्छ ?', '१/१०', '१', '१/२५', '२/५', 'C', 'Calculation: (1/5) * (1/5) = 1/25.', '2026-07-17 08:50:02', 0),
(213, 'वर्गाकार कित्ताको १:१०००० स्केलको नक्सामा ५ वर्ग से.मी. नाप्दा वास्तविक क्षेत्रफल जमिनमा कति हुन्छ ?', '१० हेक्टर', '२५ हेक्टर', '५० हेक्टर', '१०० हेक्टर', 'B', 'Scale mapping: 1 cm on map = 10,000 cm (100 m) on the ground. Area tracking: 5 sq cm dynamically resolves to 25 hectares.', '2026-07-17 08:50:02', 0),
(214, 'जग्गाधनी प्रमाण पुर्जामा के उल्लेख गरिँदैन ?', 'क्षेत्रफल', 'कित्ता नं', 'शिट (sheet)', 'सँगैको कित्ता नं.', 'D', 'Adjacent parcel coordinates/numbers (Sangaiko Kitta No.) are not formally recorded on an individual land ownership certificate (Lalpurja).', '2026-07-17 08:50:02', 0),
(215, 'तलका मध्ये कुन किसिमको नक्सा सबैभन्दा ठूलो मानगफमा तयार गरिन्छ ?', 'स्थल रुप नक्सा', 'कित्तानापी नक्सा', 'थिमेटिक नक्सा', 'भौगर्भिक नक्सा', 'B', 'Cadastral maps (Kittanapi Maps) are traditionally prepared on the largest scales in Nepal (e.g., 1:500, 1:1250, and 1:2500).', '2026-07-17 08:50:02', 0),
(216, 'नक्सामा सामान्यतः कुन सूचना राखिएको हुँदैन ?', 'सँगैका अन्य नक्सा शिटहरु सूची', 'नक्सा बनाउने निकाय / व्यक्तिको बारेमा जानकारी', 'नक्साको मूल्य', 'माथि उल्लेखित सबै व्यहोरा राखिएको हुन्छ', 'C', 'The commercial price of a public map sheet is not printed explicitly as part of its geographic information layout.', '2026-07-17 08:50:02', 0),
(217, 'यदि कुनै नक्सामा शिट नं. १०२–१२४४–०२ उल्लेख भएको छ उक्त नक्साको माननाप कति हुन्छ ?', '१ : १२५०', '१ : ५००', '१ : २५००', 'कुनै पनि होइन शिट नम्बर नै गलत छ', 'B', 'Sheet layout nomenclature rules: Two digits at the terminal end signify a large scale of 1:500 (e.g., 102-1244-02).', '2026-07-17 08:50:02', 0),
(218, 'भिरालो सतहमा कित्ता नापी गर्दा कुन Correction लगाइन्छ ?', 'Slope Distance लाई Horizontal दूरीमा बदल्ने Correction', 'पृथ्वी वक्र सतहलाई समतल सतहमा correction', 'आवर्तन सम्बन्धी correction', 'माथिका सबै correctionहरु लगाइन्छ', 'A', 'Slope correction formulas (h^2 / 2L) are strictly applied to align measured slope distances to true horizontal components.', '2026-07-17 08:50:02', 0),
(219, 'कन्टुर रेखाको बारेमा कुन कथन सत्य हो ?', 'यो सबै किसिमको नक्सामा खिचिने उचाई देखाउने रेखा हो ।', 'यो स्थल रुप नक्सामा खिचिने सामान्य किसिमको रेखा हो ।', 'यो स्थल रुप नक्सामा खिचिने विभिन्न उचाई बिन्दुहरुलाई एक आपसमा जोड्ने रेखा हो ।', 'यो सामान उचाई भएका बिन्दुहरुलाई जोड्ने काल्पनिक रेखा हो ।', 'D', 'A contour line is an imaginary line joining map points of equal elevation above a designated vertical datum.', '2026-07-17 08:50:02', 0),
(220, '७४\' * ७४\' को कुनै जग्गाको पूर्व उत्तर तर्फ लम्बाई र चौडाई मोहडा बराबर हुने गरी ४ आना जग्गा छुट्याउनु पर्दा लम्बाई र चौडाई कति कति हुने गरी छुट्याउनु पर्ला ?', '३७\' * ३७\'', '३४\' * ३४\'', '३5\' * ३5\'', '३६\' * ३६\'', 'A', 'Dimensional analysis: 1 Ropani corresponds to a standard 74\' x 74\' setup; thus 4 Anna breaks down perfectly to a 37\' x 37\' configuration.', '2026-07-17 08:50:02', 0),
(221, 'यदि कुनै त्रिकोणमितीय बिन्दुलाई ७ लेखिएको रहेछ भने उक्त संख्याले कुन दर्जाको नियन्त्रण बिन्दु भन्ने जनाउँदछ ?', 'आधारभूत प्रथम दर्जा', 'प्रथम दर्जा', 'दोस्रो दर्जा', 'तेस्रो दर्जा', 'B', 'Control point grading index rules: Single-digit designations identify 1st Order (Pratham Darja) control stations.', '2026-07-17 08:50:02', 0),
(222, 'सर्वेक्षणको क्रममा हेलियोट्रोपको तलका कुन कार्यको लागि गरिन्छ ?', 'रेकी गर्न', 'मोनुमेन्टेसन गर्न', 'सिग्नल देखाउन', 'दूरी नाप्न', 'C', 'Heliotrops are historic/classical optical survey signals utilized to reflect sunlight over long distances for triangulation visibility.', '2026-07-17 08:50:02', 0),
(223, 'सामान्यतया चौथो दर्जाको नियन्त्रण बिन्दु स्थापना गर्दा कति सेट रिडिङ पढ्नुपर्छ ?', '३ सेट', '४ सेट', '५ सेट', '६ सेट', 'A', 'Standard operating regulations for establishing 4th Order control points require reading precisely 3 sets of observations.', '2026-07-17 08:50:02', 0),
(224, 'लेभलिङ गर्दा Turning point मा:', 'Backsight मात्रै पढिन्छ', 'Foresight मात्रै पढिन्छ', 'Intermediate sight पढिन्छ', 'Backsight र Fore sight दुवै पढिन्छ', 'D', 'Turning points (Change Points) act as intermediate benchmarks where both Foresight and Backsight readings must be systematically recorded.', '2026-07-17 08:50:02', 0),
(225, 'नेपालको सन्दर्भमा फिल्डमा कित्तानापी सञ्चालन गर्ने निकाय कुन हो ?', 'मालपोत कार्यालय', 'नापी विभाग', 'भूमिसुधार कार्यालय', 'भूमिसुधार तथा व्यवस्थापन विभाग', 'B', 'The Survey Department (Napi Bhibhag) serves as the singular apex surveying and national mapping executive entity in Nepal.', '2026-07-17 08:50:02', 0),
(226, 'मालपोत ऐन २०३४ को दफा ७(१) अनुसार साविकमा नाप जाँच हुँदा नापी गर्न छुट भएको जग्गा नापजाँच गराई दर्ता गर्न सक्ने अधिकार कुन निकायसँग छ ?', 'नापी विभाग', 'मालपोत कार्यालय', 'भूमिसुधार कार्यालय', 'गुठी कार्यालय', 'B', 'Under Section 7(1) of the Land Revenue Act (Malpot Ain) 2034, missing parcels are systematically verified and registered via the Land Revenue Office.', '2026-07-17 08:50:02', 0),
(227, 'व्यक्तिले भोग चलन गरेको जग्गा र सो जग्गाको नक्सामा एकरुपता नभएमा सोको छानविन गरी नाप नक्सा सुधार वा संशोधन गर्न सक्ने अधिकार कुन निकायसँग छ ?', 'नापी विभाग', 'मालपोत कार्यालय', 'भूमिसुधार कार्यालय', 'गुठी कार्यालय', 'A', 'The Survey Department maintains structural jurisdiction to rectify technical maps and structural inconsistencies via directional guidelines.', '2026-07-17 08:50:02', 0),
(228, 'सरकारी सार्वजनिक जग्गासँग सिमाना जोडिएको जग्गा नापजाँच हुँदा क्षेत्रफल घटी–बढी सम्बन्धी विवाद उठेमा के गर्नु पर्दछ ?', 'घटी भए घटी, बढी भए बढी दर्ता गर्नु पर्दछ', 'सरकारी–सार्वजनिक जग्गाको क्षेत्रफल पुर्‍याई बाँकी दर्ता गर्नु पर्दछ', 'ऐनको दफा ११(ख) बमोजिमको समितिको सिफारिस अनुसार गरिन्छ', 'नियमावलीको नियम १३ बमोजिमको समितिको सिफारिस अनुसार गरिन्छ', 'D', 'Border disputes involving public/government lands are systematically resolved per Rule 13 of the Land Survey and Measurement Regulations 2058.', '2026-07-17 08:50:02', 0),
(229, 'कुनै रेखाको Quadrantal Bearing S 30º E छ भने उक्त सरेखाको Whole Circle Bearing कति हुन्छ ?', '३००º', '१५०º', '२१०º', '२७०º', 'B', 'Conversion matrix formula: Whole Circle Bearing (WCB) = 180° - QB = 180° - 30° = 150°.', '2026-07-17 08:50:02', 0),
(230, 'चेन सर्वे कस्तो स्थानमा गर्न उपयुक्त हुन्छ ?', 'कम डिटेल भएको खुल्ला क्षेत्रमा', 'कम डिटेल भएको खुल्ला र समतल क्षेत्रमा', 'बढी डिटेल भएको समतल क्षेत्रमा', 'बढी डिटेल भएको भिरालो क्षेत्रमा', 'B', 'Chain surveying is optimally effective across open, relatively level terrains requiring simple, low-density feature detail plotting.', '2026-07-17 08:50:02', 0),
(231, 'टेलिस्कोपमा हुने parallax कसरी घटाउन सकिन्छ ?', 'टेलिस्कोपका objective लाई Focus गरेर', 'टेलिस्कोपमा Eye piece लाई Focus गरेर', 'Objective र Eye piece दुवैलाई Focus गरेर', 'Stadia Hair लाई चलाएर', 'C', 'Parallax errors within an optical telescope are mitigated by systematically focusing both the objective lens and the eyepiece elements.', '2026-07-17 08:50:02', 0),
(232, 'टेलिस्कोपिक एलिडेडबाट कित्तानापी गर्नु पर्दा कुन कुन रिडिङ पढ्नु पर्छ ?', 'Staff reading र H- value', 'Staff reading, H- Value र V value', 'Staff reading, H-value, V- value र q-angle', 'Staff reading र v-value', 'C', 'Operating telescopic alidades requires documenting the staff intercept, calculated horizontal/vertical steps, and the vertical angle.', '2026-07-17 08:50:02', 0),
(233, 'तलका मध्ये कुन यन्त्रबाट दूरी नापिँदैन ?', 'जिओडिमीटर', 'टेलरूमीटर', 'EDM यन्त्र', 'क्लिनो मिटर', 'D', 'A clinometer is designed specifically for determining vertical slopes and angular elevations rather than linear distances.', '2026-07-17 08:50:02', 0),
(234, 'कुन उपकरणको सहायताले Traverse गरिँदैन ?', 'theodolite', 'कम्पास', 'प्लेनटेबुल', 'लेभल मेशिन', 'D', 'A level machine is dedicated exclusively to vertical elevations/control and cannot run horizontal traverse loops.', '2026-07-17 08:50:02', 0),
(235, 'Geographic coordinate System मा Coordinate देखाउँदा कुन एकाई प्रयोग गरिन्छ ?', 'डिग्री–मिनेट–सेकेण्ड', 'मीटर', 'घण्टा–मिनेट–सेकेण्ड', 'माइल', 'A', 'Geographic coordinate references are measured in angular designations of Degrees, Minutes, and Seconds (DMS).', '2026-07-17 08:50:02', 0),
(236, 'नेपालले भारतको कुन प्रदेशलाई छुँदैन ?', 'पश्चिम बंगाल', 'सिक्किम', 'उत्तर प्रदेश', 'तमिल नाडु', 'D', 'Nepal shares borders with multiple Indian states, but does not extend to share a boundary with Tamil Nadu.', '2026-07-17 08:50:02', 0),
(237, 'नेपाल शब्दको उत्पत्तिबारे नेपालको अर्थ मध्यदेश भनी कुन भाषाले व्याख्या गरेको पाइन्छ ?', 'तिब्बती भाषा', 'किराँती भाषा', 'लिम्बु भाषा', 'तामाङ भाषा', 'A', 'Etymological context: Historical Tibetan linguistic variants interpret the nomenclature of Nepal as meaning \"Middle Country\".', '2026-07-17 08:50:02', 0),
(238, 'नेपालमा चिया दिवस कहिले देखि मनाइएको हो ?', 'वि.सं. २०४९', 'वि.सं. २०५१', 'वि.सं. २०५४', 'वि.सं. २०५६', 'B', 'National Tea Day (Chiya Diwas) has been celebrated officially in Nepal since its declaration in V.S. 2051.', '2026-07-17 08:50:02', 0),
(239, 'SDG 10 मा कुन लक्ष्य पर्दछ ?', 'स्वस्थ र समुन्नत समाज', 'गुणस्तरीय शिक्षा', 'दिगो सहर र समुदायहरु', 'असमानता न्यूनीकरण', 'D', 'Sustainable Development Goal (SDG) 10 is fundamentally committed to Reduced Inequalities (Asamanata Nyunीकरण).', '2026-07-17 08:50:02', 0),
(240, 'तलका मध्ये कुन धातु सामान्य तापमानमा पग्लन्छ ?', 'मर्करी', 'तामा', 'सुन', 'पित्तल', 'A', 'Mercury (Para) holds a distinct chemical status as a liquid metal at standard ambient room temperatures.', '2026-07-17 08:50:02', 0),
(241, 'ग्रेगर मेण्डेलले आफ्नो क्रम विकासको सिद्धान्तको लागि कुन विरुवाको अध्ययन गरेका थिए ?', 'धानको विरुवा', 'मकैको विरुवा', 'केराउको विरुवा', 'आँपको विरुवा', 'C', 'Gregor Mendel established the foundation of genetics through detailed cross-breeding experiments with pea plants (Ke/rau).', '2026-07-17 08:50:02', 0),
(242, 'नेपालको संविधानको पहिलो संशोधन कहिले गरिएको थियो ?', 'वि.सं. २०७२ असोज ३', 'वि.सं. २०७२ माघ १०', 'वि.सं. २०७२ फागुन १६', 'वि.सं. २०७७ असार ४', 'B', 'The first amendment to the Constitution of Nepal was formally enacted on V.S. 2072 Magh 10.', '2026-07-17 08:50:02', 0),
(243, 'संयुक्त राष्ट्रसंघको सुरक्षा परिषदमा कति जना सदस्यहरु रहेका हुन्छन् ?', '५', '१०', '१२', '१५', 'D', 'The United Nations Security Council (UNSC) comprises exactly 15 member states (5 permanent and 10 non-permanent).', '2026-07-17 08:50:02', 0),
(244, 'निम्न मध्ये कुन कार्यालयमा सञ्चारको महत्व अन्तर्गत पर्दैन ?', 'असल सम्बन्ध स्थापना गर्नु', 'दण्ड, सजाय र पुरस्कार प्रणालीलाई व्यवस्थित गर्नु', 'गुनासो व्यवस्थापन गर्नु', 'अनियमितता गर्नु', 'D', 'Promoting irregularities (Aniyamitata) runs contrary to every fundamental administrative and organizational communication tenet.', '2026-07-17 08:50:02', 0),
(245, 'नेपालमा लोकसेवा आयोगको स्थापना कहिले भएको हो ?', 'वि.सं. २००८ भदौ १', 'वि.सं. २००८ भदौ २', 'वि.सं. २००८ असार २', 'वि.सं. २००८ असार १', 'D', 'The Public Service Commission (Lok Sewa Aayog) of Nepal was formally instituted on V.S. 2008 Asar 1.', '2026-07-17 08:50:02', 0),
(246, 'निम्न मध्ये कुन बजेटको विशेषता होइन ?', 'आर्थिक प्रशासनको पथप्रदर्शक', 'चालु आर्थिक वर्षको आय र व्ययको अनुमानित विवरण', 'सरकारको भावी कार्यक्रम', 'सरकारको आर्थिक सामाजिक तथा political दस्तावेज', 'B', 'A budget represents projected estimations for the upcoming fiscal period, not current operating tracking summaries.', '2026-07-17 08:50:02', 0),
(247, 'विपद, द्वन्द, संकट, जोखिम, प्रकोप, व्यवस्थापन, राहत उद्धार जस्ता विषयका सेवा प्रवाह कस्तो प्रकारको सार्वजनिक सेवा प्रवाह अन्तर्गत पर्दछन् ?', 'आकस्मिक सेवा', 'आधारभूत सेवा', 'परम्परागत सेवा', 'कल्याणकारी सेवा', 'A', 'Disaster responses, emergency aid, and tactical rescue delivery models are classified under Contingency/Emergency Services (Aakashmik Sewa).', '2026-07-17 08:50:02', 0),
(248, 'सार्वजनिक बडा पत्रको अवधारणा सर्वप्रथम लागू गर्ने मुलुक कुन हो ?', 'अमेरिका', 'बेलायत', 'रशिया', 'अष्ट्रेलिया', 'B', 'The conceptual framework for the Citizen\'s Charter (Sarvajanik Bada Patra) was initially introduced in the United Kingdom (Belayat).', '2026-07-17 08:50:02', 0),
(249, 'हेनरी फेयोलले प्रशासकीय व्यवस्थापनका कतिवटा सिद्धान्तहरु प्रतिपादन गरेका छन् ?', '१० वटा सिद्धान्तहरु', '१२ वटा सिद्धान्तहरु', '१४ वटा सिद्धान्तहरु', '१६ वटा सिद्धान्तहरु', 'C', 'Henri Fayol formulated the widely integrated 14 classical principles of structural administrative management.', '2026-07-17 08:50:02', 0),
(250, 'निम्न कथनको विचार गर्नुहोस्: (i) कानूनमा गर्नुपर्ने भनी तोकिएको कार्य गर्नु तथा नगर्नु भनी तोकिएको कार्य नगर्नु नै कर्तव्य हो (ii) एक व्यक्तिको कर्तव्य अर्को व्यक्तिको अधिकार प्राप्तिको माध्यम हो ।', 'कथन i सहि छ ii गलत छ', 'कथन ii सहि छ i गलत छ', 'कथन i र ii दुवै सहि छ', 'कथन i र ii दुवै गलत छ', 'C', 'Both logical socio-legal arguments are completely sound; duties directly anchor reciprocal structural human rights definitions.', '2026-07-17 08:50:02', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcq_question_sets`
--

CREATE TABLE `mcq_question_sets` (
  `id` int(11) NOT NULL,
  `set_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mcq_question_sets`
--

INSERT INTO `mcq_question_sets` (`id`, `set_name`, `created_at`) VALUES
(8, 'Set A', '2026-07-17 12:45:55'),
(9, 'Set B', '2026-07-17 12:46:00'),
(10, 'Set C', '2026-07-17 12:46:05'),
(11, 'Set D', '2026-07-17 12:46:23'),
(12, 'Set E', '2026-07-17 12:46:31'),
(13, 'Set E', '2026-07-17 12:51:14'),
(14, 'AAAA', '2026-07-17 12:51:27'),
(15, 'AAAA', '2026-07-17 12:54:18'),
(16, 'AAAA', '2026-07-17 12:54:18'),
(17, '1', '2026-07-17 12:54:26'),
(18, '1', '2026-07-17 12:54:26'),
(19, '1', '2026-07-17 12:56:27'),
(20, 'AAAAA', '2026-07-17 12:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `mcq_results`
--

CREATE TABLE `mcq_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mcq_results`
--

INSERT INTO `mcq_results` (`id`, `user_id`, `total_questions`, `score`, `submitted_at`, `expiry_date`) VALUES
(1, 3, 50, 1, '2026-06-04 12:44:39', '2026-06-07 12:44:39'),
(3, 3, 50, 5, '2026-06-04 16:37:28', '2026-06-07 16:37:28'),
(4, 5, 50, 5, '2026-06-04 18:47:53', '2026-06-07 18:47:53'),
(5, 7, 50, 5, '2026-06-06 20:47:00', '2026-06-09 20:47:00'),
(6, 6, 50, 0, '2026-06-09 14:25:10', '2026-06-12 14:25:10'),
(7, 5, 50, 0, '2026-06-09 14:31:09', '2026-06-12 14:31:09'),
(8, 6, 50, 0, '2026-06-11 19:42:22', '2026-06-14 19:42:22'),
(9, 8, 50, 5, '2026-06-14 22:19:08', '2026-06-17 22:19:08'),
(10, 3, 50, 0, '2026-06-30 20:33:55', '2026-07-03 20:33:55'),
(11, 6, 50, 1, '2026-07-04 18:56:09', '2026-07-07 18:56:09'),
(12, 8, 50, 0, '2026-07-04 19:00:44', '2026-07-07 19:00:44'),
(13, 6, 50, 1, '2026-07-04 19:13:42', '2026-07-07 19:13:42'),
(14, 8, 50, 0, '2026-07-04 19:19:22', '2026-07-07 19:19:22'),
(15, 6, 50, 12, '2026-07-08 19:07:58', '2026-07-11 19:07:58'),
(16, 8, 50, 1, '2026-07-08 19:09:17', '2026-07-11 19:09:17'),
(17, 6, 50, 3, '2026-07-08 19:36:08', '2026-07-11 19:36:08'),
(18, 8, 50, 2, '2026-07-08 19:38:41', '2026-07-11 19:38:41'),
(19, 6, 50, 0, '2026-07-08 20:03:50', '2026-07-11 20:03:50'),
(20, 8, 50, 5, '2026-07-08 20:04:19', '2026-07-11 20:04:19'),
(21, 6, 50, 1, '2026-07-13 10:14:02', '2026-07-16 10:14:02'),
(22, 6, 50, 0, '2026-08-17 19:46:26', '2026-08-20 19:46:26'),
(23, 8, 50, 1, '2026-08-17 20:09:37', '2026-08-20 20:09:37'),
(24, 5, 50, 4, '2026-08-17 20:12:28', '2026-08-20 20:12:28'),
(25, 6, 50, 0, '2026-08-18 10:01:14', '2026-08-21 10:01:14');

-- --------------------------------------------------------

--
-- Table structure for table `mcq_set_questions`
--

CREATE TABLE `mcq_set_questions` (
  `id` int(11) NOT NULL,
  `set_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mcq_set_questions`
--

INSERT INTO `mcq_set_questions` (`id`, `set_id`, `question_id`) VALUES
(351, 8, 1),
(352, 8, 5),
(353, 8, 15),
(354, 8, 20),
(355, 8, 21),
(356, 8, 24),
(357, 8, 25),
(358, 8, 27),
(359, 8, 43),
(360, 8, 46),
(361, 8, 47),
(362, 8, 49),
(363, 8, 51),
(364, 8, 60),
(365, 8, 63),
(366, 8, 68),
(367, 8, 73),
(368, 8, 74),
(369, 8, 77),
(370, 8, 78),
(371, 8, 87),
(372, 8, 90),
(373, 8, 99),
(374, 8, 105),
(375, 8, 110),
(376, 8, 113),
(377, 8, 115),
(378, 8, 123),
(379, 8, 124),
(380, 8, 126),
(381, 8, 127),
(382, 8, 134),
(383, 8, 141),
(384, 8, 148),
(385, 8, 153),
(386, 8, 158),
(387, 8, 160),
(388, 8, 164),
(389, 8, 168),
(390, 8, 178),
(391, 8, 181),
(392, 8, 188),
(393, 8, 197),
(394, 8, 198),
(395, 8, 222),
(396, 8, 224),
(397, 8, 228),
(398, 8, 243),
(399, 8, 246),
(400, 8, 250),
(401, 9, 2),
(402, 9, 3),
(403, 9, 9),
(404, 9, 10),
(405, 9, 14),
(406, 9, 38),
(407, 9, 39),
(408, 9, 44),
(409, 9, 48),
(410, 9, 52),
(411, 9, 61),
(412, 9, 64),
(413, 9, 69),
(414, 9, 79),
(415, 9, 80),
(416, 9, 94),
(417, 9, 98),
(418, 9, 107),
(419, 9, 116),
(420, 9, 133),
(421, 9, 135),
(422, 9, 136),
(423, 9, 138),
(424, 9, 140),
(425, 9, 142),
(426, 9, 143),
(427, 9, 144),
(428, 9, 146),
(429, 9, 147),
(430, 9, 149),
(431, 9, 150),
(432, 9, 152),
(433, 9, 159),
(434, 9, 161),
(435, 9, 162),
(436, 9, 170),
(437, 9, 173),
(438, 9, 190),
(439, 9, 192),
(440, 9, 199),
(441, 9, 205),
(442, 9, 206),
(443, 9, 209),
(444, 9, 213),
(445, 9, 216),
(446, 9, 232),
(447, 9, 234),
(448, 9, 235),
(449, 9, 241),
(450, 9, 242),
(451, 10, 4),
(452, 10, 6),
(453, 10, 8),
(454, 10, 12),
(455, 10, 13),
(456, 10, 16),
(457, 10, 17),
(458, 10, 19),
(459, 10, 23),
(460, 10, 28),
(461, 10, 29),
(462, 10, 30),
(463, 10, 31),
(464, 10, 32),
(465, 10, 33),
(466, 10, 34),
(467, 10, 37),
(468, 10, 40),
(469, 10, 42),
(470, 10, 45),
(471, 10, 50),
(472, 10, 53),
(473, 10, 54),
(474, 10, 55),
(475, 10, 56),
(476, 10, 57),
(477, 10, 59),
(478, 10, 62),
(479, 10, 65),
(480, 10, 71),
(481, 10, 72),
(482, 10, 75),
(483, 10, 76),
(484, 10, 83),
(485, 10, 84),
(486, 10, 86),
(487, 10, 88),
(488, 10, 89),
(489, 10, 91),
(490, 10, 95),
(491, 10, 96),
(492, 10, 100),
(493, 10, 101),
(494, 10, 103),
(495, 10, 104),
(496, 10, 106),
(497, 10, 111),
(498, 10, 117),
(499, 10, 120),
(500, 10, 121),
(501, 11, 7),
(502, 11, 11),
(503, 11, 41),
(504, 11, 58),
(505, 11, 67),
(506, 11, 85),
(507, 11, 97),
(508, 11, 102),
(509, 11, 108),
(510, 11, 119),
(511, 11, 122),
(512, 11, 125),
(513, 11, 128),
(514, 11, 129),
(515, 11, 131),
(516, 11, 132),
(517, 11, 137),
(518, 11, 151),
(519, 11, 155),
(520, 11, 156),
(521, 11, 157),
(522, 11, 163),
(523, 11, 166),
(524, 11, 174),
(525, 11, 175),
(526, 11, 176),
(527, 11, 177),
(528, 11, 179),
(529, 11, 180),
(530, 11, 186),
(531, 11, 187),
(532, 11, 189),
(533, 11, 191),
(534, 11, 193),
(535, 11, 195),
(536, 11, 200),
(537, 11, 202),
(538, 11, 203),
(539, 11, 210),
(540, 11, 215),
(541, 11, 221),
(542, 11, 225),
(543, 11, 226),
(544, 11, 227),
(545, 11, 229),
(546, 11, 231),
(547, 11, 233),
(548, 11, 238),
(549, 11, 247),
(550, 11, 248),
(551, 12, 18),
(552, 12, 22),
(553, 12, 26),
(554, 12, 35),
(555, 12, 36),
(556, 12, 66),
(557, 12, 70),
(558, 12, 81),
(559, 12, 82),
(560, 12, 92),
(561, 12, 93),
(562, 12, 109),
(563, 12, 112),
(564, 12, 114),
(565, 12, 118),
(566, 12, 130),
(567, 12, 139),
(568, 12, 145),
(569, 12, 154),
(570, 12, 165),
(571, 12, 167),
(572, 12, 169),
(573, 12, 171),
(574, 12, 172),
(575, 12, 182),
(576, 12, 183),
(577, 12, 184),
(578, 12, 185),
(579, 12, 194),
(580, 12, 196),
(581, 12, 201),
(582, 12, 204),
(583, 12, 207),
(584, 12, 208),
(585, 12, 211),
(586, 12, 212),
(587, 12, 214),
(588, 12, 217),
(589, 12, 218),
(590, 12, 219),
(591, 12, 220),
(592, 12, 223),
(593, 12, 230),
(594, 12, 236),
(595, 12, 237),
(596, 12, 239),
(597, 12, 240),
(598, 12, 244),
(599, 12, 245),
(600, 12, 249),
(601, 13, 18),
(602, 13, 22),
(603, 13, 26),
(604, 13, 35),
(605, 13, 36),
(606, 13, 66),
(607, 13, 70),
(608, 13, 81),
(609, 13, 82),
(610, 13, 92),
(611, 13, 93),
(612, 13, 109),
(613, 13, 112),
(614, 13, 114),
(615, 13, 118),
(616, 13, 130),
(617, 13, 139),
(618, 13, 145),
(619, 13, 154),
(620, 13, 165),
(621, 13, 167),
(622, 13, 169),
(623, 13, 171),
(624, 13, 172),
(625, 13, 182),
(626, 13, 183),
(627, 13, 184),
(628, 13, 185),
(629, 13, 194),
(630, 13, 196),
(631, 13, 201),
(632, 13, 204),
(633, 13, 207),
(634, 13, 208),
(635, 13, 211),
(636, 13, 212),
(637, 13, 214),
(638, 13, 217),
(639, 13, 218),
(640, 13, 219),
(641, 13, 220),
(642, 13, 223),
(643, 13, 230),
(644, 13, 236),
(645, 13, 237),
(646, 13, 239),
(647, 13, 240),
(648, 13, 244),
(649, 13, 245),
(650, 13, 249),
(651, 14, 5),
(652, 14, 7),
(653, 14, 12),
(654, 14, 14),
(655, 14, 25),
(656, 14, 28),
(657, 14, 39),
(658, 14, 41),
(659, 14, 52),
(660, 14, 56),
(661, 14, 60),
(662, 14, 62),
(663, 14, 63),
(664, 14, 73),
(665, 14, 74),
(666, 14, 82),
(667, 14, 91),
(668, 14, 94),
(669, 14, 106),
(670, 14, 109),
(671, 14, 113),
(672, 14, 114),
(673, 14, 120),
(674, 14, 133),
(675, 14, 137),
(676, 14, 144),
(677, 14, 149),
(678, 14, 151),
(679, 14, 155),
(680, 14, 162),
(681, 14, 166),
(682, 14, 168),
(683, 14, 181),
(684, 14, 186),
(685, 14, 192),
(686, 14, 193),
(687, 14, 194),
(688, 14, 195),
(689, 14, 201),
(690, 14, 211),
(691, 14, 216),
(692, 14, 217),
(693, 14, 224),
(694, 14, 225),
(695, 14, 227),
(696, 14, 233),
(697, 14, 236),
(698, 14, 243),
(699, 14, 245),
(700, 14, 249),
(701, 15, 5),
(702, 15, 7),
(703, 15, 12),
(704, 15, 14),
(705, 15, 25),
(706, 15, 28),
(707, 15, 39),
(708, 15, 41),
(709, 15, 52),
(710, 15, 56),
(711, 15, 60),
(712, 15, 62),
(713, 15, 63),
(714, 15, 73),
(715, 15, 74),
(716, 15, 82),
(717, 15, 91),
(718, 15, 94),
(719, 15, 106),
(720, 15, 109),
(721, 15, 113),
(722, 15, 114),
(723, 15, 120),
(724, 15, 133),
(725, 15, 137),
(726, 15, 144),
(727, 15, 149),
(728, 15, 151),
(729, 15, 155),
(730, 15, 162),
(731, 15, 166),
(732, 15, 168),
(733, 15, 181),
(734, 15, 186),
(735, 15, 192),
(736, 15, 193),
(737, 15, 194),
(738, 15, 195),
(739, 15, 201),
(740, 15, 211),
(741, 15, 216),
(742, 15, 217),
(743, 15, 224),
(744, 15, 225),
(745, 15, 227),
(746, 15, 233),
(747, 15, 236),
(748, 15, 243),
(749, 15, 245),
(750, 15, 249),
(751, 16, 5),
(752, 16, 7),
(753, 16, 12),
(754, 16, 14),
(755, 16, 25),
(756, 16, 28),
(757, 16, 39),
(758, 16, 41),
(759, 16, 52),
(760, 16, 56),
(761, 16, 60),
(762, 16, 62),
(763, 16, 63),
(764, 16, 73),
(765, 16, 74),
(766, 16, 82),
(767, 16, 91),
(768, 16, 94),
(769, 16, 106),
(770, 16, 109),
(771, 16, 113),
(772, 16, 114),
(773, 16, 120),
(774, 16, 133),
(775, 16, 137),
(776, 16, 144),
(777, 16, 149),
(778, 16, 151),
(779, 16, 155),
(780, 16, 162),
(781, 16, 166),
(782, 16, 168),
(783, 16, 181),
(784, 16, 186),
(785, 16, 192),
(786, 16, 193),
(787, 16, 194),
(788, 16, 195),
(789, 16, 201),
(790, 16, 211),
(791, 16, 216),
(792, 16, 217),
(793, 16, 224),
(794, 16, 225),
(795, 16, 227),
(796, 16, 233),
(797, 16, 236),
(798, 16, 243),
(799, 16, 245),
(800, 16, 249),
(801, 17, 3),
(802, 17, 11),
(803, 17, 12),
(804, 17, 16),
(805, 17, 19),
(806, 17, 21),
(807, 17, 24),
(808, 17, 28),
(809, 17, 31),
(810, 17, 37),
(811, 17, 41),
(812, 17, 43),
(813, 17, 46),
(814, 17, 55),
(815, 17, 59),
(816, 17, 60),
(817, 17, 68),
(818, 17, 73),
(819, 17, 76),
(820, 17, 80),
(821, 17, 89),
(822, 17, 92),
(823, 17, 96),
(824, 17, 105),
(825, 17, 110),
(826, 17, 114),
(827, 17, 125),
(828, 18, 3),
(829, 18, 11),
(830, 18, 12),
(831, 18, 16),
(832, 18, 19),
(833, 18, 21),
(834, 18, 24),
(835, 18, 28),
(836, 18, 31),
(837, 18, 37),
(838, 18, 41),
(839, 18, 43),
(840, 18, 46),
(841, 18, 55),
(842, 18, 59),
(843, 18, 60),
(844, 18, 68),
(845, 18, 73),
(846, 18, 76),
(847, 18, 80),
(848, 18, 89),
(849, 18, 92),
(850, 18, 96),
(851, 18, 105),
(852, 18, 110),
(853, 18, 114),
(854, 18, 125),
(855, 19, 3),
(856, 19, 11),
(857, 19, 12),
(858, 19, 16),
(859, 19, 19),
(860, 19, 21),
(861, 19, 24),
(862, 19, 28),
(863, 19, 31),
(864, 19, 37),
(865, 19, 41),
(866, 19, 43),
(867, 19, 46),
(868, 19, 55),
(869, 19, 59),
(870, 19, 60),
(871, 19, 68),
(872, 19, 73),
(873, 19, 76),
(874, 19, 80),
(875, 19, 89),
(876, 19, 92),
(877, 19, 96),
(878, 19, 105),
(879, 19, 110),
(880, 19, 114),
(881, 19, 125),
(882, 20, 1),
(883, 20, 2),
(884, 20, 6),
(885, 20, 19),
(886, 20, 21),
(887, 20, 25),
(888, 20, 27),
(889, 20, 30),
(890, 20, 31),
(891, 20, 34),
(892, 20, 37),
(893, 20, 50),
(894, 20, 51),
(895, 20, 56),
(896, 20, 63),
(897, 20, 69),
(898, 20, 70),
(899, 20, 82),
(900, 20, 87),
(901, 20, 90),
(902, 20, 94),
(903, 20, 104),
(904, 20, 105),
(905, 20, 107),
(906, 20, 109),
(907, 20, 113),
(908, 20, 117),
(909, 20, 121),
(910, 20, 126),
(911, 20, 127),
(912, 20, 130),
(913, 20, 133),
(914, 20, 134),
(915, 20, 144),
(916, 20, 151),
(917, 20, 165),
(918, 20, 169),
(919, 20, 177),
(920, 20, 188),
(921, 20, 192),
(922, 20, 202),
(923, 20, 207),
(924, 20, 211),
(925, 20, 213),
(926, 20, 228),
(927, 20, 231),
(928, 20, 236),
(929, 20, 240),
(930, 20, 247),
(931, 20, 248);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `chapter_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `chapter_name` varchar(100) DEFAULT 'General',
  `description` text DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `notice_title` varchar(255) NOT NULL,
  `notice_description` text NOT NULL,
  `notice_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `notice_title`, `notice_description`, `notice_date`, `from_date`, `to_date`) VALUES
(1, 'Launch', 'This project is about to launch soon...', '2026-06-04 13:06:21', '2026-06-04', '2026-06-07'),
(2, 'Host', 'This site is going to host sooner....\r\n', '2026-06-12 06:17:49', '2026-06-12', '2026-06-13'),
(3, 'Test Toast', 'Test Toast\r\n', '2026-06-12 06:18:31', '2026-06-12', '2026-06-12'),
(4, 'HEllo', 'This is me', '2026-06-12 06:20:40', '2026-06-12', '2026-06-12'),
(5, 'Toast', 'Toast check', '2026-06-12 06:23:19', '2026-06-12', '2026-06-12'),
(6, 'Toast', 'Toast check', '2026-06-12 06:23:48', '2026-06-12', '2026-06-12'),
(7, 'Haha', 'Keep Smile', '2026-06-12 06:30:38', '2026-06-12', '2026-06-12'),
(8, 'Exam ', 'Exam is coming soon.', '2026-06-14 16:31:29', '2026-06-14', '2026-06-15'),
(9, 'This is the final lisr ', 'asas', '2026-07-03 10:32:07', '2026-07-03', '2026-07-04');

-- --------------------------------------------------------

--
-- Table structure for table `payment_verification`
--

CREATE TABLE `payment_verification` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_photo` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `cycle_completed` tinyint(1) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_verification`
--

INSERT INTO `payment_verification` (`id`, `user_id`, `full_name`, `phone`, `transaction_id`, `payment_photo`, `status`, `cycle_completed`, `submitted_at`) VALUES
(3, 3, 'Sudip Poudel', '9868320114', 'sad34423', '', 'Approved', 0, '2026-06-04 10:51:30'),
(4, 5, 'Rayman Pariyar', '98512356433', 'DTH312', '', 'Approved', 0, '2026-06-04 13:01:17'),
(6, 7, 'Abishek Chaudary', '98377326582', 'Thsbre', '', 'Approved', 0, '2026-06-06 14:59:09'),
(7, 5, 'Rayman Pariyar', '85225325', 'svj34', '', 'Approved', 0, '2026-06-09 08:42:24'),
(8, 8, 'Pratima Pariyar', '9837856187', 'Khywebu', '', 'Approved', 0, '2026-06-14 16:32:27'),
(9, 8, 'dca4324', '23434', 'efa', '', 'Approved', 0, '2026-06-28 15:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `student_queries`
--

CREATE TABLE `student_queries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(50) DEFAULT 'Open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_reply` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_queries`
--

INSERT INTO `student_queries` (`id`, `user_id`, `student_name`, `email`, `subject`, `message`, `status`, `created_at`, `admin_reply`, `updated_at`) VALUES
(1, 8, 'Pratima Pariyar', '', 'Student Issue', 'Unable to pay\r\n', 'In Progress', '2026-10-27 13:28:10', '', '2026-10-27 14:00:56');

-- --------------------------------------------------------

--
-- Table structure for table `theory_exam_sessions`
--

CREATE TABLE `theory_exam_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_ids` text DEFAULT NULL,
  `answer_pdf` varchar(255) DEFAULT NULL,
  `submitted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theory_exam_sessions`
--

INSERT INTO `theory_exam_sessions` (`id`, `user_id`, `question_ids`, `answer_pdf`, `submitted`, `created_at`) VALUES
(1, 3, '2,3,4,9,12,13,14,18,22,24', 'theory_3_1780556536_tor For MIS municipal Information System.pdf', 1, '2026-06-04 06:58:49'),
(3, 5, '2,3,4,9,12,13,14,18,22,24', 'theory_5_1780578211_tor For MIS municipal Information System.pdf', 1, '2026-06-04 13:03:25'),
(4, 7, '2,3,4,9,12,13,14,18,22,24', 'theory_7_1780758166_b2c83bbf-4243-4120-8205-c755baae91ce.pdf', 1, '2026-06-06 15:02:33'),
(5, 6, '2,3,4,9,12,13,14,18,22,24', NULL, 0, '2026-06-09 08:34:44'),
(6, 8, '2,3,4,9,12,13,14,18,22,24', NULL, 0, '2026-06-14 16:34:42');

-- --------------------------------------------------------

--
-- Table structure for table `theory_questions`
--

CREATE TABLE `theory_questions` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `marks` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theory_questions`
--

INSERT INTO `theory_questions` (`id`, `question`, `marks`, `created_at`) VALUES
(1, 'Survey को principle हरू के के हुन्? उल्लेख गर्नुहोस् ।', 5, '2026-06-04 06:39:42'),
(2, 'What are obstacles of chain surveying? Describe it briefly.', 5, '2026-06-04 06:39:42'),
(3, 'नक्सा भनेको के हो? वर्गीकरण गर्नुहोस् ।', 5, '2026-06-04 06:39:42'),
(4, 'नेपालको विद्यमान जग्गादर्ता प्रणालीबारे चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:42'),
(5, 'कित्ता नापीमा प्रयोग हुने फारमहरू उल्लेख गर्नुहोस् ।', 5, '2026-06-04 06:39:42'),
(6, 'कित्ता नापी भनेको के हो? कित्ता नापीको महत्त्वबारेमा चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:42'),
(7, 'Plane table survey को सिद्धान्त के हो? प्लेन टेबल सर्वेक्षणको विधिहरू (Methods of Planetabling) व्याख्या गर्नुहोस् ।', 10, '2026-06-04 06:39:42'),
(8, 'नेपालको विद्यमान जग्गा नापजाँच प्रक्रिया उल्लेख गर्नुहोस् ।', 10, '2026-06-04 06:39:42'),
(9, 'Survey को principle हरू के के हुन्? उल्लेख गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(10, 'What are obstacles of chain surveying? Describe it briefly.', 5, '2026-06-04 06:39:53'),
(11, 'नक्सा भनेको के हो? वर्गीकरण गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(12, 'नेपालको विद्यमान जग्गादर्ता प्रणालीबारे चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(13, 'कित्ता नापीमा प्रयोग हुने फारमहरू उल्लेख गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(14, 'कित्ता नापी भनेको के हो? कित्ता नापीको महत्त्वबारेमा चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(15, 'Plane table survey को सिद्धान्त के हो? प्लेन टेबल सर्वेक्षणको विधिहरू (Methods of Planetabling) व्याख्या गर्नुहोस् ।', 10, '2026-06-04 06:39:53'),
(16, 'नेपालको विद्यमान जग्गा नापजाँच प्रक्रिया उल्लेख गर्नुहोस् ।', 10, '2026-06-04 06:39:53'),
(17, 'लेभलको सिद्धान्त के हो? Collimation error test बारे चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(18, 'Telescopic Alidade मा हुने scale बारेमा चर्चा गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(19, 'सर्भेमा प्रचलित Angular measurement का एकाइहरू र तिनको conversion बारे उल्लेख गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(20, 'प्रिज्म्याटिक कम्पास र सर्भेयर्स कम्पासमा फरक लेख्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(21, 'Traverse survey भनेको के हो? यसका प्रकारहरूको बारेमा व्याख्या गर्नुहोस् ।', 5, '2026-06-04 06:39:53'),
(22, 'What is GNSS? Describe its segments.', 5, '2026-06-04 06:39:53'),
(23, 'नापीमा प्रयोग हुने surveying instrument Theodolite को बारेमा लेख्नुहोस् ।', 10, '2026-06-04 06:39:53'),
(24, 'Levelling को सिद्धान्त के हो? यसको विधिहरूका बारेमा लेख्नुहोस् ।', 10, '2026-06-04 06:39:53');

-- --------------------------------------------------------

--
-- Table structure for table `theory_question_sets`
--

CREATE TABLE `theory_question_sets` (
  `id` int(11) NOT NULL,
  `set_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theory_question_sets`
--

INSERT INTO `theory_question_sets` (`id`, `set_name`, `created_at`) VALUES
(1, 'A', '2026-06-04 06:42:05'),
(2, 'B', '2026-06-04 07:16:14'),
(3, 'C', '2026-06-11 14:01:36'),
(4, 'Set A', '2026-07-04 12:55:47');

-- --------------------------------------------------------

--
-- Table structure for table `theory_results`
--

CREATE TABLE `theory_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_marks` int(11) DEFAULT 0,
  `obtained_marks` int(11) DEFAULT 0,
  `status` enum('Pending','Checked') DEFAULT 'Pending',
  `checked_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theory_results`
--

INSERT INTO `theory_results` (`id`, `user_id`, `total_marks`, `obtained_marks`, `status`, `checked_by`, `created_at`) VALUES
(1, 3, 0, 0, 'Pending', NULL, '2026-06-04 07:02:16'),
(3, 5, 0, 0, 'Pending', NULL, '2026-06-04 13:03:31'),
(4, 7, 0, 0, 'Pending', NULL, '2026-06-06 15:02:46');

-- --------------------------------------------------------

--
-- Table structure for table `theory_set_questions`
--

CREATE TABLE `theory_set_questions` (
  `id` int(11) NOT NULL,
  `set_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theory_set_questions`
--

INSERT INTO `theory_set_questions` (`id`, `set_id`, `question_id`) VALUES
(1, 1, 2),
(2, 1, 3),
(3, 1, 4),
(4, 1, 9),
(5, 1, 12),
(6, 1, 13),
(7, 1, 14),
(8, 1, 18),
(9, 1, 22),
(10, 1, 24),
(11, 2, 3),
(12, 2, 4),
(13, 2, 10),
(14, 2, 13),
(15, 2, 14),
(16, 2, 16),
(17, 2, 17),
(18, 2, 20),
(19, 2, 21),
(20, 2, 22),
(21, 3, 1),
(22, 3, 4),
(23, 3, 7),
(24, 3, 8),
(25, 3, 12),
(26, 3, 15),
(27, 3, 17),
(28, 3, 20),
(29, 3, 23),
(30, 3, 24),
(31, 4, 4),
(32, 4, 5),
(33, 4, 8),
(34, 4, 10),
(35, 4, 13),
(36, 4, 15),
(37, 4, 16),
(38, 4, 17),
(39, 4, 19),
(40, 4, 24);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `username`, `password`, `role`, `created_at`) VALUES
(3, 'Sudip Poudel', 'sudip123@gmail.com', NULL, '$2y$10$EGBHUCWu6XMPYlMZmnUzQOabGhVAbiqW3JpOuaJzUB3FKZH5iskCS', 'student', '2026-06-04 06:43:41'),
(5, 'Rayman Pariyar', 'rayman123@gmail.com', NULL, '$2y$10$RxUvQfiEgvejAFc5AgIbXuCEJcdpgQ2S82eJXcigNoi6ybuCrbboi', 'student', '2026-06-04 13:00:39'),
(6, 'Admin', 'admin123@gmail.com', NULL, '$2y$10$QoBUDVm0i0/YDddOGwPC/OZabiSkotoxkak3goJV1KQ/pgQkTWk8.', 'admin', '2026-06-04 15:10:37'),
(7, 'Abishek Chaudary', 'abishek123@gmail.com', NULL, '$2y$10$xx4pSQ0adptAG96H/ozeIuSPIslcDDtj4JFX.kmiALu2agrswEDYm', 'student', '2026-06-06 14:58:17'),
(8, 'Pratima Pariyar', 'pratima123@gmail.com', NULL, '$2y$10$UlbJgf03bKI6nQx3/q3U/O9ZrBlPZCXKetznynuDlhCqghH9K.N8u', 'student', '2026-06-14 16:23:42'),
(9, 'Sandip', 'soffical123@gmail.com', NULL, '$2y$10$RD6X9Q3XHJCq.pgpkLXDI.hYYgoPjc4WWkbmyOGHzHkmjd1OTiXDa', 'student', '2026-09-02 13:32:26'),
(10, 'BCT', '076bct074@ioepc.edu.np', NULL, '$2y$10$rWvLr4DuGFHOPbTsOsCBlOthWSWYHYnf9/6WYw0H/iTvihdMKs3nK', 'student', '2026-09-02 13:34:42'),
(11, 'Sandip Pariyar', 'sondeep6160@gmail.com', NULL, '$2y$10$aDdLQXhypaKR9WD5LSzrou3C5Z3ghE4xNp84d3J7iRyg9PdcUpIay', 'student', '2026-09-30 12:18:01');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `education` varchar(255) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `description`, `education`, `contact`, `photo`, `updated_at`) VALUES
(2, 3, 'vsfdfvs', 'be', '4323432', 'user_3_1781244752.jpg', '2026-06-12 06:12:32'),
(4, 6, '', '', '', 'user_6_1780585939.jpg', '2026-06-04 15:12:19'),
(5, 7, 'I am artichet.', 'BE', '98217641242', 'user_7_1780758214.jpg', '2026-06-06 15:04:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_mcq_exam`
--
ALTER TABLE `active_mcq_exam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `set_id` (`set_id`);

--
-- Indexes for table `active_theory_exam`
--
ALTER TABLE `active_theory_exam`
  ADD PRIMARY KEY (`id`),
  ADD KEY `set_id` (`set_id`);

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcq_question_sets`
--
ALTER TABLE `mcq_question_sets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcq_results`
--
ALTER TABLE `mcq_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `mcq_set_questions`
--
ALTER TABLE `mcq_set_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `set_id` (`set_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_verification`
--
ALTER TABLE `payment_verification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `student_queries`
--
ALTER TABLE `student_queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theory_exam_sessions`
--
ALTER TABLE `theory_exam_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `theory_questions`
--
ALTER TABLE `theory_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theory_question_sets`
--
ALTER TABLE `theory_question_sets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theory_results`
--
ALTER TABLE `theory_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `theory_set_questions`
--
ALTER TABLE `theory_set_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `set_id` (`set_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `active_mcq_exam`
--
ALTER TABLE `active_mcq_exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `active_theory_exam`
--
ALTER TABLE `active_theory_exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `mcq_question_sets`
--
ALTER TABLE `mcq_question_sets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `mcq_results`
--
ALTER TABLE `mcq_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `mcq_set_questions`
--
ALTER TABLE `mcq_set_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=932;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payment_verification`
--
ALTER TABLE `payment_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `student_queries`
--
ALTER TABLE `student_queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `theory_exam_sessions`
--
ALTER TABLE `theory_exam_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `theory_questions`
--
ALTER TABLE `theory_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `theory_question_sets`
--
ALTER TABLE `theory_question_sets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `theory_results`
--
ALTER TABLE `theory_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `theory_set_questions`
--
ALTER TABLE `theory_set_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `active_mcq_exam`
--
ALTER TABLE `active_mcq_exam`
  ADD CONSTRAINT `active_mcq_exam_ibfk_1` FOREIGN KEY (`set_id`) REFERENCES `mcq_question_sets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `active_theory_exam`
--
ALTER TABLE `active_theory_exam`
  ADD CONSTRAINT `active_theory_exam_ibfk_1` FOREIGN KEY (`set_id`) REFERENCES `theory_question_sets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  ADD CONSTRAINT `exam_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_results`
--
ALTER TABLE `mcq_results`
  ADD CONSTRAINT `mcq_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mcq_set_questions`
--
ALTER TABLE `mcq_set_questions`
  ADD CONSTRAINT `mcq_set_questions_ibfk_1` FOREIGN KEY (`set_id`) REFERENCES `mcq_question_sets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mcq_set_questions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `mcq_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_verification`
--
ALTER TABLE `payment_verification`
  ADD CONSTRAINT `payment_verification_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `theory_exam_sessions`
--
ALTER TABLE `theory_exam_sessions`
  ADD CONSTRAINT `theory_exam_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `theory_results`
--
ALTER TABLE `theory_results`
  ADD CONSTRAINT `theory_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `theory_set_questions`
--
ALTER TABLE `theory_set_questions`
  ADD CONSTRAINT `theory_set_questions_ibfk_1` FOREIGN KEY (`set_id`) REFERENCES `theory_question_sets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `theory_set_questions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `theory_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
