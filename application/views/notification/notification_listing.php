<?php
$this->load->view('common/header');
?>

<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
	<form name="submit" id="notification_detail" method="GET" action="<?php echo SITE_ROOT_URL.$module_action; ?>" class="form-horizontal">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		    <div class="form-group">
            <label class="col-md-1 padding-0 mt-9 " for="email" style="text-align: right;">Select Date <sup><i class="fa fa-asterisk text-danger"></i></sup>:</label>
            <div class="col-sm-3">
               <div class="input-group">
                    <input type="text" class="form-control"  name="date_from" required id="date_from" value ="<?php if ($this->data['date_from']!= null) { echo $this->data['date_from']; } ?>" >
                    <span class="input-group-addon"><img src="<?php echo SITE_ROOT_URL?>/public/images/calendar.jpg" style="cursor: pointer" onclick="setupCalendars('date_from', 'date_from')" id="date_from" title="click to change date" /></span>
               </div>  
			</div>
		 

        
		 <div class="col-sm-2">
		 <input  type="submit" name="submit" class="btn btn-success" value="Get Data" />
		  <a href="<?php echo SITE_ROOT_URL;?>/notification/notification_listing/" class="cancelButton btn btn-grey">Reset</a>
		 </div>
		 </div>
		</form>
    <?php
        $pagingColSpan=3;
        $controllerActionName=$this->uri->segment(2);
        $controllerName=$this->uri->segment(1);
        $arrControllerActionName=explode('_',$controllerActionName);
        $moduleName=$arrControllerActionName[0];
        if(count($arrControllerActionName)>2){
            $liVar=array_pop($arrControllerActionName);
            $moduleName=implode('_', $arrControllerActionName);
        }
        $addActionName=$controllerName.'/add_'.$moduleName;
        $editActionName=$controllerName.'/edit_'.$moduleName;
       
       	if(check_module_action_access($actionLists, $addActionName)){
       		$pagingColSpan++;
        	      echo '<div class="row" style="padding-right: 20px; padding-bottom: 15px">';
            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/'.$addActionName,'class'=>'addIcon','label'=>'Add Notification'))));
            echo '</div>';
        }  

        ?>
    <div class="tableList row">
	<div class="col-md-6">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Message</td>
        
            
	</tr>
	</thead>
	<?php
	if(is_array($notification_list) && count($notification_list)>0)
	{
			$counter=$current_page;
			foreach($notification_list as $row)
			{
				$counter++;
				
				
				?>
				
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>" 
				>
				<td><?php echo $counter; ?></td>
				<td>
				<a href="<?php echo SITE_ROOT_URL;?>/notification/notification_listing?msg_id=<?php echo $row['message_id'] ;?>&date_from=<?php echo $this->data['date_from'];  ?>" class="danger btn btn-grey"><?php echo $row['content']; ?>	</a>
	
					</td>
				
               
                                
                                
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="<?php echo $pagingColSpan; ?>">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
        ?>
            <tr>
            <td colspan="2" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table>
	</div>
	
	<div class="col-md-6">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
	<thead>
	<tr class="headrow">
	<td>#</td>
	<td>Message</td>
	<td>Mobile</td>
	<td>Status</td>
	
        
            
	</tr>
	</thead>
	
	<?php
	if(is_array($message_list) && count($message_list)>0)
	{
			$counter=$current_page;
			foreach($message_list as $row)
			{
				$counter++;
				
				
				?>
				
				<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>" 
				>
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['message_text']; ?></td>
				<td><?php echo $row['permanentAddressMobileNumber']; ?></td>
				<td><?php echo "Status"; ?></td>
				
               
                                
                                
				</tr>
                                
                                
				<?php
			}
			
			 ?>
            <tr>
            <td colspan="4" align="right"  style="color:red;">
			<a href="<?php echo SITE_ROOT_URL;?>/notification/notification_listing?msg_id=<?php echo $message_list[0]['message_id'] ;?>
			&send=1" class="danger btn btn-grey">SEND	</a>
            </td>
            </tr>
            <?php

	}else {
        ?>
            <tr>
            <td colspan="4" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table>
	</div>

</div></div>
<?php
$this->load->view('common/footer');
?>

