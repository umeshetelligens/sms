INSERT INTO module_actions VALUES (NULL,8,'Events','Events','event/listing','1',9,'1',NOW(),NOW());

INSERT INTO module_actions VALUES (NULL,8,'Add Event','Add Event','event/add','0',10,'1',NOW(),NOW());


INSERT INTO module_actions VALUES (NULL,8,'Edit Event','Edit Event','event/edit','0',11,'1',NOW(),NOW());

INSERT INTO module_actions VALUES (NULL,8,'Event Gallery','Event Gallery','event/gallery','0',12,'1',NOW(),NOW());

CREATE TABLE `site_event` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) DEFAULT NULL,
  `eventDate` DATE DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `eventGalleryId` INT(11) UNSIGNED DEFAULT NULL,
  `isActive` TINYINT(2) UNSIGNED DEFAULT NULL,
  `createdBy` INT(11) UNSIGNED DEFAULT NULL,
  `created` DATETIME DEFAULT NULL,
  `modified` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=latin1;

CREATE TABLE `site_event_gallery` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `eventId` INT(11) UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `flow` TINYINT(2) UNSIGNED DEFAULT NULL,
  `fileName` VARCHAR(255) DEFAULT NULL,
  `isAlbumCover` TINYINT(2) UNSIGNED DEFAULT NULL,
  `isActive` TINYINT(2) UNSIGNED DEFAULT NULL,
  `created` DATETIME DEFAULT NULL,
  `modified` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=latin1;

ALTER TABLE  `fees` ADD  `refFeeId` INT( 11 ) UNSIGNED NOT NULL DEFAULT  '0' COMMENT  'refFeeId for create yearly fees' AFTER `id` ;




insert into fees select 
NULL,f.id,4, f.`feeTypeId`, f.`feeHeadId`, f.`name`, f.`flow`, f.`fees`, f.`feeFinePerDay`, DATE_ADD(f.feeCollectionStartDate, INTERVAL 1 YEAR)  feeCollectionStartDate, DATE_ADD(f.feeCollectionEndDate, INTERVAL 1 YEAR) feeCollectionEndDate, DATE_ADD(f.validFrom, INTERVAL 1 YEAR) validFrom, DATE_ADD(f.validTo, INTERVAL 1 YEAR) validTo, DATE_ADD(f.startDate, INTERVAL 1 YEAR) startDate, DATE_ADD(f.endDate, INTERVAL 1 YEAR) endDate, f.`isActive`, NOW(), NOW()

from fees f where f.academicYearId=3 order by f.id asc;

ALTER TABLE `holidays` ADD COLUMN `holidayEndDate` DATE NULL AFTER `holidayStartDate`,
 CHANGE `holidayDate` `holidayStartDate` DATE NULL ; 
UPDATE holiday SET holidayEndDate=holidayStartDate;


INSERT INTO module_actions VALUES (NULL,10,'Today Stats','Today Stats','attendance/today_stats','1',-1,'1',NOW(),NOW());

ALTER TABLE `staffs` ADD COLUMN `leavingDate` DATE NULL AFTER `joiningDate`; 

ALTER TABLE `staff_personal_details` ADD COLUMN  `caSaPa` TINYINT(1) DEFAULT 0 COMMENT 'correspondance address same as permanent address' AFTER `permanentAddressMobileNumber`;

ALTER TABLE `staff_personal_details` ADD COLUMN  `maritalStatus` TINYINT(2) DEFAULT NULL COMMENT '1=>Single 2=>married' AFTER `dateOfBirth`,ADD COLUMN `bloodGroup` VARCHAR(10) DEFAULT '0'  AFTER `maritalStatus`,ADD COLUMN `weight` VARCHAR(10) DEFAULT '0'  AFTER `bloodGroup`,ADD COLUMN `height` VARCHAR(10) DEFAULT '0'  AFTER `weight`;

ALTER TABLE `staff_personal_details` ADD COLUMN  `aadharNo` VARCHAR(16) DEFAULT 0  AFTER `height`;

ALTER TABLE `student_details` ADD COLUMN  `aadharNo` VARCHAR(16) DEFAULT 0  AFTER `height`;

INSERT INTO module_actions VALUES (NULL,10,'Download Students Monthly Attendance','Download Students Monthly Attendance','attendance/download_students_monthly_attendance','0',25,'1',NOW(),NOW());

INSERT INTO module_actions VALUES (NULL,10,'Download Staffs Monthly Attendance','Download Staffs Monthly Attendance','attendance/download_staffs_monthly_attendance','0',26,'1',NOW(),NOW());

INSERT INTO module_actions VALUES (NULL,9,'Download Class Exam Report','Download Class Exam Report','exam/download_class_exam_report','0',26,'1',NOW(),NOW());


INSERT INTO module_actions VALUES (NULL,10,'Attendance Summary','Attendance Summary','attendance/attendance_summary','1',26,'1',NOW(),NOW());


