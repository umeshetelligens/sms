<?php
$this->load->view('common/header');

$arrFormData=array();
$arrFormData['arrConfig']=array('cancel_link'=>'module/listing','edit_link'=>'module/edit','edit_id'=>$arrRecord['id']);

$arrFields=array();

$arrFields[]  =   array('title'=>'Module Name','options'=>array('value'=>$arrRecord['name']));
$arrFields[]  =   array('title'=>'Display Name','options'=>array('value'=>$arrRecord['displayName']));
$arrFields[]  =   array('title'=>'Config Name','options'=>array('value'=>$arrRecord['configName']));
$arrFields[]  =   array('title'=>'Action Flow','options'=>array('value'=>$arrRecord['flow']));
$arrFields[]  =   array('title'=>'Status','options'=>array('value'=>$arrRecord['isActive'],'type'=>'checkbox'));

$arrFormData['arrFields']=$arrFields;

$this->load->view('common/view_form',array('arrFormData'=>$arrFormData));

$this->load->view('common/footer');
?>