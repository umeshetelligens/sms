<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
   <?php
            $controllerName=$this->uri->segment(1);
	        
	        $addActionName=$controllerName.'/add';
	        $editActionName=$controllerName.'/edit';
	        $manageChildActionName=$controllerName.'/manage_child';
	        if(check_module_action_access($actionLists, $addActionName)){
  				echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
  	            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add'))));
  	               echo '</div>'; 
	        }  
            ?>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td colspan="2">Name</td>
	<td>Username</td>
	<td>Contact</td>
	<td>Gender</td>
	<td>Profession</td>    
	<td>Active</td>
	<td>Action</td>           
	</tr></thead>
	
	<?php
	if(is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
			foreach($data_records as $row)
			{
				$counter++;
				
				
				?>
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['firstName'].(empty($row['middleName'])?'':' '.$row['middleName']).(empty($row['lastName'])?'':' '.$row['lastName']);
				?></td>
				<td>
					<?php
						if(empty($row['profilePic']))
                            $row['profilePic']=SITE_ROOT_URL.'/public/images/user_default.jpg';
                        else
                            $row['profilePic']=SITE_ROOT_URL."/public/site_content/parent_images/200X200/".$row['profilePic']."?time=".strtotime($row['modified']);
                        echo !empty($row['profilePic'])?'<img width="50px" class="profileImg" src="'.$row['profilePic'].'"  />':''; 

				?></td>

				<td><?php echo $row['username']; ?></td>
               
                <td><?php echo 'Mobile No. : '.$row['mobileNumber'];
                		echo (!empty($row['email'])?'<br/> Email : '.$row['email']:'<br/>Email : ');
                 ?></td>
                  <td><?php echo ($row['gender']=='M')?'Male':'Female'; ?></td>
                 <td><?php echo $row['profession']; ?></td>
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				
                                <td>
				<?php


				$arrAllLinks=array();
                if(check_module_action_access($actionLists, $editActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$editActionName.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                }

                if(check_module_action_access($actionLists, $manageChildActionName)){
                    $arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/'.$manageChildActionName.'/'.$row['id'],'label'=>'Child','class'=>'childIcon');
                } 
             
                if(count($arrAllLinks)){
                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                }
				?>
				</td>
                                
                                
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="8">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
        ?>
            <tr>
            <td colspan="14" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table></div>

</div>
</div>
<?php
$this->load->view('common/footer');
?>

