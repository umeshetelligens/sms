<?php
$this->load->view('common/header');

$controllerActionName=$this->uri->segment(2);
$arrControllerActionName=explode('_',$controllerActionName);
$moduleName=$arrControllerActionName[1];

$arrFormData=array();
$arrFormData['arrConfig']=array('cancel_link'=>'conf/'.$moduleName.'_listing','edit_link'=>'conf/edit_'.$moduleName,'edit_id'=>$arrRecord['id']);

$arrFields=array();

$arrFields[]  =   array('title'=>'Subject Name','options'=>array('value'=>$arrRecord['name']));
$arrFields[]  =   array('title'=>'Display Order','options'=>array('value'=>$arrRecord['flow']));
$arrFields[]  =   array('title'=>'Status','options'=>array('value'=>$arrRecord['isActive'],'type'=>'checkbox'));

$arrFormData['arrFields']=$arrFields;

$this->load->view('common/view_form',array('arrFormData'=>$arrFormData));

$this->load->view('common/footer');
?>