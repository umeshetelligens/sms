<?php
$this->load->view('common/header');
$parentData = $arrChilds[0];
?>
<script type="text/javascript">
var arrChilds=<?php echo json_encode($arrChilds); ?>;
</script>
<div id="content" ng-controller="ParentDashboardController" class="card-box">

	<div id="childDetails"  ng-if="objChilds.length>0">
		<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
			<tr ng-repeat="objChild in objChilds">
				<td valign="center">
					<?php
					if(!empty($parentData['profilePic'])){?>
					<img class="profileImg" ng-if="objChild.profilePic!=''" src="<?php echo SITE_ROOT_URL?>/public/site_content/student_images/200X200/<?php echo $parentData['profilePic']?>" width="100px" />
					<?php } else{?>
					<img  class="profileImg" ng-if="objChild.profilePic==''" src="<?php echo SITE_ROOT_URL?>/public/images/user_default.jpg" width="100px" /><br/><br/><br/>
					<?php }?>
					<b><?php echo $parentData['firstName']?> <?php echo $parentData['middleName']?> <?php echo $parentData['lastName']?></b><br/>
					<?php echo $parentData['className']?><br/>
					(<?php echo $parentData['academiYearName']?>)<br/>
				</td>
				
				<td>
					<div id="childFees_<?php echo $parentData['id']?>" style="width:500px"></div>
				</td>
				<td>
					
					<div id="childAttendance_<?php echo $parentData['id']?>"  style="width:300px"></div>
				</td>
			</tr>

		</table>
	</div>
	
</div>
<?php
$this->load->view('common/footer');
?>

