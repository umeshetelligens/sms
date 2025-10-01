<?php
$this->load->view('common/header');

$arrFormData=array();
$arrFormData['arrConfig']=array('cancel_link'=>'module/action_listing','edit_link'=>'module/edit_action','edit_id'=>$arrRecord['id']);

$arrFields=array();

$arrFields[]  =   array('title'=>'Module','options'=>array('value'=>$arrRecord['moduleName']));
$arrFields[]  =   array('title'=>'Action Name','options'=>array('value'=>$arrRecord['name']));
$arrFields[]  =   array('title'=>'Action Display Name','options'=>array('value'=>$arrRecord['displayName']));
$arrFields[]  =   array('title'=>'Action Url','options'=>array('value'=>$arrRecord['actionUrl']));
$arrFields[]  =   array('title'=>'Action Flow','options'=>array('value'=>$arrRecord['flow']));
$arrFields[]  =   array('title'=>'Show In Header Menu','options'=>array('value'=>$arrRecord['showInHeaderMenu'],'type'=>'checkbox'));
$arrFields[]  =   array('title'=>'Status','options'=>array('value'=>$arrRecord['isActive'],'type'=>'checkbox'));

$arrFormData['arrFields']=$arrFields;

$this->load->view('common/view_form',array('arrFormData'=>$arrFormData));

$this->load->view('common/footer');
?>