-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 12, 2026 at 05:16 PM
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
(1, 1, '2026-06-04 12:42:00', '2026-06-04 13:42:00', 'Scheduled', '2026-06-04 06:57:33'),
(2, 1, '2026-06-04 12:51:00', '2026-06-04 13:51:00', 'Scheduled', '2026-06-04 07:06:56'),
(3, 1, '2026-06-04 12:52:00', '2026-06-04 13:53:00', 'Scheduled', '2026-06-04 07:08:09'),
(4, 1, '2026-06-04 16:36:00', '2026-06-04 17:36:00', 'Scheduled', '2026-06-04 10:51:11'),
(5, 1, '2026-06-04 18:46:00', '2026-06-04 19:47:00', 'Scheduled', '2026-06-04 13:02:04'),
(6, 1, '2026-06-06 20:44:00', '2026-06-06 21:50:00', 'Scheduled', '2026-06-06 15:00:06'),
(7, 1, '2026-06-09 14:13:00', '2026-06-09 16:14:00', 'Scheduled', '2026-06-09 08:29:08'),
(8, 2, '2026-06-09 14:26:00', '2026-06-09 14:30:00', 'Scheduled', '2026-06-09 08:41:32'),
(9, 1, '2026-06-11 19:37:00', '2026-06-11 20:37:00', 'Scheduled', '2026-06-11 13:52:59'),
(10, 1, '2026-06-11 19:37:00', '2026-06-11 20:37:00', 'Scheduled', '2026-06-11 13:53:10'),
(11, 1, '2026-06-11 19:38:00', '2026-06-11 21:38:00', 'Scheduled', '2026-06-11 13:53:42'),
(12, 3, '2026-06-11 19:48:00', '2026-06-11 19:51:00', 'Scheduled', '2026-06-11 14:03:55');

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
(9, 3, '2026-06-11 19:49:00', '2026-06-11 19:50:00', 'Scheduled', '2026-06-11 14:04:47');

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
(9, 6, '88,30,12,85,50,39,29,36,70,22,98,68,82,5,46,76,18,60,20,80,84,33,67,7,16,19,73,11,86,79,71,92,59,66,64,34,26,3,44,35,48,41,49,9,89,40,54,97,78,100', 0, '2026-06-11 14:15:25');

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
(100, 'व्यवस्थापनले देहायका कुन विषयमा सरोकार राख्दछ ?', 'आन्तरिक वातावरण', 'बाह्य वातावरण', 'आन्तरिक तथा बाह्य वातावरण', 'कुनै पनि होइन', 'C', '५०) आन्तरिक तथा बाह्य वातावरण', '2026-06-04 06:39:27', 0);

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
(1, 'A', '2026-06-04 06:42:12'),
(2, 'B', '2026-06-04 07:15:58'),
(3, 'C', '2026-06-11 14:02:06');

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
(8, 6, 50, 0, '2026-06-11 19:42:22', '2026-06-14 19:42:22');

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
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 7),
(6, 1, 11),
(7, 1, 12),
(8, 1, 14),
(9, 1, 16),
(10, 1, 21),
(11, 1, 22),
(12, 1, 23),
(13, 1, 26),
(14, 1, 27),
(15, 1, 28),
(16, 1, 29),
(17, 1, 30),
(18, 1, 32),
(19, 1, 33),
(20, 1, 37),
(21, 1, 39),
(22, 1, 40),
(23, 1, 42),
(24, 1, 43),
(25, 1, 44),
(26, 1, 45),
(27, 1, 46),
(28, 1, 47),
(29, 1, 49),
(30, 1, 51),
(31, 1, 52),
(32, 1, 56),
(33, 1, 58),
(34, 1, 60),
(35, 1, 62),
(36, 1, 64),
(37, 1, 65),
(38, 1, 67),
(39, 1, 72),
(40, 1, 74),
(41, 1, 75),
(42, 1, 81),
(43, 1, 83),
(44, 1, 85),
(45, 1, 90),
(46, 1, 91),
(47, 1, 96),
(48, 1, 97),
(49, 1, 98),
(50, 1, 100),
(51, 2, 1),
(52, 2, 2),
(53, 2, 3),
(54, 2, 5),
(55, 2, 6),
(56, 2, 7),
(57, 2, 8),
(58, 2, 9),
(59, 2, 10),
(60, 2, 16),
(61, 2, 17),
(62, 2, 18),
(63, 2, 21),
(64, 2, 23),
(65, 2, 25),
(66, 2, 26),
(67, 2, 27),
(68, 2, 29),
(69, 2, 32),
(70, 2, 33),
(71, 2, 35),
(72, 2, 36),
(73, 2, 38),
(74, 2, 44),
(75, 2, 47),
(76, 2, 48),
(77, 2, 50),
(78, 2, 53),
(79, 2, 54),
(80, 2, 55),
(81, 2, 56),
(82, 2, 57),
(83, 2, 61),
(84, 2, 62),
(85, 2, 63),
(86, 2, 65),
(87, 2, 66),
(88, 2, 69),
(89, 2, 71),
(90, 2, 78),
(91, 2, 79),
(92, 2, 80),
(93, 2, 81),
(94, 2, 82),
(95, 2, 85),
(96, 2, 87),
(97, 2, 89),
(98, 2, 90),
(99, 2, 98),
(100, 2, 100),
(101, 3, 1),
(102, 3, 2),
(103, 3, 3),
(104, 3, 5),
(105, 3, 6),
(106, 3, 8),
(107, 3, 12),
(108, 3, 13),
(109, 3, 17),
(110, 3, 19),
(111, 3, 23),
(112, 3, 24),
(113, 3, 25),
(114, 3, 26),
(115, 3, 31),
(116, 3, 34),
(117, 3, 35),
(118, 3, 37),
(119, 3, 38),
(120, 3, 43),
(121, 3, 45),
(122, 3, 51),
(123, 3, 52),
(124, 3, 54),
(125, 3, 55),
(126, 3, 56),
(127, 3, 57),
(128, 3, 61),
(129, 3, 62),
(130, 3, 63),
(131, 3, 64),
(132, 3, 70),
(133, 3, 72),
(134, 3, 75),
(135, 3, 77),
(136, 3, 78),
(137, 3, 79),
(138, 3, 80),
(139, 3, 81),
(140, 3, 83),
(141, 3, 84),
(142, 3, 86),
(143, 3, 90),
(144, 3, 93),
(145, 3, 95),
(146, 3, 96),
(147, 3, 97),
(148, 3, 98),
(149, 3, 99),
(150, 3, 100);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `title`, `description`, `file_name`, `uploaded_by`, `created_at`, `file_path`) VALUES
(1, 'Surveying Methodology & Mapping', '', 'Chapter 1.pdf', NULL, '2026-06-04 11:00:43', '../uploads/notes/1780570843_Chapter 1.pdf');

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
(7, 'Haha', 'Keep Smile', '2026-06-12 06:30:38', '2026-06-12', '2026-06-12');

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
(7, 5, 'Rayman Pariyar', '85225325', 'svj34', '', 'Approved', 0, '2026-06-09 08:42:24');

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
(5, 6, '2,3,4,9,12,13,14,18,22,24', NULL, 0, '2026-06-09 08:34:44');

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
(3, 'C', '2026-06-11 14:01:36');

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
(30, 3, 24);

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
(3, 'Sudip Poudel', 'sudip123@gmail.com', NULL, '$2y$10$gUwvz1vx2ZKzQC.EGbSKkuiiH5wwQ9RfoHgqyEsfLVbD3yELlordK', 'manager', '2026-06-04 06:43:41'),
(5, 'Rayman Pariyar', 'rayman123@gmail.com', NULL, '$2y$10$rP.i3ENHXz3t9JuYgiV8u.Ii0sLeRMpCBAfZtJ4AIIxRrbxaiZqtG', '', '2026-06-04 13:00:39'),
(6, 'Admin', 'admin123@gmail.com', NULL, '$2y$10$qAUaY1EEaWUe3NH5ig4KOu0F43W2scKZEDxi1sqeLBGIPd4cG.u.e', 'admin', '2026-06-04 15:10:37'),
(7, 'Abishek Chaudary', 'abishek123@gmail.com', NULL, '$2y$10$xx4pSQ0adptAG96H/ozeIuSPIslcDDtj4JFX.kmiALu2agrswEDYm', 'student', '2026-06-06 14:58:17');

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
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `active_theory_exam`
--
ALTER TABLE `active_theory_exam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `exam_sessions`
--
ALTER TABLE `exam_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `mcq_question_sets`
--
ALTER TABLE `mcq_question_sets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mcq_results`
--
ALTER TABLE `mcq_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mcq_set_questions`
--
ALTER TABLE `mcq_set_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payment_verification`
--
ALTER TABLE `payment_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `theory_exam_sessions`
--
ALTER TABLE `theory_exam_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `theory_questions`
--
ALTER TABLE `theory_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `theory_question_sets`
--
ALTER TABLE `theory_question_sets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `theory_results`
--
ALTER TABLE `theory_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `theory_set_questions`
--
ALTER TABLE `theory_set_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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

ALTER TABLE `notes` ADD `chapter_name` VARCHAR(100) DEFAULT 'General' AFTER `title`;
INSERT INTO `chapters` (`id`, `chapter_name`) VALUES (1, 'General / Unassigned');
UPDATE `notes` SET `chapter_id` = 1 WHERE `chapter_id` NOT IN (SELECT `id` FROM `chapters`);
ALTER TABLE `notes`
ADD CONSTRAINT `fk_notes_chapter` 
FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE;
ALTER TABLE `chapters` ADD `image_path` VARCHAR(255) DEFAULT NULL AFTER `chapter_name`;

-- 1. Drop existing constraint if present
ALTER TABLE notes DROP FOREIGN KEY fk_notes_chapter;

-- 2. Clean up any orphaned notes (notes pointing to non-existent chapters)
DELETE FROM notes WHERE chapter_id NOT IN (SELECT id FROM chapters);

-- 3. Add foreign key with ON DELETE CASCADE
ALTER TABLE notes 
ADD CONSTRAINT fk_notes_chapter 
FOREIGN KEY (chapter_id) REFERENCES chapters(id) 
ON DELETE CASCADE;