<?php
//for sdpsic.com


define('SITE_NAME','Range Hills Public School');
define('SITE_FULL_NAME','Range Hills Public School');

define('PER_PAGE_RECORD',20);
define('SR_ID_IS_VARCHAR',0);
define('ATTENDANCE_START_YEAR','2016');
define('ATTENDANCE_WEEKLY_OFF_DAYS',serialize(array(7)));

define('REPORT_CARD_HEADER_SCHOOL_NAME','Range Hills Public School');
define('INVOICE_SCHOOL_ADDRESS','Range Hills Public School Aligarh (202001)');

define('DEFAULT_ADDRESS_STUDENT',serialize(array('countryId'=>1,'stateId'=>32,'cityId'=>1617,'addressLine2'=>'Sindholi','caSaPa'=>1)));

define('ADMIN_LOGO_IMAGE','rangehills.png');
define('REPORT_LOGO_IMAGE','rangehills.png');
define('INVOICE_LOGO_IMAGE','rangehills.png');
define('STAFF_IMAGE_NAME_PREFIX','rangehills_');

define('SCHOOL_VOUCHER_PREFIX','RHPS');

define('BANK_ACCOUNT_ID',10);
define('CASH_ACCOUNT_ID',9);
define('ATTENDANCE_FACULTY_TYPE','1');

define('TC_AFFILATION_NO','2131274');
define('TC_SCHOOL_CODE','54755');
//define('SCHOOL_THEME','default');
define('SCHOOL_THEME','theme_gen');

define('EXAM_CONFIG',serialize(array('hasPartId'=>1, 'hasSkillsId'=>1, 'hasAssessmentId'=>1)));

define('FEE_CONFIG',serialize(array('invoiceFormat'=>'onerow')));//two row means school student copy in two row

define('REPORT_CARD_THEME',serialize(array('1'=>'upboard', '2'=>'upboard', '3'=>'upboard', '4'=>'upboard', 'all'=>'cbseboard')));

define('ADMISSION_YEAR_FEE_TYPE', serialize(array(1,3,4)));
?>