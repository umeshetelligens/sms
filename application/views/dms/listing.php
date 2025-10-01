<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
<?php
$module_action_title = "Storage Management";

?>
<div class="col-md-12 padding-0" style="padding:10px 0px 0px 10px !important">
<h3 class="pageHeading"> 
<?php
	                $cancelLink=trim($arrFormData['arrConfig']['cancel_link'],'/');
					
	                if(check_module_action_access($actionLists, $cancelLink)){
	                ?>
	                <a href="<?php echo SITE_ROOT_URL;?>/<?php echo $cancelLink; ?>/" class="cancelButton btn btn-grey" title="Back to Module List"><i class="fa fa-arrow-left"></i></a>
	                <?php } 
	                ?><?php echo $module_action_title; ?></h3>
	    </div>

<div class="box-body">
    <div class="col-md-3" style="overflow: auto;">
        <div class="card-box">
              <div id="basicTree">
            <ul>
                <li  data-jstree='{"opened":true}'><?php echo SITE_NAME;?>
                    <ul>
                        <li data-jstree='{"opened":false,"parent" : "umesh"}'>Site Content
                            <ul>
                                <li data-jstree='{"type":"file"}'>Parent Images</li>
                                <li data-jstree='{"type":"file"}'>Staff Images</li>
                                <li data-jstree='{"type":"file"}'>Student Images</li>
                                
                            </ul>
                        </li>
						<li data-jstree='{"icon":"md md-dashboard"}'><a class="jstree-clicked" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=1">Uploaded Exam Marks Sheet</a></li>
						<li data-jstree='{"icon":"md md-dashboard"}'>Uploaded Exam Scheme</li>
						<li data-jstree='{"icon":"md md-dashboard"}'>Uploaded Staff Attendances</li>
						<li data-jstree='{"icon":"md md-dashboard"}'>Uploaded Student Excelsheet</li>
						<li data-jstree='{"icon":"md md-dashboard"}'>Uploaded Student Attendances</li>
                       
                    </ul>
                </li>
            </ul>
        </div>
        </div>
    </div>
    <div class="col-lg-9" style="padding-left: 0;">
       
		<?php		
		function scan_dir($path){
			$ite=new RecursiveDirectoryIterator($path);
			$bytestotal=0;
			$nbfiles=0;
			foreach (new RecursiveIteratorIterator($ite) as $filename=>$cur) {
				$filesize=$cur->getSize();
				$bytestotal+=$filesize;
				$nbfiles++;
				$files[] = $filename;
			}
			$bytestotal=number_format($bytestotal);
			return array('total_files'=>$nbfiles,'total_size'=>$bytestotal,'files'=>$files);
		}
		$directory = "public/site_content";
		if($_GET['id']=='1'){
			$directory = "public/site_content";
		}
		else if($_GET['id']=='2'){
			$directory = FCPATH."public/upload_exam_marks";
		} 
		else if($_GET['id']=='3'){
			$directory = FCPATH."public/upload_exam_scheme";
		} 
		else if($_GET['id']=='4'){
			$directory = FCPATH."public/upload_staff_attendances";
		} 
		else if($_GET['id']=='5'){
			$directory = FCPATH."public/upload_student";
		} 
		else if($_GET['id']=='6'){
			$directory = FCPATH."public/upload_student_attendances";
		} 
		else if($_GET['id']=='7'){
			$directory = FCPATH."public/site_content\parent_images";
		} 
		else if($_GET['id']=='8'){
			$directory = FCPATH."public/site_content\staff_images";
		}
		else if($_GET['id']=='9'){
			$directory = FCPATH."public/site_content\student_images";
		} 
		if(!isset($_GET['id'])){
			$array = array();
			$files1 = scan_dir(FCPATH."public/site_content");

			$total_files1 	=	$files1['total_files'];
			$total_size1 	= 	$files1['total_size'];
			$files1 			= 	$files1['files'];

			$files2 = scan_dir(FCPATH."public/upload_exam_marks");

			$total_files2 	=	$files2['total_files'];
			$total_size2 	= 	$files2['total_size'];
			$files2 			= 	$files2['files'];

			$files3 = scan_dir(FCPATH."public/upload_exam_scheme");

			$total_files3 	=	$files3['total_files'];
			$total_size3 	= 	$files3['total_size'];
			$files3 			= 	$files3['files'];

			$files4 = scan_dir(FCPATH."public/upload_staff_attendances");

			$total_files4 	=	$files4['total_files'];
			$total_size4 	= 	$files4['total_size'];
			$files4 			= 	$files4['files'];

			$files5 = scan_dir(FCPATH."public/upload_student");

			$total_files5 	=	$files5['total_files'];
			$total_size5 	= 	$files5['total_size'];
			$files5 			= 	$files5['files'];

			$files6 = scan_dir(FCPATH."public/upload_student_attendances");

			$total_files6 	=	$files6['total_files'];
			$total_size6 	= 	$files6['total_size'];
			$files6 			= 	$files6['files'];

			$files =	array('total_files'=>($total_files1+$total_files2+$total_files3+$total_files4+$total_files5+$total_files6),
						'total_size'=>($total_size1+$total_size2+$total_size3+$total_size4+$total_size5+$total_size6),
						'files'=>($files1+$files2+$files3+$files4+$files5+$files6));


		}
		else { 
			$files = scan_dir($directory);
		}

    	?>
                                                
        <div class="box box-primary sel">
            <h4 id="event_result" class="header-title" style="display: inline-block;">
            	Selected Folder : <strong><?php echo SITE_NAME;?></strong>
            	<?php
            	if(!isset($_GET['id'])){
            		?>
            	(folders = 6, files = <?php echo $files['total_files'];?> &amp; Total size = <?php echo $files['total_size'];?>MB)</h4>
            	<?php } else {            		
            		?>
            	(folders = 6, files = <?php echo $files['total_files'];?> &amp; Total size = <?php echo $files['total_size'];?>Bytes)</h4>

            		<?php
            	} ?>
            <div class="box-body">

                <div class="col-md-12 text-center" style="padding: 0;">

                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=1" title="No. of files is 0 and Total size is 0 MB"><i class="fa fa-folder dv"></i><div  title="Documents">Site Content</div></a>
                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=2" title="No. of files is 0 and Total size is 0 MB"><i class="fa fa-folder dv"></i><div  title="Department">Uploaded Exam Marks Sheet</div></a>
                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=3" title="No. of files is 0 and Total size is 0 MB"><i class="fa fa-folder dv"></i><div  title="Department">Uploaded Exam Scheme</div></a>
                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=4" title="No. of files is 1 and Total size is 0.01 MB"><i class="fa fa-folder dv"></i><div  title="LIC Documents">Uploaded Staff Attendances</div></a>
                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=5" title="No. of files is 0 and Total size is 0 MB"><i class="fa fa-folder dv"></i><div  title="TRTI  CVCS">Uploaded Student Excelsheet</div></a>
                    <a class="col-md-2" href="<?php echo SITE_ROOT_URL?>/dms/listing?id=6" title="No. of files is 7 and Total size is 2.93 MB"><i class="fa fa-folder dv"></i><div  title="Accounts department">Uploaded Student Attendances</div></a>

                <div class="clearfix"></div>

            </div>
        </div>

    </div> 
</div>
</div>
<?php
$this->load->view('common/footer');

?>
<link href="<?php echo SITE_ROOT_URL?>/public/new_theme_gen/assets/plugins/jstree/style.css" rel="stylesheet" type="text/css" />
<!-- Tree view js -->
<script src="<?php echo SITE_ROOT_URL?>/public/new_theme_gen/assets/plugins/jstree/jstree.min.js"></script>
<script src="<?php echo SITE_ROOT_URL?>/public/new_theme_gen/assets/pages/jquery.tree.js"></script>
