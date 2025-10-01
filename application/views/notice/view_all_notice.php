<?php
$this->load->view('common/header');
//pr($arrRecord['records']);die
?>
<style type="text/css">.margin-bottom-10{
  margin-bottom: 10px !important;
}</style>
<div id="content" class="card-box">
	<?php
	$this->load->view('common/form_heading_msg');   
    $this->load->view('common/search');
   
   ?>
     <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead>
	<tr class="headrow">
	<th><STRONG><b>S.No</b></STRONG></th>
	<th><STRONG><b>Notice Type</b></STRONG></th>
	<th><STRONG><b>Description</b></STRONG></th>	
	<th><STRONG><b>Action</b></STRONG></th>
            
	</tr></thead>
	<?php  
         foreach ($arrRecord['records'] as $row)  
         {  
		 $counter++;
            ?>
			<tr class="<?php if($counter%2==0){echo "row1";}else {echo "row2";} ?>">
				<td><?php echo $counter; ?></td>
				<td><?php echo $row['name']; ?></td>
				
				<td><?php echo $row['description'];?></td>
				<td>
                     <?php

				$arrAllLinks=array();
                if(check_module_action_access($actionLists, 'notice/edit_notice')){
					                	
					$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/notice/edit_notice'.'/'.$row['id'],'label'=>'Edit','class'=>'editIcon');
                } 
				if(check_module_action_access($actionLists, 'notice/view_notice')){
					                	
					$arrAllLinks[]=array('link'=>SITE_ROOT_URL.'/notice/view_notice'.'/'.$row['id'],'label'=>'View','class'=>'viewIcon');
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

