<?php
if(!empty($arrMessages)){
    ?>
    <div class="alert alert-<?php echo empty($hasError)?'success':'error'; ?>">      
        <span><?php
        echo implode('<br/>',$arrMessages);
        ?></span>
      </div>
      <br/>
    <?php
}
?>