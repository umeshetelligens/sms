<?php
//for sdpsic.com


define('SITE_NAME','Mahavidyalaya Ganiyawali');
define('SITE_FULL_NAME','Mahavidyalaya Ganiyawali');

define('PER_PAGE_RECORD',20);
define('SR_ID_IS_VARCHAR',0);
define('ATTENDANCE_START_YEAR','2016');
define('ATTENDANCE_WEEKLY_OFF_DAYS',serialize(array(7)));

define('REPORT_CARD_HEADER_SCHOOL_NAME','Shri Surendra Pal Sharma Mahavidyalaya Ganiyawali');
define('INVOICE_SCHOOL_ADDRESS','Village and Post Ganiyawali , Atrauli, Aligarh-202001 (U.P) India');
define('DEFAULT_ADDRESS_STUDENT',serialize(array('countryId'=>1,'stateId'=>32,'cityId'=>1617,'addressLine2'=>'Atrauli','caSaPa'=>1)));

define('ADMIN_LOGO_IMAGE','mah_vid_gani.png');
define('REPORT_LOGO_IMAGE','mah_vid_gani.png');
define('INVOICE_LOGO_IMAGE','mah_vid_gani.png');
define('STAFF_IMAGE_NAME_PREFIX','mah_vid_ganiya_');
define('SCHOOL_VOUCHER_PREFIX','MAHVIDGANIYA');
define('BANK_ACCOUNT_ID',2);
define('CASH_ACCOUNT_ID',1);
define('ATTENDANCE_FACULTY_TYPE','1');

define('TC_AFFILATION_NO','AFFILATIONNO');
define('TC_SCHOOL_CODE','SCHOOL_CODE');

define('SCHOOL_THEME','theme_gen');
define('ADMISSION_YEAR_FEE_TYPE', serialize(array(0)));

define('EXAM_CONFIG',serialize(array('hasPartId'=>0, 'hasSkillsId'=>0, 'hasAssessmentId'=>0)));

define('FEE_CONFIG',serialize(array('invoiceFormat'=>'tworow')));//two row means school student copy in two row

?>