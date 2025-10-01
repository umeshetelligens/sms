<?php
$this->load->view('common/header');
?>

<style type="text/css"> .required:after {content: " *";color: red;font-weight: bolder;font-size: 20px;}
</style>
<div id="content" class="card-box overhidden">
    <div class="head">
    <h3>To Do List</h3>
    <br>
    <a href="<?php echo base_url('tasks/create'); ?>" class="btn btn-default btn-xs">
    <i class="fa fa-plus"></i>
    New Task
    </a>
</div>
<div class="body">
<ul>
<?php foreach ($data as $row) : ?>
   <li class="<?php if($row->state == 1) { echo 'done'; } ?>">
   <?php echo $row->task_name; ?>
    <span>
           <?php if($row->state!='1'){ ?>
    <a href="<?php echo base_url('tasks/done/'.$row->id); ?>"  class="fa fa-check" title="done"></a>
    <?php } ?>
    <a href="<?php echo base_url('tasks/edit/'.$row->id); ?>"  class="fa fa-pencil-square-o" title="edit"></a>
    <a href="<?php echo base_url('tasks/delete/'.$row->id); ?>"  class="fa fa-trash" title="delete"></a>

    <?php if($row->state=='1'){ 
        echo ' Task Completed at '.$row->addCreateModified;
    }?>
    </span>
    </li>
<?php endforeach; ?>
</ul>
</div>
<?php
$this->load->view('common/footer');
?>