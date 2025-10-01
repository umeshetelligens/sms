<?php
$this->load->view('common/header');

$controllerActionName=$this->uri->segment(2);
$arrControllerActionName=explode('_',$controllerActionName);
$moduleName=$arrControllerActionName[1];

$arrFormData=array();
$formId = (!empty($form_id)?$form_id:'edit_subject_frm');
$arrFormData['arrConfig']=array('cancel_link'=>SITE_ROOT_URL.'conf/'.$moduleName.'_listing','module_action'=>$module_action,'id'=>$formId);

$arrFields=array();

$selValue   =   !empty($arrRecord['name'])?$arrRecord['name']:'';
$arrFields[]  =   array('title'=>'Subject Name','type'=>'input','options'=>array('name'=>'name','value'=>$selValue,'is_required'=>1));

$selValue   =   !empty($arrRecord['flow'])?$arrRecord['flow']:'';
$arrFields[]  =   array('title'=>'Order','type'=>'input','options'=>array('name'=>'flow','value'=>$selValue));

$selValue   =   !empty($arrRecord['isActive'])?$arrRecord['isActive']:(!empty($addNew)?1:'');
$arrFields[]  =   array('title'=>'Active','type'=>'checkbox','options'=>array('name'=>'isActive','value'=>1,'checked'=>$selValue));

$arrFormData['arrFields']=$arrFields;
$backbutton = "conf/subject_listing";
$this->load->view('common/add_edit_form',array('arrFormData'=>$arrFormData,'backbutton'=>$backbutton));

$this->load->view('common/footer');
?>