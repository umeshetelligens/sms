<?php
$this->load->view($schoolTheme.'/common/header');
?>
<style type="text/css">
.footer {

    padding: 0 !important;
    position: absolute;
    right: 0px;
    left: 240px;
}
input[type=text], .select,input[type=email],input[type=password],input[type=number],input[type=time]{
	background-color: #FFFFFF;
    border: 1px solid #E3E3E3;
    border-radius: 4px;
    color: #565656;
    padding: 7px 12px;
    height: 38px;
  
    -webkit-box-shadow: none;
    box-shadow: none;
    -webkit-transition: all 300ms linear;
    -moz-transition: all 300ms linear;
    -o-transition: all 300ms linear;
    -ms-transition: all 300ms linear;
    transition: all 300ms linear;
}
.cancelButton{
	    background-color: #e7e7e7 !important;
    border: 1px solid #adadad !important;
    color: #333;
}
.required {
    font-weight: bold;
}
.required:after {
    color: #e32;
    content: ' *';
    display:inline;
}
.uw{
    width:150px;word-wrap: break-word;
}
.printImg{ cursor: pointer;}
</style>