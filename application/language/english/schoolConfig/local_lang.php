<?php
//for sdpsic.com


define('SITE_NAME','Demo School Management');
define('SITE_FULL_NAME','Your School Name');


define('PER_PAGE_RECORD',10);
define('SR_ID_IS_VARCHAR',0);
define('ATTENDANCE_START_YEAR','2015');
define('ATTENDANCE_WEEKLY_OFF_DAYS',serialize(array(7)));

define('REPORT_CARD_HEADER_SCHOOL_NAME','Your School Name');
define('FEE_MODE','MONTHLY');
//define('FEE_MODE','QUARTERLY');

define('INVOICE_SCHOOL_ADDRESS','Your School Name Address (202124)');

define('DEFAULT_ADDRESS_STUDENT',serialize(array('countryId'=>1,'stateId'=>32,'cityId'=>1617,'addressLine2'=>'','caSaPa'=>1)));

define('ADMIN_LOGO_IMAGE','demo_logo.jpg');
define('REPORT_LOGO_IMAGE','demo_logo.jpg');
define('INVOICE_LOGO_IMAGE','demo_logo.jpg');
define('STAFF_IMAGE_NAME_PREFIX','demo_');
define('SCHOOL_VOUCHER_PREFIX','LOCAL');

define('BANK_ACCOUNT_ID',3);
define('CASH_ACCOUNT_ID',2);
define('ATTENDANCE_FACULTY_TYPE','1');

define('TC_AFFILATION_NO','AFFILATIONNO');
define('TC_SCHOOL_CODE','SCHOOL_CODE');

define('SCHOOL_THEME','new_theme_gen');
define('EXAM_CONFIG',serialize(array('hasPartId'=>1, 'hasSkillsId'=>1, 'hasAssessmentId'=>1)));

define('FEE_CONFIG',serialize(array('invoiceFormat'=>'onerow')));//one row means school student copy in one row

define('HAS_STUDENT_ATTENDANCE_LECTURE_WISE',0);

define('ADMISSION_YEAR_FEE_TYPE', serialize(array(1,7)));
?>