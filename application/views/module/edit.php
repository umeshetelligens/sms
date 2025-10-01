<?php
$this->load->view('common/header');

$arrFormData=array();
$arrFormData['arrConfig']=array('cancel_link'=>'module/listing','module_action'=>$module_action);

$arrFields=array();

$selValue   =   !empty($arrRecord['name'])?$arrRecord['name']:'';
$arrFields[]  =   array('title'=>'Module Name','type'=>'input','options'=>array('name'=>'name','value'=>$selValue));

$selValue   =   !empty($arrRecord['displayName'])?$arrRecord['displayName']:'';
$arrFields[]  =   array('title'=>'Display Name','type'=>'input','options'=>array('name'=>'displayName','value'=>$selValue));

$selValue   =   !empty($arrRecord['configName'])?$arrRecord['configName']:'';
$arrFields[]  =   array('title'=>'Config Name','type'=>'input','options'=>array('name'=>'configName','value'=>$selValue));

$selValue   =   !empty($arrRecord['flow'])?$arrRecord['flow']:'';
$arrFields[]  =   array('title'=>'Action Flow','type'=>'input','options'=>array('name'=>'flow','value'=>$selValue));

$selValue   =   !empty($arrRecord['isActive'])?$arrRecord['isActive']:(!empty($addNew)?1:'');
$arrFields[]  =   array('title'=>'Status','type'=>'checkbox','options'=>array('name'=>'isActive','value'=>1,'checked'=>$selValue));

$arrFormData['arrFields']=$arrFields;

$this->load->view('common/add_edit_form',array('arrFormData'=>$arrFormData));

$this->load->view('common/footer');
?>

