<?php
$this->load->view('common/header');
$this->load->view('student/student_menu');
$this->load->view('student/student_sub_menu');
?>
<script type="text/javascript">
var SITE_ROOT_URL = "<?php echo SITE_ROOT_URL;?>";
</script>
<style type="text/css">

.dropdown-menu {
    position: absolute;
    top: 49px;
    left: 0;
    z-index: 9;
    display: none;
    float: left;
    min-width: 160px;
    padding: 5px 0;
    margin: 2px 0 0;
    list-style: none;
    font-size: 14px;
}
 .dropdown-menu.pull-right {
        right: auto;
        left: auto;
    }
.open > .dropdown-menu {
    display: block;
}
.open > a {
    outline: 0;
}

.div_auro {
    color: #0877d1;
    font-family: Verdana,Geneva,sans-serif;
    font-size: 34px;
    left: 5px;
    position: absolute;
    top: -22px;
    width: 100%;
    z-index: 10000;
}
ul {
    list-style-type: none;
}
li {
    display: list-item;
    text-align: -webkit-match-parent;
}

.clandr_sel {
    background-color: #0877d1 !important;
}

.t-box-right3 {
    background-color: #ffffff;
    font-size: 12px;
    font-family: Verdana;
    color: #333;
    border-bottom: 1px solid #f1f1f1;
}
.altRow {
    background-color: #fff;
    padding: 0 0 0 2px;
}
.back-StatusNA {
    color: #666;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background-color: #ffffff;
    border: 1px solid #e0e0e0;
    width: 28px;
    border-radius: 0;
    height: 25px;
    line-height: 24px;
    margin: 0;
    font-size: 11px;
}

.back-StatusA {
    background-color: #d8524f;
    color: #fff;
    width: 24px;
    height: 24px;
    line-height: 24px;
    border-radius: 100px;
    margin-left: 2px;
    box-shadow: 1px 1px 1px #919191;
}
.vtt {

    border: 1px solid #0e6da2;
    color: #fff;
    cursor: text;
    display: block;
    float: left;
    font-family: Verdana,Geneva,sans-serif;
    font-size: 14px;
    padding: 8px 1px;
    text-align: center;
    width: 78px;
    white-space: nowrap;
}

#vt {
    margin-left: 83px;
}
.vtt-1 {
    float: left;
    width: 100%;
}

.dropdwn {
    position: relative;
    background: #0fa8aa;
    border-radius: 2px;
}
.vtt-main-b {
    margin-bottom: 20px;
    width: 100%;
    float: left;
}


.vtt-table {
    float: left;
    width: 100%;
    background-color: #dddddd;
    font-size: 12px;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
}


.vtt-table-r {
    background-color: #fbfbfb;
    cursor: pointer;
    font-size: 12px;
    padding: 9.5px 0;
}
.r-select {

    background-color: #fca605;
    font-size: 13px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
}
table {
    display: table;
    border-collapse: separate;
    border-spacing: 2px;
    border-color: grey;
}

.vtt-table {
    float: left;
    width: 100%;
    background-color: #dddddd;
    font-size: 12px;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
}

.vtt-table-r {
    background-color: #fbfbfb;
    cursor: pointer;
    font-size: 10px;
}

.vtt-table-r1:nth-child(odd) {
    background: #fff;
}

.vtt-table-r1:nth-child(even) {
    background: #f6f6f6;
}


.vtt-table-r1 {
    cursor: pointer;
    font-size: 10px;
    width: 28px;
}

.vtt-table-r1-selected {
    background-color: #fca605;
    width: 28px;
    font-size: 10px;
}

.r-select {
    background: -moz-linear-gradient(41% 48% 270deg, #ffbc00, #fca605 0%) repeat scroll 0 0 rgba(0, 0, 0, 0);
    background-color: #fca605;
    font-size: 10px;
    cursor: pointer;
    color: #000000;
    font-weight: bold;
}


.back-StatusA {
    background-color: #d8524f;
    color: #fff;
    width: 24px;
    height: 24px;
    line-height: 24px;
    border-radius: 100px;
    margin-left: 2px;
    box-shadow: 1px 1px 1px #919191;
}

.back-StatusP {
    background-color: #66bb6a;
    color: #fff;
    width: 24px;
    height: 24px;
    border-radius: 100px;
    line-height: 24px;
    margin-left: 2px;
    box-shadow: 1px 1px 1px #919191;
}

.back-StatusL {
    background-color: #2196f3;
    color: #fff;
    width: 24px;
    height: 24px;
    line-height: 24px;
    border-radius: 100px;
    margin-left: 2px;
    box-shadow: 1px 1px 1px #919191;
}

.StatusNA {
    background-color: #fff;
    color: #333;
    width: 24px;
    height: 24px;
    line-height: 24px;
    border-radius: 100px;
    margin-left: 2px;
    box-shadow: 1px 1px 1px #919191;
}
.markTable{ display: block;overflow: scroll;    height: 186px;}

</style>

<div id="content" class="card-box">

    <form name="submit" method="post" action="<?php echo SITE_ROOT_URL.$module_action; ?>">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

        <input type="hidden"  id="BodyContent_Date" value="<?php echo DATE('d/m/Y');?>" />
        <input type="hidden"  id="BodyContent_TodayDate" value="<?php echo DATE('d/m/Y');?>" />
        <input type="hidden"  id="BodyContent_StudentID" value="<?php echo $this->uri->segment(3);?>" />
        <input type="hidden"  id="BodyContent_IsCanceled" value="false" />
        <div class="inputForm">
            <?php
            $this->load->view('common/form_heading_msg');
            ?>


            <div class="p_atten_tblist">
                <div class="vtt-main-b">
                    
                    <div class="clear"></div>
                    <div class="vtt dropdwn editable"><span id="span1"><?php echo date('Y')?></span><span id="span2"></span></div>

                    <div id="vt">
                        <div class="vtt-1" id="divMonth">
                        </div>
                    </div>
                </div>
                <div class="tim_p" style="min-height: 160px;">
                    <div id="tblCal"></div>

                    <table class="markTable" style="color: #333333; width: 100%; border-collapse: collapse; text-align: center;" cellspacing="0" cellpadding="1">
                        <tbody>
                            <tr id="trDate" style="border-bottom: 2px solid #d0d0d0">
                            </tr>
                            <tr id="trAtt" class="t-box-right3 altRow"></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
    <?php
    $this->load->view('common/footer');
    ?>

<script type="text/javascript">

$(function(){
    onloadPage();
})
</script>