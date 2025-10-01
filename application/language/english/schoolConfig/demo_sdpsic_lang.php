<?php
//for sdpsic.com


define('SITE_NAME','Demo School Management');
define('SITE_FULL_NAME','Your School Name');

define('PER_PAGE_RECORD',20);
define('SR_ID_IS_VARCHAR',0);
define('ATTENDANCE_START_YEAR','2015');
define('ATTENDANCE_WEEKLY_OFF_DAYS',serialize(array(7)));

define('REPORT_CARD_HEADER_SCHOOL_NAME','Your School Name');
define('INVOICE_SCHOOL_ADDRESS','Your School Name Address (202124)');

define('DEFAULT_ADDRESS_STUDENT',serialize(array('countryId'=>1,'stateId'=>32,'cityId'=>1617,'addressLine2'=>'','caSaPa'=>1)));

define('ADMIN_LOGO_IMAGE','demo_logo.jpg');
define('REPORT_LOGO_IMAGE','demo_logo.jpg');
define('INVOICE_LOGO_IMAGE','demo_logo.jpg');
define('STAFF_IMAGE_NAME_PREFIX','demo_');
define('SCHOOL_VOUCHER_PREFIX','DEMO');

define('BANK_ACCOUNT_ID',2);
define('CASH_ACCOUNT_ID',1);
define('ATTENDANCE_FACULTY_TYPE','1');

define('TC_AFFILATION_NO','AFFILATIONNO');
define('TC_SCHOOL_CODE','SCHOOL_CODE');
define('SCHOOL_THEME','theme_gen');

define('ADMISSION_YEAR_FEE_TYPE', serialize(array(1,7)));

define('EXAM_CONFIG',serialize(array('hasPartId'=>0, 'hasSkillsId'=>0, 'hasAssessmentId'=>0)));

define('FEE_CONFIG',serialize(array('invoiceFormat'=>'onerow')));//one row means school student copy in one row
?>