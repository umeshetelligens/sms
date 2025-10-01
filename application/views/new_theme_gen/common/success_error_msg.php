<?php
if(!empty($arrMessages)){
    ?>
<div class="col-xs-12">
<br>   
   <div class="alert alert-<?php echo empty($hasError)?'success':'danger'; ?>">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        <ul class="margin-bottom-none padding-0" style="list-style-position:inside;">
            <?php
            foreach($arrMessages as $v){
                echo '<li>'.$v.'</li>';
              }
         
        
          ?>
        </ul>
        
      </div>
	</div>
    <?php
}

if($this->session->flashdata('dup_msg')){
?>

<div class="col-xs-12">
<br>   
   <div class="alert alert-<?php echo empty($hasError)?'success':'danger'; ?>">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        <ul class="margin-bottom-none padding-0" style="list-style-position:inside;">
            <?php           
                echo '<li>'.$this->session->flashdata('dup_msg').'</li>';            
            ?>
        </ul>
        
      </div>
  </div>
  <?php } ?>