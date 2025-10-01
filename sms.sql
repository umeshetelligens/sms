-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2019 at 06:40 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `bed` ()  BEGIN
  SELECT room_no FROM hostel_rooms;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `get_att_detail` (IN `mon` INT(11) UNSIGNED, IN `yr` INT(11) UNSIGNED)  NO SQL
BEGIN
           CREATE TEMPORARY TABLE salary(st_id int,componentId varchar(50),componentAmount varchar(50), payable_amount int ,deductable_amount int,f_name varchar(50),m_name varchar(50),l_name varchar(50),presentDayCount int,salaryModified datetime);     
           
 SET @strSearchSQL =concat( "INSERT INTO salary(st_id,componentId,componentAmount,payable_amount,deductable_amount,f_name ,m_name,l_name,presentDayCount,salaryModified)  SELECT  Staff.id,GROUP_CONCAT(SSD_a.salaryComponentId) as componentID,GROUP_CONCAT(SSD_a.componentAmount) as componentAmount,SUM(case when ssc.isDeductable = '0' then SSD_a.componentAmount else 0 end) as payable,SUM(case when ssc.isDeductable = '1' then SSD_a.componentAmount else 0 end) as deduct,staff.firstName,staff.middleName,staff.lastName,SS.presentDayCount presentDayCount,SS.modified salaryModified FROM staffs Staff INNER JOIN staff_salary_declared SSD_a ON SSD_a.staffId=Staff.Id INNER JOIN staff_salary_components ssc on ssc.id = SSD_a.salaryComponentId LEFT JOIN staff_salary SS ON SS.staffId=Staff.id AND SS.salaryComponentId=SSD_a.salaryComponentId AND SS.month = ", mon , " AND SS.year = " , yr , "  WHERE SS.staffId IS NOT NULL OR Staff.isActive='1' GROUP BY Staff.id " ) ; 
          PREPARE stmt FROM @strSearchSQL;
          EXECUTE stmt ;
          DEALLOCATE PREPARE stmt;  
          
    CREATE TEMPORARY TABLE attendance(staff_id int, present int ); 
    
    SET @strSearchSQL1 = concat("INSERT INTO attendance(staff_id,present) SELECT Staff.id, count(attendanceDate) as p FROM staffs Staff left join attendance_staff att_staff on att_staff.staffId = Staff.id and  month(attendanceDate) = ", mon , " AND year(attendanceDate)= " , yr , "  WHERE Staff.isActive='1' GROUP BY Staff.id ");
          PREPARE stmt1 FROM @strSearchSQL1;
          EXECUTE stmt1;
          DEALLOCATE PREPARE stmt1;
          
          CREATE TEMPORARY TABLE advance(staff_id int, advance_am int ); 
    
    SET @strSearchSQL2 = "INSERT INTO advance(staff_id,advance_am) SELECT ss.staffId, SUM(advance_sal.advanceAmount) as advance FROM staff_salary ss left join advance_salary advance_sal on ss.staffId = advance_sal.staffId and ss.month = advance_sal.month and ss.year =advance_sal.year ";
          PREPARE stmt2 FROM @strSearchSQL2;
          EXECUTE stmt2;
          DEALLOCATE PREPARE stmt2;
   
    SELECT salary.*, present,advance_am FROM salary INNER JOIN attendance ON salary.st_id=attendance.staff_id LEFT JOIN advance ON salary.st_id=advance.staff_id GROUP BY salary.st_id ;
  
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertBookData` (IN `almirahId` VARCHAR(11), IN `rackId` VARCHAR(11), IN `Mfn` VARCHAR(50), IN `Isbn` VARCHAR(50), IN `authorName` VARCHAR(50), IN `bookName` VARCHAR(50), IN `classification` VARCHAR(50), IN `lang` VARCHAR(50), IN `classId` INT(11), IN `editionYear` VARCHAR(50), IN `accessionNo` VARCHAR(50), IN `editionNo` VARCHAR(50), IN `publisherName` VARCHAR(50), IN `price` VARCHAR(50), IN `pages` INT(11), IN `subject` VARCHAR(50))  NO SQL
BEGIN
SET @almirah = (SELECT id from book_almirah WHERE name = almirahId);
SET @rack = (select book_almirah_rack.id from book_almirah_rack left join book_almirah on book_almirah.id=book_almirah_rack.almirah_id WHERE book_almirah_rack.name= rackId);

 INSERT INTO book (`almirah_id`,`rack_id`,`mfn`,`isbn`, `author_name`,
				 `book_name`,
				  `classification`,
				 `language_of_book`,
				  `class`, 
				   `edition_year`,
				  `accession_no`, `edition_no`,`publisher_name`,`price`,`no_of_page`,`subject`,`created`,`modified`)
				   values (@almirah,@rack,MFN,ISBN,authorName,bookName,classification,lang,class,editionYear,accessionNo,editionNo,publisherName,price,pages,subject,now(),now());          
		SELECT IDENT_CURRENT ('book') AS Current_Identity;
	      SET @af_row = ROW_COUNT();
		   INSERT INTO book_almirah_rack_mapping (`almirah_id`,`rack_id`)  
		   VALUES(@almirah,@rack);

           
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `insertStaffData` (IN `email` VARCHAR(50), IN `staff_name` VARCHAR(50), IN `firstName` VARCHAR(50), IN `middleName` VARCHAR(50), IN `lastName` VARCHAR(50), IN `gender` VARCHAR(50), IN `ecode` INT(11), IN `staff_type` VARCHAR(50), IN `fatherFirstName` VARCHAR(50), IN `fatherMiddleName` VARCHAR(50), IN `fatherLastName` VARCHAR(50), IN `fatherName` VARCHAR(50), IN `motherFirstName` VARCHAR(50), IN `motherMiddleName` VARCHAR(50), IN `motherLastName` VARCHAR(50), IN `motherName` VARCHAR(50), IN `mobileNumber` VARCHAR(50), IN `DOB` DATE, IN `mStatus` VARCHAR(50), IN `bloodGroup` VARCHAR(50), IN `permanentAddress1` VARCHAR(50), IN `permanentAddress2` VARCHAR(50), IN `DOJ` DATE)  NO SQL
BEGIN
SET @stafft= (SELECT id from od WHERE name = staff_type);              
            
       INSERT INTO staffs (`email`,
				  `name`,
				 `firstName`,
				  `middleName`, 
				   `lastName`,
				  `gender`, `e_code`,`staffTypeId`,`joiningDate`,`created`,`modified`)
				   values (email,staff_name,firstName,middleName,lastName,gender,ecode,@stafft,DOJ,now(),now());
           
		SET @ID=LAST_INSERT_ID();
		
       INSERT INTO staff_personal_details (staffId,fatherFirstName,fatherMiddleName,fatherLastName,fatherName,motherFirstName,motherMiddleName,motherLastName,motherName,gender,mobileNumber,dateOfBirth,maritalStatus,bloodGroup,permanentAddress1,permanentAddress2,created,modified)  
       VALUES(@ID,fatherFirstName,fatherMiddleName,fatherLastName,fatherName,motherFirstName,motherMiddleName,motherLastName,motherName,gender,mobileNumber,DOB,mStatus,bloodGroup,permanentAddress1,permanentAddress2,now(),now()
           );
          INSERT INTO staff_od_map (staffId,odId) 
          VALUES(@ID,@stafft);
          
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertStudentData` (IN `className` VARCHAR(50), IN `sectionId` VARCHAR(50), IN `religionId` VARCHAR(50), IN `categoryId` VARCHAR(50), IN `acYearId` INT(11), IN `email` VARCHAR(50), IN `stu_name` VARCHAR(50), IN `firstName` VARCHAR(50), IN `middleName` VARCHAR(50), IN `lastName` VARCHAR(50), IN `gender` VARCHAR(50), IN `srId` INT(11), IN `fatherFirstName` VARCHAR(50), IN `fatherMiddleName` VARCHAR(50), IN `fatherLastName` VARCHAR(50), IN `fatherName` VARCHAR(50), IN `motherFirstName` VARCHAR(50), IN `motherMiddleName` VARCHAR(50), IN `motherLastName` VARCHAR(50), IN `motherName` VARCHAR(50), IN `mobileNumber` INT(11), IN `dateOfBirth` VARCHAR(50), IN `dateOfJoining` VARCHAR(50), IN `bloodGroup` VARCHAR(50), IN `permanentAddress1` VARCHAR(100), IN `permanentAddress2` VARCHAR(100))  IF EXISTS (SELECT 1 FROM fees WHERE class_id = (SELECT id from classes WHERE name = className) and academicYearId = acYearId)>0 THEN
BEGIN
SET @classname= (SELECT id from classes WHERE name = className);
SET @sectionname= (SELECT id from class_sections WHERE name = sectionId);
 SET @religionname= (SELECT id from religion_master WHERE religion_name = religionId);
                 SET @categoryname= (SELECT id from category_master WHERE category_name = categoryId);               
                   
            
       INSERT INTO students (`classId`,`sectionId`,`religion_id`,`category_id`, `academicYearId`,
				 `email`,
				  `name`,
				 `firstName`,
				  `middleName`, 
				   `lastName`,
				  `gender`, `srId`,`created`,`modified`)
				   values (@classname,@sectionname,@religionname,@categoryname,acYearId,email,stu_name,firstName,middleName,lastName,gender,srId,now(),now());
           
		SET @ID=LAST_INSERT_ID();
		
       INSERT INTO student_details (studentId,fatherFirstName,fatherMiddleName,fatherLastName,fatherName,motherFirstName,motherMiddleName,motherLastName,motherName,mobileNumber,dateOfBirth,dateOfJoining,bloodGroup,permanentAddress1,	permanentAddress2,created,modified)  
       VALUES(@ID,fatherFirstName,fatherMiddleName,fatherLastName,fatherName,motherFirstName,motherMiddleName,motherLastName,motherName,mobileNumber,dateOfBirth,dateOfJoining,bloodGroup,permanentAddress1,permanentAddress2,now(),now()
           );
           
           INSERT INTO student_fee_details (student_id, is_transport, created, modified, tp_apr, tp_may, tp_jun, tp_jul, tp_aug, tp_sep, tp_oct, tp_nov, tp_dec, tp_jan, tp_feb, tp_mar, head1_apr, head2_apr, head3_apr, head4_apr, head5_apr, head6_apr, head7_apr, head8_apr, head9_apr, head10_apr, head11_apr, head12_apr, head13_apr, head14_apr, head15_apr, head1_may, head2_may, head3_may, head4_may, head5_may, head6_may, head7_may, head8_may, head9_may, head10_may, head11_may, head12_may, head13_may, head14_may, head15_may, head1_jun, head2_jun, head3_jun, head4_jun, head5_jun, head6_jun, head7_jun, head8_jun, head9_jun, head10_jun, head11_jun, head12_jun, head13_jun, head14_jun, head15_jun, head1_jul, head2_jul, head3_jul, head4_jul, head5_jul, head6_jul, head7_jul, head8_jul, head9_jul, head10_jul, head11_jul, head12_jul, head13_jul, head14_jul, head15_jul, head1_aug, head2_aug, head3_aug,  head4_aug, head5_aug, head6_aug, head7_aug, head8_aug, head9_aug, head10_aug, head11_aug, head12_aug, head13_aug, head14_aug, head15_aug, head1_sep, head2_sep, head3_sep, head4_sep, head5_sep, head6_sep, head7_sep, head8_sep, head9_sep, head10_sep, head11_sep, head12_sep, head13_sep, head14_sep, head15_sep, head1_oct, head2_oct, head3_oct, head4_oct, head5_oct, head6_oct, head7_oct, head8_oct,  head9_oct, head10_oct, head11_oct, head12_oct, head13_oct, head14_oct, head15_oct, head1_nov, head2_nov, head3_nov, head4_nov, head5_nov, head6_nov, head7_nov, head8_nov, head9_nov, head10_nov, head11_nov, head12_nov, head13_nov, head14_nov, head15_nov, head1_dec, head2_dec, head3_dec, head4_dec, head5_dec, head6_dec, head7_dec, head8_dec, head9_dec, head10_dec, head11_dec, head12_dec, head13_dec, head14_dec, head15_dec, head1_jan, head2_jan, head3_jan, head4_jan, head5_jan, head6_jan, head7_jan, head8_jan, head9_jan, head10_jan, head11_jan, head12_jan, head13_jan, head14_jan, head15_jan, head1_feb, head2_feb, head3_feb, head4_feb, head5_feb, head6_feb, head7_feb, head8_feb,  head9_feb, head10_feb, head11_feb, head12_feb, head13_feb, head14_feb, head15_feb, head1_mar,  head2_mar, head3_mar, head4_mar, head5_mar, head6_mar, head7_mar, head8_mar, head9_mar, head10_mar, head11_mar, head12_mar, head13_mar, head14_mar, head15_mar)
      select @ID, "NO", NOW(), NOW(), 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, head1_apr, head2_apr, head3_apr, head4_apr, head5_apr, head6_apr, head7_apr, head8_apr, head9_apr, head10_apr, head11_apr, head12_apr, head13_apr, head14_apr, head15_apr, head1_may, head2_may, head3_may, head4_may, head5_may, head6_may, head7_may, head8_may, head9_may, head10_may, head11_may, head12_may, head13_may, head14_may, head15_may, head1_jun, head2_jun, head3_jun, head4_jun, head5_jun, head6_jun, head7_jun, head8_jun, head9_jun, head10_jun, head11_jun, head12_jun, head13_jun, head14_jun, head15_jun, head1_jul, head2_jul, head3_jul, head4_jul, head5_jul, head6_jul, head7_jul, head8_jul, head9_jul, head10_jul, head11_jul, head12_jul, head13_jul, head14_jul, head15_jul, head1_aug, head2_aug, head3_aug,  head4_aug, head5_aug, head6_aug, head7_aug, head8_aug, head9_aug, head10_aug, head11_aug, head12_aug, head13_aug, head14_aug, head15_aug, head1_sep, head2_sep, head3_sep, head4_sep, head5_sep, head6_sep, head7_sep, head8_sep, head9_sep, head10_sep, head11_sep, head12_sep, head13_sep, head14_sep, head15_sep, head1_oct, head2_oct, head3_oct, head4_oct, head5_oct, head6_oct, head7_oct, head8_oct,  head9_oct, head10_oct, head11_oct, head12_oct, head13_oct, head14_oct, head15_oct, head1_nov, head2_nov, head3_nov, head4_nov, head5_nov, head6_nov, head7_nov, head8_nov, head9_nov, head10_nov, head11_nov, head12_nov, head13_nov, head14_nov, head15_nov, head1_dec, head2_dec, head3_dec, head4_dec, head5_dec, head6_dec, head7_dec, head8_dec, head9_dec, head10_dec, head11_dec, head12_dec, head13_dec, head14_dec, head15_dec, head1_jan, head2_jan, head3_jan, head4_jan, head5_jan, head6_jan, head7_jan, head8_jan, head9_jan, head10_jan, head11_jan, head12_jan, head13_jan, head14_jan, head15_jan, head1_feb, head2_feb, head3_feb, head4_feb, head5_feb, head6_feb, head7_feb, head8_feb,  head9_feb, head10_feb, head11_feb, head12_feb, head13_feb, head14_feb, head15_feb, head1_mar,  head2_mar, head3_mar, head4_mar, head5_mar, head6_mar, head7_mar, head8_mar, head9_mar, head10_mar, head11_mar, head12_mar, head13_mar, head14_mar, head15_mar from fees  where class_id= @classname and academicYearId =acYearId ;
       
      INSERT INTO library_member (name,registration_id,type,created,modified)
      VALUES(stu_name, @ID,'1',now(),now());
END;
END IF$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `getSomething` () RETURNS VARCHAR(100) CHARSET latin1 BEGIN
  declare return_name varchar(100);
  
  select f2 into return_name from t1 where f1 = 2;
  
  return return_name;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `account_bank_accounts`
--

CREATE TABLE `account_bank_accounts` (
  `id` int(11) UNSIGNED NOT NULL,
  `bankAccountNumber` varchar(255) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT '',
  `bankAddress` varchar(255) NOT NULL DEFAULT '',
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_bank_accounts`
--

INSERT INTO `account_bank_accounts` (`id`, `bankAccountNumber`, `name`, `bankAddress`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, '12345678909876543', 'SBI', 'New Delhi\nAkshardham', 1, '1', '2018-07-12 14:37:56', '2018-07-12 14:37:56'),
(2, '67890123456', 'CBI', 'New Delhi\nAshok nagar', 1, '1', '2018-07-12 14:38:11', '2018-07-12 14:38:11'),
(3, '767868', 'test', 'dfhgjd', 1, '0', '2018-07-27 10:55:34', '2018-08-21 17:26:06'),
(4, '63242873', 'sdfgsdfsd', 'vxgs', 1, '1', '2018-07-27 11:13:03', '2018-07-27 11:13:03'),
(5, '67890123456', 'SBI', '', 1, '1', '2018-07-27 11:13:21', '2018-07-27 11:13:21'),
(6, '67100257870', 'SBI peeragarhi', 'Peeragarhi Branch', 1, '0', '2018-08-21 17:31:08', '2018-08-21 17:31:34'),
(7, '7878', 'hj', '787', 1, '1', '2018-08-21 17:31:59', '2018-08-21 17:31:59'),
(8, '87978', 'jhkui', '78987', 1, '1', '2018-08-21 17:32:03', '2018-08-21 17:32:03'),
(9, '7687', 'fgjkkl', '78', 1, '1', '2018-08-21 17:32:06', '2018-08-21 17:32:06'),
(10, '87', 'ghyg', '78', 1, '1', '2018-08-21 17:32:10', '2018-08-21 17:32:10'),
(11, '54545', 'testing', '', 1, '1', '2018-08-21 17:32:22', '2018-08-21 17:32:22'),
(12, '32423', 'sdss', '', 1, '1', '2018-09-14 13:25:45', '2018-09-14 13:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `account_class`
--

CREATE TABLE `account_class` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `useInBalanceSheet` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `flow` tinyint(2) UNSIGNED DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_class`
--

INSERT INTO `account_class` (`id`, `name`, `useInBalanceSheet`, `flow`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 'Cash Accounts', 1, 1, '1', 1, '2018-07-07 16:59:04', '2018-07-07 16:59:04'),
(2, 'Test', 0, 12, '0', 1, '2018-07-26 14:29:28', '2018-07-26 17:32:10'),
(3, 'Test', 0, 1, '1', 1, '2018-07-27 12:10:25', '2018-07-27 12:10:25'),
(4, 'Test the class', 1, 8, '1', 1, '2018-08-21 13:12:27', '2018-08-21 13:12:39'),
(5, 'Test the class', 0, 8, '0', 1, '2018-08-21 13:13:00', '2018-08-21 13:13:00'),
(6, 'Test the class', 1, 8, '1', 1, '2018-08-21 13:13:13', '2018-08-21 13:13:13'),
(7, 'ki', 1, 4, '1', 1, '2018-08-21 13:14:15', '2018-08-21 13:15:12'),
(8, 'uyt', 1, 7, '1', 1, '2018-08-21 13:15:01', '2018-08-21 13:15:20'),
(9, 'hng', 0, 9, '0', 1, '2018-08-21 13:21:40', '2018-08-21 13:21:40'),
(10, 'jklijk', 0, 9, '0', 1, '2018-08-21 13:21:44', '2018-08-21 13:21:44'),
(11, 'kjkll', 0, 0, '0', 1, '2018-08-21 13:21:48', '2018-08-21 13:21:48'),
(12, 'jkjjk', 0, 7, '0', 1, '2018-08-21 13:21:51', '2018-08-21 13:21:51');

-- --------------------------------------------------------

--
-- Table structure for table `account_groups`
--

CREATE TABLE `account_groups` (
  `id` int(11) UNSIGNED NOT NULL,
  `accountClassId` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `name` varchar(255) DEFAULT NULL,
  `parentGroupId` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `flow` tinyint(2) UNSIGNED DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_groups`
--

INSERT INTO `account_groups` (`id`, `accountClassId`, `name`, `parentGroupId`, `flow`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 'Current Assest', 0, 1, '1', 1, '2016-09-06 01:50:59', '2016-09-06 01:50:59'),
(2, 3, 'Direct Income', 0, 1, '1', 1, '2016-09-06 01:59:54', '2016-09-06 01:59:54'),
(3, 3, 'In-Direct Income', 0, 2, '1', 1, '2016-09-06 02:00:10', '2016-09-06 02:00:10'),
(4, 4, 'Direct Expenses', 0, 2, '1', 1, '2016-09-06 02:00:38', '2016-09-06 02:00:38'),
(5, 4, 'Indirect Expense', 0, 4, '1', 1, '2016-09-06 02:00:47', '2016-09-06 02:00:47'),
(6, 1, 'Curret', 2, 7, '1', 1, '2016-09-18 18:26:52', '2018-08-21 13:25:58'),
(7, 2, 'Salary & Bonus Payable', 6, 12, '1', 1, '2016-09-18 19:35:25', '2016-09-18 19:35:25'),
(8, 3, 'Account', 2, 1, '1', 1, '2018-06-14 15:11:42', '2018-06-14 15:11:42'),
(9, 1, 'Abcv', 2, 1, '1', 1, '2018-06-14 16:17:51', '2018-06-14 16:17:51'),
(10, 1, 'Test1', 2, 5, '1', 1, '2018-07-26 16:32:24', '2018-07-26 16:32:24'),
(11, 1, 'AAAAAAA', 1, 12, '0', 1, '2018-07-26 17:05:57', '2018-07-26 17:05:57'),
(12, 1, 'Testing', 1, 43, '0', 1, '2018-07-27 11:47:52', '2018-07-27 12:08:45'),
(13, 1, 'Test', 1, 43, '0', 1, '2018-07-27 11:47:52', '2018-07-27 12:08:45'),
(14, 3, 'This', 1, 2, '0', 1, '2018-08-21 13:21:25', '2018-08-21 13:21:25');

-- --------------------------------------------------------

--
-- Table structure for table `account_name`
--

CREATE TABLE `account_name` (
  `id` int(11) UNSIGNED NOT NULL,
  `accountGroupId` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `ledgerName` varchar(255) NOT NULL DEFAULT '',
  `flow` tinyint(2) UNSIGNED DEFAULT '0',
  `accountType` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `systemAccount` enum('0','1') NOT NULL DEFAULT '1',
  `feesRelatedAccount` enum('0','1') NOT NULL DEFAULT '0',
  `hrRelatedAccount` enum('0','1') NOT NULL DEFAULT '0',
  `cashBankRelatedAccount` enum('0','1') NOT NULL DEFAULT '0',
  `isActive` enum('0','1') DEFAULT '1',
  `createdBy` int(11) UNSIGNED DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_name`
--

INSERT INTO `account_name` (`id`, `accountGroupId`, `ledgerName`, `flow`, `accountType`, `systemAccount`, `feesRelatedAccount`, `hrRelatedAccount`, `cashBankRelatedAccount`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 'Cash', 1, 2, '0', '1', '1', '0', '1', 1, '2016-09-06 01:51:14', '2018-07-27 10:41:42'),
(2, 1, 'Bank', 2, 3, '0', '0', '0', '0', '1', 1, '2016-09-06 01:51:22', '2016-09-06 02:20:37'),
(3, 3, 'Fee Fine', 2, 1, '0', '0', '0', '0', '1', 1, '2016-09-06 02:01:10', '2016-09-06 02:21:19'),
(4, 2, 'direct income', 78, 3, '0', '1', '0', '0', '1', 1, '2016-09-08 17:06:24', '2018-09-14 13:04:48'),
(5, 2, 'Transport Fees', 2, 3, '0', '1', '0', '0', '1', 1, '2016-09-08 17:07:02', '2016-09-08 17:07:02'),
(6, 2, 'AMC', 3, 3, '0', '1', '0', '0', '1', 1, '2016-09-08 17:07:17', '2016-09-08 17:07:17'),
(7, 2, 'Form Fees', 4, 3, '0', '1', '0', '0', '1', 1, '2016-09-08 17:07:32', '2016-09-08 17:07:32'),
(8, 5, 'Dogs Care', 10, 3, '0', '0', '0', '0', '1', 1, '2016-09-10 10:55:16', '2016-09-10 10:55:16'),
(9, 6, 'Salary Payable', 12, 2, '0', '0', '0', '0', '1', 1, '2016-09-10 10:57:09', '2016-09-18 18:32:56'),
(10, 5, 'Salary', 12, 3, '0', '0', '0', '0', '1', 1, '2016-09-18 18:33:24', '2016-09-18 18:33:24'),
(11, 6, 'Provident Fund Staff(PPF)', 1, 3, '0', '0', '0', '0', '0', 1, '2016-09-18 18:56:18', '2018-07-27 10:36:12'),
(12, 2, 'Fine', 1, 3, '0', '0', '0', '0', '1', 1, '2016-09-24 11:24:17', '2016-09-24 11:24:17'),
(13, 3, 'Fine', 1, 3, '0', '0', '0', '0', '1', 1, '2016-09-24 11:24:17', '2016-09-24 11:24:17'),
(14, 8, 'Abc', 1, 3, '0', '1', '1', '0', '1', 1, '2018-06-14 15:16:43', '2018-06-14 15:16:43'),
(15, 2, 'Abc', 1, 2, '0', '1', '1', '0', '1', 1, '2018-07-27 10:14:04', '2018-07-27 10:14:04'),
(16, 3, 'Abc', 1, 2, '0', '1', '1', '0', '1', 1, '2018-07-27 10:15:15', '2018-07-27 10:15:15'),
(17, 2, 'Testing', 255, 2, '0', '0', '0', '0', '0', 1, '2018-07-27 11:47:19', '2018-07-27 11:47:19'),
(18, 3, 'gfhfgfd', 234, 2, '0', '0', '0', '0', '1', 1, '2018-07-27 12:23:29', '2018-08-21 14:23:40'),
(19, 1, 'Test', 8, 2, '0', '1', '1', '0', '1', 1, '2018-07-27 12:55:01', '2018-07-27 12:55:01'),
(20, 8, 'Abc', 1, 2, '0', '1', '1', '0', '1', 1, '2018-07-27 17:32:57', '2018-07-27 17:32:57'),
(21, 2, 'hgth', 1, 1, '0', '1', '1', '0', '1', 1, '2018-08-04 15:05:38', '2018-08-04 15:05:38'),
(22, 2, 'direct income', 2, 2, '0', '1', '1', '0', '1', 1, '2018-09-14 12:54:26', '2018-09-14 12:54:26'),
(23, 2, 'expense', 255, 2, '0', '0', '0', '0', '0', 1, '2018-09-14 13:08:39', '2018-09-14 13:08:39');

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`id`, `name`, `isActive`, `flow`, `createdBy`, `created`, `modified`) VALUES
(1, 'Student', '1', 1, 1, NULL, NULL),
(2, 'Staff', '1', NULL, 1, NULL, NULL),
(3, 'Other', '1', 2, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `account_vouchers`
--

CREATE TABLE `account_vouchers` (
  `voucherId` int(11) UNSIGNED NOT NULL,
  `voucherNo` varchar(20) DEFAULT NULL,
  `voucherDate` date DEFAULT NULL,
  `paymentModeId` tinyint(2) UNSIGNED DEFAULT NULL,
  `entryIdentity` text,
  `accountNameId` int(11) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00',
  `flowType` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `transactionMemo` text,
  `bankAccountId` int(11) UNSIGNED DEFAULT NULL,
  `chequeNo` varchar(15) DEFAULT NULL,
  `chequeDated` date DEFAULT NULL,
  `draftNo` varchar(20) DEFAULT NULL,
  `draftDated` date NOT NULL DEFAULT '0000-00-00',
  `draftPayableAt` varchar(255) DEFAULT NULL,
  `voucherType` enum('Receipt','Payment','Journal','Transfer','Contra') DEFAULT NULL,
  `feeReceiptNo` varchar(20) DEFAULT NULL,
  `paymentMonth` tinyint(2) UNSIGNED DEFAULT NULL,
  `paymentYear` smallint(4) UNSIGNED DEFAULT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `transportStudentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentFeeMapId` int(11) UNSIGNED DEFAULT NULL,
  `paymentStatus` tinyint(2) UNSIGNED DEFAULT '1',
  `transportStudentFeeMapId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `confirmAccounts` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `dateConfirmationAccounts` date NOT NULL DEFAULT '0000-00-00',
  `reprchasePartyName` varchar(255) DEFAULT NULL,
  `repurchaseCertificateNo` varchar(255) DEFAULT NULL,
  `repurchaseProposalNo` varchar(255) DEFAULT NULL,
  `createdBy` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_vouchers`
--

INSERT INTO `account_vouchers` (`voucherId`, `voucherNo`, `voucherDate`, `paymentModeId`, `entryIdentity`, `accountNameId`, `amount`, `flowType`, `transactionMemo`, `bankAccountId`, `chequeNo`, `chequeDated`, `draftNo`, `draftDated`, `draftPayableAt`, `voucherType`, `feeReceiptNo`, `paymentMonth`, `paymentYear`, `studentFeeId`, `transportStudentFeeId`, `studentFeeMapId`, `paymentStatus`, `transportStudentFeeMapId`, `studentId`, `classId`, `sectionId`, `staffId`, `confirmAccounts`, `dateConfirmationAccounts`, `reprchasePartyName`, `repurchaseCertificateNo`, `repurchaseProposalNo`, `createdBy`, `created`, `modified`) VALUES
(1, '', '2018-07-23', 1, 'inflow5b55979377ec1', 5, '1500.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:16:07'),
(2, '', '2018-07-23', 1, 'inflow5b55979377ec1', 2, '1500.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:16:07'),
(3, 'LOCAL1', '2018-07-27', 2, 'inflow5b5acd5401906', 3, '1000.00', 1, '', 1, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 13:14:20', '2018-07-27 13:14:20'),
(4, 'LOCAL1', '2018-07-27', 1, 'inflow5b5acd5401906', 2, '1000.00', 2, '', 0, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 13:14:20', '2018-07-27 13:14:20'),
(5, 'LOCAL2', '2018-07-27', 1, 'inflow5b5acea57f178', 2, '33534.00', 1, 'rdfsgsdf', 0, '476327', '2018-07-24', NULL, '0000-00-00', '4353', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 13:19:57', '2018-07-27 13:19:57'),
(6, 'LOCAL2', '2018-07-27', 2, 'inflow5b5acea57f178', 3, '33534.00', 2, 'rdfsgsdf', 1, '476327', '2018-07-24', NULL, '0000-00-00', '4353', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 13:19:57', '2018-07-27 13:19:57'),
(7, 'LOCAL3', '2018-07-27', 2, 'inflow5b5ae2cf4b65b', 3, '0.00', 1, '', 1, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:45:59', '2018-07-27 14:45:59'),
(8, 'LOCAL3', '2018-07-27', 1, 'inflow5b5ae2cf4b65b', 2, '0.00', 2, '', 0, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:45:59', '2018-07-27 14:45:59'),
(9, 'LOCAL4', '2018-07-27', 2, 'inflow5b5ae4b0ab484', 3, '99999999.99', 1, '', 1, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:54:00', '2018-07-27 14:54:00'),
(10, 'LOCAL4', '2018-07-27', 1, 'inflow5b5ae4b0ab484', 2, '99999999.99', 2, '', 0, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:54:00', '2018-07-27 14:54:00'),
(11, 'LOCAL5', '2018-07-27', 1, 'inflow5b5ae5cbc9bd9', 2, '0.00', 1, 'gdsgdsgds', 0, 'hgdsfgkljsdfgld', '2018-07-27', NULL, '0000-00-00', 'dkfgj;kdlfg;sdagksal;a\\\'serowpewpefsda', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:58:43', '2018-08-19 08:28:55'),
(12, 'LOCAL5', '2018-07-27', 2, 'inflow5b5ae5cbc9bd9', 3, '0.00', 2, 'gdsgdsgds', 1, 'hgdsfgkljsdfgld', '2018-07-27', NULL, '0000-00-00', 'dkfgj;kdlfg;sdagksal;a\\\'serowpewpefsda', 'Contra', NULL, 7, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-27 14:58:43', '2018-08-19 08:28:55'),
(13, '', '2018-08-02', 1, 'inflow5b62b359afe65', 5, '1500.00', 2, 'asdfs', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, NULL, 2, NULL, 1, 2, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:01:37', '2018-08-02 13:01:37'),
(14, '', '2018-08-02', 1, 'inflow5b62b359afe65', 2, '1500.00', 1, 'asdfs', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, NULL, 2, NULL, 1, 2, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:01:37', '2018-08-02 13:01:37'),
(15, '', '2018-08-02', 1, 'inflow5b62b40581993', 4, '15000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '183-3-12', 8, 2018, 12, NULL, 13, 1, NULL, 4, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:04:29', '2018-08-02 13:04:29'),
(16, '', '2018-08-02', 1, 'inflow5b62b40581993', 2, '15000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '183-3-12', 8, 2018, 12, NULL, 13, 1, NULL, 4, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:04:29', '2018-08-02 13:04:29'),
(17, '', '2018-08-02', 1, 'inflow5b62b50e46fae', 4, '15000.00', 2, 'fdghd', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '313-1-13', 8, 2018, 13, NULL, 14, 1, NULL, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:08:54', '2018-08-02 13:08:54'),
(18, '', '2018-08-02', 1, 'inflow5b62b50e46fae', 2, '15000.00', 1, 'fdghd', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '313-1-13', 8, 2018, 13, NULL, 14, 1, NULL, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-02 13:08:54', '2018-08-02 13:08:54'),
(19, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 10, '100.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 1, 1, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:42:20'),
(20, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 2, '100.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 1, 1, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:42:20'),
(21, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 3, '589.00', 1, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 3, 3, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:12:14'),
(22, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 2, '589.00', 2, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 3, 3, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:12:14'),
(23, 'LOCAL8', '2018-08-09', 1, 'inflow5b655ccdcf693', 3, '423432.00', 1, 'Test', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 12, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:29:09', '2018-08-04 13:29:09'),
(24, 'LOCAL8', '2018-08-09', 1, 'inflow5b655ccdcf693', 2, '423432.00', 2, 'Test', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 12, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:29:09', '2018-08-04 13:29:09'),
(25, '', '2018-08-10', 1, 'inflow5b6d7b940ead2', 4, '15000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, 14, NULL, 15, 1, NULL, 11, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-10 17:18:36', '2018-08-10 17:18:36'),
(26, '', '2018-08-10', 1, 'inflow5b6d7b940ead2', 2, '15000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, 14, NULL, 15, 1, NULL, 11, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-10 17:18:36', '2018-08-10 17:18:36'),
(27, '', '2018-08-10', 1, 'inflow5b6d7f9419905', 5, '1600.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, NULL, 3, NULL, 1, 3, 11, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-10 17:35:40', '2018-08-10 17:35:40'),
(28, '', '2018-08-10', 1, 'inflow5b6d7f9419905', 2, '1600.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '123', 8, 2018, NULL, 3, NULL, 1, 3, 11, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-10 17:35:40', '2018-08-10 17:35:40'),
(29, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 5, '5.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-12-03 11:49:53'),
(30, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 2, '5.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-12-03 11:49:53'),
(31, '', '2018-08-20', 1, 'inflow5b7a875462e76', 4, '13050.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '658-2-16', 8, 2018, 16, NULL, 17, 1, NULL, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-20 14:48:12', '2018-08-24 10:54:23'),
(32, '', '2018-08-20', 1, 'inflow5b7a875462e76', 2, '13050.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '658-2-16', 8, 2018, 16, NULL, 17, 1, NULL, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-20 14:48:12', '2018-08-24 10:54:23'),
(33, 'LOCAL9', '2018-08-21', 1, 'inflow5b7bef9389336', 8, '4546.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 4, 4, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 16:25:15', '2018-09-11 09:59:52'),
(34, 'LOCAL9', '2018-08-21', 1, 'inflow5b7bef9389336', 2, '4546.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 4, 4, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 16:25:15', '2018-09-11 09:59:52'),
(35, 'LOCAL10', '2018-08-21', 1, 'inflow5b7bf83569e32', 8, '1250.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 25, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 17:02:05', '2018-08-21 17:02:05'),
(36, 'LOCAL10', '2018-08-21', 1, 'inflow5b7bf83569e32', 2, '1250.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 25, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 17:02:05', '2018-08-21 17:02:05'),
(37, '', '2018-10-13', 1, 'inflow5bc1affb059e5', 4, '9000.00', 2, '13-10-testing', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '195-9-18', 10, 2018, 18, NULL, 19, 1, NULL, 13, 1, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-13 14:12:35', '2018-10-13 14:37:45'),
(38, '', '2018-10-13', 1, 'inflow5bc1affb059e5', 2, '9000.00', 1, '13-10-testing', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '195-9-18', 10, 2018, 18, NULL, 19, 1, NULL, 13, 1, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-13 14:12:35', '2018-10-13 14:37:45'),
(39, 'LOCAL11', '2018-10-22', 2, 'inflow5bcd370fdcb83', 3, '1111.00', 1, '', 2, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 10, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-22 08:03:51', '2018-10-22 08:03:51'),
(40, 'LOCAL11', '2018-10-22', 1, 'inflow5bcd370fdcb83', 2, '1111.00', 2, '', 0, '', NULL, NULL, '0000-00-00', '', 'Contra', NULL, 10, 2018, NULL, NULL, NULL, 1, NULL, NULL, 0, 0, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-22 08:03:51', '2018-10-22 08:03:51'),
(41, '', '2018-10-25', 1, 'inflow5bd15dfc04208', 4, '15710.00', 2, '10000', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '328-7-20', 10, 2018, 20, NULL, 23, 1, NULL, 1, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-25 11:39:00', '2018-10-25 11:39:00'),
(42, '', '2018-10-25', 1, 'inflow5bd15dfc04208', 2, '15710.00', 1, '10000', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '328-7-20', 10, 2018, 20, NULL, 23, 1, NULL, 1, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-25 11:39:00', '2018-10-25 11:39:00'),
(43, '', '2018-11-02', 1, 'inflow5bdc41b37e3da', 4, '15790.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '027-5-27', 11, 2018, 27, NULL, 30, 1, NULL, 10, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-02 17:53:15', '2018-11-02 17:53:15'),
(44, '', '2018-11-02', 1, 'inflow5bdc41b37e3da', 2, '15790.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '027-5-27', 11, 2018, 27, NULL, 30, 1, NULL, 10, 3, 3, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-02 17:53:15', '2018-11-02 17:53:15'),
(45, '', '2018-11-03', 1, 'inflow5bdd72d0942c6', 4, '6000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '027-7-33', 11, 2018, 33, NULL, 36, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:35:04', '2018-11-03 15:35:04'),
(46, '', '2018-11-03', 1, 'inflow5bdd72d0942c6', 2, '6000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '027-7-33', 11, 2018, 33, NULL, 36, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:35:04', '2018-11-03 15:35:04'),
(47, '', '2018-11-03', 1, 'inflow5bdd735900b31', 4, '5000.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '024-7-34', 11, 2018, 34, NULL, 37, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:37:21', '2018-11-03 15:39:22'),
(48, '', '2018-11-03', 1, 'inflow5bdd735900b31', 2, '5000.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '024-7-34', 11, 2018, 34, NULL, 37, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:37:21', '2018-11-03 15:39:22'),
(49, '', '2018-11-26', 1, 'inflow5bfbdc1011ac7', 4, '12000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '318-9-35', 11, 2018, 35, NULL, 39, 1, NULL, 20, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:12:08', '2018-11-26 17:12:08'),
(50, '', '2018-11-26', 1, 'inflow5bfbdc1011ac7', 2, '12000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '318-9-35', 11, 2018, 35, NULL, 39, 1, NULL, 20, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:12:08', '2018-11-26 17:12:08'),
(51, '', '2018-11-26', 1, 'inflow5bfbddaccdedf', 4, '11000.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '252-5-38', 11, 2018, 38, NULL, 42, 1, NULL, 24, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:19:00', '2018-11-28 08:03:54'),
(52, '', '2018-11-26', 1, 'inflow5bfbddaccdedf', 2, '11000.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '252-5-38', 11, 2018, 38, NULL, 42, 1, NULL, 24, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:19:00', '2018-11-28 08:03:54'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '50.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-12-03 10:39:51'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '50.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-12-03 10:39:51'),
(55, '', '2018-12-03', 1, 'inflow5c04dda7346ad', 4, '12000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '159-6-41', 12, 2018, 41, NULL, 49, 1, NULL, 28, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-12-03 13:09:19', '2018-12-03 13:09:19'),
(56, '', '2018-12-03', 1, 'inflow5c04dda7346ad', 2, '12000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '159-6-41', 12, 2018, 41, NULL, 49, 1, NULL, 28, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-12-03 13:09:19', '2018-12-03 13:09:19');

-- --------------------------------------------------------

--
-- Table structure for table `account_vouchers_history`
--

CREATE TABLE `account_vouchers_history` (
  `voucherId` int(11) UNSIGNED NOT NULL,
  `voucherNo` varchar(20) DEFAULT NULL,
  `voucherDate` date DEFAULT NULL,
  `paymentModeId` tinyint(2) UNSIGNED DEFAULT NULL,
  `entryIdentity` text,
  `accountNameId` int(11) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) UNSIGNED NOT NULL DEFAULT '0.00',
  `flowType` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `transactionMemo` text,
  `bankAccountId` int(11) UNSIGNED DEFAULT NULL,
  `chequeNo` varchar(15) DEFAULT NULL,
  `chequeDated` date DEFAULT NULL,
  `draftNo` varchar(20) DEFAULT NULL,
  `draftDated` date NOT NULL DEFAULT '0000-00-00',
  `draftPayableAt` varchar(255) DEFAULT NULL,
  `voucherType` enum('Receipt','Payment','Journal','Transfer','Contra') DEFAULT NULL,
  `feeReceiptNo` varchar(20) DEFAULT NULL,
  `paymentMonth` tinyint(2) UNSIGNED DEFAULT NULL,
  `paymentYear` smallint(4) UNSIGNED DEFAULT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `transportStudentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentFeeMapId` int(11) UNSIGNED DEFAULT NULL,
  `paymentStatus` tinyint(2) UNSIGNED DEFAULT '1',
  `transportStudentFeeMapId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `confirmAccounts` tinyint(2) UNSIGNED NOT NULL DEFAULT '0',
  `dateConfirmationAccounts` date NOT NULL DEFAULT '0000-00-00',
  `reprchasePartyName` varchar(255) DEFAULT NULL,
  `repurchaseCertificateNo` varchar(255) DEFAULT NULL,
  `repurchaseProposalNo` varchar(255) DEFAULT NULL,
  `createdBy` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_vouchers_history`
--

INSERT INTO `account_vouchers_history` (`voucherId`, `voucherNo`, `voucherDate`, `paymentModeId`, `entryIdentity`, `accountNameId`, `amount`, `flowType`, `transactionMemo`, `bankAccountId`, `chequeNo`, `chequeDated`, `draftNo`, `draftDated`, `draftPayableAt`, `voucherType`, `feeReceiptNo`, `paymentMonth`, `paymentYear`, `studentFeeId`, `transportStudentFeeId`, `studentFeeMapId`, `paymentStatus`, `transportStudentFeeMapId`, `studentId`, `classId`, `sectionId`, `staffId`, `confirmAccounts`, `dateConfirmationAccounts`, `reprchasePartyName`, `repurchaseCertificateNo`, `repurchaseProposalNo`, `createdBy`, `created`, `modified`) VALUES
(19, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 3, '100.00', 2, 'asdsad', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-04 13:14:55'),
(20, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 2, '100.00', 1, 'asdsad', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-04 13:14:55'),
(19, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 3, '100.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:41:29'),
(20, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 2, '100.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:41:29'),
(19, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 3, '100.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:41:41'),
(20, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 2, '100.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 2, 1, 1, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:41:41'),
(19, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 10, '100.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 1, 1, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:42:07'),
(20, 'LOCAL6', '2018-08-04', 1, 'inflow5b65597793d48', 2, '100.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 1, 1, 14, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:14:55', '2018-08-21 16:42:07'),
(21, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 3, '589.00', 1, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 1, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-04 13:16:23'),
(22, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 2, '589.00', 2, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 1, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-04 13:16:23'),
(21, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 3, '589.00', 1, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:09:22'),
(22, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 2, '589.00', 2, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 0, 0, 0, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:09:22'),
(21, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 3, '589.00', 1, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 8, 3, 3, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:12:03'),
(22, 'LOCAL7', '2018-08-04', 1, 'inflow5b6559cf7b5bc', 2, '589.00', 2, 'dfgd', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Payment', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 8, 3, 3, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-04 13:16:23', '2018-08-21 17:12:03'),
(31, '', '2018-08-20', 1, 'inflow5b7a875462e76', 4, '15050.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '658-2-16', 8, 2018, 16, NULL, 17, 1, NULL, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-20 14:48:12', '2018-08-20 14:48:12'),
(32, '', '2018-08-20', 1, 'inflow5b7a875462e76', 2, '15050.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '658-2-16', 8, 2018, 16, NULL, 17, 1, NULL, 2, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-20 14:48:12', '2018-08-20 14:48:12'),
(33, 'LOCAL9', '2018-08-21', 1, 'inflow5b7bef9389336', 8, '4546.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 12, 4, 4, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 16:25:15', '2018-08-21 16:25:15'),
(34, 'LOCAL9', '2018-08-21', 1, 'inflow5b7bef9389336', 2, '4546.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', NULL, 8, 2018, NULL, NULL, NULL, 1, NULL, 12, 4, 4, 0, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-21 16:25:15', '2018-08-21 16:25:15'),
(37, '', '2018-10-13', 1, 'inflow5bc1affb059e5', 4, '15590.00', 2, '13-10-testing', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '195-9-18', 10, 2018, 18, NULL, 19, 1, NULL, 13, 1, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-13 14:12:35', '2018-10-13 14:12:35'),
(38, '', '2018-10-13', 1, 'inflow5bc1affb059e5', 2, '15590.00', 1, '13-10-testing', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '195-9-18', 10, 2018, 18, NULL, 19, 1, NULL, 13, 1, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-10-13 14:12:35', '2018-10-13 14:12:35'),
(47, '', '2018-11-03', 1, 'inflow5bdd735900b31', 4, '6000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '024-7-34', 11, 2018, 34, NULL, 37, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:37:21', '2018-11-03 15:37:21'),
(48, '', '2018-11-03', 1, 'inflow5bdd735900b31', 2, '6000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '024-7-34', 11, 2018, 34, NULL, 37, 1, NULL, 22, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-03 15:37:21', '2018-11-03 15:37:21'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '11000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-26 17:56:54'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '11000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-26 17:56:54'),
(51, '', '2018-11-26', 1, 'inflow5bfbddaccdedf', 4, '12000.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '252-5-38', 11, 2018, 38, NULL, 42, 1, NULL, 24, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:19:00', '2018-11-26 17:19:00'),
(52, '', '2018-11-26', 1, 'inflow5bfbddaccdedf', 2, '12000.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '252-5-38', 11, 2018, 38, NULL, 42, 1, NULL, 24, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:19:00', '2018-11-26 17:19:00'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '11000.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-27 15:22:22'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '11000.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-27 15:22:22'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '1000.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 08:11:08'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '1000.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 08:11:08'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '1000.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 08:11:34'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '1000.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 08:11:34'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '1000.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 10:42:37'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '1000.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 10:42:37'),
(29, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 5, '100.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-08-11 12:41:46'),
(30, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 2, '100.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-08-11 12:41:46'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '500.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 11:00:42'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '500.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-28 11:00:42'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '100.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-30 15:40:35'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '100.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-30 15:40:35'),
(1, '', '2018-07-23', 1, 'inflow5b55979377ec1', 5, '1500.00', 2, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-07-23 14:23:39'),
(2, '', '2018-07-23', 1, 'inflow5b55979377ec1', 2, '1500.00', 1, '', NULL, NULL, NULL, NULL, '0000-00-00', NULL, 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-07-23 14:23:39'),
(1, '', '2018-07-23', 1, 'inflow5b55979377ec1', 5, '1400.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:13:20'),
(2, '', '2018-07-23', 1, 'inflow5b55979377ec1', 2, '1400.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:13:20'),
(1, '', '2018-07-23', 1, 'inflow5b55979377ec1', 5, '1400.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:15:59'),
(2, '', '2018-07-23', 1, 'inflow5b55979377ec1', 2, '1400.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '954-7-1', 7, 2018, NULL, 1, NULL, 1, 1, 3, 2, 2, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-07-23 14:23:39', '2018-12-03 05:15:59'),
(53, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 4, '50.00', 2, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-30 15:41:49'),
(54, '', '2018-11-26', 1, 'inflow5bfbe68ea91e1', 2, '50.00', 1, 'recieved', 0, '', '0000-00-00', NULL, '0000-00-00', NULL, 'Receipt', '803-4-40', 11, 2018, 40, NULL, 45, 1, NULL, 27, 4, 4, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-11-26 17:56:54', '2018-11-30 15:41:49'),
(29, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 5, '100.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-11-29 10:48:04'),
(30, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 2, '100.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-11-29 10:48:04'),
(29, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 5, '5.00', 2, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-12-03 11:49:47'),
(30, '', '2018-08-11', 1, 'inflow5b6e8c322e907', 2, '5.00', 1, '', 0, '', '0000-00-00', NULL, '0000-00-00', '', 'Receipt', '773-7-4', 8, 2018, NULL, 4, NULL, 1, 4, 9, 1, 1, NULL, 0, '0000-00-00', NULL, NULL, NULL, 1, '2018-08-11 12:41:46', '2018-12-03 11:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `acedemic_years`
--

CREATE TABLE `acedemic_years` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `startDate` datetime DEFAULT NULL,
  `endDate` datetime DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `acedemic_years`
--

INSERT INTO `acedemic_years` (`id`, `name`, `startDate`, `endDate`, `isActive`, `created`, `modified`) VALUES
(1, '2018_2019', '2018-04-01 00:00:00', '2019-03-31 23:59:59', '1', '2018-07-10 17:29:18', '2018-07-10 17:29:18'),
(2, '2019_2020', '2019-04-01 00:00:00', '2020-03-31 23:59:59', '1', '2018-07-10 17:30:05', '2018-07-10 17:34:04'),
(3, '2020-2021', '2020-04-01 00:00:00', '2021-02-10 23:59:59', '1', '2018-08-14 11:44:55', '2018-10-22 13:08:29'),
(4, '2022-2023', '2022-04-01 00:00:00', '2023-03-31 23:59:59', '1', '2018-10-22 13:09:08', '2018-10-22 13:09:08'),
(5, '2023-2024', '2023-04-01 00:00:00', '2024-03-31 23:59:59', '1', '2018-12-03 10:45:05', '2018-12-03 10:45:05');

-- --------------------------------------------------------

--
-- Table structure for table `advance_salary`
--

CREATE TABLE `advance_salary` (
  `id` int(11) NOT NULL,
  `staffId` tinyint(2) NOT NULL,
  `declaredAmount` float(9,2) NOT NULL,
  `advanceAmount` float(9,2) NOT NULL,
  `month` tinyint(2) NOT NULL,
  `year` smallint(4) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `advance_salary`
--

INSERT INTO `advance_salary` (`id`, `staffId`, `declaredAmount`, `advanceAmount`, `month`, `year`, `created`, `modified`) VALUES
(1, 21, 2000.00, 500.00, 2, 2019, '2019-02-17 23:00:28', '0000-00-00 00:00:00'),
(2, 21, 2000.00, 500.00, 2, 2019, '2019-02-22 23:03:58', '0000-00-00 00:00:00'),
(3, 21, 2000.00, 200.00, 4, 2019, '2019-02-22 02:19:28', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `classId` smallint(5) UNSIGNED DEFAULT NULL,
  `sectionId` smallint(5) UNSIGNED DEFAULT NULL,
  `subjectId` smallint(5) UNSIGNED DEFAULT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `description` text,
  `assignmentFile` varchar(255) DEFAULT NULL,
  `submissionStartDate` datetime DEFAULT NULL,
  `submissionEndDate` datetime DEFAULT NULL,
  `maxMarks` float(6,2) UNSIGNED DEFAULT NULL,
  `passingMarks` float(6,2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `name`, `staffId`, `academicYearId`, `classId`, `sectionId`, `subjectId`, `topic`, `description`, `assignmentFile`, `submissionStartDate`, `submissionEndDate`, `maxMarks`, `passingMarks`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 'Math assignment', 12, 1, 1, 1, 1, 'Construction', 'Draw the construction of triangle inside triangle.', NULL, '2018-07-27 00:00:00', '2018-07-27 00:00:00', 30.00, 8.00, '1', NULL, '2018-07-12 17:24:53', '2018-08-22 13:26:42'),
(2, 'Assignment1', 12, 1, 1, 1, 1, 'Construction', 'rtytry', NULL, '2018-07-25 00:00:00', '2018-07-10 00:00:00', 100.00, 120.00, '1', NULL, '2018-07-25 10:27:39', '2018-07-25 11:18:59'),
(3, 'Magnetic field', 19, 2, 3, 3, 3, 'Magnetic field', '', NULL, '2018-07-31 00:00:00', '2018-08-02 00:00:00', 100.00, 34.00, '1', NULL, '2018-07-28 11:16:38', '2018-07-28 11:16:38'),
(5, 'Test Assign', 35, 1, 1, 6, 2, 'English Vinglish', 'English Vinglish', NULL, '2018-12-20 00:00:00', '2018-12-29 00:00:00', 100.00, 50.00, '1', NULL, '2018-12-29 10:17:25', '2018-12-29 10:17:25'),
(6, 'drtgdrg', 38, 1, 1, 2, 2, 'dg', '4334', NULL, '2018-12-29 00:00:00', '2019-01-05 00:00:00', 343.00, 44.00, '1', NULL, '2018-12-29 10:20:36', '2018-12-29 10:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_student`
--

CREATE TABLE `assignment_student` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `assignmentId` int(11) UNSIGNED DEFAULT NULL,
  `isSubmit` enum('0','1') DEFAULT '0',
  `marksObtained` float(7,2) UNSIGNED DEFAULT '0.00',
  `submissionDate` date DEFAULT NULL,
  `submittedDocumentFile` varchar(255) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `assignment_student`
--

INSERT INTO `assignment_student` (`id`, `studentId`, `assignmentId`, `isSubmit`, `marksObtained`, `submissionDate`, `submittedDocumentFile`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 1, '1', 22.00, '2019-08-19', NULL, '1', 1, '2018-07-12 17:25:03', '2018-12-28 12:01:16'),
(2, 2, 1, '1', 23.00, '2017-07-19', NULL, '1', 1, '2018-07-12 17:25:03', '2018-12-28 12:01:16'),
(5, 4, 1, '1', 23.00, '2018-08-12', NULL, '1', 1, '2018-07-25 11:06:34', '2018-12-28 12:01:16'),
(12, 1, 2, '0', 130.00, '2015-05-16', NULL, '1', 1, '2018-07-25 11:34:01', '2018-12-29 10:18:10'),
(13, 2, 2, '0', 0.00, NULL, NULL, '1', 1, '2018-07-25 11:34:01', '2018-12-29 10:18:10'),
(14, 4, 2, '0', 0.00, NULL, NULL, '1', 1, '2018-07-25 11:34:01', '2018-12-29 10:18:10'),
(15, 8, 3, '1', 78.00, '2018-07-29', NULL, '1', 1, '2018-07-28 11:16:47', '2018-07-28 11:17:17'),
(19, 7, 1, '1', 23.00, '2018-08-12', NULL, '1', 1, '2018-08-12 21:00:33', '2018-12-28 12:01:16'),
(20, 9, 1, '1', 23.00, '2018-08-05', NULL, '1', 1, '2018-08-12 21:00:33', '2018-12-28 12:01:16'),
(21, 11, 5, '0', 0.00, NULL, NULL, '1', 1, '2018-12-29 10:17:35', '2018-12-29 10:17:35');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_managers`
--

CREATE TABLE `attendance_managers` (
  `id` int(11) UNSIGNED NOT NULL,
  `classId` smallint(5) UNSIGNED DEFAULT NULL,
  `sectionId` smallint(5) UNSIGNED DEFAULT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance_managers`
--

INSERT INTO `attendance_managers` (`id`, `classId`, `sectionId`, `staffId`, `isActive`, `created`, `modified`) VALUES
(1, 1, 1, 12, '1', '2018-07-13 10:33:08', '2018-07-23 04:08:26'),
(2, 1, 1, 14, '1', '2018-07-13 10:33:17', '2018-07-13 10:33:17'),
(3, 4, 4, 32, '1', '2018-10-27 10:20:11', '2018-10-27 10:20:11'),
(4, 2, 2, 14, '1', '2018-11-03 16:25:56', '2018-11-03 16:25:56');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_staff`
--

CREATE TABLE `attendance_staff` (
  `id` int(11) UNSIGNED NOT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `attendanceDate` date DEFAULT NULL,
  `inTime` time DEFAULT NULL,
  `outTime` time DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL COMMENT 'can not make unsigned hv -1 value',
  `comment` text,
  `isActive` tinyint(2) UNSIGNED DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance_staff`
--

INSERT INTO `attendance_staff` (`id`, `staffId`, `attendanceDate`, `inTime`, `outTime`, `status`, `comment`, `isActive`, `created`, `modified`) VALUES
(1, 15, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(2, 16, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(3, 18, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(4, 20, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(5, 21, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(6, 22, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(7, 23, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(8, 26, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(9, 27, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(10, 30, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(11, 33, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(12, 34, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(13, 36, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(14, 38, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(15, 40, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(16, 41, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(17, 46, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(18, 47, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(19, 49, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(20, 56, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(21, 57, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(22, 58, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(23, 59, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(24, 60, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(25, 61, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(26, 62, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(27, 37, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(28, 2, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(29, 25, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(30, 12, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(31, 19, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(32, 32, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(33, 31, '2019-02-14', NULL, NULL, 1, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(34, 53, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(35, 50, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(36, 48, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:37', '2019-02-14 12:23:37'),
(37, 29, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(38, 28, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(39, 13, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(40, 17, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(41, 14, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(42, 45, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(43, 35, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38'),
(44, 24, '2019-02-14', NULL, NULL, 0, '', 1, '2019-02-14 12:23:38', '2019-02-14 12:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_student`
--

CREATE TABLE `attendance_student` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `classId` smallint(5) UNSIGNED DEFAULT '0',
  `sectionId` smallint(5) UNSIGNED DEFAULT '0',
  `lectureTimeTableId` int(11) UNSIGNED DEFAULT '0',
  `attendanceDate` date DEFAULT NULL,
  `inTime` datetime DEFAULT NULL,
  `outTime` datetime DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL COMMENT 'can not make unsigned hv -1 value',
  `comment` text,
  `isActive` tinyint(2) UNSIGNED DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance_student`
--

INSERT INTO `attendance_student` (`id`, `studentId`, `classId`, `sectionId`, `lectureTimeTableId`, `attendanceDate`, `inTime`, `outTime`, `status`, `comment`, `isActive`, `created`, `modified`) VALUES
(1, 1, 1, 1, 0, '2018-07-12', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 1, 1, 1, 0, '2018-07-13', NULL, NULL, 1, 'present', 1, '2018-07-13 10:34:41', '2018-07-13 10:34:41'),
(3, 2, 1, 1, 0, '2018-07-13', NULL, NULL, 1, 'late come', 1, '2018-07-13 10:34:41', '2018-07-13 10:34:41'),
(4, 1, 1, 1, 0, '2018-07-14', NULL, NULL, 1, '', 1, '2018-07-13 10:37:14', '2018-07-13 10:37:14'),
(5, 2, 1, 1, 0, '2018-07-14', NULL, NULL, 1, '', 1, '2018-07-13 10:37:14', '2018-07-13 10:37:14'),
(6, 4, 1, 1, 0, '2018-07-07', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 8, 3, 3, 0, '2018-07-28', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 11, 3, 3, 0, '2018-08-10', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 12, 4, 4, 0, '2018-08-17', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 12, 4, 4, 0, '2018-08-18', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 13, 1, 2, 0, '2018-10-13', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 13, 1, 2, 0, '2018-10-10', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 15, 4, 4, 0, '2018-10-14', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 15, 4, 4, 0, '2018-10-16', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 15, 4, 4, 0, '2018-10-20', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 1, 1, 1, 0, '2018-05-05', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 13, 1, 2, 0, '2018-10-14', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, 13, 1, 2, 0, '2018-10-15', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 13, 1, 2, 0, '2018-10-16', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 13, 1, 2, 0, '2018-10-17', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(21, 13, 1, 2, 0, '2018-10-27', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(22, 14, 5, 5, 0, '2018-11-02', NULL, NULL, 1, '', 1, '2018-11-02 15:19:05', '2018-11-02 15:19:05'),
(23, 16, 5, 5, 0, '2018-11-02', NULL, NULL, 1, '', 1, '2018-11-02 15:19:05', '2018-11-02 15:19:05'),
(24, 17, 5, 5, 0, '2018-11-02', NULL, NULL, 1, '', 1, '2018-11-02 15:19:05', '2018-11-02 15:19:05'),
(25, 14, 5, 5, 0, '2018-11-03', NULL, NULL, 0, '', 1, '2018-11-02 15:19:48', '2018-11-02 15:19:48'),
(26, 16, 5, 5, 0, '2018-11-03', NULL, NULL, 1, '', 1, '2018-11-02 15:19:48', '2018-11-02 15:19:48'),
(27, 17, 5, 5, 0, '2018-11-03', NULL, NULL, 1, '', 1, '2018-11-02 15:19:48', '2018-11-02 15:19:48'),
(28, 14, 5, 5, 0, '2018-11-04', NULL, NULL, 0, '', 1, '2018-11-02 15:20:16', '2018-11-02 15:20:16'),
(29, 16, 5, 5, 0, '2018-11-04', NULL, NULL, 1, '', 1, '2018-11-02 15:20:16', '2018-11-02 15:20:16'),
(30, 17, 5, 5, 0, '2018-11-04', NULL, NULL, 1, '', 1, '2018-11-02 15:20:16', '2018-11-02 15:20:16'),
(31, 22, 4, 4, 0, '2018-11-03', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 10, 3, 3, 0, '2018-11-05', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(33, 14, 5, 5, 0, '2018-11-06', NULL, NULL, 0, '', 1, '2018-11-06 12:15:14', '2018-11-06 12:15:14'),
(34, 16, 5, 5, 0, '2018-11-06', NULL, NULL, 1, '', 1, '2018-11-06 12:15:14', '2018-11-06 12:15:14'),
(35, 17, 5, 5, 0, '2018-11-06', NULL, NULL, 1, '', 1, '2018-11-06 12:15:14', '2018-11-06 12:15:14'),
(36, 30, 4, 4, 0, '2018-11-29', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(37, 10, 1, 2, 0, '2018-12-04', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(38, 10, 1, 2, 0, '2018-12-05', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(39, 10, 1, 2, 0, '2018-12-06', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(40, 10, 1, 2, 0, '2018-12-07', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(41, 10, 1, 2, 0, '2018-12-08', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(42, 10, 1, 2, 0, '2018-12-09', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(43, 10, 1, 2, 0, '2018-12-10', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(44, 9, 1, 1, 0, '2018-12-16', NULL, NULL, 1, '', 1, '2018-12-18 10:29:57', '2018-12-18 10:29:57'),
(46, 1, 1, 1, 0, '2018-12-16', NULL, NULL, 1, '', 1, '2018-12-18 10:29:57', '2018-12-18 10:29:57'),
(47, 7, 1, 2, 0, '2018-12-06', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(48, 7, 1, 2, 0, '2018-12-07', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(49, 7, 1, 2, 0, '2018-12-08', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(50, 7, 1, 2, 0, '2018-12-03', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(51, 7, 1, 2, 0, '2018-12-04', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(52, 7, 1, 2, 0, '2018-12-05', NULL, NULL, 2, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(53, 7, 1, 2, 0, '2018-12-02', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(54, 10, 1, 2, 0, '2018-12-23', NULL, NULL, 1, '', 1, '2018-12-28 12:52:56', '2018-12-28 12:52:56'),
(55, 7, 1, 2, 0, '2018-12-23', NULL, NULL, 1, '', 1, '2018-12-28 12:52:56', '2018-12-28 12:52:56'),
(56, 5, 7, 1, 0, '2019-01-01', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(57, 10, 1, 2, 0, '2019-01-01', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(58, 11, 1, 6, 0, '2019-01-01', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(59, 11, 1, 6, 0, '2019-01-02', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(60, 11, 1, 6, 0, '2019-01-04', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(61, 11, 1, 6, 0, '2019-01-03', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(62, 11, 1, 6, 0, '2019-01-05', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(63, 11, 1, 6, 0, '2019-01-06', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(64, 11, 1, 6, 0, '2019-01-07', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(65, 11, 1, 6, 0, '2019-01-09', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(66, 11, 1, 6, 0, '2019-01-08', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(67, 11, 1, 6, 0, '2019-01-10', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(68, 11, 1, 6, 0, '2019-01-11', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(69, 11, 1, 6, 0, '2019-01-12', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(70, 11, 1, 6, 0, '2019-01-14', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(71, 11, 1, 6, 0, '2019-01-13', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(72, 11, 1, 6, 0, '2019-01-15', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(73, 11, 1, 6, 0, '2019-01-16', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(74, 11, 1, 6, 0, '2019-01-17', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(75, 11, 1, 6, 0, '2019-01-18', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(76, 11, 1, 6, 0, '2019-01-19', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(77, 11, 1, 6, 0, '2019-01-20', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(78, 11, 1, 6, 0, '2019-01-21', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(79, 11, 1, 6, 0, '2019-01-23', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(80, 11, 1, 6, 0, '2019-01-24', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(81, 11, 1, 6, 0, '2019-01-22', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(82, 11, 1, 6, 0, '2019-01-28', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(83, 11, 1, 6, 0, '2019-01-27', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(84, 11, 1, 6, 0, '2019-01-26', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(85, 11, 1, 6, 0, '2019-01-25', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(86, 11, 1, 6, 0, '2019-01-30', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(87, 11, 1, 6, 0, '2019-01-29', NULL, NULL, 1, NULL, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `bank_master`
--

CREATE TABLE `bank_master` (
  `id` int(11) NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bank_master`
--

INSERT INTO `bank_master` (`id`, `bank_name`, `is_active`, `created`, `modified`) VALUES
(1, 'SBI', 1, '2018-12-04 17:19:50', '2018-12-04 17:19:50'),
(2, 'PNP', 1, '2018-12-11 15:01:02', '2018-12-11 15:01:02'),
(3, 'HDFC BANK', 1, '2018-12-11 15:01:06', '2018-12-11 15:01:06'),
(4, 'UBI', 1, '2018-12-11 15:01:10', '2018-12-11 15:01:10'),
(5, 'ICICI Bank', 1, '2018-12-11 15:01:13', '2018-12-11 15:01:13');

-- --------------------------------------------------------

--
-- Table structure for table `boards`
--

CREATE TABLE `boards` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `boardName` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `almirah_id` int(11) NOT NULL,
  `rack_id` int(11) NOT NULL,
  `mfn` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `classification` varchar(255) NOT NULL,
  `language_of_book` varchar(255) NOT NULL,
  `class` int(11) NOT NULL,
  `edition_year` varchar(255) NOT NULL,
  `accession_no` varchar(255) NOT NULL,
  `edition_no` varchar(255) NOT NULL,
  `publisher_name` varchar(255) NOT NULL,
  `book_volume` int(11) NOT NULL,
  `price` varchar(255) NOT NULL,
  `no_of_page` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `is_damage` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0->not damage 1->damage',
  `is_discard` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0->not discard 1->discard',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `almirah_id`, `rack_id`, `mfn`, `isbn`, `author_name`, `book_name`, `classification`, `language_of_book`, `class`, `edition_year`, `accession_no`, `edition_no`, `publisher_name`, `book_volume`, `price`, `no_of_page`, `subject`, `is_damage`, `is_discard`, `created`, `modified`) VALUES
(1, 0, 0, '123', '123', 'S chand', 'S chand', 'ums', 'English', 3, '2018', '123', '123', 'S chand', 123, '200', 1000, 'phyics', '1', '1', '2018-07-11 17:35:03', '2018-11-16 13:02:00'),
(2, 0, 0, '12', '121', 'Rs Agarwal', 'Aptitude', 'Bank po.', 'English', 1, '2107', '1234', '1234', 'Rs Agarwal', 120, '300', 1000, 'Aptitude', '1', '0', '2018-07-12 09:44:09', '2019-01-25 15:09:31'),
(3, 0, 0, 'hgf', 'chfgjgh', 'fgdgdfg', 'dfgdfgd', '', 'chfgjgh', 1, 'chfgjgh', 'chfgjgh', 'chfgjgh', 'vbdcvcv', 453245, 'chfgjgh', 0, 'fdgdfsgd', '0', '0', '2018-07-12 11:11:36', '2018-07-14 13:21:00'),
(4, 0, 0, 'hgf', '765432', 'fgdgdfg', 'dfgdfgd', 'Magnetic field', 'fdgdgdf', 1, '2018', '2018', '2018', 'vbdcvcv', 453245, '123', 0, 'fdgdfsgd', '0', '0', '2018-07-12 11:42:19', '2018-07-12 11:42:19'),
(5, 0, 0, 'test', 'jdfgdfj', 'Y T Thakur', 'Abcd', 'test', 'oiup', 0, '', '12345', 'fjdghjkdf', 'S Chand', 20, '80', 0, '', '0', '0', '2018-07-31 16:00:04', '2018-07-31 16:00:04'),
(6, 0, 0, 'test', 'jdfgdfj', 'Y T Thakur', 'Abcd', '', 'oiup', 0, '', '12345rerfs', 'fjdghjkdf', 'S Chand', 20, '80', 0, '', '1', '0', '2018-07-31 16:06:20', '2018-08-21 11:54:13'),
(7, 0, 0, 'test', 'test', 'test', 'test', '', '', 0, '', 'test', 'test', 'test', 0, '', 0, '', '0', '0', '2018-07-31 16:07:10', '2018-07-31 16:07:10'),
(8, 0, 0, 'testing', '78', '78', 'yteyw', '', '', 0, '', '78', '78', '', 0, 'ghfggh', 0, '', '1', '0', '2018-07-31 16:09:59', '2018-08-16 12:09:47'),
(9, 0, 0, 'vghg', 'jhgj', 'hgjh', 'hgjgh', '', 'ghjh', 0, 'hhjkh', 'hj', 'hjkhk', 'jhkh', 0, 'hjhkjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjhjh', 0, 'jjjjjjjjjjjjjjj', '0', '0', '2018-07-31 16:13:52', '2018-07-31 16:15:43'),
(10, 0, 0, '1982', '123', 'Kc Sinha', 'Mathmatics', '', 'English', 0, '1982', '786', '1234', 'Kc sinha', 120, '360', 1000, 'Mathematics', '0', '1', '2018-08-16 13:17:14', '2019-01-25 10:50:53'),
(11, 0, 0, '123', '123', '123', '123', '', '123', 0, '2233', '1237', '123', '123', 12, '123', 123, '12', '0', '0', '2018-08-21 09:53:53', '2018-08-21 09:53:53'),
(12, 0, 0, 'Abc123', '123', 'Akhil Kumar', 'Physics', '', 'English', 0, '2015', '1234093', '1234', 'S Chand', 150, '150', 150, 'Physics', '0', '0', '2018-08-21 10:55:59', '2018-08-21 10:56:40'),
(13, 0, 0, '987186', '987186', 'Nupur', 'Material Science', '', 'English', 4, '2013', '987186', '987186', 'Tata', 90, '90', 125, 'English', '0', '0', '2018-08-21 12:49:43', '2018-08-21 12:49:43'),
(14, 0, 0, '2018', '123', 'Kc Sinha', 'EMT', '', 'English', 0, '2018', '1234546', '2018', 'Kc sinha', 100, '360', 180, 'EMT', '1', '1', '2018-11-02 10:26:23', '2018-11-02 10:56:45'),
(15, 3, 8, 'b', '432', 'abc', 'xyz', '3', 'English', 1, '2008', '324', '324', 'abcd', 3, '222', 1111, 'English', '0', '0', '2019-01-25 11:00:46', '2019-01-25 11:00:46');

-- --------------------------------------------------------

--
-- Table structure for table `book_almirah`
--

CREATE TABLE `book_almirah` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `isActive` enum('1','0') DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book_almirah`
--

INSERT INTO `book_almirah` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(3, 'A1', '1', '2019-01-17 15:56:01', '2019-01-17 15:56:01'),
(4, 'A2', '1', '2019-01-17 15:57:49', '2019-01-17 15:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `book_almirah_rack`
--

CREATE TABLE `book_almirah_rack` (
  `id` int(11) NOT NULL,
  `almirah_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `isActive` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book_almirah_rack`
--

INSERT INTO `book_almirah_rack` (`id`, `almirah_id`, `name`, `isActive`, `created`, `modified`) VALUES
(8, 0, 'R1', 1, '2019-01-17 15:56:14', '2019-01-17 15:57:56'),
(9, 0, 'R2', 1, '2019-01-22 12:16:42', '2019-01-22 12:44:22'),
(10, 0, 'R3', 1, '2019-01-23 10:32:54', '2019-01-23 11:03:10');

-- --------------------------------------------------------

--
-- Table structure for table `book_almirah_rack_mapping`
--

CREATE TABLE `book_almirah_rack_mapping` (
  `almirah_id` smallint(2) UNSIGNED DEFAULT NULL,
  `rack_id` smallint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book_almirah_rack_mapping`
--

INSERT INTO `book_almirah_rack_mapping` (`almirah_id`, `rack_id`) VALUES
(3, 8),
(3, 9),
(4, 8),
(4, 9),
(4, 10);

-- --------------------------------------------------------

--
-- Table structure for table `book_image`
--

CREATE TABLE `book_image` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `image` longtext NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `book_issue`
--

CREATE TABLE `book_issue` (
  `id` int(11) NOT NULL,
  `library_member_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `late_fine` float(10,2) NOT NULL,
  `is_return` int(11) NOT NULL,
  `fine_allow_day` int(3) NOT NULL,
  `book_fine` double(10,2) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `book_issue`
--

INSERT INTO `book_issue` (`id`, `library_member_id`, `book_id`, `issue_date`, `due_date`, `late_fine`, `is_return`, `fine_allow_day`, `book_fine`, `created`, `modified`) VALUES
(1, 1, 1, '2019-01-24', '2019-01-29', 0.00, 1, 5, 5.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 1, 1, '2019-01-24', '2019-01-29', 0.00, 1, 5, 5.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 2, 15, '2019-01-25', '2019-01-30', 0.00, 0, 5, 5.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `calendar_events`
--

CREATE TABLE `calendar_events` (
  `ID` int(11) NOT NULL,
  `title` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `start` datetime NOT NULL,
  `end` datetime NOT NULL,
  `description` varchar(1000) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `calendar_events`
--

INSERT INTO `calendar_events` (`ID`, `title`, `start`, `end`, `description`) VALUES
(5, 'CBSL INDIA', '2018-08-23 13:30:00', '2018-08-15 15:45:00', 'CBSL INDIA'),
(6, 'Raksha Bandhan', '2018-08-27 10:00:00', '2018-08-27 10:00:00', 'Holiday'),
(8, 'Holiday', '2018-08-18 09:00:00', '2018-08-18 08:00:00', 'Holiday'),
(10, 'mhjm', '2018-08-17 04:14:00', '2018-08-02 04:14:00', 'hjgjhg'),
(11, 'jh', '2018-08-22 03:21:00', '2018-08-16 04:14:00', 'tr'),
(12, 'gh', '2018-08-17 04:14:00', '2018-08-01 04:15:00', 're'),
(13, 'kkj', '2018-09-15 10:00:00', '2018-09-21 08:00:00', 'jkl'),
(14, 'holiday', '2018-10-04 05:07:00', '2018-10-25 05:07:00', 'fcvbfx'),
(15, 'Annual Function', '2018-11-27 02:29:00', '2018-11-30 02:30:00', 'Annual function preparation'),
(16, 'Chrishmas Celebrations', '2018-12-25 03:23:00', '2018-12-25 03:23:00', 'Chrishmas Celebrations'),
(17, 'test', '2019-01-21 11:28:00', '2019-01-23 11:28:00', 'sadf');

-- --------------------------------------------------------

--
-- Table structure for table `category_master`
--

CREATE TABLE `category_master` (
  `id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category_master`
--

INSERT INTO `category_master` (`id`, `category_name`, `is_active`, `created`, `modified`) VALUES
(1, 'General', 1, '2018-12-04 17:19:35', '2018-12-04 17:19:35'),
(2, 'SC', 1, '2019-01-04 10:58:32', '2019-01-04 10:58:32');

-- --------------------------------------------------------

--
-- Table structure for table `cheque_bounce`
--

CREATE TABLE `cheque_bounce` (
  `id` int(11) NOT NULL,
  `srID` varchar(10) NOT NULL,
  `rec_no` varchar(5) NOT NULL,
  `academicYearId` varchar(5) NOT NULL,
  `cheque_bounce_amt` varchar(5) NOT NULL,
  `remarks` text NOT NULL,
  `is_paid` int(1) NOT NULL,
  `paid_amt` varchar(5) NOT NULL,
  `paid_date` date DEFAULT NULL,
  `paid_by` varchar(5) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cheque_bounce`
--

INSERT INTO `cheque_bounce` (`id`, `srID`, `rec_no`, `academicYearId`, `cheque_bounce_amt`, `remarks`, `is_paid`, `paid_amt`, `paid_date`, `paid_by`, `created_by`, `created`, `modified`) VALUES
(1, '14', '4', '1', '100', 'dszfasdasdc', 1, '0', '2019-04-12', '1', 1, '2019-01-11 10:13:07', '2019-04-12 11:29:32');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) UNSIGNED NOT NULL,
  `countryId` smallint(6) UNSIGNED NOT NULL,
  `stateId` int(11) UNSIGNED NOT NULL,
  `name` varchar(45) NOT NULL,
  `TimeZone` varchar(10) DEFAULT NULL,
  `Code` varchar(4) DEFAULT NULL,
  `type` enum('0','1') NOT NULL DEFAULT '0' COMMENT '0=added by user,1=master city',
  `isActive` enum('0','1') NOT NULL DEFAULT '1',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `countryId`, `stateId`, `name`, `TimeZone`, `Code`, `type`, `isActive`, `created`, `modified`) VALUES
(1, 1, 1, 'Bombuflat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 1, 1, 'Garacharma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '2019-01-10 12:35:15'),
(3, 1, 1, 'Port Blair', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 1, 1, 'Rangat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 1, 2, 'Addanki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 1, 2, 'Adivivaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 1, 2, 'Adoni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 1, 2, 'Aganampudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 1, 2, 'Ajjaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 1, 2, 'Akividu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 1, 2, 'Akkarampalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 1, 2, 'Akkayapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 1, 2, 'Akkireddipalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 1, 2, 'Alampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 1, 2, 'Amalapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 1, 2, 'Amudalavalasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 1, 2, 'Amur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(18, 1, 2, 'Anakapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 1, 2, 'Anantapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 1, 2, 'Andole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(21, 1, 2, 'Atmakur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(22, 1, 2, 'Attili', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(23, 1, 2, 'Avanigadda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(24, 1, 2, 'Badepalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(25, 1, 2, 'Badvel', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(26, 1, 2, 'Balapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(27, 1, 2, 'Bandarulanka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(28, 1, 2, 'Banganapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 1, 2, 'Bapatla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(30, 1, 2, 'Bapulapadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(31, 1, 2, 'Belampalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 1, 2, 'Bestavaripeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(33, 1, 2, 'Betamcherla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(34, 1, 2, 'Bhattiprolu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(35, 1, 2, 'Bhimavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(36, 1, 2, 'Bhimunipatnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(37, 1, 2, 'Bobbili', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(38, 1, 2, 'Bombuflat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(39, 1, 2, 'Bommuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(40, 1, 2, 'Bugganipalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(41, 1, 2, 'Challapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(42, 1, 2, 'Chandur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(43, 1, 2, 'Chatakonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(44, 1, 2, 'Chemmumiahpet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(45, 1, 2, 'Chidiga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(46, 1, 2, 'Chilakaluripet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(47, 1, 2, 'Chimakurthy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(48, 1, 2, 'Chinagadila', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(49, 1, 2, 'Chinagantyada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(50, 1, 2, 'Chinnachawk', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(51, 1, 2, 'Chintalavalasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(52, 1, 2, 'Chipurupalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(53, 1, 2, 'Chirala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(54, 1, 2, 'Chittoor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(55, 1, 2, 'Chodavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(56, 1, 2, 'Choutuppal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(57, 1, 2, 'Chunchupalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(58, 1, 2, 'Cuddapah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(59, 1, 2, 'Cumbum', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(60, 1, 2, 'Darnakal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(61, 1, 2, 'Dasnapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(62, 1, 2, 'Dauleshwaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(63, 1, 2, 'Dharmavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(64, 1, 2, 'Dhone', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(65, 1, 2, 'Dommara Nandyal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(66, 1, 2, 'Dowlaiswaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(67, 1, 2, 'East Godavari Dist.', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(68, 1, 2, 'Eddumailaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(69, 1, 2, 'Edulapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(70, 1, 2, 'Ekambara kuppam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(71, 1, 2, 'Eluru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(72, 1, 2, 'Enikapadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(73, 1, 2, 'Fakirtakya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(74, 1, 2, 'Farrukhnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(75, 1, 2, 'Gaddiannaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(76, 1, 2, 'Gajapathinagaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(77, 1, 2, 'Gajularega', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(78, 1, 2, 'Gajuvaka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(79, 1, 2, 'Gannavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(80, 1, 2, 'Garacharma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(81, 1, 2, 'Garimellapadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(82, 1, 2, 'Giddalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(83, 1, 2, 'Godavarikhani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(84, 1, 2, 'Gopalapatnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(85, 1, 2, 'Gopalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(86, 1, 2, 'Gorrekunta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(87, 1, 2, 'Gudivada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(88, 1, 2, 'Gudur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(89, 1, 2, 'Guntakal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(90, 1, 2, 'Guntur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(91, 1, 2, 'Guti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(92, 1, 2, 'Hindupur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(93, 1, 2, 'Hukumpeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(94, 1, 2, 'Ichchapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(95, 1, 2, 'Isnapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(96, 1, 2, 'Jaggayyapeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(97, 1, 2, 'Jallaram Kamanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(98, 1, 2, 'Jammalamadugu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(99, 1, 2, 'Jangampalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(100, 1, 2, 'Jarjapupeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(101, 1, 2, 'Kadiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(102, 1, 2, 'Kaikalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(103, 1, 2, 'Kakinada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(104, 1, 2, 'Kallur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(105, 1, 2, 'Kalyandurg', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(106, 1, 2, 'Kamalapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(107, 1, 2, 'Kamareddi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(108, 1, 2, 'Kanapaka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(109, 1, 2, 'Kanigiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(110, 1, 2, 'Kanithi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(111, 1, 2, 'Kankipadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(112, 1, 2, 'Kantabamsuguda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(113, 1, 2, 'Kanuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(114, 1, 2, 'Karnul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(115, 1, 2, 'Katheru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(116, 1, 2, 'Kavali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(117, 1, 2, 'Kazipet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(118, 1, 2, 'Khanapuram Haveli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(119, 1, 2, 'Kodar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(120, 1, 2, 'Kollapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(121, 1, 2, 'Kondapalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(122, 1, 2, 'Kondapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(123, 1, 2, 'Kondukur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(124, 1, 2, 'Kosgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(125, 1, 2, 'Kothavalasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(126, 1, 2, 'Kottapalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(127, 1, 2, 'Kovur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(128, 1, 2, 'Kovurpalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(129, 1, 2, 'Kovvur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(130, 1, 2, 'Krishna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(131, 1, 2, 'Kuppam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(132, 1, 2, 'Kurmannapalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(133, 1, 2, 'Kurnool', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(134, 1, 2, 'Lakshettipet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(135, 1, 2, 'Lalbahadur Nagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(136, 1, 2, 'Machavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(137, 1, 2, 'Macherla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(138, 1, 2, 'Machilipatnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(139, 1, 2, 'Madanapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(140, 1, 2, 'Madaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(141, 1, 2, 'Madhuravada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(142, 1, 2, 'Madikonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(143, 1, 2, 'Madugule', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(144, 1, 2, 'Mahabubnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(145, 1, 2, 'Mahbubabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(146, 1, 2, 'Malkajgiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(147, 1, 2, 'Mamilapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(148, 1, 2, 'Mancheral', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(149, 1, 2, 'Mandapeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(150, 1, 2, 'Mandasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(151, 1, 2, 'Mangalagiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(152, 1, 2, 'Manthani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(153, 1, 2, 'Markapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(154, 1, 2, 'Marturu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(155, 1, 2, 'Metpalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(156, 1, 2, 'Mindi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(157, 1, 2, 'Mirpet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(158, 1, 2, 'Moragudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(159, 1, 2, 'Mothugudam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(160, 1, 2, 'Nagari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(161, 1, 2, 'Nagireddipalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(162, 1, 2, 'Nandigama', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(163, 1, 2, 'Nandikotkur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(164, 1, 2, 'Nandyal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(165, 1, 2, 'Narasannapeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(166, 1, 2, 'Narasapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(167, 1, 2, 'Narasaraopet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(168, 1, 2, 'Narayanavanam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(169, 1, 2, 'Narsapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(170, 1, 2, 'Narsingi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(171, 1, 2, 'Narsipatnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(172, 1, 2, 'Naspur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(173, 1, 2, 'Nathayyapalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(174, 1, 2, 'Nayudupeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(175, 1, 2, 'Nelimaria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(176, 1, 2, 'Nellore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(177, 1, 2, 'Nidadavole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(178, 1, 2, 'Nuzvid', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(179, 1, 2, 'Omerkhan daira', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(180, 1, 2, 'Ongole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(181, 1, 2, 'Osmania University', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(182, 1, 2, 'Pakala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(183, 1, 2, 'Palakole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(184, 1, 2, 'Palakurthi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(185, 1, 2, 'Palasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(186, 1, 2, 'Palempalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(187, 1, 2, 'Palkonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(188, 1, 2, 'Palmaner', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(189, 1, 2, 'Pamur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(190, 1, 2, 'Panjim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(191, 1, 2, 'Papampeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(192, 1, 2, 'Parasamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(193, 1, 2, 'Parvatipuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(194, 1, 2, 'Patancheru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(195, 1, 2, 'Payakaraopet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(196, 1, 2, 'Pedagantyada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(197, 1, 2, 'Pedana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(198, 1, 2, 'Peddapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(199, 1, 2, 'Pendurthi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(200, 1, 2, 'Penugonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(201, 1, 2, 'Penukonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(202, 1, 2, 'Phirangipuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(203, 1, 2, 'Pithapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(204, 1, 2, 'Ponnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(205, 1, 2, 'Port Blair', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(206, 1, 2, 'Pothinamallayyapalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(207, 1, 2, 'Prakasam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(208, 1, 2, 'Prasadampadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(209, 1, 2, 'Prasantinilayam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(210, 1, 2, 'Proddatur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(211, 1, 2, 'Pulivendla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(212, 1, 2, 'Punganuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(213, 1, 2, 'Puttur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(214, 1, 2, 'Qutubullapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(215, 1, 2, 'Rajahmundry', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(216, 1, 2, 'Rajamahendri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(217, 1, 2, 'Rajampet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(218, 1, 2, 'Rajendranagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(219, 1, 2, 'Rajoli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(220, 1, 2, 'Ramachandrapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(221, 1, 2, 'Ramanayyapeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(222, 1, 2, 'Ramapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(223, 1, 2, 'Ramarajupalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(224, 1, 2, 'Ramavarappadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(225, 1, 2, 'Rameswaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(226, 1, 2, 'Rampachodavaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(227, 1, 2, 'Ravulapalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(228, 1, 2, 'Rayachoti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(229, 1, 2, 'Rayadrug', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(230, 1, 2, 'Razam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(231, 1, 2, 'Razole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(232, 1, 2, 'Renigunta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(233, 1, 2, 'Repalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(234, 1, 2, 'Rishikonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(235, 1, 2, 'Salur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(236, 1, 2, 'Samalkot', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(237, 1, 2, 'Sattenapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(238, 1, 2, 'Seetharampuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(239, 1, 2, 'Serilungampalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(240, 1, 2, 'Shankarampet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(241, 1, 2, 'Shar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(242, 1, 2, 'Singarayakonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(243, 1, 2, 'Sirpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(244, 1, 2, 'Sirsilla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(245, 1, 2, 'Sompeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(246, 1, 2, 'Sriharikota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(247, 1, 2, 'Srikakulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(248, 1, 2, 'Srikalahasti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(249, 1, 2, 'Sriramnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(250, 1, 2, 'Sriramsagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(251, 1, 2, 'Srisailam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(252, 1, 2, 'Srisailamgudem Devasthanam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(253, 1, 2, 'Sulurpeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(254, 1, 2, 'Suriapet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(255, 1, 2, 'Suryaraopet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(256, 1, 2, 'Tadepalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(257, 1, 2, 'Tadepalligudem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(258, 1, 2, 'Tadpatri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(259, 1, 2, 'Tallapalle', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(260, 1, 2, 'Tanuku', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(261, 1, 2, 'Tekkali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(262, 1, 2, 'Tenali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(263, 1, 2, 'Tigalapahad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(264, 1, 2, 'Tiruchanur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(265, 1, 2, 'Tirumala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(266, 1, 2, 'Tirupati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(267, 1, 2, 'Tirvuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(268, 1, 2, 'Trimulgherry', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(269, 1, 2, 'Tuni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(270, 1, 2, 'Turangi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(271, 1, 2, 'Ukkayapalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(272, 1, 2, 'Ukkunagaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(273, 1, 2, 'Uppal Kalan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(274, 1, 2, 'Upper Sileru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(275, 1, 2, 'Uravakonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(276, 1, 2, 'Vadlapudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(277, 1, 2, 'Vaparala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(278, 1, 2, 'Vemalwada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(279, 1, 2, 'Venkatagiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(280, 1, 2, 'Venkatapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(281, 1, 2, 'Vepagunta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(282, 1, 2, 'Vetapalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(283, 1, 2, 'Vijayapuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(284, 1, 2, 'Vijayapuri South', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(285, 1, 2, 'Vijayawada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(286, 1, 2, 'Vinukonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(287, 1, 2, 'Visakhapatnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(288, 1, 2, 'Vizianagaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(289, 1, 2, 'Vuyyuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(290, 1, 2, 'Wanparti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(291, 1, 2, 'West Godavari Dist.', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(292, 1, 2, 'Yadagirigutta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(293, 1, 2, 'Yarada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(294, 1, 2, 'Yellamanchili', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(295, 1, 2, 'Yemmiganur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(296, 1, 2, 'Yenamalakudru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(297, 1, 2, 'Yendada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(298, 1, 2, 'Yerraguntla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(299, 1, 3, 'Along', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(300, 1, 3, 'Basar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(301, 1, 3, 'Bondila', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(302, 1, 3, 'Changlang', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(303, 1, 3, 'Daporijo', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(304, 1, 3, 'Deomali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(305, 1, 3, 'Itanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(306, 1, 3, 'Jairampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(307, 1, 3, 'Khonsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(308, 1, 3, 'Naharlagun', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(309, 1, 3, 'Namsai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(310, 1, 3, 'Pasighat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(311, 1, 3, 'Roing', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(312, 1, 3, 'Seppa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(313, 1, 3, 'Tawang', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(314, 1, 3, 'Tezu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(315, 1, 3, 'Ziro', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(316, 1, 4, 'Abhayapuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(317, 1, 4, 'Ambikapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(318, 1, 4, 'Amguri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(319, 1, 4, 'Anand Nagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(320, 1, 4, 'Badarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(321, 1, 4, 'Badarpur Railway Town', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(322, 1, 4, 'Bahbari Gaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(323, 1, 4, 'Bamun Sualkuchi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(324, 1, 4, 'Barbari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(325, 1, 4, 'Barpathar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(326, 1, 4, 'Barpeta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(327, 1, 4, 'Barpeta Road', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(328, 1, 4, 'Basugaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(329, 1, 4, 'Bihpuria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(330, 1, 4, 'Bijni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(331, 1, 4, 'Bilasipara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(332, 1, 4, 'Biswanath Chariali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(333, 1, 4, 'Bohori', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(334, 1, 4, 'Bokajan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(335, 1, 4, 'Bokokhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(336, 1, 4, 'Bongaigaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(337, 1, 4, 'Bongaigaon Petro-chemical Town', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(338, 1, 4, 'Borgolai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(339, 1, 4, 'Chabua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(340, 1, 4, 'Chandrapur Bagicha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(341, 1, 4, 'Chapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(342, 1, 4, 'Chekonidhara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(343, 1, 4, 'Choto Haibor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(344, 1, 4, 'Dergaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(345, 1, 4, 'Dharapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(346, 1, 4, 'Dhekiajuli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(347, 1, 4, 'Dhemaji', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(348, 1, 4, 'Dhing', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(349, 1, 4, 'Dhubri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(350, 1, 4, 'Dhuburi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(351, 1, 4, 'Dibrugarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(352, 1, 4, 'Digboi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(353, 1, 4, 'Digboi Oil Town', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(354, 1, 4, 'Dimaruguri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(355, 1, 4, 'Diphu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(356, 1, 4, 'Dispur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(357, 1, 4, 'Doboka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(358, 1, 4, 'Dokmoka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(359, 1, 4, 'Donkamokan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(360, 1, 4, 'Duliagaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(361, 1, 4, 'Duliajan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(362, 1, 4, 'Duliajan No.1', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(363, 1, 4, 'Dum Duma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(364, 1, 4, 'Durga Nagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(365, 1, 4, 'Gauripur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(366, 1, 4, 'Goalpara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(367, 1, 4, 'Gohpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(368, 1, 4, 'Golaghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(369, 1, 4, 'Golakganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(370, 1, 4, 'Gossaigaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(371, 1, 4, 'Guwahati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(372, 1, 4, 'Haflong', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(373, 1, 4, 'Hailakandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(374, 1, 4, 'Hamren', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(375, 1, 4, 'Hauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(376, 1, 4, 'Hauraghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(377, 1, 4, 'Hojai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(378, 1, 4, 'Jagiroad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(379, 1, 4, 'Jagiroad Paper Mill', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(380, 1, 4, 'Jogighopa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(381, 1, 4, 'Jonai Bazar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(382, 1, 4, 'Jorhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(383, 1, 4, 'Kampur Town', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(384, 1, 4, 'Kamrup', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(385, 1, 4, 'Kanakpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(386, 1, 4, 'Karimganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(387, 1, 4, 'Kharijapikon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(388, 1, 4, 'Kharupetia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(389, 1, 4, 'Kochpara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(390, 1, 4, 'Kokrajhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(391, 1, 4, 'Kumar Kaibarta Gaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(392, 1, 4, 'Lakhimpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(393, 1, 4, 'Lakhipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(394, 1, 4, 'Lala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(395, 1, 4, 'Lanka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(396, 1, 4, 'Lido Tikok', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(397, 1, 4, 'Lido Town', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(398, 1, 4, 'Lumding', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(399, 1, 4, 'Lumding Railway Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(400, 1, 4, 'Mahur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(401, 1, 4, 'Maibong', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(402, 1, 4, 'Majgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(403, 1, 4, 'Makum', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(404, 1, 4, 'Mangaldai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(405, 1, 4, 'Mankachar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(406, 1, 4, 'Margherita', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(407, 1, 4, 'Mariani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(408, 1, 4, 'Marigaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(409, 1, 4, 'Moran', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(410, 1, 4, 'Moranhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(411, 1, 4, 'Nagaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(412, 1, 4, 'Naharkatia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(413, 1, 4, 'Nalbari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(414, 1, 4, 'Namrup', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(415, 1, 4, 'Naubaisa Gaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(416, 1, 4, 'Nazira', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(417, 1, 4, 'New Bongaigaon Railway Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(418, 1, 4, 'Niz-Hajo', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(419, 1, 4, 'North Guwahati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(420, 1, 4, 'Numaligarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(421, 1, 4, 'Palasbari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(422, 1, 4, 'Panchgram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(423, 1, 4, 'Pathsala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(424, 1, 4, 'Raha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(425, 1, 4, 'Rangapara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(426, 1, 4, 'Rangia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(427, 1, 4, 'Salakati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(428, 1, 4, 'Sapatgram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(429, 1, 4, 'Sarthebari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(430, 1, 4, 'Sarupathar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(431, 1, 4, 'Sarupathar Bengali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(432, 1, 4, 'Senchoagaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(433, 1, 4, 'Sibsagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(434, 1, 4, 'Silapathar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(435, 1, 4, 'Silchar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(436, 1, 4, 'Silchar Part-X', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(437, 1, 4, 'Sonari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(438, 1, 4, 'Sorbhog', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(439, 1, 4, 'Sualkuchi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(440, 1, 4, 'Tangla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(441, 1, 4, 'Tezpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(442, 1, 4, 'Tihu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(443, 1, 4, 'Tinsukia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(444, 1, 4, 'Titabor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(445, 1, 4, 'Udalguri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(446, 1, 4, 'Umrangso', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(447, 1, 4, 'Uttar Krishnapur Part-I', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(448, 1, 5, 'Amarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(449, 1, 5, 'Ara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(450, 1, 5, 'Araria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(451, 1, 5, 'Areraj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(452, 1, 5, 'Asarganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(453, 1, 5, 'Aurangabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(454, 1, 5, 'Bagaha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(455, 1, 5, 'Bahadurganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(456, 1, 5, 'Bairgania', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(457, 1, 5, 'Bakhtiyarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(458, 1, 5, 'Banka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(459, 1, 5, 'Banmankhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(460, 1, 5, 'Bar Bigha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(461, 1, 5, 'Barauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(462, 1, 5, 'Barauni Oil Township', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(463, 1, 5, 'Barh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(464, 1, 5, 'Barhiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(465, 1, 5, 'Bariapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(466, 1, 5, 'Baruni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(467, 1, 5, 'Begusarai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(468, 1, 5, 'Behea', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(469, 1, 5, 'Belsand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(470, 1, 5, 'Bettiah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(471, 1, 5, 'Bhabua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(472, 1, 5, 'Bhagalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(473, 1, 5, 'Bhimnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(474, 1, 5, 'Bhojpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(475, 1, 5, 'Bihar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(476, 1, 5, 'Bihar Sharif', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(477, 1, 5, 'Bihariganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(478, 1, 5, 'Bikramganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(479, 1, 5, 'Birpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(480, 1, 5, 'Bodh Gaya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(481, 1, 5, 'Buxar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(482, 1, 5, 'Chakia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(483, 1, 5, 'Chanpatia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(484, 1, 5, 'Chhapra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(485, 1, 5, 'Chhatapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(486, 1, 5, 'Colgong', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(487, 1, 5, 'Dalsingh Sarai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(488, 1, 5, 'Darbhanga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(489, 1, 5, 'Daudnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(490, 1, 5, 'Dehri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(491, 1, 5, 'Dhaka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(492, 1, 5, 'Dighwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(493, 1, 5, 'Dinapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(494, 1, 5, 'Dinapur Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(495, 1, 5, 'Dumra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(496, 1, 5, 'Dumraon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(497, 1, 5, 'Fatwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(498, 1, 5, 'Forbesganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(499, 1, 5, 'Gaya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(500, 1, 5, 'Gazipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(501, 1, 5, 'Ghoghardiha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(502, 1, 5, 'Gogri Jamalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(503, 1, 5, 'Gopalganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(504, 1, 5, 'Habibpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(505, 1, 5, 'Hajipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(506, 1, 5, 'Hasanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(507, 1, 5, 'Hazaribagh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(508, 1, 5, 'Hilsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(509, 1, 5, 'Hisua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(510, 1, 5, 'Islampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(511, 1, 5, 'Jagdispur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(512, 1, 5, 'Jahanabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(513, 1, 5, 'Jamalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(514, 1, 5, 'Jamhaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(515, 1, 5, 'Jamui', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(516, 1, 5, 'Janakpur Road', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(517, 1, 5, 'Janpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(518, 1, 5, 'Jaynagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(519, 1, 5, 'Jha Jha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(520, 1, 5, 'Jhanjharpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(521, 1, 5, 'Jogbani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(522, 1, 5, 'Kanti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(523, 1, 5, 'Kasba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(524, 1, 5, 'Kataiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(525, 1, 5, 'Katihar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(526, 1, 5, 'Khagaria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(527, 1, 5, 'Khagaul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(528, 1, 5, 'Kharagpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(529, 1, 5, 'Khusrupur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(530, 1, 5, 'Kishanganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(531, 1, 5, 'Koath', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(532, 1, 5, 'Koilwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(533, 1, 5, 'Lakhisarai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(534, 1, 5, 'Lalganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(535, 1, 5, 'Lauthaha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(536, 1, 5, 'Madhepura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(537, 1, 5, 'Madhubani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(538, 1, 5, 'Maharajganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(539, 1, 5, 'Mahnar Bazar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(540, 1, 5, 'Mairwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(541, 1, 5, 'Makhdumpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(542, 1, 5, 'Maner', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
INSERT INTO `cities` (`id`, `countryId`, `stateId`, `name`, `TimeZone`, `Code`, `type`, `isActive`, `created`, `modified`) VALUES
(543, 1, 5, 'Manihari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(544, 1, 5, 'Marhaura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(545, 1, 5, 'Masaurhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(546, 1, 5, 'Mirganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(547, 1, 5, 'Mohiuddinagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(548, 1, 5, 'Mokama', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(549, 1, 5, 'Motihari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(550, 1, 5, 'Motipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(551, 1, 5, 'Munger', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(552, 1, 5, 'Murliganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(553, 1, 5, 'Muzaffarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(554, 1, 5, 'Nabinagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(555, 1, 5, 'Narkatiaganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(556, 1, 5, 'Nasriganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(557, 1, 5, 'Natwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(558, 1, 5, 'Naugachhia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(559, 1, 5, 'Nawada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(560, 1, 5, 'Nirmali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(561, 1, 5, 'Nokha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(562, 1, 5, 'Paharpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(563, 1, 5, 'Patna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(564, 1, 5, 'Phulwari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(565, 1, 5, 'Piro', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(566, 1, 5, 'Purnia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(567, 1, 5, 'Pusa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(568, 1, 5, 'Rafiganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(569, 1, 5, 'Raghunathpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(570, 1, 5, 'Rajgir', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(571, 1, 5, 'Ramnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(572, 1, 5, 'Raxaul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(573, 1, 5, 'Revelganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(574, 1, 5, 'Rusera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(575, 1, 5, 'Sagauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(576, 1, 5, 'Saharsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(577, 1, 5, 'Samastipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(578, 1, 5, 'Sasaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(579, 1, 5, 'Shahpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(580, 1, 5, 'Shaikhpura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(581, 1, 5, 'Sherghati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(582, 1, 5, 'Shivhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(583, 1, 5, 'Silao', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(584, 1, 5, 'Sitamarhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(585, 1, 5, 'Siwan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(586, 1, 5, 'Sonepur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(587, 1, 5, 'Sultanganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(588, 1, 5, 'Supaul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(589, 1, 5, 'Teghra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(590, 1, 5, 'Tekari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(591, 1, 5, 'Thakurganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(592, 1, 5, 'Vaishali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(593, 1, 5, 'Waris Aliganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(594, 1, 6, 'Chandigarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(595, 1, 7, 'Ahiwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(596, 1, 7, 'Akaltara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(597, 1, 7, 'Ambagarh Chauki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(598, 1, 7, 'Ambikapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(599, 1, 7, 'Arang', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(600, 1, 7, 'Bade Bacheli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(601, 1, 7, 'Bagbahara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(602, 1, 7, 'Baikunthpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(603, 1, 7, 'Balod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(604, 1, 7, 'Baloda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(605, 1, 7, 'Baloda Bazar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(606, 1, 7, 'Banarsi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(607, 1, 7, 'Basna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(608, 1, 7, 'Bemetra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(609, 1, 7, 'Bhanpuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(610, 1, 7, 'Bhatapara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(611, 1, 7, 'Bhatgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(612, 1, 7, 'Bhilai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(613, 1, 7, 'Bilaspur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(614, 1, 7, 'Bilha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(615, 1, 7, 'Birgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(616, 1, 7, 'Bodri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(617, 1, 7, 'Champa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(618, 1, 7, 'Charcha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(619, 1, 7, 'Charoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(620, 1, 7, 'Chhuikhadan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(621, 1, 7, 'Chirmiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(622, 1, 7, 'Dantewada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(623, 1, 7, 'Deori', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(624, 1, 7, 'Dhamdha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(625, 1, 7, 'Dhamtari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(626, 1, 7, 'Dharamjaigarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(627, 1, 7, 'Dipka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(628, 1, 7, 'Doman Hill Colliery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(629, 1, 7, 'Dongargaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(630, 1, 7, 'Dongragarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(631, 1, 7, 'Durg', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(632, 1, 7, 'Frezarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(633, 1, 7, 'Gandai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(634, 1, 7, 'Gariaband', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(635, 1, 7, 'Gaurela', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(636, 1, 7, 'Gelhapani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(637, 1, 7, 'Gharghoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(638, 1, 7, 'Gidam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(639, 1, 7, 'Gobra Nawapara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(640, 1, 7, 'Gogaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(641, 1, 7, 'Hatkachora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(642, 1, 7, 'Jagdalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(643, 1, 7, 'Jamui', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(644, 1, 7, 'Jashpurnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(645, 1, 7, 'Jhagrakhand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(646, 1, 7, 'Kanker', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(647, 1, 7, 'Katghora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(648, 1, 7, 'Kawardha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(649, 1, 7, 'Khairagarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(650, 1, 7, 'Khamhria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(651, 1, 7, 'Kharod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(652, 1, 7, 'Kharsia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(653, 1, 7, 'Khonga Pani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(654, 1, 7, 'Kirandu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(655, 1, 7, 'Kirandul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(656, 1, 7, 'Kohka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(657, 1, 7, 'Kondagaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(658, 1, 7, 'Korba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(659, 1, 7, 'Korea', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(660, 1, 7, 'Koria Block', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(661, 1, 7, 'Kota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(662, 1, 7, 'Kumhari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(663, 1, 7, 'Kumud Katta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(664, 1, 7, 'Kurasia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(665, 1, 7, 'Kurud', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(666, 1, 7, 'Lingiyadih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(667, 1, 7, 'Lormi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(668, 1, 7, 'Mahasamund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(669, 1, 7, 'Mahendragarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(670, 1, 7, 'Mehmand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(671, 1, 7, 'Mongra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(672, 1, 7, 'Mowa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(673, 1, 7, 'Mungeli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(674, 1, 7, 'Nailajanjgir', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(675, 1, 7, 'Namna Kalan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(676, 1, 7, 'Naya Baradwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(677, 1, 7, 'Pandariya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(678, 1, 7, 'Patan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(679, 1, 7, 'Pathalgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(680, 1, 7, 'Pendra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(681, 1, 7, 'Phunderdihari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(682, 1, 7, 'Pithora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(683, 1, 7, 'Raigarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(684, 1, 7, 'Raipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(685, 1, 7, 'Rajgamar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(686, 1, 7, 'Rajhara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(687, 1, 7, 'Rajnandgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(688, 1, 7, 'Ramanuj Ganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(689, 1, 7, 'Ratanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(690, 1, 7, 'Sakti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(691, 1, 7, 'Saraipali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(692, 1, 7, 'Sarajpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(693, 1, 7, 'Sarangarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(694, 1, 7, 'Shivrinarayan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(695, 1, 7, 'Simga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(696, 1, 7, 'Sirgiti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(697, 1, 7, 'Takhatpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(698, 1, 7, 'Telgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(699, 1, 7, 'Tildanewra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(700, 1, 7, 'Urla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(701, 1, 7, 'Vishrampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(702, 1, 8, 'Amli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(703, 1, 8, 'Silvassa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(704, 1, 9, 'Daman', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(705, 1, 9, 'Diu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(706, 1, 10, 'Delhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(707, 1, 10, 'New Delhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(708, 1, 11, 'Aldona', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(709, 1, 11, 'Altinho', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(710, 1, 11, 'Aquem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(711, 1, 11, 'Arpora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(712, 1, 11, 'Bambolim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(713, 1, 11, 'Bandora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(714, 1, 11, 'Bardez', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(715, 1, 11, 'Benaulim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(716, 1, 11, 'Betora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(717, 1, 11, 'Bicholim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(718, 1, 11, 'Calapor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(719, 1, 11, 'Candolim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(720, 1, 11, 'Caranzalem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(721, 1, 11, 'Carapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(722, 1, 11, 'Chicalim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(723, 1, 11, 'Chimbel', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(724, 1, 11, 'Chinchinim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(725, 1, 11, 'Colvale', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(726, 1, 11, 'Corlim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(727, 1, 11, 'Cortalim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(728, 1, 11, 'Cuncolim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(729, 1, 11, 'Curchorem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(730, 1, 11, 'Curti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(731, 1, 11, 'Davorlim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(732, 1, 11, 'Dona Paula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(733, 1, 11, 'Goa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(734, 1, 11, 'Guirim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(735, 1, 11, 'Jua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(736, 1, 11, 'Kalangat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(737, 1, 11, 'Kankon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(738, 1, 11, 'Kundaim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(739, 1, 11, 'Loutulim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(740, 1, 11, 'Madgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(741, 1, 11, 'Mapusa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(742, 1, 11, 'Margao', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(743, 1, 11, 'Margaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(744, 1, 11, 'Miramar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(745, 1, 11, 'Morjim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(746, 1, 11, 'Mormugao', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(747, 1, 11, 'Navelim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(748, 1, 11, 'Pale', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(749, 1, 11, 'Panaji', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(750, 1, 11, 'Parcem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(751, 1, 11, 'Parra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(752, 1, 11, 'Penha de Franca', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(753, 1, 11, 'Pernem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(754, 1, 11, 'Pilerne', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(755, 1, 11, 'Pissurlem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(756, 1, 11, 'Ponda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(757, 1, 11, 'Porvorim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(758, 1, 11, 'Quepem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(759, 1, 11, 'Queula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(760, 1, 11, 'Raia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(761, 1, 11, 'Reis Magos', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(762, 1, 11, 'Salcette', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(763, 1, 11, 'Saligao', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(764, 1, 11, 'Sancoale', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(765, 1, 11, 'Sanguem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(766, 1, 11, 'Sanquelim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(767, 1, 11, 'Sanvordem', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(768, 1, 11, 'Sao Jose-de-Areal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(769, 1, 11, 'Sattari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(770, 1, 11, 'Serula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(771, 1, 11, 'Sinquerim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(772, 1, 11, 'Siolim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(773, 1, 11, 'Taleigao', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(774, 1, 11, 'Tivim', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(775, 1, 11, 'Valpoi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(776, 1, 11, 'Varca', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(777, 1, 11, 'Vasco', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(778, 1, 11, 'Verna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(779, 1, 12, 'Abrama', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(780, 1, 12, 'Adalaj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(781, 1, 12, 'Adityana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(782, 1, 12, 'Advana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(783, 1, 12, 'Ahmedabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(784, 1, 12, 'Ahwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(785, 1, 12, 'Alang', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(786, 1, 12, 'Ambaji', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(787, 1, 12, 'Ambaliyasan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(788, 1, 12, 'Amod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(789, 1, 12, 'Amreli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(790, 1, 12, 'Amroli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(791, 1, 12, 'Anand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(792, 1, 12, 'Andada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(793, 1, 12, 'Anjar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(794, 1, 12, 'Anklav', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(795, 1, 12, 'Ankleshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(796, 1, 12, 'Anklesvar INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(797, 1, 12, 'Antaliya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(798, 1, 12, 'Arambhada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(799, 1, 12, 'Asarma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(800, 1, 12, 'Atul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(801, 1, 12, 'Babra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(802, 1, 12, 'Bag-e-Firdosh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(803, 1, 12, 'Bagasara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(804, 1, 12, 'Bahadarpar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(805, 1, 12, 'Bajipura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(806, 1, 12, 'Bajva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(807, 1, 12, 'Balasinor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(808, 1, 12, 'Banaskantha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(809, 1, 12, 'Bansda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(810, 1, 12, 'Bantva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(811, 1, 12, 'Bardoli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(812, 1, 12, 'Barwala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(813, 1, 12, 'Bayad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(814, 1, 12, 'Bechar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(815, 1, 12, 'Bedi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(816, 1, 12, 'Beyt', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(817, 1, 12, 'Bhachau', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(818, 1, 12, 'Bhanvad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(819, 1, 12, 'Bharuch', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(820, 1, 12, 'Bharuch INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(821, 1, 12, 'Bhavnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(822, 1, 12, 'Bhayavadar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(823, 1, 12, 'Bhestan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(824, 1, 12, 'Bhuj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(825, 1, 12, 'Bilimora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(826, 1, 12, 'Bilkha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(827, 1, 12, 'Billimora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(828, 1, 12, 'Bodakdev', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(829, 1, 12, 'Bodeli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(830, 1, 12, 'Bopal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(831, 1, 12, 'Boria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(832, 1, 12, 'Boriavi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(833, 1, 12, 'Borsad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(834, 1, 12, 'Botad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(835, 1, 12, 'Cambay', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(836, 1, 12, 'Chaklasi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(837, 1, 12, 'Chala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(838, 1, 12, 'Chalala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(839, 1, 12, 'Chalthan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(840, 1, 12, 'Chanasma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(841, 1, 12, 'Chandisar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(842, 1, 12, 'Chandkheda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(843, 1, 12, 'Chanod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(844, 1, 12, 'Chaya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(845, 1, 12, 'Chenpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(846, 1, 12, 'Chhapi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(847, 1, 12, 'Chhaprabhatha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(848, 1, 12, 'Chhatral', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(849, 1, 12, 'Chhota Udepur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(850, 1, 12, 'Chikhli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(851, 1, 12, 'Chiloda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(852, 1, 12, 'Chorvad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(853, 1, 12, 'Chotila', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(854, 1, 12, 'Dabhoi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(855, 1, 12, 'Dadara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(856, 1, 12, 'Dahod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(857, 1, 12, 'Dakor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(858, 1, 12, 'Damnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(859, 1, 12, 'Deesa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(860, 1, 12, 'Delvada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(861, 1, 12, 'Devgadh Baria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(862, 1, 12, 'Devsar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(863, 1, 12, 'Dhandhuka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(864, 1, 12, 'Dhanera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(865, 1, 12, 'Dhangdhra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(866, 1, 12, 'Dhansura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(867, 1, 12, 'Dharampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(868, 1, 12, 'Dhari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(869, 1, 12, 'Dhola', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(870, 1, 12, 'Dholka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(871, 1, 12, 'Dholka Rural', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(872, 1, 12, 'Dhoraji', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(873, 1, 12, 'Dhrangadhra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(874, 1, 12, 'Dhrol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(875, 1, 12, 'Dhuva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(876, 1, 12, 'Dhuwaran', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(877, 1, 12, 'Digvijaygram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(878, 1, 12, 'Disa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(879, 1, 12, 'Dungar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(880, 1, 12, 'Dungarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(881, 1, 12, 'Dungra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(882, 1, 12, 'Dwarka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(883, 1, 12, 'Flelanganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(884, 1, 12, 'GSFC Complex', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(885, 1, 12, 'Gadhda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(886, 1, 12, 'Gandevi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(887, 1, 12, 'Gandhidham', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(888, 1, 12, 'Gandhinagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(889, 1, 12, 'Gariadhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(890, 1, 12, 'Ghogha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(891, 1, 12, 'Godhra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(892, 1, 12, 'Gondal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(893, 1, 12, 'Hajira INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(894, 1, 12, 'Halol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(895, 1, 12, 'Halvad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(896, 1, 12, 'Hansot', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(897, 1, 12, 'Harij', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(898, 1, 12, 'Himatnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(899, 1, 12, 'Ichchhapor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(900, 1, 12, 'Idar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(901, 1, 12, 'Jafrabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(902, 1, 12, 'Jalalpore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(903, 1, 12, 'Jambusar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(904, 1, 12, 'Jamjodhpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(905, 1, 12, 'Jamnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(906, 1, 12, 'Jasdan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(907, 1, 12, 'Jawaharnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(908, 1, 12, 'Jetalsar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(909, 1, 12, 'Jetpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(910, 1, 12, 'Jodiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(911, 1, 12, 'Joshipura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(912, 1, 12, 'Junagadh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(913, 1, 12, 'Kadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(914, 1, 12, 'Kadodara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(915, 1, 12, 'Kalavad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(916, 1, 12, 'Kali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(917, 1, 12, 'Kaliawadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(918, 1, 12, 'Kalol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(919, 1, 12, 'Kalol INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(920, 1, 12, 'Kandla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(921, 1, 12, 'Kanjari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(922, 1, 12, 'Kanodar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(923, 1, 12, 'Kapadwanj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(924, 1, 12, 'Karachiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(925, 1, 12, 'Karamsad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(926, 1, 12, 'Karjan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(927, 1, 12, 'Kathial', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(928, 1, 12, 'Kathor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(929, 1, 12, 'Katpar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(930, 1, 12, 'Kavant', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(931, 1, 12, 'Keshod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(932, 1, 12, 'Kevadiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(933, 1, 12, 'Khambhaliya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(934, 1, 12, 'Khambhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(935, 1, 12, 'Kharaghoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(936, 1, 12, 'Khed Brahma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(937, 1, 12, 'Kheda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(938, 1, 12, 'Kheralu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(939, 1, 12, 'Kodinar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(940, 1, 12, 'Kosamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(941, 1, 12, 'Kundla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(942, 1, 12, 'Kutch', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(943, 1, 12, 'Kutiyana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(944, 1, 12, 'Lakhtar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(945, 1, 12, 'Lalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(946, 1, 12, 'Lambha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(947, 1, 12, 'Lathi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(948, 1, 12, 'Limbdi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(949, 1, 12, 'Limla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(950, 1, 12, 'Lunavada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(951, 1, 12, 'Madhapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(952, 1, 12, 'Maflipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(953, 1, 12, 'Mahemdavad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(954, 1, 12, 'Mahudha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(955, 1, 12, 'Mahuva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(956, 1, 12, 'Mahuvar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(957, 1, 12, 'Makarba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(958, 1, 12, 'Makarpura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(959, 1, 12, 'Makassar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(960, 1, 12, 'Maktampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(961, 1, 12, 'Malia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(962, 1, 12, 'Malpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(963, 1, 12, 'Manavadar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(964, 1, 12, 'Mandal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(965, 1, 12, 'Mandvi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(966, 1, 12, 'Mangrol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(967, 1, 12, 'Mansa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(968, 1, 12, 'Meghraj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(969, 1, 12, 'Mehsana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(970, 1, 12, 'Mendarla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(971, 1, 12, 'Mithapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(972, 1, 12, 'Modasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(973, 1, 12, 'Mogravadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(974, 1, 12, 'Morbi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(975, 1, 12, 'Morvi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(976, 1, 12, 'Mundra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(977, 1, 12, 'Nadiad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(978, 1, 12, 'Naliya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(979, 1, 12, 'Nanakvada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(980, 1, 12, 'Nandej', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(981, 1, 12, 'Nandesari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(982, 1, 12, 'Nandesari INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(983, 1, 12, 'Naroda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(984, 1, 12, 'Navagadh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(985, 1, 12, 'Navagam Ghed', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(986, 1, 12, 'Navsari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(987, 1, 12, 'Ode', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(988, 1, 12, 'Okaf', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(989, 1, 12, 'Okha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(990, 1, 12, 'Olpad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(991, 1, 12, 'Paddhari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(992, 1, 12, 'Padra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(993, 1, 12, 'Palanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(994, 1, 12, 'Palej', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(995, 1, 12, 'Pali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(996, 1, 12, 'Palitana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(997, 1, 12, 'Paliyad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(998, 1, 12, 'Pandesara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(999, 1, 12, 'Panoli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1000, 1, 12, 'Pardi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1001, 1, 12, 'Parnera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1002, 1, 12, 'Parvat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1003, 1, 12, 'Patan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1004, 1, 12, 'Patdi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1005, 1, 12, 'Petlad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1006, 1, 12, 'Petrochemical Complex', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1007, 1, 12, 'Porbandar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1008, 1, 12, 'Prantij', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1009, 1, 12, 'Radhanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1010, 1, 12, 'Raiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1011, 1, 12, 'Rajkot', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1012, 1, 12, 'Rajpipla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1013, 1, 12, 'Rajula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1014, 1, 12, 'Ramod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1015, 1, 12, 'Ranavav', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1016, 1, 12, 'Ranoli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1017, 1, 12, 'Rapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1018, 1, 12, 'Sahij', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1019, 1, 12, 'Salaya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1020, 1, 12, 'Sanand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1021, 1, 12, 'Sankheda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1022, 1, 12, 'Santrampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1023, 1, 12, 'Saribujrang', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1024, 1, 12, 'Sarigam INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1025, 1, 12, 'Sayan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1026, 1, 12, 'Sayla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1027, 1, 12, 'Shahpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1028, 1, 12, 'Shahwadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1029, 1, 12, 'Shapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1030, 1, 12, 'Shivrajpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1031, 1, 12, 'Siddhapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1032, 1, 12, 'Sidhpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1033, 1, 12, 'Sihor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1034, 1, 12, 'Sika', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1035, 1, 12, 'Singarva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1036, 1, 12, 'Sinor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1037, 1, 12, 'Sojitra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1038, 1, 12, 'Sola', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1039, 1, 12, 'Songadh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1040, 1, 12, 'Suraj Karadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1041, 1, 12, 'Surat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1042, 1, 12, 'Surendranagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1043, 1, 12, 'Talaja', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1044, 1, 12, 'Talala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1045, 1, 12, 'Talod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1046, 1, 12, 'Tankara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1047, 1, 12, 'Tarsali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1048, 1, 12, 'Thangadh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1049, 1, 12, 'Tharad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1050, 1, 12, 'Thasra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1051, 1, 12, 'Udyognagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1052, 1, 12, 'Ukai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1053, 1, 12, 'Umbergaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1054, 1, 12, 'Umbergaon INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1055, 1, 12, 'Umrala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1056, 1, 12, 'Umreth', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1057, 1, 12, 'Un', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1058, 1, 12, 'Una', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1059, 1, 12, 'Unjha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1060, 1, 12, 'Upleta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1061, 1, 12, 'Utran', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1062, 1, 12, 'Uttarsanda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1063, 1, 12, 'V.U. Nagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1064, 1, 12, 'V.V. Nagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1065, 1, 12, 'Vadia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1066, 1, 12, 'Vadla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1067, 1, 12, 'Vadnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1068, 1, 12, 'Vadodara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1069, 1, 12, 'Vaghodia INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1070, 1, 12, 'Valbhipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1071, 1, 12, 'Vallabh Vidyanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1072, 1, 12, 'Valsad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1073, 1, 12, 'Valsad INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1074, 1, 12, 'Vanthali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1075, 1, 12, 'Vapi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1076, 1, 12, 'Vapi INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1077, 1, 12, 'Vartej', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1078, 1, 12, 'Vasad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1079, 1, 12, 'Vasna Borsad INA', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1080, 1, 12, 'Vaso', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1081, 1, 12, 'Veraval', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1082, 1, 12, 'Vidyanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1083, 1, 12, 'Vijalpor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1084, 1, 12, 'Vijapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1085, 1, 12, 'Vinchhiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1086, 1, 12, 'Vinzol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1087, 1, 12, 'Virpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1088, 1, 12, 'Visavadar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
INSERT INTO `cities` (`id`, `countryId`, `stateId`, `name`, `TimeZone`, `Code`, `type`, `isActive`, `created`, `modified`) VALUES
(1089, 1, 12, 'Visnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1090, 1, 12, 'Vyara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1091, 1, 12, 'Wadhwan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1092, 1, 12, 'Waghai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1093, 1, 12, 'Waghodia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1094, 1, 12, 'Wankaner', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1095, 1, 12, 'Zalod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1096, 1, 13, 'Ambala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1097, 1, 13, 'Ambala Cantt', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1098, 1, 13, 'Asan Khurd', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1099, 1, 13, 'Asandh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1100, 1, 13, 'Ateli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1101, 1, 13, 'Babiyal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1102, 1, 13, 'Bahadurgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1103, 1, 13, 'Ballabgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1104, 1, 13, 'Barwala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1105, 1, 13, 'Bawal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1106, 1, 13, 'Bawani Khera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1107, 1, 13, 'Beri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1108, 1, 13, 'Bhiwani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1109, 1, 13, 'Bilaspur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1110, 1, 13, 'Buria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1111, 1, 13, 'Charkhi Dadri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1112, 1, 13, 'Chhachhrauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1113, 1, 13, 'Chita', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1114, 1, 13, 'Dabwali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1115, 1, 13, 'Dharuhera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1116, 1, 13, 'Dundahera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1117, 1, 13, 'Ellenabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1118, 1, 13, 'Farakhpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1119, 1, 13, 'Faridabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1120, 1, 13, 'Farrukhnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1121, 1, 13, 'Fatehabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1122, 1, 13, 'Firozpur Jhirka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1123, 1, 13, 'Gannaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1124, 1, 13, 'Ghraunda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1125, 1, 13, 'Gohana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1126, 1, 13, 'Gurgaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1127, 1, 13, 'Haileymandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1128, 1, 13, 'Hansi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1129, 1, 13, 'Hasanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1130, 1, 13, 'Hathin', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1131, 1, 13, 'Hisar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1132, 1, 13, 'Hissar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1133, 1, 13, 'Hodal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1134, 1, 13, 'Indri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1135, 1, 13, 'Jagadhri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1136, 1, 13, 'Jakhal Mandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1137, 1, 13, 'Jhajjar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1138, 1, 13, 'Jind', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1139, 1, 13, 'Julana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1140, 1, 13, 'Kaithal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1141, 1, 13, 'Kalanur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1142, 1, 13, 'Kalanwali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1143, 1, 13, 'Kalayat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1144, 1, 13, 'Kalka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1145, 1, 13, 'Kanina', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1146, 1, 13, 'Kansepur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1147, 1, 13, 'Kardhan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1148, 1, 13, 'Karnal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1149, 1, 13, 'Kharkhoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1150, 1, 13, 'Kheri Sampla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1151, 1, 13, 'Kundli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1152, 1, 13, 'Kurukshetra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1153, 1, 13, 'Ladrawan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1154, 1, 13, 'Ladwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1155, 1, 13, 'Loharu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1156, 1, 13, 'Maham', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1157, 1, 13, 'Mahendragarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1158, 1, 13, 'Mustafabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1159, 1, 13, 'Nagai Chaudhry', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1160, 1, 13, 'Narayangarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1161, 1, 13, 'Narnaul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1162, 1, 13, 'Narnaund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1163, 1, 13, 'Narwana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1164, 1, 13, 'Nilokheri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1165, 1, 13, 'Nuh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1166, 1, 13, 'Palwal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1167, 1, 13, 'Panchkula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1168, 1, 13, 'Panipat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1169, 1, 13, 'Panipat Taraf Ansar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1170, 1, 13, 'Panipat Taraf Makhdum Zadgan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1171, 1, 13, 'Panipat Taraf Rajputan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1172, 1, 13, 'Pehowa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1173, 1, 13, 'Pinjaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1174, 1, 13, 'Punahana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1175, 1, 13, 'Pundri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1176, 1, 13, 'Radaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1177, 1, 13, 'Raipur Rani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1178, 1, 13, 'Rania', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1179, 1, 13, 'Ratiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1180, 1, 13, 'Rewari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1181, 1, 13, 'Rohtak', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1182, 1, 13, 'Ropar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1183, 1, 13, 'Sadauri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1184, 1, 13, 'Safidon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1185, 1, 13, 'Samalkha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1186, 1, 13, 'Sankhol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1187, 1, 13, 'Sasauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1188, 1, 13, 'Shahabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1189, 1, 13, 'Sirsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1190, 1, 13, 'Siwani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1191, 1, 13, 'Sohna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1192, 1, 13, 'Sonipat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1193, 1, 13, 'Sukhrali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1194, 1, 13, 'Taoru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1195, 1, 13, 'Taraori', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1196, 1, 13, 'Tauru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1197, 1, 13, 'Thanesar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1198, 1, 13, 'Tilpat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1199, 1, 13, 'Tohana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1200, 1, 13, 'Tosham', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1201, 1, 13, 'Uchana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1202, 1, 13, 'Uklana Mandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1203, 1, 13, 'Uncha Siwana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1204, 1, 13, 'Yamunanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1205, 1, 14, 'Arki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1206, 1, 14, 'Baddi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1207, 1, 14, 'Bakloh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1208, 1, 14, 'Banjar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1209, 1, 14, 'Bhota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1210, 1, 14, 'Bhuntar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1211, 1, 14, 'Bilaspur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1212, 1, 14, 'Chamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1213, 1, 14, 'Chaupal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1214, 1, 14, 'Chuari Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1215, 1, 14, 'Dagshai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1216, 1, 14, 'Dalhousie', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1217, 1, 14, 'Dalhousie Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1218, 1, 14, 'Damtal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1219, 1, 14, 'Daulatpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1220, 1, 14, 'Dera Gopipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1221, 1, 14, 'Dhalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1222, 1, 14, 'Dharamshala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1223, 1, 14, 'Gagret', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1224, 1, 14, 'Ghamarwin', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1225, 1, 14, 'Hamirpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1226, 1, 14, 'Jawala Mukhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1227, 1, 14, 'Jogindarnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1228, 1, 14, 'Jubbal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1229, 1, 14, 'Jutogh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1230, 1, 14, 'Kala Amb', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1231, 1, 14, 'Kalpa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1232, 1, 14, 'Kangra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1233, 1, 14, 'Kasauli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1234, 1, 14, 'Kot Khai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1235, 1, 14, 'Kullu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1236, 1, 14, 'Kulu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1237, 1, 14, 'Manali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1238, 1, 14, 'Mandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1239, 1, 14, 'Mant Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1240, 1, 14, 'Mehatpur Basdehra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1241, 1, 14, 'Nadaun', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1242, 1, 14, 'Nagrota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1243, 1, 14, 'Nahan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1244, 1, 14, 'Naina Devi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1245, 1, 14, 'Nalagarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1246, 1, 14, 'Narkanda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1247, 1, 14, 'Nurpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1248, 1, 14, 'Palampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1249, 1, 14, 'Pandoh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1250, 1, 14, 'Paonta Sahib', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1251, 1, 14, 'Parwanoo', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1252, 1, 14, 'Parwanu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1253, 1, 14, 'Rajgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1254, 1, 14, 'Rampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1255, 1, 14, 'Rawalsar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1256, 1, 14, 'Rohru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1257, 1, 14, 'Sabathu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1258, 1, 14, 'Santokhgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1259, 1, 14, 'Sarahan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1260, 1, 14, 'Sarka Ghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1261, 1, 14, 'Seoni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1262, 1, 14, 'Shimla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1263, 1, 14, 'Sirmaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1264, 1, 14, 'Solan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1265, 1, 14, 'Solon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1266, 1, 14, 'Sundarnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1267, 1, 14, 'Sundernagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1268, 1, 14, 'Talai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1269, 1, 14, 'Theog', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1270, 1, 14, 'Tira Sujanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1271, 1, 14, 'Una', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1272, 1, 14, 'Yol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1273, 1, 15, 'Achabal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1274, 1, 15, 'Akhnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1275, 1, 15, 'Anantnag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1276, 1, 15, 'Arnia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1277, 1, 15, 'Awantipora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1278, 1, 15, 'Badami Bagh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1279, 1, 15, 'Bandipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1280, 1, 15, 'Banihal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1281, 1, 15, 'Baramula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1282, 1, 15, 'Baramulla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1283, 1, 15, 'Bari Brahmana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1284, 1, 15, 'Bashohli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1285, 1, 15, 'Batote', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1286, 1, 15, 'Bhaderwah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1287, 1, 15, 'Bijbiara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1288, 1, 15, 'Billawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1289, 1, 15, 'Birwah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1290, 1, 15, 'Bishna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1291, 1, 15, 'Budgam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1292, 1, 15, 'Charari Sharief', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1293, 1, 15, 'Chenani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1294, 1, 15, 'Doda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1295, 1, 15, 'Duru-Verinag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1296, 1, 15, 'Gandarbat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1297, 1, 15, 'Gho Manhasan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1298, 1, 15, 'Gorah Salathian', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1299, 1, 15, 'Gulmarg', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1300, 1, 15, 'Hajan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1301, 1, 15, 'Handwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1302, 1, 15, 'Hiranagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1303, 1, 15, 'Jammu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1304, 1, 15, 'Jammu Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1305, 1, 15, 'Jammu Tawi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1306, 1, 15, 'Jourian', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1307, 1, 15, 'Kargil', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1308, 1, 15, 'Kathua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1309, 1, 15, 'Katra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1310, 1, 15, 'Khan Sahib', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1311, 1, 15, 'Khour', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1312, 1, 15, 'Khrew', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1313, 1, 15, 'Kishtwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1314, 1, 15, 'Kud', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1315, 1, 15, 'Kukernag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1316, 1, 15, 'Kulgam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1317, 1, 15, 'Kunzer', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1318, 1, 15, 'Kupwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1319, 1, 15, 'Lakhenpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1320, 1, 15, 'Leh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1321, 1, 15, 'Magam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1322, 1, 15, 'Mattan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1323, 1, 15, 'Naushehra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1324, 1, 15, 'Pahalgam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1325, 1, 15, 'Pampore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1326, 1, 15, 'Parole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1327, 1, 15, 'Pattan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1328, 1, 15, 'Pulwama', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1329, 1, 15, 'Punch', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1330, 1, 15, 'Qazigund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1331, 1, 15, 'Rajauri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1332, 1, 15, 'Ramban', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1333, 1, 15, 'Ramgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1334, 1, 15, 'Ramnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1335, 1, 15, 'Ranbirsingh Pora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1336, 1, 15, 'Reasi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1337, 1, 15, 'Rehambal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1338, 1, 15, 'Samba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1339, 1, 15, 'Shupiyan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1340, 1, 15, 'Sopur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1341, 1, 15, 'Srinagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1342, 1, 15, 'Sumbal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1343, 1, 15, 'Sunderbani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1344, 1, 15, 'Talwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1345, 1, 15, 'Thanamandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1346, 1, 15, 'Tral', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1347, 1, 15, 'Udhampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1348, 1, 15, 'Uri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1349, 1, 15, 'Vijaypur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1350, 1, 16, 'Adityapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1351, 1, 16, 'Amlabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1352, 1, 16, 'Angarpathar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1353, 1, 16, 'Ara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1354, 1, 16, 'Babua Kalan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1355, 1, 16, 'Bagbahra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1356, 1, 16, 'Baliapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1357, 1, 16, 'Baliari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1358, 1, 16, 'Balkundra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1359, 1, 16, 'Bandhgora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1360, 1, 16, 'Barajamda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1361, 1, 16, 'Barhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1362, 1, 16, 'Barka Kana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1363, 1, 16, 'Barki Saraiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1364, 1, 16, 'Barughutu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1365, 1, 16, 'Barwadih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1366, 1, 16, 'Basaria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1367, 1, 16, 'Basukinath', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1368, 1, 16, 'Bermo', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1369, 1, 16, 'Bhagatdih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1370, 1, 16, 'Bhaurah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1371, 1, 16, 'Bhojudih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1372, 1, 16, 'Bhuli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1373, 1, 16, 'Bokaro', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1374, 1, 16, 'Borio Bazar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1375, 1, 16, 'Bundu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1376, 1, 16, 'Chaibasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1377, 1, 16, 'Chaitudih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1378, 1, 16, 'Chakradharpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1379, 1, 16, 'Chakulia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1380, 1, 16, 'Chandaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1381, 1, 16, 'Chandil', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1382, 1, 16, 'Chandrapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1383, 1, 16, 'Chas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1384, 1, 16, 'Chatra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1385, 1, 16, 'Chhatatanr', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1386, 1, 16, 'Chhotaputki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1387, 1, 16, 'Chiria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1388, 1, 16, 'Chirkunda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1389, 1, 16, 'Churi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1390, 1, 16, 'Daltenganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1391, 1, 16, 'Danguwapasi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1392, 1, 16, 'Dari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1393, 1, 16, 'Deoghar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1394, 1, 16, 'Deorikalan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1395, 1, 16, 'Devghar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1396, 1, 16, 'Dhanbad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1397, 1, 16, 'Dhanwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1398, 1, 16, 'Dhaunsar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1399, 1, 16, 'Dugda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1400, 1, 16, 'Dumarkunda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1401, 1, 16, 'Dumka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1402, 1, 16, 'Egarkunr', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1403, 1, 16, 'Gadhra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1404, 1, 16, 'Garwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1405, 1, 16, 'Ghatsila', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1406, 1, 16, 'Ghorabandha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1407, 1, 16, 'Gidi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1408, 1, 16, 'Giridih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1409, 1, 16, 'Gobindpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1410, 1, 16, 'Godda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1411, 1, 16, 'Godhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1412, 1, 16, 'Golphalbari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1413, 1, 16, 'Gomoh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1414, 1, 16, 'Gua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1415, 1, 16, 'Gumia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1416, 1, 16, 'Gumla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1417, 1, 16, 'Haludbani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1418, 1, 16, 'Hazaribag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1419, 1, 16, 'Hesla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1420, 1, 16, 'Husainabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1421, 1, 16, 'Isri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1422, 1, 16, 'Jadugora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1423, 1, 16, 'Jagannathpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1424, 1, 16, 'Jamadoba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1425, 1, 16, 'Jamshedpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1426, 1, 16, 'Jamtara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1427, 1, 16, 'Jarangdih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1428, 1, 16, 'Jaridih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1429, 1, 16, 'Jasidih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1430, 1, 16, 'Jena', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1431, 1, 16, 'Jharia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1432, 1, 16, 'Jharia Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1433, 1, 16, 'Jhinkpani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1434, 1, 16, 'Jhumri Tilaiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1435, 1, 16, 'Jorapokhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1436, 1, 16, 'Jugsalai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1437, 1, 16, 'Kailudih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1438, 1, 16, 'Kalikapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1439, 1, 16, 'Kandra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1440, 1, 16, 'Kanke', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1441, 1, 16, 'Katras', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1442, 1, 16, 'Kedla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1443, 1, 16, 'Kenduadih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1444, 1, 16, 'Kharkhari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1445, 1, 16, 'Kharsawan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1446, 1, 16, 'Khelari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1447, 1, 16, 'Khunti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1448, 1, 16, 'Kiri Buru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1449, 1, 16, 'Kiriburu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1450, 1, 16, 'Kodarma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1451, 1, 16, 'Kuju', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1452, 1, 16, 'Kurpania', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1453, 1, 16, 'Kustai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1454, 1, 16, 'Lakarka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1455, 1, 16, 'Lapanga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1456, 1, 16, 'Latehar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1457, 1, 16, 'Lohardaga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1458, 1, 16, 'Loiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1459, 1, 16, 'Loyabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1460, 1, 16, 'Madhupur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1461, 1, 16, 'Mahesh Mundi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1462, 1, 16, 'Maithon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1463, 1, 16, 'Malkera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1464, 1, 16, 'Mango', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1465, 1, 16, 'Manoharpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1466, 1, 16, 'Marma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1467, 1, 16, 'Meghahatuburu Forest village', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1468, 1, 16, 'Mera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1469, 1, 16, 'Meru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1470, 1, 16, 'Mihijam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1471, 1, 16, 'Mugma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1472, 1, 16, 'Muri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1473, 1, 16, 'Mushabani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1474, 1, 16, 'Nagri Kalan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1475, 1, 16, 'Netarhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1476, 1, 16, 'Nirsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1477, 1, 16, 'Noamundi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1478, 1, 16, 'Okni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1479, 1, 16, 'Orla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1480, 1, 16, 'Pakaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1481, 1, 16, 'Palamau', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1482, 1, 16, 'Palawa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1483, 1, 16, 'Panchet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1484, 1, 16, 'Panrra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1485, 1, 16, 'Paratdih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1486, 1, 16, 'Pathardih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1487, 1, 16, 'Patratu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1488, 1, 16, 'Phusro', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1489, 1, 16, 'Pondar Kanali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1490, 1, 16, 'Rajmahal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1491, 1, 16, 'Ramgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1492, 1, 16, 'Ranchi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1493, 1, 16, 'Ray', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1494, 1, 16, 'Rehla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1495, 1, 16, 'Religara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1496, 1, 16, 'Rohraband', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1497, 1, 16, 'Sahibganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1498, 1, 16, 'Sahnidih', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1499, 1, 16, 'Saraidhela', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1500, 1, 16, 'Saraikela', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1501, 1, 16, 'Sarjamda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1502, 1, 16, 'Saunda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1503, 1, 16, 'Sewai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1504, 1, 16, 'Sijhua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1505, 1, 16, 'Sijua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1506, 1, 16, 'Simdega', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1507, 1, 16, 'Sindari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1508, 1, 16, 'Sinduria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1509, 1, 16, 'Sini', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1510, 1, 16, 'Sirka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1511, 1, 16, 'Siuliban', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1512, 1, 16, 'Surubera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1513, 1, 16, 'Tati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1514, 1, 16, 'Tenudam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1515, 1, 16, 'Tisra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1516, 1, 16, 'Topa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1517, 1, 16, 'Topchanchi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1518, 1, 17, 'Adityanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1519, 1, 17, 'Adityapatna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1520, 1, 17, 'Afzalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1521, 1, 17, 'Ajjampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1522, 1, 17, 'Aland', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1523, 1, 17, 'Almatti Sitimani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1524, 1, 17, 'Alnavar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1525, 1, 17, 'Alur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1526, 1, 17, 'Ambikanagara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1527, 1, 17, 'Anekal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1528, 1, 17, 'Ankola', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1529, 1, 17, 'Annigeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1530, 1, 17, 'Arkalgud', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1531, 1, 17, 'Arsikere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1532, 1, 17, 'Athni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1533, 1, 17, 'Aurad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1534, 1, 17, 'Badagavettu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1535, 1, 17, 'Badami', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1536, 1, 17, 'Bagalkot', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1537, 1, 17, 'Bagepalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1538, 1, 17, 'Bailhongal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1539, 1, 17, 'Baindur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1540, 1, 17, 'Bajala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1541, 1, 17, 'Bajpe', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1542, 1, 17, 'Banavar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1543, 1, 17, 'Bangarapet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1544, 1, 17, 'Bankapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1545, 1, 17, 'Bannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1546, 1, 17, 'Bantwal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1547, 1, 17, 'Basavakalyan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1548, 1, 17, 'Basavana Bagevadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1549, 1, 17, 'Belagula', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1550, 1, 17, 'Belakavadiq', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1551, 1, 17, 'Belgaum', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1552, 1, 17, 'Belgaum Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1553, 1, 17, 'Bellary', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1554, 1, 17, 'Belluru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1555, 1, 17, 'Beltangadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1556, 1, 17, 'Belur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1557, 1, 17, 'Belvata', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1558, 1, 17, 'Bengaluru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1559, 1, 17, 'Bhadravati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1560, 1, 17, 'Bhalki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1561, 1, 17, 'Bhatkal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1562, 1, 17, 'Bhimarayanagudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1563, 1, 17, 'Bhogadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1564, 1, 17, 'Bidar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1565, 1, 17, 'Bijapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1566, 1, 17, 'Bilgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1567, 1, 17, 'Birur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1568, 1, 17, 'Bommanahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1569, 1, 17, 'Bommasandra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1570, 1, 17, 'Byadgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1571, 1, 17, 'Byatarayanapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1572, 1, 17, 'Chakranagar Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1573, 1, 17, 'Challakere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1574, 1, 17, 'Chamrajnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1575, 1, 17, 'Chamundi Betta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1576, 1, 17, 'Channagiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1577, 1, 17, 'Channapatna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1578, 1, 17, 'Channarayapatna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1579, 1, 17, 'Chickballapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1580, 1, 17, 'Chik Ballapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1581, 1, 17, 'Chikkaballapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1582, 1, 17, 'Chikmagalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1583, 1, 17, 'Chiknayakanhalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1584, 1, 17, 'Chikodi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1585, 1, 17, 'Chincholi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1586, 1, 17, 'Chintamani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1587, 1, 17, 'Chitaguppa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1588, 1, 17, 'Chitapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1589, 1, 17, 'Chitradurga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1590, 1, 17, 'Coorg', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1591, 1, 17, 'Dandeli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1592, 1, 17, 'Dargajogihalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1593, 1, 17, 'Dasarahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1594, 1, 17, 'Davangere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1595, 1, 17, 'Devadurga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1596, 1, 17, 'Devagiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1597, 1, 17, 'Devanhalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1598, 1, 17, 'Dharwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1599, 1, 17, 'Dhupdal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1600, 1, 17, 'Dod Ballapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1601, 1, 17, 'Donimalai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1602, 1, 17, 'Gadag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1603, 1, 17, 'Gajendragarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1604, 1, 17, 'Ganeshgudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1605, 1, 17, 'Gangawati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1606, 1, 17, 'Gangoli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1607, 1, 17, 'Gauribidanur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1608, 1, 17, 'Gokak', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1609, 1, 17, 'Gokak Falls', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1610, 1, 17, 'Gonikoppal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1611, 1, 17, 'Gorur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1612, 1, 17, 'Gottikere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1613, 1, 17, 'Gubbi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1614, 1, 17, 'Gudibanda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1615, 1, 17, 'Gulbarga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1616, 1, 17, 'Guledgudda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1617, 1, 17, 'Gundlupet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1618, 1, 17, 'Gurmatkal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1619, 1, 17, 'Haliyal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1620, 1, 17, 'Hangal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1621, 1, 17, 'Harihar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1622, 1, 17, 'Harpanahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1623, 1, 17, 'Hassan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1624, 1, 17, 'Hatti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
INSERT INTO `cities` (`id`, `countryId`, `stateId`, `name`, `TimeZone`, `Code`, `type`, `isActive`, `created`, `modified`) VALUES
(1625, 1, 17, 'Hatti Gold Mines', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1626, 1, 17, 'Haveri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1627, 1, 17, 'Hebbagodi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1628, 1, 17, 'Hebbalu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1629, 1, 17, 'Hebri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1630, 1, 17, 'Heggadadevanakote', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1631, 1, 17, 'Herohalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1632, 1, 17, 'Hidkal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1633, 1, 17, 'Hindalgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1634, 1, 17, 'Hirekerur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1635, 1, 17, 'Hiriyur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1636, 1, 17, 'Holalkere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1637, 1, 17, 'Hole Narsipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1638, 1, 17, 'Homnabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1639, 1, 17, 'Honavar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1640, 1, 17, 'Honnali', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1641, 1, 17, 'Hosakote', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1642, 1, 17, 'Hosanagara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1643, 1, 17, 'Hosangadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1644, 1, 17, 'Hosdurga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1645, 1, 17, 'Hoskote', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1646, 1, 17, 'Hospet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1647, 1, 17, 'Hubli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1648, 1, 17, 'Hukeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1649, 1, 17, 'Hunasagi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1650, 1, 17, 'Hunasamaranahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1651, 1, 17, 'Hungund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1652, 1, 17, 'Hunsur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1653, 1, 17, 'Huvina Hadagalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1654, 1, 17, 'Ilkal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1655, 1, 17, 'Indi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1656, 1, 17, 'Jagalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1657, 1, 17, 'Jamkhandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1658, 1, 17, 'Jevargi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1659, 1, 17, 'Jog Falls', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1660, 1, 17, 'Kabini Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1661, 1, 17, 'Kadur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1662, 1, 17, 'Kalghatgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1663, 1, 17, 'Kamalapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1664, 1, 17, 'Kampli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1665, 1, 17, 'Kanakapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1666, 1, 17, 'Kangrali BK', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1667, 1, 17, 'Kangrali KH', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1668, 1, 17, 'Kannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1669, 1, 17, 'Karkala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1670, 1, 17, 'Karwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1671, 1, 17, 'Kemminja', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1672, 1, 17, 'Kengeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1673, 1, 17, 'Kerur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1674, 1, 17, 'Khanapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1675, 1, 17, 'Kodigenahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1676, 1, 17, 'Kodiyal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1677, 1, 17, 'Kodlipet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1678, 1, 17, 'Kolar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1679, 1, 17, 'Kollegal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1680, 1, 17, 'Konanakunte', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1681, 1, 17, 'Konanur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1682, 1, 17, 'Konnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1683, 1, 17, 'Koppa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1684, 1, 17, 'Koppal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1685, 1, 17, 'Koratagere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1686, 1, 17, 'Kotekara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1687, 1, 17, 'Kothnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1688, 1, 17, 'Kotturu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1689, 1, 17, 'Krishnapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1690, 1, 17, 'Krishnarajanagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1691, 1, 17, 'Krishnarajapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1692, 1, 17, 'Krishnarajasagara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1693, 1, 17, 'Krishnarajpet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1694, 1, 17, 'Kudchi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1695, 1, 17, 'Kudligi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1696, 1, 17, 'Kudremukh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1697, 1, 17, 'Kumsi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1698, 1, 17, 'Kumta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1699, 1, 17, 'Kundapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1700, 1, 17, 'Kundgol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1701, 1, 17, 'Kunigal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1702, 1, 17, 'Kurgunta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1703, 1, 17, 'Kushalnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1704, 1, 17, 'Kushtagi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1705, 1, 17, 'Kyathanahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1706, 1, 17, 'Lakshmeshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1707, 1, 17, 'Lingsugur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1708, 1, 17, 'Londa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1709, 1, 17, 'Maddur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1710, 1, 17, 'Madhugiri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1711, 1, 17, 'Madikeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1712, 1, 17, 'Magadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1713, 1, 17, 'Magod Falls', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1714, 1, 17, 'Mahadeswara Hills', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1715, 1, 17, 'Mahadevapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1716, 1, 17, 'Mahalingpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1717, 1, 17, 'Maisuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1718, 1, 17, 'Maisuru Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1719, 1, 17, 'Malavalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1720, 1, 17, 'Mallar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1721, 1, 17, 'Malpe', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1722, 1, 17, 'Malur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1723, 1, 17, 'Manchenahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1724, 1, 17, 'Mandya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1725, 1, 17, 'Mangalore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1726, 1, 17, 'Mangaluru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1727, 1, 17, 'Manipal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1728, 1, 17, 'Manvi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1729, 1, 17, 'Maski', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1730, 1, 17, 'Mastikatte Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1731, 1, 17, 'Mayakonda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1732, 1, 17, 'Melukote', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1733, 1, 17, 'Molakalmuru', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1734, 1, 17, 'Mudalgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1735, 1, 17, 'Mudbidri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1736, 1, 17, 'Muddebihal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1737, 1, 17, 'Mudgal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1738, 1, 17, 'Mudhol', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1739, 1, 17, 'Mudigere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1740, 1, 17, 'Mudushedde', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1741, 1, 17, 'Mulbagal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1742, 1, 17, 'Mulgund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1743, 1, 17, 'Mulki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1744, 1, 17, 'Mulur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1745, 1, 17, 'Mundargi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1746, 1, 17, 'Mundgod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1747, 1, 17, 'Munirabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1748, 1, 17, 'Munnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1749, 1, 17, 'Murudeshwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1750, 1, 17, 'Mysore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1751, 1, 17, 'Nagamangala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1752, 1, 17, 'Nanjangud', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1753, 1, 17, 'Naragund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1754, 1, 17, 'Narasimharajapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1755, 1, 17, 'Naravi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1756, 1, 17, 'Narayanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1757, 1, 17, 'Naregal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1758, 1, 17, 'Navalgund', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1759, 1, 17, 'Nelmangala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1760, 1, 17, 'Nipani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1761, 1, 17, 'Nitte', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1762, 1, 17, 'Nyamati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1763, 1, 17, 'Padu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1764, 1, 17, 'Pandavapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1765, 1, 17, 'Pattanagere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1766, 1, 17, 'Pavagada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1767, 1, 17, 'Piriyapatna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1768, 1, 17, 'Ponnampet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1769, 1, 17, 'Puttur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1770, 1, 17, 'Rabkavi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1771, 1, 17, 'Raichur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1772, 1, 17, 'Ramanagaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1773, 1, 17, 'Ramdurg', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1774, 1, 17, 'Ranibennur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1775, 1, 17, 'Raybag', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1776, 1, 17, 'Robertsonpet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1777, 1, 17, 'Ron', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1778, 1, 17, 'Sadalgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1779, 1, 17, 'Sagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1780, 1, 17, 'Sakleshpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1781, 1, 17, 'Saligram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1782, 1, 17, 'Sandur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1783, 1, 17, 'Sanivarsante', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1784, 1, 17, 'Sankeshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1785, 1, 17, 'Sargur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1786, 1, 17, 'Sathyamangala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1787, 1, 17, 'Saundatti Yellamma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1788, 1, 17, 'Savanur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1789, 1, 17, 'Sedam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1790, 1, 17, 'Shahabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1791, 1, 17, 'Shahabad A.C.C.', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1792, 1, 17, 'Shahapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1793, 1, 17, 'Shahpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1794, 1, 17, 'Shaktinagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1795, 1, 17, 'Shiggaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1796, 1, 17, 'Shikarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1797, 1, 17, 'Shimoga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1798, 1, 17, 'Shirhatti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1799, 1, 17, 'Shorapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1800, 1, 17, 'Shravanabelagola', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1801, 1, 17, 'Shrirangapattana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1802, 1, 17, 'Siddapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1803, 1, 17, 'Sidlaghatta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1804, 1, 17, 'Sindgi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1805, 1, 17, 'Sindhnur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1806, 1, 17, 'Sira', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1807, 1, 17, 'Sirakoppa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1808, 1, 17, 'Sirsi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1809, 1, 17, 'Siruguppa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1810, 1, 17, 'Someshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1811, 1, 17, 'Somvarpet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1812, 1, 17, 'Sorab', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1813, 1, 17, 'Sringeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1814, 1, 17, 'Srinivaspur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1815, 1, 17, 'Sulya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1816, 1, 17, 'Suntikopa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1817, 1, 17, 'Talikota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1818, 1, 17, 'Tarikera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1819, 1, 17, 'Tekkalakota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1820, 1, 17, 'Terdal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1821, 1, 17, 'Thokur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1822, 1, 17, 'Thumbe', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1823, 1, 17, 'Tiptur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1824, 1, 17, 'Tirthahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1825, 1, 17, 'Tirumakudal Narsipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1826, 1, 17, 'Tonse', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1827, 1, 17, 'Tumkur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1828, 1, 17, 'Turuvekere', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1829, 1, 17, 'Udupi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1830, 1, 17, 'Ullal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1831, 1, 17, 'Uttarahalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1832, 1, 17, 'Venkatapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1833, 1, 17, 'Vijayapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1834, 1, 17, 'Virarajendrapet', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1835, 1, 17, 'Wadi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1836, 1, 17, 'Wadi A.C.C.', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1837, 1, 17, 'Yadgir', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1838, 1, 17, 'Yelahanka', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1839, 1, 17, 'Yelandur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1840, 1, 17, 'Yelbarga', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1841, 1, 17, 'Yellapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1842, 1, 17, 'Yenagudde', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1843, 1, 19, 'Adimaly', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1844, 1, 19, 'Adoor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1845, 1, 19, 'Adur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1846, 1, 19, 'Akathiyur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1847, 1, 19, 'Alangad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1848, 1, 19, 'Alappuzha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1849, 1, 19, 'Aluva', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1850, 1, 19, 'Ancharakandy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1851, 1, 19, 'Angamaly', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1852, 1, 19, 'Aroor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1853, 1, 19, 'Arukutti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1854, 1, 19, 'Attingal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1855, 1, 19, 'Avinissery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1856, 1, 19, 'Azhikode North', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1857, 1, 19, 'Azhikode South', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1858, 1, 19, 'Azhiyur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1859, 1, 19, 'Balussery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1860, 1, 19, 'Bangramanjeshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1861, 1, 19, 'Beypur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1862, 1, 19, 'Brahmakulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1863, 1, 19, 'Chala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1864, 1, 19, 'Chalakudi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1865, 1, 19, 'Changanacheri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1866, 1, 19, 'Chauwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1867, 1, 19, 'Chavakkad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1868, 1, 19, 'Chelakkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1869, 1, 19, 'Chelora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1870, 1, 19, 'Chendamangalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1871, 1, 19, 'Chengamanad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1872, 1, 19, 'Chengannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1873, 1, 19, 'Cheranallur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1874, 1, 19, 'Cheriyakadavu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1875, 1, 19, 'Cherthala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1876, 1, 19, 'Cherukunnu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1877, 1, 19, 'Cheruthazham', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1878, 1, 19, 'Cheruvannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1879, 1, 19, 'Cheruvattur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1880, 1, 19, 'Chevvur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1881, 1, 19, 'Chirakkal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1882, 1, 19, 'Chittur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1883, 1, 19, 'Chockli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1884, 1, 19, 'Churnikkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1885, 1, 19, 'Dharmadam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1886, 1, 19, 'Edappal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1887, 1, 19, 'Edathala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1888, 1, 19, 'Elayavur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1889, 1, 19, 'Elur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1890, 1, 19, 'Eranholi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1891, 1, 19, 'Erattupetta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1892, 1, 19, 'Ernakulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1893, 1, 19, 'Eruvatti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1894, 1, 19, 'Ettumanoor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1895, 1, 19, 'Feroke', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1896, 1, 19, 'Guruvayur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1897, 1, 19, 'Haripad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1898, 1, 19, 'Hosabettu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1899, 1, 19, 'Idukki', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1900, 1, 19, 'Iringaprom', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1901, 1, 19, 'Irinjalakuda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1902, 1, 19, 'Iriveri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1903, 1, 19, 'Kadachira', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1904, 1, 19, 'Kadalundi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1905, 1, 19, 'Kadamakkudy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1906, 1, 19, 'Kadirur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1907, 1, 19, 'Kadungallur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1908, 1, 19, 'Kakkodi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1909, 1, 19, 'Kalady', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1910, 1, 19, 'Kalamassery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1911, 1, 19, 'Kalliasseri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1912, 1, 19, 'Kalpetta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1913, 1, 19, 'Kanhangad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1914, 1, 19, 'Kanhirode', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1915, 1, 19, 'Kanjikkuzhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1916, 1, 19, 'Kanjikode', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1917, 1, 19, 'Kanjirappalli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1918, 1, 19, 'Kannadiparamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1919, 1, 19, 'Kannangad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1920, 1, 19, 'Kannapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1921, 1, 19, 'Kannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1922, 1, 19, 'Kannur Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1923, 1, 19, 'Karunagappally', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1924, 1, 19, 'Karuvamyhuruthy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1925, 1, 19, 'Kasaragod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1926, 1, 19, 'Kasargod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1927, 1, 19, 'Kattappana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1928, 1, 19, 'Kayamkulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1929, 1, 19, 'Kedamangalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1930, 1, 19, 'Kochi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1931, 1, 19, 'Kodamthuruthu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1932, 1, 19, 'Kodungallur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1933, 1, 19, 'Koduvally', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1934, 1, 19, 'Koduvayur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1935, 1, 19, 'Kokkothamangalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1936, 1, 19, 'Kolazhy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1937, 1, 19, 'Kollam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1938, 1, 19, 'Komalapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1939, 1, 19, 'Koothattukulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1940, 1, 19, 'Koratty', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1941, 1, 19, 'Kothamangalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1942, 1, 19, 'Kottarakkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1943, 1, 19, 'Kottayam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1944, 1, 19, 'Kottayam Malabar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1945, 1, 19, 'Kottuvally', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1946, 1, 19, 'Koyilandi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1947, 1, 19, 'Kozhikode', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1948, 1, 19, 'Kudappanakunnu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1949, 1, 19, 'Kudlu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1950, 1, 19, 'Kumarakom', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1951, 1, 19, 'Kumily', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1952, 1, 19, 'Kunnamangalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1953, 1, 19, 'Kunnamkulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1954, 1, 19, 'Kurikkad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1955, 1, 19, 'Kurkkanchery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1956, 1, 19, 'Kuthuparamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1957, 1, 19, 'Kuttakulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1958, 1, 19, 'Kuttikkattur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1959, 1, 19, 'Kuttur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1960, 1, 19, 'Malappuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1961, 1, 19, 'Mallappally', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1962, 1, 19, 'Manjeri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1963, 1, 19, 'Manjeshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1964, 1, 19, 'Mannancherry', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1965, 1, 19, 'Mannar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1966, 1, 19, 'Mannarakkat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1967, 1, 19, 'Maradu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1968, 1, 19, 'Marathakkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1969, 1, 19, 'Marutharod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1970, 1, 19, 'Mattannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1971, 1, 19, 'Mavelikara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1972, 1, 19, 'Mavilayi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1973, 1, 19, 'Mavur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1974, 1, 19, 'Methala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1975, 1, 19, 'Muhamma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1976, 1, 19, 'Mulavukad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1977, 1, 19, 'Mundakayam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1978, 1, 19, 'Munderi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1979, 1, 19, 'Munnar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1980, 1, 19, 'Muthakunnam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1981, 1, 19, 'Muvattupuzha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1982, 1, 19, 'Muzhappilangad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1983, 1, 19, 'Nadapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1984, 1, 19, 'Nadathara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1985, 1, 19, 'Narath', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1986, 1, 19, 'Nattakam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1987, 1, 19, 'Nedumangad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1988, 1, 19, 'Nenmenikkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1989, 1, 19, 'New Mahe', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1990, 1, 19, 'Neyyattinkara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1991, 1, 19, 'Nileshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1992, 1, 19, 'Olavanna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1993, 1, 19, 'Ottapalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1994, 1, 19, 'Ottappalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1995, 1, 19, 'Paduvilayi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1996, 1, 19, 'Palai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1997, 1, 19, 'Palakkad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1998, 1, 19, 'Palayad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(1999, 1, 19, 'Palissery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2000, 1, 19, 'Pallikkunnu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2001, 1, 19, 'Paluvai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2002, 1, 19, 'Panniyannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2003, 1, 19, 'Pantalam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2004, 1, 19, 'Panthiramkavu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2005, 1, 19, 'Panur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2006, 1, 19, 'Pappinisseri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2007, 1, 19, 'Parassala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2008, 1, 19, 'Paravur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2009, 1, 19, 'Pathanamthitta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2010, 1, 19, 'Pathanapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2011, 1, 19, 'Pathiriyad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2012, 1, 19, 'Pattambi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2013, 1, 19, 'Pattiom', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2014, 1, 19, 'Pavaratty', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2015, 1, 19, 'Payyannur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2016, 1, 19, 'Peermade', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2017, 1, 19, 'Perakam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2018, 1, 19, 'Peralasseri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2019, 1, 19, 'Peringathur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2020, 1, 19, 'Perinthalmanna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2021, 1, 19, 'Perole', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2022, 1, 19, 'Perumanna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2023, 1, 19, 'Perumbaikadu', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2024, 1, 19, 'Perumbavoor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2025, 1, 19, 'Pinarayi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2026, 1, 19, 'Piravam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2027, 1, 19, 'Ponnani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2028, 1, 19, 'Pottore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2029, 1, 19, 'Pudukad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2030, 1, 19, 'Punalur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2031, 1, 19, 'Puranattukara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2032, 1, 19, 'Puthunagaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2033, 1, 19, 'Puthuppariyaram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2034, 1, 19, 'Puzhathi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2035, 1, 19, 'Ramanattukara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2036, 1, 19, 'Shoranur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2037, 1, 19, 'Sultans Battery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2038, 1, 19, 'Sulthan Bathery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2039, 1, 19, 'Talipparamba', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2040, 1, 19, 'Thaikkad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2041, 1, 19, 'Thalassery', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2042, 1, 19, 'Thannirmukkam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2043, 1, 19, 'Theyyalingal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2044, 1, 19, 'Thiruvalla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2045, 1, 19, 'Thiruvananthapuram', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2046, 1, 19, 'Thiruvankulam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2047, 1, 19, 'Thodupuzha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2048, 1, 19, 'Thottada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2049, 1, 19, 'Thrippunithura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2050, 1, 19, 'Thrissur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2051, 1, 19, 'Tirur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2052, 1, 19, 'Udma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2053, 1, 19, 'Vadakara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2054, 1, 19, 'Vaikam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2055, 1, 19, 'Valapattam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2056, 1, 19, 'Vallachira', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2057, 1, 19, 'Varam', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2058, 1, 19, 'Varappuzha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2059, 1, 19, 'Varkala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2060, 1, 19, 'Vayalar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2061, 1, 19, 'Vazhakkala', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2062, 1, 19, 'Venmanad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2063, 1, 19, 'Villiappally', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2064, 1, 19, 'Wayanad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2065, 1, 20, 'Agethi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2066, 1, 20, 'Amini', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2067, 1, 20, 'Androth Island', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2068, 1, 20, 'Kavaratti', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2069, 1, 20, 'Minicoy', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2070, 1, 21, 'Agar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2071, 1, 21, 'Ajaigarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2072, 1, 21, 'Akoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2073, 1, 21, 'Akodia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2074, 1, 21, 'Alampur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2075, 1, 21, 'Alirajpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2076, 1, 21, 'Alot', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2077, 1, 21, 'Amanganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2078, 1, 21, 'Amarkantak', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2079, 1, 21, 'Amarpatan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2080, 1, 21, 'Amarwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2081, 1, 21, 'Ambada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2082, 1, 21, 'Ambah', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2083, 1, 21, 'Amla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2084, 1, 21, 'Amlai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2085, 1, 21, 'Anjad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2086, 1, 21, 'Antri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2087, 1, 21, 'Anuppur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2088, 1, 21, 'Aron', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2089, 1, 21, 'Ashoknagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2090, 1, 21, 'Ashta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2091, 1, 21, 'Babai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2092, 1, 21, 'Bada Malhera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2093, 1, 21, 'Badagaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2094, 1, 21, 'Badagoan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2095, 1, 21, 'Badarwas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2096, 1, 21, 'Badawada', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2097, 1, 21, 'Badi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2098, 1, 21, 'Badkuhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2099, 1, 21, 'Badnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2100, 1, 21, 'Badnawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2101, 1, 21, 'Badod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2102, 1, 21, 'Badoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2103, 1, 21, 'Badra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2104, 1, 21, 'Bagh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2105, 1, 21, 'Bagli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2106, 1, 21, 'Baihar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2107, 1, 21, 'Baikunthpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2108, 1, 21, 'Bakswaha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2109, 1, 21, 'Balaghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2110, 1, 21, 'Baldeogarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2111, 1, 21, 'Bamaniya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2112, 1, 21, 'Bamhani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2113, 1, 21, 'Bamor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2114, 1, 21, 'Bamora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2115, 1, 21, 'Banda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2116, 1, 21, 'Bangawan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2117, 1, 21, 'Bansatar Kheda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2118, 1, 21, 'Baraily', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2119, 1, 21, 'Barela', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2120, 1, 21, 'Barghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2121, 1, 21, 'Bargi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2122, 1, 21, 'Barhi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2123, 1, 21, 'Barigarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2124, 1, 21, 'Barwaha', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2125, 1, 21, 'Barwani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2126, 1, 21, 'Basoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2127, 1, 21, 'Begamganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2128, 1, 21, 'Beohari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2129, 1, 21, 'Berasia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2130, 1, 21, 'Betma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2131, 1, 21, 'Betul', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2132, 1, 21, 'Betul Bazar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2133, 1, 21, 'Bhainsdehi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2134, 1, 21, 'Bhamodi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2135, 1, 21, 'Bhander', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2136, 1, 21, 'Bhanpura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2137, 1, 21, 'Bharveli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2138, 1, 21, 'Bhaurasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2139, 1, 21, 'Bhavra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2140, 1, 21, 'Bhedaghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2141, 1, 21, 'Bhikangaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2142, 1, 21, 'Bhilakhedi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2143, 1, 21, 'Bhind', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2144, 1, 21, 'Bhitarwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2145, 1, 21, 'Bhopal', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2146, 1, 21, 'Bhuibandh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2147, 1, 21, 'Biaora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2148, 1, 21, 'Bijawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2149, 1, 21, 'Bijeypur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2150, 1, 21, 'Bijrauni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2151, 1, 21, 'Bijuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2152, 1, 21, 'Bilaua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2153, 1, 21, 'Bilpura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2154, 1, 21, 'Bina Railway Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2155, 1, 21, 'Bina-Etawa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2156, 1, 21, 'Birsinghpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
INSERT INTO `cities` (`id`, `countryId`, `stateId`, `name`, `TimeZone`, `Code`, `type`, `isActive`, `created`, `modified`) VALUES
(2157, 1, 21, 'Boda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2158, 1, 21, 'Budhni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2159, 1, 21, 'Burhanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2160, 1, 21, 'Burhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2161, 1, 21, 'Chachaura Binaganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2162, 1, 21, 'Chakghat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2163, 1, 21, 'Chandameta Butar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2164, 1, 21, 'Chanderi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2165, 1, 21, 'Chandia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2166, 1, 21, 'Chandla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2167, 1, 21, 'Chaurai Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2168, 1, 21, 'Chhatarpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2169, 1, 21, 'Chhindwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2170, 1, 21, 'Chhota Chhindwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2171, 1, 21, 'Chichli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2172, 1, 21, 'Chitrakut', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2173, 1, 21, 'Churhat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2174, 1, 21, 'Daboh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2175, 1, 21, 'Dabra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2176, 1, 21, 'Damoh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2177, 1, 21, 'Damua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2178, 1, 21, 'Datia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2179, 1, 21, 'Deodara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2180, 1, 21, 'Deori', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2181, 1, 21, 'Deori Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2182, 1, 21, 'Depalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2183, 1, 21, 'Devendranagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2184, 1, 21, 'Devhara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2185, 1, 21, 'Dewas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2186, 1, 21, 'Dhamnod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2187, 1, 21, 'Dhana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2188, 1, 21, 'Dhanpuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2189, 1, 21, 'Dhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2190, 1, 21, 'Dharampuri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2191, 1, 21, 'Dighawani', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2192, 1, 21, 'Diken', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2193, 1, 21, 'Dindori', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2194, 1, 21, 'Dola', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2195, 1, 21, 'Dumar Kachhar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2196, 1, 21, 'Dungariya Chhapara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2197, 1, 21, 'Gadarwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2198, 1, 21, 'Gairatganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2199, 1, 21, 'Gandhi Sagar Hydel Colony', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2200, 1, 21, 'Ganjbasoda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2201, 1, 21, 'Garhakota', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2202, 1, 21, 'Garhi Malhara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2203, 1, 21, 'Garoth', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2204, 1, 21, 'Gautapura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2205, 1, 21, 'Ghansor', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2206, 1, 21, 'Ghuwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2207, 1, 21, 'Gogaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2208, 1, 21, 'Gogapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2209, 1, 21, 'Gohad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2210, 1, 21, 'Gormi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2211, 1, 21, 'Govindgarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2212, 1, 21, 'Guna', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2213, 1, 21, 'Gurh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2214, 1, 21, 'Gwalior', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2215, 1, 21, 'Hanumana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2216, 1, 21, 'Harda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2217, 1, 21, 'Harpalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2218, 1, 21, 'Harrai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2219, 1, 21, 'Harsud', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2220, 1, 21, 'Hatod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2221, 1, 21, 'Hatpipalya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2222, 1, 21, 'Hatta', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2223, 1, 21, 'Hindoria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2224, 1, 21, 'Hirapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2225, 1, 21, 'Hoshangabad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2226, 1, 21, 'Ichhawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2227, 1, 21, 'Iklehra', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2228, 1, 21, 'Indergarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2229, 1, 21, 'Indore', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2230, 1, 21, 'Isagarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2231, 1, 21, 'Itarsi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2232, 1, 21, 'Jabalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2233, 1, 21, 'Jabalpur Cantonment', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2234, 1, 21, 'Jabalpur G.C.F', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2235, 1, 21, 'Jaisinghnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2236, 1, 21, 'Jaithari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2237, 1, 21, 'Jaitwara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2238, 1, 21, 'Jamai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2239, 1, 21, 'Jaora', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2240, 1, 21, 'Jatachhapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2241, 1, 21, 'Jatara', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2242, 1, 21, 'Jawad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2243, 1, 21, 'Jawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2244, 1, 21, 'Jeronkhalsa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2245, 1, 21, 'Jhabua', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2246, 1, 21, 'Jhundpura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2247, 1, 21, 'Jiran', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2248, 1, 21, 'Jirapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2249, 1, 21, 'Jobat', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2250, 1, 21, 'Joura', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2251, 1, 21, 'Kailaras', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2252, 1, 21, 'Kaimur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2253, 1, 21, 'Kakarhati', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2254, 1, 21, 'Kalichhapar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2255, 1, 21, 'Kanad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2256, 1, 21, 'Kannod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2257, 1, 21, 'Kantaphod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2258, 1, 21, 'Kareli', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2259, 1, 21, 'Karera', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2260, 1, 21, 'Kari', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2261, 1, 21, 'Karnawad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2262, 1, 21, 'Karrapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2263, 1, 21, 'Kasrawad', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2264, 1, 21, 'Katangi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2265, 1, 21, 'Katni', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2266, 1, 21, 'Kelhauri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2267, 1, 21, 'Khachrod', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2268, 1, 21, 'Khajuraho', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2269, 1, 21, 'Khamaria', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2270, 1, 21, 'Khand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2271, 1, 21, 'Khandwa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2272, 1, 21, 'Khaniyadhana', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2273, 1, 21, 'Khargapur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2274, 1, 21, 'Khargone', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2275, 1, 21, 'Khategaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2276, 1, 21, 'Khetia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2277, 1, 21, 'Khilchipur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2278, 1, 21, 'Khirkiya', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2279, 1, 21, 'Khujner', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2280, 1, 21, 'Khurai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2281, 1, 21, 'Kolaras', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2282, 1, 21, 'Kotar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2283, 1, 21, 'Kothi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2284, 1, 21, 'Kotma', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2285, 1, 21, 'Kukshi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2286, 1, 21, 'Kumbhraj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2287, 1, 21, 'Kurwai', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2288, 1, 21, 'Lahar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2289, 1, 21, 'Lakhnadon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2290, 1, 21, 'Lateri', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2291, 1, 21, 'Laundi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2292, 1, 21, 'Lidhora Khas', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2293, 1, 21, 'Lodhikheda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2294, 1, 21, 'Loharda', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2295, 1, 21, 'Machalpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2296, 1, 21, 'Madhogarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2297, 1, 21, 'Maharajpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2298, 1, 21, 'Maheshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2299, 1, 21, 'Mahidpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2300, 1, 21, 'Maihar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2301, 1, 21, 'Majholi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2302, 1, 21, 'Makronia', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2303, 1, 21, 'Maksi', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2304, 1, 21, 'Malaj Khand', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2305, 1, 21, 'Malanpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2306, 1, 21, 'Malhargarh', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2307, 1, 21, 'Manasa', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2308, 1, 21, 'Manawar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2309, 1, 21, 'Mandav', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2310, 1, 21, 'Mandideep', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2311, 1, 21, 'Mandla', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2312, 1, 21, 'Mandleshwar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2313, 1, 21, 'Mandsaur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2314, 1, 21, 'Manegaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2315, 1, 21, 'Mangawan', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2316, 1, 21, 'Manglaya Sadak', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2317, 1, 21, 'Manpur', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2318, 1, 21, 'Mau', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2319, 1, 21, 'Mauganj', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2320, 1, 21, 'Meghnagar', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2321, 1, 21, 'Mehara Gaon', NULL, NULL, '0', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `ci_sessions`
--

CREATE TABLE `ci_sessions` (
  `session_id` varchar(40) NOT NULL DEFAULT '0',
  `ip_address` varchar(16) NOT NULL DEFAULT '0',
  `user_agent` varchar(50) NOT NULL,
  `last_activity` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `session_data` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `tcName` varchar(100) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `tcName`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, '1', NULL, 1, '1', '2018-07-10 17:31:41', '2018-12-02 07:37:34'),
(2, '2', NULL, 2, '1', '2018-07-12 14:08:27', '2018-12-02 07:37:44'),
(3, '3', NULL, 3, '1', '2018-07-25 11:01:04', '2018-07-25 11:01:04'),
(4, 'XII', NULL, 7, '1', '2018-08-14 11:45:50', '2018-12-02 07:38:39'),
(5, 'XI', NULL, 6, '1', '2018-08-17 12:46:36', '2018-12-02 07:38:30'),
(6, '9', NULL, 5, '0', '2018-10-22 13:19:10', '2018-12-02 07:38:18'),
(7, '4', NULL, 4, '1', '2018-11-05 12:27:57', '2018-12-07 17:29:46'),
(17, '10', NULL, 8, '1', '2018-12-04 16:54:15', '2018-12-04 16:54:15'),
(18, '12', NULL, 12, '1', '2019-01-18 10:39:34', '2019-01-18 10:39:34'),
(19, '11', NULL, 11, '1', '2019-01-18 10:39:41', '2019-01-18 10:39:41'),
(20, '13', NULL, 13, '1', '2019-01-18 10:39:44', '2019-01-18 10:39:44');

-- --------------------------------------------------------

--
-- Table structure for table `class_sections`
--

CREATE TABLE `class_sections` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` char(2) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `class_sections`
--

INSERT INTO `class_sections` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'A', NULL, '1', '2018-07-10 17:34:46', '2018-12-07 17:29:52'),
(2, 'B', NULL, '1', '2018-07-12 14:08:44', '2018-12-08 11:14:45'),
(3, 'C', NULL, '1', '2018-07-25 11:01:21', '2018-07-25 11:02:06'),
(5, 'Z', NULL, '1', '2018-08-17 12:47:06', '2018-08-17 12:47:06'),
(6, '4', NULL, '1', '2018-10-22 13:22:34', '2018-10-22 13:22:34'),
(7, 'sa', NULL, '0', '2019-02-14 13:07:14', '2019-02-14 13:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `class_section_map`
--

CREATE TABLE `class_section_map` (
  `classId` smallint(2) UNSIGNED DEFAULT NULL,
  `sectionId` smallint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `class_section_map`
--

INSERT INTO `class_section_map` (`classId`, `sectionId`) VALUES
(1, 0),
(1, 1),
(1, 2),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(2, 0),
(2, 1),
(2, 2),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(3, 0),
(3, 3),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(4, 0),
(4, 1),
(4, 2),
(4, 4),
(4, 6),
(4, 8),
(4, 9),
(4, 10),
(5, 0),
(5, 5),
(5, 6),
(5, 8),
(5, 9),
(5, 10),
(7, 0),
(7, 1),
(7, 8),
(7, 9),
(7, 10),
(17, 0),
(17, 9),
(17, 10);

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` smallint(6) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL DEFAULT '',
  `isActive` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `isActive`) VALUES
(1, 'India', '1'),
(2, 'Albania', '0'),
(3, 'Algeria', '0'),
(4, 'American Samoa', '0'),
(5, 'Andorra', '0'),
(6, 'Angola', '0'),
(7, 'Anguilla', '0'),
(8, 'Antarctica', '0'),
(9, 'Antigua and Barbuda', '0'),
(10, 'Argentina', '0'),
(11, 'Armenia', '0'),
(12, 'Aruba', '0'),
(13, 'Ashmore and Cartier', '0'),
(14, 'Australia', '0'),
(15, 'Austria', '0'),
(16, 'Azerbaijan', '0'),
(17, 'The Bahamas', '0'),
(18, 'Bahrain', '1'),
(19, 'Baker Island', '0'),
(20, 'Bangladesh', '1'),
(21, 'Barbados', '0'),
(22, 'Bassas da India', '0'),
(23, 'Belarus', '0'),
(24, 'Belgium', '0'),
(25, 'Belize', '0'),
(26, 'Benin', '0'),
(27, 'Bermuda', '0'),
(28, 'Bhutan', '1'),
(29, 'Bolivia', '0'),
(30, 'Bosnia and Herzegovina', '0'),
(31, 'Botswana', '0'),
(32, 'Bouvet Island', '0'),
(33, 'Brazil', '0'),
(34, 'British Indian Ocean Territory', '0'),
(35, 'British Virgin Islands', '0'),
(36, 'Brunei Darussalam', '0'),
(37, 'Bulgaria', '0'),
(38, 'Burkina Faso', '0'),
(39, 'Burma', '1'),
(40, 'Burundi', '0'),
(41, 'Cambodia', '0'),
(42, 'Cameroon', '0'),
(43, 'Canada', '1'),
(44, 'Cape Verde', '0'),
(45, 'Cayman Islands', '0'),
(46, 'Central African Republic', '0'),
(47, 'Chad', '0'),
(48, 'Chile', '0'),
(49, 'China', '1'),
(50, 'Christmas Island', '0'),
(51, 'Clipperton Island', '0'),
(52, 'Cocos (Keeling) Islands', '0'),
(53, 'Colombia', '0'),
(54, 'Comoros', '0'),
(55, 'Congo, Democratic Republic of the', '0'),
(56, 'Congo, Republic of the', '0'),
(57, 'Cook Islands', '0'),
(58, 'Coral Sea Islands', '0'),
(59, 'Costa Rica', '0'),
(60, 'Cote d\'Ivoire', '0'),
(61, 'Croatia', '0'),
(62, 'Cuba', '0'),
(63, 'Cyprus', '1'),
(64, 'Czech Republic', '0'),
(65, 'Denmark', '0'),
(66, 'Djibouti', '0'),
(67, 'Dominica', '0'),
(68, 'Dominican Republic', '0'),
(69, 'East Timor', '0'),
(70, 'Ecuador', '0'),
(71, 'Egypt', '0'),
(72, 'El Salvador', '0'),
(73, 'Equatorial Guinea', '0'),
(74, 'Eritrea', '0'),
(75, 'Estonia', '0'),
(76, 'Ethiopia', '0'),
(77, 'Europa Island', '0'),
(78, 'Falkland Islands (Islas Malvinas)', '0'),
(79, 'Faroe Islands', '0'),
(80, 'Fiji', '0'),
(81, 'Finland', '0'),
(82, 'France', '0'),
(83, 'France, Metropolitan', '0'),
(84, 'French Guiana', '0'),
(85, 'French Polynesia', '0'),
(86, 'French Southern and Antarctic Lands', '0'),
(87, 'Gabon', '0'),
(88, 'The Gambia', '0'),
(89, 'Gaza Strip', '0'),
(90, 'Georgia', '0'),
(91, 'Germany', '0'),
(92, 'Ghana', '0'),
(93, 'Gibraltar', '0'),
(94, 'Glorioso Islands', '0'),
(95, 'Greece', '0'),
(96, 'Greenland', '0'),
(97, 'Grenada', '0'),
(98, 'Guadeloupe', '0'),
(99, 'Guam', '0'),
(100, 'Guatemala', '0'),
(101, 'Guernsey', '0'),
(102, 'Guinea', '0'),
(103, 'Guinea-Bissau', '0'),
(104, 'Guyana', '0'),
(105, 'Haiti', '0'),
(106, 'Heard Island and McDonald Islands', '0'),
(107, 'Holy See (Vatican City)', '0'),
(108, 'Honduras', '0'),
(109, 'Hong Kong (SAR)', '1'),
(110, 'Howland Island', '0'),
(111, 'Hungary', '0'),
(112, 'Iceland', '0'),
(113, 'Afghanistan', '0'),
(114, 'Indonesia', '0'),
(115, 'Iran', '0'),
(116, 'Iraq', '0'),
(117, 'Ireland', '0'),
(118, 'Israel', '0'),
(119, 'Italy', '0'),
(120, 'Jamaica', '0'),
(121, 'Jan Mayen', '0'),
(122, 'Japan', '1'),
(123, 'Jarvis Island', '0'),
(124, 'Jersey', '0'),
(125, 'Johnston Atoll', '0'),
(126, 'Jordan', '0'),
(127, 'Juan de Nova Island', '0'),
(128, 'Kazakhstan', '0'),
(129, 'Kenya', '0'),
(130, 'Kingman Reef', '0'),
(131, 'Kiribati', '0'),
(132, 'Korea, North', '0'),
(133, 'Korea, South', '0'),
(134, 'Kuwait', '1'),
(135, 'Kyrgyzstan', '0'),
(136, 'Laos', '0'),
(137, 'Latvia', '0'),
(138, 'Lebanon', '0'),
(139, 'Lesotho', '0'),
(140, 'Liberia', '0'),
(141, 'Libya', '0'),
(142, 'Liechtenstein', '0'),
(143, 'Lithuania', '0'),
(144, 'Luxembourg', '0'),
(145, 'Macao', '0'),
(146, 'Macedonia, The Former Yugoslav Republic of', '0'),
(147, 'Madagascar', '0'),
(148, 'Malawi', '0'),
(149, 'Malaysia', '1'),
(150, 'Maldives', '1'),
(151, 'Mali', '0'),
(152, 'Malta', '0'),
(153, 'Man, Isle of', '0'),
(154, 'Marshall Islands', '0'),
(155, 'Martinique', '0'),
(156, 'Mauritania', '0'),
(157, 'Mauritius', '1'),
(158, 'Mayotte', '0'),
(159, 'Mexico', '0'),
(160, 'Micronesia, Federated States of', '0'),
(161, 'Midway Islands', '0'),
(162, 'Miscellaneous (French)', '0'),
(163, 'Moldova', '0'),
(164, 'Monaco', '0'),
(165, 'Mongolia', '0'),
(166, 'Montenegro', '0'),
(167, 'Montserrat', '0'),
(168, 'Morocco', '0'),
(169, 'Mozambique', '0'),
(170, 'Myanmar', '1'),
(171, 'Namibia', '0'),
(172, 'Nauru', '0'),
(173, 'Navassa Island', '0'),
(174, 'Nepal', '1'),
(175, 'Netherlands', '0'),
(176, 'Netherlands Antilles', '0'),
(177, 'New Caledonia', '0'),
(178, 'New Zealand', '0'),
(179, 'Nicaragua', '0'),
(180, 'Niger', '0'),
(181, 'Nigeria', '0'),
(182, 'Niue', '0'),
(183, 'Norfolk Island', '0'),
(184, 'Northern Mariana Islands', '0'),
(185, 'Norway', '1'),
(186, 'Oman', '1'),
(187, 'Pakistan', '1'),
(188, 'Palau', '0'),
(189, 'Palmyra Atoll', '0'),
(190, 'Panama', '0'),
(191, 'Papua New Guinea', '0'),
(192, 'Paracel Islands', '0'),
(193, 'Paraguay', '0'),
(194, 'Peru', '0'),
(195, 'Philippines', '0'),
(196, 'Pitcairn Islands', '0'),
(197, 'Poland', '0'),
(198, 'Portugal', '0'),
(199, 'Puerto Rico', '0'),
(200, 'Qatar', '1'),
(201, 'Reunion', '0'),
(202, 'Romania', '0'),
(203, 'Russia', '1'),
(204, 'Rwanda', '0'),
(205, 'Saint Helena', '0'),
(206, 'Saint Kitts and Nevis', '0'),
(207, 'Saint Lucia', '0'),
(208, 'Saint Pierre and Miquelon', '0'),
(209, 'Saint Vincent and the Grenadines', '0'),
(210, 'Samoa', '0'),
(211, 'San Marino', '0'),
(212, 'Sao Tome and Principe', '0'),
(213, 'Saudi Arabia', '1'),
(214, 'Senegal', '0'),
(215, 'Serbia', '0'),
(216, 'Serbia and Montenegro', '0'),
(217, 'Seychelles', '0'),
(218, 'Sierra Leone', '0'),
(219, 'Singapore', '1'),
(220, 'Slovakia', '0'),
(221, 'Slovenia', '0'),
(222, 'Solomon Islands', '0'),
(223, 'Somalia', '0'),
(224, 'South Africa', '0'),
(225, 'South Georgia and the South Sandwich Islands', '0'),
(226, 'Spain', '0'),
(227, 'Spratly Islands', '0'),
(228, 'Sri Lanka', '1'),
(229, 'Sudan', '1'),
(230, 'Suriname', '0'),
(231, 'Svalbard', '0'),
(232, 'Swaziland', '0'),
(233, 'Sweden', '0'),
(234, 'Switzerland', '0'),
(235, 'Syria', '0'),
(236, 'Taiwan', '0'),
(237, 'Tajikistan', '0'),
(238, 'Tanzania', '0'),
(239, 'Thailand', '0'),
(240, 'Togo', '0'),
(241, 'Tokelau', '0'),
(242, 'Tonga', '0'),
(243, 'Trinidad and Tobago', '0'),
(244, 'Tromelin Island', '0'),
(245, 'Tunisia', '0'),
(246, 'Turkey', '0'),
(247, 'Turkmenistan', '0'),
(248, 'Turks and Caicos Islands', '0'),
(249, 'Tuvalu', '0'),
(250, 'Uganda', '0'),
(251, 'Ukraine', '0'),
(252, 'United Arab Emirates', '1'),
(253, 'United Kingdom', '1'),
(254, 'United States', '1'),
(255, 'United States Minor Outlying Islands', '0'),
(256, 'Uruguay', '0'),
(257, 'Uzbekistan', '0'),
(258, 'Vanuatu', '0'),
(259, 'Venezuela', '0'),
(260, 'Vietnam', '0'),
(261, 'Virgin Islands', '0'),
(262, 'Virgin Islands (UK)', '0'),
(263, 'Virgin Islands (US)', '0'),
(264, 'Wake Island', '0'),
(265, 'Wallis and Futuna', '0'),
(266, 'West Bank', '0'),
(267, 'Western Sahara', '0'),
(268, 'Western Samoa', '0'),
(269, 'World', '0'),
(270, 'Yemen', '0'),
(271, 'Yugoslavia', '0'),
(272, 'Zaire', '0'),
(273, 'Zambia', '0'),
(274, 'Zimbabwe', '0'),
(275, 'Palestinian Territory, Occupied', '0');

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `educationCategoryId` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `name`, `educationCategoryId`, `isActive`, `created`, `modified`) VALUES
(1, 'Computer Specialization', 1, '0', '2018-07-12 13:28:21', '2019-01-10 14:11:43'),
(2, 'B-Tech', 2, '1', '2018-07-12 14:09:36', '2018-07-12 14:09:36'),
(3, 'Network', 3, '1', '2018-08-14 12:34:51', '2018-08-14 12:34:51'),
(4, 'EC', 4, '1', '2018-08-17 12:48:59', '2018-08-17 12:48:59'),
(5, 'masters in commerce', 1, '0', '2018-10-22 14:20:04', '2019-01-10 14:14:05'),
(6, 'xcd', 6, '1', '2018-10-23 13:01:44', '2018-10-23 13:01:44');

-- --------------------------------------------------------

--
-- Table structure for table `education_category`
--

CREATE TABLE `education_category` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `education_category`
--

INSERT INTO `education_category` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Masters', 1, '1', '2018-07-12 13:27:44', '2018-08-01 21:09:48'),
(2, 'Bachelors', 2, '1', '2018-07-12 14:09:21', '2018-07-12 14:09:21'),
(3, 'M.tech', 4, '1', '2018-08-14 12:33:11', '2018-08-14 12:33:11'),
(4, 'B.tech', 11, '1', '2018-08-17 12:48:27', '2018-08-17 12:48:27'),
(5, 'BTECH', 1, '0', '2018-10-09 16:36:00', '2018-10-09 16:36:00'),
(6, 'Bsc', 6, '1', '2018-10-23 13:01:17', '2018-10-23 13:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `education_medium`
--

CREATE TABLE `education_medium` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `education_medium`
--

INSERT INTO `education_medium` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Hindi', '1', '2018-11-25 06:00:00', '2018-11-25 06:00:00'),
(2, 'English', '1', '2018-11-25 06:00:00', '2018-11-25 06:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry_details`
--

CREATE TABLE `enquiry_details` (
  `id` int(11) NOT NULL,
  `enq_id` int(11) NOT NULL,
  `remarks` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  `academicyearid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry_details`
--

INSERT INTO `enquiry_details` (`id`, `enq_id`, `remarks`, `created_by`, `created`, `modified`, `academicyearid`) VALUES
(1, 5, 'sdafewf wer fwe rfwe we ', 1, '2019-01-04 15:36:46', '0000-00-00 00:00:00', 1),
(2, 3, 'tryy', 1, '2019-01-04 15:55:59', '0000-00-00 00:00:00', 1),
(3, 3, '65754745', 1, '2019-01-04 16:13:48', '0000-00-00 00:00:00', 1),
(4, 3, 'asdfdsafsdaf', 1, '2019-01-04 16:43:54', '0000-00-00 00:00:00', 1),
(5, 3, 'sdfdsafsadf', 1, '2019-01-04 16:43:58', '0000-00-00 00:00:00', 1),
(6, 3, 'sdfasdfsdaf', 1, '2019-01-04 16:44:03', '0000-00-00 00:00:00', 1),
(7, 2, 'asdfdsaf', 1, '2019-01-04 16:44:07', '0000-00-00 00:00:00', 1),
(8, 6, 'test', 1, '2019-01-04 16:44:13', '0000-00-00 00:00:00', 1),
(9, 1, 'fdgdg ', 1, '2019-01-04 16:44:23', '0000-00-00 00:00:00', 1),
(10, 1, 'dfgdsfg  ', 1, '2019-01-04 16:44:28', '0000-00-00 00:00:00', 1),
(11, 3, 'trnyrynten  tnrtnb y', 1, '2019-01-04 17:17:51', '0000-00-00 00:00:00', 1),
(12, 3, 'qewrwerewr test', 1, '2019-01-05 09:52:17', '0000-00-00 00:00:00', 1),
(13, 7, 'Talk You on Monday', 1, '2019-01-05 11:23:09', '0000-00-00 00:00:00', 1),
(14, 11, 'sad$@', 1, '2019-01-25 14:10:17', '0000-00-00 00:00:00', 1),
(15, 11, 'hgjgj$', 1, '2019-01-25 14:10:51', '0000-00-00 00:00:00', 1),
(16, 11, 'sadasdasdas c', 1, '2019-01-25 14:13:17', '0000-00-00 00:00:00', 1),
(17, 11, 'saFdfsgkjjszfhjadsnf easf ', 1, '2019-01-25 14:13:45', '0000-00-00 00:00:00', 1),
(18, 11, 'wqwqwq', 1, '2019-03-27 17:22:12', '0000-00-00 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `reportCardName` varchar(200) DEFAULT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `examIntervalId` smallint(2) UNSIGNED DEFAULT NULL,
  `examPartId` tinyint(2) UNSIGNED DEFAULT '0',
  `examAssessmentId` tinyint(2) UNSIGNED DEFAULT '0',
  `examSkillsId` smallint(5) UNSIGNED DEFAULT '0',
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `subjectId` tinyint(2) UNSIGNED DEFAULT '0',
  `examType` enum('0','1') DEFAULT '0' COMMENT '0=>Written,1=>Oral',
  `examDate` datetime DEFAULT NULL,
  `examMarks` float(5,2) UNSIGNED DEFAULT NULL,
  `reportCardMarks` float(5,2) UNSIGNED DEFAULT NULL,
  `reportCardObtainedMarksRounding` enum('0','1','2') DEFAULT NULL COMMENT '0=>Round,1=>Floor,2=>Ceil',
  `passingMarks` float(5,2) DEFAULT NULL,
  `excludeInTotalMarks` tinyint(2) UNSIGNED DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `name`, `reportCardName`, `academicYearId`, `examIntervalId`, `examPartId`, `examAssessmentId`, `examSkillsId`, `classId`, `sectionId`, `subjectId`, `examType`, `examDate`, `examMarks`, `reportCardMarks`, `reportCardObtainedMarksRounding`, `passingMarks`, `excludeInTotalMarks`, `flow`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, 'Weekly Test', 'Weekly Test', 1, 1, 1, 1, 1, 1, 1, 1, '0', '2018-07-16 00:00:00', 20.00, 20.00, '0', 7.00, 1, 1, 1, '1', '2018-07-12 16:30:33', '2018-07-25 16:36:21'),
(2, 'Monthly Test', 'Monthly Test Report', 1, 3, 3, 1, 1, 1, 1, 1, '0', '2018-07-22 00:00:00', 100.00, 100.00, '1', 45.00, 1, 4, 1, '1', '2018-07-12 17:11:05', '2018-07-25 16:47:01'),
(3, 'Monthly Test', 'Monthly Test Report', 1, 3, 1, 1, 2, 1, 1, 1, '0', '2018-07-01 00:00:00', 40.00, 40.00, '1', 8.00, 1, 2, 1, '1', '2018-07-12 18:04:01', '2018-07-12 18:04:01'),
(4, 'Weekly Test', 'Weekly Test Report', 1, 3, 1, 1, 3, 1, 1, 1, '0', '2018-07-13 00:00:00', 30.00, 30.00, '0', 8.00, 1, 6, 1, '1', '2018-07-13 09:44:15', '2018-07-13 09:44:15'),
(5, 'TEST', 'Monthly Test Report', 1, 1, 2, 1, 2, 1, 1, 1, '0', '2018-07-19 00:00:00', 23.00, 23.00, '0', 12.00, 1, 12, 1, '1', '2018-07-18 16:18:53', '2018-07-18 16:58:12'),
(6, 'test exam', 'test exam', 1, 2, 1, 1, 1, 1, 1, 2, '0', '2018-07-04 00:00:00', 60.00, 60.00, '1', 60.00, 1, 1, 1, '1', '2018-07-24 16:39:48', '2018-07-24 16:39:48'),
(7, 'test', 'test', 1, 2, 1, 1, 1, 2, 2, 1, '0', '2018-07-27 00:00:00', 56.00, 56.00, '0', 56.00, 1, 0, 1, '1', '2018-07-24 16:53:05', '2019-01-28 13:31:27'),
(8, 'Monthly Test', 'Monthly Test Report', 2, 9, 2, 2, 3, 3, 3, 3, '0', '2019-07-25 00:00:00', 100.00, 100.00, '0', 33.00, 1, 1, 1, '1', '2018-07-28 11:07:05', '2018-08-12 21:55:42'),
(9, 'A', 'Monthly Test Report', 3, 1, 3, 1, 4, 4, 4, 4, '0', '2020-08-18 00:00:00', 100.00, 100.00, '0', 45.00, 1, 11, 1, '1', '2018-08-17 11:29:13', '2018-08-17 11:29:13'),
(10, 'A', 'Monthly Test Report', 3, 1, 1, 1, 4, 4, 4, 3, '0', '2020-08-18 00:00:00', 100.00, 100.00, '0', 45.00, 1, 10, 1, '1', '2018-08-17 12:40:24', '2018-08-17 12:40:24'),
(11, 'Yearly test', 'Yearly exam', 1, 1, 1, 1, 4, 5, 5, 5, '0', '2018-08-24 00:00:00', 100.00, 100.00, '0', 45.00, 1, 11, 1, '1', '2018-08-17 12:59:04', '2018-08-17 12:59:04'),
(12, 'Yearly test', 'Yearly exam', 1, 1, 1, 1, 4, 5, 5, 4, '0', '2018-08-25 00:00:00', 100.00, 100.00, '0', 45.00, 0, 11, 1, '1', '2018-08-17 12:59:59', '2018-08-17 12:59:59'),
(13, 'Yearly test', 'Yearly exam', 1, 1, 1, 1, 4, 5, 5, 3, '0', '2018-08-27 00:00:00', 100.00, 100.00, '0', 45.00, 1, 90, 1, '1', '2018-08-17 13:00:13', '2018-08-28 12:56:10'),
(14, 'yy', 'y', 1, 2, 0, 0, 0, 1, 2, 2, '0', '2018-08-31 00:00:00', 55.00, 55.00, '0', 55.00, 1, 0, 1, '1', '2018-08-22 12:31:42', '2018-08-22 12:31:42'),
(15, 'test', 'test', 1, 1, 1, 1, 1, 2, 2, 1, '0', '2018-08-23 00:00:00', 100.00, 100.00, '0', 50.00, 1, 1, 1, '1', '2018-09-14 15:26:40', '2018-09-14 15:26:40'),
(16, 'Basic', NULL, 1, 1, 0, 0, 0, 1, 2, 1, '0', '1970-01-01 00:00:00', 3.00, 999.99, '0', 0.00, NULL, NULL, 0, '0', '2018-10-11 22:24:00', '2018-10-11 22:24:01'),
(17, 'Super', NULL, 1, 1, 0, 0, 0, 1, 2, 2, '0', '1970-01-01 00:00:00', 0.00, 999.99, '0', 0.00, NULL, NULL, 0, '0', '2018-10-11 22:24:00', '2018-10-11 22:24:01'),
(18, 'Basic', NULL, 1, 1, 0, 0, 0, 1, 2, 0, '0', '1970-01-01 00:00:00', 4.00, 999.99, '0', 0.00, NULL, NULL, 0, '0', '2018-10-11 22:24:01', '2018-10-11 22:24:01'),
(19, '1234', NULL, 1, 1, 0, 0, 0, 1, 2, 3, '0', '1970-01-01 00:00:00', 0.00, 999.99, '0', 0.00, NULL, NULL, 0, '0', '2018-10-11 22:24:01', '2018-10-11 22:24:01'),
(20, 'English', 'English', 4, 8, 0, 0, 0, 4, 4, 2, '0', '2022-12-10 00:00:00', 100.00, 100.00, '0', 35.00, 0, 5, 1, '1', '2018-11-30 10:45:23', '2018-12-04 09:59:51'),
(21, 'Phyiscs', 'Physics', 4, 8, 0, 0, 0, 4, 4, 3, '0', '2022-12-09 00:00:00', 100.00, 100.00, '0', 35.00, 0, 2, 1, '1', '2018-11-30 11:50:01', '2018-12-04 09:59:23'),
(22, 'Maths', 'Maths', 4, 8, 1, 0, 1, 4, 4, 1, '0', '2022-12-08 00:00:00', 100.00, 100.00, '0', 35.00, 0, 3, 1, '1', '2018-11-30 11:53:15', '2018-12-04 09:58:55'),
(23, 'Exam', 'Exam Test', 4, 4, 0, 0, 0, 4, 6, 2, '0', '2018-12-02 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-03 11:51:44', '2018-12-03 11:51:44'),
(24, 'Social Science', 'Social Science', 5, 8, 0, 0, 0, 4, 4, 5, '0', '2019-01-01 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-03 11:54:51', '2018-12-03 11:54:51'),
(25, 'Social Science', 'Social Science', 5, 8, 0, 0, 0, 4, 4, 5, '0', '2019-01-01 00:00:00', 100.00, 100.00, '0', 35.00, 0, 5, 1, '1', '2018-12-03 11:55:34', '2018-12-03 11:55:34'),
(26, 'Maths Exam', 'Maths', 1, 1, 0, 0, 0, 4, 2, 1, '0', '2018-12-10 00:00:00', 100.00, 100.00, '0', 40.00, 0, 0, 1, '1', '2018-12-09 12:48:45', '2018-12-09 12:48:45'),
(27, 'English Exam', 'English', 1, 2, 0, 0, 0, 4, 2, 2, '0', '2018-12-11 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-09 13:40:20', '2018-12-09 13:40:20'),
(28, 'Physics', 'Physics', 1, 3, 0, 0, 0, 4, 2, 3, '0', '2018-12-12 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-09 13:41:05', '2018-12-09 13:41:05'),
(29, 'Biology', 'Biology', 1, 4, 0, 0, 0, 4, 2, 4, '0', '2018-12-13 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-09 13:41:54', '2018-12-09 13:41:54'),
(30, 'Social Science', 'Social Science', 1, 5, 0, 0, 0, 4, 1, 5, '0', '2018-12-14 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-09 13:42:43', '2018-12-09 13:42:43'),
(31, 'Chemistry', 'Chemistry', 1, 5, 0, 0, 0, 4, 2, 7, '0', '2018-12-14 00:00:00', 100.00, 100.00, '0', 35.00, 0, 0, 1, '1', '2018-12-09 13:47:08', '2018-12-29 13:13:46'),
(32, 'Computer Specialization', 'Computer Specialization', 1, 4, 1, 1, 1, 1, 1, 2, '0', '2019-01-31 00:00:00', 50.00, 50.00, '0', 10.00, 0, 0, 1, '1', '2019-02-02 09:57:31', '2019-02-02 09:57:31');

-- --------------------------------------------------------

--
-- Table structure for table `exams_history`
--

CREATE TABLE `exams_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `reportCardName` varchar(200) DEFAULT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `examIntervalId` smallint(2) UNSIGNED DEFAULT NULL,
  `examPartId` tinyint(2) UNSIGNED DEFAULT '0',
  `examAssessmentId` tinyint(2) UNSIGNED DEFAULT '0',
  `examSkillsId` smallint(5) UNSIGNED DEFAULT '0',
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `subjectId` tinyint(2) UNSIGNED DEFAULT '0',
  `examType` enum('0','1') DEFAULT '0' COMMENT '0=>Written,1=>Oral',
  `examDate` datetime DEFAULT NULL,
  `examMarks` float(5,2) UNSIGNED DEFAULT NULL,
  `reportCardMarks` float(5,2) UNSIGNED DEFAULT NULL,
  `reportCardObtainedMarksRounding` enum('0','1','2') DEFAULT NULL COMMENT '0=>Round,1=>Floor,2=>Ceil',
  `passingMarks` float(5,2) DEFAULT NULL,
  `excludeInTotalMarks` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `exam_assessment`
--

CREATE TABLE `exam_assessment` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_assessment`
--

INSERT INTO `exam_assessment` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Reasoning', 1, '1', '2018-07-12 17:50:18', '2018-07-12 17:50:18'),
(2, 'Analytics', 2, '1', '2018-07-12 17:50:36', '2018-07-12 17:50:36'),
(3, 'exam assessment', 255, '0', '2018-07-25 14:54:02', '2018-07-25 14:54:02'),
(4, 'Reasoning', 1, '1', '2018-07-25 15:32:15', '2018-07-25 15:32:15'),
(5, 'aaaaaaaaaa', 22, '1', '2018-12-28 17:56:08', '2018-12-28 17:56:16');

-- --------------------------------------------------------

--
-- Table structure for table `exam_intervals`
--

CREATE TABLE `exam_intervals` (
  `id` smallint(2) UNSIGNED NOT NULL,
  `examIntervalName` varchar(50) DEFAULT NULL,
  `useInClassMarkSheet` enum('0','1') DEFAULT '1' COMMENT 'can use for exam interval show inmark sheet as weekly test will not be part of the class amrk sheet',
  `useInReportCard` enum('0','1') DEFAULT '0' COMMENT 'can use in report card or not',
  `reportCardPercentage` float(5,2) UNSIGNED DEFAULT '0.00' COMMENT 'percentage of exam use in report card',
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_intervals`
--

INSERT INTO `exam_intervals` (`id`, `examIntervalName`, `useInClassMarkSheet`, `useInReportCard`, `reportCardPercentage`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Inerval1', '1', '1', 0.00, 255, '1', '2018-07-12 15:35:40', '2018-08-22 13:19:31'),
(2, 'Inerval2', '1', '1', 0.00, 2, '1', '2018-07-12 15:35:54', '2018-07-19 11:46:05'),
(3, 'Inerval3', '1', '1', 0.00, 4, '1', '2018-07-12 16:59:30', '2018-07-12 16:59:30'),
(4, 'Inerval4', '1', '1', 0.00, 0, '1', '2018-07-19 16:56:45', '2018-07-19 16:56:45'),
(5, 'Inerval5', '1', '0', 0.00, 255, '1', '2018-07-19 17:10:04', '2018-07-19 17:11:19'),
(6, 'Inerval6', '1', '0', 0.00, 255, '1', '2018-07-19 17:28:00', '2018-07-25 10:37:05'),
(7, 'Inerval7', '1', '1', 0.00, 4, '1', '2018-07-24 17:29:04', '2018-07-24 17:29:14'),
(8, 'Inerval8', '1', '0', 0.00, 2, '1', '2018-07-24 17:29:57', '2018-07-24 17:29:57'),
(9, 'Inerval9', '1', '1', 0.00, 2, '1', '2018-07-25 10:36:52', '2018-07-25 10:36:52'),
(10, 'Inerval10', '1', '0', 0.00, 255, '1', '2018-07-19 17:10:04', '2018-07-19 17:11:19'),
(11, 'Inerval11', '1', '0', 0.00, 5, '1', '2018-11-30 12:36:12', '2018-11-30 12:36:12');

-- --------------------------------------------------------

--
-- Table structure for table `exam_part`
--

CREATE TABLE `exam_part` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_part`
--

INSERT INTO `exam_part` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'first part', 1, '1', '2018-07-12 17:20:37', '2018-07-24 14:43:23'),
(2, 'Second part', 2, '1', '2018-07-12 17:21:43', '2018-07-12 17:21:43'),
(3, 'Exam Part1', 12, '1', '2018-07-24 14:31:09', '2018-07-24 14:31:09'),
(4, 'first part', 1, '1', '2018-07-24 14:44:47', '2018-07-24 14:44:47'),
(5, 'test', 4, '1', '2018-12-29 10:31:19', '2018-12-29 10:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `exam_skills`
--

CREATE TABLE `exam_skills` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `skillCategoryId` tinyint(2) UNSIGNED DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `description` text,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_skills`
--

INSERT INTO `exam_skills` (`id`, `skillCategoryId`, `name`, `flow`, `description`, `isActive`, `created`, `modified`) VALUES
(1, 5, 'Set your goal', 1, '', '1', '2018-07-12 17:40:11', '2018-07-12 17:40:11'),
(2, 1, 'Manage your time', 5, '', '1', '2018-07-12 17:40:39', '2018-07-12 17:40:39'),
(3, 5, 'Create mind maps', 3, '', '1', '2018-07-12 17:41:10', '2018-07-12 17:41:10'),
(4, 0, 'exam_skills1', 255, 'sdfsd', '1', '2018-07-24 15:31:08', '2018-07-24 15:31:08'),
(5, 1, 'exam_skills2', 43, '', '0', '2018-07-24 15:31:29', '2018-07-24 16:07:54');

-- --------------------------------------------------------

--
-- Table structure for table `exam_skills_category`
--

CREATE TABLE `exam_skills_category` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `parentId` tinyint(2) UNSIGNED DEFAULT '0',
  `name` varchar(100) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_skills_category`
--

INSERT INTO `exam_skills_category` (`id`, `parentId`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 0, 'Aptitude', 1, '1', '2018-07-12 17:35:31', '2018-07-12 17:35:31'),
(2, 0, 'Management/Leadership', 1, '1', '2018-07-12 17:37:08', '2018-07-12 17:37:08'),
(3, 0, 'Analytical', 2, '1', '2018-07-12 17:37:28', '2018-07-12 17:37:28'),
(4, 0, 'Creative', 4, '1', '2018-07-12 17:38:05', '2018-07-12 17:38:05'),
(5, 0, 'Communication', 5, '1', '2018-07-12 17:38:26', '2018-07-12 17:38:26'),
(6, 0, 'exam_skills_category', 23, '0', '2018-07-25 14:07:43', '2018-07-25 14:17:00'),
(7, 0, 'Creative', 4, '1', '2018-07-25 14:17:22', '2018-07-25 14:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `exam_student_map`
--

CREATE TABLE `exam_student_map` (
  `id` int(11) UNSIGNED NOT NULL,
  `examId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `present` tinyint(2) DEFAULT '0' COMMENT '-1 Ignore ,0=>Absent,1=>Present',
  `obtainedMarks` float(5,2) DEFAULT '0.00',
  `graceMarks` double(10,2) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_student_map`
--

INSERT INTO `exam_student_map` (`id`, `examId`, `classId`, `sectionId`, `studentId`, `present`, `obtainedMarks`, `graceMarks`, `created`, `modified`) VALUES
(1, 1, 0, 0, 1, 1, 2.00, 0.00, '2018-07-12 16:32:23', '2018-07-25 16:34:55'),
(2, 1, 0, 0, 2, 1, 2.00, 0.00, '2018-07-12 16:32:23', '2018-07-25 16:34:55'),
(3, 2, 0, 0, 1, 1, 98.00, 0.00, '2018-07-12 17:12:33', '2018-07-25 16:47:10'),
(4, 2, 0, 0, 2, 1, 88.00, 0.00, '2018-07-12 17:12:33', '2018-07-25 16:47:10'),
(5, 4, 0, 0, 1, 1, 29.00, 0.00, '2018-07-13 09:44:48', '2018-07-19 11:44:08'),
(6, 4, 0, 0, 2, 1, 29.00, 0.00, '2018-07-13 09:44:48', '2018-07-19 11:44:08'),
(7, 5, 0, 0, 1, 1, 1.00, 0.00, '2018-07-19 10:46:02', '2018-07-19 11:43:57'),
(8, 5, 0, 0, 2, 1, 23.00, 0.00, '2018-07-19 10:46:02', '2018-07-19 11:43:57'),
(9, 5, 0, 0, 4, 1, 1.00, 0.00, '2018-07-19 10:46:02', '2018-07-19 11:43:57'),
(10, 4, 0, 0, 4, 1, 0.00, 0.00, '2018-07-19 11:44:08', '2018-07-19 11:44:08'),
(11, 6, 0, 0, 1, 0, 12.00, 0.00, '2018-07-24 17:17:52', '2018-07-25 10:35:08'),
(12, 6, 0, 0, 2, 0, 60.00, 0.00, '2018-07-24 17:17:52', '2018-07-25 10:35:08'),
(13, 6, 0, 0, 4, 0, 0.00, 0.00, '2018-07-24 17:17:52', '2018-07-25 10:35:08'),
(14, 1, 0, 0, 4, 1, 20.00, 0.00, '2018-07-25 16:34:55', '2018-07-25 16:34:55'),
(15, 2, 0, 0, 4, 1, 0.00, 0.00, '2018-07-25 16:45:12', '2018-07-25 16:47:10'),
(16, 8, 0, 0, 8, 1, 30.00, 13.00, '2018-07-28 11:07:38', '2018-08-12 22:09:32'),
(17, 9, 0, 0, 12, 1, 23.00, 0.00, '2018-08-17 11:30:48', '2018-08-17 11:34:13'),
(18, 10, 0, 0, 12, 1, 23.00, 5.00, '2018-08-17 12:42:08', '2018-08-17 12:42:08'),
(19, 13, 0, 0, 14, 1, 90.00, 4.00, '2018-08-17 13:00:56', '2018-10-11 22:46:00'),
(20, 12, 0, 0, 14, 1, 90.00, 0.00, '2018-08-17 13:01:36', '2018-08-17 13:01:36'),
(21, 11, 0, 0, 14, 1, 43.00, 2.00, '2018-08-17 13:01:51', '2018-08-17 13:07:37'),
(22, 14, 0, 0, 5, 1, 55.00, 0.00, '2018-08-22 13:15:19', '2018-09-09 09:29:37'),
(23, 14, 0, 0, 13, 1, 0.00, 0.00, '2018-08-22 13:15:19', '2018-09-09 09:29:37'),
(24, 13, 0, 0, 16, 1, 50.00, 12.00, '2018-10-11 22:46:00', '2018-10-11 22:46:00'),
(25, 13, 0, 0, 17, 1, 50.00, 12.00, '2018-10-11 22:46:00', '2018-10-11 22:46:00'),
(26, 20, 0, 0, 18, 1, 95.00, 0.00, '2018-11-30 11:04:01', '2018-12-04 09:52:57'),
(27, 20, 0, 0, 20, 0, 85.00, 0.00, '2018-11-30 11:09:46', '2018-12-04 09:52:57'),
(28, 20, 0, 0, 22, 1, 78.00, 0.00, '2018-11-30 11:14:44', '2018-12-04 09:52:57'),
(29, 21, 0, 0, 18, 1, 55.00, 0.00, '2018-11-30 11:50:40', '2018-12-04 10:03:38'),
(30, 21, 0, 0, 22, 1, 40.00, 0.00, '2018-11-30 11:50:40', '2018-12-04 10:03:38'),
(31, 22, 0, 0, 18, 1, 52.00, 0.00, '2018-11-30 11:53:44', '2018-12-04 10:02:25'),
(32, 22, 0, 0, 20, 1, 55.00, 0.00, '2018-11-30 11:53:44', '2018-12-04 10:02:25'),
(33, 22, 0, 0, 22, 1, 78.00, 0.00, '2018-11-30 11:53:44', '2018-12-04 10:02:25'),
(34, 20, 0, 0, 24, 1, 15.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(35, 20, 0, 0, 25, 1, 75.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(36, 20, 0, 0, 26, 1, 75.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(37, 20, 0, 0, 27, 1, 55.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(38, 20, 0, 0, 28, 1, 67.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(39, 20, 0, 0, 30, 1, 88.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(40, 20, 0, 0, 31, 1, 78.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(41, 20, 0, 0, 32, 1, 64.00, 0.00, '2018-12-04 09:52:57', '2018-12-04 09:52:57'),
(42, 22, 0, 0, 24, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(43, 22, 0, 0, 25, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(44, 22, 0, 0, 26, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(45, 22, 0, 0, 27, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(46, 22, 0, 0, 28, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(47, 22, 0, 0, 30, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(48, 22, 0, 0, 31, 1, 55.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(49, 22, 0, 0, 32, 1, 0.00, 0.00, '2018-12-04 10:02:25', '2018-12-04 10:02:25'),
(50, 21, 0, 0, 20, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(51, 21, 0, 0, 24, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(52, 21, 0, 0, 25, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(53, 21, 0, 0, 26, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(54, 21, 0, 0, 27, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(55, 21, 0, 0, 28, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(56, 21, 0, 0, 30, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(57, 21, 0, 0, 31, 1, 87.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(58, 21, 0, 0, 32, 1, 0.00, 0.00, '2018-12-04 10:03:38', '2018-12-04 10:03:38'),
(59, 31, 0, 0, 6, 1, 70.00, 0.00, '2018-12-09 13:47:49', '2018-12-09 13:53:19'),
(60, 27, 0, 0, 6, 1, 55.00, 0.00, '2018-12-09 13:49:29', '2018-12-09 13:49:29'),
(61, 29, 0, 0, 6, 1, 60.00, 0.00, '2018-12-09 13:49:34', '2018-12-09 13:49:34'),
(62, 28, 0, 0, 6, 1, 89.00, 0.00, '2018-12-09 13:49:38', '2018-12-09 13:49:38'),
(63, 26, 0, 0, 6, 1, 87.00, 0.00, '2018-12-09 13:51:54', '2018-12-09 13:51:54'),
(64, 17, 0, 0, 10, 0, 0.00, 0.00, '2019-01-10 14:27:56', '2019-01-10 14:27:56'),
(65, 17, 0, 0, 7, 1, 0.00, 0.00, '2019-01-10 14:27:56', '2019-01-10 14:27:56'),
(66, 16, 0, 0, 10, 1, 2.00, 0.00, '2019-01-29 10:49:39', '2019-01-29 10:49:39'),
(67, 32, 0, 0, 4, 1, 0.00, 0.00, '2019-02-02 09:57:48', '2019-02-02 09:57:48'),
(68, 32, 0, 0, 1, 1, 0.00, 0.00, '2019-02-02 09:57:48', '2019-02-02 09:57:48'),
(69, 32, 0, 0, 9, 1, 15.00, 0.00, '2019-02-02 09:57:48', '2019-02-02 09:57:48');

-- --------------------------------------------------------

--
-- Table structure for table `exam_student_map_history`
--

CREATE TABLE `exam_student_map_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `examId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `present` tinyint(2) DEFAULT '0' COMMENT '-1 Ignore ,0=>Absent,1=>Present',
  `obtainedMarks` float(5,2) DEFAULT '0.00',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) UNSIGNED NOT NULL,
  `class_id` int(11) NOT NULL,
  `new_old` varchar(5) NOT NULL,
  `academicYearId` int(11) NOT NULL,
  `head1_apr` varchar(10) DEFAULT NULL,
  `head2_apr` varchar(10) DEFAULT NULL,
  `head3_apr` varchar(10) DEFAULT NULL,
  `head4_apr` varchar(10) DEFAULT NULL,
  `head5_apr` varchar(10) DEFAULT NULL,
  `head6_apr` varchar(10) DEFAULT NULL,
  `head7_apr` varchar(10) DEFAULT NULL,
  `head8_apr` varchar(10) DEFAULT NULL,
  `head9_apr` varchar(10) DEFAULT NULL,
  `head10_apr` varchar(10) DEFAULT NULL,
  `head11_apr` varchar(10) DEFAULT NULL,
  `head12_apr` varchar(10) DEFAULT NULL,
  `head13_apr` varchar(10) DEFAULT NULL,
  `head14_apr` varchar(10) DEFAULT NULL,
  `head15_apr` varchar(10) DEFAULT NULL,
  `head1_may` varchar(10) DEFAULT NULL,
  `head2_may` varchar(10) DEFAULT NULL,
  `head3_may` varchar(10) DEFAULT NULL,
  `head4_may` varchar(10) DEFAULT NULL,
  `head5_may` varchar(10) DEFAULT NULL,
  `head6_may` varchar(10) DEFAULT NULL,
  `head7_may` varchar(10) DEFAULT NULL,
  `head8_may` varchar(10) DEFAULT NULL,
  `head9_may` varchar(10) DEFAULT NULL,
  `head10_may` varchar(10) DEFAULT NULL,
  `head11_may` varchar(10) DEFAULT NULL,
  `head12_may` varchar(10) DEFAULT NULL,
  `head13_may` varchar(10) DEFAULT NULL,
  `head14_may` varchar(10) DEFAULT NULL,
  `head15_may` varchar(10) DEFAULT NULL,
  `head1_jun` varchar(10) DEFAULT NULL,
  `head2_jun` varchar(10) DEFAULT NULL,
  `head3_jun` varchar(10) DEFAULT NULL,
  `head4_jun` varchar(10) DEFAULT NULL,
  `head5_jun` varchar(10) DEFAULT NULL,
  `head6_jun` varchar(10) DEFAULT NULL,
  `head7_jun` varchar(10) DEFAULT NULL,
  `head8_jun` varchar(10) DEFAULT NULL,
  `head9_jun` varchar(10) DEFAULT NULL,
  `head10_jun` varchar(10) DEFAULT NULL,
  `head11_jun` varchar(10) DEFAULT NULL,
  `head12_jun` varchar(10) DEFAULT NULL,
  `head13_jun` varchar(10) DEFAULT NULL,
  `head14_jun` varchar(10) DEFAULT NULL,
  `head15_jun` varchar(10) DEFAULT NULL,
  `head1_jul` varchar(10) DEFAULT NULL,
  `head2_jul` varchar(10) DEFAULT NULL,
  `head3_jul` varchar(10) DEFAULT NULL,
  `head4_jul` varchar(10) DEFAULT NULL,
  `head5_jul` varchar(10) DEFAULT NULL,
  `head6_jul` varchar(10) DEFAULT NULL,
  `head7_jul` varchar(10) DEFAULT NULL,
  `head8_jul` varchar(10) DEFAULT NULL,
  `head9_jul` varchar(10) DEFAULT NULL,
  `head10_jul` varchar(10) DEFAULT NULL,
  `head11_jul` varchar(10) DEFAULT NULL,
  `head12_jul` varchar(10) DEFAULT NULL,
  `head13_jul` varchar(10) DEFAULT NULL,
  `head14_jul` varchar(10) DEFAULT NULL,
  `head15_jul` varchar(10) DEFAULT NULL,
  `head1_aug` varchar(10) DEFAULT NULL,
  `head2_aug` varchar(10) DEFAULT NULL,
  `head3_aug` varchar(10) DEFAULT NULL,
  `head4_aug` varchar(10) DEFAULT NULL,
  `head5_aug` varchar(10) DEFAULT NULL,
  `head6_aug` varchar(10) DEFAULT NULL,
  `head7_aug` varchar(10) DEFAULT NULL,
  `head8_aug` varchar(10) DEFAULT NULL,
  `head9_aug` varchar(10) DEFAULT NULL,
  `head10_aug` varchar(10) DEFAULT NULL,
  `head11_aug` varchar(10) DEFAULT NULL,
  `head12_aug` varchar(10) DEFAULT NULL,
  `head13_aug` varchar(10) DEFAULT NULL,
  `head14_aug` varchar(10) DEFAULT NULL,
  `head15_aug` varchar(10) DEFAULT NULL,
  `head1_sep` varchar(10) DEFAULT NULL,
  `head2_sep` varchar(10) DEFAULT NULL,
  `head3_sep` varchar(10) DEFAULT NULL,
  `head4_sep` varchar(10) DEFAULT NULL,
  `head5_sep` varchar(10) DEFAULT NULL,
  `head6_sep` varchar(10) DEFAULT NULL,
  `head7_sep` varchar(10) DEFAULT NULL,
  `head8_sep` varchar(10) DEFAULT NULL,
  `head9_sep` varchar(10) DEFAULT NULL,
  `head10_sep` varchar(10) DEFAULT NULL,
  `head11_sep` varchar(10) DEFAULT NULL,
  `head12_sep` varchar(10) DEFAULT NULL,
  `head13_sep` varchar(10) DEFAULT NULL,
  `head14_sep` varchar(10) DEFAULT NULL,
  `head15_sep` varchar(10) DEFAULT NULL,
  `head1_oct` varchar(10) DEFAULT NULL,
  `head2_oct` varchar(10) DEFAULT NULL,
  `head3_oct` varchar(10) DEFAULT NULL,
  `head4_oct` varchar(10) DEFAULT NULL,
  `head5_oct` varchar(10) DEFAULT NULL,
  `head6_oct` varchar(10) DEFAULT NULL,
  `head7_oct` varchar(10) DEFAULT NULL,
  `head8_oct` varchar(10) DEFAULT NULL,
  `head9_oct` varchar(10) DEFAULT NULL,
  `head10_oct` varchar(10) DEFAULT NULL,
  `head11_oct` varchar(10) DEFAULT NULL,
  `head12_oct` varchar(10) DEFAULT NULL,
  `head13_oct` varchar(10) DEFAULT NULL,
  `head14_oct` varchar(10) DEFAULT NULL,
  `head15_oct` varchar(10) DEFAULT NULL,
  `head1_nov` varchar(10) DEFAULT NULL,
  `head2_nov` varchar(10) DEFAULT NULL,
  `head3_nov` varchar(10) DEFAULT NULL,
  `head4_nov` varchar(10) DEFAULT NULL,
  `head5_nov` varchar(10) DEFAULT NULL,
  `head6_nov` varchar(10) DEFAULT NULL,
  `head7_nov` varchar(10) DEFAULT NULL,
  `head8_nov` varchar(10) DEFAULT NULL,
  `head9_nov` varchar(10) DEFAULT NULL,
  `head10_nov` varchar(10) DEFAULT NULL,
  `head11_nov` varchar(10) DEFAULT NULL,
  `head12_nov` varchar(10) DEFAULT NULL,
  `head13_nov` varchar(10) DEFAULT NULL,
  `head14_nov` varchar(10) DEFAULT NULL,
  `head15_nov` varchar(10) DEFAULT NULL,
  `head1_dec` varchar(10) DEFAULT NULL,
  `head2_dec` varchar(10) DEFAULT NULL,
  `head3_dec` varchar(10) DEFAULT NULL,
  `head4_dec` varchar(10) DEFAULT NULL,
  `head5_dec` varchar(10) DEFAULT NULL,
  `head6_dec` varchar(10) DEFAULT NULL,
  `head7_dec` varchar(10) DEFAULT NULL,
  `head8_dec` varchar(10) DEFAULT NULL,
  `head9_dec` varchar(10) DEFAULT NULL,
  `head10_dec` varchar(10) DEFAULT NULL,
  `head11_dec` varchar(10) DEFAULT NULL,
  `head12_dec` varchar(10) DEFAULT NULL,
  `head13_dec` varchar(10) DEFAULT NULL,
  `head14_dec` varchar(10) DEFAULT NULL,
  `head15_dec` varchar(10) DEFAULT NULL,
  `head1_jan` varchar(10) DEFAULT NULL,
  `head2_jan` varchar(10) DEFAULT NULL,
  `head3_jan` varchar(10) DEFAULT NULL,
  `head4_jan` varchar(10) DEFAULT NULL,
  `head5_jan` varchar(10) DEFAULT NULL,
  `head6_jan` varchar(10) DEFAULT NULL,
  `head7_jan` varchar(10) DEFAULT NULL,
  `head8_jan` varchar(10) DEFAULT NULL,
  `head9_jan` varchar(10) DEFAULT NULL,
  `head10_jan` varchar(10) DEFAULT NULL,
  `head11_jan` varchar(10) DEFAULT NULL,
  `head12_jan` varchar(10) DEFAULT NULL,
  `head13_jan` varchar(10) DEFAULT NULL,
  `head14_jan` varchar(10) DEFAULT NULL,
  `head15_jan` varchar(10) DEFAULT NULL,
  `head1_feb` varchar(10) DEFAULT NULL,
  `head2_feb` varchar(10) DEFAULT NULL,
  `head3_feb` varchar(10) DEFAULT NULL,
  `head4_feb` varchar(10) DEFAULT NULL,
  `head5_feb` varchar(10) DEFAULT NULL,
  `head6_feb` varchar(10) DEFAULT NULL,
  `head7_feb` varchar(10) DEFAULT NULL,
  `head8_feb` varchar(10) DEFAULT NULL,
  `head9_feb` varchar(10) DEFAULT NULL,
  `head10_feb` varchar(10) DEFAULT NULL,
  `head11_feb` varchar(10) DEFAULT NULL,
  `head12_feb` varchar(10) DEFAULT NULL,
  `head13_feb` varchar(10) DEFAULT NULL,
  `head14_feb` varchar(10) DEFAULT NULL,
  `head15_feb` varchar(10) DEFAULT NULL,
  `head1_mar` varchar(10) DEFAULT NULL,
  `head2_mar` varchar(10) DEFAULT NULL,
  `head3_mar` varchar(10) DEFAULT NULL,
  `head4_mar` varchar(10) DEFAULT NULL,
  `head5_mar` varchar(10) DEFAULT NULL,
  `head6_mar` varchar(10) DEFAULT NULL,
  `head7_mar` varchar(10) DEFAULT NULL,
  `head8_mar` varchar(10) DEFAULT NULL,
  `head9_mar` varchar(10) DEFAULT NULL,
  `head10_mar` varchar(10) DEFAULT NULL,
  `head11_mar` varchar(10) DEFAULT NULL,
  `head12_mar` varchar(10) DEFAULT NULL,
  `head13_mar` varchar(10) DEFAULT NULL,
  `head14_mar` varchar(10) DEFAULT NULL,
  `head15_mar` varchar(10) DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `class_id`, `new_old`, `academicYearId`, `head1_apr`, `head2_apr`, `head3_apr`, `head4_apr`, `head5_apr`, `head6_apr`, `head7_apr`, `head8_apr`, `head9_apr`, `head10_apr`, `head11_apr`, `head12_apr`, `head13_apr`, `head14_apr`, `head15_apr`, `head1_may`, `head2_may`, `head3_may`, `head4_may`, `head5_may`, `head6_may`, `head7_may`, `head8_may`, `head9_may`, `head10_may`, `head11_may`, `head12_may`, `head13_may`, `head14_may`, `head15_may`, `head1_jun`, `head2_jun`, `head3_jun`, `head4_jun`, `head5_jun`, `head6_jun`, `head7_jun`, `head8_jun`, `head9_jun`, `head10_jun`, `head11_jun`, `head12_jun`, `head13_jun`, `head14_jun`, `head15_jun`, `head1_jul`, `head2_jul`, `head3_jul`, `head4_jul`, `head5_jul`, `head6_jul`, `head7_jul`, `head8_jul`, `head9_jul`, `head10_jul`, `head11_jul`, `head12_jul`, `head13_jul`, `head14_jul`, `head15_jul`, `head1_aug`, `head2_aug`, `head3_aug`, `head4_aug`, `head5_aug`, `head6_aug`, `head7_aug`, `head8_aug`, `head9_aug`, `head10_aug`, `head11_aug`, `head12_aug`, `head13_aug`, `head14_aug`, `head15_aug`, `head1_sep`, `head2_sep`, `head3_sep`, `head4_sep`, `head5_sep`, `head6_sep`, `head7_sep`, `head8_sep`, `head9_sep`, `head10_sep`, `head11_sep`, `head12_sep`, `head13_sep`, `head14_sep`, `head15_sep`, `head1_oct`, `head2_oct`, `head3_oct`, `head4_oct`, `head5_oct`, `head6_oct`, `head7_oct`, `head8_oct`, `head9_oct`, `head10_oct`, `head11_oct`, `head12_oct`, `head13_oct`, `head14_oct`, `head15_oct`, `head1_nov`, `head2_nov`, `head3_nov`, `head4_nov`, `head5_nov`, `head6_nov`, `head7_nov`, `head8_nov`, `head9_nov`, `head10_nov`, `head11_nov`, `head12_nov`, `head13_nov`, `head14_nov`, `head15_nov`, `head1_dec`, `head2_dec`, `head3_dec`, `head4_dec`, `head5_dec`, `head6_dec`, `head7_dec`, `head8_dec`, `head9_dec`, `head10_dec`, `head11_dec`, `head12_dec`, `head13_dec`, `head14_dec`, `head15_dec`, `head1_jan`, `head2_jan`, `head3_jan`, `head4_jan`, `head5_jan`, `head6_jan`, `head7_jan`, `head8_jan`, `head9_jan`, `head10_jan`, `head11_jan`, `head12_jan`, `head13_jan`, `head14_jan`, `head15_jan`, `head1_feb`, `head2_feb`, `head3_feb`, `head4_feb`, `head5_feb`, `head6_feb`, `head7_feb`, `head8_feb`, `head9_feb`, `head10_feb`, `head11_feb`, `head12_feb`, `head13_feb`, `head14_feb`, `head15_feb`, `head1_mar`, `head2_mar`, `head3_mar`, `head4_mar`, `head5_mar`, `head6_mar`, `head7_mar`, `head8_mar`, `head9_mar`, `head10_mar`, `head11_mar`, `head12_mar`, `head13_mar`, `head14_mar`, `head15_mar`, `created`, `modified`) VALUES
(1, 1, 'new', 1, '37000', '13000', '1700', '10500', '', '', '4555', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '2018-12-06 12:14:41', '2018-12-31 10:33:35'),
(2, 4, 'new', 1, '37000', '13000', '1700', '10500', '', '', '', '700', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '2018-12-07 16:00:20', '2018-12-07 16:01:11'),
(3, 1, 'old', 1, '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '2018-12-07 16:55:16', '2018-12-07 16:55:16'),
(4, 7, 'new', 1, '25000', '2000', '', '1000', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1500', '', '', '', '', '', '2018-12-07 17:28:20', '2018-12-07 17:28:20'),
(5, 2, 'new', 1, '', '', '', '', '', '', '2000', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2018-12-22 10:57:55', '2018-12-22 10:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `fee_class_section_map`
--

CREATE TABLE `fee_class_section_map` (
  `feeId` int(11) UNSIGNED DEFAULT NULL,
  `classId` int(11) UNSIGNED DEFAULT NULL,
  `sectionId` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fee_class_section_map`
--

INSERT INTO `fee_class_section_map` (`feeId`, `classId`, `sectionId`) VALUES
(2, 1, 1),
(3, 2, 2),
(4, 2, 2),
(5, 1, 1),
(6, 2, 2),
(7, 1, 2),
(8, 1, 2),
(9, 3, 3),
(10, 1, 1),
(10, 1, 2),
(10, 2, 2),
(10, 3, 3),
(11, 4, 4),
(12, 2, 2),
(13, 4, 4),
(14, 4, 4),
(15, 4, 4),
(1, 1, 1),
(16, 4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `fee_discounts`
--

CREATE TABLE `fee_discounts` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(100) DEFAULT NULL,
  `detail` varchar(200) DEFAULT NULL,
  `discountType` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1=>Percentage Descount, 2=>Fixed Discount',
  `discount` smallint(5) UNSIGNED DEFAULT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fee_dis_category`
--

CREATE TABLE `fee_dis_category` (
  `id` int(11) NOT NULL,
  `fee_category` text NOT NULL,
  `head` varchar(15) NOT NULL,
  `type` varchar(10) NOT NULL,
  `value` int(11) NOT NULL,
  `academic_year` int(11) NOT NULL,
  `fee_category_name` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fee_dis_category`
--

INSERT INTO `fee_dis_category` (`id`, `fee_category`, `head`, `type`, `value`, `academic_year`, `fee_category_name`, `created_by`, `created`, `modified`) VALUES
(1, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head1', 'PERCENT', 100, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(2, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head2', 'PERCENT', 10, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(3, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head3', 'AMOUNT', 11, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(4, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head4', 'PERCENT', 100, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(5, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head5', 'PERCENT', 1, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(6, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head6', 'PERCENT', 5, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(7, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head7', 'AMOUNT', 10, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(8, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head8', 'PERCENT', 10, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(9, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head9', 'AMOUNT', 100, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(10, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head10', 'PERCENT', 90, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(11, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head11', 'PERCENT', 1, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(12, 'Admission Fee-100 & Caution Fee-10 & Development Fee-11 & Annual Charges-100 & NIC PACE Charges-1 & Smart Class-5 & Splash Class-10 & Splash Pool-10 & Study Material-100 & Tuition Fees-90 & Computer Charges-1', 'head16', 'PERCENT', 11, 1, 'Test Discount', 1, '2018-12-13 10:03:16', '2018-12-13 10:03:16'),
(13, 'Admission Fee-100 & Tuition Fees-100', 'head1', 'PERCENT', 100, 1, 'Nupur Dis', 1, '2018-12-28 09:51:08', '2018-12-28 09:51:08'),
(14, 'Admission Fee-100 & Tuition Fees-100', 'head10', 'PERCENT', 100, 1, 'Nupur Dis', 1, '2018-12-28 09:51:08', '2018-12-28 09:51:08'),
(15, 'Admission Fee-100', 'head1', 'PERCENT', 100, 1, 'Test One', 1, '2019-01-09 14:10:12', '2019-01-09 14:10:12'),
(16, 'Admission Fee-11', 'head1', 'PERCENT', 11, 1, 'wq', 1, '2019-01-14 14:20:27', '2019-01-14 14:20:27'),
(17, 'Admission Fee-33', 'head1', 'PERCENT', 33, 1, 'asdas', 1, '2019-01-21 09:04:50', '2019-01-21 09:04:50');

-- --------------------------------------------------------

--
-- Table structure for table `fee_frequency`
--

CREATE TABLE `fee_frequency` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fee_head`
--

CREATE TABLE `fee_head` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `feeTypeId` tinyint(2) UNSIGNED DEFAULT '0',
  `accountNameId` int(11) UNSIGNED DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `fee_types`
--

CREATE TABLE `fee_types` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `head1` varchar(50) NOT NULL,
  `head2` varchar(50) NOT NULL,
  `head3` varchar(50) NOT NULL,
  `head4` varchar(50) NOT NULL,
  `head5` varchar(50) NOT NULL,
  `head6` varchar(50) NOT NULL,
  `head7` varchar(50) NOT NULL,
  `head8` varchar(50) NOT NULL,
  `head9` varchar(50) NOT NULL,
  `head10` varchar(50) NOT NULL,
  `head11` varchar(50) NOT NULL,
  `head12` varchar(50) NOT NULL,
  `head13` varchar(50) NOT NULL,
  `head14` varchar(50) NOT NULL,
  `head15` varchar(50) NOT NULL,
  `transport` varchar(50) NOT NULL,
  `academicYearId` int(11) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fee_types`
--

INSERT INTO `fee_types` (`id`, `head1`, `head2`, `head3`, `head4`, `head5`, `head6`, `head7`, `head8`, `head9`, `head10`, `head11`, `head12`, `head13`, `head14`, `head15`, `transport`, `academicYearId`, `created`, `modified`) VALUES
(1, 'Admission Fee', 'Caution Fee', 'Development Fee', 'Annual Charges', 'NIC PACE Charges', 'Smart Class', 'Splash Class', 'Splash Pool', 'Study Material', 'Tuition Fees', 'Computer Charges', '', '', '', '', 'Transport', 1, '2018-12-06 12:11:14', '2018-12-19 09:59:28'),
(2, 'Admission Fee', 'Caution Fee', 'Development Fee', 'Annual Charges', 'NIC PACE Charges', 'Smart Class', 'Splash Class', 'Splash Pool', 'Study Material', 'Tuition Fees', 'Computer Charges', '', '', '', '', 'Transport', 2, '2018-12-06 12:11:14', '2018-12-19 09:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` int(11) UNSIGNED NOT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `holidayStartDate` date DEFAULT NULL,
  `holidayEndDate` date DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `academicYearId`, `name`, `classId`, `sectionId`, `holidayStartDate`, `holidayEndDate`, `isActive`, `created`, `modified`) VALUES
(1, 0, 'Deewali', 2, 2, '2018-08-06', '2018-08-07', '1', '2018-07-13 17:45:17', '2018-07-17 11:45:43'),
(2, 0, 'Holi', 1, 2, '2018-03-09', '2018-03-09', '1', '2018-07-17 10:06:06', '2018-07-17 10:11:11'),
(3, 0, 'gfghf', 1, 1, '2018-07-31', '2018-07-31', '0', '2018-08-20 15:41:37', '2018-08-20 15:41:37'),
(4, 0, 'sfdsaf', 1, 2, '2018-08-01', '2018-08-01', '0', '2018-08-20 15:41:45', '2018-08-20 15:41:45'),
(5, 0, 'dcvsdfgv', 1, 1, '2018-08-03', '2018-08-03', '0', '2018-08-20 15:41:52', '2018-08-20 15:41:52'),
(6, 0, 'xfedf', 1, 2, '2018-08-03', '2018-08-03', '0', '2018-08-20 15:42:01', '2018-08-20 15:42:01'),
(7, 0, 'xfedf', 2, 2, '2018-08-03', '2018-08-03', '0', '2018-08-20 15:42:01', '2018-08-20 15:42:01'),
(8, 0, 'Srfergf', 1, 1, '2018-08-04', '2018-08-04', '0', '2018-08-20 15:42:10', '2018-08-20 15:42:10'),
(9, 0, 'zcxdvsdf', 0, 0, '2018-08-30', '2018-08-30', '0', '2018-08-20 15:42:28', '2018-08-20 15:42:28'),
(10, 0, 'xvcd', 1, 2, '2018-08-07', '2018-08-08', '1', '2018-08-20 15:42:42', '2018-08-20 15:42:42'),
(11, 0, 'cvf', 1, 1, '2018-09-01', '2018-09-01', '0', '2018-08-20 15:43:00', '2018-08-20 15:43:00'),
(12, 0, 'cvf', 1, 2, '2018-09-01', '2018-09-01', '0', '2018-08-20 15:43:00', '2018-08-20 15:43:00'),
(13, 0, 'xzcxvcxv', 0, 0, '2018-09-14', '2018-09-14', '1', '2018-08-20 15:43:29', '2018-08-20 15:43:29'),
(14, 0, 'Diwali', 2, 1, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(15, 0, 'Diwali', 2, 2, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(16, 0, 'Diwali', 2, 6, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(17, 0, 'Diwali', 1, 1, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(18, 0, 'Diwali', 1, 2, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(19, 0, 'Diwali', 1, 6, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(20, 0, 'Diwali', 3, 3, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(21, 0, 'Diwali', 3, 6, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(22, 0, 'Diwali', 4, 4, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(23, 0, 'Diwali', 4, 6, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(24, 0, 'Diwali', 5, 5, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(25, 0, 'Diwali', 5, 6, '2018-11-07', '2018-11-08', '1', '2018-11-03 16:11:45', '2018-11-03 16:11:45'),
(26, 0, 'Test Holiday', 1, 1, '2018-12-29', '2019-01-02', '1', '2018-12-29 11:50:21', '2018-12-29 11:50:21'),
(27, 0, 'Test Holiday', 1, 2, '2018-12-29', '2019-01-02', '1', '2018-12-29 11:50:21', '2018-12-29 11:50:21'),
(28, 0, 'Test Holiday', 1, 6, '2018-12-29', '2019-01-02', '1', '2018-12-29 11:50:21', '2018-12-29 11:50:21'),
(29, 0, 'Test Holiday', 2, 2, '2018-12-29', '2019-01-02', '1', '2018-12-29 11:50:21', '2018-12-29 11:50:21'),
(30, 0, 'Test Holiday', 2, 6, '2018-12-29', '2019-01-02', '1', '2018-12-29 11:50:21', '2018-12-29 11:50:21');

-- --------------------------------------------------------

--
-- Table structure for table `home_work`
--

CREATE TABLE `home_work` (
  `id` int(11) UNSIGNED NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_name` varchar(255) DEFAULT NULL,
  `uploaddate` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `home_work`
--

INSERT INTO `home_work` (`id`, `class_id`, `section_id`, `subject_name`, `uploaddate`, `description`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(10, 1, 1, 'Computer Specialization', '2019-02-05', 'sdadsadasdasd', 1, 1, '2019-02-05 14:32:47', '2019-02-05 14:32:47');

-- --------------------------------------------------------

--
-- Table structure for table `home_work_description`
--

CREATE TABLE `home_work_description` (
  `id` int(11) UNSIGNED NOT NULL,
  `home_work_id` int(11) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `fileName` varchar(255) DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `home_work_description`
--

INSERT INTO `home_work_description` (`id`, `home_work_id`, `description`, `fileName`, `isActive`, `created`, `modified`) VALUES
(15, 10, NULL, '10_5c595137d575e_1549357368.jpg', 1, '2019-02-05 14:32:48', '2019-02-05 14:32:48');

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `hostel_type` enum('Boys','Girls','Coed','Other','All') NOT NULL DEFAULT 'All',
  `number_of_floors` int(3) DEFAULT NULL,
  `hostel_incharge` varchar(150) NOT NULL,
  `hostel_incharge_mobile_no` varchar(20) NOT NULL,
  `in_time` text NOT NULL,
  `out_time` text NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hostels`
--

INSERT INTO `hostels` (`id`, `name`, `address`, `hostel_type`, `number_of_floors`, `hostel_incharge`, `hostel_incharge_mobile_no`, `in_time`, `out_time`, `created`, `modified`) VALUES
(1, 'Boys Vinayak Hostel', 'Noida Sector 120', 'Boys', 2, 'Bhawani', '9090909889', '01:59', '11:01', '2018-07-10 17:12:17', '2018-07-19 07:39:50'),
(2, 'Ashirwad girls hostel', 'New Delhi\nAkshardham', 'Girls', 2, 'Shiwani mathur', '909090988', '', '', '2018-07-11 09:37:47', '2018-07-11 09:38:09'),
(3, 'cvbvcbhvcx', 'cxghvhgfhfd', 'Coed', 0, 'Bhawani', 'hbfvhbgchfdgdf', '', '', '2018-07-11 13:28:03', '2018-07-11 14:21:22'),
(4, 'ABC Hostel', 'xyz street', 'Boys', 4, 'Himesh', '9849894589', '19:02', '05:00', '2018-07-13 16:26:02', '2018-07-13 16:26:02'),
(5, 'Anand Hostel', 'Street No. 12, Gate no.4, 3rd floor', 'Boys', 7, 'Shyam Kamal', 'hcgdfgdhfj', '18:00', '09:00', '2018-07-23 11:40:45', '2018-07-23 11:47:41'),
(6, 'Sharda Boys Hostel', 'New Delhi\nAshok nagar', 'Boys', 2, 'Bhawani', '9090909889', '07:59', '09:59', '2018-07-28 12:51:29', '2018-07-28 12:55:47'),
(7, 'Puja Girls hostel', 'New Delhi\nAshok nagar', 'Girls', 2, 'Shiwani Sharma', '9090909889', '10:00', '05:00', '2018-08-11 10:28:33', '2018-08-11 10:28:33'),
(8, 'TEST', 'New Delhi\nAshok nagar', 'Boys', 0, 'Bhawani', '8777777777', '23:00', '23:59', '2018-08-11 12:04:51', '2018-08-11 12:04:51'),
(9, 'Sudhir Hostel', 'XYZ puri', 'Boys', 3, 'Abc', '9898675677', '10:12', '06:12', '2018-08-17 12:28:08', '2018-08-17 12:28:08'),
(10, 'Hostel', 'House No.-25 Pashchim Vihar Delhi', 'Boys', 2, 'Ram Singh', '8800940203', '08:00', '10:00', '2018-08-17 12:54:15', '2018-08-23 12:18:08'),
(11, 'Gumber', 'dghsdgfh', 'Coed', 11, 'Kaka', '1234567890', '08:00', '10:00', '2018-08-17 16:31:12', '2018-08-18 14:18:31'),
(12, 'Hostel', 'dfsddfsdsd', 'Boys', 4, 'ram', '1234567890', '10:00', '02:25', '2018-08-17 17:02:00', '2018-08-17 17:02:00'),
(13, 'Kalyani Girls Hostel', 'Ab Block 110098', 'Girls', 5, 'Hemesh', '8888888888', '08:30', '18:30', '2018-08-23 11:53:24', '2018-08-23 11:54:38'),
(14, 'Krishna', 'Samastipur\nSamastipur\nSamastipur', 'Coed', 2, 'Raman mathur', '8888888888', '07:01', '23:04', '2018-11-02 10:06:59', '2018-11-02 10:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_floor_details`
--

CREATE TABLE `hostel_floor_details` (
  `id` int(11) NOT NULL,
  `hostel_id` int(11) NOT NULL,
  `floor_name` varchar(150) NOT NULL,
  `floor_number` int(11) NOT NULL,
  `no_of_rooms_on_floor` int(11) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hostel_floor_details`
--

INSERT INTO `hostel_floor_details` (`id`, `hostel_id`, `floor_name`, `floor_number`, `no_of_rooms_on_floor`, `created`, `modified`) VALUES
(1, 1, 'Floor No 1', 1, 5, '2018-07-10 17:15:33', '2018-08-18 13:01:49'),
(2, 1, 'Floor No 2', 2, 8, '2018-07-10 17:15:56', '2018-07-10 17:16:17'),
(3, 2, 'Floor No 1', 1, 10, '2018-07-11 09:38:39', '2018-07-11 09:38:39'),
(4, 2, 'Floor No 2', 2, 8, '2018-07-11 09:39:04', '2018-07-11 09:39:04'),
(5, 1, 'Ground Floor', 0, 3, '2018-07-11 14:23:40', '2018-07-11 14:24:53'),
(6, 4, 'Floor No 1', 1, 10, '2018-07-13 16:26:37', '2018-07-13 16:26:37'),
(7, 5, 'Floor No 1', 1, 15, '2018-07-23 12:07:31', '2018-07-23 12:07:31'),
(8, 6, 'Floor No 2', 2, 3, '2018-07-28 12:51:48', '2018-07-28 12:51:48'),
(9, 6, 'Ground Floor', 0, 3, '2018-07-28 12:52:04', '2018-07-28 12:52:04'),
(10, 6, 'Floor No 1', 1, 3, '2018-07-28 12:52:16', '2018-07-28 12:52:16'),
(11, 7, 'Ground Floor', 0, 8, '2018-08-11 10:29:03', '2018-08-11 10:29:03'),
(12, 7, 'Floor No 1', 1, 8, '2018-08-11 10:29:12', '2018-08-11 10:29:12'),
(13, 7, 'Floor No 2', 2, 5, '2018-08-11 10:29:28', '2018-08-11 10:29:28'),
(14, 9, 'Floor No 3', 3, 15, '2018-08-17 12:28:33', '2018-08-17 12:28:33'),
(15, 10, 'Ground Floor', 0, 3, '2018-08-17 12:57:49', '2018-08-17 12:57:49'),
(16, 11, 'Ground Floor', 0, 5, '2018-08-18 11:36:55', '2018-08-18 14:33:08'),
(17, 11, 'Floor No 1', 1, 6, '2018-08-18 11:37:11', '2018-08-18 14:37:31'),
(18, 10, 'Floor No 1', 1, 4, '2018-08-18 11:40:17', '2018-08-18 11:40:17'),
(19, 10, 'Floor No 2', 2, 2, '2018-08-18 11:57:00', '2018-08-18 11:57:00'),
(20, 12, 'Floor No 1', 1, 6, '2018-08-18 12:01:05', '2018-08-18 12:01:05'),
(21, 11, 'Floor No 2', 2, 3, '2018-08-18 14:19:25', '2018-08-18 14:19:25'),
(22, 11, 'Floor No 3', 3, 4, '2018-08-18 14:19:37', '2018-08-18 14:19:37'),
(23, 11, 'Floor No 4', 4, 5, '2018-08-18 14:19:45', '2018-08-18 14:19:45'),
(24, 11, 'Floor No 5', 5, 6, '2018-08-18 14:19:52', '2018-08-18 14:19:52'),
(25, 11, 'Floor No 6', 6, 7, '2018-08-18 14:19:59', '2018-08-18 14:19:59'),
(26, 11, 'Floor No 7', 7, 8, '2018-08-18 14:20:06', '2018-08-18 14:20:06'),
(27, 11, 'Floor No 8', 8, 9, '2018-08-18 14:20:17', '2018-08-18 14:20:17'),
(28, 11, 'Floor No 9', 9, 10, '2018-08-18 14:20:24', '2018-08-18 14:20:24'),
(29, 11, 'Floor No 10', 10, 11, '2018-08-18 14:20:33', '2018-08-18 14:20:33'),
(30, 11, 'Floor No 11', 11, 12, '2018-08-18 14:20:57', '2018-08-18 14:20:57'),
(31, 13, 'Floor No 1', 1, 10, '2018-08-23 12:55:18', '2018-08-23 12:55:18'),
(32, 13, 'Floor No 2', 2, 10, '2018-08-23 12:55:57', '2018-08-23 13:11:33'),
(33, 14, 'Floor No 2', 2, 3, '2018-11-02 10:07:54', '2018-11-02 10:07:54');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_rooms`
--

CREATE TABLE `hostel_rooms` (
  `id` int(11) NOT NULL,
  `hostel_id` int(11) NOT NULL,
  `hostel_floor_detail_id` int(11) NOT NULL,
  `room_no` varchar(5) NOT NULL,
  `room_name` varchar(100) DEFAULT NULL,
  `room_sharing_properties` enum('Single','Double','3 Bed','4 Bed','5 Bed','6 Bed') DEFAULT NULL,
  `air_conditioned` enum('Yes','No') DEFAULT NULL,
  `room_fee_per_year` int(9) DEFAULT NULL,
  `created` varchar(56) DEFAULT NULL,
  `modified` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hostel_rooms`
--

INSERT INTO `hostel_rooms` (`id`, `hostel_id`, `hostel_floor_detail_id`, `room_no`, `room_name`, `room_sharing_properties`, `air_conditioned`, `room_fee_per_year`, `created`, `modified`) VALUES
(1, 1, 1, '1003', 'Room1', '3 Bed', 'Yes', 600000, '2018-07-10 17:19:18', '2018-07-12 15:09:13'),
(2, 1, 1, '1002', 'Room2', 'Single', 'Yes', 48000, '2018-07-10 17:20:12', '2018-07-10 17:20:12'),
(3, 2, 3, '1001', 'Room1', 'Single', 'Yes', 48000, '2018-07-11 12:19:28', '2018-07-11 12:19:28'),
(4, 2, 4, '2002', 'Room2', '5 Bed', 'No', 20000, '2018-07-11 12:20:29', '2018-08-18 15:57:20'),
(5, 1, 5, '2', 'Room2', '3 Bed', 'No', 809, '2018-07-11 14:27:10', '2018-12-29 13:20:30'),
(6, 6, 9, '1', 'Room2', 'Single', 'Yes', 48000, '2018-07-28 12:53:16', '2018-07-28 12:53:16'),
(7, 6, 9, '2', 'Room1', 'Double', 'Yes', 48000, '2018-07-28 12:53:42', '2018-07-28 12:53:42'),
(8, 6, 9, '3', 'Room2', 'Double', 'Yes', 48000, '2018-07-28 12:55:18', '2018-07-28 12:55:18'),
(9, 7, 12, '1003', 'Room1', '3 Bed', 'No', 48000, '2018-08-11 10:34:15', '2018-08-11 10:45:29'),
(10, 7, 11, '2', 'Room1', '6 Bed', 'Yes', 48000, '2018-08-11 10:39:24', '2018-08-11 10:41:27'),
(11, 7, 12, '1002', 'Room2', '3 Bed', 'No', 20000, '2018-08-11 10:42:54', '2018-08-11 10:42:54'),
(12, 7, 12, '1003', 'room3', 'Single', 'Yes', 48000, '2018-08-11 10:45:58', '2018-08-11 10:45:58'),
(13, 7, 12, '1004', 'Room4', 'Double', 'Yes', 30000, '2018-08-11 10:46:34', '2018-08-11 10:46:34'),
(14, 7, 12, '1005', 'Room5', '4 Bed', 'No', 20000, '2018-08-11 10:47:00', '2018-08-11 10:47:00'),
(15, 7, 12, '1006', 'Room6', '3 Bed', 'Yes', 48000, '2018-08-11 10:47:16', '2018-08-11 10:47:16'),
(16, 7, 12, '1007', 'Room7', 'Single', 'Yes', 60000, '2018-08-11 10:47:37', '2018-08-11 10:47:37'),
(17, 7, 12, '1008', 'Room8', '6 Bed', 'No', 20000, '2018-08-11 10:48:04', '2018-08-11 10:48:04'),
(18, 2, 3, '1002', '12', 'Single', 'Yes', 12, '2018-08-17 12:26:20', '2018-08-17 12:26:20'),
(19, 9, 14, '3001', '1234', 'Single', 'Yes', 12345, '2018-08-17 12:29:04', '2018-08-17 12:29:04'),
(20, 10, 15, '2', 'Basic', '4 Bed', 'No', 6000, '2018-08-17 13:04:34', '2018-08-25 10:29:07'),
(21, 10, 18, '1001', '10', 'Double', 'Yes', 343, '2018-08-18 15:56:45', '2018-08-18 15:56:45'),
(22, 13, 31, '1001', 'First Room', 'Single', 'Yes', 15000, '2018-08-23 14:50:45', '2018-08-23 14:50:45'),
(23, 13, 31, '1002', '12', '', '', 6700, '2018-08-23 15:02:32', '2018-08-23 15:02:32'),
(24, 13, 31, '1003', 'test', '', '', 12, '2018-08-23 15:04:58', '2018-08-23 15:04:58'),
(25, 13, 31, '1004', 'test', 'Single', 'No', 23000, '2018-08-23 15:16:58', '2018-08-23 15:16:58'),
(26, 13, 31, '1005', '15', 'Double', 'No', 15000, '2018-08-23 15:42:59', '2018-08-23 15:42:59'),
(27, 10, 18, '1002', 'Basic', '3 Bed', 'No', 4800, '2018-08-24 15:27:45', '2018-08-24 15:27:45'),
(28, 10, 19, '2001', 'Super', 'Single', 'Yes', 10000, '2018-08-24 17:37:21', '2018-08-24 17:37:21'),
(29, 14, 33, '2001', 'Room1', '4 Bed', 'No', 60000, '2018-11-02 10:08:31', '2018-11-02 10:08:31'),
(30, 1, 5, '2', '1234', '4 Bed', 'Yes', 50000, '2019-01-09 12:59:11', '2019-01-09 12:59:11');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_room_allotment`
--

CREATE TABLE `hostel_room_allotment` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `bed_no` int(11) NOT NULL,
  `alloted_to` enum('Student','Staff') DEFAULT NULL,
  `alloted_person_id` int(11) NOT NULL,
  `joining_date` date NOT NULL,
  `leaving_date` date NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hostel_room_allotment`
--

INSERT INTO `hostel_room_allotment` (`id`, `room_id`, `bed_no`, `alloted_to`, `alloted_person_id`, `joining_date`, `leaving_date`, `created`, `modified`) VALUES
(15, 3, 100101, 'Student', 3, '2018-07-18', '2018-07-26', '2018-07-17 15:00:55', '2018-07-17 15:00:55'),
(16, 5, 205, 'Student', 4, '2018-07-28', '2018-07-30', '2018-07-17 15:01:35', '2018-07-17 15:01:35'),
(17, 4, 200101, 'Staff', 1, '2018-07-05', '2018-07-06', '2018-07-17 15:02:21', '2018-07-17 15:02:21'),
(18, 4, 200102, 'Staff', 13, '2018-07-21', '2018-07-06', '2018-07-17 15:02:42', '2018-07-17 15:02:42'),
(19, 1, 100302, 'Student', 2, '2018-07-19', '2018-07-19', '2018-07-19 08:17:15', '2018-07-19 08:17:15'),
(21, 1, 100303, 'Student', 2, '2018-07-18', '2018-07-02', '2018-07-20 06:35:39', '2018-07-20 06:35:39'),
(22, 2, 100201, 'Student', 2, '2018-07-20', '2018-07-04', '2018-07-20 06:36:04', '2018-07-20 06:36:04'),
(23, 6, 101, 'Student', 8, '2018-07-27', '2018-07-18', '2018-07-28 12:57:36', '2018-07-28 12:57:36'),
(24, 9, 100301, 'Student', 1, '2018-07-01', '2018-05-30', '2018-08-11 10:55:26', '2018-08-11 10:55:26'),
(26, 9, 100303, 'Student', 5, '2018-07-01', '2019-07-31', '2018-08-11 11:01:15', '2018-08-11 11:01:15'),
(28, 20, 101, 'Student', 2, '2018-04-01', '2019-03-31', '2018-08-17 13:09:01', '2018-08-17 13:09:01'),
(29, 26, 100501, 'Student', 1, '2018-08-23', '2019-08-24', '2018-08-23 16:07:45', '2018-08-23 16:07:45'),
(30, 26, 100502, 'Student', 1, '2018-08-23', '2019-08-23', '2018-08-23 16:08:37', '2018-08-23 16:08:37'),
(31, 20, 201, 'Student', 2, '2018-08-28', '2018-09-30', '2018-08-27 14:18:42', '2018-08-27 14:18:42'),
(32, 20, 202, 'Student', 3, '2018-08-28', '2018-08-28', '2018-08-27 15:07:31', '2018-08-27 15:07:31'),
(33, 20, 203, 'Student', 3, '2018-08-28', '2018-08-30', '2018-08-27 15:08:19', '2018-08-27 15:08:19'),
(34, 20, 204, 'Student', 2, '2018-08-28', '2018-09-30', '2018-08-27 15:11:46', '2018-08-27 15:11:46'),
(35, 1, 100301, 'Student', 2, '2018-09-27', '2018-09-27', '2018-09-09 10:30:43', '2018-09-09 10:30:43'),
(36, 4, 200201, 'Student', 17, '2018-10-23', '2018-10-31', '2018-10-23 06:57:17', '2018-10-23 06:57:17'),
(37, 29, 200103, 'Student', 21, '2018-11-02', '2019-04-13', '2018-11-02 10:10:05', '2018-11-02 10:10:05');

-- --------------------------------------------------------

--
-- Table structure for table `house_master`
--

CREATE TABLE `house_master` (
  `id` int(11) NOT NULL,
  `house_name` varchar(100) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `house_master`
--

INSERT INTO `house_master` (`id`, `house_name`, `is_active`, `created`, `modified`) VALUES
(1, 'Red', 1, '2018-12-04 17:21:48', '2018-12-04 17:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) UNSIGNED NOT NULL,
  `leaveTypeId` tinyint(2) UNSIGNED DEFAULT NULL,
  `academicYearId` int(11) UNSIGNED DEFAULT NULL,
  `totalLeave` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `leave_period`
--

CREATE TABLE `leave_period` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_period`
--

INSERT INTO `leave_period` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, '2', '1', '2018-12-28 12:20:14', '2018-12-28 12:20:14');

-- --------------------------------------------------------

--
-- Table structure for table `leave_reasons`
--

CREATE TABLE `leave_reasons` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_reasons`
--

INSERT INTO `leave_reasons` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Urgent Work', '1', '2018-12-28 12:20:04', '2019-01-24 15:09:29');

-- --------------------------------------------------------

--
-- Table structure for table `leave_staff`
--

CREATE TABLE `leave_staff` (
  `id` int(11) UNSIGNED NOT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `leaveTypeId` tinyint(2) UNSIGNED DEFAULT NULL,
  `leavePeriodId` tinyint(2) UNSIGNED DEFAULT NULL,
  `leaveReasonId` tinyint(2) UNSIGNED DEFAULT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `totalLeave` tinyint(2) UNSIGNED DEFAULT NULL,
  `comment` text,
  `status` enum('0','1','2') DEFAULT NULL COMMENT '0=>Pending,1=>Approved,2=>Rejected',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_staff`
--

INSERT INTO `leave_staff` (`id`, `staffId`, `leaveTypeId`, `leavePeriodId`, `leaveReasonId`, `startDate`, `endDate`, `totalLeave`, `comment`, `status`, `created`, `modified`) VALUES
(1, 1, 1, 1, 1, '2018-12-28', '2018-12-29', NULL, 'testing', '1', '2018-12-28 12:20:42', '2018-12-28 12:37:06'),
(2, 15, 1, 1, 1, '2018-12-28', '2018-12-29', NULL, 'Testing', '1', '2018-12-28 12:39:20', '2018-12-28 12:39:34');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'CL', '1', '2018-12-28 12:19:48', '2019-01-24 15:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `lecture_attendance`
--

CREATE TABLE `lecture_attendance` (
  `id` int(11) UNSIGNED NOT NULL,
  `lectureTimeTableId` int(11) UNSIGNED DEFAULT NULL,
  `assignedStaffId` int(11) UNSIGNED DEFAULT NULL,
  `attaindedStaffId` int(11) UNSIGNED DEFAULT NULL,
  `assignedSubjectId` tinyint(2) UNSIGNED DEFAULT NULL,
  `studiedSubjectId` tinyint(2) UNSIGNED DEFAULT NULL,
  `lectureDate` date DEFAULT NULL,
  `lectureTopic` varchar(200) DEFAULT NULL,
  `lectureRemark` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lecture_attendance`
--

INSERT INTO `lecture_attendance` (`id`, `lectureTimeTableId`, `assignedStaffId`, `attaindedStaffId`, `assignedSubjectId`, `studiedSubjectId`, `lectureDate`, `lectureTopic`, `lectureRemark`, `created`, `modified`) VALUES
(1, 1, 12, 12, 2, 2, '2019-01-28', 'Taught ABC', 'Taught XYZ', '2019-01-28 12:19:32', '2019-01-28 12:19:32'),
(2, 5, 12, 12, 2, 2, '2019-01-28', 'Taught XYZ', 'Taught XYZQ', '2019-01-28 12:19:32', '2019-01-28 12:19:32');

-- --------------------------------------------------------

--
-- Table structure for table `lecture_time_interval`
--

CREATE TABLE `lecture_time_interval` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `startTime` time DEFAULT NULL,
  `endTime` time DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lecture_time_interval`
--

INSERT INTO `lecture_time_interval` (`id`, `name`, `startTime`, `endTime`, `isActive`, `created`, `modified`) VALUES
(1, '1hr', '09:00:00', '10:00:00', '1', '2018-07-12 15:43:53', '2019-01-24 15:10:03'),
(2, 'interval', '00:00:00', '00:00:00', '0', '2018-07-17 14:31:28', '2018-12-09 18:52:15'),
(3, '2 hr', '10:00:00', '11:00:00', '1', '2018-07-17 14:34:47', '2018-12-09 18:51:52'),
(4, 'test interval', '05:45:00', '05:30:00', '0', '2018-08-20 17:21:02', '2018-12-09 18:52:30'),
(5, 'jhjk', '03:30:00', '04:15:00', '0', '2018-09-10 15:27:04', '2018-12-09 18:52:23'),
(6, '3 hr', '11:00:00', '12:00:00', '1', '2018-11-03 12:34:35', '2018-12-09 18:52:03'),
(7, 'sdfdsfdsf', '12:00:00', '13:00:00', '1', '2018-12-29 12:07:52', '2018-12-29 12:07:52');

-- --------------------------------------------------------

--
-- Table structure for table `lecture_time_table`
--

CREATE TABLE `lecture_time_table` (
  `id` int(11) UNSIGNED NOT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT NULL,
  `sectionId` tinyint(2) UNSIGNED DEFAULT NULL,
  `weekDay` tinyint(2) UNSIGNED DEFAULT NULL,
  `lectureIntervalId` tinyint(2) UNSIGNED DEFAULT NULL,
  `subjectId` tinyint(2) UNSIGNED DEFAULT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lecture_time_table`
--

INSERT INTO `lecture_time_table` (`id`, `academicYearId`, `classId`, `sectionId`, `weekDay`, `lectureIntervalId`, `subjectId`, `staffId`, `isActive`, `created`, `modified`) VALUES
(1, 1, 1, 2, 1, 1, 2, 12, '1', '2019-01-28 10:52:41', '2019-01-28 10:52:41'),
(2, 1, 1, 2, 3, 1, 2, 12, '1', '2019-01-28 10:52:41', '2019-01-28 10:52:41'),
(3, 1, 1, 2, 2, 1, 2, 12, '1', '2019-01-28 10:52:54', '2019-01-28 10:52:54'),
(4, 1, 1, 2, 4, 1, 2, 12, '1', '2019-01-28 10:52:54', '2019-01-28 10:52:54'),
(5, 1, 1, 2, 1, 3, 2, 12, '1', '2019-01-28 10:54:26', '2019-01-28 10:54:26'),
(6, 1, 1, 2, 2, 3, 2, 12, '1', '2019-01-28 10:54:26', '2019-01-28 10:54:26'),
(7, 1, 1, 2, 3, 3, 2, 12, '1', '2019-01-28 10:54:26', '2019-01-28 10:54:26'),
(8, 1, 1, 2, 4, 3, 2, 12, '1', '2019-01-28 10:54:26', '2019-01-28 10:54:26'),
(9, 1, 1, 6, 1, 6, 2, 12, '1', '2019-01-28 11:03:44', '2019-01-28 11:03:44'),
(10, 1, 1, 6, 2, 6, 2, 12, '1', '2019-01-28 11:03:44', '2019-01-28 11:03:44'),
(11, 1, 1, 6, 3, 6, 2, 12, '1', '2019-01-28 11:03:44', '2019-01-28 11:03:44'),
(12, 1, 1, 6, 4, 6, 2, 12, '1', '2019-01-28 11:03:44', '2019-01-28 11:03:44'),
(13, 1, 1, 6, 1, 1, 2, 35, '1', '2019-01-28 17:48:23', '2019-01-28 17:48:23'),
(14, 1, 1, 6, 2, 1, 2, 35, '1', '2019-01-28 17:48:23', '2019-01-28 17:48:23'),
(15, 1, 1, 6, 3, 1, 2, 35, '1', '2019-01-28 17:48:23', '2019-01-28 17:48:23'),
(16, 1, 1, 6, 4, 1, 2, 35, '1', '2019-01-28 17:48:23', '2019-01-28 17:48:23'),
(17, 1, 1, 6, 5, 1, 2, 35, '1', '2019-01-28 17:48:23', '2019-01-28 17:48:23'),
(18, 1, 1, 1, 1, 1, 3, 41, '1', '2019-02-12 16:27:32', '2019-02-12 16:27:32'),
(19, 1, 1, 1, 2, 1, 3, 41, '1', '2019-02-12 16:27:43', '2019-02-12 16:27:43');

-- --------------------------------------------------------

--
-- Table structure for table `library_member`
--

CREATE TABLE `library_member` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `registration_id` varchar(255) NOT NULL,
  `type` enum('1','2','3') NOT NULL DEFAULT '1' COMMENT '1->Student 2->Staff 3->Employee',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `library_member`
--

INSERT INTO `library_member` (`id`, `name`, `registration_id`, `type`, `created`, `modified`) VALUES
(1, 'Amit', '121212', '2', '2018-07-08 23:02:03', '2018-07-08 23:02:03'),
(2, 'Navin Rajak', '452', '2', '2018-07-11 17:49:20', '2018-07-13 14:05:05'),
(3, 'Nk', '121', '2', '2018-07-13 13:22:20', '2018-07-13 13:22:20'),
(4, 'nupur', '1234', '2', '2018-08-16 14:49:54', '2018-08-16 14:49:54'),
(5, 'Nilesh k', '87654', '1', '2018-08-21 13:02:47', '2018-08-21 13:03:09'),
(7, 'Umd Test  Nms', '46', '2', '2018-12-09 20:48:22', '2018-12-09 20:48:22'),
(8, 'Nupur  Sinha', '47', '2', '2018-12-09 21:51:48', '2018-12-09 21:51:48'),
(198, 'Super Admin', '1', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(199, 'Admin ', '2', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(200, 'Aman Singh', '12', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(201, 'Peeyush Kumar', '13', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(202, 'Ramesh Kumar', '14', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(203, 'Raman Kumar', '15', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(204, 'Nikita Singh', '16', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(205, 'Rakesh ', '17', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(206, 'Naman Kumar', '18', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(207, 'Ankita Kumari', '19', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(208, 'Abhishek ', '20', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(209, 'Harry Potter', '21', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(210, 'Himani ', '22', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(211, 'Mathur jee', '23', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(212, 'Test Staff', '24', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(213, 'Aman Singh', '25', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(214, 'Kishore Kumar', '26', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(215, 'Nitika Kumari', '27', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(216, 'Nishita Singh', '28', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(217, 'Nimita Kumari', '29', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(218, 'Arvind Kumar', '30', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(219, 'Demo Staff', '31', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(220, 'Ashish Kumar', '32', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(221, 'Anish ', '33', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(222, 'Testing Staff', '34', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(223, 'Tech Teacher', '35', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(224, 'Shyam Kamal', '36', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(225, 'Aakriti Kumari', '37', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(226, 'Testing User', '38', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(227, 'fcgf ghg', '39', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(228, 'Hemant Kumar', '40', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(229, 'Rishi Jha', '41', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(230, 'Ankit Kumar', '42', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(231, 'Aman Kumar', '43', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(232, 'Aman Kumar', '44', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(233, 'Staff ', '45', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(234, 'Umd Nms', '46', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(235, 'Nupur Sinha', '47', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(236, 'Himanshu  Goel', '48', '2', '2018-12-13 14:09:51', '2018-12-13 14:09:51'),
(237, 'Himanshu', '7', '1', '2018-12-17 09:56:55', '2018-12-17 09:56:55'),
(238, 'Himanshu', '8', '1', '2018-12-17 09:58:36', '2018-12-17 09:58:36'),
(239, 'Himanshu', '9', '1', '2018-12-17 09:59:52', '2018-12-17 09:59:52'),
(240, 'Himanshu', '10', '1', '2018-12-17 10:00:25', '2018-12-17 10:00:25'),
(241, 'himanshu', '51', '2', '2018-12-17 12:06:02', '2018-12-17 12:06:02'),
(242, 'himanshu', '52', '2', '2018-12-17 12:07:29', '2018-12-17 12:07:29'),
(243, 'Himanshu', '53', '2', '2018-12-17 12:08:39', '2018-12-17 12:08:39'),
(244, 'Ds Ds Ds', '11', '1', '2018-12-24 12:25:07', '2018-12-24 12:25:07'),
(245, '', '0', '1', '2019-01-07 12:53:33', '2019-01-07 12:53:33'),
(246, '', '', '1', '2019-01-07 12:57:55', '2019-01-07 12:57:55'),
(247, '', '', '1', '2019-01-07 12:58:39', '2019-01-07 12:58:39'),
(248, '', '12', '1', '2019-01-07 13:00:00', '2019-01-07 13:00:00'),
(249, '', '13', '1', '2019-01-07 13:00:43', '2019-01-07 13:00:43'),
(250, 'Dsarfwerf', '14', '1', '2019-01-07 13:01:35', '2019-01-07 13:01:35'),
(251, 'ghj', '0', '2', '2019-01-08 15:26:38', '2019-01-08 15:26:38'),
(252, 'asd', '', '2', '2019-01-08 17:20:12', '2019-01-08 17:20:12'),
(253, 'dsfgds', '54', '2', '2019-01-08 17:21:09', '2019-01-08 17:21:09'),
(254, 'a', '55', '2', '2019-01-24 10:52:33', '2019-01-24 10:52:33'),
(255, 'wd', '56', '2', '2019-01-24 11:05:42', '2019-01-24 11:05:42'),
(256, 'as', '57', '2', '2019-01-24 11:08:04', '2019-01-24 11:08:04'),
(257, 'a a a', '58', '2', '2019-01-30 15:06:54', '2019-01-30 15:06:54'),
(258, 'a aa a', '', '2', '2019-01-30 15:07:43', '2019-01-30 15:07:43'),
(259, 'q a a', '', '2', '2019-01-30 15:09:24', '2019-01-30 15:09:24'),
(260, 'a a a', '60', '2', '2019-01-30 15:14:35', '2019-01-30 15:14:35'),
(261, 'a a a', '61', '2', '2019-02-01 14:19:48', '2019-02-01 14:19:48'),
(262, 'a a a', '62', '2', '2019-02-02 14:01:09', '2019-02-02 14:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `loghistory`
--

CREATE TABLE `loghistory` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `ip` varchar(50) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loghistory`
--

INSERT INTO `loghistory` (`id`, `user`, `ip`, `date`) VALUES
(1, 1, '::1', '2019-02-27 12:18:50'),
(2, 1, '::1', '2019-02-28 16:45:44'),
(3, 1, '::1', '2019-03-01 12:06:02'),
(4, 1, '::1', '2019-03-01 12:39:29'),
(5, 1, '::1', '2019-03-01 12:41:10'),
(6, 1, '::1', '2019-03-01 12:43:30'),
(7, 1, '::1', '2019-03-01 14:57:47'),
(8, 1, '::1', '2019-03-02 13:04:12'),
(9, 1, '::1', '2019-03-02 15:19:11'),
(10, 1, '::1', '2019-03-02 15:41:00'),
(11, 1, '::1', '2019-03-02 15:45:51'),
(12, 1, '::1', '2019-03-02 15:52:07'),
(13, 1, '::1', '2019-03-05 12:49:03'),
(14, 1, '::1', '2019-03-27 11:16:26'),
(15, 1, '::1', '2019-03-27 11:17:25'),
(16, 1, '::1', '2019-03-27 11:18:39'),
(17, 1, '::1', '2019-03-27 11:18:42'),
(18, 1, '::1', '2019-03-27 16:56:38'),
(19, 1, '::1', '2019-03-27 17:21:40'),
(20, 1, '::1', '2019-04-03 16:37:44'),
(21, 1, '::1', '2019-04-06 13:16:31'),
(22, 1, '::1', '2019-04-08 10:12:36'),
(23, 1, '::1', '2019-04-08 10:19:16'),
(24, 1, '::1', '2019-04-08 11:04:45'),
(25, 1, '::1', '2019-04-08 11:04:57'),
(26, 1, '::1', '2019-04-08 11:05:12'),
(27, 1, '::1', '2019-04-08 11:05:54'),
(28, 1, '::1', '2019-04-08 11:06:09'),
(29, 1, '::1', '2019-04-08 13:00:16'),
(30, 1, '::1', '2019-04-08 13:15:42'),
(31, 1, '::1', '2019-06-03 10:02:03'),
(32, 1, '::1', '2019-06-03 10:07:26'),
(33, 1, '::1', '2019-06-04 10:54:29'),
(34, 1, '::1', '2019-06-11 14:43:40'),
(35, 1, '::1', '2019-06-12 09:51:16'),
(36, 1, '::1', '2019-06-12 15:06:46'),
(37, 1, '::1', '2019-06-13 09:58:01'),
(38, 1, '::1', '2019-06-13 14:42:48'),
(39, 1, '::1', '2019-06-17 09:52:58'),
(40, 1, '::1', '2019-06-17 17:06:22'),
(41, 1, '::1', '2019-06-19 09:39:31'),
(42, 1, '::1', '2019-06-19 09:49:22'),
(43, 1, '::1', '2019-06-20 09:53:24'),
(44, 1, '::1', '2019-06-20 10:04:19'),
(45, 1, '::1', '2019-06-20 10:31:44'),
(46, 1, '::1', '2019-06-20 13:18:05'),
(47, 1, '::1', '2019-06-20 14:28:56'),
(48, 1, '::1', '2019-06-24 15:11:53'),
(49, 1, '::1', '2019-06-25 09:45:24');

-- --------------------------------------------------------

--
-- Table structure for table `mn_frequency`
--

CREATE TABLE `mn_frequency` (
  `id` tinyint(4) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `isActive` tinyint(2) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mn_frequency`
--

INSERT INTO `mn_frequency` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, '10min', 1, '2018-07-13 16:47:36', '2018-07-13 16:47:36'),
(2, '15min', 1, '2018-07-25 14:22:14', '2018-07-25 14:37:34'),
(3, '10min', 1, '2018-07-25 14:28:48', '2018-07-25 14:28:56'),
(4, '20min', 1, '2018-08-29 10:04:56', '2018-08-29 10:05:27'),
(5, '30', 0, '2018-08-29 16:29:56', '2018-08-29 16:29:56'),
(6, '10min', 1, '2018-09-14 17:46:40', '2018-09-14 17:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `mn_iterations`
--

CREATE TABLE `mn_iterations` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `frequencyId` tinyint(2) UNSIGNED DEFAULT '0',
  `metaData` varchar(255) DEFAULT NULL,
  `startTime` time DEFAULT NULL,
  `isInfinite` enum('0','1') DEFAULT '0',
  `startDate` datetime DEFAULT NULL,
  `endDate` datetime DEFAULT NULL,
  `lastIterationTime` datetime DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mn_iterations`
--

INSERT INTO `mn_iterations` (`id`, `name`, `frequencyId`, `metaData`, `startTime`, `isInfinite`, `startDate`, `endDate`, `lastIterationTime`, `isActive`, `created`, `modified`) VALUES
(1, 'Repeat', 1, '{\\\"weekMonthYearDay\\\":\\\"1\\\"}', '07:00:00', '0', '2018-07-01 00:00:00', '2018-07-30 00:00:00', NULL, 1, '2018-07-13 16:49:41', '2018-07-13 16:49:41'),
(2, 'School Fee', 1, NULL, '00:00:00', '0', NULL, NULL, NULL, 0, '2018-07-25 16:09:14', '2018-08-17 07:34:38'),
(3, 'eret', 1, '{\\\"weekMonthYearDay\\\":\\\"12\\\"}', '00:00:00', '0', NULL, NULL, NULL, 0, '2018-07-25 16:19:16', '2018-09-15 10:28:19'),
(4, 'fgf', 1, '{\\\"weekMonthYearDay\\\":\\\"fgfd\\\"}', '00:00:00', '0', NULL, NULL, NULL, 0, '2018-07-25 16:21:46', '2018-09-15 10:20:35'),
(5, 'test', 1, NULL, '00:00:00', '1', NULL, NULL, NULL, 0, '2018-07-25 16:24:02', '2018-09-15 10:35:16'),
(6, 'test1', 1, NULL, '00:00:00', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, 0, '2018-07-25 16:24:26', '2018-07-25 16:48:23'),
(7, 'gfggg', 1, NULL, '00:00:00', '0', NULL, NULL, NULL, 0, '2018-07-25 16:49:24', '2018-07-25 16:49:33'),
(8, 'Notification', 4, '{\\\"weekMonthYearDay\\\":\\\"1 month\\\"}', '00:00:01', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, 0, '2018-08-29 12:39:25', '2018-08-29 12:39:25'),
(9, 'tessytrtr', 1, '{\\\"weekMonthYearDay\\\":\\\"5\\\"}', '00:00:00', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, 0, '2018-09-15 09:46:01', '2018-09-15 09:46:01'),
(10, 'GUHG', 1, '{\\\"weekMonthYearDay\\\":\\\"7\\\"}', '00:00:00', '0', NULL, NULL, NULL, 0, '2018-09-15 09:48:48', '2018-09-15 09:48:48'),
(11, 'Time Test', 1, '{\\\"weekMonthYearDay\\\":\\\"4\\\"}', '00:00:01', '0', NULL, NULL, NULL, 0, '2018-09-15 09:49:30', '2018-09-15 10:35:21'),
(12, 'ghgh', 2, '{\\\"weekMonthYearDay\\\":\\\"7\\\"}', '00:00:00', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, 0, '2018-09-15 09:50:03', '2018-09-15 09:50:03'),
(13, 'mnmn', 1, NULL, '00:00:00', '0', '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, 0, '2018-09-15 10:36:01', '2018-09-15 10:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `mn_modes`
--

CREATE TABLE `mn_modes` (
  `id` tinyint(4) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `isActive` tinyint(2) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mn_modes`
--

INSERT INTO `mn_modes` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Message', 1, '2019-01-05 12:20:33', '2019-01-05 12:20:33'),
(2, 'Complaints', 1, '2019-01-05 12:20:45', '2019-01-05 12:20:45'),
(3, 'Syllabus', 1, '2019-01-05 12:21:03', '2019-01-05 12:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `mn_modules`
--

CREATE TABLE `mn_modules` (
  `id` tinyint(4) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `isActive` tinyint(2) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mn_modules`
--

INSERT INTO `mn_modules` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Add Student', 1, '2018-07-13 16:52:53', '2018-07-13 16:52:53'),
(2, 'test', 1, '2018-07-26 16:39:49', '2018-08-29 11:55:39'),
(3, 'Add Student', 1, '2018-07-26 16:49:53', '2018-07-26 16:50:01'),
(4, 'Add Student', 1, '2018-07-26 16:50:12', '2018-07-26 16:50:12'),
(5, 'Add Student', 1, '2018-09-15 14:49:40', '2018-09-15 14:49:40');

-- --------------------------------------------------------

--
-- Table structure for table `mn_notifications`
--

CREATE TABLE `mn_notifications` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `moduleId` tinyint(4) UNSIGNED DEFAULT NULL,
  `iterationId` int(11) UNSIGNED DEFAULT NULL,
  `notificationType` tinyint(2) UNSIGNED DEFAULT NULL COMMENT '1=>Bulk,2=>Event,3=>Custom',
  `receiverType` tinyint(2) UNSIGNED DEFAULT NULL COMMENT '1=>Student,2=>Staff,3=>Student Parent,4=>Parent',
  `metaData` text,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mn_notification_class_section_map`
--

CREATE TABLE `mn_notification_class_section_map` (
  `notificationId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT NULL,
  `sectionId` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mn_notification_template_map`
--

CREATE TABLE `mn_notification_template_map` (
  `notificationId` int(11) UNSIGNED DEFAULT NULL,
  `templateId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mn_templates`
--

CREATE TABLE `mn_templates` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `modeId` tinyint(2) UNSIGNED DEFAULT NULL,
  `content` text,
  `metaData` text,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mn_templates`
--

INSERT INTO `mn_templates` (`id`, `name`, `modeId`, `content`, `metaData`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, 'Home Work', 1, 'Home work for class  [[arg:StudentName]]', 'false', NULL, 1, '2019-01-05 12:24:57', '2019-01-05 12:25:58'),
(2, 'test Template', 1, 'Tesing Purpose Only  [[arg:StudentName]]', 'false', NULL, 1, '2019-01-05 15:18:10', '2019-01-05 15:19:32');

-- --------------------------------------------------------

--
-- Table structure for table `mode_of_enquiry`
--

CREATE TABLE `mode_of_enquiry` (
  `id` int(11) NOT NULL,
  `mode_name` varchar(50) NOT NULL,
  `is_active` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mode_of_enquiry`
--

INSERT INTO `mode_of_enquiry` (`id`, `mode_name`, `is_active`, `created`, `modified`) VALUES
(1, 'Newspaper', 0, '0000-00-00 00:00:00', '2019-01-10 10:37:35'),
(2, 'Reference1', 1, '2019-01-04 12:46:44', '2019-01-10 10:26:22'),
(3, 'Facebook', 1, '2019-01-04 12:46:54', '2019-01-04 12:46:54'),
(4, 'TV', 1, '2019-01-04 12:47:04', '2019-01-04 12:47:04'),
(7, 'Digital Book', 1, '2019-01-10 10:35:57', '2019-01-10 10:35:57');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `displayName` varchar(50) DEFAULT NULL,
  `configName` varchar(50) DEFAULT NULL,
  `module_tag` text NOT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `displayName`, `configName`, `module_tag`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Module Management', 'Modules', 'Modules', '', 2, '1', '2014-08-03 14:18:23', '2014-08-03 14:28:44'),
(2, 'Admin Center', 'Admin Center', 'settings', 'All Masters', 3, '1', '2014-08-03 14:19:20', '2018-07-07 08:33:33'),
(3, 'Staff Management', 'Manage Staff', 'Staff', 'Add / View Staff', 5, '0', '2014-08-03 14:19:39', '2014-08-03 14:57:27'),
(4, 'Settings', 'Manage  Settings', 'Settings', 'Change Password', 50, '1', '2014-08-03 14:19:55', '2018-07-13 16:48:03'),
(5, 'Dashboard', 'Dashboard', 'Dashboard', '', 1, '1', '2014-08-03 15:24:35', '2014-08-03 15:24:35'),
(6, 'Student Management', 'Manage Student', 'Student', 'Add / View Student', 5, '1', '2014-08-10 08:30:43', '2014-08-10 08:30:43'),
(7, 'Account', 'Manage Account', 'Account', '', 15, '0', '2014-08-31 15:11:47', '2014-08-31 15:11:47'),
(8, 'Site Management', 'Site', 'Site', 'Gallery', 49, '1', '2015-02-20 02:57:16', '2016-09-29 14:22:20'),
(9, 'Exam', 'Manage Exam', 'Exam', 'Classwise Exams', 10, '1', '2015-04-13 11:48:18', '2018-07-07 13:22:47'),
(10, 'Attendance', 'Manage Attendance', 'Attendance', 'Student and Staff Attendance', 7, '1', '2015-09-26 11:19:57', '2015-09-26 11:19:57'),
(11, 'Leave', 'Manage Leave', 'Leave', 'Staff Leaves', 8, '1', '2015-09-30 03:20:52', '2015-09-30 03:20:52'),
(12, 'Reports', 'Reports', 'signal', '', 16, '1', '2016-01-04 12:32:27', '2016-11-02 15:06:03'),
(13, 'Fees', 'Manage Fees', 'Fees', 'Paid / UnPaid fees', 6, '1', '2016-08-04 12:53:15', '2018-07-12 12:59:22'),
(14, 'Time Table', 'Manage Time Table', 'time-table', 'Classwise / Staffwise Timetable', 9, '1', '2016-08-07 09:35:36', '2016-08-07 09:49:47'),
(15, 'Parent', 'Manage Parent', 'Parent', '', 11, '0', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(16, 'Child', 'Manage Child', 'Child', '', 12, '0', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(17, 'Transport', 'Manage Transport', 'Transport', 'Manage Student Transport', 17, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(18, 'HR', 'HR', 'HR', '', 18, '1', '2016-09-22 05:46:55', '2016-09-22 05:46:55'),
(19, 'Library', 'Manage Library', 'library', 'Issue / Returm Books', 19, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(20, 'Notification', 'Manage Notification', 'bell-o', 'SMS to students', 20, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(21, 'Manage Hostel', 'Manage Hostel', 'institution', 'Manage Hostel', 10, '1', '2018-06-15 23:21:04', '2018-07-07 08:27:32'),
(22, 'Manage Rooms', 'Manage Rooms', 'bed', '', 10, '1', '2018-06-23 23:32:02', '2018-07-07 08:30:58'),
(24, 'Manage Room Allotment', 'Manage Room Allotment', 'bed', '', 10, '1', '2018-06-24 14:14:03', '2018-07-07 08:32:39'),
(25, 'Manage Inventory', 'Manage Inventory', 'inventory', 'Stock in the institution', 10, '1', '2018-07-07 08:06:43', '2018-07-07 08:06:43'),
(26, 'Calendar', 'Calendar', 'Calendar', 'Academic Calendar', 26, '1', '2018-08-12 13:42:08', '2018-08-12 13:42:08'),
(27, 'To Do List', 'To Do List', 'List', 'Work List', 27, '1', '2018-08-12 16:28:49', '2018-08-12 19:27:20'),
(28, 'DMS', 'DMS', 'dropbox', 'Upload Documents', 27, '1', '2018-08-12 16:28:49', '2018-08-12 19:27:20'),
(29, 'Pre Admission', 'Pre Admission', 'android', 'Enquiry Form', 4, '1', '2019-01-04 11:29:54', '2019-01-04 11:29:54'),
(30, 'Gallery', 'Gallery', 'Gallery', 'Manage Events Gallery', 13, '1', '2019-02-01 09:38:51', '2019-02-01 09:38:51'),
(31, 'Study Material', 'Study Material', 'book', 'Manage Study Material', 14, '1', '2019-02-01 10:29:59', '2019-02-01 10:29:59'),
(32, 'Homework', 'Homework', 'sticky-note', 'Class Work/Home Work', 17, '1', '2019-02-05 14:15:13', '2019-02-05 14:15:13'),
(33, 'Upload', 'Upload', 'cloud-upload', 'Upload Raw Data', 29, '1', '2019-02-25 10:18:19', '2019-02-25 10:18:19');

-- --------------------------------------------------------

--
-- Table structure for table `module_actions`
--

CREATE TABLE `module_actions` (
  `id` smallint(5) UNSIGNED NOT NULL,
  `moduleId` tinyint(2) UNSIGNED DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `displayName` varchar(50) DEFAULT NULL,
  `actionUrl` varchar(50) DEFAULT NULL,
  `showInHeaderMenu` enum('0','1') DEFAULT '1',
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `module_actions`
--

INSERT INTO `module_actions` (`id`, `moduleId`, `name`, `displayName`, `actionUrl`, `showInHeaderMenu`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 1, 'Add Module', 'Add Module', 'module/add', '1', 1, '1', '2014-06-21 10:23:35', '2014-08-03 14:39:45'),
(2, 1, 'Module Listing', 'View Modules', 'module/listing', '0', 2, '1', '2014-06-21 10:23:49', '2014-08-03 14:40:34'),
(3, 1, 'View Module', 'View', 'module/view', '0', 3, '1', '2014-06-21 10:25:08', '2014-08-03 14:45:37'),
(4, 1, 'Edit Module', 'Edit', 'module/edit', '0', 4, '1', '2014-06-21 10:25:21', '2014-08-03 14:45:20'),
(5, 1, 'Add Module Action', 'Add Module Action', 'module/add_action', '1', 5, '1', '2014-06-21 10:25:21', '2014-08-03 14:46:28'),
(6, 1, 'Module Action Listin', 'View Module Actions', 'module/action_listing', '1', 6, '1', '2014-06-21 10:27:01', '2014-08-03 14:47:25'),
(7, 1, 'View Module Action', 'View', 'module/view_action', '0', 7, '1', '2014-07-05 04:10:37', '2014-08-03 14:48:00'),
(8, 1, 'Edit Module Action', 'Edit', 'module/edit_action', '0', 8, '1', '2014-08-03 14:49:26', '2014-08-03 14:49:26'),
(9, 2, 'Add Role', 'Add Role', 'conf/add_role', '0', 1, '1', '2014-08-03 18:29:33', '2014-08-03 18:29:33'),
(10, 2, 'Role Listing', 'Roles', 'conf/role_listing', '1', 2, '1', '2014-08-03 18:29:33', '2014-08-03 18:30:37'),
(11, 2, 'View Role', 'View', 'conf/view_role', '0', 3, '1', '2014-08-03 18:29:33', '2014-08-03 18:29:33'),
(12, 2, 'Edit Role', 'Edit', 'conf/edit_role', '0', 4, '1', '2014-08-03 18:29:33', '2014-08-03 18:29:33'),
(13, 2, 'Add Designation', 'Add Designation', 'conf/add_od', '0', 5, '1', '2014-08-03 18:31:18', '2014-08-03 18:31:18'),
(14, 2, 'Designation Listing', 'Designation', 'conf/od_listing', '1', 6, '1', '2014-08-03 18:31:18', '2014-08-03 18:30:59'),
(15, 2, 'View Designation', 'View', 'conf/view_od', '0', 7, '1', '2014-08-03 18:31:18', '2014-08-03 18:31:18'),
(16, 2, 'Edit Designation', 'Edit', 'conf/edit_od', '0', 8, '1', '2014-08-03 18:31:18', '2014-08-03 18:31:18'),
(17, 2, 'Add Academic Year', 'Add Academic Year', 'conf/add_ay', '0', 9, '1', '2014-08-03 18:34:07', '2014-08-03 18:34:07'),
(18, 2, 'Academic Year Listin', 'Academic Years', 'conf/ay_listing', '1', 10, '1', '2014-08-03 18:34:07', '2014-08-03 18:34:07'),
(19, 2, 'View Academic Year', 'View', 'conf/view_ay', '0', 11, '1', '2014-08-03 18:34:07', '2014-08-03 18:34:07'),
(20, 2, 'Edit Academic Year', 'Edit', 'conf/edit_ay', '0', 12, '1', '2014-08-03 18:34:07', '2014-08-03 18:34:07'),
(21, 2, 'Add Class', 'Add Class', 'conf/add_class', '0', 13, '1', '2014-08-03 18:37:20', '2014-08-03 18:37:20'),
(22, 2, 'Class Listing', 'Classes', 'conf/class_listing', '1', 14, '1', '2014-08-03 18:37:20', '2014-08-03 18:37:20'),
(23, 2, 'View Class', 'View', 'conf/view_class', '0', 15, '1', '2014-08-03 18:37:20', '2014-08-03 18:37:20'),
(24, 2, 'Edit Class', 'Edit', 'conf/edit_class', '0', 16, '1', '2014-08-03 18:37:20', '2014-08-03 18:37:20'),
(25, 2, 'Add Class Section', 'Add Class Section', 'conf/add_class_section', '0', 17, '1', '2014-08-03 18:38:13', '2014-08-03 18:38:13'),
(26, 2, 'Class Section Listing', 'Class Sections', 'conf/class_section_listing', '1', 18, '1', '2014-08-03 18:38:13', '2014-08-03 18:38:13'),
(27, 2, 'View Class Section', 'View', 'conf/view_class_section', '0', 19, '1', '2014-08-03 18:38:13', '2014-08-03 18:38:13'),
(28, 2, 'Edit Class Section', 'Edit', 'conf/edit_class_section', '0', 20, '1', '2014-08-03 18:38:13', '2014-08-03 18:38:13'),
(29, 2, 'Add Subject', 'Add Subject', 'conf/add_subject', '0', 21, '1', '2014-08-03 18:39:47', '2014-08-03 18:39:47'),
(30, 2, 'Subject Listing', 'Subjects', 'conf/subject_listing', '1', 22, '1', '2014-08-03 18:39:47', '2014-08-03 18:39:47'),
(31, 2, 'View Subject', 'View', 'conf/view_subject', '0', 23, '1', '2014-08-03 18:39:47', '2014-08-03 18:39:47'),
(32, 2, 'Edit Subject', 'Edit', 'conf/edit_subject', '0', 24, '1', '2014-08-03 18:39:47', '2014-08-03 18:39:47'),
(33, 13, 'Add Fee Frequency', 'Add Fee Frequency', 'conf/add_fee_frequency', '0', 25, '1', '2014-08-03 18:41:12', '2016-08-04 12:56:46'),
(34, 13, 'Fee Frequency Listing', 'Fee Frequency', 'conf/fee_frequency_listing', '0', 26, '1', '2014-08-03 18:41:12', '2018-07-07 14:17:00'),
(35, 13, 'View Fee Frequency', 'View', 'conf/view_fee_frequency', '0', 27, '1', '2014-08-03 18:41:12', '2016-08-04 12:56:55'),
(36, 13, 'Edit Fee Frequency', 'Edit', 'conf/edit_fee_frequency', '0', 28, '1', '2014-08-03 18:41:12', '2016-08-04 12:57:00'),
(37, 13, 'Add Fee Type', 'Add Fee Type', 'conf/add_fee_type', '1', 29, '1', '2014-08-03 18:41:47', '2016-08-04 12:57:04'),
(38, 13, 'Fee Type Listing', 'Fee Types', 'conf/fee_type_listing', '0', 30, '1', '2014-08-03 18:41:47', '2016-08-04 12:57:09'),
(39, 13, 'View Fee Type', 'View', 'conf/view_fee_type', '0', 31, '1', '2014-08-03 18:41:47', '2016-08-04 12:57:18'),
(40, 13, 'Edit Fee Type', 'Edit', 'conf/edit_fee_type', '0', 32, '1', '2014-08-03 18:41:47', '2016-08-04 12:57:23'),
(41, 13, 'Add Fee', 'Add Fee', 'conf/add_fee', '1', 33, '1', '2014-08-03 18:42:33', '2016-08-04 12:58:04'),
(42, 13, 'Fee Listing', 'Fees', 'conf/fee_listing', '0', 34, '1', '2014-08-03 18:42:33', '2016-08-04 12:58:08'),
(43, 13, 'View Fee', 'View', 'conf/view_fee', '0', 35, '1', '2014-08-03 18:42:33', '2016-08-04 12:58:12'),
(44, 13, 'Edit Fee', 'Edit', 'conf/edit_fee', '0', 36, '1', '2014-08-03 18:42:33', '2016-08-04 12:58:17'),
(45, 2, 'Add Staff', 'Add Staff', 'staff/add', '0', 1, '1', '2014-08-03 18:51:09', '2014-08-03 18:51:09'),
(46, 2, 'Manage Staff', 'Manage Staff', 'staff/listing', '1', 50, '1', '2014-08-03 18:51:09', '2014-08-03 18:51:09'),
(47, 2, 'View Staff', 'View', 'staff/view', '0', 3, '1', '2014-08-03 18:51:09', '2014-08-03 18:51:09'),
(48, 2, 'Edit Staff', 'Edit', 'staff/edit', '0', 4, '1', '2014-08-03 18:51:09', '2015-04-20 16:52:38'),
(49, 4, 'Staff Change Password', 'Change Password', 'staff/change_password', '1', 1, '1', '2014-08-03 18:52:08', '2018-07-13 16:48:52'),
(50, 4, 'Staff Logout', 'Logout', 'staff/logout', '0', 50, '1', '2014-08-03 18:52:08', '2018-07-13 16:48:57'),
(51, 5, 'Staff Home', 'Home', 'staff/home', '1', 1, '1', '2014-08-03 15:26:06', '2016-08-06 13:02:58'),
(52, 6, 'Add Student', 'Add Student', 'student/add', '0', 1, '1', '2014-08-10 08:31:53', '2018-06-18 08:04:10'),
(53, 6, 'List Students', 'List Students', 'student/listing', '1', 2, '1', '2014-08-10 08:33:08', '2018-07-07 15:30:23'),
(54, 6, 'View Student', 'View', 'student/view', '0', 3, '1', '2014-08-10 08:33:49', '2014-08-10 08:33:49'),
(55, 6, 'Edit Student', 'Edit', 'student/edit', '0', 4, '1', '2014-08-10 08:35:03', '2014-08-10 08:35:03'),
(56, 2, 'Staff Personal Detail', 'Staff Personal Detail', 'staff/personal_details', '0', 5, '1', '2014-08-19 19:44:56', '2014-08-19 19:46:00'),
(57, 2, 'Staff Education Details', 'Staff Education Details', 'staff/education_details', '0', 6, '1', '2014-08-19 19:45:41', '2014-08-19 19:45:41'),
(58, 2, 'Staff Work Exp. Details', 'Work Exp.', 'staff/work_experiences', '0', 7, '1', '2014-08-19 19:46:53', '2014-08-19 19:46:53'),
(59, 2, 'Add Education Category', 'Add Education Category', 'conf/add_education_category', '0', 37, '1', '2014-08-22 15:58:53', '2014-08-22 15:58:53'),
(60, 2, 'View Education Categories', 'Education Category', 'conf/education_category_listing', '1', 38, '1', '2014-08-22 16:00:09', '2014-08-22 16:00:09'),
(61, 2, 'View Education Category', 'View', 'conf/view_education_category', '0', 39, '1', '2014-08-22 16:00:52', '2014-08-22 16:00:52'),
(62, 2, 'Edit Education Category', 'Edit', 'conf/edit_education_category', '0', 40, '1', '2014-08-22 16:01:30', '2014-08-22 16:01:30'),
(63, 2, 'Add Education', 'Add Education', 'conf/add_education', '0', 41, '1', '2014-08-22 16:01:30', '2014-08-22 16:01:30'),
(64, 2, 'View Educations', 'Education', 'conf/education_listing', '1', 42, '1', '2014-08-22 16:01:30', '2014-08-22 16:01:30'),
(65, 2, 'View Education', 'View', 'conf/view_education', '0', 43, '1', '2014-08-22 16:01:30', '2014-08-22 16:01:30'),
(66, 2, 'Edit Education', 'Edit', 'conf/edit_education', '0', 44, '1', '2014-08-22 16:01:30', '2014-08-22 16:01:30'),
(67, 6, 'Student Details', 'Student Details', 'student/student_details', '0', 5, '1', '2014-08-24 07:14:56', '2014-08-24 07:14:56'),
(68, 6, 'Student Fee Listing', 'Student Fees', 'student/listing_fee', '0', 6, '1', '2014-08-24 09:57:10', '2014-08-24 09:57:10'),
(69, 6, 'Add Student Fee', 'Add Student Fee', 'student/add_fee', '0', 7, '1', '2014-08-29 16:09:59', '2014-08-29 16:09:59'),
(70, 6, 'Student Fee Received', 'Student Fee Received', 'student/fee_received', '0', 8, '1', '2014-08-29 17:26:01', '2014-08-29 17:39:16'),
(71, 13, 'Listing Fee Receipt', 'Fee Receipt', 'account/listing_fee_invoice', '1', 1, '1', '2014-09-03 18:15:00', '2016-08-24 18:21:17'),
(72, 8, 'Site Modules', 'Modules', 'site/module_listing', '0', 1, '1', '2015-02-18 18:28:04', '2015-02-18 18:48:46'),
(73, 8, 'Add Module', 'Add Module', 'site/add_module', '0', 2, '1', '2015-02-18 18:49:28', '2015-02-18 18:49:28'),
(74, 8, 'Edit Module', 'Edit Module', 'site/edit_module', '0', 3, '1', '2015-02-18 19:03:23', '2015-02-18 19:03:23'),
(75, 8, 'View Module', 'View Module', 'site/view_module', '0', 4, '1', '2015-02-18 19:03:51', '2015-02-18 19:03:51'),
(76, 8, 'Cms Pages', 'Cms Pages', 'site/cms_page_listing', '0', 5, '1', '2015-02-19 05:38:06', '2015-02-19 05:38:06'),
(77, 8, 'Add Cms Page', 'Add Cms Page', 'site/add_cms_page', '0', 6, '1', '2015-02-19 05:38:31', '2015-02-19 05:39:35'),
(78, 8, 'Edit Cms Page', 'Edit Cms Page', 'site/edit_cms_page', '0', 7, '1', '2015-02-19 05:39:00', '2015-02-19 05:39:00'),
(79, 8, 'View Cms Page', 'View Cms Page', 'site/view_cms_page', '0', 8, '1', '2015-02-19 05:39:22', '2015-02-19 05:39:22'),
(80, 9, 'Exam Listing', 'Exams', 'exam/listing', '1', 1, '1', '2015-04-13 11:48:44', '2015-04-13 11:48:44'),
(81, 9, 'Add Exam', 'Add', 'exam/add', '0', 2, '1', '2015-04-13 11:48:59', '2015-04-13 11:50:31'),
(82, 9, 'Edit Exam', 'Edit', 'exam/edit', '0', 3, '1', '2015-04-13 11:49:18', '2015-04-13 11:49:18'),
(83, 9, 'View Exam', 'View', 'exam/view', '0', 4, '1', '2015-04-13 11:49:35', '2015-04-13 11:49:35'),
(84, 9, 'Manage Students', 'Manage Student', 'exam/listing_student', '0', 5, '1', '2015-04-18 20:27:28', '2015-04-25 09:58:57'),
(85, 9, 'Exam Intervals', 'Intervals', 'exam/exam_interval_listing', '1', 2, '1', '2015-04-20 16:01:27', '2015-04-20 16:01:27'),
(86, 9, 'Add Exam Interval', 'Add Exam Interval', 'exam/add_exam_interval', '0', 3, '1', '2015-04-20 16:02:40', '2015-04-20 16:02:40'),
(87, 9, 'Edit Exam Interval', 'Edit Exam Interval', 'exam/edit_exam_interval', '0', 4, '1', '2015-04-20 16:03:01', '2015-04-20 16:03:01'),
(88, 9, 'View Exam Interval', 'View Exam Interval', 'exam/view_exam_interval', '0', 5, '1', '2015-04-20 16:03:24', '2015-04-20 16:03:24'),
(89, 2, 'View Staff Personal Details', 'View Staff Personal Details', 'staff/view_personal_details', '0', 8, '1', '2015-04-21 16:05:12', '2015-04-21 16:05:12'),
(90, 2, 'View Staff Education Details', 'View Staff Education Details', 'staf/view_education_details', '0', 9, '1', '2015-04-21 16:05:44', '2015-04-21 16:05:44'),
(91, 2, 'View Staff Work Exp. Details', 'View Staff Work Exp. Details', 'staff/view_work_exp_details', '0', 10, '1', '2015-04-21 16:06:10', '2015-04-21 16:06:10'),
(92, 6, 'View Student Details', 'View Student Details', 'student/view_student_details', '0', 9, '1', '2015-04-21 16:26:11', '2015-04-21 16:26:11'),
(93, 13, 'Fee Payment Detail Update', 'Fee Payment Detail Update', 'account/edit_payment_detail', '0', 2, '1', '2015-04-25 09:05:46', '2016-08-07 10:01:20'),
(94, 11, 'Holidays', 'Holidays', 'conf/holiday_listing', '1', 37, '1', '2015-09-20 13:40:01', '2016-08-04 13:00:13'),
(95, 11, 'Add Holiday', 'Add Holiday', 'conf/add_holiday', '0', 38, '1', '2015-09-20 13:42:30', '2016-08-04 13:00:17'),
(96, 11, 'Edit Holiday', 'Edit Holiday', 'conf/edit_holiday', '0', 39, '1', '2015-09-20 13:42:59', '2016-08-04 13:00:24'),
(97, 10, 'Class Attendance Managers', 'Class Attendance Managers', 'attendance/class_attendance_manager_listing', '1', 1, '1', '2015-09-26 11:21:04', '2015-09-26 11:21:04'),
(98, 10, 'Add Class Attendance Manager', 'Add Class Attendance Manager', 'attendance/add_class_attendance_manager', '0', 2, '1', '2015-09-26 11:21:32', '2018-07-07 14:33:07'),
(99, 10, 'Edit Class Attendance Manager', 'Edit Class Attendance Manager', 'attendance/edit_class_attendance_manager', '0', 3, '1', '2015-09-26 11:22:06', '2015-09-26 11:22:06'),
(100, 10, 'Manage Daily Staff Attendance(List)', 'Manage Daily Staff Attendance', 'attendance/manage_staff_attendance_listing', '0', 4, '1', '2015-09-26 11:22:31', '2018-07-07 14:39:06'),
(101, 10, 'Manage Daily Staff Attendance', 'Manage Daily Staff Attendance', 'attendance/manage_staff_daily_attendance', '1', 5, '1', '2015-09-26 11:22:59', '2015-09-26 11:22:59'),
(102, 10, 'Edit Staff Attendance', 'Edit Staff Attendance', 'attendance/edit_staff_attendance', '0', 6, '1', '2015-09-26 11:23:26', '2015-09-26 11:23:26'),
(103, 10, 'Manage Daily Student Attendance(List)', 'Manage Daily Student Attendance', 'attendance/manage_student_attendance_listing', '0', 7, '1', '2015-09-26 11:23:55', '2018-07-07 14:40:33'),
(104, 10, 'Manage Daily Student Attendance', 'Manage Daily Student Attendance', 'attendance/manage_student_daily_attendance', '1', 8, '1', '2015-09-26 11:24:24', '2015-09-26 11:24:24'),
(105, 10, 'Edit Student Attendance', 'Edit Student Attendance', 'attendance/edit_student_attendance', '0', 9, '1', '2015-09-26 11:24:48', '2015-09-26 11:24:48'),
(106, 10, 'Staff Monthly Attendance Detail', 'Staff Monthly Attendance Detail', 'attendance/attendance_report', '0', 10, '1', '2015-09-26 11:34:47', '2018-07-07 14:44:11'),
(107, 11, 'My Leave', 'My Leave', 'leave/my_leave_listing', '1', 1, '1', '2015-09-27 19:00:45', '2015-09-27 20:46:20'),
(108, 11, 'Staff Leave', 'Staff Leave', 'leave/staff_leave_listing', '1', 4, '1', '2015-09-27 19:04:26', '2015-09-27 20:53:18'),
(109, 11, 'Leave Type', 'Leave Type', 'conf/leave_type_listing', '1', 45, '1', '2015-09-27 19:14:26', '2016-08-04 13:02:08'),
(110, 11, 'Add Leave Type', 'Add Leave Type', 'conf/add_leave_type', '0', 46, '1', '2015-09-27 19:14:59', '2016-08-04 13:02:12'),
(111, 11, 'Edit Leave Type', 'Edit Leave Type', 'conf/edit_leave_type', '0', 47, '1', '2015-09-27 19:15:35', '2016-08-04 13:02:17'),
(112, 11, 'Leave', 'Leave', 'conf/leave_listing', '1', 48, '1', '2015-09-27 19:36:01', '2016-08-04 13:02:21'),
(113, 11, 'Add Leave', 'Add Leave', 'conf/add_leave', '0', 49, '1', '2015-09-27 19:36:40', '2016-08-04 13:02:27'),
(114, 11, 'Edit Leave', 'Edit Leave', 'conf/edit_leave', '0', 50, '1', '2015-09-27 19:37:09', '2016-08-04 13:02:32'),
(115, 11, 'Leave Resons', 'Leave Reasons', 'conf/leave_reason_listing', '1', 51, '1', '2015-09-27 20:26:23', '2016-08-04 13:02:36'),
(116, 11, 'Add Leave Reason', 'Add Leave Reason', 'conf/add_leave_reason', '0', 52, '1', '2015-09-27 20:28:04', '2016-08-04 13:02:40'),
(117, 11, 'Edit Leave Reason', 'Edit Leave Reason', 'conf/edit_leave_reason', '0', 53, '1', '2015-09-27 20:28:37', '2016-08-04 13:02:47'),
(118, 11, 'Leave Period', 'Leave Period', 'conf/leave_period_listing', '1', 54, '1', '2015-09-27 20:43:03', '2016-08-04 13:02:53'),
(119, 11, 'Add Leave Period', 'Add Leave Period', 'conf/add_leave_period', '0', 55, '1', '2015-09-27 20:43:36', '2016-08-04 13:02:58'),
(120, 11, 'Edit Leave Period', 'Edit Leave Period', 'conf/edit_leave_period', '0', 56, '1', '2015-09-27 20:44:06', '2016-08-04 13:03:02'),
(121, 11, 'Add My Leave', 'Add My Leave', 'leave/add_my_leave', '0', 2, '1', '2015-09-27 20:49:59', '2015-09-27 20:49:59'),
(122, 11, 'Edit My Leave', 'Edit My Leave', 'leave/edit_my_leave', '0', 3, '1', '2015-09-27 20:50:43', '2015-09-27 20:50:43'),
(123, 11, 'Add Staff Leave', 'Add Staff Leave', 'leave/add_staff_leave', '0', 5, '1', '2015-09-27 20:51:35', '2015-09-27 20:51:35'),
(124, 11, 'Edit Staff Leave', 'Edit Staff Leave', 'leave/edit_staff_leave', '0', 6, '1', '2015-09-27 20:53:00', '2015-09-27 20:53:00'),
(125, 6, 'Student Exam Classes Listing', 'Student Exam Classes Listing', 'student/exam_class_listing', '0', 9, '1', '2015-11-29 14:52:28', '2016-08-07 12:26:57'),
(126, 6, 'Student Exam Class Marks Listing', 'Student Exam Class Marks Listing', 'student/exam_class_marks_listing', '0', 9, '1', '2015-11-29 14:52:54', '2015-11-29 14:52:54'),
(127, 6, 'Student Report Card', 'Student Report Card', 'student/report_card', '0', 10, '1', '2015-11-29 14:53:17', '2015-11-29 14:53:17'),
(128, 13, 'Class Fees Report', 'Class Fees Report', 'student/class_fees', '1', 1, '1', '2016-01-04 12:33:49', '2016-08-07 12:19:11'),
(129, 10, 'Staffs Monthly Attendance Report', 'Staffs Monthly Attendance Report', 'attendance/staff_monthly_attendance', '1', 11, '1', '2016-01-04 12:34:28', '2018-07-07 14:43:45'),
(130, 10, 'Students Monthly Attendance Report', 'Students Monthly Attendance Report', 'attendance/student_monthly_attendance', '1', 12, '1', '2016-01-05 13:32:19', '2018-06-18 08:11:39'),
(131, 10, 'Upload Staff Attendance', 'Upload Staff Attendance', 'attendance/upload_staff_attendance', '0', 14, '1', '2016-04-18 08:41:08', '2018-07-07 14:35:17'),
(132, 10, 'Upload Class Student Attendance', 'Upload Class Student Attendance', 'attendance/upload_student_attendance', '0', 13, '1', '2016-04-18 08:42:25', '2018-07-07 14:35:10'),
(133, 9, 'Upload Exam Scheme', 'Upload Exam Scheme', 'exam/upload_exam_scheme', '0', 6, '0', '2016-04-20 05:43:17', '2016-04-20 05:43:17'),
(134, 9, 'Class Exam Marks Report', 'Class Exam Marks Report', 'exam/class_exam_marks', '1', 3, '1', '2016-05-13 07:13:22', '2016-08-07 12:21:44'),
(135, 6, 'Promote Class Students', 'Promote Class Students', 'student/promote_class_student', '0', 3, '1', '2016-05-19 15:45:17', '2018-06-18 08:08:29'),
(136, 10, 'Student Yearly Attendance Report', 'Student Yearly Attendance Report', 'attendance/student_yearly_attendance', '0', 15, '1', '2016-07-05 07:22:42', '2016-08-07 12:15:37'),
(137, 10, 'Class Attendance Percentage', 'Class Attendance Percentage', 'attendance/students_attendance', '0', 16, '1', '2016-07-05 10:41:02', '2018-07-07 14:34:49'),
(138, 9, 'Cross List', 'Cross List', 'exam/cross_list', '1', 4, '1', '2016-07-05 17:17:39', '2016-07-05 17:17:39'),
(139, 13, 'View Fee Invoice', 'View Fee Invoice', 'account/view_invoice', '0', 3, '1', '2016-08-03 07:52:23', '2016-08-07 10:01:46'),
(140, 13, 'Add Fee Head', 'Add Fee Head', 'conf/add_fee_head', '0', 29, '1', '2016-08-03 07:53:11', '2016-08-04 12:58:22'),
(141, 13, 'Fee Head Listing', 'Fee Head Listing', 'conf/fee_head_listing', '0', 30, '1', '2016-08-03 07:53:37', '2016-08-04 12:58:26'),
(142, 13, 'View Feed Head', 'View Feed Head', 'conf/view_fee_head', '0', 31, '1', '2016-08-03 07:54:08', '2016-08-04 12:58:30'),
(143, 13, 'Edit Feed Head', 'Edit Feed Head', 'conf/edit_fee_head', '0', 32, '1', '2016-08-03 07:54:26', '2016-08-04 12:58:34'),
(144, 14, 'Add Lecture Time Interval', 'Add Lecture Time Interval', 'conf/add_lecture_time_interval', '0', 60, '1', '2016-08-05 20:43:50', '2016-08-07 09:36:38'),
(145, 14, 'Edit Lecture Time Interval', 'Edit Lecture Time Interval', 'conf/edit_lecture_time_interval', '0', 61, '1', '2016-08-05 20:45:02', '2016-08-07 09:36:33'),
(146, 14, 'Lecture Time Interval', 'Manage Lecture Time Interval', 'conf/lecture_time_interval_listing', '1', 62, '1', '2016-08-05 20:45:02', '2016-08-09 21:06:21'),
(147, 14, 'Add Lecture Time Table', 'Add Time Table', 'conf/add_lecture_time_table', '0', 57, '1', '2016-08-05 20:45:02', '2016-08-07 09:36:25'),
(148, 14, 'Edit Lecture Time Table', 'Edit Time Table', 'conf/edit_lecture_time_table', '0', 58, '1', '2016-08-05 20:45:02', '2016-08-07 09:36:20'),
(149, 14, 'Manage Lecture Time Table', 'Manage Lecture Time Table', 'conf/lecture_time_table_listing', '1', 58, '1', '2016-08-05 20:45:02', '2016-08-07 12:17:59'),
(150, 13, 'Student Fees(My Fees)', 'My Fees', 'student/my_fees', '1', 33, '1', '2016-08-06 12:23:41', '2016-08-06 12:30:23'),
(151, 10, 'Student Attandance(My Attendance)', 'My Attendance', 'attendance/my_attendance', '1', 17, '1', '2016-08-06 12:26:54', '2018-06-18 08:12:05'),
(152, 9, 'Student Exam(My Exam)', 'My Exams', 'student/my_exam', '1', 7, '1', '2016-08-06 12:29:22', '2016-08-06 16:22:58'),
(153, 5, 'Student Home', 'Home', 'student/home', '0', 2, '1', '2016-08-06 13:03:52', '2016-08-06 13:03:52'),
(154, 4, 'Student Change Password', 'Change Password', 'student/change_password', '1', 3, '1', '2016-08-06 16:24:33', '2018-07-13 16:49:00'),
(155, 9, 'Student Exam Classes Marks Listing', 'Classes Marks', 'student/my_exam_class_marks_listing', '0', 8, '1', '2016-08-06 16:34:36', '2016-08-07 12:22:23'),
(156, 9, 'Student Report Card', 'My Report Card', 'student/my_report_card', '0', 9, '1', '2016-08-06 16:36:00', '2016-08-06 16:36:00'),
(157, 14, 'Staff Time Table', 'Staff Time Table', 'timetable/staff', '0', 1, '1', '2016-08-07 09:40:32', '2016-08-07 09:40:32'),
(158, 14, 'My Time Table(Staff)', 'My Time Table(Staff)', 'timetable/staff_time_table', '1', 2, '1', '2016-08-07 09:42:05', '2016-08-09 21:07:54'),
(159, 14, 'My Time Table(Student)', 'My Time Table(Student)', 'timetable/student_time_table', '1', 4, '1', '2016-08-07 09:42:55', '2016-08-09 21:07:53'),
(160, 14, 'Student Time Table', 'Student Time Table', 'timetable/student', '0', 5, '1', '2016-08-07 09:45:23', '2016-08-07 09:45:23'),
(161, 10, 'Staff Yearly Attendance Report', 'Staff Yearly Attendance Report', 'attendance/staff_yearly_attendance', '0', 18, '1', '2016-08-07 12:31:02', '2016-08-07 12:31:02'),
(162, 10, 'Staff Attendance(My Attendance)', 'My Attendance', 'attendance/staff_attendance_report', '0', 19, '1', '2016-08-07 13:01:06', '2016-08-07 13:01:06'),
(163, 14, 'Class Time Table', 'Class Time Table', 'timetable/class_time_table', '1', 3, '1', '2016-08-09 22:54:21', '2016-08-09 22:54:21'),
(164, 14, 'Lecture Attendance', 'Lecture Attendance', 'timetable/lecture_attendance_listing', '1', 4, '1', '2016-08-09 18:52:08', '2016-08-09 18:52:08'),
(165, 14, 'Manage Lecture Attendance', 'Manage Lecture Attendance', 'timetable/manage_lecture_attendance', '0', 5, '1', '2016-08-09 22:58:08', '2016-08-09 22:58:08'),
(166, 15, 'Home', 'Dashboard', 'parents/home', '0', 0, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(167, 15, 'Manage Parent', 'Manage Parent', 'parents/listing', '1', 1, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(168, 15, 'Add Parent', 'Add Parent', 'parents/add', '0', 2, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(169, 15, 'Edit Parent', 'Edit Parent', 'parents/edit', '0', 3, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(170, 15, 'Manage Child', 'Manage Child', 'parents/manage_child', '0', 4, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(171, 15, 'Add/Edit Child', 'Add /Edit Child', 'parents/add_edit_child', '0', 5, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(172, 16, 'My Childs(Parent)', 'My Child', 'parents/parent_child_listing', '1', 1, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(173, 16, 'View Child(Parent)', 'View Child', 'student/view_parent_child', '0', 2, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(174, 16, 'Child Fees(Parent)', 'Child Fees', 'student/parent_child_fees', '0', 3, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(175, 16, 'Child Exams(Parent)', 'Child Exams', 'student/parent_child_exam_listing', '0', 4, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(176, 16, 'Child Class Marks(Parent)', 'Child Class Marks', 'student/parent_child_class_marks', '0', 5, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(177, 16, 'Child Report Card(Parent)', 'Child Report Card', 'student/parent_child_report_card', '0', 6, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(178, 16, 'Child Attendance(Parent)', 'Child Attendance', 'attendance/parent_child_yearly_attendance', '0', 7, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(179, 16, 'Child Time Table(Parent)', 'Child Time Table', 'timetable/parent_child_time_table', '0', 8, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(180, 5, 'Home(Parent)', 'Home', 'parents/home', '0', 1, '1', '2016-08-10 04:16:58', '2016-08-10 04:16:58'),
(181, 4, 'Change Password(Parent)', 'Change Password', 'parents/change_password', '0', 1, '1', '2016-08-10 04:16:58', '2018-07-13 16:49:13'),
(182, 13, 'Student Fee Stats Graph', 'Student Fee Stats Graph', 'fees/stats/', '0', 37, '1', '2016-08-15 08:52:42', '2016-08-15 08:52:42'),
(183, 10, 'Student Attendance Stats Graph', 'Student Attendance Stats Graph', 'attendance/student_stats/', '0', 20, '1', '2016-08-15 08:52:42', '2016-08-15 08:52:42'),
(184, 6, 'Upload Student Details', 'Upload', 'student/upload', '0', 11, '1', '2016-08-20 23:57:02', '2018-06-18 08:07:54'),
(185, 14, 'Lecture Report', 'Lecture Report', 'timetable/lecture_report', '1', 63, '1', '2016-08-22 06:13:04', '2016-08-22 06:13:04'),
(186, 13, 'Receive Fees', 'Receive Fees', 'student/receive_fees_listing', '0', 1, '1', '2016-08-24 11:08:22', '2018-07-07 15:02:41'),
(187, 13, 'Receive Partial Fees', 'Receive Partial Fees', 'fees/receive_partial_fees', '0', 38, '1', '2016-08-25 06:04:37', '2016-08-25 06:04:37'),
(188, 13, 'Seperate Fee Receipt', 'Seperate Fee Receipt', 'fees/seperate_fee_receipt', '0', 39, '1', '2016-08-25 06:04:37', '2016-08-25 06:04:37'),
(189, 7, 'Account Class', 'Account Class', 'account/account_class_listing', '1', 1, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(190, 7, 'Add Account Class', 'Add Account Class', 'account/add_account_class', '0', 2, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(191, 7, 'Edit Account Class', 'Edit Account Class', 'account/edit_account_class', '0', 3, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(192, 7, 'Account Group', 'Account Group', 'account/account_group_listing', '1', 1, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(193, 7, 'Add Account Group', 'Add Account Group', 'account/add_account_group', '0', 2, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(194, 7, 'Edit Account Group', 'Edit Account Group', 'account/edit_account_group', '0', 3, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(195, 7, 'Account Name', 'Account Name', 'account/account_name_listing', '1', 1, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(196, 7, 'Add Account Name', 'Add Account Name', 'account/add_account_name', '0', 2, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(197, 7, 'Edit Account Name', 'Edit Account Name', 'account/edit_account_name', '0', 3, '1', '2016-08-28 06:35:29', '2016-08-28 06:35:29'),
(198, 17, 'Pick-up Points', 'Pick-up Points', 'transport/pick_up_point_listing', '1', 1, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(199, 17, 'Add Pick-up Points', 'Add Pick-up Points', 'transport/add_pick_up_point', '0', 2, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(200, 17, 'Edit Pick-up Points', 'Edit Pick-up Points', 'transport/edit_pick_up_point', '0', 3, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(201, 2, 'Route', 'Route', 'transport/route_listing', '1', 58, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(202, 2, 'Add Route', 'Add Route', 'transport/add_route', '0', 59, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(203, 2, 'Edit Route', 'Edit Route', 'transport/edit_route', '0', 60, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(204, 2, 'Vehicles', 'Vehicles', 'transport/vehicles_listing', '1', 55, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(205, 2, 'Add Vehicles', 'Add Vehicles', 'transport/add_vehicles', '0', 56, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(206, 2, 'Edit Vehicles', 'Edit Vehicles', 'transport/edit_vehicles', '0', 57, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(207, 2, 'Vehicle Route', 'Vehicle Route', 'transport/vehicle_route_listing', '1', 61, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(208, 2, 'Add Vehicle Route', 'Add Vehicle Route', 'transport/add_vehicle_route', '0', 62, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(209, 2, 'Edit Vehicle Route', 'Edit Vehicle Route', 'transport/edit_vehicle_route', '0', 63, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(210, 17, 'Vehicle Driver', 'Vehicle Driver', 'transport/vehicle_driver_listing', '1', 10, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(211, 17, 'Add Vehicle Driver', 'Add Vehicle Driver', 'transport/add_vehicle_driver', '0', 11, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(212, 17, 'Edit Vehicle Driver', 'Edit Vehicle Driver', 'transport/edit_vehicle_driver', '0', 12, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(213, 13, 'Add Old Receipt', 'Add Old Receipt', 'fees/old_receipt', '0', 40, '1', '2016-08-29 07:21:22', '2016-08-29 07:21:22'),
(214, 17, 'Manage Passanger', 'Manage Passanger', 'transport/passanger_listing', '1', 13, '1', '2016-08-30 11:56:01', '2016-08-30 11:56:01'),
(215, 17, 'Add Passanger', 'Add Passanger', 'transport/add_passanger', '0', 14, '1', '2016-08-30 11:56:01', '2016-08-30 11:56:01'),
(216, 17, 'Edit Passanger', 'Edit Passanger', 'transport/edit_passanger', '0', 15, '1', '2016-08-30 11:56:01', '2016-08-30 11:56:01'),
(217, 17, 'Receive Transport Fees', 'Receive Fees', 'student/receive_transport_fees_listing', '1', 16, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(218, 17, 'Receive Transport Partial Fees', 'Receive Partial Fees', 'transport/receive_partial_fees', '0', 17, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(219, 17, 'Seperate Transport Fee Receipt', 'Seperate Fee Receipt', 'transport/seperate_fee_receipt', '0', 18, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(220, 17, 'Add Transport Old Receipt', 'Add Old Receipt', 'transport/old_receipt', '0', 19, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(221, 17, 'Add Trasnport Student Fee', 'Add Trasnport Student Fee', 'transport/add_fee', '0', 20, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(222, 17, 'Trasnport Student Fee Received', 'Trasnport Student Fee Received', 'transport/fee_received', '0', 21, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(223, 17, 'Student Trasnport Fees', 'Student Trasnport Fees', 'transport/student_fee_listing', '0', 22, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(224, 17, 'Transport Fee Receipts Listing', 'Transport Fee Receipts', 'transport/listing_fee_receipt', '1', 23, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(225, 17, 'View Transport Fee Receipt', 'View Transport Fee Receipt', 'transport/view_receipt', '0', 24, '1', '2016-08-31 11:26:16', '2016-08-31 11:26:16'),
(226, 17, 'Trasnport Fee Payment Detail Update', 'Fee Payment Detail Update', 'transport/edit_payment_detail', '0', 16, '1', '2016-08-31 13:38:24', '2016-08-31 20:47:52'),
(227, 13, 'Daily Fee Collection Report', 'Account Book', 'fees/daily_fee_collection_report', '1', 41, '1', '2016-09-01 11:06:35', '2016-09-01 11:06:35'),
(228, 13, 'Update Fee Amount', 'Update Fee Amount', 'account/update_fee_amount', '0', 42, '1', '2016-09-03 09:58:25', '2016-09-03 09:58:25'),
(229, 17, 'Update Transport Fee Amount', 'Update Transport Fee Amount', 'transport/update_transport_fee_amount', '0', 25, '1', '2016-09-03 09:58:25', '2016-09-03 09:58:25'),
(230, 6, 'Change Student Class', 'Change Student Class', 'student/change_class', '0', 12, '1', '2016-09-03 09:58:25', '2016-09-03 09:58:25'),
(231, 6, 'Generate Transfer Certificate', 'Generate Transfer Certificate', 'student/generate_tc', '0', 13, '1', '2016-09-03 09:58:25', '2018-06-18 08:06:12'),
(232, 6, 'Cancel Transfer Certificate', 'Cancel Transfer Certificate', 'student/cancel_tc', '0', 14, '1', '2016-09-03 09:58:25', '2018-06-18 08:06:15'),
(233, 17, 'Manager Passanger Routes', 'Manager Passanger Routes', 'transport/manage_passanger_route', '0', 26, '1', '2016-09-03 23:01:42', '2016-09-03 23:01:42'),
(234, 7, 'Receipt Vouchers', 'Receipt Vouchers', 'account/receipt_voucher_listing', '1', 4, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(235, 7, 'Create Receipt Voucher', 'Create  Receipt Voucher', 'account/receipt_voucher', '0', 5, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(236, 7, 'Payment Vouchers', 'Payment Vouchers', 'account/payment_voucher_listing', '1', 6, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(237, 7, 'Create Payment Voucher', 'Create  Payment Voucher', 'account/payment_voucher', '0', 7, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(238, 7, 'Edit Payment Voucher', 'Edit Payment Voucher', 'account/edit_payment_voucher', '0', 8, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(239, 7, 'Edit Receipt Voucher', 'Edit Receipt Voucher', 'account/edit_receipt_voucher', '0', 9, '1', '2016-09-05 13:26:37', '2016-09-05 13:26:37'),
(240, 7, 'Bank Accounts', 'Bank Accounts', 'account/bank_account_listing', '1', 10, '1', '2016-09-06 05:26:26', '2016-09-06 05:26:26'),
(241, 7, 'Add Bank Account', 'Add Bank Account', 'account/add_bank_account', '0', 11, '1', '2016-09-06 05:26:26', '2016-09-06 05:26:26'),
(242, 7, 'Edit Bank Account', 'Edit Bank Account', 'account/edit_bank_account', '0', 12, '1', '2016-09-06 05:26:26', '2016-09-06 05:26:26'),
(243, 7, 'View Receipt Voucher', 'View Receipt Voucher', 'account/view_receipt_voucher', '0', 13, '1', '2016-09-07 04:22:04', '2016-09-07 04:22:04'),
(244, 7, 'View Payment Voucher', 'View Payment Voucher', 'account/view_payment_voucher', '0', 14, '1', '2016-09-07 04:22:04', '2016-09-07 04:22:04'),
(245, 7, 'Print Receipt Voucher', 'Print Receipt Voucher', 'account/print_receipt_voucher', '0', 15, '1', '2016-09-07 04:22:04', '2016-09-07 04:22:04'),
(246, 7, 'Print Payment Voucher', 'Print Payment Voucher', 'account/print_payment_voucher', '0', 16, '1', '2016-09-07 04:22:04', '2016-09-07 04:22:04'),
(247, 17, 'Daily Transport Fee Collection Report', 'Daily Transport Fee Collection Report', 'transport/daily_transport_fee_collection_report', '1', 18, '1', '2016-09-07 08:02:21', '2016-09-07 08:02:21'),
(248, 13, 'Update Fee Head Account', 'Update Fee Head Account', 'fees/update_fee_head_account', '0', 43, '1', '2016-09-08 04:32:34', '2016-09-08 04:32:34'),
(249, 17, 'Update Trasport Pickup -Point Head Account', 'Update Trasport Pickup -Point Head Account', 'transport/update_pick_up_point_fee_head_account', '0', 27, '1', '2016-09-08 04:32:34', '2016-09-08 04:32:34'),
(250, 17, 'Transport Fee Head', 'Transport Fee Head', 'transport/fee_head_listing', '1', 28, '1', '2016-09-08 04:32:34', '2016-09-08 04:32:34'),
(251, 17, 'Add Transport Fee Head', 'Add Transport Fee Head', 'transport/add_fee_head', '0', 29, '1', '2016-09-08 04:32:34', '2016-09-08 04:32:34'),
(252, 17, 'Edit Transport Fee Head', 'Edit Transport Fee Head', 'transport/edit_fee_head', '0', 30, '1', '2016-09-08 04:32:34', '2016-09-08 04:32:34'),
(253, 13, 'Update Failure Payment Detail', 'Update Failure Payment Detail', 'account/edit_failure_payment_detail', '0', 44, '1', '2016-09-09 00:09:51', '2016-09-09 00:09:51'),
(254, 13, 'Update Failure  Fee Amount', 'Update Failure Fee Amount', 'account/update_failure_fee_amount', '0', 45, '1', '2016-09-09 00:09:51', '2016-09-09 00:09:51'),
(255, 17, 'Update Failure Transport Payment Detail', 'Update Failure Transport Payment Detail', 'transport/edit_failure_transport_payment_detail', '0', 31, '1', '2016-09-09 00:09:51', '2016-09-09 00:09:51'),
(256, 17, 'Update Failure Transport Fee Amount', 'Update Failure Transport Fee Amount', 'transport/update_failure_transport_fee_amount', '0', 32, '1', '2016-09-09 00:09:51', '2016-09-09 00:09:51'),
(257, 7, 'Account Day Book', 'Acount Day Book', 'account/day_book', '1', 17, '1', '2016-09-09 03:48:11', '2016-09-09 03:48:11'),
(258, 6, 'S.R. Register', 'S.R. Register', 'student/sr_register_listing', '0', 15, '1', '2016-09-12 19:19:47', '2018-07-07 14:12:41'),
(259, 7, 'Monthly Report', 'Monthly Report', 'account/monthly_report', '1', 18, '1', '2016-09-13 10:15:33', '2016-09-13 10:15:33'),
(260, 6, 'Export Student Data', 'Export Student Data', 'student/export', '0', 16, '1', '2016-09-14 10:41:29', '2016-09-14 10:41:29'),
(261, 7, 'Journal Entry', 'Journal Entry', 'account/journal_entry_listing', '1', 19, '1', '2016-09-18 05:45:02', '2016-09-18 05:45:02'),
(262, 7, 'Create Journal Entry', 'Create Journal Entry', 'account/create_journal_entry', '0', 20, '1', '2016-09-18 05:45:02', '2016-09-18 05:45:02'),
(263, 7, 'View Journal Entry', 'View Journal Entry', 'account/view_journal_entry', '0', 21, '1', '2016-09-18 05:45:02', '2016-09-18 05:45:02'),
(264, 7, 'edit Journal Entry', 'edit Journal Entry', 'account/edit_journal_entry', '0', 21, '1', '2016-09-18 05:45:02', '2016-09-18 05:45:02'),
(265, 7, 'Contra Entry', 'Contra Entry', 'account/contra_entry_listing', '1', 22, '1', '2016-09-18 07:35:07', '2016-09-18 07:35:07'),
(266, 7, 'Create Contra Entry', 'Create Contra Entry', 'account/create_contra_entry', '0', 23, '1', '2016-09-18 07:35:07', '2016-09-18 07:35:07'),
(267, 7, 'View Contra Entry', 'View Contra Entry', 'account/view_contra_entry', '0', 24, '1', '2016-09-18 07:35:07', '2016-09-18 07:35:07'),
(268, 7, 'edit Contra Entry', 'edit Contra Entry', 'account/edit_contra_entry', '0', 25, '1', '2016-09-18 07:35:07', '2016-09-18 07:35:07'),
(269, 18, 'Salary Component', 'Salary Component', 'salary/component_listing', '1', 1, '1', '2016-09-22 05:46:55', '2016-09-22 05:46:55'),
(270, 18, 'Add Salary Component', 'Add Salary Component', 'salary/add_component', '0', 2, '1', '2016-09-22 05:46:55', '2016-09-22 05:46:55'),
(271, 18, 'Edit Salary Component', 'Edit Salary Component', 'salary/edit_component', '0', 2, '1', '2016-09-22 05:46:55', '2016-09-22 05:46:55'),
(272, 18, 'Staff Salary', 'Staff Salary', 'salary/staff', '0', 4, '1', '2016-09-23 21:37:29', '2016-09-23 21:37:29'),
(273, 18, 'Generate Salary', 'Generate Salary', 'salary/generate_salary_listing', '1', 5, '1', '2016-09-25 08:44:05', '2016-09-25 08:44:05'),
(274, 18, 'Staff Salary Report', 'Staff Salary Report', 'salary/staff_salary_report', '1', 6, '1', '2016-09-27 11:30:11', '2016-09-27 11:30:11'),
(275, 13, 'Student Other Fees', 'Other Fees', 'account/student_other_fee', '0', 46, '0', '2016-10-01 04:42:38', '2018-07-12 16:17:05'),
(276, 14, 'Staff Lecture Report', 'Staff Lecture Report', 'timetable/staff_lecture_report_listing', '1', 64, '1', '2016-10-03 20:16:37', '2016-10-03 20:16:37'),
(277, 9, 'Exam Scheme', 'Exam Scheme', 'exam/exam_scheme', '1', 10, '1', '2016-10-04 19:50:41', '2016-10-04 19:50:41'),
(278, 19, 'Manage Books', 'Manage Books', 'book/listing', '1', 1, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(279, 19, 'Add Book', 'Add Book', 'book/add', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(280, 19, 'Edit Book', 'Edit Book', 'book/edit', '0', 3, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(281, 19, 'View Book', 'View Book', 'book/view', '0', 4, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(282, 9, 'Upload Marks', 'Upload Marks', 'exam/upload_exam_marks', '1', 11, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(283, 4, 'Change Theme', 'Change Theme', 'common/change_theme', '0', 4, '1', '2016-10-20 00:56:15', '2018-07-13 16:49:08'),
(284, 9, 'Exam Parts', 'Parts', 'exam/part_listing', '1', 12, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(285, 9, 'Exam Add Part', 'Add Part', 'exam/add_part', '0', 13, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(286, 9, 'Exam Edit Part', 'Edit Part', 'exam/edit_part', '0', 14, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(287, 9, 'Exam Skills Category', 'Skills Category', 'exam/skills_category_listing', '1', 15, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(288, 9, 'Exam Add Skill Category', 'Add Skill Category', 'exam/add_skill_category', '0', 16, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(289, 9, 'Exam Edit Skill Category', 'Edit Skill Category', 'exam/edit_skill_category', '0', 17, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(290, 9, 'Exam Skills', 'Skills', 'exam/skills_listing', '1', 18, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(291, 9, 'Exam Add Skill', 'Add Skill', 'exam/add_skill', '0', 19, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(292, 9, 'Exam Edit Skill', 'Edit Skill', 'exam/edit_skill', '0', 20, '1', '2016-10-24 07:13:16', '2016-10-24 07:13:16'),
(293, 9, 'Exam Assessment', 'Exam Assessment', 'exam/assessment_listing', '1', 12, '1', '2016-10-24 21:28:25', '2016-10-24 21:28:25'),
(294, 9, 'Add Exam Assessment', 'Add Exam Assessment', 'exam/add_assessment', '0', 13, '1', '2016-10-24 21:28:25', '2016-10-24 21:28:25'),
(295, 9, 'Edit Exam Assessment', 'Edit Exam Assessment', 'exam/edit_assessment', '0', 14, '1', '2016-10-24 21:28:25', '2016-10-24 21:28:25'),
(296, 12, 'Payslip', 'Payslip', 'salary/pay_slip', '0', 1, '1', '2016-11-02 02:34:02', '2016-11-02 02:34:02'),
(297, 12, 'Staff Payslip', 'Staff Payslip', 'salary/staff_pay_slip', '0', 2, '1', '2016-11-02 02:34:02', '2016-11-02 02:34:02'),
(298, 20, 'Mode', 'Mode', 'notification/mode_listing', '1', 1, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(299, 20, 'Add Mode', 'Add Mode', 'notification/add_mode', '0', 1, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(300, 20, 'Edit Mode', 'Edit Mode', 'notification/edit_mode', '0', 1, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(307, 20, 'Templates', 'Templates', 'notification/template_listing', '1', 10, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(308, 20, 'Add Template', 'Add Template', 'notification/add_template', '0', 11, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(309, 20, 'Edit Template', 'Edit Template', 'notification/edit_template', '0', 12, '1', '2016-11-29 02:00:48', '2016-11-29 02:00:48'),
(310, 13, 'Mark Payment As Failure', 'Mark Payment As Failure', 'account/mark_payment_as_failure', '0', 47, '1', '2016-12-12 00:25:02', '2016-12-12 00:25:02'),
(311, 17, 'Mark Payment As Failure', 'Mark Payment As Failure', 'transport/mark_payment_as_failure', '0', 33, '1', '2016-12-12 00:25:02', '2016-12-12 00:25:02'),
(312, 20, 'Notification', 'Notification', 'notification/notification_listing', '1', 13, '1', '2016-12-14 23:42:40', '2016-12-14 23:42:40'),
(313, 20, 'Add Notification', 'Add Notification', 'notification/add_notification', '0', 14, '1', '2016-12-14 23:42:40', '2016-12-14 23:42:40'),
(314, 20, 'Edit Notification', 'Edit Notification', 'notification/edit_notification', '0', 15, '1', '2016-12-14 23:42:40', '2016-12-14 23:42:40'),
(318, 9, 'Assignment', 'Assignment', 'assignment/assignment_listing', '1', 30, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(319, 9, 'Add Assignment', 'Add Assignment', 'assignment/add_assignment', '0', 31, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(320, 9, 'Edit Assignment', 'Edit Assignment', 'assignment/edit_assignment', '0', 32, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(321, 9, 'View Assignment', 'View Assignment', 'assignment/view_assignment', '0', 33, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(322, 9, 'Assign Assignment', 'Assign Assignment', 'assignment/assign_assignment', '0', 34, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(323, 9, 'Assignment Student List', 'Assignment Student List', 'assignment/assignment_student_list', '0', 35, '1', '2017-01-16 07:40:27', '2017-01-16 07:40:27'),
(324, 10, 'Manage Student Monthly Attendance', 'Manage Student Monthly Attendance', 'attendance/manage_student_monthly_attendance', '0', 21, '1', '2017-03-29 15:38:17', '2018-07-07 14:42:23'),
(325, 10, 'Manage Staff Monthly Attendance', 'Manage Staff Monthly Attendance', 'attendance/manage_staff_monthly_attendance', '0', 22, '1', '2017-03-29 15:38:17', '2018-07-07 14:42:15'),
(326, 10, 'Students Yearly Attendance', 'Students Yearly Attendance', 'attendance/students_yearly_attendance', '0', 23, '1', '2017-03-30 19:38:29', '2018-07-07 14:42:33'),
(327, 10, 'Staffs Yearly Attendance', 'Staffs Yearly Attendance', 'attendance/staffs_yearly_attendance', '0', 23, '1', '2017-03-30 19:38:29', '2018-07-07 14:42:42'),
(328, 8, 'Events', 'Events', 'event/listing', '1', 9, '1', '2017-04-08 10:15:40', '2017-04-08 10:15:40'),
(329, 8, 'Add Event', 'Add Event', 'event/add', '0', 10, '1', '2017-04-08 10:15:40', '2017-04-08 10:15:40'),
(330, 8, 'Edit Event', 'Edit Event', 'event/edit', '0', 11, '1', '2017-04-08 10:15:40', '2017-04-08 10:15:40'),
(331, 8, 'Event Gallery', 'Event Gallery', 'event/gallery', '0', 12, '1', '2017-04-08 10:15:40', '2017-04-08 22:48:16'),
(332, 9, 'Exam Edit Prev. Year', 'Exam Edit Prev. Year', 'exam/edit_prev_year', '0', 7, '1', '2017-10-11 01:34:57', '2017-10-11 01:34:57'),
(333, 9, 'Exam Edit Prev. Year Student Marks', 'Exam Edit Prev. Year Student Marks', 'exam/edit_prev_year_student_mark', '0', 7, '1', '2017-10-11 01:34:57', '2017-10-11 01:34:57'),
(334, 10, 'Today Stats', 'Today Stats', 'attendance/today_stats', '0', 16, '1', '2017-11-09 23:56:45', '2018-06-18 08:12:53'),
(335, 10, 'Download Students Monthly Attendance', 'Download Students Monthly Attendance', 'attendance/download_students_monthly_attendance', '0', 25, '1', '2017-11-21 23:35:16', '2017-11-21 23:35:16'),
(336, 10, 'Download Staffs Monthly Attendance', 'Download Staffs Monthly Attendance', 'attendance/download_staffs_monthly_attendance', '0', 26, '1', '2017-11-21 23:35:16', '2017-11-21 23:35:16'),
(337, 9, 'Download Class Exam Report', 'Download Class Exam Report', 'exam/download_class_exam_report', '0', 26, '1', '2017-11-21 23:35:16', '2017-11-21 23:35:16'),
(338, 10, 'Attendance Summary', 'Attendance Summary', 'attendance/attendance_summary', '0', 26, '1', '2017-11-22 07:37:36', '2018-07-07 14:42:58'),
(339, 11, 'Class Holiday', 'Class Holiday', 'conf/class_holiday', '0', 40, '1', '2017-11-28 23:26:44', '2017-11-28 23:26:44'),
(340, 10, 'Student Attendance', 'Student Attendance', 'attendance/student_attendance', '0', 27, '1', '2017-11-22 07:37:36', '2018-07-07 14:43:21'),
(341, 10, 'Student Attendance', 'Student Attendance', 'attendance/get_student_monthly_attendance', '0', 27, '1', '2017-11-22 07:37:36', '2017-11-22 07:37:36'),
(342, 10, 'Update Attendance', 'Update Attendance', 'attendance/update_attendance_status', '0', 21, '1', '2018-06-18 01:21:14', '2018-06-18 01:21:14'),
(343, 19, 'Damage Book', 'Damage Book', 'book/damagelisting', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(344, 19, 'Discard Book', 'Discard Book', 'book/discardlisting', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(345, 19, 'Get DamageBook', 'Get DamageBook', 'book/getdamagebook', '0', 8, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(346, 19, 'Get Discard Book', 'Get Discard Book', 'book/getdiscardbook', '0', 8, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(347, 19, 'Library Member', 'Library Member', 'library/addmember', '0', 9, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(348, 19, 'Library Member', 'Library Member', 'library/editmember', '0', 9, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(349, 19, 'Library Member', 'Library Member', 'library/getlibrarymember', '0', 9, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(350, 19, 'Book Issue & Return ', 'Book Issue & Return ', 'book/issue', '0', 7, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(351, 19, 'Library List', 'Library List', 'book/getallbook', '0', 7, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(352, 19, 'Book Issue & Return ', 'Book Issue & Return ', 'book/addbookinissuelist', '0', 9, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(353, 19, 'Book Issue & Return ', 'Book Issue & Return ', 'book/ajaxissue', '0', 7, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(354, 19, 'Book Issue & Return ', 'Book Issue & Return ', 'book/ajaxreturn', '0', 7, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(357, 21, 'Room Allotment Edit', 'Room Allotment Edit', 'hostel_room_allotment/edit', '0', 67, '1', '2018-06-24 14:16:48', '2018-06-24 14:16:48'),
(358, 21, 'Room Allotment Add', 'Room Allotment Add', 'hostel_room_allotment/add', '0', 67, '1', '2018-06-24 14:16:00', '2018-06-24 14:16:00'),
(359, 21, 'Room Allotment List', 'Room Allotment List', 'hostel_room_allotment/listing', '1', 67, '1', '2018-06-24 14:15:03', '2018-06-24 14:15:03'),
(360, 21, 'Hostel Rooms View', 'Hostel Rooms View', 'hostel_rooms/view', '0', 66, '1', '2018-06-24 00:41:57', '2018-06-24 00:41:57'),
(361, 21, 'Hostel Rooms Edit', 'Hostel Rooms Edit', 'hostel_rooms/edit', '0', 66, '1', '2018-06-23 23:35:56', '2018-06-23 23:35:56'),
(362, 21, 'Hostel Rooms Listing', 'Hostel Rooms Listing', 'hostel_rooms/listing', '1', 66, '1', '2018-06-23 23:35:07', '2018-06-23 23:35:07'),
(363, 21, 'Add Hostel Room', 'Add Hostel Room', 'hostel_rooms/add', '0', 66, '1', '2018-06-23 23:33:47', '2018-06-23 23:33:47'),
(364, 21, 'Edit Floor', 'Edit Floor', 'hostel/edit_floor', '0', 65, '1', '2018-06-17 13:03:14', '2018-06-17 17:02:45'),
(365, 21, 'Add Floor', 'Add Floor', 'hostel/add_floor', '0', 65, '1', '2018-06-17 13:01:47', '2018-06-17 13:03:39'),
(366, 21, 'Manage Floors', 'Manage Floors', 'hostel/manage_floors', '0', 65, '1', '2018-06-17 11:42:27', '2018-06-17 11:46:44'),
(367, 21, 'Edit Hostel', 'Edit Hostel', 'hostel/edit', '0', 65, '1', '2018-06-16 14:11:14', '2018-06-17 11:35:24'),
(368, 21, 'Hostel listing', 'Hostel listing', 'hostel/listing', '1', 65, '1', '2018-06-16 14:04:30', '2018-06-16 14:05:29'),
(369, 21, 'Add Hostel', 'Add Hostel', 'hostel/add', '0', 65, '1', '2018-06-15 23:22:10', '2018-06-17 11:34:06'),
(370, 19, 'Book Issue & Return ', 'Book Issue & Return ', 'book/ajexissuebook', '0', 7, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(371, 21, 'Room Allotment Detail', 'Room Allotment Detail', 'hostel_room_allotment/view_details', '0', 68, '1', '2018-07-17 07:14:07', '2018-07-17 07:14:07'),
(372, 21, 'Room Allotment Delete', 'Room Allotment Delete', 'hostel_room_allotment/delete', '0', 68, '1', '2018-07-17 07:14:53', '2018-07-17 07:14:53'),
(373, 26, 'List Calendar', 'List Calendar', 'calendar/listing', '1', 26, '1', '2018-08-12 13:43:00', '2018-08-12 13:43:00'),
(374, 26, 'Add Calendar', 'Add Calendar', 'calendar/add_event', '0', 26, '1', '2018-08-12 13:43:51', '2018-08-12 13:43:51'),
(375, 26, 'calendar/edit_event', 'calendar edit event', 'calendar/edit_event', '0', 26, '1', '2018-08-12 13:44:16', '2018-08-12 13:44:16'),
(376, 26, 'Get Calendar Event Ajax', 'Get Calendar Event Ajax', 'calendar/get_events', '0', 26, '1', '2018-08-12 13:43:51', '2018-08-12 13:43:51'),
(377, 27, 'To Do List', 'To Do List', 'tasks/listing', '1', 27, '1', '2018-08-12 19:23:36', '2018-08-12 19:23:36'),
(378, 27, 'Save TAsk', 'Save TAsk', 'tasks/save', '0', 27, '1', '2018-08-12 19:24:38', '2018-08-12 19:24:38');
INSERT INTO `module_actions` (`id`, `moduleId`, `name`, `displayName`, `actionUrl`, `showInHeaderMenu`, `flow`, `isActive`, `created`, `modified`) VALUES
(379, 27, 'Edit Task', 'Edit Task', 'tasks/edit', '0', 27, '1', '2018-08-12 19:26:04', '2018-08-12 19:26:04'),
(380, 27, 'Delete Task', 'Delete Task', 'tasks/delete', '0', 27, '1', '2018-08-12 19:26:56', '2018-08-12 19:26:56'),
(381, 27, 'Add TAsk', 'Add TAsk', 'tasks/create', '0', 27, '1', '2018-08-12 19:24:38', '2018-08-12 19:24:38'),
(382, 27, 'To Do List', 'To Do List', 'index.php/tasks', '0', 27, '1', '2018-08-12 19:23:36', '2018-08-12 19:23:36'),
(383, 21, 'Hostel csv export', 'Hostel csv export', 'hostel/csv_export', '0', 65, '1', '2018-06-16 14:04:30', '2018-06-16 14:05:29'),
(384, 21, 'Hostel Rooms Export CSV', 'Hostel Rooms Export CSV', 'hostel_rooms/csv_export', '0', 66, '1', '2018-06-23 23:35:07', '2018-06-23 23:35:07'),
(385, 21, 'Hostel Rooms Allotment Export CSV', 'Hostel Rooms Allotment Export CSV', 'hostel_room_allotment/csv_export', '0', 66, '1', '2018-06-23 23:35:07', '2018-06-23 23:35:07'),
(386, 4, 'Student Update Profile', 'Update Profile', 'student/update_profile', '1', 3, '1', '2016-08-06 16:24:33', '2016-08-06 16:24:33'),
(387, 4, 'Staff Update Profile', 'Update Profile', 'staff/update_profile', '1', 1, '1', '2014-08-03 18:52:08', '2014-08-03 18:52:08'),
(388, 4, 'Staff Update Profile', 'Update Profile', 'staff/update_personal_details', '0', 1, '1', '2014-08-03 18:52:08', '2014-08-03 18:52:08'),
(389, 4, 'Staff Update Profile', 'Update Profile', 'staff/update_education_details', '0', 1, '1', '2014-08-03 18:52:08', '2014-08-03 18:52:08'),
(390, 4, 'Staff Update Profile', 'Update Profile', 'staff/update_work_experiences', '0', 1, '1', '2014-08-03 18:52:08', '2014-08-03 18:52:08'),
(391, 8, 'Global Search', 'Global Search', 'site/search', '0', 1, '1', '2015-02-18 18:28:04', '2015-02-18 18:48:46'),
(392, 27, 'UpdateTask', 'UpdateTask', 'tasks/update', '0', 27, '1', '2018-08-12 19:24:38', '2018-08-12 19:24:38'),
(393, 27, 'Task Done', 'Task Done', 'tasks/done', '0', 27, '1', '2018-08-12 19:26:04', '2018-08-12 19:26:04'),
(394, 20, 'Notification Details', 'Notification Details', 'notification/view', '0', 14, '1', '2016-12-14 23:42:40', '2016-12-14 23:42:40'),
(395, 20, 'Notification List', 'Notification List', 'notification/all_notification', '0', 14, '1', '2016-12-14 23:42:40', '2016-12-14 23:42:40'),
(396, 28, 'DMS', 'DMS', 'dms/listing', '1', 22, '1', '2014-08-03 18:39:47', '2014-08-03 18:39:47'),
(397, 4, 'Verify OTP', 'Verify OTP', 'staff/verify_otp', '0', 1, '1', '2014-08-03 18:52:08', '2014-08-03 18:52:08'),
(398, 2, 'Add Religion', 'Add Religion', 'conf/add_religion', '1', 51, '1', '2018-12-01 10:08:50', '2018-12-01 10:08:50'),
(399, 2, 'Category Master', 'Add Category', 'conf/add_category_master', '1', 52, '1', '2018-12-01 11:16:34', '2018-12-01 11:16:34'),
(400, 2, 'Bank Master', 'Bank Master', 'conf/add_bankmaster', '1', 53, '1', '2018-12-01 11:36:03', '2018-12-01 11:36:03'),
(401, 2, 'House Master', 'House Master', 'conf/add_housemaster', '1', 54, '1', '2018-12-01 12:20:38', '2018-12-01 12:20:38'),
(402, 13, 'Pay Fees', 'Pay Fees', 'account/pay_fees', '1', 48, '1', '2016-12-12 00:25:02', '2016-12-12 00:25:02'),
(403, 13, 'Pay Fee', 'Pay Fee', 'account/pay_fee_details', '0', 49, '1', '2016-12-12 00:25:02', '2016-12-12 00:25:02'),
(404, 2, 'Download Staff', 'Download Staff', 'staff/csv_export', '0', 50, '1', '2014-08-03 18:51:09', '2014-08-03 18:51:09'),
(406, 2, 'Fee Category', 'Fee Category', 'conf/fee_category', '1', 51, '1', '2018-12-12 10:36:45', '2018-12-12 10:36:45'),
(407, 6, 'View Student Details', 'View Student Detail(Student)', 'student/view_student_detail', '1', 3, '1', '2014-08-10 08:33:49', '2014-08-10 08:33:49'),
(408, 13, 'Fee Defaulter Head/Class wise', 'Fee Defaulter Head/Class wise', 'student/class_fees_def', '1', 55, '1', '2018-12-20 17:55:43', '2018-12-20 17:55:43'),
(409, 13, 'Annual Collection', 'Annual Collection', 'conf/annual_fee_coll', '1', 58, '1', '2018-12-22 11:41:09', '2018-12-22 11:41:09'),
(410, 13, 'Cheque Bounce Detail', 'Cheque Bounce Detail', 'conf/cheque_bounce', '1', 56, '1', '2018-12-24 09:28:29', '2018-12-24 09:28:29'),
(411, 19, 'Manage Almirah', 'Manage Almirah', 'book/almirah', '1', 1, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(412, 19, 'Add Almira', 'Add Almira', 'book/add_almirah', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(413, 19, 'Manage Almirah Rack', 'Manage Almirah Rack', 'book/rack', '1', 1, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(414, 19, 'Add Almira Rack', 'Add Almira Rack', 'book/add_rack', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(415, 19, 'Edit Almira Rack', 'Edit Almira Rack', 'book/edit_rack', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(416, 19, 'Edit Almira', 'Edit Almira', 'book/edit_almirah', '0', 2, '1', '2016-10-19 21:32:54', '2016-10-19 21:32:54'),
(417, 13, 'Fee Category List', 'Fee Category Discount Report', 'fees/fee_category_dis_report', '1', 59, '1', '2018-12-28 14:06:00', '2018-12-28 14:06:00'),
(418, 6, 'Student Report(Strength)', 'Student Report(Strength)', 'student/student_report', '1', 21, '1', '2018-12-31 12:22:14', '2018-12-31 12:22:14'),
(419, 6, 'Student Report(Religion)', 'Student Report(Religion)', 'student/student_rel', '1', 23, '1', '2018-12-31 12:22:14', '2018-12-31 12:22:14'),
(420, 6, 'Student Report(Category)', 'Student Report(Category)', 'student/student_cat', '1', 22, '1', '2018-12-31 12:22:14', '2018-12-31 12:22:14'),
(421, 29, 'Add Enquiry', 'Add Enquiry', 'enquiry/add', '1', 1, '1', '2019-01-04 11:31:03', '2019-01-04 11:31:03'),
(422, 29, 'List Enquiry', 'List Enquiry', 'enquiry/list_enquiry', '1', 2, '1', '2019-01-04 13:31:40', '2019-01-04 13:31:40'),
(423, 29, 'Sale Prospectus', 'Sale Prospectus', 'enquiry/sale_prospectus', '1', 3, '1', '2019-01-05 10:46:10', '2019-01-05 10:46:10'),
(424, 6, 'Gate Pass', 'Gate Pass', 'student/gate_pass', '0', 2, '1', '2014-08-10 08:33:08', '2018-07-07 15:30:23'),
(425, 6, 'Add Gate Pass', 'Add Gate Pass', 'student/add_gate_pass', '0', 1, '1', '2014-08-10 08:31:53', '2018-06-18 08:04:10'),
(426, 6, 'Edit Gate Pass', 'Edit Gate Pass', 'student/edit_gate_pass', '0', 1, '1', '2014-08-10 08:31:53', '2018-06-18 08:04:10'),
(427, 2, 'Mode of Enquiry', 'Mode of Enquiry', 'conf/modeeng', '1', 52, '1', '2019-01-10 09:53:33', '2019-01-10 09:53:33'),
(428, 2, 'Add Mode of Enquiry', 'Add Mode of Enquiry', 'conf/add_modeeng', '0', 53, '1', '2019-01-10 09:53:33', '2019-01-10 09:53:33'),
(429, 2, 'Edit Mode of Enquiry', 'Edit Mode of Enquiry', 'conf/edit_modeeng', '0', 54, '1', '2019-01-10 09:53:33', '2019-01-10 09:53:33'),
(430, 2, 'View Mode of Enquiry', 'View Mode of Enquiry', 'conf/view_modeeng', '0', 55, '1', '2019-01-10 10:00:57', '2019-01-10 10:00:57'),
(431, 2, 'States', 'States', 'conf/states', '1', 56, '1', '2019-01-10 10:47:48', '2019-01-10 10:47:48'),
(432, 2, 'Add States', 'Add States', 'conf/add_states', '0', 57, '1', '2019-01-10 10:47:49', '2019-01-10 10:47:49'),
(433, 2, 'Edit States', 'Edit States', 'conf/edit_states', '0', 58, '1', '2019-01-10 10:47:49', '2019-01-10 10:47:49'),
(434, 2, 'View States', 'View States', 'conf/view_states', '0', 59, '1', '2019-01-10 10:47:49', '2019-01-10 10:47:49'),
(435, 2, 'District', 'District', 'conf/district', '1', 64, '1', '2019-01-10 12:03:36', '2019-01-10 12:03:36'),
(436, 2, 'Add District', 'Add District', 'conf/add_district', '0', 65, '1', '2019-01-10 12:03:36', '2019-01-10 12:03:36'),
(437, 2, 'Edit District', 'Edit District', 'conf/edit_district', '0', 66, '1', '2019-01-10 12:03:36', '2019-01-10 12:03:36'),
(438, 2, 'View District', 'View District', 'conf/view_district', '0', 67, '1', '2019-01-10 12:03:36', '2019-01-10 12:03:36'),
(439, 6, 'Logs', 'Logs', 'student/logactions', '0', 2, '1', '2014-08-10 08:33:08', '2018-07-07 15:30:23'),
(440, 4, 'School Profile', 'School Profile', 'conf/update_school_profile', '1', 255, '1', '2019-01-30 13:05:05', '2019-01-30 13:05:05'),
(441, 31, 'Study Material', 'Study Material', 'studymaterial/listing', '1', 1, '1', '2019-02-01 10:33:41', '2019-02-01 10:33:41'),
(442, 31, 'Study Material', 'Add Study Material', 'studymaterial/gallery', '0', 12, '1', '2019-02-01 12:43:43', '2019-02-01 12:43:43'),
(443, 31, 'Edit Study Material', 'Add Study Material', 'studymaterial/edit', '0', 11, '1', '2019-02-01 12:43:43', '2019-02-01 12:43:43'),
(444, 31, 'Add Study Material', 'Add Study Material', 'studymaterial/add', '0', 10, '1', '2019-02-01 12:43:43', '2019-02-01 12:43:43'),
(445, 8, 'View Event', 'View Event', 'event/view', '0', 12, '1', '2017-04-08 10:15:40', '2017-04-08 10:15:40'),
(446, 31, 'View Study Material', 'View Study Material', 'studymaterial/view', '0', 10, '1', '2019-02-01 12:43:43', '2019-02-01 12:43:43'),
(448, 32, 'View Homework', 'View Homework', 'homework/view', '0', 5, '1', '2019-02-05 14:20:13', '2019-02-05 14:21:59'),
(449, 32, 'Add Homework', 'Add Homework', 'homework/add', '0', 4, '1', '2019-02-05 14:20:13', '2019-02-05 14:21:53'),
(450, 32, 'Edit Homework', 'Add Homework', 'homework/edit', '0', 3, '1', '2019-02-05 14:20:13', '2019-02-05 14:21:45'),
(451, 32, 'Homework', 'Add Homework', 'homework/gallery', '0', 2, '1', '2019-02-05 14:20:13', '2019-02-05 14:21:32'),
(452, 32, 'Homework', 'Homework Listing', 'homework/listing', '1', 1, '1', '2019-02-05 14:20:13', '2019-02-05 14:20:13'),
(453, 10, 'Upload Attendance', 'Upload Attendance', 'attendance/upload_attendance', '0', 28, '1', '2019-02-12 10:17:09', '2019-02-12 10:17:09'),
(454, 33, 'Download Class  Excel', 'Download Class  Excel', 'upload/class_upload', '0', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(455, 33, 'Upload Fee Heads', 'Upload Fee Heads', 'upload/fee_head', '1', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(456, 33, 'Upload Fees', 'Upload Fees', 'upload/fees', '1', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(457, 6, 'Create Sibling', 'Create Sibling', 'student/create_sibling', '1', 23, '1', '2018-12-31 12:22:14', '2018-12-31 12:22:14'),
(458, 33, 'Upload Students', 'Upload Students', 'upload/students', '1', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(459, 33, 'Upload Staff', 'Upload Staff', 'upload/staff', '1', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(460, 33, 'Upload Library', 'Upload Library', 'upload/library', '1', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(461, 33, 'Download Student Excel', 'Download Student Excel', 'upload/excel_data', '0', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(462, 33, 'Download Staff Excel', 'Download Staff Excel', 'upload/excel_staff_data', '0', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14'),
(463, 33, 'Download Library Excel', 'Download Library Excel', 'upload/excel_data_lib', '0', 1, '1', '2019-02-25 10:20:14', '2019-02-25 10:20:14');

-- --------------------------------------------------------

--
-- Table structure for table `month`
--

CREATE TABLE `month` (
  `id` int(11) NOT NULL,
  `name` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `month`
--

INSERT INTO `month` (`id`, `name`) VALUES
(1, 'APRIL'),
(2, 'MAY'),
(3, 'JUNE'),
(4, 'JULY'),
(5, 'AUGUST'),
(6, 'SEPTEMBER'),
(7, 'OCTOBER'),
(8, 'NOVEMBER'),
(9, 'DECEMBER'),
(10, 'JANUARY'),
(11, 'FEBURARY'),
(12, 'MARCH');

-- --------------------------------------------------------

--
-- Table structure for table `notice_detail`
--

CREATE TABLE `notice_detail` (
  `id` int(11) NOT NULL,
  `notice_type` int(11) NOT NULL,
  `description` text NOT NULL,
  `pdf_path` varchar(100) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `notice_type`
--

CREATE TABLE `notice_type` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `isActive` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `od`
--

CREATE TABLE `od` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `od`
--

INSERT INTO `od` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Super User', '1', '2014-06-30 21:16:49', '2014-08-03 15:18:02'),
(2, 'Manager', '1', '2014-06-30 21:17:31', '2018-06-21 15:37:33'),
(3, 'Principal', '1', '2014-07-05 10:57:03', '2015-04-23 11:37:39'),
(4, 'Account', '1', '2015-05-03 06:48:23', '2018-06-21 15:38:00'),
(5, 'Lecturer', '1', '2015-09-21 15:39:19', '2018-06-21 15:38:11'),
(6, 'Lab Assitent', '1', '2015-09-21 15:40:00', '2015-09-21 15:40:00'),
(7, 'Teacher', '1', '2015-10-12 09:20:14', '2018-10-21 15:43:37'),
(8, 'CO. Teacher', '1', '2015-10-12 09:20:45', '2018-06-21 15:39:23'),
(9, 'Cleaning', '1', '2016-01-02 14:32:11', '2016-01-02 14:32:11'),
(10, 'Gatekeeper', '1', '2016-01-02 14:32:24', '2016-01-02 14:32:24'),
(11, 'Driver', '1', '2016-01-02 15:35:28', '2016-01-02 15:35:28'),
(12, 'Admin', '1', '2016-08-21 07:30:20', '2018-06-21 15:39:46'),
(13, 'Sr. Manager', '1', '2018-05-04 11:35:00', '2018-06-21 15:39:58'),
(14, 'Accountant', '1', '2018-05-07 13:22:50', '2018-05-07 13:23:05'),
(15, 'Sr. Accountant', '1', '2018-05-07 13:32:07', '2018-07-07 15:17:38'),
(16, 'Sr. Accountant', '1', '2018-05-07 14:43:11', '2018-07-07 15:18:11'),
(17, 'OD name', '1', '2018-05-16 11:54:48', '2018-05-16 11:56:57'),
(18, 'Manager', '1', '2018-06-05 12:49:53', '2018-07-07 15:18:52'),
(19, 'Science Teacher', '1', '2018-06-20 15:54:16', '2018-06-21 15:40:09'),
(20, 'Director', '1', '2018-08-07 16:01:15', '2018-08-07 16:11:04'),
(21, 'Software testing', '1', '2018-08-14 11:37:46', '2018-08-14 11:37:46'),
(22, 'Tesing', '1', '2018-10-21 15:05:48', '2018-10-21 15:05:48'),
(23, 'Accounts', '1', '2018-10-22 13:05:29', '2018-10-22 13:05:29'),
(24, 'Jr Accountant', '1', '2018-10-26 10:00:08', '2018-10-26 10:00:08');

-- --------------------------------------------------------

--
-- Table structure for table `od_role_map`
--

CREATE TABLE `od_role_map` (
  `odId` tinyint(2) UNSIGNED DEFAULT NULL,
  `roleId` tinyint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `od_role_map`
--

INSERT INTO `od_role_map` (`odId`, `roleId`) VALUES
(1, 1),
(2, 40),
(2, 41),
(2, 42),
(4, 40),
(5, 42),
(8, 42),
(12, 39),
(13, 40),
(13, 41),
(13, 42),
(19, 42),
(15, 39),
(16, 39),
(18, 39),
(20, 2),
(20, 3),
(20, 4),
(20, 39),
(20, 40),
(20, 41),
(20, 42),
(20, 43),
(21, 2),
(21, 3),
(21, 4),
(21, 39),
(21, 40),
(21, 41),
(21, 42),
(21, 43),
(21, 44),
(21, 45),
(22, 43),
(7, 4),
(23, 2),
(24, 40);

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `firstName` varchar(50) NOT NULL,
  `middleName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL COMMENT 'M=>Male, F=>Female',
  `mobileNumber` varchar(15) DEFAULT NULL,
  `profession` varchar(50) DEFAULT NULL,
  `profilePic` varchar(20) DEFAULT NULL,
  `login_otp` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`id`, `username`, `password`, `email`, `name`, `firstName`, `middleName`, `lastName`, `gender`, `mobileNumber`, `profession`, `profilePic`, `login_otp`, `isActive`, `created`, `modified`) VALUES
(1, 'umeshjee', '833ebebaedab07f28099f5fc125a3eeb', 'umesh@test.com', 'Umesh Chandra', 'Umesh', '', 'Chandra', 'M', '9711270376', 'IT', 'demo_1.png', NULL, '1', '2018-07-12 15:04:56', '2018-07-12 15:04:56'),
(2, 'parent', '26e7e0967f55af6d2ef21972103de3da', 'rajesh@gmail.com', 'Rajesh Kumar Singh', 'Rajesh', 'kumar', 'singh', 'M', '9009090909', 'Teacher', 'demo_2.PNG', NULL, '1', '2018-07-13 10:24:46', '2018-07-13 10:24:46'),
(3, 'parent1', '26e7e0967f55af6d2ef21972103de3da', 'mk@gmail.com', 'Mk Singh', 'Mk', '', 'singh', 'M', '9090909090', 'Teacher', 'demo_3.PNG', NULL, '1', '2018-07-13 10:26:23', '2018-07-13 10:26:23'),
(4, 'mohan', '26e7e0967f55af6d2ef21972103de3da', 'hfdjsflskd', 'Mohan Thakur', 'mohan', '', 'Thakur', 'M', '$#$%#%#%$#$#%#$', 'Teacher', 'demo_4.png', NULL, '1', '2018-07-14 11:48:35', '2018-07-14 11:48:35'),
(5, 'aaditya', '26e7e0967f55af6d2ef21972103de3da', 'aaditya@gmail.com', 'Aaditya Singh', 'Aaditya', '', 'Singh', 'M', '555555555555555', 'Engineer', 'demo_5', NULL, '1', '2018-07-23 12:20:28', '2018-07-23 12:20:28'),
(6, 'avinash', '234c5335ef5023db6f43a73dcc73b92c', 'avinash@gmail', 'Avinash', 'Avinash', '', '', 'M', '895623124577', 'Doctor', 'demo_6', NULL, '1', '2018-07-23 12:24:20', '2018-07-23 12:24:20'),
(7, 'ruchika', '234c5335ef5023db6f43a73dcc73b92c', 'ruchika@gmail', 'Ruchika', 'Ruchika', '', '', 'F', '789455478966777', 'Accounant', 'demo_7', NULL, '1', '2018-07-23 12:57:21', '2018-07-23 13:12:38'),
(8, 'raja', '26e7e0967f55af6d2ef21972103de3da', 'rajaram@gmail.com', 'Rajaram Mohan Roy', 'RajaRam', 'mohan', 'Roy', 'M', '9009090909', 'Teacher', 'demo_8.PNG', NULL, '1', '2018-07-28 10:28:05', '2018-07-28 10:31:54'),
(9, 'amit', '26e7e0967f55af6d2ef21972103de3da', 'amitmehra@gmail.com', 'Amit Kumar Mehra', 'Amit', 'kumar', 'mehra', 'M', '8989898989', 'IT', 'demo_9.PNG', NULL, '1', '2018-08-10 17:44:19', '2018-08-10 17:46:50'),
(10, 'superadmin', 'e6e061838856bf47e1de730719fb2609', '', 'Sdfsd', 'sdfsd', '', '', 'M', '8888888888', 'weqaw', 'demo_10', NULL, '1', '2018-08-11 12:34:54', '2018-08-11 12:34:54'),
(11, '45643', 'e6e061838856bf47e1de730719fb2609', 'ghgfhd@c', 'Xvfgdsf', 'xvfgdsf', '', '', 'M', '4455454545', 'sda', 'demo_11', NULL, '1', '2018-08-11 12:57:41', '2018-08-11 12:57:41'),
(12, 'himesh', 'e6e061838856bf47e1de730719fb2609', '', 'Himesh Kumar', 'Himesh', '', 'Kumar', 'M', '9089589586', 'Software Testing', 'demo_12', NULL, '1', '2018-08-17 15:52:21', '2018-08-17 15:52:21'),
(13, 'umesh', '999bf152c5ad49ab0ddb27691bc7af7e', 'uchandra1@gmail.com', 'Umesh Chandra', 'Umesh', '', 'Chandra', 'M', '9711279376', 'IT', 'demo_13', NULL, '1', '2018-08-19 08:07:07', '2018-08-19 08:07:07'),
(14, 'ajeet', '26e7e0967f55af6d2ef21972103de3da', 'ajeet@gmail.com', 'Ajeet Singh', 'Ajeet', '', 'Singh', 'M', '9586965865', 'Doctor', 'demo_14', NULL, '1', '2018-08-22 10:24:59', '2018-08-22 10:24:59'),
(15, 'sujeet', '3e162a90950ee725210d8de915fedd79', 'sujeet@gmail.com', 'Sujeet Singh', 'Sujeet', '', 'Singh', 'M', '9058698685', 'Engineer', 'demo_15', NULL, '1', '2018-08-22 10:26:11', '2018-08-22 10:26:11'),
(16, 'amit001', '26e7e0967f55af6d2ef21972103de3da', 'amit01@gmail.com', 'Amit Singh', 'Amit', '', 'Singh', 'M', '9867965785', 'Doctor', 'demo_16', NULL, '1', '2018-08-22 10:27:19', '2018-08-22 11:16:04'),
(17, 'nitesh', '26e7e0967f55af6d2ef21972103de3da', 'nitesh001@gmail.com', 'Nitesh Singh', 'Nitesh', '', 'Singh', 'M', '8475878457', 'Sr.', 'demo_17', NULL, '1', '2018-08-22 10:28:08', '2018-08-22 10:28:08'),
(18, 'prakash', '26e7e0967f55af6d2ef21972103de3da', 'abc@g', 'Prakash Jha', 'Prakash', '', 'Jha', 'M', '9586958950', 'Business Man', 'demo_18', NULL, '1', '2018-08-22 11:01:01', '2018-08-22 11:24:06'),
(19, 'ghgh', '02f62b28103e61bce70de317afd9d723', 'arvind@gmail.com', 'Ghgffh', 'ghgffh', '', '', 'M', '7888888888', 'uuuuu', 'demo_19', NULL, '1', '2018-09-14 15:09:36', '2018-09-14 15:09:36'),
(20, 'ghghgh', '02f62b28103e61bce70de317afd9d723', 'arvind03@gmail.com', 'Fgdfsgdf', 'fgdfsgdf', '', '', 'M', '6786766767', 'ghj', 'demo_20', NULL, '1', '2018-09-14 15:14:31', '2018-09-14 15:14:31'),
(21, 'techparent', '8041e64c7ff78b82bcc753b01e49cdf1', 'parent@parent.com', 'Tech Parent', 'Tech', '', 'Parent', 'M', '9935627162', 'IT', 'demo_21', NULL, '1', '2018-10-25 05:48:59', '2018-10-25 05:48:59'),
(22, 'nupur0011', '26e7e0967f55af6d2ef21972103de3da', 'nupursinha009@gmail.com', 'Nupur Sinha', 'Nupur', '', 'Sinha', 'F', '8945784685', 'Sogftwate', 'demo_22', '1954', '1', '2018-11-29 10:23:24', '2018-11-29 10:23:54'),
(23, 'abhinash0011', '26e7e0967f55af6d2ef21972103de3da', 'abhinash@gmail.com', 'Abhinash Kumar', 'Abhinash', '', 'Kumar', 'M', '3254657897', 'Engineer', 'demo_23', NULL, '1', '2018-11-30 13:28:52', '2018-11-30 13:28:52'),
(24, 'abhi0099', '26e7e0967f55af6d2ef21972103de3da', 'abhi89@gmail.com', 'Abhijeet Kumar', 'Abhijeet', '', 'Kumar', 'M', '9874565454', 'Software Testing Engineer', 'demo_24', '3954', '1', '2018-11-30 14:27:19', '2018-11-30 14:52:10'),
(25, 'ramesh0011', '26e7e0967f55af6d2ef21972103de3da', 'ramesh0011@gmail.com', 'Ramesh Kumar', 'Ramesh', '', 'Kumar', 'M', '9898098989', 'Software Profession', 'demo_25', NULL, '1', '2018-12-04 09:47:14', '2018-12-04 09:47:14');

-- --------------------------------------------------------

--
-- Table structure for table `parent_student_map`
--

CREATE TABLE `parent_student_map` (
  `parentId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `parent_student_map`
--

INSERT INTO `parent_student_map` (`parentId`, `studentId`, `isActive`, `created`, `modified`) VALUES
(1, 3, '1', '2018-07-12 15:05:50', '2018-07-14 14:40:16'),
(2, 1, '1', '2018-07-13 10:25:24', '2018-07-13 10:25:24'),
(3, 2, '1', '2018-07-13 10:26:39', '2018-07-13 10:26:39'),
(3, 3, '1', '2018-07-14 13:14:47', '2018-07-14 13:14:47'),
(4, 3, '0', '2018-07-16 09:59:34', '2018-07-16 09:59:34'),
(7, 5, '0', '2018-07-23 13:27:59', '2018-07-23 13:27:59'),
(8, 8, '1', '2018-07-28 10:28:45', '2018-07-28 10:28:45'),
(9, 11, '1', '2018-08-10 17:47:06', '2018-08-10 17:47:06'),
(2, 17, '1', '2018-08-22 11:31:26', '2018-08-22 11:31:26'),
(18, 16, '1', '2018-08-22 11:32:25', '2018-08-22 11:32:25'),
(20, 13, '0', '2018-09-14 15:21:46', '2018-09-14 15:21:46'),
(21, 21, '1', '2018-10-25 06:29:39', '2018-10-25 06:29:39'),
(24, 18, '1', '2018-11-30 14:51:20', '2018-11-30 14:51:20');

-- --------------------------------------------------------

--
-- Table structure for table `payment_modes`
--

CREATE TABLE `payment_modes` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_modes`
--

INSERT INTO `payment_modes` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Cash', 1, '1', '2014-08-28 22:10:16', '2014-08-28 22:10:16'),
(2, 'Cheque', 2, '1', '2014-08-28 22:10:16', '2014-08-28 22:10:16'),
(3, 'Demand Draft', 3, '1', '2014-08-28 22:10:16', '2014-08-28 22:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `payment_status`
--

CREATE TABLE `payment_status` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_status`
--

INSERT INTO `payment_status` (`id`, `name`, `isActive`) VALUES
(0, 'Faliure', '1'),
(1, 'Success', '1'),
(2, 'Pending', '1'),
(3, 'Refund', '0'),
(4, 'Part', '0'),
(5, 'other', '0'),
(6, 'Online In Process', '0'),
(7, 'Backend initiated', '0'),
(8, 'Expire', '0');

-- --------------------------------------------------------

--
-- Table structure for table `religion_master`
--

CREATE TABLE `religion_master` (
  `id` int(11) NOT NULL,
  `religion_name` varchar(50) NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `religion_master`
--

INSERT INTO `religion_master` (`id`, `religion_name`, `is_active`, `created`, `modified`) VALUES
(1, 'Hindu', 1, '2018-12-04 17:19:22', '2018-12-04 17:19:22'),
(2, 'Jain', 1, '2018-12-05 11:25:23', '2018-12-05 11:25:23'),
(3, 'Christain', 1, '2018-12-05 11:25:23', '2018-12-05 11:25:23'),
(4, 'Sikh', 1, '2019-02-08 14:24:03', '2019-02-08 14:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `feeDiscountId` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `feeDiscountId`, `isActive`, `created`, `modified`) VALUES
(1, 'Super Admin', 0, '1', '2018-06-20 17:52:32', '2019-04-08 15:34:03'),
(2, 'Student', 0, '1', '2018-07-12 14:43:13', '2019-02-05 13:25:36'),
(3, 'Parent', 0, '1', NULL, '2018-10-31 05:56:34'),
(4, 'Faculty', 0, '1', '2018-06-21 15:23:53', '2018-10-21 15:12:12'),
(39, 'Administrator', 0, '1', '2018-06-21 15:13:31', '2018-08-13 08:56:26'),
(40, 'Accountant', 0, '1', '2018-06-21 15:14:08', '2018-11-30 09:33:46'),
(41, 'HR', 0, '1', '2018-06-21 15:18:02', '2018-06-21 15:18:02'),
(42, 'Admin', 0, '1', '2018-08-07 15:52:33', '2018-12-18 12:57:20'),
(43, 'School Admin', 0, '1', '2018-08-07 15:55:58', '2018-08-08 07:21:21'),
(44, 'Operation Manager', 0, '1', '2018-08-08 07:22:44', '2018-08-08 07:22:44'),
(45, 'System Admin', 0, '1', '2018-08-14 11:33:10', '2018-10-21 14:52:26'),
(46, 'Selenium', 0, '1', '2018-09-18 15:14:41', '2018-09-18 15:14:41'),
(73, 'Accounts Manager', 0, '1', '2018-10-22 12:23:58', '2018-10-22 12:23:58'),
(74, 'Driver', 0, '1', '2018-10-26 09:59:37', '2018-10-26 09:59:37'),
(75, '@@@@', 0, '1', '2018-11-26 10:07:10', '2018-11-26 10:07:10'),
(76, 'hgjh', 0, '1', '2018-11-28 16:52:57', '2018-11-28 16:52:57');

-- --------------------------------------------------------

--
-- Table structure for table `role_action_map`
--

CREATE TABLE `role_action_map` (
  `roleId` tinyint(2) UNSIGNED DEFAULT NULL,
  `moduleActionId` smallint(5) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `role_action_map`
--

INSERT INTO `role_action_map` (`roleId`, `moduleActionId`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(1, 32),
(1, 37),
(1, 38),
(1, 39),
(1, 40),
(1, 41),
(1, 42),
(1, 43),
(1, 44),
(1, 45),
(1, 46),
(1, 47),
(1, 48),
(1, 49),
(1, 50),
(1, 51),
(1, 52),
(1, 53),
(1, 54),
(1, 55),
(1, 56),
(1, 57),
(1, 58),
(1, 59),
(1, 60),
(1, 61),
(1, 62),
(1, 63),
(1, 64),
(1, 65),
(1, 66),
(1, 67),
(1, 68),
(1, 69),
(1, 70),
(1, 71),
(1, 72),
(1, 73),
(1, 74),
(1, 75),
(1, 76),
(1, 77),
(1, 78),
(1, 79),
(1, 80),
(1, 81),
(1, 82),
(1, 83),
(1, 84),
(1, 85),
(1, 86),
(1, 87),
(1, 88),
(1, 89),
(1, 90),
(1, 91),
(1, 92),
(1, 93),
(1, 94),
(1, 95),
(1, 96),
(1, 97),
(1, 98),
(1, 99),
(1, 100),
(1, 101),
(1, 102),
(1, 103),
(1, 104),
(1, 105),
(1, 106),
(1, 107),
(1, 108),
(1, 109),
(1, 110),
(1, 111),
(1, 112),
(1, 113),
(1, 114),
(1, 115),
(1, 116),
(1, 117),
(1, 118),
(1, 119),
(1, 120),
(1, 121),
(1, 122),
(1, 123),
(1, 124),
(1, 125),
(1, 126),
(1, 127),
(1, 128),
(1, 129),
(1, 130),
(1, 131),
(1, 132),
(1, 133),
(1, 134),
(1, 135),
(1, 136),
(1, 137),
(1, 138),
(1, 139),
(1, 140),
(1, 141),
(1, 142),
(1, 143),
(1, 144),
(1, 145),
(1, 146),
(1, 147),
(1, 148),
(1, 149),
(1, 153),
(1, 158),
(1, 160),
(1, 161),
(1, 163),
(1, 164),
(1, 165),
(1, 180),
(1, 181),
(1, 183),
(1, 184),
(1, 185),
(1, 186),
(1, 187),
(1, 188),
(1, 198),
(1, 199),
(1, 200),
(1, 201),
(1, 202),
(1, 203),
(1, 204),
(1, 205),
(1, 206),
(1, 207),
(1, 208),
(1, 209),
(1, 210),
(1, 211),
(1, 212),
(1, 213),
(1, 214),
(1, 215),
(1, 216),
(1, 217),
(1, 218),
(1, 219),
(1, 220),
(1, 221),
(1, 222),
(1, 223),
(1, 224),
(1, 225),
(1, 226),
(1, 227),
(1, 228),
(1, 229),
(1, 230),
(1, 231),
(1, 232),
(1, 233),
(1, 247),
(1, 248),
(1, 249),
(1, 250),
(1, 251),
(1, 252),
(1, 269),
(1, 270),
(1, 271),
(1, 272),
(1, 273),
(1, 274),
(1, 275),
(1, 276),
(1, 277),
(1, 278),
(1, 279),
(1, 280),
(1, 281),
(1, 282),
(1, 284),
(1, 285),
(1, 286),
(1, 287),
(1, 288),
(1, 289),
(1, 290),
(1, 291),
(1, 292),
(1, 293),
(1, 294),
(1, 295),
(1, 296),
(1, 297),
(1, 298),
(1, 299),
(1, 300),
(1, 307),
(1, 308),
(1, 309),
(1, 312),
(1, 313),
(1, 314),
(1, 318),
(1, 319),
(1, 320),
(1, 321),
(1, 322),
(1, 323),
(1, 324),
(1, 325),
(1, 326),
(1, 327),
(1, 328),
(1, 329),
(1, 330),
(1, 331),
(1, 334),
(1, 335),
(1, 336),
(1, 338),
(1, 339),
(1, 340),
(1, 341),
(1, 342),
(1, 343),
(1, 344),
(1, 345),
(1, 346),
(1, 347),
(1, 348),
(1, 349),
(1, 350),
(1, 351),
(1, 352),
(1, 353),
(1, 354),
(1, 357),
(1, 358),
(1, 359),
(1, 360),
(1, 361),
(1, 362),
(1, 363),
(1, 364),
(1, 365),
(1, 366),
(1, 367),
(1, 368),
(1, 369),
(1, 370),
(1, 371),
(1, 372),
(1, 373),
(1, 374),
(1, 375),
(1, 376),
(1, 377),
(1, 378),
(1, 379),
(1, 380),
(1, 381),
(1, 382),
(1, 383),
(1, 384),
(1, 385),
(1, 387),
(1, 388),
(1, 389),
(1, 390),
(1, 391),
(1, 392),
(1, 393),
(1, 394),
(1, 395),
(1, 396),
(1, 397),
(1, 398),
(1, 399),
(1, 400),
(1, 401),
(1, 402),
(1, 403),
(1, 404),
(1, 406),
(1, 407),
(1, 408),
(1, 409),
(1, 410),
(1, 411),
(1, 412),
(1, 413),
(1, 414),
(1, 415),
(1, 416),
(1, 417),
(1, 418),
(1, 419),
(1, 420),
(1, 421),
(1, 422),
(1, 423),
(1, 424),
(1, 425),
(1, 426),
(1, 427),
(1, 428),
(1, 429),
(1, 430),
(1, 431),
(1, 432),
(1, 433),
(1, 434),
(1, 435),
(1, 436),
(1, 437),
(1, 438),
(1, 439),
(1, 440),
(1, 441),
(1, 442),
(1, 443),
(1, 444),
(1, 445),
(1, 446),
(1, 448),
(1, 449),
(1, 450),
(1, 451),
(1, 452),
(1, 453),
(1, 454),
(1, 455),
(1, 456),
(1, 457),
(1, 458),
(1, 459),
(1, 460),
(1, 461),
(1, 462),
(1, 463),
(2, 125),
(2, 126),
(2, 150),
(2, 151),
(2, 152),
(2, 153),
(2, 154),
(2, 159),
(2, 160),
(2, 328),
(2, 373),
(2, 376),
(2, 397),
(2, 407),
(2, 441),
(2, 442),
(2, 445),
(2, 446),
(3, 50),
(3, 166),
(3, 172),
(3, 173),
(3, 174),
(3, 175),
(3, 176),
(3, 177),
(3, 178),
(3, 179),
(3, 180),
(3, 181),
(3, 182),
(3, 183),
(3, 373),
(3, 374),
(3, 375),
(3, 376),
(3, 397),
(4, 49),
(4, 50),
(4, 51),
(4, 52),
(4, 53),
(4, 54),
(4, 55),
(4, 67),
(4, 68),
(4, 69),
(4, 70),
(4, 92),
(4, 97),
(4, 98),
(4, 99),
(4, 100),
(4, 101),
(4, 102),
(4, 103),
(4, 104),
(4, 105),
(4, 106),
(4, 125),
(4, 126),
(4, 127),
(4, 129),
(4, 130),
(4, 131),
(4, 132),
(4, 135),
(4, 136),
(4, 137),
(4, 144),
(4, 145),
(4, 146),
(4, 147),
(4, 148),
(4, 149),
(4, 151),
(4, 157),
(4, 158),
(4, 159),
(4, 160),
(4, 161),
(4, 162),
(4, 163),
(4, 164),
(4, 165),
(4, 183),
(4, 184),
(4, 185),
(4, 230),
(4, 231),
(4, 232),
(4, 258),
(4, 260),
(4, 276),
(4, 278),
(4, 279),
(4, 280),
(4, 281),
(4, 298),
(4, 299),
(4, 300),
(4, 301),
(4, 302),
(4, 303),
(4, 304),
(4, 305),
(4, 306),
(4, 307),
(4, 308),
(4, 309),
(4, 312),
(4, 313),
(4, 314),
(4, 315),
(4, 316),
(4, 317),
(4, 324),
(4, 325),
(4, 326),
(4, 327),
(4, 334),
(4, 335),
(4, 336),
(4, 338),
(4, 340),
(4, 341),
(4, 342),
(4, 343),
(4, 344),
(4, 345),
(4, 346),
(4, 347),
(4, 348),
(4, 349),
(4, 350),
(4, 351),
(4, 352),
(4, 353),
(4, 354),
(4, 357),
(4, 358),
(4, 359),
(4, 360),
(4, 361),
(4, 362),
(4, 363),
(4, 364),
(4, 365),
(4, 366),
(4, 367),
(4, 368),
(4, 369),
(4, 370),
(4, 371),
(4, 372),
(4, 373),
(4, 374),
(4, 375),
(4, 376),
(4, 377),
(4, 378),
(4, 379),
(4, 380),
(4, 381),
(4, 382),
(4, 383),
(4, 384),
(4, 385),
(4, 387),
(4, 388),
(4, 389),
(4, 390),
(4, 392),
(4, 393),
(4, 394),
(4, 395),
(4, 396),
(29, 356),
(39, 1),
(39, 2),
(39, 3),
(39, 4),
(39, 5),
(39, 6),
(39, 7),
(39, 8),
(39, 9),
(39, 10),
(39, 11),
(39, 12),
(39, 13),
(39, 14),
(39, 15),
(39, 16),
(39, 17),
(39, 18),
(39, 19),
(39, 20),
(39, 21),
(39, 22),
(39, 23),
(39, 24),
(39, 25),
(39, 26),
(39, 27),
(39, 28),
(39, 29),
(39, 30),
(39, 31),
(39, 32),
(39, 33),
(39, 34),
(39, 35),
(39, 36),
(39, 37),
(39, 38),
(39, 39),
(39, 40),
(39, 41),
(39, 42),
(39, 43),
(39, 44),
(39, 45),
(39, 46),
(39, 47),
(39, 48),
(39, 49),
(39, 50),
(39, 51),
(39, 52),
(39, 53),
(39, 54),
(39, 55),
(39, 56),
(39, 57),
(39, 58),
(39, 59),
(39, 60),
(39, 61),
(39, 62),
(39, 63),
(39, 64),
(39, 65),
(39, 66),
(39, 67),
(39, 68),
(39, 69),
(39, 70),
(39, 71),
(39, 72),
(39, 73),
(39, 74),
(39, 75),
(39, 76),
(39, 77),
(39, 78),
(39, 79),
(39, 80),
(39, 81),
(39, 82),
(39, 83),
(39, 84),
(39, 85),
(39, 86),
(39, 87),
(39, 88),
(39, 89),
(39, 90),
(39, 91),
(39, 92),
(39, 93),
(39, 94),
(39, 95),
(39, 96),
(39, 97),
(39, 98),
(39, 99),
(39, 100),
(39, 101),
(39, 102),
(39, 103),
(39, 104),
(39, 105),
(39, 106),
(39, 107),
(39, 108),
(39, 109),
(39, 110),
(39, 111),
(39, 112),
(39, 113),
(39, 114),
(39, 115),
(39, 116),
(39, 117),
(39, 118),
(39, 119),
(39, 120),
(39, 121),
(39, 122),
(39, 123),
(39, 124),
(39, 125),
(39, 126),
(39, 127),
(39, 128),
(39, 129),
(39, 130),
(39, 131),
(39, 132),
(39, 133),
(39, 134),
(39, 135),
(39, 136),
(39, 137),
(39, 138),
(39, 139),
(39, 140),
(39, 141),
(39, 142),
(39, 143),
(39, 144),
(39, 145),
(39, 146),
(39, 147),
(39, 148),
(39, 149),
(39, 150),
(39, 151),
(39, 152),
(39, 153),
(39, 155),
(39, 156),
(39, 157),
(39, 158),
(39, 159),
(39, 160),
(39, 161),
(39, 162),
(39, 163),
(39, 164),
(39, 165),
(39, 166),
(39, 167),
(39, 168),
(39, 169),
(39, 170),
(39, 171),
(39, 172),
(39, 173),
(39, 174),
(39, 175),
(39, 176),
(39, 177),
(39, 178),
(39, 179),
(39, 180),
(39, 182),
(39, 183),
(39, 184),
(39, 185),
(39, 186),
(39, 187),
(39, 188),
(39, 189),
(39, 190),
(39, 191),
(39, 192),
(39, 193),
(39, 194),
(39, 195),
(39, 196),
(39, 197),
(39, 198),
(39, 199),
(39, 200),
(39, 201),
(39, 202),
(39, 203),
(39, 204),
(39, 205),
(39, 206),
(39, 207),
(39, 208),
(39, 209),
(39, 210),
(39, 211),
(39, 212),
(39, 213),
(39, 214),
(39, 215),
(39, 216),
(39, 217),
(39, 218),
(39, 219),
(39, 220),
(39, 221),
(39, 222),
(39, 223),
(39, 224),
(39, 225),
(39, 226),
(39, 227),
(39, 228),
(39, 229),
(39, 230),
(39, 231),
(39, 232),
(39, 233),
(39, 234),
(39, 235),
(39, 236),
(39, 237),
(39, 238),
(39, 239),
(39, 240),
(39, 241),
(39, 242),
(39, 243),
(39, 244),
(39, 245),
(39, 246),
(39, 247),
(39, 248),
(39, 249),
(39, 250),
(39, 251),
(39, 252),
(39, 253),
(39, 254),
(39, 255),
(39, 256),
(39, 257),
(39, 258),
(39, 259),
(39, 260),
(39, 261),
(39, 262),
(39, 263),
(39, 264),
(39, 265),
(39, 266),
(39, 267),
(39, 268),
(39, 269),
(39, 270),
(39, 271),
(39, 272),
(39, 273),
(39, 274),
(39, 275),
(39, 276),
(39, 277),
(39, 278),
(39, 279),
(39, 280),
(39, 281),
(39, 282),
(39, 284),
(39, 285),
(39, 286),
(39, 287),
(39, 288),
(39, 289),
(39, 290),
(39, 291),
(39, 292),
(39, 293),
(39, 294),
(39, 295),
(39, 296),
(39, 297),
(39, 298),
(39, 299),
(39, 300),
(39, 301),
(39, 302),
(39, 303),
(39, 304),
(39, 305),
(39, 306),
(39, 307),
(39, 308),
(39, 309),
(39, 310),
(39, 311),
(39, 312),
(39, 313),
(39, 314),
(39, 315),
(39, 316),
(39, 317),
(39, 318),
(39, 319),
(39, 320),
(39, 321),
(39, 322),
(39, 323),
(39, 324),
(39, 325),
(39, 326),
(39, 327),
(39, 328),
(39, 329),
(39, 330),
(39, 331),
(39, 332),
(39, 333),
(39, 334),
(39, 335),
(39, 336),
(39, 337),
(39, 338),
(39, 339),
(39, 340),
(39, 341),
(39, 342),
(39, 343),
(39, 344),
(39, 345),
(39, 346),
(39, 347),
(39, 348),
(39, 349),
(39, 350),
(39, 351),
(39, 387),
(39, 388),
(39, 389),
(39, 390),
(40, 1),
(40, 2),
(40, 3),
(40, 4),
(40, 5),
(40, 6),
(40, 7),
(40, 8),
(40, 33),
(40, 34),
(40, 35),
(40, 36),
(40, 37),
(40, 38),
(40, 39),
(40, 40),
(40, 41),
(40, 42),
(40, 43),
(40, 44),
(40, 51),
(40, 52),
(40, 53),
(40, 54),
(40, 55),
(40, 67),
(40, 68),
(40, 69),
(40, 70),
(40, 71),
(40, 72),
(40, 73),
(40, 74),
(40, 75),
(40, 76),
(40, 77),
(40, 78),
(40, 79),
(40, 92),
(40, 93),
(40, 107),
(40, 109),
(40, 112),
(40, 117),
(40, 118),
(40, 121),
(40, 122),
(40, 125),
(40, 126),
(40, 127),
(40, 128),
(40, 135),
(40, 139),
(40, 140),
(40, 141),
(40, 142),
(40, 143),
(40, 153),
(40, 182),
(40, 184),
(40, 186),
(40, 187),
(40, 188),
(40, 189),
(40, 190),
(40, 191),
(40, 192),
(40, 193),
(40, 194),
(40, 195),
(40, 196),
(40, 197),
(40, 213),
(40, 217),
(40, 226),
(40, 227),
(40, 228),
(40, 230),
(40, 231),
(40, 232),
(40, 234),
(40, 235),
(40, 236),
(40, 237),
(40, 238),
(40, 239),
(40, 240),
(40, 241),
(40, 242),
(40, 243),
(40, 244),
(40, 245),
(40, 246),
(40, 248),
(40, 253),
(40, 254),
(40, 257),
(40, 258),
(40, 259),
(40, 260),
(40, 261),
(40, 262),
(40, 263),
(40, 264),
(40, 265),
(40, 266),
(40, 267),
(40, 268),
(40, 272),
(40, 273),
(40, 275),
(40, 296),
(40, 297),
(40, 298),
(40, 299),
(40, 300),
(40, 301),
(40, 302),
(40, 303),
(40, 304),
(40, 305),
(40, 306),
(40, 307),
(40, 308),
(40, 309),
(40, 310),
(40, 312),
(40, 313),
(40, 314),
(40, 315),
(40, 316),
(40, 317),
(40, 328),
(40, 329),
(40, 330),
(40, 331),
(41, 1),
(41, 2),
(41, 3),
(41, 4),
(41, 5),
(41, 6),
(41, 7),
(41, 8),
(41, 33),
(41, 34),
(41, 35),
(41, 36),
(41, 37),
(41, 38),
(41, 39),
(41, 40),
(41, 41),
(41, 42),
(41, 43),
(41, 44),
(41, 51),
(41, 52),
(41, 53),
(41, 54),
(41, 55),
(41, 67),
(41, 68),
(41, 69),
(41, 70),
(41, 71),
(41, 80),
(41, 81),
(41, 82),
(41, 83),
(41, 84),
(41, 85),
(41, 86),
(41, 87),
(41, 88),
(41, 92),
(41, 93),
(41, 94),
(41, 95),
(41, 96),
(41, 97),
(41, 98),
(41, 99),
(41, 100),
(41, 101),
(41, 102),
(41, 103),
(41, 104),
(41, 105),
(41, 106),
(41, 107),
(41, 108),
(41, 109),
(41, 110),
(41, 111),
(41, 112),
(41, 113),
(41, 114),
(41, 115),
(41, 116),
(41, 117),
(41, 118),
(41, 119),
(41, 120),
(41, 121),
(41, 122),
(41, 123),
(41, 124),
(41, 125),
(41, 126),
(41, 127),
(41, 128),
(41, 129),
(41, 130),
(41, 131),
(41, 132),
(41, 133),
(41, 134),
(41, 135),
(41, 136),
(41, 137),
(41, 138),
(41, 139),
(41, 140),
(41, 141),
(41, 142),
(41, 143),
(41, 144),
(41, 145),
(41, 146),
(41, 147),
(41, 148),
(41, 149),
(41, 150),
(41, 151),
(41, 152),
(41, 155),
(41, 156),
(41, 157),
(41, 158),
(41, 159),
(41, 160),
(41, 161),
(41, 162),
(41, 163),
(41, 164),
(41, 165),
(41, 182),
(41, 183),
(41, 184),
(41, 185),
(41, 186),
(41, 187),
(41, 188),
(41, 213),
(41, 227),
(41, 228),
(41, 230),
(41, 231),
(41, 232),
(41, 248),
(41, 253),
(41, 254),
(41, 258),
(41, 260),
(41, 269),
(41, 270),
(41, 271),
(41, 272),
(41, 273),
(41, 274),
(41, 275),
(41, 276),
(41, 277),
(41, 282),
(41, 284),
(41, 285),
(41, 286),
(41, 287),
(41, 288),
(41, 289),
(41, 290),
(41, 291),
(41, 292),
(41, 293),
(41, 294),
(41, 295),
(41, 296),
(41, 297),
(41, 310),
(41, 318),
(41, 319),
(41, 320),
(41, 321),
(41, 322),
(41, 323),
(41, 324),
(41, 325),
(41, 326),
(41, 327),
(41, 332),
(41, 333),
(41, 334),
(41, 335),
(41, 336),
(41, 337),
(41, 338),
(41, 339),
(41, 340),
(41, 341),
(41, 342),
(42, 80),
(42, 81),
(42, 82),
(42, 83),
(42, 84),
(42, 85),
(42, 86),
(42, 87),
(42, 88),
(42, 97),
(42, 98),
(42, 99),
(42, 100),
(42, 101),
(42, 102),
(42, 103),
(42, 104),
(42, 105),
(42, 106),
(42, 129),
(42, 130),
(42, 131),
(42, 132),
(42, 133),
(42, 134),
(42, 136),
(42, 137),
(42, 138),
(42, 151),
(42, 152),
(42, 153),
(42, 155),
(42, 156),
(42, 161),
(42, 162),
(42, 180),
(42, 183),
(42, 277),
(42, 282),
(42, 284),
(42, 285),
(42, 286),
(42, 287),
(42, 288),
(42, 289),
(42, 290),
(42, 291),
(42, 292),
(42, 293),
(42, 294),
(42, 295),
(42, 318),
(42, 319),
(42, 320),
(42, 321),
(42, 322),
(42, 323),
(42, 324),
(42, 325),
(42, 326),
(42, 327),
(42, 332),
(42, 333),
(42, 334),
(42, 335),
(42, 336),
(42, 337),
(42, 338),
(42, 340),
(42, 341),
(42, 342),
(42, 397),
(43, 150),
(43, 152),
(43, 153),
(43, 180),
(44, 180),
(45, 1),
(45, 2),
(45, 3),
(45, 4),
(45, 5),
(45, 6),
(45, 7),
(45, 8),
(45, 9),
(45, 10),
(45, 11),
(45, 12),
(45, 13),
(45, 14),
(45, 15),
(45, 16),
(45, 17),
(45, 18),
(45, 19),
(45, 20),
(45, 21),
(45, 22),
(45, 23),
(45, 24),
(45, 25),
(45, 26),
(45, 27),
(45, 28),
(45, 29),
(45, 30),
(45, 31),
(45, 32),
(45, 33),
(45, 34),
(45, 35),
(45, 36),
(45, 37),
(45, 38),
(45, 39),
(45, 40),
(45, 41),
(45, 42),
(45, 43),
(45, 44),
(45, 45),
(45, 46),
(45, 47),
(45, 48),
(45, 49),
(45, 50),
(45, 51),
(45, 52),
(45, 53),
(45, 54),
(45, 55),
(45, 56),
(45, 57),
(45, 58),
(45, 59),
(45, 60),
(45, 61),
(45, 62),
(45, 63),
(45, 64),
(45, 65),
(45, 66),
(45, 67),
(45, 68),
(45, 69),
(45, 70),
(45, 71),
(45, 72),
(45, 73),
(45, 74),
(45, 75),
(45, 76),
(45, 77),
(45, 78),
(45, 79),
(45, 80),
(45, 81),
(45, 82),
(45, 83),
(45, 84),
(45, 85),
(45, 86),
(45, 87),
(45, 88),
(45, 89),
(45, 90),
(45, 91),
(45, 92),
(45, 93),
(45, 94),
(45, 95),
(45, 96),
(45, 97),
(45, 98),
(45, 99),
(45, 100),
(45, 101),
(45, 102),
(45, 103),
(45, 104),
(45, 105),
(45, 106),
(45, 107),
(45, 108),
(45, 109),
(45, 110),
(45, 111),
(45, 112),
(45, 113),
(45, 114),
(45, 115),
(45, 116),
(45, 117),
(45, 118),
(45, 119),
(45, 120),
(45, 121),
(45, 122),
(45, 123),
(45, 124),
(45, 125),
(45, 126),
(45, 127),
(45, 128),
(45, 129),
(45, 130),
(45, 131),
(45, 132),
(45, 133),
(45, 134),
(45, 135),
(45, 136),
(45, 137),
(45, 138),
(45, 139),
(45, 140),
(45, 141),
(45, 142),
(45, 143),
(45, 144),
(45, 145),
(45, 146),
(45, 147),
(45, 148),
(45, 149),
(45, 150),
(45, 151),
(45, 152),
(45, 153),
(45, 154),
(45, 155),
(45, 156),
(45, 157),
(45, 158),
(45, 159),
(45, 160),
(45, 161),
(45, 162),
(45, 163),
(45, 164),
(45, 165),
(45, 166),
(45, 167),
(45, 168),
(45, 169),
(45, 170),
(45, 171),
(45, 172),
(45, 173),
(45, 174),
(45, 175),
(45, 176),
(45, 177),
(45, 178),
(45, 179),
(45, 180),
(45, 181),
(45, 182),
(45, 183),
(45, 184),
(45, 185),
(45, 186),
(45, 187),
(45, 188),
(45, 189),
(45, 190),
(45, 191),
(45, 192),
(45, 193),
(45, 194),
(45, 195),
(45, 196),
(45, 197),
(45, 198),
(45, 199),
(45, 200),
(45, 201),
(45, 202),
(45, 203),
(45, 204),
(45, 205),
(45, 206),
(45, 207),
(45, 208),
(45, 209),
(45, 210),
(45, 211),
(45, 212),
(45, 213),
(45, 214),
(45, 215),
(45, 216),
(45, 217),
(45, 218),
(45, 219),
(45, 220),
(45, 221),
(45, 222),
(45, 223),
(45, 224),
(45, 225),
(45, 226),
(45, 227),
(45, 228),
(45, 229),
(45, 230),
(45, 231),
(45, 232),
(45, 233),
(45, 234),
(45, 235),
(45, 236),
(45, 237),
(45, 238),
(45, 239),
(45, 240),
(45, 241),
(45, 242),
(45, 243),
(45, 244),
(45, 245),
(45, 246),
(45, 247),
(45, 248),
(45, 249),
(45, 250),
(45, 251),
(45, 252),
(45, 253),
(45, 254),
(45, 255),
(45, 256),
(45, 257),
(45, 258),
(45, 259),
(45, 260),
(45, 261),
(45, 262),
(45, 263),
(45, 264),
(45, 265),
(45, 266),
(45, 267),
(45, 268),
(45, 269),
(45, 270),
(45, 271),
(45, 272),
(45, 273),
(45, 274),
(45, 275),
(45, 276),
(45, 277),
(45, 278),
(45, 279),
(45, 280),
(45, 281),
(45, 282),
(45, 283),
(45, 284),
(45, 285),
(45, 286),
(45, 287),
(45, 288),
(45, 289),
(45, 290),
(45, 291),
(45, 292),
(45, 293),
(45, 294),
(45, 295),
(45, 296),
(45, 297),
(45, 298),
(45, 299),
(45, 300),
(45, 301),
(45, 302),
(45, 303),
(45, 304),
(45, 305),
(45, 306),
(45, 307),
(45, 308),
(45, 309),
(45, 310),
(45, 311),
(45, 312),
(45, 313),
(45, 314),
(45, 315),
(45, 316),
(45, 317),
(45, 318),
(45, 319),
(45, 320),
(45, 321),
(45, 322),
(45, 323),
(45, 324),
(45, 325),
(45, 326),
(45, 327),
(45, 328),
(45, 329),
(45, 330),
(45, 331),
(45, 332),
(45, 333),
(45, 334),
(45, 335),
(45, 336),
(45, 337),
(45, 338),
(45, 339),
(45, 340),
(45, 341),
(45, 342),
(45, 343),
(45, 344),
(45, 345),
(45, 346),
(45, 347),
(45, 348),
(45, 349),
(45, 350),
(45, 351),
(45, 352),
(45, 353),
(45, 354),
(45, 357),
(45, 358),
(45, 359),
(45, 360),
(45, 361),
(45, 362),
(45, 363),
(45, 364),
(45, 365),
(45, 366),
(45, 367),
(45, 368),
(45, 369),
(45, 370),
(45, 371),
(45, 372),
(45, 373),
(45, 374),
(45, 375),
(45, 376),
(45, 377),
(45, 378),
(45, 379),
(45, 380),
(45, 381),
(45, 382),
(45, 383),
(45, 384),
(45, 385),
(45, 386),
(45, 387),
(45, 388),
(45, 389),
(45, 390),
(46, 1),
(46, 2),
(46, 3),
(46, 4),
(46, 5),
(46, 6),
(46, 7),
(46, 8),
(46, 9),
(46, 10),
(46, 11),
(46, 12),
(46, 13),
(46, 14),
(46, 15),
(46, 16),
(46, 17),
(46, 18),
(46, 19),
(46, 20),
(46, 21),
(46, 22),
(46, 23),
(46, 24),
(46, 25),
(46, 26),
(46, 27),
(46, 28),
(46, 29),
(46, 30),
(46, 31),
(46, 32),
(46, 33),
(46, 34),
(46, 35),
(46, 36),
(46, 37),
(46, 38),
(46, 39),
(46, 40),
(46, 41),
(46, 42),
(46, 43),
(46, 44),
(46, 45),
(46, 46),
(46, 47),
(46, 48),
(46, 51),
(46, 56),
(46, 57),
(46, 58),
(46, 59),
(46, 60),
(46, 61),
(46, 62),
(46, 63),
(46, 64),
(46, 65),
(46, 66),
(46, 71),
(46, 89),
(46, 90),
(46, 91),
(46, 93),
(46, 128),
(46, 139),
(46, 140),
(46, 141),
(46, 142),
(46, 143),
(46, 150),
(46, 153),
(46, 180),
(46, 182),
(46, 186),
(46, 187),
(46, 188),
(46, 213),
(46, 227),
(46, 228),
(46, 248),
(46, 253),
(46, 254),
(46, 275),
(46, 310),
(47, 1),
(47, 2),
(47, 3),
(47, 4),
(47, 5),
(47, 6),
(47, 7),
(47, 8),
(47, 9),
(47, 10),
(47, 11),
(47, 12),
(47, 13),
(47, 14),
(47, 15),
(47, 16),
(47, 17),
(47, 18),
(47, 19),
(47, 20),
(47, 21),
(47, 22),
(47, 23),
(47, 24),
(47, 25),
(47, 26),
(47, 27),
(47, 28),
(47, 29),
(47, 30),
(47, 31),
(47, 32),
(47, 33),
(47, 34),
(47, 35),
(47, 36),
(47, 37),
(47, 38),
(47, 39),
(47, 40),
(47, 41),
(47, 42),
(47, 43),
(47, 44),
(47, 45),
(47, 46),
(47, 47),
(47, 48),
(47, 51),
(47, 56),
(47, 57),
(47, 58),
(47, 59),
(47, 60),
(47, 61),
(47, 62),
(47, 63),
(47, 64),
(47, 65),
(47, 66),
(47, 71),
(47, 89),
(47, 90),
(47, 91),
(47, 93),
(47, 128),
(47, 139),
(47, 140),
(47, 141),
(47, 142),
(47, 143),
(47, 150),
(47, 153),
(47, 180),
(47, 182),
(47, 186),
(47, 187),
(47, 188),
(47, 213),
(47, 227),
(47, 228),
(47, 248),
(47, 253),
(47, 254),
(47, 275),
(47, 310),
(48, 1),
(48, 2),
(48, 3),
(48, 4),
(48, 5),
(48, 6),
(48, 7),
(48, 8),
(48, 9),
(48, 10),
(48, 11),
(48, 12),
(48, 13),
(48, 14),
(48, 15),
(48, 16),
(48, 17),
(48, 18),
(48, 19),
(48, 20),
(48, 21),
(48, 22),
(48, 23),
(48, 24),
(48, 25),
(48, 26),
(48, 27),
(48, 28),
(48, 29),
(48, 30),
(48, 31),
(48, 32),
(48, 33),
(48, 34),
(48, 35),
(48, 36),
(48, 37),
(48, 38),
(48, 39),
(48, 40),
(48, 41),
(48, 42),
(48, 43),
(48, 44),
(48, 45),
(48, 46),
(48, 47),
(48, 48),
(48, 51),
(48, 56),
(48, 57),
(48, 58),
(48, 59),
(48, 60),
(48, 61),
(48, 62),
(48, 63),
(48, 64),
(48, 65),
(48, 66),
(48, 71),
(48, 89),
(48, 90),
(48, 91),
(48, 93),
(48, 128),
(48, 139),
(48, 140),
(48, 141),
(48, 142),
(48, 143),
(48, 150),
(48, 153),
(48, 180),
(48, 182),
(48, 186),
(48, 187),
(48, 188),
(48, 213),
(48, 227),
(48, 228),
(48, 248),
(48, 253),
(48, 254),
(48, 275),
(48, 310),
(49, 1),
(49, 2),
(49, 3),
(49, 4),
(49, 5),
(49, 6),
(49, 7),
(49, 8),
(49, 9),
(49, 10),
(49, 11),
(49, 12),
(49, 13),
(49, 14),
(49, 15),
(49, 16),
(49, 17),
(49, 18),
(49, 19),
(49, 20),
(49, 21),
(49, 22),
(49, 23),
(49, 24),
(49, 25),
(49, 26),
(49, 27),
(49, 28),
(49, 29),
(49, 30),
(49, 31),
(49, 32),
(49, 33),
(49, 34),
(49, 35),
(49, 36),
(49, 37),
(49, 38),
(49, 39),
(49, 40),
(49, 41),
(49, 42),
(49, 43),
(49, 44),
(49, 45),
(49, 46),
(49, 47),
(49, 48),
(49, 51),
(49, 56),
(49, 57),
(49, 58),
(49, 59),
(49, 60),
(49, 61),
(49, 62),
(49, 63),
(49, 64),
(49, 65),
(49, 66),
(49, 71),
(49, 89),
(49, 90),
(49, 91),
(49, 93),
(49, 128),
(49, 139),
(49, 140),
(49, 141),
(49, 142),
(49, 143),
(49, 150),
(49, 153),
(49, 180),
(49, 182),
(49, 186),
(49, 187),
(49, 188),
(49, 213),
(49, 227),
(49, 228),
(49, 248),
(49, 253),
(49, 254),
(49, 275),
(49, 310),
(50, 1),
(50, 2),
(50, 3),
(50, 4),
(50, 5),
(50, 6),
(50, 7),
(50, 8),
(50, 9),
(50, 10),
(50, 11),
(50, 12),
(50, 13),
(50, 14),
(50, 15),
(50, 16),
(50, 17),
(50, 18),
(50, 19),
(50, 20),
(50, 21),
(50, 22),
(50, 23),
(50, 24),
(50, 25),
(50, 26),
(50, 27),
(50, 28),
(50, 29),
(50, 30),
(50, 31),
(50, 32),
(50, 33),
(50, 34),
(50, 35),
(50, 36),
(50, 37),
(50, 38),
(50, 39),
(50, 40),
(50, 41),
(50, 42),
(50, 43),
(50, 44),
(50, 45),
(50, 46),
(50, 47),
(50, 48),
(50, 51),
(50, 56),
(50, 57),
(50, 58),
(50, 59),
(50, 60),
(50, 61),
(50, 62),
(50, 63),
(50, 64),
(50, 65),
(50, 66),
(50, 71),
(50, 89),
(50, 90),
(50, 91),
(50, 93),
(50, 128),
(50, 139),
(50, 140),
(50, 141),
(50, 142),
(50, 143),
(50, 150),
(50, 153),
(50, 180),
(50, 182),
(50, 186),
(50, 187),
(50, 188),
(50, 213),
(50, 227),
(50, 228),
(50, 248),
(50, 253),
(50, 254),
(50, 275),
(50, 310),
(51, 1),
(51, 2),
(51, 3),
(51, 4),
(51, 5),
(51, 6),
(51, 7),
(51, 8),
(51, 9),
(51, 10),
(51, 11),
(51, 12),
(51, 13),
(51, 14),
(51, 15),
(51, 16),
(51, 17),
(51, 18),
(51, 19),
(51, 20),
(51, 21),
(51, 22),
(51, 23),
(51, 24),
(51, 25),
(51, 26),
(51, 27),
(51, 28),
(51, 29),
(51, 30),
(51, 31),
(51, 32),
(51, 33),
(51, 34),
(51, 35),
(51, 36),
(51, 37),
(51, 38),
(51, 39),
(51, 40),
(51, 41),
(51, 42),
(51, 43),
(51, 44),
(51, 45),
(51, 46),
(51, 47),
(51, 48),
(51, 51),
(51, 56),
(51, 57),
(51, 58),
(51, 59),
(51, 60),
(51, 61),
(51, 62),
(51, 63),
(51, 64),
(51, 65),
(51, 66),
(51, 71),
(51, 89),
(51, 90),
(51, 91),
(51, 93),
(51, 128),
(51, 139),
(51, 140),
(51, 141),
(51, 142),
(51, 143),
(51, 150),
(51, 153),
(51, 180),
(51, 182),
(51, 186),
(51, 187),
(51, 188),
(51, 213),
(51, 227),
(51, 228),
(51, 248),
(51, 253),
(51, 254),
(51, 275),
(51, 310),
(52, 1),
(52, 2),
(52, 3),
(52, 4),
(52, 5),
(52, 6),
(52, 7),
(52, 8),
(52, 9),
(52, 10),
(52, 11),
(52, 12),
(52, 13),
(52, 14),
(52, 15),
(52, 16),
(52, 17),
(52, 18),
(52, 19),
(52, 20),
(52, 21),
(52, 22),
(52, 23),
(52, 24),
(52, 25),
(52, 26),
(52, 27),
(52, 28),
(52, 29),
(52, 30),
(52, 31),
(52, 32),
(52, 33),
(52, 34),
(52, 35),
(52, 36),
(52, 37),
(52, 38),
(52, 39),
(52, 40),
(52, 41),
(52, 42),
(52, 43),
(52, 44),
(52, 45),
(52, 46),
(52, 47),
(52, 48),
(52, 51),
(52, 56),
(52, 57),
(52, 58),
(52, 59),
(52, 60),
(52, 61),
(52, 62),
(52, 63),
(52, 64),
(52, 65),
(52, 66),
(52, 71),
(52, 89),
(52, 90),
(52, 91),
(52, 93),
(52, 128),
(52, 139),
(52, 140),
(52, 141),
(52, 142),
(52, 143),
(52, 150),
(52, 153),
(52, 180),
(52, 182),
(52, 186),
(52, 187),
(52, 188),
(52, 213),
(52, 227),
(52, 228),
(52, 248),
(52, 253),
(52, 254),
(52, 275),
(52, 310),
(53, 1),
(53, 2),
(53, 3),
(53, 4),
(53, 5),
(53, 6),
(53, 7),
(53, 8),
(53, 9),
(53, 10),
(53, 11),
(53, 12),
(53, 13),
(53, 14),
(53, 15),
(53, 16),
(53, 17),
(53, 18),
(53, 19),
(53, 20),
(53, 21),
(53, 22),
(53, 23),
(53, 24),
(53, 25),
(53, 26),
(53, 27),
(53, 28),
(53, 29),
(53, 30),
(53, 31),
(53, 32),
(53, 33),
(53, 34),
(53, 35),
(53, 36),
(53, 37),
(53, 38),
(53, 39),
(53, 40),
(53, 41),
(53, 42),
(53, 43),
(53, 44),
(53, 45),
(53, 46),
(53, 47),
(53, 48),
(53, 51),
(53, 56),
(53, 57),
(53, 58),
(53, 59),
(53, 60),
(53, 61),
(53, 62),
(53, 63),
(53, 64),
(53, 65),
(53, 66),
(53, 71),
(53, 89),
(53, 90),
(53, 91),
(53, 93),
(53, 128),
(53, 139),
(53, 140),
(53, 141),
(53, 142),
(53, 143),
(53, 150),
(53, 153),
(53, 180),
(53, 182),
(53, 186),
(53, 187),
(53, 188),
(53, 213),
(53, 227),
(53, 228),
(53, 248),
(53, 253),
(53, 254),
(53, 275),
(53, 310),
(54, 1),
(54, 2),
(54, 3),
(54, 4),
(54, 5),
(54, 6),
(54, 7),
(54, 8),
(54, 9),
(54, 10),
(54, 11),
(54, 12),
(54, 13),
(54, 14),
(54, 15),
(54, 16),
(54, 17),
(54, 18),
(54, 19),
(54, 20),
(54, 21),
(54, 22),
(54, 23),
(54, 24),
(54, 25),
(54, 26),
(54, 27),
(54, 28),
(54, 29),
(54, 30),
(54, 31),
(54, 32),
(54, 33),
(54, 34),
(54, 35),
(54, 36),
(54, 37),
(54, 38),
(54, 39),
(54, 40),
(54, 41),
(54, 42),
(54, 43),
(54, 44),
(54, 45),
(54, 46),
(54, 47),
(54, 48),
(54, 51),
(54, 56),
(54, 57),
(54, 58),
(54, 59),
(54, 60),
(54, 61),
(54, 62),
(54, 63),
(54, 64),
(54, 65),
(54, 66),
(54, 71),
(54, 89),
(54, 90),
(54, 91),
(54, 93),
(54, 128),
(54, 139),
(54, 140),
(54, 141),
(54, 142),
(54, 143),
(54, 150),
(54, 153),
(54, 180),
(54, 182),
(54, 186),
(54, 187),
(54, 188),
(54, 213),
(54, 227),
(54, 228),
(54, 248),
(54, 253),
(54, 254),
(54, 275),
(54, 310),
(55, 1),
(55, 2),
(55, 3),
(55, 4),
(55, 5),
(55, 6),
(55, 7),
(55, 8),
(55, 9),
(55, 10),
(55, 11),
(55, 12),
(55, 13),
(55, 14),
(55, 15),
(55, 16),
(55, 17),
(55, 18),
(55, 19),
(55, 20),
(55, 21),
(55, 22),
(55, 23),
(55, 24),
(55, 25),
(55, 26),
(55, 27),
(55, 28),
(55, 29),
(55, 30),
(55, 31),
(55, 32),
(55, 33),
(55, 34),
(55, 35),
(55, 36),
(55, 37),
(55, 38),
(55, 39),
(55, 40),
(55, 41),
(55, 42),
(55, 43),
(55, 44),
(55, 45),
(55, 46),
(55, 47),
(55, 48),
(55, 51),
(55, 56),
(55, 57),
(55, 58),
(55, 59),
(55, 60),
(55, 61),
(55, 62),
(55, 63),
(55, 64),
(55, 65),
(55, 66),
(55, 71),
(55, 89),
(55, 90),
(55, 91),
(55, 93),
(55, 128),
(55, 139),
(55, 140),
(55, 141),
(55, 142),
(55, 143),
(55, 150),
(55, 153),
(55, 180),
(55, 182),
(55, 186),
(55, 187),
(55, 188),
(55, 213),
(55, 227),
(55, 228),
(55, 248),
(55, 253),
(55, 254),
(55, 275),
(55, 310),
(56, 1),
(56, 2),
(56, 3),
(56, 4),
(56, 5),
(56, 6),
(56, 7),
(56, 8),
(56, 9),
(56, 10),
(56, 11),
(56, 12),
(56, 13),
(56, 14),
(56, 15),
(56, 16),
(56, 17),
(56, 18),
(56, 19),
(56, 20),
(56, 21),
(56, 22),
(56, 23),
(56, 24),
(56, 25),
(56, 26),
(56, 27),
(56, 28),
(56, 29),
(56, 30),
(56, 31),
(56, 32),
(56, 33),
(56, 34),
(56, 35),
(56, 36),
(56, 37),
(56, 38),
(56, 39),
(56, 40),
(56, 41),
(56, 42),
(56, 43),
(56, 44),
(56, 45),
(56, 46),
(56, 47),
(56, 48),
(56, 51),
(56, 56),
(56, 57),
(56, 58),
(56, 59),
(56, 60),
(56, 61),
(56, 62),
(56, 63),
(56, 64),
(56, 65),
(56, 66),
(56, 71),
(56, 89),
(56, 90),
(56, 91),
(56, 93),
(56, 128),
(56, 139),
(56, 140),
(56, 141),
(56, 142),
(56, 143),
(56, 150),
(56, 153),
(56, 180),
(56, 182),
(56, 186),
(56, 187),
(56, 188),
(56, 213),
(56, 227),
(56, 228),
(56, 248),
(56, 253),
(56, 254),
(56, 275),
(56, 310),
(57, 1),
(57, 2),
(57, 3),
(57, 4),
(57, 5),
(57, 6),
(57, 7),
(57, 8),
(57, 9),
(57, 10),
(57, 11),
(57, 12),
(57, 13),
(57, 14),
(57, 15),
(57, 16),
(57, 17),
(57, 18),
(57, 19),
(57, 20),
(57, 21),
(57, 22),
(57, 23),
(57, 24),
(57, 25),
(57, 26),
(57, 27),
(57, 28),
(57, 29),
(57, 30),
(57, 31),
(57, 32),
(57, 33),
(57, 34),
(57, 35),
(57, 36),
(57, 37),
(57, 38),
(57, 39),
(57, 40),
(57, 41),
(57, 42),
(57, 43),
(57, 44),
(57, 45),
(57, 46),
(57, 47),
(57, 48),
(57, 51),
(57, 56),
(57, 57),
(57, 58),
(57, 59),
(57, 60),
(57, 61),
(57, 62),
(57, 63),
(57, 64),
(57, 65),
(57, 66),
(57, 71),
(57, 89),
(57, 90),
(57, 91),
(57, 93),
(57, 128),
(57, 139),
(57, 140),
(57, 141),
(57, 142),
(57, 143),
(57, 150),
(57, 153),
(57, 180),
(57, 182),
(57, 186),
(57, 187),
(57, 188),
(57, 213),
(57, 227),
(57, 228),
(57, 248),
(57, 253),
(57, 254),
(57, 275),
(57, 310),
(58, 1),
(58, 2),
(58, 3),
(58, 4),
(58, 5),
(58, 6),
(58, 7),
(58, 8),
(58, 9),
(58, 10),
(58, 11),
(58, 12),
(58, 13),
(58, 14),
(58, 15),
(58, 16),
(58, 17),
(58, 18),
(58, 19),
(58, 20),
(58, 21),
(58, 22),
(58, 23),
(58, 24),
(58, 25),
(58, 26),
(58, 27),
(58, 28),
(58, 29),
(58, 30),
(58, 31),
(58, 32),
(58, 33),
(58, 34),
(58, 35),
(58, 36),
(58, 37),
(58, 38),
(58, 39),
(58, 40),
(58, 41),
(58, 42),
(58, 43),
(58, 44),
(58, 45),
(58, 46),
(58, 47),
(58, 48),
(58, 51),
(58, 56),
(58, 57),
(58, 58),
(58, 59),
(58, 60),
(58, 61),
(58, 62),
(58, 63),
(58, 64),
(58, 65),
(58, 66),
(58, 71),
(58, 89),
(58, 90),
(58, 91),
(58, 93),
(58, 128),
(58, 139),
(58, 140),
(58, 141),
(58, 142),
(58, 143),
(58, 150),
(58, 153),
(58, 180),
(58, 182),
(58, 186),
(58, 187),
(58, 188),
(58, 213),
(58, 227),
(58, 228),
(58, 248),
(58, 253),
(58, 254),
(58, 275),
(58, 310),
(59, 1),
(59, 2),
(59, 3),
(59, 4),
(59, 5),
(59, 6),
(59, 7),
(59, 8),
(59, 9),
(59, 10),
(59, 11),
(59, 12),
(59, 13),
(59, 14),
(59, 15),
(59, 16),
(59, 17),
(59, 18),
(59, 19),
(59, 20),
(59, 21),
(59, 22),
(59, 23),
(59, 24),
(59, 25),
(59, 26),
(59, 27),
(59, 28),
(59, 29),
(59, 30),
(59, 31),
(59, 32),
(59, 33),
(59, 34),
(59, 35),
(59, 36),
(59, 37),
(59, 38),
(59, 39),
(59, 40),
(59, 41),
(59, 42),
(59, 43),
(59, 44),
(59, 45),
(59, 46),
(59, 47),
(59, 48),
(59, 51),
(59, 56),
(59, 57),
(59, 58),
(59, 59),
(59, 60),
(59, 61),
(59, 62),
(59, 63),
(59, 64),
(59, 65),
(59, 66),
(59, 71),
(59, 89),
(59, 90),
(59, 91),
(59, 93),
(59, 128),
(59, 139),
(59, 140),
(59, 141),
(59, 142),
(59, 143),
(59, 150),
(59, 153),
(59, 180),
(59, 182),
(59, 186),
(59, 187),
(59, 188),
(59, 213),
(59, 227),
(59, 228),
(59, 248),
(59, 253),
(59, 254),
(59, 275),
(59, 310),
(60, 1),
(60, 2),
(60, 3),
(60, 4),
(60, 5),
(60, 6),
(60, 7),
(60, 8),
(60, 9),
(60, 10),
(60, 11),
(60, 12),
(60, 13),
(60, 14),
(60, 15),
(60, 16),
(60, 17),
(60, 18),
(60, 19),
(60, 20),
(60, 21),
(60, 22),
(60, 23),
(60, 24),
(60, 25),
(60, 26),
(60, 27),
(60, 28),
(60, 29),
(60, 30),
(60, 31),
(60, 32),
(60, 33),
(60, 34),
(60, 35),
(60, 36),
(60, 37),
(60, 38),
(60, 39),
(60, 40),
(60, 41),
(60, 42),
(60, 43),
(60, 44),
(60, 45),
(60, 46),
(60, 47),
(60, 48),
(60, 51),
(60, 56),
(60, 57),
(60, 58),
(60, 59),
(60, 60),
(60, 61),
(60, 62),
(60, 63),
(60, 64),
(60, 65),
(60, 66),
(60, 71),
(60, 89),
(60, 90),
(60, 91),
(60, 93),
(60, 128),
(60, 139),
(60, 140),
(60, 141),
(60, 142),
(60, 143),
(60, 150),
(60, 153),
(60, 180),
(60, 182),
(60, 186),
(60, 187),
(60, 188),
(60, 213),
(60, 227),
(60, 228),
(60, 248),
(60, 253),
(60, 254),
(60, 275),
(60, 310),
(61, 1),
(61, 2),
(61, 3),
(61, 4),
(61, 5),
(61, 6),
(61, 7),
(61, 8),
(61, 9),
(61, 10),
(61, 11),
(61, 12),
(61, 13),
(61, 14),
(61, 15),
(61, 16),
(61, 17),
(61, 18),
(61, 19),
(61, 20),
(61, 21),
(61, 22),
(61, 23),
(61, 24),
(61, 25),
(61, 26),
(61, 27),
(61, 28),
(61, 29),
(61, 30),
(61, 31),
(61, 32),
(61, 33),
(61, 34),
(61, 35),
(61, 36),
(61, 37),
(61, 38),
(61, 39),
(61, 40),
(61, 41),
(61, 42),
(61, 43),
(61, 44),
(61, 45),
(61, 46),
(61, 47),
(61, 48),
(61, 51),
(61, 56),
(61, 57),
(61, 58),
(61, 59),
(61, 60),
(61, 61),
(61, 62),
(61, 63),
(61, 64),
(61, 65),
(61, 66),
(61, 71),
(61, 89),
(61, 90),
(61, 91),
(61, 93),
(61, 128),
(61, 139),
(61, 140),
(61, 141),
(61, 142),
(61, 143),
(61, 150),
(61, 153),
(61, 180),
(61, 182),
(61, 186),
(61, 187),
(61, 188),
(61, 213),
(61, 227),
(61, 228),
(61, 248),
(61, 253),
(61, 254),
(61, 275),
(61, 310),
(62, 1),
(62, 2),
(62, 3),
(62, 4),
(62, 5),
(62, 6),
(62, 7),
(62, 8),
(62, 9),
(62, 10),
(62, 11),
(62, 12),
(62, 13),
(62, 14),
(62, 15),
(62, 16),
(62, 17),
(62, 18),
(62, 19),
(62, 20),
(62, 21),
(62, 22),
(62, 23),
(62, 24),
(62, 25),
(62, 26),
(62, 27),
(62, 28),
(62, 29),
(62, 30),
(62, 31),
(62, 32),
(62, 33),
(62, 34),
(62, 35),
(62, 36),
(62, 37),
(62, 38),
(62, 39),
(62, 40),
(62, 41),
(62, 42),
(62, 43),
(62, 44),
(62, 45),
(62, 46),
(62, 47),
(62, 48),
(62, 51),
(62, 56),
(62, 57),
(62, 58),
(62, 59),
(62, 60),
(62, 61),
(62, 62),
(62, 63),
(62, 64),
(62, 65),
(62, 66),
(62, 71),
(62, 89),
(62, 90),
(62, 91),
(62, 93),
(62, 128),
(62, 139),
(62, 140),
(62, 141),
(62, 142),
(62, 143),
(62, 150),
(62, 153),
(62, 180),
(62, 182),
(62, 186),
(62, 187),
(62, 188),
(62, 213),
(62, 227),
(62, 228),
(62, 248),
(62, 253),
(62, 254),
(62, 275),
(62, 310),
(63, 1),
(63, 2),
(63, 3),
(63, 4),
(63, 5),
(63, 6),
(63, 7),
(63, 8),
(63, 9),
(63, 10),
(63, 11),
(63, 12),
(63, 13),
(63, 14),
(63, 15),
(63, 16),
(63, 17),
(63, 18),
(63, 19),
(63, 20),
(63, 21),
(63, 22),
(63, 23),
(63, 24),
(63, 25),
(63, 26),
(63, 27),
(63, 28),
(63, 29),
(63, 30),
(63, 31),
(63, 32),
(63, 33),
(63, 34),
(63, 35),
(63, 36),
(63, 37),
(63, 38),
(63, 39),
(63, 40),
(63, 41),
(63, 42),
(63, 43),
(63, 44),
(63, 45),
(63, 46),
(63, 47),
(63, 48),
(63, 51),
(63, 56),
(63, 57),
(63, 58),
(63, 59),
(63, 60),
(63, 61),
(63, 62),
(63, 63),
(63, 64),
(63, 65),
(63, 66),
(63, 71),
(63, 89),
(63, 90),
(63, 91),
(63, 93),
(63, 128),
(63, 139),
(63, 140),
(63, 141),
(63, 142),
(63, 143),
(63, 150),
(63, 153),
(63, 180),
(63, 182),
(63, 186),
(63, 187),
(63, 188),
(63, 213),
(63, 227),
(63, 228),
(63, 248),
(63, 253),
(63, 254),
(63, 275),
(63, 310),
(64, 1),
(64, 2),
(64, 3),
(64, 4),
(64, 5),
(64, 6),
(64, 7),
(64, 8),
(64, 9),
(64, 10),
(64, 11),
(64, 12),
(64, 13),
(64, 14),
(64, 15),
(64, 16),
(64, 17),
(64, 18),
(64, 19),
(64, 20),
(64, 21),
(64, 22),
(64, 23),
(64, 24),
(64, 25),
(64, 26),
(64, 27),
(64, 28),
(64, 29),
(64, 30),
(64, 31),
(64, 32),
(64, 33),
(64, 34),
(64, 35),
(64, 36),
(64, 37),
(64, 38),
(64, 39),
(64, 40),
(64, 41),
(64, 42),
(64, 43),
(64, 44),
(64, 45),
(64, 46),
(64, 47),
(64, 48),
(64, 51),
(64, 56),
(64, 57),
(64, 58),
(64, 59),
(64, 60),
(64, 61),
(64, 62),
(64, 63),
(64, 64),
(64, 65),
(64, 66),
(64, 71),
(64, 89),
(64, 90),
(64, 91),
(64, 93),
(64, 128),
(64, 139),
(64, 140),
(64, 141),
(64, 142),
(64, 143),
(64, 150),
(64, 153),
(64, 180),
(64, 182),
(64, 186),
(64, 187),
(64, 188),
(64, 213),
(64, 227),
(64, 228),
(64, 248),
(64, 253),
(64, 254),
(64, 275),
(64, 310),
(65, 1),
(65, 2),
(65, 3),
(65, 4),
(65, 5),
(65, 6),
(65, 7),
(65, 8),
(65, 9),
(65, 10),
(65, 11),
(65, 12),
(65, 13),
(65, 14),
(65, 15),
(65, 16),
(65, 17),
(65, 18),
(65, 19),
(65, 20),
(65, 21),
(65, 22),
(65, 23),
(65, 24),
(65, 25),
(65, 26),
(65, 27),
(65, 28),
(65, 29),
(65, 30),
(65, 31),
(65, 32),
(65, 33),
(65, 34),
(65, 35),
(65, 36),
(65, 37),
(65, 38),
(65, 39),
(65, 40),
(65, 41),
(65, 42),
(65, 43),
(65, 44),
(65, 45),
(65, 46),
(65, 47),
(65, 48),
(65, 51),
(65, 56),
(65, 57),
(65, 58),
(65, 59),
(65, 60),
(65, 61),
(65, 62),
(65, 63),
(65, 64),
(65, 65),
(65, 66),
(65, 71),
(65, 89),
(65, 90),
(65, 91),
(65, 93),
(65, 128),
(65, 139),
(65, 140),
(65, 141),
(65, 142),
(65, 143),
(65, 150),
(65, 153),
(65, 180),
(65, 182),
(65, 186),
(65, 187),
(65, 188),
(65, 213),
(65, 227),
(65, 228),
(65, 248),
(65, 253),
(65, 254),
(65, 275),
(65, 310),
(66, 1),
(66, 2),
(66, 3),
(66, 4),
(66, 5),
(66, 6),
(66, 7),
(66, 8),
(66, 9),
(66, 10),
(66, 11),
(66, 12),
(66, 13),
(66, 14),
(66, 15),
(66, 16),
(66, 17),
(66, 18),
(66, 19),
(66, 20),
(66, 21),
(66, 22),
(66, 23),
(66, 24),
(66, 25),
(66, 26),
(66, 27),
(66, 28),
(66, 29),
(66, 30),
(66, 31),
(66, 32),
(66, 33),
(66, 34),
(66, 35),
(66, 36),
(66, 37),
(66, 38),
(66, 39),
(66, 40),
(66, 41),
(66, 42),
(66, 43),
(66, 44),
(66, 45),
(66, 46),
(66, 47),
(66, 48),
(66, 51),
(66, 56),
(66, 57),
(66, 58),
(66, 59),
(66, 60),
(66, 61),
(66, 62),
(66, 63),
(66, 64),
(66, 65),
(66, 66),
(66, 71),
(66, 89),
(66, 90),
(66, 91),
(66, 93),
(66, 128),
(66, 139),
(66, 140),
(66, 141),
(66, 142),
(66, 143),
(66, 150),
(66, 153),
(66, 180),
(66, 182),
(66, 186),
(66, 187),
(66, 188),
(66, 213),
(66, 227),
(66, 228),
(66, 248),
(66, 253),
(66, 254),
(66, 275),
(66, 310),
(67, 1),
(67, 2),
(67, 3),
(67, 4),
(67, 5),
(67, 6),
(67, 7),
(67, 8),
(67, 9),
(67, 10),
(67, 11),
(67, 12),
(67, 13),
(67, 14),
(67, 15),
(67, 16),
(67, 17),
(67, 18),
(67, 19),
(67, 20),
(67, 21),
(67, 22),
(67, 23),
(67, 24),
(67, 25),
(67, 26),
(67, 27),
(67, 28),
(67, 29),
(67, 30),
(67, 31),
(67, 32),
(67, 33),
(67, 34),
(67, 35),
(67, 36),
(67, 37),
(67, 38),
(67, 39),
(67, 40),
(67, 41),
(67, 42),
(67, 43),
(67, 44),
(67, 45),
(67, 46),
(67, 47),
(67, 48),
(67, 51),
(67, 56),
(67, 57),
(67, 58),
(67, 59),
(67, 60),
(67, 61),
(67, 62),
(67, 63),
(67, 64),
(67, 65),
(67, 66),
(67, 71),
(67, 89),
(67, 90),
(67, 91),
(67, 93),
(67, 128),
(67, 139),
(67, 140),
(67, 141),
(67, 142),
(67, 143),
(67, 150),
(67, 153),
(67, 180),
(67, 182),
(67, 186),
(67, 187),
(67, 188),
(67, 213),
(67, 227),
(67, 228),
(67, 248),
(67, 253),
(67, 254),
(67, 275),
(67, 310),
(68, 1),
(68, 2),
(68, 3),
(68, 4),
(68, 5),
(68, 6),
(68, 7),
(68, 8),
(68, 9),
(68, 10),
(68, 11),
(68, 12),
(68, 13),
(68, 14),
(68, 15),
(68, 16),
(68, 17),
(68, 18),
(68, 19),
(68, 20),
(68, 21),
(68, 22),
(68, 23),
(68, 24),
(68, 25),
(68, 26),
(68, 27),
(68, 28),
(68, 29),
(68, 30),
(68, 31),
(68, 32),
(68, 33),
(68, 34),
(68, 35),
(68, 36),
(68, 37),
(68, 38),
(68, 39),
(68, 40),
(68, 41),
(68, 42),
(68, 43),
(68, 44),
(68, 45),
(68, 46),
(68, 47),
(68, 48),
(68, 51),
(68, 56),
(68, 57),
(68, 58),
(68, 59),
(68, 60),
(68, 61),
(68, 62),
(68, 63),
(68, 64),
(68, 65),
(68, 66),
(68, 71),
(68, 89),
(68, 90),
(68, 91),
(68, 93),
(68, 128),
(68, 139),
(68, 140),
(68, 141),
(68, 142),
(68, 143),
(68, 150),
(68, 153),
(68, 180),
(68, 182),
(68, 186),
(68, 187),
(68, 188),
(68, 213),
(68, 227),
(68, 228),
(68, 248),
(68, 253),
(68, 254),
(68, 275),
(68, 310),
(69, 1),
(69, 2),
(69, 3),
(69, 4),
(69, 5),
(69, 6),
(69, 7),
(69, 8),
(69, 9),
(69, 10),
(69, 11),
(69, 12),
(69, 13),
(69, 14),
(69, 15),
(69, 16),
(69, 17),
(69, 18),
(69, 19),
(69, 20),
(69, 21),
(69, 22),
(69, 23),
(69, 24),
(69, 25),
(69, 26),
(69, 27),
(69, 28),
(69, 29),
(69, 30),
(69, 31),
(69, 32),
(69, 33),
(69, 34),
(69, 35),
(69, 36),
(69, 37),
(69, 38),
(69, 39),
(69, 40),
(69, 41),
(69, 42),
(69, 43),
(69, 44),
(69, 45),
(69, 46),
(69, 47),
(69, 48),
(69, 51),
(69, 56),
(69, 57),
(69, 58),
(69, 59),
(69, 60),
(69, 61),
(69, 62),
(69, 63),
(69, 64),
(69, 65),
(69, 66),
(69, 71),
(69, 89),
(69, 90),
(69, 91),
(69, 93),
(69, 128),
(69, 139),
(69, 140),
(69, 141),
(69, 142),
(69, 143),
(69, 150),
(69, 153),
(69, 180),
(69, 182),
(69, 186),
(69, 187),
(69, 188),
(69, 213),
(69, 227),
(69, 228),
(69, 248),
(69, 253),
(69, 254),
(69, 275),
(69, 310),
(70, 1),
(70, 2),
(70, 3),
(70, 4),
(70, 5),
(70, 6),
(70, 7),
(70, 8),
(70, 9),
(70, 10),
(70, 11),
(70, 12),
(70, 13),
(70, 14),
(70, 15),
(70, 16),
(70, 17),
(70, 18),
(70, 19),
(70, 20),
(70, 21),
(70, 22),
(70, 23),
(70, 24),
(70, 25),
(70, 26),
(70, 27),
(70, 28),
(70, 29),
(70, 30),
(70, 31),
(70, 32),
(70, 33),
(70, 34),
(70, 35),
(70, 36),
(70, 37),
(70, 38),
(70, 39),
(70, 40),
(70, 41),
(70, 42),
(70, 43),
(70, 44),
(70, 45),
(70, 46),
(70, 47),
(70, 48),
(70, 51),
(70, 56),
(70, 57),
(70, 58),
(70, 59),
(70, 60),
(70, 61),
(70, 62),
(70, 63),
(70, 64),
(70, 65),
(70, 66),
(70, 71),
(70, 89),
(70, 90),
(70, 91),
(70, 93),
(70, 128),
(70, 139),
(70, 140),
(70, 141),
(70, 142),
(70, 143),
(70, 150),
(70, 153),
(70, 180),
(70, 182),
(70, 186),
(70, 187),
(70, 188),
(70, 213),
(70, 227),
(70, 228),
(70, 248),
(70, 253),
(70, 254),
(70, 275),
(70, 310),
(71, 51),
(72, 180),
(73, 1),
(73, 2),
(73, 3),
(73, 4),
(73, 5),
(73, 6),
(73, 7),
(73, 8),
(73, 9),
(73, 10),
(73, 11),
(73, 12),
(73, 13),
(73, 14),
(73, 15),
(73, 16),
(73, 17),
(73, 18),
(73, 19),
(73, 20),
(73, 21),
(73, 22),
(73, 23),
(73, 24),
(73, 25),
(73, 26),
(73, 27),
(73, 28),
(73, 29),
(73, 30),
(73, 31),
(73, 32),
(73, 33),
(73, 34),
(73, 35),
(73, 36),
(73, 37),
(73, 38),
(73, 39),
(73, 40),
(73, 41),
(73, 42),
(73, 43),
(73, 44),
(73, 45),
(73, 46),
(73, 47),
(73, 48),
(73, 56),
(73, 57),
(73, 58),
(73, 59),
(73, 60),
(73, 61),
(73, 62),
(73, 63),
(73, 64),
(73, 65),
(73, 66),
(73, 71),
(73, 89),
(73, 90),
(73, 91),
(73, 93),
(73, 128),
(73, 139),
(73, 140),
(73, 141),
(73, 142),
(73, 143),
(73, 150),
(73, 180),
(73, 182),
(73, 186),
(73, 187),
(73, 188),
(73, 213),
(73, 227),
(73, 228),
(73, 248),
(73, 253),
(73, 254),
(73, 275),
(73, 310),
(74, 373),
(74, 374),
(74, 375),
(74, 376),
(75, 51),
(75, 153),
(75, 180),
(76, 51),
(76, 52),
(76, 53),
(76, 54),
(76, 55),
(76, 67),
(76, 68),
(76, 69),
(76, 70),
(76, 92),
(76, 125),
(76, 126),
(76, 127),
(76, 135),
(76, 153),
(76, 180),
(76, 184),
(76, 230),
(76, 231),
(76, 232),
(76, 258),
(76, 260),
(255, 159);

-- --------------------------------------------------------

--
-- Table structure for table `school_detail`
--

CREATE TABLE `school_detail` (
  `id` int(11) UNSIGNED NOT NULL,
  `cbsc_code` int(11) NOT NULL,
  `sms_code` tinyint(2) UNSIGNED DEFAULT '1',
  `school_name` varchar(255) NOT NULL,
  `school_address` text NOT NULL,
  `fee_type` varchar(50) NOT NULL,
  `logo_path` varchar(200) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `school_detail`
--

INSERT INTO `school_detail` (`id`, `cbsc_code`, `sms_code`, `school_name`, `school_address`, `fee_type`, `logo_path`, `created`, `modified`) VALUES
(1, 123, 123, 'CBSL Groupww', 'Birla Gram Nagda', 'QUARTERLY', 'uploads/logo/Desert4.jpg', '0000-00-00 00:00:00', '2019-02-18 14:41:26');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `book_fine` double(10,2) NOT NULL,
  `fine_allow_day` int(11) NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `school_contact_no` varchar(255) NOT NULL,
  `school_email` varchar(255) NOT NULL,
  `school_address` varchar(255) NOT NULL,
  `school_code` varchar(255) NOT NULL,
  `db_name` varchar(255) NOT NULL,
  `server_name` varchar(255) NOT NULL,
  `db_user` varchar(200) NOT NULL,
  `db_pass` varchar(255) NOT NULL,
  `site_url` varchar(255) NOT NULL,
  `is_active` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `book_fine`, `fine_allow_day`, `school_name`, `school_contact_no`, `school_email`, `school_address`, `school_code`, `db_name`, `server_name`, `db_user`, `db_pass`, `site_url`, `is_active`) VALUES
(1, 5.00, 5, '', '', '', '', '', '', '', '', '', '', '1');

-- --------------------------------------------------------

--
-- Table structure for table `sibling_history`
--

CREATE TABLE `sibling_history` (
  `id` int(11) NOT NULL,
  `adm_no` int(11) NOT NULL,
  `sibling_adm_no` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `academic_year` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sibling_history`
--

INSERT INTO `sibling_history` (`id`, `adm_no`, `sibling_adm_no`, `created_by`, `academic_year`, `created`, `modified`) VALUES
(3, 3, 4, 1, 1, '2019-04-08 12:10:40', '2019-04-08 12:10:40'),
(4, 4, 3, 1, 1, '2019-04-08 12:10:40', '2019-04-08 12:10:40');

-- --------------------------------------------------------

--
-- Table structure for table `site_event`
--

CREATE TABLE `site_event` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `eventDate` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `eventGalleryId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `site_event`
--

INSERT INTO `site_event` (`id`, `name`, `eventDate`, `description`, `eventGalleryId`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 'First Event', '2017-04-08', 'First Event', 1, 1, NULL, '2017-04-08 22:47:08', '2017-04-08 22:56:36'),
(2, 'Second Event', '2018-05-09', 'on 10/05/2018', NULL, 1, NULL, '2018-05-08 10:32:00', '2018-05-08 10:32:00'),
(3, 'Annual function', '2018-05-16', 'Annual function', NULL, 1, NULL, '2018-05-14 12:59:54', '2018-05-14 12:59:54'),
(4, 'Museum night', '2018-07-14', 'Museum night', NULL, 1, NULL, '2018-07-13 16:07:36', '2018-07-13 16:07:36'),
(5, 'testing', '2019-02-01', 'testing for school', NULL, 1, NULL, '2019-02-01 09:43:47', '2019-02-01 09:43:47'),
(6, 'asd', '2019-02-04', 'asdsadasd', NULL, 1, NULL, '2019-02-01 14:22:44', '2019-02-01 14:22:44');

-- --------------------------------------------------------

--
-- Table structure for table `site_event_gallery`
--

CREATE TABLE `site_event_gallery` (
  `id` int(11) UNSIGNED NOT NULL,
  `eventId` int(11) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `fileName` varchar(255) DEFAULT NULL,
  `isAlbumCover` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `site_event_gallery`
--

INSERT INTO `site_event_gallery` (`id`, `eventId`, `title`, `description`, `flow`, `fileName`, `isAlbumCover`, `isActive`, `created`, `modified`) VALUES
(1, 5, NULL, NULL, 0, '5_5c53cabf98827_1548995264.jpg', NULL, 1, '2019-02-01 09:57:43', '2019-02-01 09:57:43'),
(2, 6, NULL, NULL, 0, '6_5c5816c3ea41a_1549276868.jpg', NULL, 1, '2019-02-04 16:11:08', '2019-02-04 16:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `site_module_name`
--

CREATE TABLE `site_module_name` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `position` enum('0','1','2') DEFAULT '0' COMMENT '0=>Header,1=>Bottom,2=>Header nd bottom',
  `isActive` enum('0','1') DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `site_module_name`
--

INSERT INTO `site_module_name` (`id`, `name`, `url`, `flow`, `position`, `isActive`, `created`, `modified`) VALUES
(1, 'Home', '/', 1, '2', '1', '2015-02-18 19:01:58', '2015-02-19 12:00:03'),
(2, 'About Us', '/about-us', 2, '0', '1', '2015-02-18 19:23:53', '2015-02-18 19:23:53'),
(3, 'Academics', '/academics', 4, '0', '1', '2015-02-18 19:24:50', '2015-02-18 19:27:45'),
(4, 'Staff', '/staff', 4, '0', '1', '2015-02-18 19:25:06', '2015-02-18 19:25:06'),
(5, 'Career', '/career', 5, '0', '1', '2015-02-18 19:26:01', '2015-02-18 19:26:01'),
(6, 'Contact Us', '/contact-us', 6, '2', '1', '2015-02-18 19:26:16', '2015-02-19 12:01:00'),
(7, 'Results', '/results', 5, '0', '1', '2015-02-18 19:30:36', '2015-02-18 19:30:36'),
(8, 'Gallery', '/gallery', 6, '0', '1', '2015-02-18 19:31:06', '2015-02-18 19:31:06'),
(9, 'Sitemap', '/sitemap', 7, '1', '1', '2015-02-19 12:01:34', '2015-02-19 12:01:56'),
(10, 'Privacy Policy', '/privacy-policy', 8, '1', '1', '2015-02-19 12:02:22', '2015-02-19 12:02:22'),
(11, 'Terms of Use', '/terms-of-use', 9, '1', '1', '2015-02-19 12:02:58', '2015-02-19 12:03:09'),
(12, 'Copyright Information', '/copyright-information', 10, '1', '1', '2015-02-19 12:04:01', '2015-02-19 12:04:01');

-- --------------------------------------------------------

--
-- Table structure for table `site_pages`
--

CREATE TABLE `site_pages` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_name` varchar(100) DEFAULT NULL,
  `page_heading` varchar(100) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `meta_keywords` varchar(300) DEFAULT NULL,
  `page_content` text,
  `isActive` enum('0','1') DEFAULT '0',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `site_pages`
--

INSERT INTO `site_pages` (`id`, `page_name`, `page_heading`, `meta_title`, `meta_description`, `meta_keywords`, `page_content`, `isActive`, `created`, `modified`) VALUES
(1, 'Home', 'Home', 'Home', 'Home', 'Home', '<div class=\\\"wrapper row2\\\">\n<div class=\\\"clear\\\" id=\\\"hpage_featured\\\">\n<div id=\\\"featured_slide\\\">\n<ul>\n <li><img alt=\\\"\\\" src=\\\"/public/img/btc/homegallery/slide1.jpg\\\" />\n <div class=\\\"panel-overlay\\\">\n <h2>BTC Iglas</h2>\n\n <p>Shri Devi Prasad Sharma Memorial Vidhyalya Iglas Aligarh.</p>\n </div>\n </li>\n <li><img alt=\\\"\\\" src=\\\"/public/img/btc/homegallery/what_we_do.jpg\\\" />\n <div class=\\\"panel-overlay\\\">\n <h2>What We Do</h2>\n\n <p>BTC Iglas graduates see outstanding improvements in their grades and standardized test scores by using the skills they learn at our campus.</p>\n </div>\n </li>\n <li><img alt=\\\"\\\" src=\\\"/public/img/btc/homegallery/who_we_are.jpg\\\" />\n <div class=\\\"panel-overlay\\\">\n <h2>Who We Are</h2>\n\n <p>We help teens increase academic, leadership, communication, and other essential skills for achievement and success.</p>\n &lt;!--p>\n                Beyond academics, graduates experience a shift in their relationships and confidence at home and at school.</p!--&gt;</div>\n </li>\n <li><img alt=\\\"\\\" src=\\\"/public/img/btc/homegallery/how_we_do.jpg\\\" />\n <div class=\\\"panel-overlay\\\">\n <h2>How We Do It</h2>\n\n <p>Inspire and motivate students then provide tools and opportunities for success.</p>\n </div>\n </li>\n</ul>\n</div>\n\n<div class=\\\"intro clear\\\">\n<div class=\\\"welcome clear\\\"><img alt=\\\"BTC Iglas\\\" class=\\\"imgl\\\" src=\\\"/public/img/btc/btclogo.png\\\" />\n<div class=\\\"fl_right\\\">\n<h2>Welcome to BTC Iglas</h2>\n\n<p>Shri Devi Prasad Sharma Memorial Vidhyalya provide the Diploma in Elementary Education(D.El. Ed)/Basic Teaching Certificate(BTC) since XXXX in Iglas Aligarh Uttar Pradesh.</p>\n\n<p>Education is play an very important role in country and self development. We assure you to give quality education which will make your and our country future bright.</p>\n</div>\n</div>\n\n<div class=\\\"popular\\\">\n<h2>Most Popular Links</h2>\n\n<ul>\n <li><a href=\\\"http://upbasiceduboard.gov.in/\\\">&raquo; Visiting the UP BTC</a></li>\n <li><a href=\\\"http://upbasiceduboard.gov.in/main.aspx\\\">&raquo; BTC Results 2013-2014</a></li>\n</ul>\n</div>\n</div>\n</div>\n\n<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<div class=\\\"clear\\\" id=\\\"homepage\\\">\n<div id=\\\"content\\\">\n<div id=\\\"latestnews\\\">\n<h2>Latest News &amp; Events</h2>\n</div>\n\n<div id=\\\"quicklinks\\\">\n<h2>Quick Links</h2>\n\n<ul>\n <li>\n <p><a href=\\\"#\\\">Make an Application <img alt=\\\"\\\" src=\\\"/public/img/btc/make_an_application.jpg\\\" /></a></p>\n </li>\n <li>\n <p><a href=\\\"#\\\">Order a Prospectus <img alt=\\\"\\\" src=\\\"/public/img/btc/order_prospectus.jpg\\\" /></a></p>\n </li>\n <li>\n <p><a href=\\\"#\\\">Support Us <img alt=\\\"\\\" src=\\\"/public/img/btc/support_us.jpg\\\" /></a></p>\n </li>\n</ul>\n</div>\n</div>\n\n<div id=\\\"column\\\">\n<div class=\\\"holder last\\\">\n<h2>Student &amp; Staff Representatives</h2>\n\n<ul>\n <li><img alt=\\\"\\\" class=\\\"imgl\\\" src=\\\"/public/img/demo/avatar.gif\\\" />\n <div class=\\\"fl_left\\\">\n <p><strong>Himanshu K. Sharma</strong></p>\n\n <p>Manager</p>\n\n <p><a href=\\\"#\\\">View Full Profile &raquo;</a></p>\n </div>\n </li>\n <li><img alt=\\\"\\\" class=\\\"imgl\\\" src=\\\"/public/img/demo/avatar.gif\\\" />\n <div class=\\\"fl_left\\\">\n <p><strong>Gyan Prakash Sharma</strong></p>\n\n <p>Principal</p>\n\n <p><a href=\\\"#\\\">View Full Profile &raquo;</a></p>\n </div>\n </li>\n <li><img alt=\\\"\\\" class=\\\"imgl\\\" src=\\\"/public/img/demo/avatar.gif\\\" />\n <div class=\\\"fl_left\\\">\n <p><strong>Yet Another Name Here</strong></p>\n\n <p>Student Union Representative</p>\n\n <p><a href=\\\"#\\\">View Full Profile &raquo;</a></p>\n </div>\n </li>\n</ul>\n</div>\n</div>\n</div>\n</div>\n</div>\n</div>', '1', '2015-02-20 08:38:35', '2015-02-20 16:04:09'),
(2, 'About Us', 'About Us', 'About Us', 'About Us', 'About Us', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>About Us</h1>\n\n<div class=\\\"welcome clear\\\"><img alt=\\\"BTC Iglas\\\" class=\\\"imgl\\\" src=\\\"/public/img/btc/btclogo.png\\\" />\n<div class=\\\"fl_right\\\">\n<h2>Welcome to BTC Iglas</h2>\n\n<p>Shri Devi Prasad Sharma Memorial Vidhyalya provide the Diploma in Elementary Education(D.El. Ed)/Basic Teaching Certificate(BTC) since 2015 in Iglas Aligarh Uttar Pradesh.</p>\n\n<p>Education is play an very important role in country and self development. We assure you to give quality education which will make your and our country future bright.</p>\n\n<p>We believe that this college helps all around skills/knowledge development of the students. Today , education become the essential part of the our life,without education no society or nation can developed. Our college aim to provide the quality of education that helps in their personal and professional career.Which helps to enhance their inherent power and social values. A well qualified and decent civilians benefited not only his family but also for their nation as well.</p>\n</div>\n</div>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:42:21', '2015-02-21 18:39:37'),
(3, 'Contact Us', 'Contact Us', 'Contact Us', 'Contact Us', 'Contact Us', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<div id=\\\"content\\\">\n<h1>Contact Us</h1>\n\n<div id=\\\"map_canvas\\\">&nbsp;</div>\n</div>\n\n<div id=\\\"column\\\">\n<div class=\\\"holder\\\">\n<h2>Address</h2>\n\n<p>Shri Devi Prasad Sharma Memorial Vidhyalya<br />\nGonda Road,Iglas<br />\nAligarh Uttar Pradesh<br />\nIndia (202124)<br />\n<br />\nTel: +919927000397<br />\nEmail: <a href=\\\"#\\\">btciglas@gmail.com</a></p>\n</div>\n</div>\n\n<h2>Write A Comment</h2>\n\n<div id=\\\"respond\\\">\n&lt;form enctype=\\\"text/plain\\\" id=\\\"contactUs\\\" method=\\\"post\\\" name=\\\"contactUs\\\"&gt;\n<p>&lt;input name=\\\"name\\\" size=\\\"22\\\" type=\\\"text\\\" value=\\\"\\\" /&gt; <small>Name (required)</small></p>\n\n<p>&lt;input name=\\\"email\\\" size=\\\"22\\\" type=\\\"text\\\" value=\\\"\\\" /&gt; <small>Mail (required)</small></p>\n\n<p>&lt;textarea cols=\\\"100%\\\" name=\\\"comment\\\" rows=\\\"10\\\"&gt;&lt;/textarea><small>Comment (required)</small></p>\n\n<p>&lt;input name=\\\"submit\\\" type=\\\"submit\\\" value=\\\"Submit Form\\\" /&gt; &nbsp; &lt;input name=\\\"reset\\\" type=\\\"reset\\\" value=\\\"Reset Form\\\" /&gt;&lt;/p>\n&lt;/form&gt;\n</div>\n</div>\n</div>', '1', '2015-02-20 08:42:38', '2015-03-30 13:54:17'),
(4, 'Academics', 'Academics', 'Academics', 'Academics', 'Academics', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Academics</h1>\n\n<p>Academic session will be start soon.</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<h1>Fees</h1>\n\n<p>As Per state Govt. Ruling</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:42:56', '2015-02-21 18:43:33'),
(5, 'Career', 'Career', 'Career', 'Career', 'Career', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Career</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:43:10', '2015-02-20 16:00:12'),
(6, 'Sitemap', 'Sitemap', 'Sitemap', 'Sitemap', 'Sitemap', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Sitemap</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:43:28', '2015-02-20 16:00:03'),
(7, 'Privacy Policy', 'Privacy Policy', 'Privacy Policy', 'Privacy Policy', 'Privacy Policy', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Privacy Policy</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:43:41', '2015-02-20 15:59:55'),
(8, 'Terms of Use', 'Terms of Use', 'Terms of Use', 'Terms of Use', 'Terms of Use', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Terms of Use</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:43:59', '2015-02-20 15:59:47'),
(9, 'Copyright Information', 'Copyright Information', 'Copyright Information', 'Copyright Information', 'Copyright Information', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Copyright Information</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:44:15', '2015-02-20 15:59:39'),
(10, 'Gallery', 'Gallery', 'Gallery', 'Gallery', 'Gallery', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Gallery</h1>\n\n<div class=\\\"clear\\\" id=\\\"gallery\\\">\n<ul>\n <li><a href=\\\"/public/img/site_content/gallery/large/1.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Science Lab\\\"><img alt=\\\"Science Lab\\\" src=\\\"/public/img/site_content/gallery/thumb/1.jpg\\\" /></a></li>\n <li><a href=\\\"/public/img/site_content/gallery/large/2.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Math Lab\\\"><img alt=\\\"Math Lab\\\" src=\\\"/public/img/site_content/gallery/thumb/2.jpg\\\" /></a></li>\n <li><a href=\\\"/public/img/site_content/gallery/large/3.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Class Room\\\"><img alt=\\\"Class Room\\\" src=\\\"/public/img/site_content/gallery/thumb/3.jpg\\\" /></a></li>\n <li><a href=\\\"/public/img/site_content/gallery/large/4.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Computer Lab\\\"><img alt=\\\"Computer Lab\\\" src=\\\"/public/img/site_content/gallery/thumb/4.jpg\\\" /></a></li>\n <li><a href=\\\"/public/img/site_content/gallery/large/5.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Library\\\"><img alt=\\\"Library\\\" src=\\\"/public/img/site_content/gallery/thumb/5.jpg\\\" /></a></li>\n <li><a href=\\\"/public/img/site_content/gallery/large/6.jpg\\\" rel=\\\"prettyPhoto[gallery1]\\\" title=\\\"Psychology Lab\\\"><img alt=\\\"Psychology Lab\\\" src=\\\"/public/img/site_content/gallery/thumb/6.jpg\\\" /></a></li>\n</ul>\n</div>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:44:51', '2015-02-21 21:50:35'),
(11, 'Results', 'Results', 'Results', 'Results', 'Results', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Results</h1>\n\n<p>...</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:45:05', '2015-02-20 15:59:15'),
(12, 'Staff', 'Staff', 'Staff', 'Staff', 'Staff', '<div class=\\\"wrapper row3\\\">\n<div class=\\\"clear\\\" id=\\\"container\\\">\n<h1>Staffs</h1>\n\n<table cellpadding=\\\"0\\\" cellspacing=\\\"0\\\" summary=\\\"Summary Here\\\">\n <thead>\n  <tr>\n   <th>S.N.</th>\n   <th>Name with<br />\n   Date of Birth<br />\n   Age</th>\n   <th>Attested<br />\n   photograph of<br />\n   the appointed<br />\n   staff</th>\n   <th>Whet<br />\n   her<br />\n   SC/ST<br />\n   /OBC/<br />\n   other<br />\n   Cate<br />\n   gory</th>\n   <th>Design<br />\n   ation</th>\n   <th>B.Ed.<br />\n   Yes/NO\n   <hr /> if yes<br />\n   %age of<br />\n   Marks</th>\n   <th>M.Ed.<br />\n   Yes/NO\n   <hr /> if yes<br />\n   %age of<br />\n   Marks</th>\n   <th>M.A.<br />\n   (Educat<br />\n   ion)<br />\n   Yes/NO\n   <hr /> if yes<br />\n   %age of<br />\n   Marks</th>\n   <th>Master&#39;s<br />\n   Degree<br />\n   in school<br />\n   subject<br />\n   Yes/No\n   <hr /> if yes<br />\n   %age of<br />\n   Marks &amp;<br />\n   specify<br />\n   the<br />\n   subject</th>\n   <th>Subject<br />\n   of<br />\n   teaching</th>\n   <th>Ph. D<br />\n   (Educat<br />\n   ion/<br />\n   Specify<br />\n   the<br />\n   subject)<br />\n   Yes/No</th>\n   <th>Passed UGC<br />\n   NET or<br />\n   equival<br />\n   ent<br />\n   Yes/No</th>\n   <th>Teachi<br />\n   ng<br />\n   Experie<br />\n   nce in<br />\n   Years</th>\n   <th>Teachi<br />\n   ngExperie<br />\n   nce in<br />\n   Recogn<br />\n   ized<br />\n   School/<br />\n   BEd.<br />\n   College<br />\n   (Enclos<br />\n   e<br />\n   experie<br />\n   nce<br />\n   certific<br />\n   ate<br />\n   from<br />\n   the<br />\n   Princip<br />\n   al)</th>\n   <th>Date of<br />\n   initial<br />\n   appoint<br />\n   ment<br />\n   and<br />\n   NCTE<br />\n   Regulat<br />\n   ion<br />\n   under<br />\n   which<br />\n   he or<br />\n   she<br />\n   was<br />\n   appoint<br />\n   ed</th>\n   <th>Joining<br />\n   Date</th>\n  </tr>\n </thead>\n <tbody>\n       <tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td><strong>I</strong></td>\n   <td colspan=\\\"15\\\"><strong>DETAILS OF TEACHING STAFF</strong></td>\n  </tr>\n  <tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td><strong>I(A)</strong></td>\n   <td colspan=\\\"15\\\"><strong>PRINCIPAL/HOD</strong></td>\n  </tr>\n  <tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td><strong>I</strong></td>\n   <td>Gyan Prakash Sharma<br />\n   30Dec1980<br />\n   34yrs.</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/gyan_prakash.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>HOD</td>\n   <td>Yes<br />\n   78.37%</td>\n   <td>&nbsp;</td>\n   <td>Yes<br />\n   55.60%</td>\n   <td>Com.<br />\n   64.80%</td>\n   <td>Com.</td>\n   <td>-</td>\n   <td>-</td>\n   <td>7yrs</td>\n   <td>7yrs</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td><strong>II.</strong></td>\n   <td colspan=\\\"15\\\"><strong>LECTURERS/TEACHING STAFF (AS PER NCTE NORMS)</strong></td>\n  </tr>\n  <tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>1</td>\n   <td>Chhavi Varshney<br />\n   05Oct1978<br />\n   34yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/chhavi.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   Math</td>\n   <td>Yes<br />\n   71.25%</td>\n   <td>&nbsp;</td>\n   <td>Yes<br />\n   61.60%</td>\n   <td>Msc<br />\n   Math<br />\n   55.40%</td>\n   <td>Maths</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>2</td>\n   <td>Shi Prakash Gaur<br />\n   01Jul1977<br />\n   37yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/shi_prakash.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   Science</td>\n   <td>Yes<br />\n   75.12%</td>\n   <td>Yes<br />\n   64.57%</td>\n   <td>&nbsp;</td>\n   <td>Msc<br />\n   Botony<br />\n   63.60%</td>\n   <td>Science</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>3</td>\n   <td>Rama Kumari<br />\n   o5July1984<br />\n   28yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/rama.jpg\\\" /></td>\n   <td>B.C.</td>\n   <td>Lect.<br />\n   English</td>\n   <td>Yes<br />\n   76.87%</td>\n   <td>Yes<br />\n   64%%</td>\n   <td>&nbsp;</td>\n   <td>M.A.<br />\n   English<br />\n   55.50%</td>\n   <td>English</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>4</td>\n   <td>Ranjana Sharma<br />\n   05Jul1978<br />\n   36yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/ranjana.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   Hindi</td>\n   <td>Yes<br />\n   78.50%</td>\n   <td>Yes<br />\n   62.40%</td>\n   <td>&nbsp;</td>\n   <td>M.A.<br />\n   Hindi<br />\n   61.40%</td>\n   <td>Hindi</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>5</td>\n   <td>Meenakshi Sharma<br />\n   01Sep1983<br />\n   31yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/meenakshi.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   S.S.T.</td>\n   <td>Yes<br />\n   72.80%</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>M.A.<br />\n   Sociology<br />\n   56.70%</td>\n   <td>Sociology</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>6</td>\n   <td>Neeta Sharma<br />\n   15Aug1977<br />\n   37yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/neetu.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   Music</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>M.A.<br />\n   Music<br />\n   63.30%</td>\n   <td>Music</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n  <tr>\n   <td>7</td>\n   <td>Arvind Prakash Gupta<br />\n   08July1980<br />\n   34yrs</td>\n   <td><img src=\\\"/public/img/site_content/staff_images/arvind.jpg\\\" /></td>\n   <td>Gen</td>\n   <td>Lect.<br />\n   Physics</td>\n   <td>Yes<br />\n   64.40%</td>\n   <td>Yes<br />\n   63.70%</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>Physical</td>\n   <td>-</td>\n   <td>-</td>\n   <td>&nbsp;</td>\n   <td>&nbsp;</td>\n   <td>22Feb15</td>\n   <td>01Jul15</td>\n  </tr>\n<tr><td colspan=\\\"16\\\"><>hr/></td></tr>\n </tbody>\n</table>\n\n<p>&nbsp;</p>\n\n<p>&nbsp;</p>\n</div>\n</div>', '1', '2015-02-20 08:45:42', '2015-02-21 18:11:13');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `id` int(11) UNSIGNED NOT NULL,
  `e_code` int(11) NOT NULL,
  `staffTypeId` tinyint(2) UNSIGNED DEFAULT '1',
  `username` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `firstName` varchar(255) NOT NULL,
  `middleName` varchar(255) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL,
  `joiningDate` date DEFAULT NULL,
  `leavingDate` date DEFAULT NULL,
  `profilePic` varchar(255) DEFAULT NULL,
  `login_otp` varchar(50) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `e_code`, `staffTypeId`, `username`, `password`, `email`, `name`, `firstName`, `middleName`, `lastName`, `gender`, `joiningDate`, `leavingDate`, `profilePic`, `login_otp`, `isActive`, `created`, `modified`) VALUES
(1, 85, 2, 'superadmin', 'e6e061838856bf47e1de730719fb2609', 'himanshu.goel@cbsl-india.com', 'Super Admin', 'Super', '', 'Admin', 'M', '2016-10-10', '2018-08-31', 'demo_1.jpg', '', '1', '2014-06-27 08:48:00', '2019-06-25 09:45:57'),
(2, 86, 2, 'admin', 'e6e061838856bf47e1de730719fb2609', 'admin.admin@gmail.com', 'Admin', 'Admin', '', '', 'M', '2015-04-29', NULL, 'demo_2.png', NULL, '1', '2014-07-06 09:25:26', '2018-06-21 15:03:38'),
(12, 12, 1, 'aman', 'e6e061838856bf47e1de730719fb2609', 'aman@gmail.com', 'Aman Singh', 'Aman', '', 'Singh', 'M', '2018-06-06', NULL, 'demo_12.png', '', '1', '2018-06-21 16:25:19', '2018-12-18 12:57:49'),
(13, 4, 3, 'peeyush', 'e6e061838856bf47e1de730719fb2609', 'peeyush@gmail.com', 'Peeyush Kumar', 'Peeyush', '', 'Kumar', 'M', '2018-06-01', NULL, '', NULL, '1', '2018-06-30 12:41:16', '2018-06-30 12:44:13'),
(14, 14, 1, 'ramesh', 'e6e061838856bf47e1de730719fb2609', 'ramesh@gmail.com', 'Ramesh Kumar', 'Ramesh', '', 'Kumar', 'M', '2018-07-01', NULL, 'demo_14.PNG', NULL, '1', '2018-07-12 15:42:25', '2018-08-07 16:33:56'),
(15, 15, 3, 'raman', 'e6e061838856bf47e1de730719fb2609', 'raman@gmail.com', NULL, 'Raman', '', 'Kumar', 'M', '2018-07-01', NULL, NULL, NULL, '1', '2018-07-13 11:00:25', '2018-07-13 11:00:25'),
(16, 16, 3, 'nikita', 'e6e061838856bf47e1de730719fb2609', 'nikita@gmail.com', NULL, 'Nikita', '', 'Singh', 'M', '2018-07-03', NULL, NULL, NULL, '1', '2018-07-14 10:13:41', '2018-07-14 10:13:41'),
(17, 17, 1, 'rakesh', 'e6e061838856bf47e1de730719fb2609', 'rakesh@gmail.com', 'Rakesh', 'Rakesh', '', '', 'M', '2018-07-01', NULL, '', '', '1', '2018-07-18 14:42:21', '2019-01-09 11:46:28'),
(18, 18, 3, 'naman', 'e6e061838856bf47e1de730719fb2609', 'naman@gmail.com', NULL, 'Naman', '', 'Kumar', 'M', '2018-07-01', NULL, NULL, NULL, '1', '2018-07-23 10:35:31', '2018-07-23 10:35:31'),
(19, 19, 1, 'ankita', 'e6e061838856bf47e1de730719fb2609', 'ankita01@gmail.com', 'Ankita Kumari', 'Ankita', '', 'Kumari', 'F', '2018-07-01', NULL, 'demo_19.PNG', NULL, '1', '2018-07-25 10:56:11', '2018-08-17 06:56:32'),
(20, 20, 3, 'abhishek', 'e6e061838856bf47e1de730719fb2609', 'abhi01@gmail.com', NULL, 'Abhishek', '', '', 'M', '2018-06-01', NULL, NULL, NULL, '1', '2018-07-28 13:10:16', '2018-07-28 13:10:16'),
(21, 21, 1, 'harry123', 'e6e061838856bf47e1de730719fb2609', 'harry@gmail.com', NULL, 'Harry', '', 'Potter', 'M', '2018-08-01', NULL, 'demo_21.jpg', NULL, '1', '2018-08-01 21:16:04', '2018-08-01 21:16:04'),
(22, 22, 2, 'himani', 'e6e061838856bf47e1de730719fb2609', 'himani@gmail.com', NULL, 'Himani', '', '', 'F', '2018-09-01', NULL, NULL, NULL, '1', '2018-08-02 12:42:40', '2018-08-02 12:42:40'),
(23, 23, 1, 'mathur', 'e6e061838856bf47e1de730719fb2609', 'mathur@gmail.com', NULL, 'Mathur', '', 'jee', 'M', '2018-08-07', NULL, 'demo_23.PNG', NULL, '1', '2018-08-07 16:45:06', '2018-08-07 16:45:06'),
(24, 24, 1, 'teststaff', 'e6e061838856bf47e1de730719fb2609', 'test@yahoo.com', 'Test Staff', 'Test', '', 'Staff', 'M', '2018-08-01', NULL, '', '', '1', '2018-08-13 14:45:21', '2018-11-29 11:22:09'),
(25, 25, 1, 'aman123', 'e6e061838856bf47e1de730719fb2609', 'aman987@gmail.com', 'Aman Kumar Singh', 'Aman', 'kumar', 'Singh', 'M', '2018-08-01', NULL, 'demo_25.PNG', NULL, '1', '2018-08-14 12:37:52', '2018-08-14 12:55:45'),
(26, 26, 3, 'kishore', 'e6e061838856bf47e1de730719fb2609', 'kishore@gmail.com', NULL, 'Kishore', '', 'Kumar', 'M', '2018-07-01', NULL, NULL, NULL, '1', '2018-08-20 13:04:42', '2018-08-20 13:04:42'),
(27, 27, 1, 'nitika', 'e6e061838856bf47e1de730719fb2609', 'nitika001@gmail.com', NULL, 'Nitika', '', 'Kumari', 'F', '2018-08-01', NULL, NULL, NULL, '1', '2018-08-31 15:24:22', '2018-08-31 15:24:22'),
(28, 28, 1, 'nishita001', 'e6e061838856bf47e1de730719fb2609', 'nishita@gmail.com', 'Nishita Singh', 'Nishita', '', 'Singh', 'F', '2018-08-03', NULL, '', NULL, '1', '2018-08-31 15:25:53', '2018-08-31 16:30:34'),
(29, 83, 1, 'nimita001', 'e6e061838856bf47e1de730719fb2609', 'nimita004@gmail.com', 'Nimita Kumari', 'Nimita', '', 'Kumari', 'M', '2018-08-01', NULL, '', '', '1', '2018-08-31 16:01:58', '2018-12-17 18:15:01'),
(30, 30, 1, 'arvind01', 'e6e061838856bf47e1de730719fb2609', 'arvind@gmail.com', NULL, 'Arvind', '', 'Kumar', 'M', '2018-10-01', NULL, NULL, NULL, '1', '2018-09-13 09:47:58', '2018-09-13 09:47:58'),
(31, 31, 1, 'demostaff', 'e6e061838856bf47e1de730719fb2609', 'demo_staff@demo.com', 'Demo Staff', 'Demo', '', 'Staff', 'M', '2018-10-21', NULL, '', NULL, '1', '2018-10-21 14:36:24', '2018-10-21 15:42:17'),
(32, 32, 1, 'ashish', 'e6e061838856bf47e1de730719fb2609', 'ashishkumar@gmail.com', 'Ashish Kumar', 'Ashish', '', 'Kumar', 'M', '2018-10-10', NULL, '', NULL, '1', '2018-10-22 15:28:46', '2018-10-23 16:01:19'),
(33, 33, 2, 'anish', 'e6e061838856bf47e1de730719fb2609', 'anish@gmail.com', NULL, 'Anish', '', '', 'M', '2018-10-01', NULL, NULL, NULL, '1', '2018-10-23 10:26:35', '2018-10-23 10:26:35'),
(34, 34, 1, 'tech123', 'e6e061838856bf47e1de730719fb2609', 'testing@staff.com', NULL, 'Testing', '', 'Staff', 'M', '2018-10-25', NULL, NULL, NULL, '1', '2018-10-25 05:32:05', '2018-10-25 05:32:05'),
(35, 35, 1, 'teacher', 'e6e061838856bf47e1de730719fb2609', 'teacher@teacher.com', 'Tech Teacher', 'Tech', '', 'Teacher', 'M', '2018-10-25', NULL, '', NULL, '1', '2018-10-25 05:41:49', '2018-10-26 10:13:09'),
(36, 36, 3, 'shyam', 'e6e061838856bf47e1de730719fb2609', 'shyamkamal0158@gmail.com', NULL, 'Shyam', '', 'Kamal', 'M', '2018-04-02', NULL, NULL, NULL, '1', '2018-11-02 09:57:52', '2018-11-02 09:57:52'),
(37, 37, 2, 'aakriti01', 'e6e061838856bf47e1de730719fb2609', 'aakritikumari@gmail.com', 'Aakriti Kumari', 'Aakriti', '', 'Kumari', 'M', '2018-11-01', NULL, 'demo_37.jpg', '1747', '1', '2018-11-26 10:45:25', '2018-11-26 14:20:32'),
(38, 38, 1, 'testing098', 'e6e061838856bf47e1de730719fb2609', 'testing098@gmail.com', NULL, 'Testing', '', 'User', 'M', '2018-11-02', NULL, NULL, NULL, '1', '2018-11-29 11:28:12', '2018-11-29 11:28:12'),
(39, 39, 2, 'fcgf', 'e6e061838856bf47e1de730719fb2609', 'hgjg@gmail.com', NULL, 'fcgf', '', 'ghg', 'M', '2018-11-01', NULL, NULL, NULL, '0', '2018-11-29 14:41:03', '2018-11-29 14:41:03'),
(40, 40, 1, 'hemant0099', 'e6e061838856bf47e1de730719fb2609', 'nupurshrivastava1601@gmail.com', NULL, 'Hemant', '', 'Kumar', 'M', '2018-11-02', NULL, NULL, NULL, '1', '2018-12-03 10:01:30', '2018-12-03 10:01:30'),
(41, 41, 1, 'rishijha009', 'e6e061838856bf47e1de730719fb2609', 'rishijha@gmail.com', NULL, 'Rishi', '', 'Jha', 'M', '2018-11-02', NULL, NULL, NULL, '1', '2018-12-03 12:58:50', '2018-12-03 12:58:50'),
(42, 42, 1, 'ankit7587', 'e6e061838856bf47e1de730719fb2609', 'ankit.kumar001@gmail.com', 'Ankit Kumar', 'Ankit', '', 'Kumar', 'M', '2019-02-01', NULL, '', '', '0', '2018-12-04 11:17:57', '2018-12-09 18:07:05'),
(43, 43, 2, 'aman3687', 'e6e061838856bf47e1de730719fb2609', 'nupur16sinha01@gmail.com', 'Aman Kumar', 'Aman', '', 'Kumar', 'M', '2018-12-02', NULL, 'demo_43.jpg', '', '0', '2018-12-09 12:41:59', '2018-12-09 12:44:09'),
(44, 44, 2, 'aman8697', 'e6e061838856bf47e1de730719fb2609', 'nupurkumari009@gmail.com', NULL, 'Aman', '', 'Kumar', 'M', '2018-12-02', NULL, NULL, NULL, '0', '2018-12-09 12:42:19', '2018-12-09 12:42:19'),
(45, 82, 1, 'staff3964', 'e6e061838856bf47e1de730719fb2609', 'peeyush.kumar@gmail.com', 'Staff', 'Staff', '', '', 'M', '2018-12-01', NULL, '', '', '1', '2018-12-09 18:08:07', '2018-12-17 18:14:35'),
(46, 46, 1, 'umd5943', 'e6e061838856bf47e1de730719fb2609', 'ttt@eee.com', NULL, 'Umd', 'Test', 'Nms', 'M', '2018-12-02', NULL, NULL, NULL, '1', '2018-12-09 20:48:22', '2018-12-09 20:48:22'),
(47, 47, 1, 'nupur3651', 'e6e061838856bf47e1de730719fb2609', 'nupursinha052@gmail.com', NULL, 'Nupur', '', 'Sinha', 'F', '2018-11-29', NULL, NULL, NULL, '1', '2018-12-09 21:51:48', '2018-12-09 21:51:48'),
(48, 77, 1, 'mahesh9247', 'e6e061838856bf47e1de730719fb2609', 'sudhirgautam302@gmail.com', 'Mahesh Kumar', 'Mahesh', '', 'Kumar', 'M', '2018-12-01', NULL, 'demo_48.jpg', '', '1', '2018-12-10 11:04:14', '2018-12-10 14:18:51'),
(49, 84, 1, 'sudhir5599', 'e6e061838856bf47e1de730719fb2609', 'sudhir.kumar@gmail.com', NULL, 'Sudhir', '', 'Kumar', 'M', '2018-12-01', NULL, NULL, NULL, '1', '2018-12-10 14:32:13', '2018-12-10 14:32:13'),
(50, 78, 2, 'kunal9199', 'e6e061838856bf47e1de730719fb2609', 'kunal.singh@cbsl-india.com', 'Kunal Singh', 'Kunal', '', 'Singh', 'M', '2018-12-03', NULL, '', '2571', '1', '2018-12-13 11:55:28', '2018-12-13 15:45:17'),
(53, 76, 1, 'himanshu5140', 'b6b6e207e6f1d61caf98f0a5cbd7042d', 'himanshu.goel1@cbsl-india.com', 'Himanshu', 'Himanshu', '', '', 'M', '2018-02-05', NULL, '', '2571', '1', '2018-12-17 12:08:34', '2019-01-21 09:41:37'),
(56, 81, 1, 'wd9269', '4e2cbf8b90d7780fd1453bc391a1fe31', 'abcd@gmail.com', NULL, 'wd', '', '', 'M', '2019-01-17', NULL, 'demo_56.jpg', NULL, '1', '2019-01-24 11:05:39', '2019-01-24 11:05:39'),
(57, 80, 1, 'as7182', '75ad2463a711ca3947538c973b3ec445', 'abcd1@gmail.com', NULL, 'as', '', '', 'M', '2019-01-19', NULL, NULL, NULL, '1', '2019-01-24 11:08:00', '2019-01-24 11:08:00'),
(58, 75, 1, 'a6165', '8ff38c7b9fdab93ae56c48e3429abcd8', 'a@abcd.com', NULL, 'a', 'a', 'a', 'M', '2019-01-03', NULL, NULL, NULL, '1', '2019-01-30 15:06:51', '2019-01-30 15:06:51'),
(59, 89, 1, 'a2099', 'bc190473117b7c33307c62d1c41ead56', 'acb@abcd.com', NULL, 'a', 'a', 'aa', 'M', '2019-01-08', NULL, NULL, NULL, '1', '2019-01-30 15:13:48', '2019-01-30 15:13:48'),
(60, 88, 1, 'a1802', '7e7b5db80c926f929ea81f062b21cca0', 'a1@abcd.com', NULL, 'a', 'a', 'a', 'M', '2019-01-15', NULL, NULL, NULL, '1', '2019-01-30 15:14:23', '2019-01-30 15:14:23'),
(61, 87, 1, 'a9281', '9ffdf48dbe70f57f510b10edfb238ba6', 'him3335@gmail.com', NULL, 'a', 'a', 'a', 'M', '2019-01-31', NULL, NULL, NULL, '1', '2019-02-01 14:19:44', '2019-02-01 14:19:44'),
(62, 79, 1, 'a4179', '92cfd0961a4010fb2f980510a3c3a212', 'abc@demo.com', 'A A A', 'a', 'a', 'a', 'M', '2019-01-30', NULL, 'demo_62.jpg', '', '1', '2019-02-02 14:01:05', '2019-02-02 14:02:08');

-- --------------------------------------------------------

--
-- Table structure for table `staff_education_details`
--

CREATE TABLE `staff_education_details` (
  `id` int(11) UNSIGNED NOT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `educationId` int(11) UNSIGNED DEFAULT NULL,
  `educationMediumId` tinyint(2) UNSIGNED DEFAULT NULL,
  `educationSpecializationId` int(11) UNSIGNED DEFAULT NULL,
  `educationSpecialization` varchar(100) DEFAULT NULL,
  `educationUniversityId` int(11) UNSIGNED DEFAULT NULL,
  `educationUniversity` varchar(100) DEFAULT NULL,
  `passingYear` smallint(5) UNSIGNED DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_education_details`
--

INSERT INTO `staff_education_details` (`id`, `staffId`, `educationId`, `educationMediumId`, `educationSpecializationId`, `educationSpecialization`, `educationUniversityId`, `educationUniversity`, `passingYear`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 21, 1, 0, NULL, '', NULL, '', 0, 0, '1', '2018-08-01 21:34:00', '2018-08-01 21:34:00'),
(2, 28, 1, 0, NULL, 'bgf', NULL, 'fg', 1956, 0, '1', '2018-08-31 16:46:01', '2018-08-31 16:46:01'),
(3, 32, 5, 0, NULL, 'ECE', NULL, 'CBSE', 2007, 1, '1', '2018-10-22 17:25:51', '2018-10-22 17:25:51'),
(4, 32, 4, 0, NULL, 'Test', NULL, 'Test', 1979, 0, '1', '2018-10-22 17:25:51', '2018-10-22 17:25:51'),
(5, 32, 4, 0, NULL, '', NULL, '', 0, 0, '1', '2018-10-23 10:01:44', '2018-10-23 10:01:44'),
(6, 32, 1, 0, NULL, '', NULL, '', 1952, 0, '1', '2018-10-23 10:08:33', '2018-10-23 10:08:33'),
(7, 32, 1, 0, NULL, '', NULL, '', 0, 0, '1', '2018-10-23 10:12:16', '2018-10-23 10:12:16'),
(8, 32, 1, 0, NULL, 'JKJ', NULL, 'NHK', 1954, 0, '1', '2018-10-23 10:21:19', '2018-10-23 10:21:19'),
(9, 33, 1, 0, NULL, 'ece', NULL, 'cbse', 2008, 7, '1', '2018-10-23 13:04:17', '2018-10-23 13:04:17'),
(10, 32, 5, 0, NULL, '', NULL, '', 0, 0, '1', '2018-10-23 16:01:29', '2018-10-23 16:01:29'),
(11, 12, 4, 1, NULL, 'Information Technology', NULL, 'Kurukshetra', 2018, 2, '1', '2018-11-26 10:22:03', '2018-12-24 13:09:05'),
(12, 37, 1, 1, NULL, 'english', NULL, 'cbse', 0, 1, '1', '2018-11-26 11:00:49', '2018-11-26 12:45:07'),
(13, 40, 1, 1, NULL, '', NULL, '', 2016, 0, '1', '2018-12-03 10:07:50', '2018-12-03 10:07:50'),
(14, 42, 1, 1, NULL, '', NULL, '', 0, 0, '1', '2018-12-04 11:21:02', '2018-12-04 11:21:02');

-- --------------------------------------------------------

--
-- Table structure for table `staff_od_map`
--

CREATE TABLE `staff_od_map` (
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `odId` tinyint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_od_map`
--

INSERT INTO `staff_od_map` (`staffId`, `odId`) VALUES
(0, 2),
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 10),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(2, 12),
(3, 2),
(4, 2),
(5, 5),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 5),
(12, 6),
(12, 7),
(12, 19),
(13, 4),
(14, 7),
(15, 5),
(16, 5),
(17, 5),
(17, 7),
(18, 2),
(19, 5),
(19, 7),
(20, 7),
(21, 7),
(22, 2),
(23, 3),
(23, 8),
(24, 2),
(24, 4),
(25, 7),
(25, 21),
(26, 11),
(27, 2),
(28, 2),
(28, 6),
(29, 2),
(30, 2),
(30, 3),
(30, 6),
(31, 7),
(32, 2),
(32, 3),
(33, 2),
(34, 7),
(34, 18),
(35, 7),
(36, 2),
(36, 3),
(36, 4),
(36, 5),
(36, 6),
(36, 7),
(36, 8),
(36, 9),
(36, 10),
(36, 11),
(36, 12),
(36, 13),
(36, 14),
(36, 15),
(36, 16),
(36, 17),
(36, 18),
(36, 19),
(36, 20),
(36, 21),
(36, 22),
(36, 23),
(36, 24),
(37, 2),
(38, 14),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 24),
(44, 24),
(45, 2),
(46, 2),
(46, 3),
(46, 6),
(46, 7),
(47, 2),
(48, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 7),
(54, 2),
(55, 2),
(56, 2),
(57, 2),
(58, 2),
(60, 2),
(61, 2),
(62, 2);

-- --------------------------------------------------------

--
-- Table structure for table `staff_personal_details`
--

CREATE TABLE `staff_personal_details` (
  `id` int(11) UNSIGNED NOT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `fatherFirstName` varchar(20) DEFAULT NULL,
  `fatherMiddleName` varchar(20) DEFAULT NULL,
  `fatherLastName` varchar(20) DEFAULT NULL,
  `fatherName` varchar(100) DEFAULT NULL,
  `motherFirstName` varchar(20) DEFAULT NULL,
  `motherMiddleName` varchar(20) DEFAULT NULL,
  `motherLastName` varchar(20) DEFAULT NULL,
  `motherName` varchar(100) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL COMMENT 'M=>Male, F=>Female',
  `mobileNumber` varchar(15) DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL,
  `maritalStatus` tinyint(2) DEFAULT NULL COMMENT '1=>Single 2=>married',
  `bloodGroup` varchar(10) DEFAULT '0',
  `weight` varchar(10) DEFAULT '0',
  `height` varchar(10) DEFAULT '0',
  `aadharNo` varchar(16) DEFAULT '0',
  `permanentAddress1` varchar(100) DEFAULT NULL,
  `permanentAddress2` varchar(100) DEFAULT NULL,
  `permanentAddressCountryId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressStateId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressDistrictId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressOtherDistirct` varchar(20) DEFAULT NULL,
  `permanentAddressCountryCode` varchar(5) DEFAULT NULL,
  `permanentAddressStdCode` varchar(7) DEFAULT NULL,
  `permanentAddressPhoneNumber` varchar(10) DEFAULT NULL,
  `permanentAddressMobileNumber` varchar(15) DEFAULT NULL,
  `caSaPa` tinyint(1) DEFAULT '0' COMMENT 'correspondance address same as permanent address',
  `correspondenceAddress1` varchar(100) DEFAULT NULL,
  `correspondenceAddress2` varchar(100) DEFAULT NULL,
  `correspondanceAddressCountryId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressStateId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressDistrictId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressOtherDistirct` varchar(20) DEFAULT NULL,
  `correspondenceAddressCountryCode` varchar(5) DEFAULT NULL,
  `correspondenceAddressStdCode` varchar(7) DEFAULT NULL,
  `correspondenceAddressPhoneNumber` varchar(10) DEFAULT NULL,
  `correspondenceAddressMobileNumber` varchar(15) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_personal_details`
--

INSERT INTO `staff_personal_details` (`id`, `staffId`, `fatherFirstName`, `fatherMiddleName`, `fatherLastName`, `fatherName`, `motherFirstName`, `motherMiddleName`, `motherLastName`, `motherName`, `gender`, `mobileNumber`, `dateOfBirth`, `maritalStatus`, `bloodGroup`, `weight`, `height`, `aadharNo`, `permanentAddress1`, `permanentAddress2`, `permanentAddressCountryId`, `permanentAddressStateId`, `permanentAddressDistrictId`, `permanentAddressOtherDistirct`, `permanentAddressCountryCode`, `permanentAddressStdCode`, `permanentAddressPhoneNumber`, `permanentAddressMobileNumber`, `caSaPa`, `correspondenceAddress1`, `correspondenceAddress2`, `correspondanceAddressCountryId`, `correspondenceAddressStateId`, `correspondenceAddressDistrictId`, `correspondenceAddressOtherDistirct`, `correspondenceAddressCountryCode`, `correspondenceAddressStdCode`, `correspondenceAddressPhoneNumber`, `correspondenceAddressMobileNumber`, `created`, `modified`) VALUES
(1, 16, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-07-14 10:13:45', '2018-07-14 10:13:45'),
(2, 18, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-07-23 10:35:37', '2018-07-23 10:35:37'),
(3, 19, '', '', '', '', '', '', '', '', NULL, '', '2018-12-04', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-07-25 10:56:20', '2018-12-03 11:59:43'),
(4, 21, 'James', '', 'potter', 'James Potter', 'Lily', '', 'evans', 'Lily Evans', NULL, '', '0000-00-00', 1, 'AB Positiv', '82', '175', '123123123123', '4 private drive', '', 1, 11, 43696, '', '', '', '', '', 1, '', '', 0, 0, 0, '', '', '', '', '', '2018-08-01 21:29:44', '2018-08-01 21:29:44'),
(5, 1, '', '', '', '', '', '', '', '', NULL, '', '2018-08-22', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-08-17 06:07:32', '2018-09-15 16:21:20'),
(6, 28, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-08-31 16:30:41', '2018-08-31 16:30:41'),
(7, 32, 'Aman', '', '', 'Aman', 'Anita', '', '', 'Anita', NULL, '9898897887', '2009-10-08', 1, 'B+', '45', '105', '121245478585', 'test', 'test', 1, 10, 41250, '', '', '', '', '8978787978', 1, '', '', 0, 0, 0, '', '', '', '', '', '2018-10-22 16:28:31', '2018-10-23 16:01:22'),
(8, 33, 'Abhay', '', '', 'Abhay', 'Anita', '', '', 'Anita', NULL, '8945984985', '1993-10-01', 1, '', '45', '105', '9999999999999999', 'B block', 'First Street', 1, 10, 45068, '', '57562', '678', '7666666666', '7888888887', 1, '', '', 0, 0, 0, '', '', '', '', '', '2018-10-23 10:32:50', '2018-10-23 12:33:31'),
(9, 35, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-10-26 10:13:26', '2018-10-26 10:13:26'),
(10, 12, '', '', '', '', '', '', '', '', NULL, '', '0000-00-00', 1, '', '', '', '', 'Delhi', 'JDAShjsd', 1, 10, 46565, '', '1234', '12', '123464864', '9874563210', 1, 'Delhi', 'JDAShjsd', 1, 10, 0, '', '1234', '12', '123464864', '9874563210', '2018-10-27 11:00:39', '2018-11-29 11:21:44'),
(11, 37, 'Abc', '', '', 'Abc', 'A', '', '', 'A', NULL, '9871856589', '2018-11-06', 1, 'B+', '60', '12', '56666656565', 'test', 'testing', 1, 10, 49271, '', '91', '23', '4657767', '9875461232', 1, 'test', 'testing', 1, 10, 0, '', '91', '23', '4657767', '9875461232', '2018-11-26 11:00:17', '2018-11-26 11:00:28'),
(12, 24, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', '', '', 1, 0, 0, '', '', '', '', '', 0, '', '', 1, 0, 0, '', '', '', '', '', '2018-11-29 11:22:12', '2018-11-29 11:22:12'),
(13, 40, '', '', '', NULL, '', '', '', NULL, NULL, '', '0000-00-00', 1, '', '', '', '', 'B block', 'Abc', 1, 10, 46411, '', '91', '098', '4152545', '9874547898', 1, 'B block', 'Abc', 1, 10, 0, '', '91', '098', '4152545', '9874547898', '2018-12-03 10:07:02', '2018-12-03 10:07:02'),
(14, 42, 'test', '', '', 'Test', 'test', '', '', 'Test', NULL, '8989898989', '2018-12-01', 1, 'B+', '52', '52', '987878787874', 'Testing', 'Testing', 1, 10, 45790, '', '', '', '', '9898989874', 1, 'Testing', 'Testing', 1, 10, 0, '', '', '', '', '9898989874', '2018-12-04 11:19:52', '2018-12-04 11:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `staff_salary`
--

CREATE TABLE `staff_salary` (
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `salaryComponentId` tinyint(2) UNSIGNED DEFAULT NULL,
  `month` tinyint(2) UNSIGNED DEFAULT NULL,
  `year` smallint(4) UNSIGNED DEFAULT NULL,
  `declaredAmount` float(9,2) UNSIGNED DEFAULT NULL,
  `amount` float(9,2) UNSIGNED DEFAULT NULL,
  `presentDayCount` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `staff_salary_components`
--

CREATE TABLE `staff_salary_components` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isDeductable` enum('0','1') DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `staff_salary_components`
--

INSERT INTO `staff_salary_components` (`id`, `name`, `flow`, `isDeductable`, `isActive`, `created`, `modified`) VALUES
(1, 'Variable / Fixed Component', 1, '0', '1', '2018-07-13 11:22:42', '2018-07-13 14:08:46'),
(2, 'basic Pay', 2, '0', '1', '2019-02-18 15:53:01', '2019-02-18 15:53:01'),
(3, 'pf', 1, '1', '1', '2019-02-18 15:54:17', '2019-02-18 15:54:17'),
(4, 'party', 2, '1', '1', '2019-02-18 15:54:32', '2019-02-18 15:54:32');

-- --------------------------------------------------------

--
-- Table structure for table `staff_salary_declared`
--

CREATE TABLE `staff_salary_declared` (
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `salaryComponentId` tinyint(2) UNSIGNED DEFAULT NULL,
  `componentAmount` float(9,2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `staff_salary_declared`
--

INSERT INTO `staff_salary_declared` (`staffId`, `salaryComponentId`, `componentAmount`, `createdBy`, `created`, `modified`) VALUES
(34, 1, 5000.00, 1, '2019-02-18 15:54:47', '2019-02-18 15:54:47'),
(34, 2, 1500.00, 1, '2019-02-18 15:54:47', '2019-02-18 15:54:47'),
(34, 3, 200.00, 1, '2019-02-18 15:54:47', '2019-02-18 15:54:47'),
(34, 4, 150.00, 1, '2019-02-18 15:54:47', '2019-02-18 15:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `staff_subject_specialization`
--

CREATE TABLE `staff_subject_specialization` (
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `subjectId` tinyint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_subject_specialization`
--

INSERT INTO `staff_subject_specialization` (`staffId`, `subjectId`) VALUES
(2, 1),
(2, 2),
(21, 1),
(31, 1),
(31, 2),
(31, 4),
(33, 1),
(33, 2),
(32, 2),
(37, 1),
(37, 2);

-- --------------------------------------------------------

--
-- Table structure for table `staff_type`
--

CREATE TABLE `staff_type` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `staff_type`
--

INSERT INTO `staff_type` (`id`, `name`, `isActive`, `created`, `modified`) VALUES
(1, 'Faculty', '1', '2016-09-27 11:30:11', '2016-09-27 11:30:11'),
(2, 'Management', '1', '2016-09-27 11:30:11', '2016-09-27 11:30:11'),
(3, 'Employee', '1', '2016-09-27 11:30:11', '2016-09-27 11:30:11');

-- --------------------------------------------------------

--
-- Table structure for table `staff_work_experiences`
--

CREATE TABLE `staff_work_experiences` (
  `id` int(11) UNSIGNED NOT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `employerName` varchar(100) DEFAULT NULL,
  `monthFrom` varchar(2) DEFAULT NULL,
  `yearFrom` varchar(4) DEFAULT NULL,
  `monthTo` varchar(2) DEFAULT NULL,
  `yearTo` varchar(4) DEFAULT NULL,
  `isPresentEmployer` enum('0','1') DEFAULT '0' COMMENT '0=>No,1=>Yes',
  `designation` varchar(50) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `jobProfile` text,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff_work_experiences`
--

INSERT INTO `staff_work_experiences` (`id`, `staffId`, `employerName`, `monthFrom`, `yearFrom`, `monthTo`, `yearTo`, `isPresentEmployer`, `designation`, `flow`, `jobProfile`, `isActive`, `created`, `modified`) VALUES
(1, 21, 'TCS', '0', '1992', '04', '2018', '0', 'Trainer', 1, 'staff training', '1', '2018-08-01 21:37:16', '2018-08-01 21:37:28'),
(2, 32, 'tesr', '02', '2002', '01', '1972', '0', 'ssss', 178, '2wef', '1', '2018-10-22 17:26:11', '2018-10-23 16:00:31');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) UNSIGNED NOT NULL,
  `countryId` smallint(6) UNSIGNED NOT NULL,
  `name` varchar(45) NOT NULL DEFAULT '',
  `Code` varchar(8) NOT NULL,
  `isActive` enum('0','1') NOT NULL DEFAULT '1',
  `ADM1Code` char(4) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `countryId`, `name`, `Code`, `isActive`, `ADM1Code`, `created`, `modified`) VALUES
(1, 1, 'Andaman and Nicobar Islands', 'ANI', '1', '', '0000-00-00 00:00:00', '2019-01-10 11:18:32'),
(2, 1, 'Andhra Pradesh', 'AP', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, 1, 'Arunachal Pradesh', 'AP', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 1, 'Assam', 'AS', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(5, 1, 'Bihar', 'BH', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(6, 1, 'Chandigarh', 'CH', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(7, 1, 'Chhattisgarh', 'CH', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(8, 1, 'Dadra and Nagar Haveli', 'DDN', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(9, 1, 'Daman and Diu', 'DD', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(10, 1, 'Delhi', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 1, 'Goa', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 1, 'Gujarat', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(13, 1, 'Haryana', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(14, 1, 'Himachal Pradesh', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(15, 1, 'Jammu and Kashmir', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(16, 1, 'Jharkhand', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(17, 1, 'Karnataka', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 1, 'Kerala', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(20, 1, 'Lakshadweep', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(21, 1, 'Madhya Pradesh', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(22, 1, 'Maharashtra', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(23, 1, 'Manipur', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(24, 1, 'Meghalaya', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(25, 1, 'Mizoram', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(26, 1, 'Nagaland', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(27, 1, 'Narora', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(28, 1, 'Natwar', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(29, 1, 'Odisha', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(31, 1, 'Pondicherry', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 1, 'Punjab', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(33, 1, 'Rajasthan', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(34, 1, 'Sikkim', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(35, 1, 'Tamil Nadu', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(36, 1, 'Telangana', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(37, 1, 'Tripura', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(38, 1, 'Uttar Pradesh', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(39, 1, 'Uttarakhand', '', '1', '', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(40, 1, 'test', '', '1', '', '2019-01-10 11:23:28', '2019-01-10 11:23:28');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) UNSIGNED NOT NULL,
  `srId` int(11) UNSIGNED NOT NULL COMMENT 'sr no,scholer''s register no',
  `academicYearId` tinyint(2) UNSIGNED DEFAULT '0',
  `admissionYearId` tinyint(2) UNSIGNED DEFAULT '0',
  `new_old` varchar(5) NOT NULL,
  `rollNo` smallint(3) UNSIGNED DEFAULT '0',
  `username` varchar(20) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `firstName` varchar(50) NOT NULL,
  `middleName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL COMMENT 'M=>Male, F=>Female',
  `boardId` tinyint(2) UNSIGNED DEFAULT '0',
  `classId` tinyint(2) UNSIGNED DEFAULT NULL,
  `sectionId` tinyint(2) UNSIGNED DEFAULT NULL,
  `registrationNo` varchar(50) DEFAULT NULL,
  `enrollmentNo` varchar(50) DEFAULT NULL,
  `profilePic` varchar(255) DEFAULT NULL,
  `tcGenerated` enum('0','1') DEFAULT '0',
  `religion_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `login_otp` varchar(50) DEFAULT NULL,
  `password_tmp` varchar(20) NOT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `srId`, `academicYearId`, `admissionYearId`, `new_old`, `rollNo`, `username`, `password`, `email`, `name`, `firstName`, `middleName`, `lastName`, `gender`, `boardId`, `classId`, `sectionId`, `registrationNo`, `enrollmentNo`, `profilePic`, `tcGenerated`, `religion_id`, `category_id`, `house_id`, `login_otp`, `password_tmp`, `isActive`, `created`, `modified`) VALUES
(1, 1, 1, 1, 'new', 1, 'riya1610', 'c4ca4238a0b923820dcc509a6f75849b', 'soft.qa1@cbsl-inida.com', 'Riya Kumari', 'Riya', '', 'Kumari', 'F', 0, 1, 1, 'E20181206-01-390958', 'sc1', NULL, '0', 1, 1, 1, '', '', '1', '2018-12-06 12:23:50', '2018-12-13 17:31:42'),
(2, 2, 1, 1, 'new', 2, 'ravi1978', 'e6e061838856bf47e1de730719fb2609', 'soft.qa2@cbsl-india.com', 'Ravi Kumar', 'Ravi', '', 'Kumar', 'M', 0, 4, 1, 'F20181207-04-137730', '02', NULL, '0', 1, 1, 1, NULL, '', '1', '0000-00-00 00:00:00', '2018-12-07 16:04:13'),
(3, 3, 1, 1, 'new', 3, 'sudhir4508', 'e6e061838856bf47e1de730719fb2609', 'sudhir.kumar@ams-espl.com', 'Sudhir Kumar', 'Sudhir', '', 'Kumar', 'M', 0, 4, 1, 'F20181207-04-954537', '3', NULL, '0', 1, 1, 1, NULL, '', '1', '2018-12-07 16:16:32', '2018-12-07 16:16:32'),
(4, 4, 1, 1, 'new', 4, 'ranjan8313', 'e6e061838856bf47e1de730719fb2609', 'peeyush.kumar@ams-espl.com', 'Ranjan Kumar', 'Ranjan', '', 'Kumar', 'M', 0, 1, 1, 'F20181207-01-230788', '4', NULL, '0', 2, 1, 1, NULL, '', '1', '2018-12-07 16:56:26', '2018-12-07 16:56:26'),
(5, 5, 1, 1, 'new', 5, 'sushant6191', 'e6e061838856bf47e1de730719fb2609', 'nupursinha052@gmail.com', 'Sushant Kumar', 'Sushant', '', 'Kumar', 'M', 0, 7, 1, 'F20181207-07-795200', '5', '', '0', 1, 1, 1, '', '', '1', '0000-00-00 00:00:00', '2018-12-09 18:08:42'),
(6, 6, 1, 1, 'new', 6, 'shekhar4861', 'e6e061838856bf47e1de730719fb2609', 'sekharkumar@gmail.com', 'Shekhar Kumar', 'Shekhar', '', 'Kumar', 'M', 0, 4, 2, 'G20181208-04-933894', '6', 'demo_6.jpg', '0', 1, 1, 1, '', '', '1', '2018-12-08 11:28:56', '2018-12-09 20:01:45'),
(7, 1234, 1, 1, 'new', 33, 'himanshu4733', '9170cdd0dc5db83f3d11993145d2b121', 'himanshu3335@gmail.com', 'Himanshu', 'HImanshu', '', '', 'M', 0, 2, 2, 'B20181217-01-410621', '2', 'demo_7.jpg', '0', 1, 1, 1, '', '780632', '1', '2018-12-17 09:56:55', '2019-02-14 14:37:47'),
(9, 1235, 1, 1, 'new', 33, 'himanshu8679', '5008ad075616c039710b826581c9623e', 'himanshu@abcd.com', 'Himanshu', 'HImanshu', '', '', 'M', 0, 1, 1, 'B20181217-01-881071', '2', NULL, '0', 1, 1, 1, '', '796325', '1', '2018-12-17 09:59:52', '2019-02-02 09:56:27'),
(10, 1236, 1, 1, 'new', 33, 'himanshu7694', '01d9fabbd7556d39225ee48f8f078132', 'himanshu@2abcd.com', 'Himanshu', 'HImanshu', '', '', 'M', 0, 1, 2, 'B20181217-01-594607', '2', NULL, '0', 1, 1, 1, '', '400131', '1', '2018-12-17 10:00:25', '2019-02-05 12:35:15'),
(11, 1237, 1, 1, 'new', 22, 'ds3712', '7e84a03e1d0048de119634261e004766', 'himanshu.goe22l@cbsl-india.com', 'Ds Ds Ds', 'ds', 'ds', 'ds', 'M', 0, 1, 6, '1237', '2', '', '0', 2, 2, 1, '', '781886', '1', '2018-12-24 12:25:05', '2019-01-29 10:17:01'),
(14, 1238, 2, 2, 'new', 1, 'dsarfwerf6248', '36cca7cd6174d71da71d1a4ccee35fc9', 'abcd@gmail.com', 'Dsarfwerf', 'DSARFWERF', '', '', 'M', 0, 2, 2, '1238', '1', '', '1', 1, 1, 1, '', '614762', '1', '2019-01-07 13:01:33', '2019-02-04 15:51:02');

-- --------------------------------------------------------

--
-- Table structure for table `students_history`
--

CREATE TABLE `students_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `srId` int(11) UNSIGNED NOT NULL COMMENT 'sr no,scholer''s register no',
  `academicYearId` tinyint(2) UNSIGNED DEFAULT '0',
  `admissionYearId` tinyint(2) UNSIGNED DEFAULT '0',
  `rollNo` smallint(3) UNSIGNED DEFAULT '0',
  `username` varchar(20) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `firstName` varchar(50) NOT NULL,
  `middleName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `gender` enum('M','F') DEFAULT NULL COMMENT 'M=>Male, F=>Female',
  `boardId` tinyint(2) UNSIGNED DEFAULT '0',
  `classId` tinyint(2) UNSIGNED DEFAULT NULL,
  `sectionId` tinyint(2) UNSIGNED DEFAULT NULL,
  `registrationNo` varchar(50) DEFAULT NULL,
  `enrollmentNo` varchar(50) DEFAULT NULL,
  `profilePic` varchar(20) DEFAULT NULL,
  `tcGenerated` enum('0','1') DEFAULT '0',
  `religion_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `login_otp` varchar(50) NOT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_details`
--

CREATE TABLE `student_details` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `fatherFirstName` varchar(20) DEFAULT NULL,
  `fatherMiddleName` varchar(20) DEFAULT NULL,
  `fatherLastName` varchar(20) DEFAULT NULL,
  `fatherName` varchar(100) DEFAULT NULL,
  `motherFirstName` varchar(20) DEFAULT NULL,
  `motherMiddleName` varchar(20) DEFAULT NULL,
  `motherLastName` varchar(20) DEFAULT NULL,
  `motherName` varchar(100) DEFAULT NULL,
  `fat_comp` varchar(50) NOT NULL,
  `mot_comp` varchar(50) NOT NULL,
  `fat_aadhar` varchar(15) NOT NULL,
  `mot_aadhar` varchar(15) NOT NULL,
  `mobileNumber` varchar(15) DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL,
  `dateOfJoining` date DEFAULT NULL,
  `dateOfLeaving` date DEFAULT NULL,
  `maritalStatus` tinyint(1) DEFAULT NULL COMMENT '1=>Single 2=>married',
  `bloodGroup` varchar(10) DEFAULT '0',
  `weight` varchar(10) DEFAULT '0',
  `height` varchar(10) DEFAULT '0',
  `aadharNo` varchar(16) DEFAULT '0',
  `busRoute` varchar(50) DEFAULT NULL,
  `busStop` varchar(50) DEFAULT NULL,
  `houseId` tinyint(2) DEFAULT '0',
  `permanentAddress1` varchar(100) DEFAULT NULL,
  `permanentAddress2` varchar(100) DEFAULT NULL,
  `permanentAddressCountryId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressStateId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressDistrictId` int(11) UNSIGNED DEFAULT NULL,
  `permanentAddressOtherDistirct` varchar(20) DEFAULT NULL,
  `permanentAddressCountryCode` varchar(5) DEFAULT NULL,
  `permanentAddressStdCode` varchar(7) DEFAULT NULL,
  `permanentAddressPhoneNumber` varchar(10) DEFAULT NULL,
  `permanentAddressMobileNumber` varchar(15) DEFAULT NULL,
  `caSaPa` enum('0','1') DEFAULT NULL COMMENT 'correspondance address same as permanent address',
  `correspondenceAddress1` varchar(100) DEFAULT NULL,
  `correspondenceAddress2` varchar(100) DEFAULT NULL,
  `correspondanceAddressCountryId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressStateId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressDistrictId` int(11) UNSIGNED DEFAULT NULL,
  `correspondenceAddressOtherDistirct` varchar(20) DEFAULT NULL,
  `correspondenceAddressCountryCode` varchar(5) DEFAULT NULL,
  `correspondenceAddressStdCode` varchar(7) DEFAULT NULL,
  `correspondenceAddressPhoneNumber` varchar(10) DEFAULT NULL,
  `correspondenceAddressMobileNumber` varchar(15) DEFAULT NULL,
  `tcDetail` text,
  `created_by` int(11) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_details`
--

INSERT INTO `student_details` (`id`, `studentId`, `fatherFirstName`, `fatherMiddleName`, `fatherLastName`, `fatherName`, `motherFirstName`, `motherMiddleName`, `motherLastName`, `motherName`, `fat_comp`, `mot_comp`, `fat_aadhar`, `mot_aadhar`, `mobileNumber`, `dateOfBirth`, `dateOfJoining`, `dateOfLeaving`, `maritalStatus`, `bloodGroup`, `weight`, `height`, `aadharNo`, `busRoute`, `busStop`, `houseId`, `permanentAddress1`, `permanentAddress2`, `permanentAddressCountryId`, `permanentAddressStateId`, `permanentAddressDistrictId`, `permanentAddressOtherDistirct`, `permanentAddressCountryCode`, `permanentAddressStdCode`, `permanentAddressPhoneNumber`, `permanentAddressMobileNumber`, `caSaPa`, `correspondenceAddress1`, `correspondenceAddress2`, `correspondanceAddressCountryId`, `correspondenceAddressStateId`, `correspondenceAddressDistrictId`, `correspondenceAddressOtherDistirct`, `correspondenceAddressCountryCode`, `correspondenceAddressStdCode`, `correspondenceAddressPhoneNumber`, `correspondenceAddressMobileNumber`, `tcDetail`, `created_by`, `created`, `modified`) VALUES
(1, 3, 'Sekhar', '', 'Kumar', 'Sekhar Kumar', 'Neeta', '', 'Kumari', 'Neeta Kumari', '', '', '', '', '', '1998-06-10', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, 'B block', 'B-290', 1, 10, 41250, '', '', '', '', '9874564578', '0', 'B block', 'B-290', 1, 10, 0, '', '', '', '', '9874564578', NULL, 0, '2018-12-07 16:23:18', '2018-12-07 16:23:18'),
(2, 4, 'Aarav', '', '', 'Aarav', 'Aarti', '', '', 'Aarti', '', '', '', '', '', '2013-02-17', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, 'D block', 'Anand Vihar', 1, 25, 50766, '', '', '', '', '9897858741', '0', 'D block', 'Anand Vihar', 1, 25, 0, '', '', '', '', '9897858741', NULL, 0, '2018-12-07 16:57:26', '2018-12-07 16:57:26'),
(3, 1, '', '', '', NULL, '', '', '', NULL, '', '', '', '', '', '2018-11-01', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, 's', 'sdbhsfcb', 1, 32, 1617, '', '', '', '', '', '0', '', '', 1, 32, 1617, '', '', '', '', '', NULL, 0, '2018-12-13 16:15:07', '2018-12-13 16:15:07'),
(4, 10, 'a', 'a', 'a', 'A A A', 'a', 'c', 'c', 'A C C', 'b', 'v', '', '', '', '2018-12-11', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, 'ds', '', 1, 13, 46668, '', '', '', '', '', '0', '', '', 1, 13, 46668, '', '', '', '', '', NULL, 0, '2018-12-21 10:33:20', '2018-12-21 10:33:20'),
(5, 7, 'w', 'w', 'w', 'W W W', 'w', '', '', 'W', '', '', '', '', '', '2018-12-11', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, 'wsqd', '', 1, 32, 1617, '', '', '', '', '', '0', '', '', 1, 32, 1617, '', '', '', '', '', NULL, 1, '2018-12-21 10:44:20', '2018-12-21 10:47:19'),
(6, 14, '', '', '', NULL, '', '', '', NULL, '', '', '', '', '', '2019-01-09', NULL, NULL, 0, '', '', '', '', NULL, NULL, 0, '324', '', 1, 13, 1107, '', '', '', '', '', '0', '324', '', 1, 13, 1107, '', '', '', '', '', '{\\\"bookNo\\\":\\\"\\\",\\\"siNo\\\":\\\"\\\",\\\"motherName\\\":\\\"\\\",\\\"fatherName\\\":\\\"\\\",\\\"belongsToScCaste\\\":\\\"\\\",\\\"dateOfFirstAdmission\\\":\\\"\\\",\\\"lastExamTaken\\\":\\\"\\\",\\\"failedDetail\\\":\\\"\\\",\\\"subjectStudied\\\":\\\"\\\",\\\"isPrometedClass\\\":\\\"\\\",\\\"prometedClass\\\":\\\"\\\",\\\"prometedClassInWord\\\":\\\"\\\",\\\"lastDuePaid\\\":\\\"\\\",\\\"feeConcession\\\":\\\"\\\",\\\"totalWorkingDays\\\":\\\"\\\",\\\"totalPresnt\\\":\\\"\\\",\\\"nccCadetDetail\\\":\\\"\\\",\\\"extraAchivements\\\":\\\"\\\",\\\"generalConduct\\\":\\\"\\\",\\\"applicationDate\\\":\\\"\\\",\\\"issueDate\\\":\\\"\\\",\\\"reason\\\":\\\"\\\",\\\"otherRemark\\\":\\\"\\\"}', 1, '2019-01-09 10:35:09', '2019-01-22 10:38:57');

-- --------------------------------------------------------

--
-- Table structure for table `student_enquiry`
--

CREATE TABLE `student_enquiry` (
  `id` int(11) NOT NULL,
  `enq_no` int(11) NOT NULL,
  `academicYearId` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_name` varchar(50) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `m_name` varchar(50) NOT NULL,
  `cur_school` text NOT NULL,
  `m_number` varchar(12) NOT NULL,
  `s_address` text NOT NULL,
  `status` varchar(10) NOT NULL,
  `created_by` int(11) NOT NULL,
  `mode_of_enquiry` int(11) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_enquiry`
--

INSERT INTO `student_enquiry` (`id`, `enq_no`, `academicYearId`, `class_id`, `student_name`, `f_name`, `m_name`, `cur_school`, `m_number`, `s_address`, `status`, `created_by`, `mode_of_enquiry`, `created`, `modified`) VALUES
(1, 6, 1, 3, 'Himanshu', 'Hi', 'HIma', 'abcd', '4563214781', '123', 'Enquiry', 1, 3, '2019-01-04 12:25:49', '2019-01-04 12:25:49'),
(2, 1, 1, 1, 'himanshu', 'abcd', 'Xyz', 'nma', '1234567890', '11258', 'Prospectus', 1, 2, '2019-01-04 12:30:26', '2019-01-07 10:21:20'),
(3, 2, 1, 4, 'Vivek', 'abcd', 'xyz', 'local', '3214567898', 'Delhi', 'Prospectus', 1, 1, '2019-01-04 12:47:55', '2019-01-07 10:55:50'),
(4, 3, 1, 1, 'Sudhir', 'ab', 'cd', 'xy', '2345678909', 'Delhi', 'Admitted', 1, 2, '2019-01-04 14:42:48', '2019-01-07 12:53:30'),
(5, 4, 1, 1, 'fg', 'gh', 'jk', 'lk', '1234321234', 'Delhi', 'Prospectus', 1, 1, '2019-01-04 14:44:25', '2019-01-07 11:54:44'),
(6, 5, 1, 2, 'rt', 'ty', 'yu', 'ui', '9874563214', 'Delhi', 'Enquiry', 1, 3, '2019-01-04 14:44:56', '2019-01-04 14:44:56'),
(7, 7, 1, 4, 'Umesh', 'Mr. Umesh', 'Mrs. Umesh', 'Abcd', '7896541235', 'Delhi', 'Enquiry', 1, 2, '2019-01-05 11:22:50', '2019-01-05 11:22:50'),
(8, 8, 1, 1, 'sad', 'asd', 'sad', 'sad', '1234567890', 'sad', 'Prospectus', 1, 2, '2019-01-11 15:16:11', '2019-01-16 18:20:27'),
(9, 9, 1, 1, 'dsf', 'adsf', 'asdf', 'sadf', '4323333333', 'Delhi', 'Enquiry', 1, 2, '2019-01-17 12:57:38', '2019-01-17 12:57:38'),
(10, 10, 1, 1, 'dsf', '45', '345', '43', '5443333334', '11258', 'Enquiry', 1, 2, '2019-01-17 12:57:56', '2019-01-17 12:57:56'),
(11, 11, 1, 2, 'dsf', '435', '5435', '345', '4434343434', 'Delhi', 'Enquiry', 1, 3, '2019-01-17 12:58:07', '2019-01-17 12:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) UNSIGNED NOT NULL,
  `type` varchar(20) NOT NULL,
  `student_id` int(11) UNSIGNED DEFAULT NULL,
  `rec_no` varchar(10) NOT NULL,
  `month` varchar(15) NOT NULL,
  `month_year` varchar(10) DEFAULT NULL,
  `head1` varchar(10) NOT NULL,
  `head2` varchar(10) NOT NULL,
  `head3` varchar(10) NOT NULL,
  `head4` varchar(10) NOT NULL,
  `head5` varchar(10) NOT NULL,
  `head6` varchar(10) NOT NULL,
  `head7` varchar(10) NOT NULL,
  `head8` varchar(10) NOT NULL,
  `head9` varchar(10) NOT NULL,
  `head10` varchar(10) NOT NULL,
  `head11` varchar(10) NOT NULL,
  `head12` varchar(10) NOT NULL,
  `head13` varchar(10) NOT NULL,
  `head14` varchar(10) NOT NULL,
  `head15` varchar(10) NOT NULL,
  `transport` varchar(10) NOT NULL,
  `late_fine` varchar(10) DEFAULT NULL,
  `cheque_bounce` varchar(10) NOT NULL,
  `total` varchar(10) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `chq_dd_number` varchar(10) NOT NULL,
  `bank_id` int(11) NOT NULL,
  `chq_dd_date` date NOT NULL,
  `discount` varchar(10) NOT NULL,
  `cancelled` varchar(10) NOT NULL,
  `remarks` text NOT NULL,
  `academicYearId` int(11) NOT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `modifiedBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_fees`
--

INSERT INTO `student_fees` (`id`, `type`, `student_id`, `rec_no`, `month`, `month_year`, `head1`, `head2`, `head3`, `head4`, `head5`, `head6`, `head7`, `head8`, `head9`, `head10`, `head11`, `head12`, `head13`, `head14`, `head15`, `transport`, `late_fine`, `cheque_bounce`, `total`, `mode`, `chq_dd_number`, `bank_id`, `chq_dd_date`, `discount`, `cancelled`, `remarks`, `academicYearId`, `createdBy`, `modifiedBy`, `created`, `modified`) VALUES
(30, 'FEE', 14, '1', 'APRIL', NULL, '37000', '13000', '1700', '10500', '0', '0', '4555', '900', '950', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '73855', '1', '', 0, '0000-00-00', '0', 'YES', 'asasa', 1, 1, NULL, '2019-01-21 15:15:22', '2019-01-23 10:55:05'),
(31, 'FEE', 14, '2', 'APRIL', NULL, '37000', '13000', '1700', '10500', '0', '0', '4555', '900', '950', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '73855', '1', '', 0, '0000-00-00', '0', 'NO', 'wq', 1, 1, NULL, '2019-01-21 16:54:11', '2019-01-21 16:59:27'),
(32, 'FEE', 14, '3', 'MAY', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', 'ewqrwer', 1, 1, NULL, '2019-01-21 16:56:19', '2019-01-23 10:47:35'),
(33, 'FEE', 1, '4', 'APRIL', NULL, '37000', '13000', '1700', '10500', '0', '700', '0', '700', '950', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '69800', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:09:43', '2019-01-25 10:09:43'),
(34, 'FEE', 2, '5', 'APRIL', NULL, '37000', '13000', '1700', '10500', '0', '0', '0', '700', '950', '5250', '0', '0', '0', '0', '0', '1200', NULL, '0', '70300', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:10:26', '2019-01-25 10:10:26'),
(35, 'FEE', 1, '6', 'MAY', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:13:58', '2019-01-25 10:13:58'),
(36, 'FEE', 2, '7', 'MAY', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '1200', NULL, '0', '6450', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:17:57', '2019-01-25 10:17:57'),
(37, 'FEE', 2, '8', 'JUNE', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '1200', NULL, '0', '6450', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:18:23', '2019-01-25 10:18:23'),
(38, 'FEE', 2, '9', 'JULY', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:20:08', '2019-01-25 10:20:08'),
(39, 'FEE', 3, '10', 'APRIL', NULL, '37000', '13000', '1700', '10500', '0', '0', '0', '700', '950', '5250', '0', '0', '0', '0', '0', '1500', NULL, '0', '70600', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-01-25 10:21:27', '2019-01-25 10:21:27'),
(40, 'FEE', 2, '11', 'AUGUST', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:45:45', '2019-02-11 16:45:45'),
(42, 'FEE', 2, '12', 'SEPTEMBER', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:49:41', '2019-02-11 16:49:41'),
(43, 'FEE', 2, '13', 'OCTOBER', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:51:01', '2019-02-11 16:51:01'),
(44, 'FEE', 2, '14', 'NOVEMBER', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:52:03', '2019-02-11 16:52:03'),
(45, 'FEE', 2, '15', 'DECEMBER', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:53:31', '2019-02-11 16:53:31'),
(46, 'FEE', 2, '16', 'SEPTEMBER', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 16:59:02', '2019-02-11 16:59:02'),
(47, 'FEE', 1, '17', 'JUNE', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-11 17:34:34', '2019-02-11 17:34:34'),
(48, 'FEE', 1, '18', 'JULY', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-18 14:41:49', '2019-02-18 14:41:49'),
(49, 'FEE', 1, '19', 'AUGUST', NULL, '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', NULL, '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '2019-02-18 14:47:34', '2019-02-18 14:47:34'),
(50, 'FEE', 10, '20', 'APRIL', '2018', '37000', '13000', '1700', '10500', '0', '0', '0', '900', '950', '5250', '0', '0', '0', '0', '0', '0', '', '0', '69300', '1', '', 0, '0000-00-00', '0', 'NO', '', 1, 1, NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(51, 'FEE', 14, '21', 'JUNE', '2018', '0', '0', '0', '0', '0', '0', '0', '0', '0', '5250', '0', '0', '0', '0', '0', '0', '', '0', '5250', '1', '', 0, '0000-00-00', '0', 'NO', '', 2, 1, NULL, '2019-05-08 00:00:00', '2019-05-08 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees_history`
--

CREATE TABLE `student_fees_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `studentFeePaymentId` varchar(20) DEFAULT NULL,
  `feeDiscountId` tinyint(2) UNSIGNED DEFAULT NULL,
  `feeAmount` float(10,2) UNSIGNED NOT NULL,
  `feeFineAmount` float(10,2) UNSIGNED NOT NULL,
  `feeTotalAmount` float(10,2) UNSIGNED NOT NULL,
  `discountAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `bankAccountId` int(11) UNSIGNED DEFAULT '0',
  `paymentModeId` tinyint(4) UNSIGNED NOT NULL,
  `chequeDDNo` varchar(25) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `accountHolderName` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `paymentStatus` tinyint(2) UNSIGNED DEFAULT '2' COMMENT 'refrence of product_payment_status table',
  `confirmedOn` datetime DEFAULT '0000-00-00 00:00:00',
  `confirmBy` int(11) UNSIGNED DEFAULT NULL,
  `chequeDDCashStatus` enum('0','1','2') DEFAULT '0' COMMENT '0=not received,1=recieved,2=bounced',
  `chequeDDDate` date DEFAULT NULL,
  `draftPayableAt` varchar(255) DEFAULT NULL,
  `paymentRealizeDate` date DEFAULT NULL,
  `comments` varchar(255) DEFAULT NULL,
  `oldReceipt` varchar(50) DEFAULT NULL,
  `invoiceNo` varchar(20) DEFAULT NULL,
  `paymentReceivedDate` datetime DEFAULT NULL,
  `invoiceDate` datetime DEFAULT NULL,
  `invoiceEndDate` datetime DEFAULT NULL,
  `invoiceSent` tinyint(4) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `modifiedBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_details`
--

CREATE TABLE `student_fee_details` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `is_transport` varchar(10) NOT NULL,
  `pickUpPointId` int(11) NOT NULL,
  `vehicleId` int(11) NOT NULL,
  `routeId` int(11) NOT NULL,
  `tp_apr` varchar(10) DEFAULT NULL,
  `tp_may` varchar(10) DEFAULT NULL,
  `tp_jun` varchar(10) DEFAULT NULL,
  `tp_jul` varchar(10) DEFAULT NULL,
  `tp_aug` varchar(10) DEFAULT NULL,
  `tp_sep` varchar(10) DEFAULT NULL,
  `tp_oct` varchar(10) DEFAULT NULL,
  `tp_nov` varchar(10) DEFAULT NULL,
  `tp_dec` varchar(10) DEFAULT NULL,
  `tp_jan` varchar(10) DEFAULT NULL,
  `tp_feb` varchar(10) DEFAULT NULL,
  `tp_mar` varchar(10) DEFAULT NULL,
  `head1_apr` varchar(10) DEFAULT NULL,
  `head2_apr` varchar(10) DEFAULT NULL,
  `head3_apr` varchar(10) DEFAULT NULL,
  `head4_apr` varchar(10) DEFAULT NULL,
  `head5_apr` varchar(10) DEFAULT NULL,
  `head6_apr` varchar(10) DEFAULT NULL,
  `head7_apr` varchar(10) DEFAULT NULL,
  `head8_apr` varchar(10) DEFAULT NULL,
  `head9_apr` varchar(10) DEFAULT NULL,
  `head10_apr` varchar(10) DEFAULT NULL,
  `head11_apr` varchar(10) DEFAULT NULL,
  `head12_apr` varchar(10) DEFAULT NULL,
  `head13_apr` varchar(10) DEFAULT NULL,
  `head14_apr` varchar(10) DEFAULT NULL,
  `head15_apr` varchar(10) DEFAULT NULL,
  `head1_may` varchar(10) DEFAULT NULL,
  `head2_may` varchar(10) DEFAULT NULL,
  `head3_may` varchar(10) DEFAULT NULL,
  `head4_may` varchar(10) DEFAULT NULL,
  `head5_may` varchar(10) DEFAULT NULL,
  `head6_may` varchar(10) DEFAULT NULL,
  `head7_may` varchar(10) DEFAULT NULL,
  `head8_may` varchar(10) DEFAULT NULL,
  `head9_may` varchar(10) DEFAULT NULL,
  `head10_may` varchar(10) DEFAULT NULL,
  `head11_may` varchar(10) DEFAULT NULL,
  `head12_may` varchar(10) DEFAULT NULL,
  `head13_may` varchar(10) DEFAULT NULL,
  `head14_may` varchar(10) DEFAULT NULL,
  `head15_may` varchar(10) DEFAULT NULL,
  `head1_jun` varchar(10) DEFAULT NULL,
  `head2_jun` varchar(10) DEFAULT NULL,
  `head3_jun` varchar(10) DEFAULT NULL,
  `head4_jun` varchar(10) DEFAULT NULL,
  `head5_jun` varchar(10) DEFAULT NULL,
  `head6_jun` varchar(10) DEFAULT NULL,
  `head7_jun` varchar(10) DEFAULT NULL,
  `head8_jun` varchar(10) DEFAULT NULL,
  `head9_jun` varchar(10) DEFAULT NULL,
  `head10_jun` varchar(10) DEFAULT NULL,
  `head11_jun` varchar(10) DEFAULT NULL,
  `head12_jun` varchar(10) DEFAULT NULL,
  `head13_jun` varchar(10) DEFAULT NULL,
  `head14_jun` varchar(10) DEFAULT NULL,
  `head15_jun` varchar(10) DEFAULT NULL,
  `head1_jul` varchar(10) DEFAULT NULL,
  `head2_jul` varchar(10) DEFAULT NULL,
  `head3_jul` varchar(10) DEFAULT NULL,
  `head4_jul` varchar(10) DEFAULT NULL,
  `head5_jul` varchar(10) DEFAULT NULL,
  `head6_jul` varchar(10) DEFAULT NULL,
  `head7_jul` varchar(10) DEFAULT NULL,
  `head8_jul` varchar(10) DEFAULT NULL,
  `head9_jul` varchar(10) DEFAULT NULL,
  `head10_jul` varchar(10) DEFAULT NULL,
  `head11_jul` varchar(10) DEFAULT NULL,
  `head12_jul` varchar(10) DEFAULT NULL,
  `head13_jul` varchar(10) DEFAULT NULL,
  `head14_jul` varchar(10) DEFAULT NULL,
  `head15_jul` varchar(10) DEFAULT NULL,
  `head1_aug` varchar(10) DEFAULT NULL,
  `head2_aug` varchar(10) DEFAULT NULL,
  `head3_aug` varchar(10) DEFAULT NULL,
  `head4_aug` varchar(10) DEFAULT NULL,
  `head5_aug` varchar(10) DEFAULT NULL,
  `head6_aug` varchar(10) DEFAULT NULL,
  `head7_aug` varchar(10) DEFAULT NULL,
  `head8_aug` varchar(10) DEFAULT NULL,
  `head9_aug` varchar(10) DEFAULT NULL,
  `head10_aug` varchar(10) DEFAULT NULL,
  `head11_aug` varchar(10) DEFAULT NULL,
  `head12_aug` varchar(10) DEFAULT NULL,
  `head13_aug` varchar(10) DEFAULT NULL,
  `head14_aug` varchar(10) DEFAULT NULL,
  `head15_aug` varchar(10) DEFAULT NULL,
  `head1_sep` varchar(10) DEFAULT NULL,
  `head2_sep` varchar(10) DEFAULT NULL,
  `head3_sep` varchar(10) DEFAULT NULL,
  `head4_sep` varchar(10) DEFAULT NULL,
  `head5_sep` varchar(10) DEFAULT NULL,
  `head6_sep` varchar(10) DEFAULT NULL,
  `head7_sep` varchar(10) DEFAULT NULL,
  `head8_sep` varchar(10) DEFAULT NULL,
  `head9_sep` varchar(10) DEFAULT NULL,
  `head10_sep` varchar(10) DEFAULT NULL,
  `head11_sep` varchar(10) DEFAULT NULL,
  `head12_sep` varchar(10) DEFAULT NULL,
  `head13_sep` varchar(10) DEFAULT NULL,
  `head14_sep` varchar(10) DEFAULT NULL,
  `head15_sep` varchar(10) DEFAULT NULL,
  `head1_oct` varchar(10) DEFAULT NULL,
  `head2_oct` varchar(10) DEFAULT NULL,
  `head3_oct` varchar(10) DEFAULT NULL,
  `head4_oct` varchar(10) DEFAULT NULL,
  `head5_oct` varchar(10) DEFAULT NULL,
  `head6_oct` varchar(10) DEFAULT NULL,
  `head7_oct` varchar(10) DEFAULT NULL,
  `head8_oct` varchar(10) DEFAULT NULL,
  `head9_oct` varchar(10) DEFAULT NULL,
  `head10_oct` varchar(10) DEFAULT NULL,
  `head11_oct` varchar(10) DEFAULT NULL,
  `head12_oct` varchar(10) DEFAULT NULL,
  `head13_oct` varchar(10) DEFAULT NULL,
  `head14_oct` varchar(10) DEFAULT NULL,
  `head15_oct` varchar(10) DEFAULT NULL,
  `head1_nov` varchar(10) DEFAULT NULL,
  `head2_nov` varchar(10) DEFAULT NULL,
  `head3_nov` varchar(10) DEFAULT NULL,
  `head4_nov` varchar(10) DEFAULT NULL,
  `head5_nov` varchar(10) DEFAULT NULL,
  `head6_nov` varchar(10) DEFAULT NULL,
  `head7_nov` varchar(10) DEFAULT NULL,
  `head8_nov` varchar(10) DEFAULT NULL,
  `head9_nov` varchar(10) DEFAULT NULL,
  `head10_nov` varchar(10) DEFAULT NULL,
  `head11_nov` varchar(10) DEFAULT NULL,
  `head12_nov` varchar(10) DEFAULT NULL,
  `head13_nov` varchar(10) DEFAULT NULL,
  `head14_nov` varchar(10) DEFAULT NULL,
  `head15_nov` varchar(10) DEFAULT NULL,
  `head1_dec` varchar(10) DEFAULT NULL,
  `head2_dec` varchar(10) DEFAULT NULL,
  `head3_dec` varchar(10) DEFAULT NULL,
  `head4_dec` varchar(10) DEFAULT NULL,
  `head5_dec` varchar(10) DEFAULT NULL,
  `head6_dec` varchar(10) DEFAULT NULL,
  `head7_dec` varchar(10) DEFAULT NULL,
  `head8_dec` varchar(10) DEFAULT NULL,
  `head9_dec` varchar(10) DEFAULT NULL,
  `head10_dec` varchar(10) DEFAULT NULL,
  `head11_dec` varchar(10) DEFAULT NULL,
  `head12_dec` varchar(10) DEFAULT NULL,
  `head13_dec` varchar(10) DEFAULT NULL,
  `head14_dec` varchar(10) DEFAULT NULL,
  `head15_dec` varchar(10) DEFAULT NULL,
  `head1_jan` varchar(10) DEFAULT NULL,
  `head2_jan` varchar(10) DEFAULT NULL,
  `head3_jan` varchar(10) DEFAULT NULL,
  `head4_jan` varchar(10) DEFAULT NULL,
  `head5_jan` varchar(10) DEFAULT NULL,
  `head6_jan` varchar(10) DEFAULT NULL,
  `head7_jan` varchar(10) DEFAULT NULL,
  `head8_jan` varchar(10) DEFAULT NULL,
  `head9_jan` varchar(10) DEFAULT NULL,
  `head10_jan` varchar(10) DEFAULT NULL,
  `head11_jan` varchar(10) DEFAULT NULL,
  `head12_jan` varchar(10) DEFAULT NULL,
  `head13_jan` varchar(10) DEFAULT NULL,
  `head14_jan` varchar(10) DEFAULT NULL,
  `head15_jan` varchar(10) DEFAULT NULL,
  `head1_feb` varchar(10) DEFAULT NULL,
  `head2_feb` varchar(10) DEFAULT NULL,
  `head3_feb` varchar(10) DEFAULT NULL,
  `head4_feb` varchar(10) DEFAULT NULL,
  `head5_feb` varchar(10) DEFAULT NULL,
  `head6_feb` varchar(10) DEFAULT NULL,
  `head7_feb` varchar(10) DEFAULT NULL,
  `head8_feb` varchar(10) DEFAULT NULL,
  `head9_feb` varchar(10) DEFAULT NULL,
  `head10_feb` varchar(10) DEFAULT NULL,
  `head11_feb` varchar(10) DEFAULT NULL,
  `head12_feb` varchar(10) DEFAULT NULL,
  `head13_feb` varchar(10) DEFAULT NULL,
  `head14_feb` varchar(10) DEFAULT NULL,
  `head15_feb` varchar(10) DEFAULT NULL,
  `head1_mar` varchar(10) DEFAULT NULL,
  `head2_mar` varchar(10) DEFAULT NULL,
  `head3_mar` varchar(10) DEFAULT NULL,
  `head4_mar` varchar(10) DEFAULT NULL,
  `head5_mar` varchar(10) DEFAULT NULL,
  `head6_mar` varchar(10) DEFAULT NULL,
  `head7_mar` varchar(10) DEFAULT NULL,
  `head8_mar` varchar(10) DEFAULT NULL,
  `head9_mar` varchar(10) DEFAULT NULL,
  `head10_mar` varchar(10) DEFAULT NULL,
  `head11_mar` varchar(10) DEFAULT NULL,
  `head12_mar` varchar(10) DEFAULT NULL,
  `head13_mar` varchar(10) DEFAULT NULL,
  `head14_mar` varchar(10) DEFAULT NULL,
  `head15_mar` varchar(10) DEFAULT NULL,
  `remarks` varchar(500) NOT NULL,
  `fee_category_name` varchar(100) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_fee_details`
--

INSERT INTO `student_fee_details` (`id`, `student_id`, `is_transport`, `pickUpPointId`, `vehicleId`, `routeId`, `tp_apr`, `tp_may`, `tp_jun`, `tp_jul`, `tp_aug`, `tp_sep`, `tp_oct`, `tp_nov`, `tp_dec`, `tp_jan`, `tp_feb`, `tp_mar`, `head1_apr`, `head2_apr`, `head3_apr`, `head4_apr`, `head5_apr`, `head6_apr`, `head7_apr`, `head8_apr`, `head9_apr`, `head10_apr`, `head11_apr`, `head12_apr`, `head13_apr`, `head14_apr`, `head15_apr`, `head1_may`, `head2_may`, `head3_may`, `head4_may`, `head5_may`, `head6_may`, `head7_may`, `head8_may`, `head9_may`, `head10_may`, `head11_may`, `head12_may`, `head13_may`, `head14_may`, `head15_may`, `head1_jun`, `head2_jun`, `head3_jun`, `head4_jun`, `head5_jun`, `head6_jun`, `head7_jun`, `head8_jun`, `head9_jun`, `head10_jun`, `head11_jun`, `head12_jun`, `head13_jun`, `head14_jun`, `head15_jun`, `head1_jul`, `head2_jul`, `head3_jul`, `head4_jul`, `head5_jul`, `head6_jul`, `head7_jul`, `head8_jul`, `head9_jul`, `head10_jul`, `head11_jul`, `head12_jul`, `head13_jul`, `head14_jul`, `head15_jul`, `head1_aug`, `head2_aug`, `head3_aug`, `head4_aug`, `head5_aug`, `head6_aug`, `head7_aug`, `head8_aug`, `head9_aug`, `head10_aug`, `head11_aug`, `head12_aug`, `head13_aug`, `head14_aug`, `head15_aug`, `head1_sep`, `head2_sep`, `head3_sep`, `head4_sep`, `head5_sep`, `head6_sep`, `head7_sep`, `head8_sep`, `head9_sep`, `head10_sep`, `head11_sep`, `head12_sep`, `head13_sep`, `head14_sep`, `head15_sep`, `head1_oct`, `head2_oct`, `head3_oct`, `head4_oct`, `head5_oct`, `head6_oct`, `head7_oct`, `head8_oct`, `head9_oct`, `head10_oct`, `head11_oct`, `head12_oct`, `head13_oct`, `head14_oct`, `head15_oct`, `head1_nov`, `head2_nov`, `head3_nov`, `head4_nov`, `head5_nov`, `head6_nov`, `head7_nov`, `head8_nov`, `head9_nov`, `head10_nov`, `head11_nov`, `head12_nov`, `head13_nov`, `head14_nov`, `head15_nov`, `head1_dec`, `head2_dec`, `head3_dec`, `head4_dec`, `head5_dec`, `head6_dec`, `head7_dec`, `head8_dec`, `head9_dec`, `head10_dec`, `head11_dec`, `head12_dec`, `head13_dec`, `head14_dec`, `head15_dec`, `head1_jan`, `head2_jan`, `head3_jan`, `head4_jan`, `head5_jan`, `head6_jan`, `head7_jan`, `head8_jan`, `head9_jan`, `head10_jan`, `head11_jan`, `head12_jan`, `head13_jan`, `head14_jan`, `head15_jan`, `head1_feb`, `head2_feb`, `head3_feb`, `head4_feb`, `head5_feb`, `head6_feb`, `head7_feb`, `head8_feb`, `head9_feb`, `head10_feb`, `head11_feb`, `head12_feb`, `head13_feb`, `head14_feb`, `head15_feb`, `head1_mar`, `head2_mar`, `head3_mar`, `head4_mar`, `head5_mar`, `head6_mar`, `head7_mar`, `head8_mar`, `head9_mar`, `head10_mar`, `head11_mar`, `head12_mar`, `head13_mar`, `head14_mar`, `head15_mar`, `remarks`, `fee_category_name`, `created`, `modified`) VALUES
(1, 1, 'NO', 0, 0, 0, '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '700', '', '700', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-06 12:23:50', '2018-12-06 12:23:50'),
(2, 2, 'YES', 1, 1, 1, '1200', '1200', '1200', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '', '', '700', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-07 16:04:13', '2018-12-08 12:23:56'),
(3, 3, 'YES', 1, 1, 1, '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '37000', '13000', '1700', '10500', '', '', '', '700', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-07 16:16:32', '2018-12-10 13:28:12'),
(4, 4, 'YES', 1, 2, 2, '1200', '1200', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1.8', '0', '0', '3.96', '0', '0', '810', '850', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '0', '1.8', '0', '0', '4.95', '0', '0', '0', '0', '525', '0', '', '', '', '', '', '', '2018-12-07 16:56:26', '2018-12-13 10:03:32'),
(5, 5, 'YES', 1, 2, 2, '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '1500', '20000', '1800', '0', '500', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1300', '0', '', '', '', '', '', '', '2018-12-07 17:30:34', '2018-12-12 13:20:43'),
(6, 6, 'YES', 4, 3, 2, '12000', '12000', '12000', '12000', '12000', '12000', '12000', '12000', '12000', '12000', '12000', '12000', '0', '11700', '1689', '0', '0', '0', '0', '630', '850', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '', '', '', '', '', 'Nupur Dis', '2018-12-08 11:28:56', '2018-12-28 15:51:06'),
(7, 7, 'NO', 0, 0, 0, '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '', '', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-17 09:56:55', '2018-12-17 09:56:55'),
(8, 9, 'NO', 0, 0, 0, '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '', '', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-17 09:59:52', '2018-12-17 09:59:52'),
(9, 10, 'NO', 0, 0, 0, '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '', '', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2018-12-17 10:00:25', '2018-12-17 10:00:25'),
(10, 11, 'YES', 3, 2, 2, '100', '100', '100', '100', '100', '100', '100', '100', '100', '100', '100', '100', '37000', '13000', '1700', '10500', '', '', '4555', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', 'Nupur Dis', '2018-12-24 12:25:05', '2019-01-08 12:20:15'),
(12, 14, 'NO', 0, 0, 0, '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '37000', '13000', '1700', '10500', '', '', '4555', '900', '950', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5250', '', '', '', '', '', '', '', '2019-01-07 13:01:33', '2019-01-21 15:07:37');

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_map`
--

CREATE TABLE `student_fee_map` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `feeId` int(11) UNSIGNED DEFAULT NULL,
  `classId` int(11) UNSIGNED DEFAULT NULL,
  `sectionId` int(11) UNSIGNED DEFAULT NULL,
  `feeAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `feeFineAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `totalAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `discountAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `isPartialFee` enum('0','1') DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_map_history`
--

CREATE TABLE `student_fee_map_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `feeId` int(11) UNSIGNED DEFAULT NULL,
  `classId` int(11) UNSIGNED DEFAULT NULL,
  `sectionId` int(11) UNSIGNED DEFAULT NULL,
  `feeAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `feeFineAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `totalAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `discountAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `isPartialFee` enum('0','1') DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_gate_pass`
--

CREATE TABLE `student_gate_pass` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `gardien_name` varchar(250) NOT NULL,
  `contact_no` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `photo` varchar(255) NOT NULL,
  `relationship` varchar(155) NOT NULL,
  `created_by` int(11) NOT NULL,
  `isActive` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_gate_pass`
--

INSERT INTO `student_gate_pass` (`id`, `student_id`, `gardien_name`, `contact_no`, `address`, `photo`, `relationship`, `created_by`, `isActive`, `created`, `modified`) VALUES
(1, 14, 'asdf', '9996007697', '7', '', 'Bro', 0, 1, '2019-01-10 11:10:19', '2019-01-10 16:40:19'),
(2, 14, 'dasf', '9996007697', 'wer', '20190110164058.jpg', 'bro', 0, 1, '2019-01-10 11:11:04', '2019-01-10 16:41:04');

-- --------------------------------------------------------

--
-- Table structure for table `student_house`
--

CREATE TABLE `student_house` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_logactions`
--

CREATE TABLE `student_logactions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `action_performed` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_logactions`
--

INSERT INTO `student_logactions` (`id`, `student_id`, `action_performed`, `created_by`, `created_on`, `created`, `modified`) VALUES
(1, 14, 'FEE TYPE CHANGED TO GENERAL', 1, '2019-01-17 10:39:41', '2019-01-17 10:39:41', '0000-00-00 00:00:00'),
(2, 14, 'FEE Receipt Cancelled 2 ', 1, '2019-01-17 11:15:06', '2019-01-17 11:15:06', '0000-00-00 00:00:00'),
(3, 14, 'FEE Receipt Cancelled. Rec No   11 ', 1, '2019-01-18 10:17:32', '2019-01-18 10:17:32', '0000-00-00 00:00:00'),
(4, 14, 'FEE TYPE CHANGED TO GENERAL', 1, '2019-01-18 11:41:30', '2019-01-18 11:41:30', '0000-00-00 00:00:00'),
(5, 14, 'FEE TYPE CHANGED TO GENERAL', 1, '2019-01-21 15:09:49', '2019-01-21 15:09:49', '0000-00-00 00:00:00'),
(6, 14, 'FEE Receipt Cancelled. Rec No   1 ', 1, '2019-01-21 16:50:47', '2019-01-21 16:50:47', '0000-00-00 00:00:00'),
(7, 14, 'FEE Receipt Cancelled. Rec No   2 ', 1, '2019-01-21 16:59:24', '2019-01-21 16:59:24', '0000-00-00 00:00:00'),
(8, 14, 'FEE Receipt Cancelled. Rec No   2 ', 1, '2019-01-21 16:59:27', '2019-01-21 16:59:27', '0000-00-00 00:00:00'),
(9, 14, 'FEE Receipt Cancelled. Rec No   3 ', 1, '2019-01-23 10:47:35', '2019-01-23 10:47:35', '0000-00-00 00:00:00'),
(10, 14, 'FEE Receipt Cancelled. Rec No   1 ', 1, '2019-01-23 10:50:49', '2019-01-23 10:50:49', '0000-00-00 00:00:00'),
(11, 14, 'FEE Receipt Cancelled. Rec No    ', 1, '2019-01-23 10:52:05', '2019-01-23 10:52:05', '0000-00-00 00:00:00'),
(12, 14, 'FEE Receipt Cancelled. Rec No   1 ', 1, '2019-01-23 10:55:05', '2019-01-23 10:55:05', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `student_notifications`
--

CREATE TABLE `student_notifications` (
  `id` int(11) UNSIGNED NOT NULL,
  `message_id` int(11) NOT NULL,
  `academicyearid` int(11) NOT NULL,
  `student_id` bigint(22) DEFAULT NULL,
  `template_id` tinyint(4) UNSIGNED DEFAULT NULL,
  `message_text` text,
  `sender_id` tinyint(2) UNSIGNED DEFAULT NULL,
  `receiverType` tinyint(2) UNSIGNED DEFAULT '1' COMMENT '1=>Student,2=>Staff,3=>Student Parent,4=>Parent',
  `send_status` varchar(50) NOT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_notifications`
--

INSERT INTO `student_notifications` (`id`, `message_id`, `academicyearid`, `student_id`, `template_id`, `message_text`, `sender_id`, `receiverType`, `send_status`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 1, 4, 2, 'Tesing Purpose Only  Ranjan Kumar', 12, 1, '', 1, '2019-01-05 15:27:39', '2019-01-05 15:27:39'),
(2, 1, 1, 1, 2, 'Tesing Purpose Only  Riya Kumari', 12, 1, '', 1, '2019-01-05 15:27:39', '2019-01-05 15:27:39'),
(3, 1, 1, 10, 2, 'Tesing Purpose Only  HImanshu', 12, 1, '', 1, '2019-01-05 15:27:39', '2019-01-05 15:27:39'),
(4, 1, 1, 7, 2, 'Tesing Purpose Only  HImanshu', 12, 1, '', 1, '2019-01-05 15:27:39', '2019-01-05 15:27:39'),
(5, 1, 1, 9, 2, 'Tesing Purpose Only  HImanshu', 12, 1, '', 1, '2019-01-05 15:27:39', '2019-01-05 15:27:39'),
(6, 2, 1, 4, 1, 'Home work for class  Ranjan Kumar', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(7, 2, 1, 1, 1, 'Home work for class  Riya Kumari', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(8, 2, 1, 10, 1, 'Home work for class  HImanshu', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(9, 2, 1, 7, 1, 'Home work for class  HImanshu', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(10, 2, 1, 9, 1, 'Home work for class  HImanshu', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(11, 2, 1, 11, 1, 'Home work for class  ds ds', 0, 1, '', 1, '2019-01-05 15:27:48', '2019-01-05 15:27:48'),
(12, 3, 1, 14, 1, 'Home work for class  dsarfwerf', 0, 1, '', 1, '2019-01-16 09:18:24', '2019-01-16 09:18:24'),
(13, 3, 1, 4, 1, 'Home work for class  Ranjan Kumar', 0, 1, '', 1, '2019-01-16 09:18:24', '2019-01-16 09:18:24'),
(14, 3, 1, 1, 1, 'Home work for class  Riya Kumari', 0, 1, '', 1, '2019-01-16 09:18:24', '2019-01-16 09:18:24'),
(15, 3, 1, 9, 1, 'Home work for class  HImanshu', 0, 1, '', 1, '2019-01-16 09:18:24', '2019-01-16 09:18:24');

-- --------------------------------------------------------

--
-- Table structure for table `study_material`
--

CREATE TABLE `study_material` (
  `id` int(11) UNSIGNED NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_name` varchar(255) DEFAULT NULL,
  `uploaddate` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `study_material`
--

INSERT INTO `study_material` (`id`, `class_id`, `section_id`, `subject_name`, `uploaddate`, `description`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 1, 'Computer Specialization', '0000-00-00', 'wqfd wqrd qwer', 1, NULL, '2019-02-01 13:14:30', '2019-02-01 13:14:30'),
(2, 1, 1, 'Computer Specialization', '2019-02-01', 'wqfd wqrd qwer', 1, 1, '2019-02-01 13:16:21', '2019-02-01 13:16:21'),
(3, 1, 1, 'Computer Specialization', '2019-02-01', 'wqfd wqrd qwer', 1, 1, '2019-02-01 13:16:44', '2019-02-01 13:16:44'),
(4, 1, 1, 'asdfc', '2019-02-01', 'asfasf', 1, 1, '2019-02-01 14:51:06', '2019-02-01 14:51:06'),
(5, 2, 2, 'wqd', '2019-02-01', 'wqwqd', 1, 1, '2019-02-01 14:51:49', '2019-02-01 14:51:49'),
(6, 1, 1, 'Andaman and Nicobar Islands1', '2019-02-01', 'asdfc ascvasdfcasd', 1, 1, '2019-02-01 14:53:13', '2019-02-01 14:53:13'),
(7, 1, 1, 'Andaman and Nicobar Islands1', '2019-02-01', 'asdfc ascvasdfcasd', 1, 1, '2019-02-01 15:51:43', '2019-02-01 15:51:43'),
(8, 1, 2, 'Andaman and Nicobar Islands1', '2019-02-05', 'asdsadasdsad', 1, 1, '2019-02-05 12:46:03', '2019-02-05 12:46:03'),
(9, 1, 2, 'Andaman and Nicobar Islands1', '2019-02-05', 'dsfdsfdsf', 1, 1, '2019-02-05 13:15:57', '2019-02-05 13:15:57');

-- --------------------------------------------------------

--
-- Table structure for table `study_material_description`
--

CREATE TABLE `study_material_description` (
  `id` int(11) UNSIGNED NOT NULL,
  `study_material_id` int(11) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `fileName` varchar(255) DEFAULT NULL,
  `isActive` tinyint(2) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `study_material_description`
--

INSERT INTO `study_material_description` (`id`, `study_material_id`, `description`, `fileName`, `isActive`, `created`, `modified`) VALUES
(1, 6, NULL, '6_5c541001d01bb_1549012994.jpg', 1, '2019-02-01 14:53:13', '2019-02-01 14:53:13'),
(2, 6, NULL, '6_5c5410020672b_1549012994.jpg', 0, '2019-02-01 14:53:14', '2019-02-01 14:53:14'),
(3, 6, NULL, '6_5c5410022ef9b_1549012994.jpg', 1, '2019-02-01 14:53:14', '2019-02-01 14:53:14'),
(4, 6, NULL, '6_5c54100257bf3_1549012994.jpg', 1, '2019-02-01 14:53:14', '2019-02-01 14:53:14'),
(5, 6, NULL, '6_5c54100279aeb_1549012994.jpg', 1, '2019-02-01 14:53:14', '2019-02-01 14:53:14'),
(6, 6, NULL, '6_5c5410029cd6b_1549012995.jpg', 1, '2019-02-01 14:53:14', '2019-02-01 14:53:14'),
(7, 7, NULL, '7_5c541db7c776b_1549016504.jpg', 1, '2019-02-01 15:51:43', '2019-02-01 15:51:43'),
(8, 9, NULL, '9_5c593f3537ce9_1549352757.jpg', 1, '2019-02-05 13:15:57', '2019-02-05 13:15:57'),
(9, 9, NULL, '9_5c593f35814cf_1549352758.jpg', 1, '2019-02-05 13:15:57', '2019-02-05 13:15:57'),
(10, 9, NULL, '9_5c593f35ac078_1549352758.jpg', 1, '2019-02-05 13:15:57', '2019-02-05 13:15:57'),
(11, 9, NULL, '9_5c593f35d02a7_1549352758.jpg', 1, '2019-02-05 13:15:57', '2019-02-05 13:15:57'),
(12, 9, NULL, '9_5c593f3600a66_1549352758.jpg', 1, '2019-02-05 13:15:58', '2019-02-05 13:15:58'),
(13, 9, NULL, '9_5c593f3625465_1549352758.jpg', 1, '2019-02-05 13:15:58', '2019-02-05 13:15:58'),
(14, 9, NULL, '9_5c593f3647f23_1549352758.jpg', 1, '2019-02-05 13:15:58', '2019-02-05 13:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `flow`, `isActive`, `created`, `modified`) VALUES
(1, 'Math', 1, '0', '2018-07-12 13:27:21', '2018-12-24 12:52:18'),
(2, 'English', 2, '1', '2018-07-12 14:08:58', '2018-07-12 14:08:58'),
(3, 'Physics', 3, '1', '2018-07-25 10:59:22', '2018-07-25 10:59:22'),
(4, 'Biology', 4, '1', '2018-08-14 12:00:23', '2018-08-14 12:00:41'),
(5, 'Social Science', 11, '1', '2018-08-17 12:47:53', '2018-10-21 14:37:54'),
(6, 'English Honors', 8, '1', '2018-10-22 13:23:08', '2018-10-22 13:23:08'),
(7, 'Chemistry', 1, '1', '2018-10-27 12:20:20', '2018-10-27 12:20:20'),
(8, 'Maths', 1, '1', '2018-11-05 12:29:38', '2018-11-05 12:29:38'),
(9, 'SDwsdwqewqe', 0, '0', '2019-06-18 17:40:09', '2019-06-18 17:40:09'),
(10, 'SFSDFFSF', 3, '1', '2019-06-18 17:56:05', '2019-06-18 17:56:05');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `task_name` varchar(150) NOT NULL,
  `state` int(11) NOT NULL,
  `addCreateModified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_name`, `state`, `addCreateModified`) VALUES
(0, 'create', 0, '0000-00-00 00:00:00'),
(5, 'CBSL Meeting', 1, '2018-08-18 16:30:42'),
(6, 'School Demo at Delhi Public School', 1, '2018-08-24 12:36:30'),
(11, 'All is working find', 1, '2018-08-18 16:31:51'),
(26, 'Meetingdfg', 1, '2018-08-24 12:36:12'),
(27, 'Testing Sw', 0, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `transport_passangers`
--

CREATE TABLE `transport_passangers` (
  `id` int(11) UNSIGNED NOT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT '0',
  `passangerType` enum('0','1') DEFAULT '1' COMMENT 'Student Staff',
  `passangerId` int(11) UNSIGNED DEFAULT NULL,
  `pickUpPointId` int(11) UNSIGNED DEFAULT NULL,
  `vehicleId` int(11) UNSIGNED DEFAULT NULL,
  `routeId` int(11) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `transport_passenger_pp_interval`
--

CREATE TABLE `transport_passenger_pp_interval` (
  `id` int(11) UNSIGNED NOT NULL,
  `transportPassengerId` int(11) UNSIGNED DEFAULT NULL,
  `pickUpPointId` int(11) UNSIGNED DEFAULT NULL,
  `routeId` int(11) UNSIGNED DEFAULT NULL,
  `vehicleId` int(11) UNSIGNED DEFAULT NULL,
  `pickUpPointIntervalId` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_passenger_pp_interval`
--

INSERT INTO `transport_passenger_pp_interval` (`id`, `transportPassengerId`, `pickUpPointId`, `routeId`, `vehicleId`, `pickUpPointIntervalId`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 3, 1, 2, 2, 1, '1', 1, '2018-07-21 17:13:39', '2018-07-21 17:13:39'),
(2, 4, 1, 1, 1, 1, '0', 1, '2018-07-21 17:13:55', '2018-09-10 13:07:50'),
(3, 6, 2, 1, 1, 1, '1', 1, '2018-08-02 12:53:00', '2018-08-11 09:48:10'),
(4, 7, 3, 2, 2, 1, '1', 1, '2018-08-02 12:53:30', '2018-08-02 12:53:30'),
(5, 8, 3, 2, 2, 1, '1', 1, '2018-08-02 13:07:15', '2018-08-02 13:07:15'),
(6, 10, 2, 1, 1, 1, '1', 1, '2018-08-10 17:28:01', '2018-08-10 17:50:13'),
(7, 12, 1, 2, 3, 1, '1', 1, '2018-09-10 12:52:55', '2018-09-10 12:52:55'),
(8, 12, 1, 2, 3, 3, '1', 1, '2018-09-10 12:52:55', '2018-09-10 12:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `transport_pick_up_point`
--

CREATE TABLE `transport_pick_up_point` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `accountNameId` int(11) UNSIGNED DEFAULT '0',
  `address` varchar(50) DEFAULT NULL,
  `latitude` float(7,3) UNSIGNED DEFAULT NULL,
  `longitude` float(7,3) UNSIGNED DEFAULT NULL,
  `distance` float(5,2) UNSIGNED DEFAULT NULL,
  `perMonthCharges` smallint(5) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_pick_up_point`
--

INSERT INTO `transport_pick_up_point` (`id`, `name`, `accountNameId`, `address`, `latitude`, `longitude`, `distance`, `perMonthCharges`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, 'Pandav nagar', 0, 'New Delhi, Akshardham', NULL, NULL, 19.00, 1500, 1, '1', '2018-07-13 11:28:34', '2018-07-13 11:28:34'),
(2, 'Anand vihar', 0, 'New Delhi, Anand vihar', NULL, NULL, 25.00, 1600, 1, '1', '2018-07-13 11:29:14', '2018-07-13 11:29:14'),
(3, 'Preet Vihar5451', 0, 'Block A', NULL, NULL, 12.00, 100, 1, '1', '2018-07-19 15:12:52', '2019-01-14 14:48:21'),
(4, '#$$$#%$', 0, 'jfghjkrhkgrh', NULL, NULL, 87.00, 12000, 1, '1', '2018-07-23 15:04:37', '2018-07-23 15:04:37'),
(5, 'xcvgbdf', 0, 'fgh', NULL, NULL, 999.99, 65535, 1, '1', '2018-08-10 15:25:44', '2018-08-10 15:25:44'),
(6, 'Block B', 0, 'B Block Market', NULL, NULL, 32.00, 15000, 1, '1', '2018-08-10 16:08:47', '2018-08-10 16:10:31'),
(7, 'Test123', 0, 'Pick up point', NULL, NULL, 76.00, 15000, 1, '1', '2018-08-20 10:03:52', '2018-08-20 10:04:07'),
(8, 'test', 0, 'test', NULL, NULL, 45.00, 4654, 1, '1', '2018-08-20 10:05:30', '2018-08-20 11:34:37'),
(9, 'test', 0, 'test', NULL, NULL, 45.00, 4655, 1, '1', '2018-08-20 10:06:19', '2018-08-20 10:39:28'),
(10, 'Peeragarhi', 0, 'A Block', NULL, NULL, 35.00, 3500, 1, '1', '2018-08-20 11:11:26', '2018-08-20 11:11:26'),
(11, 'South Ex', 0, 'Gate no. 9', NULL, NULL, 30.00, 9000, 1, '1', '2018-08-20 11:12:44', '2018-08-20 11:12:44'),
(12, 'Lakshmi Nagar Test', 0, 'B block', NULL, NULL, 15.00, 1500, 1, '1', '2018-09-10 11:14:51', '2018-09-10 11:14:51'),
(13, 'qw', 0, 'wq', NULL, NULL, 12.00, 12, 1, '1', '2019-01-14 14:47:18', '2019-01-14 14:47:18');

-- --------------------------------------------------------

--
-- Table structure for table `transport_pick_up_point_interval`
--

CREATE TABLE `transport_pick_up_point_interval` (
  `id` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `accountNameId` tinyint(11) UNSIGNED DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT '1',
  `createdBy` int(11) UNSIGNED DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_pick_up_point_interval`
--

INSERT INTO `transport_pick_up_point_interval` (`id`, `name`, `accountNameId`, `flow`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 'Bus fee', 5, 1, '1', 1, '2018-07-13 12:45:26', '2018-07-13 12:45:26'),
(2, 'gfhfgt762112Q', 4, 1, '0', 1, '2018-08-11 14:14:23', '2018-08-11 14:14:29'),
(3, 'test head', 5, 1, '1', 1, '2018-08-20 15:04:43', '2018-08-20 15:04:43'),
(4, 'fgbcf', 0, 5, '0', 1, '2018-08-20 15:05:19', '2018-08-20 15:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `transport_route`
--

CREATE TABLE `transport_route` (
  `id` tinyint(11) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_route`
--

INSERT INTO `transport_route` (`id`, `name`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, 'Anand vihar- Uttam nagar', 1, '1', '2018-07-13 11:32:46', '2018-07-23 16:31:49'),
(2, 'Anand vihar- Uttam nagar', 1, '1', '2018-07-13 11:33:05', '2018-07-13 11:33:05'),
(3, 'Lakshmi nagar', 1, '1', '2018-07-19 16:43:43', '2018-07-19 16:44:43'),
(4, 'Bus Stop Gate no.-1', 1, '1', '2018-08-10 16:14:47', '2018-08-10 16:15:17'),
(5, 'Vivek Vihar', 1, '0', '2018-08-20 11:01:03', '2018-08-20 11:01:18'),
(6, 'Abc', 1, '0', '2018-08-20 11:08:52', '2018-08-20 11:08:52'),
(7, 'Pandav nagar test', 1, '1', '2018-08-20 11:09:46', '2018-08-20 11:09:46'),
(8, 'Gate no 8', 1, '1', '2018-08-20 11:10:05', '2018-08-20 11:10:05'),
(9, 'Gate no 5', 1, '1', '2018-08-20 11:10:14', '2018-08-20 11:10:14'),
(10, 'Gate no 5', 1, '1', '2018-08-20 11:10:24', '2018-08-20 11:27:02'),
(11, 'Gate no 8', 1, '1', '2018-08-20 11:10:30', '2018-08-20 11:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `transport_route_pick_up_point_map`
--

CREATE TABLE `transport_route_pick_up_point_map` (
  `pickUpPointId` int(11) UNSIGNED DEFAULT NULL,
  `routeId` int(11) UNSIGNED DEFAULT NULL,
  `flow` tinyint(2) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_route_pick_up_point_map`
--

INSERT INTO `transport_route_pick_up_point_map` (`pickUpPointId`, `routeId`, `flow`) VALUES
(1, 2, 1),
(1, 4, 1),
(1, 5, 1),
(1, 6, 1),
(1, 7, 1),
(2, 1, 1),
(2, 8, 1),
(3, 3, 1),
(6, 9, 1),
(6, 10, 1),
(6, 11, 1);

-- --------------------------------------------------------

--
-- Table structure for table `transport_student_fees`
--

CREATE TABLE `transport_student_fees` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `studentFeePaymentId` varchar(20) DEFAULT NULL,
  `feeDiscountId` tinyint(2) UNSIGNED DEFAULT NULL,
  `feeAmount` float(10,2) UNSIGNED NOT NULL,
  `feeFineAmount` float(10,2) UNSIGNED NOT NULL,
  `feeTotalAmount` float(10,2) UNSIGNED NOT NULL,
  `discountAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `bankAccountId` int(11) UNSIGNED DEFAULT '0',
  `paymentModeId` tinyint(4) UNSIGNED NOT NULL,
  `chequeDDNo` varchar(25) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `accountHolderName` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `paymentStatus` tinyint(2) UNSIGNED DEFAULT '2' COMMENT 'refrence of product_payment_status table',
  `confirmedOn` datetime DEFAULT '0000-00-00 00:00:00',
  `confirmBy` int(11) UNSIGNED DEFAULT NULL,
  `chequeDDCashStatus` enum('0','1','2') DEFAULT '0' COMMENT '0=not received,1=recieved,2=bounced',
  `chequeDDDate` date DEFAULT NULL,
  `draftPayableAt` varchar(255) DEFAULT NULL,
  `paymentRealizeDate` date DEFAULT NULL,
  `comments` varchar(255) DEFAULT NULL,
  `oldReceipt` varchar(50) DEFAULT NULL,
  `invoiceNo` varchar(20) DEFAULT NULL,
  `paymentReceivedDate` datetime DEFAULT NULL,
  `invoiceDate` datetime DEFAULT NULL,
  `invoiceEndDate` datetime DEFAULT NULL,
  `invoiceSent` tinyint(4) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `modifiedBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_student_fees`
--

INSERT INTO `transport_student_fees` (`id`, `studentId`, `studentFeePaymentId`, `feeDiscountId`, `feeAmount`, `feeFineAmount`, `feeTotalAmount`, `discountAmount`, `paidAmount`, `bankAccountId`, `paymentModeId`, `chequeDDNo`, `bankName`, `accountHolderName`, `location`, `paymentStatus`, `confirmedOn`, `confirmBy`, `chequeDDCashStatus`, `chequeDDDate`, `draftPayableAt`, `paymentRealizeDate`, `comments`, `oldReceipt`, `invoiceNo`, `paymentReceivedDate`, `invoiceDate`, `invoiceEndDate`, `invoiceSent`, `createdBy`, `modifiedBy`, `created`, `modified`) VALUES
(1, 3, 'B20180723-449547', 0, 1500.00, 0.00, 1500.00, 0.00, 1500.00, 0, 1, NULL, NULL, NULL, 'Delhi', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '', '954-7-1', '2018-07-23 00:00:00', '2018-07-23 14:23:39', NULL, NULL, 1, NULL, '2018-07-23 14:23:39', '2018-12-03 05:16:07'),
(2, 2, 'E20180802-830289', 0, 1500.00, 0.00, 1500.00, 0.00, 1500.00, 0, 1, NULL, NULL, NULL, 'Pandav nagar', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, 'asdfs', '123', '028-9-2', '2018-08-02 00:00:00', '2018-08-02 13:01:37', NULL, NULL, 1, NULL, '2018-08-02 13:01:37', '2018-08-02 13:01:37'),
(3, 11, 'F20180810-420650', 0, 1600.00, 0.00, 1600.00, 0.00, 1600.00, 0, 1, NULL, NULL, NULL, 'Pandav nagar', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '123', '065-0-3', '2018-08-10 00:00:00', '2018-08-10 17:35:40', NULL, NULL, 1, NULL, '2018-08-10 17:35:40', '2018-08-10 17:35:40'),
(4, 9, 'G20180811-267737', 0, 100.00, 0.00, 100.00, 95.00, 5.00, 0, 1, '', '', '', 'delhi', 1, '0000-00-00 00:00:00', NULL, '0', '0000-00-00', '', NULL, '', '', '773-7-4', '2018-08-11 00:00:00', '2018-08-11 12:41:46', NULL, NULL, 1, NULL, '2018-08-11 12:41:46', '2018-12-03 11:49:53');

-- --------------------------------------------------------

--
-- Table structure for table `transport_student_fees_history`
--

CREATE TABLE `transport_student_fees_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `studentFeePaymentId` varchar(20) DEFAULT NULL,
  `feeDiscountId` tinyint(2) UNSIGNED DEFAULT NULL,
  `feeAmount` float(10,2) UNSIGNED NOT NULL,
  `feeFineAmount` float(10,2) UNSIGNED NOT NULL,
  `feeTotalAmount` float(10,2) UNSIGNED NOT NULL,
  `discountAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(10,2) UNSIGNED DEFAULT NULL,
  `bankAccountId` int(11) UNSIGNED DEFAULT '0',
  `paymentModeId` tinyint(4) UNSIGNED NOT NULL,
  `chequeDDNo` varchar(25) DEFAULT NULL,
  `bankName` varchar(100) DEFAULT NULL,
  `accountHolderName` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `paymentStatus` tinyint(2) UNSIGNED DEFAULT '2' COMMENT 'refrence of product_payment_status table',
  `confirmedOn` datetime DEFAULT '0000-00-00 00:00:00',
  `confirmBy` int(11) UNSIGNED DEFAULT NULL,
  `chequeDDCashStatus` enum('0','1','2') DEFAULT '0' COMMENT '0=not received,1=recieved,2=bounced',
  `chequeDDDate` date DEFAULT NULL,
  `draftPayableAt` varchar(255) DEFAULT NULL,
  `paymentRealizeDate` date DEFAULT NULL,
  `comments` varchar(255) DEFAULT NULL,
  `oldReceipt` varchar(50) DEFAULT NULL,
  `invoiceNo` varchar(20) DEFAULT NULL,
  `paymentReceivedDate` datetime DEFAULT NULL,
  `invoiceDate` datetime DEFAULT NULL,
  `invoiceEndDate` datetime DEFAULT NULL,
  `invoiceSent` tinyint(4) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `modifiedBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_student_fees_history`
--

INSERT INTO `transport_student_fees_history` (`id`, `studentId`, `studentFeePaymentId`, `feeDiscountId`, `feeAmount`, `feeFineAmount`, `feeTotalAmount`, `discountAmount`, `paidAmount`, `bankAccountId`, `paymentModeId`, `chequeDDNo`, `bankName`, `accountHolderName`, `location`, `paymentStatus`, `confirmedOn`, `confirmBy`, `chequeDDCashStatus`, `chequeDDDate`, `draftPayableAt`, `paymentRealizeDate`, `comments`, `oldReceipt`, `invoiceNo`, `paymentReceivedDate`, `invoiceDate`, `invoiceEndDate`, `invoiceSent`, `createdBy`, `modifiedBy`, `created`, `modified`) VALUES
(1, 3, 'B20180723-449547', 0, 1500.00, 0.00, 1500.00, 0.00, 1500.00, 0, 1, NULL, NULL, NULL, 'Delhi', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '', '954-7-1', '2018-07-23 00:00:00', '2018-07-23 14:23:39', NULL, NULL, 1, NULL, '2018-07-23 14:23:39', '2018-07-23 14:23:39'),
(4, 9, 'G20180811-267737', 0, 100.00, 0.00, 100.00, 0.00, 100.00, 0, 1, NULL, NULL, NULL, 'delhi', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '', '773-7-4', '2018-08-11 00:00:00', '2018-08-11 12:41:46', NULL, NULL, 1, NULL, '2018-08-11 12:41:46', '2018-08-11 12:41:46'),
(1, 3, 'B20180723-449547', 0, 1500.00, 0.00, 1500.00, 100.00, 1400.00, 0, 1, NULL, NULL, NULL, 'Delhi', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '', '954-7-1', '2018-07-23 00:00:00', '2018-07-23 14:23:39', NULL, NULL, 1, NULL, '2018-07-23 14:23:39', '2018-12-03 05:13:20'),
(1, 3, 'B20180723-449547', 0, 1500.00, 0.00, 1500.00, 100.00, 1400.00, 0, 1, NULL, NULL, NULL, 'Delhi', 1, '0000-00-00 00:00:00', NULL, '1', NULL, NULL, NULL, '', '', '954-7-1', '2018-07-23 00:00:00', '2018-07-23 14:23:39', NULL, NULL, 1, NULL, '2018-07-23 14:23:39', '2018-12-03 05:15:59'),
(4, 9, 'G20180811-267737', 0, 100.00, 0.00, 100.00, 0.00, 100.00, 0, 1, '', '', '', 'delhi', 1, '0000-00-00 00:00:00', NULL, '1', '0000-00-00', '', NULL, '', '', '773-7-4', '2018-08-11 00:00:00', '2018-08-11 12:41:46', NULL, NULL, 1, NULL, '2018-08-11 12:41:46', '2018-11-29 10:48:04'),
(4, 9, 'G20180811-267737', 0, 100.00, 0.00, 100.00, 95.00, 5.00, 0, 1, '', '', '', 'delhi', 1, '0000-00-00 00:00:00', NULL, '1', '0000-00-00', '', NULL, '', '', '773-7-4', '2018-08-11 00:00:00', '2018-08-11 12:41:46', NULL, NULL, 1, NULL, '2018-08-11 12:41:46', '2018-12-03 11:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `transport_student_fee_map`
--

CREATE TABLE `transport_student_fee_map` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `trasnportPassengerPPIntervalId` int(11) UNSIGNED DEFAULT NULL,
  `academicYearId` tinyint(2) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `feeAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `feeFineAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `totalAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `discountAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `isPartialFee` enum('0','1') DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_student_fee_map`
--

INSERT INTO `transport_student_fee_map` (`id`, `studentFeeId`, `studentId`, `trasnportPassengerPPIntervalId`, `academicYearId`, `classId`, `sectionId`, `feeAmount`, `feeFineAmount`, `totalAmount`, `discountAmount`, `paidAmount`, `isPartialFee`, `isActive`, `created`, `modified`) VALUES
(1, 1, 3, 1, 2, 2, 2, 1500.00, 0.00, 1500.00, 0.00, 1500.00, '0', '1', '2018-07-23 14:23:39', '2018-12-03 05:16:07'),
(2, 2, 2, 2, 1, 1, 1, 1500.00, 0.00, 1500.00, 0.00, 1500.00, '0', '1', '2018-08-02 13:01:37', '2018-08-02 13:01:37'),
(3, 3, 11, 6, 1, 3, 3, 1600.00, 0.00, 1600.00, 0.00, 1600.00, '0', '1', '2018-08-10 17:35:40', '2018-08-10 17:35:40'),
(4, 4, 9, 5, 1, 1, 1, 100.00, 0.00, 100.00, 95.00, 5.00, '0', '1', '2018-08-11 12:41:46', '2018-12-03 11:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `transport_student_fee_map_history`
--

CREATE TABLE `transport_student_fee_map_history` (
  `id` int(11) UNSIGNED NOT NULL,
  `studentFeeId` int(11) UNSIGNED DEFAULT NULL,
  `studentId` int(11) UNSIGNED DEFAULT NULL,
  `trasnportPassengerPPIntervalId` int(11) UNSIGNED DEFAULT NULL,
  `academicYearId` int(11) UNSIGNED DEFAULT NULL,
  `classId` tinyint(2) UNSIGNED DEFAULT '0',
  `sectionId` tinyint(2) UNSIGNED DEFAULT '0',
  `feeAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `feeFineAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `totalAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `discountAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `paidAmount` float(7,2) UNSIGNED DEFAULT NULL,
  `isPartialFee` enum('0','1') DEFAULT '0',
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_student_fee_map_history`
--

INSERT INTO `transport_student_fee_map_history` (`id`, `studentFeeId`, `studentId`, `trasnportPassengerPPIntervalId`, `academicYearId`, `classId`, `sectionId`, `feeAmount`, `feeFineAmount`, `totalAmount`, `discountAmount`, `paidAmount`, `isPartialFee`, `isActive`, `created`, `modified`) VALUES
(4, 4, 9, 5, 1, 1, 1, 100.00, 0.00, 100.00, 0.00, 100.00, '0', '1', '2018-08-11 12:41:46', '2018-08-11 12:41:46'),
(4, 4, 9, 5, 1, 1, 1, 100.00, 0.00, 100.00, 50.00, 50.00, '0', '1', '2018-08-11 12:41:46', '2018-11-29 10:48:14'),
(1, 1, 3, 1, 2, 2, 2, 1500.00, 0.00, 1500.00, 0.00, 1500.00, '0', '1', '2018-07-23 14:23:39', '2018-07-23 14:23:39'),
(1, 1, 3, 1, 2, 2, 2, 1500.00, 0.00, 1500.00, 100.00, 1400.00, '0', '1', '2018-07-23 14:23:39', '2018-12-03 05:13:20'),
(1, 1, 3, 1, 2, 2, 2, 1500.00, 0.00, 1500.00, 0.00, 1500.00, '0', '1', '2018-07-23 14:23:39', '2018-12-03 05:13:34'),
(1, 1, 3, 1, 2, 2, 2, 1500.00, 0.00, 1500.00, 100.00, 1400.00, '0', '1', '2018-07-23 14:23:39', '2018-12-03 05:15:59'),
(4, 4, 9, 5, 1, 1, 1, 100.00, 0.00, 100.00, 90.00, 10.00, '0', '1', '2018-08-11 12:41:46', '2018-11-29 10:50:18');

-- --------------------------------------------------------

--
-- Table structure for table `transport_vehicles`
--

CREATE TABLE `transport_vehicles` (
  `id` tinyint(11) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `registrationNo` varchar(50) DEFAULT NULL,
  `purchaseDate` date DEFAULT NULL,
  `vehicleType` enum('Auto','Bus','Cab','Pickup Van','Rikshaw') DEFAULT NULL,
  `capacity` smallint(3) UNSIGNED DEFAULT NULL,
  `vehicleMake` varchar(20) DEFAULT NULL,
  `vehicleModel` varchar(20) DEFAULT NULL,
  `marketValue` float(10,2) UNSIGNED DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_vehicles`
--

INSERT INTO `transport_vehicles` (`id`, `name`, `registrationNo`, `purchaseDate`, `vehicleType`, `capacity`, `vehicleMake`, `vehicleModel`, `marketValue`, `createdBy`, `isActive`, `created`, `modified`) VALUES
(1, 'Cab', 'D20180613', '2018-07-12', 'Cab', 5, 'Tata', 'Ford', 100000000.00, 1, '1', '2018-07-13 12:36:59', '2018-12-24 14:02:46'),
(2, 'Bus', 'E20180621655', '0000-00-00', 'Bus', 50, 'Mahindra', 'Volvo', 2500000.00, 1, '1', '2018-07-13 12:37:58', '2018-07-13 12:37:58'),
(3, 'Ericksaw', '125', '0000-00-00', 'Auto', 8, 'steel', '4563543', 1234666.00, 1, '1', '2018-07-20 12:23:30', '2018-07-21 12:17:08'),
(4, 'Bus', '12345', '0000-00-00', 'Auto', 3, 'tata', 'tata', 67.00, 1, '1', '2018-07-20 14:21:09', '2018-07-20 14:24:14'),
(5, '%$%$%%$', '%$%$%$%$', '2018-07-08', 'Auto', 67, '', '', 0.00, 1, '1', '2018-07-23 16:51:20', '2018-07-23 16:51:20'),
(6, 'Truck', '78787', '2013-07-02', 'Bus', 7, '#@', '#@#``', 5565.00, 1, '0', '2018-07-23 17:07:06', '2018-07-23 17:07:06'),
(7, 'Wagon R', '12345678', '2018-07-04', 'Cab', 56, 'Steel', 'ABC1234', 757346.00, 1, '1', '2018-07-23 17:16:41', '2018-07-24 10:05:34'),
(8, 'vhbcvb', '54645', '2018-07-31', 'Auto', 32, 'yhtrghf445345', 'hgfgh45645', 546754.00, 1, '1', '2018-07-31 17:12:15', '2018-07-31 17:12:15'),
(9, 'hhhhhhhhhhhhh', 'D2018061301655797', '2018-07-04', 'Auto', 456, 'Tata', 'Volvo', 3000000.00, 1, '1', '2018-07-31 17:40:00', '2018-07-31 17:40:23'),
(11, 'Baleno', 'Abcde12345', '2018-08-01', 'Cab', 120, '', '', 0.00, 1, '1', '2018-08-20 12:17:40', '2018-08-20 12:17:40'),
(12, 'test data', '4756476', '2018-08-02', 'Cab', 78, '', '', 0.00, 1, '1', '2018-08-20 12:52:06', '2018-08-20 12:52:06'),
(13, 'HR06AA7128', 'HR06AA7128', '2018-12-05', 'Cab', 4, '2013', '2013', 258000.00, 1, '1', '2018-12-24 12:17:55', '2018-12-24 12:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `transport_vehicle_driver`
--

CREATE TABLE `transport_vehicle_driver` (
  `id` int(11) UNSIGNED NOT NULL,
  `vehicleId` int(11) UNSIGNED DEFAULT NULL,
  `staffId` int(11) UNSIGNED DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `mobileNo` varchar(15) DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_vehicle_driver`
--

INSERT INTO `transport_vehicle_driver` (`id`, `vehicleId`, `staffId`, `name`, `mobileNo`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 2, 16, 'Santosh mahto', '8877888888', '1', 1, '2018-07-13 12:49:13', '2018-07-31 17:49:27'),
(2, 1, 2, 'Rakesh sharma', '9089098765', '1', 1, '2018-07-13 13:02:01', '2018-07-13 13:02:01'),
(3, 3, 20, 'Shivat', '9988776655', '1', 1, '2018-07-29 14:52:59', '2018-08-20 13:18:31'),
(4, 12, 26, 'Kishore Kumar', '9869586986', '1', 1, '2018-08-20 13:05:55', '2018-08-20 13:05:55'),
(5, 4, 23, 'asdfisadu', '9874563215', '1', 1, '2018-12-29 11:37:22', '2018-12-29 11:37:22');

-- --------------------------------------------------------

--
-- Table structure for table `transport_vehicle_route`
--

CREATE TABLE `transport_vehicle_route` (
  `id` int(11) UNSIGNED NOT NULL,
  `vehicleId` int(11) UNSIGNED DEFAULT NULL,
  `routeId` int(11) UNSIGNED DEFAULT NULL,
  `isActive` enum('0','1') DEFAULT NULL,
  `createdBy` int(11) UNSIGNED DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transport_vehicle_route`
--

INSERT INTO `transport_vehicle_route` (`id`, `vehicleId`, `routeId`, `isActive`, `createdBy`, `created`, `modified`) VALUES
(1, 1, 1, '1', 1, '2018-07-13 12:41:39', '2018-07-20 08:37:42'),
(2, 2, 2, '0', 1, '2018-07-20 17:51:23', '2018-07-20 17:51:23'),
(3, 3, 2, '1', 1, '2018-08-10 16:34:49', '2018-08-10 16:34:49'),
(4, 4, 2, '0', 1, '2018-08-10 16:38:39', '2018-08-10 16:38:39'),
(5, 10, 7, '1', 1, '2018-08-20 12:46:39', '2018-08-20 12:46:39'),
(6, 11, 3, '1', 1, '2018-08-20 12:47:28', '2018-08-20 12:47:28'),
(7, 9, 11, '0', 1, '2018-08-20 12:47:51', '2018-08-24 17:52:42'),
(8, 5, 8, '0', 1, '2018-08-20 12:47:57', '2018-08-20 12:47:57'),
(9, 7, 8, '0', 1, '2018-08-20 12:48:12', '2018-08-20 12:48:12'),
(10, 8, 9, '0', 1, '2018-08-20 12:48:23', '2018-08-20 12:48:23'),
(11, 12, 3, '0', 1, '2018-08-20 12:52:19', '2018-08-20 12:52:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_bank_accounts`
--
ALTER TABLE `account_bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bank_acc_no_name` (`bankAccountNumber`,`name`);

--
-- Indexes for table `account_class`
--
ALTER TABLE `account_class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_groups`
--
ALTER TABLE `account_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_name`
--
ALTER TABLE `account_name`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_vouchers`
--
ALTER TABLE `account_vouchers`
  ADD PRIMARY KEY (`voucherId`),
  ADD KEY `idx_voucher_date` (`voucherDate`),
  ADD KEY `id_account_name_flow` (`accountNameId`,`flowType`),
  ADD KEY `idx_voucher_type` (`voucherType`);

--
-- Indexes for table `account_vouchers_history`
--
ALTER TABLE `account_vouchers_history`
  ADD KEY `idx_voucher_date` (`voucherDate`),
  ADD KEY `id_account_name_flow` (`accountNameId`,`flowType`),
  ADD KEY `idx_voucher_type` (`voucherType`);

--
-- Indexes for table `acedemic_years`
--
ALTER TABLE `acedemic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ac_name` (`name`);

--
-- Indexes for table `advance_salary`
--
ALTER TABLE `advance_salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assign_staff_ac_cl_se_sub` (`staffId`,`academicYearId`,`classId`,`sectionId`,`subjectId`);

--
-- Indexes for table `assignment_student`
--
ALTER TABLE `assignment_student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_stu_assignid` (`studentId`,`assignmentId`);

--
-- Indexes for table `attendance_managers`
--
ALTER TABLE `attendance_managers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_staff`
--
ALTER TABLE `attendance_staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_staff_attendance_date` (`staffId`,`attendanceDate`);

--
-- Indexes for table `attendance_student`
--
ALTER TABLE `attendance_student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_student_attendance_date` (`studentId`,`classId`,`sectionId`,`lectureTimeTableId`,`attendanceDate`);

--
-- Indexes for table `bank_master`
--
ALTER TABLE `bank_master`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bank_name` (`bank_name`);

--
-- Indexes for table `boards`
--
ALTER TABLE `boards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_almirah`
--
ALTER TABLE `book_almirah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_almirah_rack`
--
ALTER TABLE `book_almirah_rack`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_almirah_rack_mapping`
--
ALTER TABLE `book_almirah_rack_mapping`
  ADD UNIQUE KEY `claa_section` (`almirah_id`,`rack_id`);

--
-- Indexes for table `book_image`
--
ALTER TABLE `book_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_issue`
--
ALTER TABLE `book_issue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `calendar_events`
--
ALTER TABLE `calendar_events`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `category_master`
--
ALTER TABLE `category_master`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cat_name` (`category_name`);

--
-- Indexes for table `cheque_bounce`
--
ALTER TABLE `cheque_bounce`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stateId` (`stateId`),
  ADD KEY `citiesCountryId` (`countryId`);

--
-- Indexes for table `ci_sessions`
--
ALTER TABLE `ci_sessions`
  ADD PRIMARY KEY (`session_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`name`);

--
-- Indexes for table `class_sections`
--
ALTER TABLE `class_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sec_name` (`name`);

--
-- Indexes for table `class_section_map`
--
ALTER TABLE `class_section_map`
  ADD UNIQUE KEY `claa_section` (`classId`,`sectionId`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `edu_name` (`name`);

--
-- Indexes for table `education_category`
--
ALTER TABLE `education_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `edu_name` (`name`);

--
-- Indexes for table `education_medium`
--
ALTER TABLE `education_medium`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiry_details`
--
ALTER TABLE `enquiry_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ac_int_cla_sec_sub` (`academicYearId`,`examIntervalId`,`classId`,`sectionId`,`subjectId`);

--
-- Indexes for table `exam_assessment`
--
ALTER TABLE `exam_assessment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_intervals`
--
ALTER TABLE `exam_intervals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_part`
--
ALTER TABLE `exam_part`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_skills`
--
ALTER TABLE `exam_skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_skills_category`
--
ALTER TABLE `exam_skills_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_student_map`
--
ALTER TABLE `exam_student_map`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_discounts`
--
ALTER TABLE `fee_discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `fee_dis_category`
--
ALTER TABLE `fee_dis_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_frequency`
--
ALTER TABLE `fee_frequency`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_head`
--
ALTER TABLE `fee_head`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_types`
--
ALTER TABLE `fee_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_work`
--
ALTER TABLE `home_work`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_work_description`
--
ALTER TABLE `home_work_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostel_floor_details`
--
ALTER TABLE `hostel_floor_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hostel_id` (`hostel_id`,`floor_number`);

--
-- Indexes for table `hostel_rooms`
--
ALTER TABLE `hostel_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostel_room_allotment`
--
ALTER TABLE `hostel_room_allotment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `house_master`
--
ALTER TABLE `house_master`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `house_name` (`house_name`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_period`
--
ALTER TABLE `leave_period`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_reasons`
--
ALTER TABLE `leave_reasons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_staff`
--
ALTER TABLE `leave_staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lecture_attendance`
--
ALTER TABLE `lecture_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_ttid_lectdate` (`lectureTimeTableId`,`lectureDate`);

--
-- Indexes for table `lecture_time_interval`
--
ALTER TABLE `lecture_time_interval`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lecture_time_table`
--
ALTER TABLE `lecture_time_table`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_ay_classsection_week_sub_interval` (`academicYearId`,`classId`,`sectionId`,`weekDay`,`lectureIntervalId`);

--
-- Indexes for table `library_member`
--
ALTER TABLE `library_member`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loghistory`
--
ALTER TABLE `loghistory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_frequency`
--
ALTER TABLE `mn_frequency`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_iterations`
--
ALTER TABLE `mn_iterations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_modes`
--
ALTER TABLE `mn_modes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_modules`
--
ALTER TABLE `mn_modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_notifications`
--
ALTER TABLE `mn_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mn_notification_class_section_map`
--
ALTER TABLE `mn_notification_class_section_map`
  ADD UNIQUE KEY `idx_nid_cid_sid` (`notificationId`,`classId`,`sectionId`);

--
-- Indexes for table `mn_notification_template_map`
--
ALTER TABLE `mn_notification_template_map`
  ADD UNIQUE KEY `idx_nid_tid` (`notificationId`,`templateId`);

--
-- Indexes for table `mn_templates`
--
ALTER TABLE `mn_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mode_of_enquiry`
--
ALTER TABLE `mode_of_enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `module_actions`
--
ALTER TABLE `module_actions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `month`
--
ALTER TABLE `month`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notice_detail`
--
ALTER TABLE `notice_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notice_type`
--
ALTER TABLE `notice_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `od`
--
ALTER TABLE `od`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_student_map`
--
ALTER TABLE `parent_student_map`
  ADD UNIQUE KEY `id_p_s_id` (`parentId`,`studentId`);

--
-- Indexes for table `payment_modes`
--
ALTER TABLE `payment_modes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_status`
--
ALTER TABLE `payment_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `religion_master`
--
ALTER TABLE `religion_master`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rel_name` (`religion_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_action_map`
--
ALTER TABLE `role_action_map`
  ADD UNIQUE KEY `idx_role_action_ids` (`roleId`,`moduleActionId`);

--
-- Indexes for table `school_detail`
--
ALTER TABLE `school_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sibling_history`
--
ALTER TABLE `sibling_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_event`
--
ALTER TABLE `site_event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_event_gallery`
--
ALTER TABLE `site_event_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_module_name`
--
ALTER TABLE `site_module_name`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_pages`
--
ALTER TABLE `site_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_education_details`
--
ALTER TABLE `staff_education_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_od_map`
--
ALTER TABLE `staff_od_map`
  ADD UNIQUE KEY `idx_staff_action_ids` (`staffId`,`odId`);

--
-- Indexes for table `staff_personal_details`
--
ALTER TABLE `staff_personal_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_salary`
--
ALTER TABLE `staff_salary`
  ADD UNIQUE KEY `idx_staff_sc_y_m` (`staffId`,`salaryComponentId`,`month`,`year`);

--
-- Indexes for table `staff_salary_components`
--
ALTER TABLE `staff_salary_components`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_salary_declared`
--
ALTER TABLE `staff_salary_declared`
  ADD UNIQUE KEY `idx_staffId_sc` (`staffId`,`salaryComponentId`);

--
-- Indexes for table `staff_type`
--
ALTER TABLE `staff_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_work_experiences`
--
ALTER TABLE `staff_work_experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countryId` (`countryId`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sr_id` (`srId`),
  ADD KEY `idx_ay_class_section` (`academicYearId`,`boardId`,`classId`,`sectionId`),
  ADD KEY `idx_uname_email` (`username`,`email`);

--
-- Indexes for table `students_history`
--
ALTER TABLE `students_history`
  ADD KEY `idx_student_history_id` (`id`);

--
-- Indexes for table `student_details`
--
ALTER TABLE `student_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stdetail_sid` (`studentId`);

--
-- Indexes for table `student_enquiry`
--
ALTER TABLE `student_enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fee_details`
--
ALTER TABLE `student_fee_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fee_map`
--
ALTER TABLE `student_fee_map`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stfeeid_sid_feeid_clas_sec` (`studentFeeId`,`studentId`,`feeId`,`classId`,`sectionId`);

--
-- Indexes for table `student_gate_pass`
--
ALTER TABLE `student_gate_pass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_house`
--
ALTER TABLE `student_house`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_logactions`
--
ALTER TABLE `student_logactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_notifications`
--
ALTER TABLE `student_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `study_material`
--
ALTER TABLE `study_material`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `study_material_description`
--
ALTER TABLE `study_material_description`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_name` (`name`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_passangers`
--
ALTER TABLE `transport_passangers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pic_veh_rou` (`passangerId`,`pickUpPointId`,`vehicleId`,`routeId`);

--
-- Indexes for table `transport_passenger_pp_interval`
--
ALTER TABLE `transport_passenger_pp_interval`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_p_pp_r_v_ppi` (`transportPassengerId`,`pickUpPointId`,`routeId`,`vehicleId`,`pickUpPointIntervalId`);

--
-- Indexes for table `transport_pick_up_point`
--
ALTER TABLE `transport_pick_up_point`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_pick_up_point_interval`
--
ALTER TABLE `transport_pick_up_point_interval`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_route`
--
ALTER TABLE `transport_route`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_route_pick_up_point_map`
--
ALTER TABLE `transport_route_pick_up_point_map`
  ADD KEY `idx_pickuppoint_route_idx` (`pickUpPointId`,`routeId`,`flow`);

--
-- Indexes for table `transport_student_fees`
--
ALTER TABLE `transport_student_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fee_stid` (`studentId`),
  ADD KEY `idx_fee_payrecdate` (`paymentReceivedDate`),
  ADD KEY `idx_fee_paymid` (`studentFeePaymentId`),
  ADD KEY `idx_fee_paymodid` (`paymentModeId`);

--
-- Indexes for table `transport_student_fee_map`
--
ALTER TABLE `transport_student_fee_map`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ay_stid_ppintid_clas_sec` (`academicYearId`,`studentFeeId`,`studentId`,`trasnportPassengerPPIntervalId`,`classId`,`sectionId`);

--
-- Indexes for table `transport_vehicles`
--
ALTER TABLE `transport_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vec_name` (`registrationNo`);

--
-- Indexes for table `transport_vehicle_driver`
--
ALTER TABLE `transport_vehicle_driver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_vehicle_route`
--
ALTER TABLE `transport_vehicle_route`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_route_vehicle` (`vehicleId`,`routeId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_bank_accounts`
--
ALTER TABLE `account_bank_accounts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `account_class`
--
ALTER TABLE `account_class`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `account_groups`
--
ALTER TABLE `account_groups`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `account_name`
--
ALTER TABLE `account_name`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `account_vouchers`
--
ALTER TABLE `account_vouchers`
  MODIFY `voucherId` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `acedemic_years`
--
ALTER TABLE `acedemic_years`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `advance_salary`
--
ALTER TABLE `advance_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `assignment_student`
--
ALTER TABLE `assignment_student`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `attendance_managers`
--
ALTER TABLE `attendance_managers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attendance_staff`
--
ALTER TABLE `attendance_staff`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `attendance_student`
--
ALTER TABLE `attendance_student`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `bank_master`
--
ALTER TABLE `bank_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `boards`
--
ALTER TABLE `boards`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `book_almirah`
--
ALTER TABLE `book_almirah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `book_almirah_rack`
--
ALTER TABLE `book_almirah_rack`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `book_image`
--
ALTER TABLE `book_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `book_issue`
--
ALTER TABLE `book_issue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `calendar_events`
--
ALTER TABLE `calendar_events`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `category_master`
--
ALTER TABLE `category_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cheque_bounce`
--
ALTER TABLE `cheque_bounce`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2322;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `class_sections`
--
ALTER TABLE `class_sections`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` smallint(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=276;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `education_category`
--
ALTER TABLE `education_category`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `education_medium`
--
ALTER TABLE `education_medium`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enquiry_details`
--
ALTER TABLE `enquiry_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `exam_assessment`
--
ALTER TABLE `exam_assessment`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_intervals`
--
ALTER TABLE `exam_intervals`
  MODIFY `id` smallint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `exam_part`
--
ALTER TABLE `exam_part`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_skills`
--
ALTER TABLE `exam_skills`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_skills_category`
--
ALTER TABLE `exam_skills_category`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `exam_student_map`
--
ALTER TABLE `exam_student_map`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `fee_discounts`
--
ALTER TABLE `fee_discounts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_dis_category`
--
ALTER TABLE `fee_dis_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `fee_frequency`
--
ALTER TABLE `fee_frequency`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_head`
--
ALTER TABLE `fee_head`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_types`
--
ALTER TABLE `fee_types`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `home_work`
--
ALTER TABLE `home_work`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `home_work_description`
--
ALTER TABLE `home_work_description`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `hostel_floor_details`
--
ALTER TABLE `hostel_floor_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `hostel_rooms`
--
ALTER TABLE `hostel_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hostel_room_allotment`
--
ALTER TABLE `hostel_room_allotment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `house_master`
--
ALTER TABLE `house_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_period`
--
ALTER TABLE `leave_period`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leave_reasons`
--
ALTER TABLE `leave_reasons`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leave_staff`
--
ALTER TABLE `leave_staff`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lecture_attendance`
--
ALTER TABLE `lecture_attendance`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lecture_time_interval`
--
ALTER TABLE `lecture_time_interval`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lecture_time_table`
--
ALTER TABLE `lecture_time_table`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `library_member`
--
ALTER TABLE `library_member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=263;

--
-- AUTO_INCREMENT for table `loghistory`
--
ALTER TABLE `loghistory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `mn_frequency`
--
ALTER TABLE `mn_frequency`
  MODIFY `id` tinyint(4) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mn_iterations`
--
ALTER TABLE `mn_iterations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mn_modes`
--
ALTER TABLE `mn_modes`
  MODIFY `id` tinyint(4) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mn_modules`
--
ALTER TABLE `mn_modules`
  MODIFY `id` tinyint(4) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mn_notifications`
--
ALTER TABLE `mn_notifications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mn_templates`
--
ALTER TABLE `mn_templates`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mode_of_enquiry`
--
ALTER TABLE `mode_of_enquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=464;

--
-- AUTO_INCREMENT for table `notice_detail`
--
ALTER TABLE `notice_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notice_type`
--
ALTER TABLE `notice_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `religion_master`
--
ALTER TABLE `religion_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `school_detail`
--
ALTER TABLE `school_detail`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sibling_history`
--
ALTER TABLE `sibling_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `site_event`
--
ALTER TABLE `site_event`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `site_event_gallery`
--
ALTER TABLE `site_event_gallery`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staffs`
--
ALTER TABLE `staffs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `staff_salary_components`
--
ALTER TABLE `staff_salary_components`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `student_details`
--
ALTER TABLE `student_details`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_enquiry`
--
ALTER TABLE `student_enquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `student_fee_details`
--
ALTER TABLE `student_fee_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_gate_pass`
--
ALTER TABLE `student_gate_pass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_logactions`
--
ALTER TABLE `student_logactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_notifications`
--
ALTER TABLE `student_notifications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `study_material`
--
ALTER TABLE `study_material`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `study_material_description`
--
ALTER TABLE `study_material_description`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transport_passangers`
--
ALTER TABLE `transport_passangers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transport_pick_up_point`
--
ALTER TABLE `transport_pick_up_point`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transport_pick_up_point_interval`
--
ALTER TABLE `transport_pick_up_point_interval`
  MODIFY `id` tinyint(2) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transport_route`
--
ALTER TABLE `transport_route`
  MODIFY `id` tinyint(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `transport_vehicles`
--
ALTER TABLE `transport_vehicles`
  MODIFY `id` tinyint(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transport_vehicle_driver`
--
ALTER TABLE `transport_vehicle_driver`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transport_vehicle_route`
--
ALTER TABLE `transport_vehicle_route`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
