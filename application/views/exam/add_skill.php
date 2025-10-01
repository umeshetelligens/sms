<?php
$this->load->view('common/header');
?>

<div id="content" class="box box-primary">
<div class="panel-body">

    <form name="submit" class="form-horizontal" method="post" id="add_skill" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <div class="inputForm">
            <?php
        $this->load->view('common/form_heading_msg');
        ?>
        <div class="col-md-12">
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input type="text" class="form-control" name="name" value="<?php echo (!empty($arrRecord['name'])?$arrRecord['name']:''); ?>"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Category Name<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8">
                    <select class="form-control " name="skillCategoryId">
                        <option  value="">Select Parent Category</option>
                    <?php
                    foreach($arrSkillsCategory as $arrData){
                        if(!empty($arrRecord['skillCategoryId']) && $arrRecord['skillCategoryId']==$arrData['id'])
                            echo '<option selected="selected" value="'.$arrData['id'].'">'.$arrData['name'].'</option>';
                        else
                            echo '<option value="'.$arrData['id'].'">'.$arrData['name'].'</option>';
                    }

                    ?>
                </select>
                </div></div>
           <div class="form-group"><label class="col-md-2 padding-0 mt-9">Display Order<sup><i class="fa fa-asterisk text-danger"></i></sup>:</label><div class="col-md-8"><input size="3" type="text" class="form-control" name="flow" value="<?php echo (!empty($arrRecord['flow'])?$arrRecord['flow']:''); ?>"></div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Description:</label><div class="col-md-8">
                    <textarea name="description" rows="6"><?php echo (!empty($arrRecord['description'])?$arrRecord['description']:''); ?></textarea>
                </div></div>
            <div class="form-group"><label class="col-md-2 padding-0 mt-9">Active:</label><div class="col-md-8"><input class="flat" type="checkbox" <?php if (!empty($arrRecord['isActive'])) {
                            echo 'checked="checked"';
                        } ?> name="isActive" value="1"></div></div>

            <div class="form-group"><label class="col-md-2 padding-0 mt-9" for="email">
                    <?php
                    if(check_module_action_access($actionLists, 'exam/skills_listing')){
                    ?>
                    <a href="<?php echo SITE_ROOT_URL;?>/exam/skills_listing/" class="cancelButton btn btn-grey">Back</a>
                    <?php } 
                    ?>
					<input type="submit" name="submit" class="btn btn-success" value="Submit">
                </label></div>

        </div></div>
    </form>

    </div>
    </div>
<?php
$this->load->view('common/footer');
?>

