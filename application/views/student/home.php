<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$studentData = $arrChilds[0];


?>

<div id="content" class="card-box">

	<script type="text/javascript">
	var arrChilds=<?php echo json_encode($arrChilds); ?>;
	</script>
<div id="content" ng-controller="ParentDashboardController" >

	<div id="childDetails" >
		<table align="center" cellspacing="1" cellpadding="2" border="0">
			<tr >
				<td valign="center">
					<?php
					if(!empty($studentData['profilePic'])){?>
					<img class="profileImg" src="<?php echo SITE_ROOT_URL?>/public/site_content/student_images/200X200/<?php echo $studentData['profilePic'] ?>" width="100px" />
					<?php } else{?>
					<img  class="profileImg" src="<?php echo SITE_ROOT_URL?>/public/images/user_default.jpg" width="100px" />
<?php }?>
					<br/><br/><br/>
					<b><?php echo $studentData['firstName'] ?> <?php echo $studentData['middleName'] ?> <?php echo $studentData['lastName'] ?></b><br/>
					<?php echo $studentData['className'] ?><br/>
					(	<?php echo $studentData['academiYearName'] ?>)<br/>
				</td>
				
				<td>
					<div id="childFees_<?php echo $studentData['id'] ?>" style="width:500px"></div>
				</td>
				<td>
					
					<div id="childAttendance_<?php echo $studentData['id'] ?>"  style="width:300px"></div>
				</td>
			</tr>

		</table>
	</div>
	
<div>
<div>
<?php
$this->load->view('common/footer');
?>

