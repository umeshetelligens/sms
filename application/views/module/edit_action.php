<?php
$this->load->view('common/header');

$arrFormData=array();
$arrFormData['arrConfig']=array('cancel_link'=>'module/action_listing','module_action'=>$module_action);

$arrFields=array();

$selValue   =   !empty($arrRecord['moduleId'])?$arrRecord['moduleId']:'';
$arrFields[]  =   array('title'=>'Module','type'=>'dropdown','options'=>array('name'=>'moduleId','options'=>$modules,'value'=>$selValue,'multiple'=>'0'));
//print_r($arrSelectOptions);die;
$selValue   =   !empty($arrRecord['name'])?$arrRecord['name']:'';
$arrFields[]  =   array('title'=>'Action Name','type'=>'input','options'=>array('name'=>'name','value'=>$selValue));

$selValue   =   !empty($arrRecord['displayName'])?$arrRecord['displayName']:'';
$arrFields[]  =   array('title'=>'Action Display Name','type'=>'input','options'=>array('name'=>'displayName','value'=>$selValue));

$selValue   =   !empty($arrRecord['actionUrl'])?$arrRecord['actionUrl']:'';
$arrFields[]  =   array('title'=>'Action Url','type'=>'input','options'=>array('name'=>'actionUrl','value'=>$selValue));

$selValue   =   !empty($arrRecord['flow'])?$arrRecord['flow']:'';
$arrFields[]  =   array('title'=>'Action Flow','type'=>'input','options'=>array('name'=>'flow','value'=>$selValue));

$selValue   =   !empty($arrRecord['showInHeaderMenu'])?$arrRecord['showInHeaderMenu']:'';
$arrFields[]  =   array('title'=>'Show In Header Menu','type'=>'checkbox','options'=>array('name'=>'showInHeaderMenu','value'=>1,'checked'=>$selValue));

$selValue   =   !empty($arrRecord['isActive'])?$arrRecord['isActive']:(!empty($addNew)?1:'');
$arrFields[]  =   array('title'=>'Status','type'=>'checkbox','options'=>array('name'=>'isActive','value'=>1,'checked'=>$selValue));

$arrFormData['arrFields']=$arrFields;

$this->load->view('common/add_edit_form',array('arrFormData'=>$arrFormData));

$this->load->view('common/footer');
?>