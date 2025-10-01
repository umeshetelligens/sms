<?php
if(!empty($arrMessages)){
    ?>
    <div class="alert alert-<?php echo empty($hasError)?'success':'error'; ?>">
        <ul class="margin-bottom-none padding-left-lg">
            <?php
            foreach($arrMessages as $v)
                echo '<li>'.$v.'</li>';
            ?>                

        </ul>

      </div>
    <?php
}
?>