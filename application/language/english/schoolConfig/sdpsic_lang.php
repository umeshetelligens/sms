<?php
//for sdpsic.com


define('SITE_NAME','S.D.P.M.V');
define('SITE_FULL_NAME','Shri Devi Prasad Sharma Memorial Vidyalaya');

define('PER_PAGE_RECORD',20);
define('SR_ID_IS_VARCHAR',1);
define('ATTENDANCE_START_YEAR','2015');
define('ATTENDANCE_WEEKLY_OFF_DAYS',serialize(array(7)));

define('REPORT_CARD_HEADER_SCHOOL_NAME','Shri Devi Prasad Sharma Memorial Vidyalaya Iglas (Aligarh)');
define('INVOICE_SCHOOL_ADDRESS','Gonda Road,Iglas ,Aligarh Uttar Pradesh,India (202124)');
define('DEFAULT_ADDRESS_STUDENT',serialize(array('countryId'=>1,'stateId'=>32,'cityId'=>1617,'addressLine2'=>'','caSaPa'=>1)));

define('ADMIN_LOGO_IMAGE','sdpsic_logo.png');
define('REPORT_LOGO_IMAGE','sdpsic_logo.png');
define('INVOICE_LOGO_IMAGE','sdpsic_logo.png');
define('STAFF_IMAGE_NAME_PREFIX','sdpsic_');
define('SCHOOL_VOUCHER_PREFIX','SDPSIC');
define('BANK_ACCOUNT_ID',2);
define('CASH_ACCOUNT_ID',1);
define('ATTENDANCE_FACULTY_TYPE','1');

define('TC_AFFILATION_NO','AFFILATIONNO');
define('TC_SCHOOL_CODE','SCHOOL_CODE');

define('SCHOOL_THEME','theme_gen');


define('EXAM_CONFIG',serialize(array('hasPartId'=>0, 'hasSkillsId'=>0, 'hasAssessmentId'=>1)));

define('FEE_CONFIG',serialize(array('invoiceFormat'=>'tworow')));//two row means school student copy in two row
//define('REPORT_CARD_THEME',serialize(array('16'=>'cbseboard','17'=>'cbseboard','18'=>'cbseboard','1'=>'cbseboard', '2'=>'cbseboard', '3'=>'cbseboard', '4'=>'cbseboard', '5'=>'cbseboard', 'all'=>'upboard')));

define('ADMISSION_YEAR_FEE_TYPE', serialize(array(1,7)));
?>