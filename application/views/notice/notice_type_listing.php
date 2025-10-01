<?php
$this->load->view('common/header');
//pr($arrRecord['records']);
?>
<style type="text/css">.margin-bottom-10{
  margin-bottom: 10px !important;
}</style>
<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');   
    $this->load->view('common/search');
   
   ?>
      <?php
        $controllerActionName=$this->uri->segment(2);		
        $arrControllerActionName=explode('_',$controllerActionName);		
        $moduleName=$arrControllerActionName[0];
        if(count($arrControllerActionName)>2){
			
            $liVar=array_pop($arrControllerActionName);			
            $moduleName=implode('_', $arrControllerActionName);
			
        }
        
        if(check_module_action_access($actionLists, 'notice/add_notice_type')){
			
           echo '<div class="row" style="padding-right: 20px; padding-bottom: 10px">';
            $this->load->view('common/listing_links',array('arrAllLinks'=>array(0=>array('link'=>SITE_ROOT_URL.'/notice/add_notice_type','class'=>'addIcon','label'=>'Add'))));
            echo '</div>';
        } 
        ?>
     <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<td>S.N.</td>
	<td>Leave Type</td>
	
	<td>Active</td>
	<td>Action</td>
            
	</tr></thead>
	<?php  
         foreach ($arrRecord['records'] as $row)  
         {  
		 $counter++;
            ?>
			<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['name']; ?></td>
				
				<td><?php echo !empty($row['isActive'])?'Yes':'No'; ?></td>
				<td>
                     <?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, 'notice/edit_notice_type')){
					                	
					$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/notice/edit_notice_type'.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
               
                if(count($arrAllLinks)){
                    $this->load->view('common/listing_links',array('arrAllLinks'=>$arrAllLinks));
                } ?>
					</td>			
			<?php }  
         ?>  
	
       
    </table>

</div></div>
<?php
$this->load->view('common/footer');
?>

