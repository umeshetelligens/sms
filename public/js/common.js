var schoolApp=angular.module('schoolApp', []);
function setupCalendars(datefield, triggerelment) {
    // Popup Calendar
    $('#'+datefield).datetimepicker({
	timepicker:false,
	format:'Y-m-d',
	formatDate:'Y/m/d'
    });
    $('#'+datefield).datetimepicker('show');
    //console.log('b');
}
function umsCal(datefield, triggerelment) {
    $('#'+datefield).datetimepicker({
    timepicker:false,
    format:'Y-m-d',
    formatDate:'Y/m/d',
    maxDate: 0
    });
    $('#'+datefield).datetimepicker('show');
}

function setupTimeCalendars(datefield, triggerelment) {
    // Popup Calendar
    $('#'+datefield).datetimepicker({
    datepicker:false,
    format:'H:i',
    minTime:'7:00',
    maxTime:'18:00',
    step:15,
    });
    $('#'+datefield).datetimepicker('show');
    //console.log('b');
}

function goToNextStep(){
    document.getElementById('goToNext').value='1';
    return true;
}



function get_pickup_point_vehicle(pickupPointIdObj){
  
    var pickUpPointId=(pickupPointIdObj.value)+'';

        var d = new Date();
        var n = d.getTime();
        //setTimeout(function(){  }, 3000);
        $.ajax({
                type: "GET",
                error: function (xhr, ajaxOptions, thrownError) {
                   console.log(xhr.status);
                   console.log(xhr.responseText);
                   console.log(thrownError);
               },
                url: 'common/get_pickup_point_vehicle/'+pickUpPointId,
                success: function(response) { 
						console.log(response);
                        var res = eval(response);
						console.log(res);
                       
                    }
              });
    

}

function get_child_values(childName, parentValue, childContainerId, childContainerName, childOtherContainerId){
	
    if(parentValue=='' && childContainerId!=''){
        document.getElementById(childContainerId).innerHTML='<option value="">Select '+childContainerName+'</option>';
    }else if(parentValue=='other'){
        document.getElementById(childOtherContainerId).value='';document.getElementById(childOtherContainerId).style.display='block';
    }else{
        //console.log(childOtherContainerId);
        if(childOtherContainerId!='')
            document.getElementById(childOtherContainerId).style.display='none';
        
        if(childName!=''){
            
            $.ajax({
                type: "GET",
                url:  "sms_ajax/get_dropdown_child_value",
                data: {parentValue: parentValue, childName: childName},
                success: function(response) { 
						console.log(response);
                        var res = response;
                        //alert(childName);alert(res);
                        if (childName == 'distirct') {
                            document.getElementById(childContainerId).innerHTML = '<option value="0">Select '+childContainerName+'</option>' + res;
                        }
                    }
              });
        }
    }
    
}

function addEducation(category){
    var educationTitle=document.getElementById(category+'name').value;
    var educationId=category+'Select';
    
    var educationHtml='';
    
    educationHtml='<div class="col-xs-8 mt-9"><div class="panel panel-default"><div class="panel-header"><a href="javascript:void(0)" onclick="removeEducation(this)" class="closefrm"><i class="fa fa-close"></i></a></div><div class="panel-body well"><table class="table table-form" align="center" cellspacing="1" cellpadding="2" border="0">';
    
    
    educationHtml +='<tr><td align="left" width="140"><label>'+educationTitle+':</label></td><td align="left">';
    educationHtml +='<input type="hidden" name="staffEducationId[]" value="0" />';
    educationHtml +='<select class="form-control "  name="educationId[]">'+document.getElementById(educationId).innerHTML+'</select></td></tr>';
    
    educationHtml +='<tr><td align="left"><label>Education Medium:</label></td><td align="left">';
    educationHtml +='<select class="form-control" name="educationMediumId[]">'+document.getElementById('educationMediumIdSelect').innerHTML+'</select></td></tr>';
    
    educationHtml +='<tr><td align="left"><label>Specialization:</label></td><td align="left">';
    educationHtml +='<input type="text" class="form-control" name="educationSpecialization[]" value=""></td></tr>';
    
    educationHtml +='<tr><td align="left"><label>University/Boards:</label></td><td align="left">';
    educationHtml +='<input type="text"  class="form-control" name="educationUniversity[]" value=""></td></tr>';
    
    educationHtml +='<tr><td align="left"><label>Display Order:</label></td><td align="left">';
    educationHtml +='<input type="text"  class="form-control" name="flow[]" value=""></td></tr>';
    
    educationHtml +='<tr><td align="left"><label>Passing Year:</label></td><td align="left">';
    educationHtml +='<select class="form-control form-control-auto"  name="passingYear[]">'+document.getElementById('passingYearSelect').innerHTML+'</select></td></tr>';
   
    educationHtml +='</table></div></div></div>';
    var newcontent = document.createElement('div');
    newcontent.innerHTML = educationHtml;
        
    document.getElementById(category).appendChild(newcontent.firstChild);
}

function addWorkExp(){
    var contentHtml='';
    contentHtml='<div class="col-xs-12 mt-9"><div class="panel panel-default"><div class="panel-header"><a href="javascript:void(0)" onclick="removeWorkExp(this)" class="closefrm"><i class="fa fa-close"></i></a></div><div class="panel-body well"><div class="form-group overhidden"><label class="col-md-2 padding-0 mt-9" for="email">Employer Name:</label><div class="col-md-8"><input type="hidden" class="form-control" name="staffWorkExpId[]" value="0"><input type="text" class="form-control" name="employerName[]" value=""></div></div>';
    contentHtml+='<div class="form-group overhidden"><label class="col-md-2 padding-0 " for="email">Duration:</label><div class="col-md-8"><div class="row"><div class="col-md-6"><label>From</label><div class="row"><div class="col-md-6"><select class="form-control form-control-auto monthFrom" name="monthFrom[]" onchange="validateUmsDate()">';  
        contentHtml+=''+document.getElementById('monthSelect').innerHTML+'';

    contentHtml+='</select></div><div class="col-md-6"><select class="form-control form-control-auto yearFrom" name="yearFrom[]" onchange="validateUmsDate()">'
    contentHtml+=''+document.getElementById('yearFromSelect').innerHTML+'';
    contentHtml+='</select></div></div></div><div class="col-md-6"><label>To</label><div class="row"><div class="col-md-6"><select class="form-control form-control-auto monthTo" name="monthTo[]" onchange="validateUmsDate()">';
    contentHtml+=''+document.getElementById('monthSelect').innerHTML+'';
    contentHtml+='</select></div><div class="col-md-6"><select class="form-control form-control-auto yearTo" name="yearTo[]" onchange="validateUmsDate()">';
    contentHtml+=''+document.getElementById('yearToSelect').innerHTML+'';
    contentHtml+='</select></div></div></div></div></div></div><div class="form-group overhidden"><label class="col-md-2 mt-9 padding-0 " for="email">Designation:</label><div class="col-md-8"><input type="text" class="form-control" name="designation[]" value=""></div></div><div class="form-group overhidden"><label class="col-md-2 mt-9 padding-0 " for="email">Display Order:</label><div class="col-md-8"><input class="form-control" type="text" name="flow[]" value=""></div></div><div class="form-group overhidden"><label class="col-md-2 mt-9 padding-0 " for="email">Job Profile:</label><div class="col-md-8"><textarea class="form-control" name="jobProfile[]"></textarea></div></div></div></div></div>';
    
    var newcontent = document.createElement('div');
    newcontent.innerHTML = contentHtml;
        
    document.getElementById('workExp').appendChild(newcontent.firstChild);
}

function removeWorkExp(obj){
    obj.parentNode.parentNode.parentNode.parentNode.removeChild(obj.parentNode.parentNode.parentNode);
}
function removeEducation(obj){
    obj.parentNode.parentNode.parentNode.parentNode.removeChild(obj.parentNode.parentNode.parentNode);
}

function hideShowExamIntervalReportOption(obj,divId){
    var currDisp=document.getElementById(divId).style.display;
    if(currDisp=='none'){
        document.getElementById(divId).style.display='block';
        obj.innerHTML='-';
    }else{
        document.getElementById(divId).style.display='none';
        obj.innerHTML='+';
    }
        

}

function todayStaffStats(divId,totalStaff, seriesData){
    console.log(seriesData);
    $('#'+divId).highcharts({
        chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Staff Attendance Stats ('+totalStaff+')'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.y}({point.percentage:.1f} %)</b>'
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.y}({point.percentage:.1f} %)',
                style: {
                    color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                }
            }
        }
    },series: [{
        name: 'Staffs',
        colorByPoint: true,
        data: seriesData
    }]
});
        


}

function todayStudentStats(userType, divId,studentStatsData, mainDrillDown){
    var graphTitle=(userType==1)?'Staffs':'Students';
    $('#'+divId).highcharts({
    chart: {
        type: 'pie'
    },
    title: {
        text: graphTitle+' Attendance Stats'
    },
    plotOptions: {
        series: {
            dataLabels: {
                enabled: true,
                format: '{point.name}: {point.y} ({point.percentage:.1f} %)'
            }
        }
    },

    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormatter:function () {
            var prAbText='';
            if(this.present)
                prAbText=' (P:'+this.present+', A:'+this.absent+')';

            if(this.submitDate)
                prAbText=' (Created:'+this.submitDate+', Modfied:'+this.lastUpdate+')';

            return '<span style="color:'+this.color+'">'+this.name+'</span>: <b>'+this.y+prAbText+' ('+this.percentage.toFixed(2)+' %)</b> of total<br/>';
            
        }
       // pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y} ({point.percentage:.1f} %)</b> of total<br/>'
    },
    series: [{
        name: graphTitle,
        colorByPoint: true,
        data: studentStatsData
    }],
    drilldown: mainDrillDown
});

}

function studentYearlyAttendanceReport(divId,monthlyData,monthlyDetailData){
    
        $('#container').highcharts({
        chart: {
            type: 'column'
        },
        title: {
            text: 'Attendance Report'
        },
        subtitle: {
            text: 'Click the columns to view monthly.'
        },
        xAxis: {
            type: 'category'
        },
        yAxis: {
            title: {
                text: 'Total Attendance Percent'
            }

        },
        legend: {
            enabled: false
        },
        plotOptions: {
            series: {
                borderWidth: 0,
                dataLabels: {
                    enabled: true,
                    format: '{point.y:.1f}%'
                }
            }
        },

        tooltip: {
            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b><br/>'
        },

        series: [
		{
            name: 'Attendance',
            colorByPoint: true,
            data: monthlyData
		
        }
		],
		
        drilldown: {
			     drillUpButton: {
                relativeTo: 'spacingBox',
                position: {
                    y: 0,
                    x: 0
                },
				 },
				
            series: monthlyDetailData
        }
    });


}

function studentAttendanceReport(divId,arrCategory,arrCategoryData){
    $('#container').highcharts({
        chart: {
            type: 'column'
        },
        title: {
            text: 'Attendance Report'
        },
        xAxis: {
            categories: arrCategory
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Attendance'
            }
        },
        tooltip: {
            pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b> ({point.percentage:.0f}%)<br/>',
            shared: true
        },
        plotOptions: {
            column: {
                stacking: 'percent'
            }
        },
        series: arrCategoryData
    });
}

function studentFeeStats(divId,arrCategory,arrCategoryData){

    $('#'+divId).highcharts({
        chart: {
            type: 'bar'
        },
        title: {
            text: 'Fees chart'
        },
        xAxis: {
            categories: arrCategory
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Fees Details'
            }
        },
        legend: {
            reversed: true
        },
        plotOptions: {
            series: {
                stacking: 'normal'
            }
        },
        series: arrCategoryData
    });
}

function studentAttendanceStats(divId, arrCategoryData){

    $('#'+divId).highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'Attendance'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: true
                }
            },
            series: [{
                name: 'Percentage',
                colorByPoint: true,
                data: arrCategoryData
            }]
        });


}

// function printDiv(){
	
    // var myStyle = '<link  rel="stylesheet" type="text/css" href="http://adminsdps.local/public/css/styles.css" /><link href="http://adminsdps.local/public/css/report_card.css?v=20160104" rel="stylesheet" type="text/css">';
    // var divToPrint=document.getElementById('printDiv');

    // var newWin=window.open('','Print-Window');

    // newWin.document.open();
	// onload="window.print()"
    // newWin.document.write('<html><head><title>Print</title>'+myStyle+'</head><body>'+divToPrint.innerHTML+'</body></html>');

    // newWin.document.close();

   
// }
function printDiv(){
  debugger;
    $("#printInput").val("1");
  
    $('#printForm').attr('target', '_blank');
    $("#printForm").submit();
}

function resetPrintState(){
    $("#printInput").val("0");
    $('#printForm').attr('target', '');
    return true;
}

function printDivWithSearchForm(){
    $("#printInput").val("1");
    $('#searchForm').attr('target', '_blank');
    $("#searchForm").submit();
}
function downloadWithSearchForm(){
    $("#downloadData").val("1");
    $('#searchForm').attr('target', '_blank');
    $("#searchForm").submit();
}

function resetPrintStateFromSearchForm(){
    $("#printInput").val("0");
    
    $("#downloadData").val("0");
    $('#searchForm').attr('target', '');
    return true;
}

function monthlyAccountVouherGraph(divId, arrMonthlyVoucherGraphData){
    //http://jsfiddle.net/9phfzewj/27/
    $('#'+divId).highcharts({
        title: {
            text: 'Account Monthly Report'
        },
        xAxis: {
            categories: arrMonthlyVoucherGraphData.arrCategory
        },
        yAxis: {
            title: {
                text: 'Amount in Rs.'
            }
        },
        tooltip: {
                pointFormat: '{series.name}: <b>Rs.{point.y}</b>'
        },
        series: [{
            type: 'column',
            name: 'Income',
            data: arrMonthlyVoucherGraphData.arrIncome
        }, {
            type: 'column',
            name: 'Expenses',
            data: arrMonthlyVoucherGraphData.arrExpense
        },{
            type: 'spline',
            name: 'Average Income',
            data: arrMonthlyVoucherGraphData.arrIncome,
            marker: {
                lineWidth: 2,
                lineColor: Highcharts.getOptions().colors[2],
                fillColor: 'white'
            }
        },{
            type: 'spline',
            name: 'Average Expenses',
            data: arrMonthlyVoucherGraphData.arrExpense,
            marker: {
                lineWidth: 2,
                lineColor: Highcharts.getOptions().colors[3],
                fillColor: 'white'
            }
        }
        ]
    });
}

function addJournalEntryRow(){
    var randomNumber=Math.floor((Math.random() * 100000) + 1);

    while($('#objAccountNameId'+randomNumber).length>0){
        randomNumber=Math.floor((Math.random() * 100000) + 1);
    }

    var rowHtml='<tr class="row1">';
    rowHtml +='<td><input id="objAccountName'+randomNumber+'"" type="text" name="accountName[]" />';
    rowHtml +='<input type="hidden" id="objAccountName'+randomNumber+'Id" name="accountNameId[]" /></td>';
    rowHtml +='<td>Rs.<input type="text" value="0" name="debit[]" /></td>';
    rowHtml +='<td>Rs.<input type="text" value="0" name="credit[]" /></td>';
    rowHtml +='<td><input type="text" name="memo[]" /></td>';
    rowHtml +='<td><a href="javascript:void(0)" onclick="removeJournalEntryRow(this)"><i class="fa fa-remove red"></i></a></td>';
    rowHtml +='</tr>';
    $('#journalEntryTable').append(rowHtml);
    addAutoCompleteJournelAccountName('objAccountName'+randomNumber);
}

function addAutoCompleteJournelAccountName(objId){
        ///source: arrAccountName ,
            //source:'/common/get_account_name',
        $('#'+objId).autocomplete({

            minLength: 2,
            select: function (event, ui) {
                //alert('asd');
                if(ui.item.value=='ADD'){
                    document.location.href='/account/add_account_name';
                }else{
                    
                    $('#'+objId).val(ui.item.label); // display the selected text
                    $('#'+objId+'Id').val(ui.item.value); // save selected id to hidden input
                }
                 
                 //alert($('#'+objId+'Id').val());
                 return false;
             },
            source:arrAccountName,
            response: function( event, ui ) {
                ui.content.push({
                    label: 'Add New',
                    value: 'ADD'
                });
            },open: function (event, ui) { //Add href & class
                 //$(".ui-autocomplete").find("a").last().attr('href','/account/add_account_namme');
            }
               
        });
}

function TogglePaymentModePaymentReciptVoucher(Which){
    if(Which == 1){
        document.getElementById("tr_bank").style.display  = "none";
        document.getElementById("tr_bank_cheque").style.display  = "none";
        document.getElementById("tr_bank_cheque_date").style.display  = "none";
        document.getElementById("tr_bank_cheque_payable").style.display  = "none";
    }else{
        document.getElementById("tr_bank").style.display  = "";
        document.getElementById("tr_bank_cheque").style.display  = "";
        document.getElementById("tr_bank_cheque_date").style.display  = "";
        if(Which==3){
            document.getElementById("tr_bank_cheque_payable").style.display  = "";
        }else{
            document.getElementById("tr_bank_cheque_payable").style.display  = "none";
        }
    }
}

function toggleAccountTypePaymentReceiptVocuher(which){
    var accountGroupId=$('#accountGroupId').val();
    var optionsHtml='<option value="">Select Account Name</option>';
    var sel='';
   //alert(accountGroupId);
   //alert(arrAccountName.length);
    if(which!=''){
        for(i=0; i<arrAccountName.length; i++){
            var currAType=arrAccountName[i].accountType+"";
            var currAGroupId=arrAccountName[i].accountGroupId+"";
            var currAParentGroupId=arrAccountName[i].parentGroupId+"";
            if(currAType==which ){
                sel='';
                if(accountNameId==arrAccountName[i].id)
                    sel=' selected="selected"';
                
                if(accountGroupId=='all' || accountGroupId==currAGroupId || accountGroupId==currAParentGroupId)
                    optionsHtml +='<option'+sel+' value="'+arrAccountName[i].id+'">'+arrAccountName[i].ledgerName+'</option>';
            }
        }
    }

    document.getElementById("tr_staffId").style.display  = "none";
    document.getElementById("tr_srId").style.display  = "none";
    if(which=='1'){
        document.getElementById("tr_srId").style.display  = "";
    }else if(which=='2'){
        document.getElementById("tr_staffId").style.display  = "";
    }
    $("#accountNameId").html(optionsHtml);
}
function changeAccountGroupPaymentReceiptVoucher(){
    toggleAccountTypePaymentReceiptVocuher($('#accountType').val());
}

function removeJournalEntryRow(obj){
    $(obj).parent().parent().remove();
}

function addAutoCompletePaymentReceiptStudentId(objId){
        ///source: arrAccountName ,
            //source:'/common/get_student_srid',
        $('#'+objId).autocomplete({

            minLength: 2,
            select: function (event, ui) {
                //alert('asd');
                 $('#'+objId).val(ui.item.value); // display the selected text
                 
                 
                 //alert($('#'+objId+'Id').val());
                 return false;
             },
            source:'/common/get_student_srid',
            response: function( event, ui ) {
               
            },open: function (event, ui) { //Add href & class
                 //$(".ui-autocomplete").find("a").last().attr('href','/account/add_account_namme');
            }
               
        });
}


function checkUncheckList(obj){
    //console.log(obj.checked)
    //$('.listCheckBox').attr('checked',obj.checked);
    $("#list input[type=checkbox]").each(function () {
                $(this).prop("checked", obj.checked);
    });
    if(obj.checked){
        //$('input:checkbox').prop('checked','checked');
    }else{
        //$('input:checkbox').prop('checked');
    }
}

function updateSalaryComponent(arrSalaryComponent, monthDays, staffId, selectedDays){
    var salaryComponentId=0;var declaredSalaryInputName='';var salaryComponentName='';
    var declaredSalaryAmount=0; var salComAmount=0;
    for(var i=0; i<arrSalaryComponent.length; i++){
        salaryComponentId=arrSalaryComponent[i].id;
        declaredSalaryInputName='salaryDeclared-'+salaryComponentId+'-'+staffId;
        salaryComponentName='salaryComponent-'+salaryComponentId+'-'+staffId;
        declaredSalaryAmount=parseFloat($('#'+declaredSalaryInputName).val());
        salComAmount=parseFloat((declaredSalaryAmount/monthDays)*selectedDays).toFixed(2);
        $('#'+salaryComponentName).val(salComAmount);
    }
    updateSalaryTotalAmount(arrSalaryComponent, staffId);
}

function isInt(n) 
{
    return n != "" && !isNaN(n) && Math.round(n) == n;
}
function isFloat(n){
    return n != "" && !isNaN(n) && Math.round(n) != n;
}

function updateSalaryTotalAmount(arrSalaryComponent, staffId){
    var salaryComponentId=0;var declaredSalaryInputName='';var salaryComponentName='';
    var declaredSalaryAmount=0; var salComAmount=0;
    var income=0; var expense=0; var netPay=0;
    for(var i=0; i<arrSalaryComponent.length; i++){
        salaryComponentId=arrSalaryComponent[i].id;
        //declaredSalaryInputName='salaryDeclared-'+salaryComponentId+'-'+staffId;
        salaryComponentName='salaryComponent-'+salaryComponentId+'-'+staffId;
        var enterAmount=$('#'+salaryComponentName).val();
        if(isInt(enterAmount) || isFloat(enterAmount)){
            salComAmount=parseFloat(enterAmount);
        }else{
            salComAmount=0;
            $('#'+salaryComponentName).val('0');
        }
        console.log(salComAmount);
        if(arrSalaryComponent[i].isDeductable=='1')
            expense +=salComAmount;
        else
            income +=salComAmount;
        
    }
    income=parseFloat(income).toFixed(2);
    expense=parseFloat(expense).toFixed(2);
    netPay=parseFloat(income-expense).toFixed(2);
    $('#staffIncome'+staffId).html(income);
    $('#staffExpense'+staffId).html(expense);
    $('#staffNetPay'+staffId).html(netPay);
}

function notification_template_mode_change(modeId){

    $('.allModeAttribute').css('display','none');
    if(modeId!=''){
        $('.modeAttibute'+modeId).css('display','');
        /*$('.modeAttibute'+modeId).each(function(){
            var trId=$(this).attr('id');
            document.getElementById(trId).style.display  = "";
        })*/
    }

    if(modeId=='3'){
        CKEDITOR.replace('textContent');
    }else{
        if( typeof CKEDITOR.instances['textContent'] != 'undefined')
            CKEDITOR.instances['textContent'].destroy(true);
    }
}

function notificationTypeChange(obj){
    $(".bulkRow").css('display','');
    $(".nonBulkRow").css('display','');
    $(".nonEventRow").css('display','');
    console.log(obj.value);
    if(obj.value=='3'){
        //show file upload
        $(".bulkRow").css('display','none');
    }else if(obj.value=='2'){
        $(".nonEventRow").css('display','none');
        $(".shortTermIteration").css('display','none');
        $(".longTermIteration").css('display','none');
    }else if(obj.value=='1'){
        $(".nonBulkRow").css('display','none');
    }
    if(obj.value=='1' || obj.value=='3'){
        var iterationType=$('input[name=iterationType]:checked').val();
        changeTargetView(iterationType);
    }
    notificationReceiverTypeChange();
   
}

function notificationReceiverTypeChange(){
    var receiverType=$("#receiverType").val();
    var notificationType=$("#notificationType").val();
    if(receiverType=='2' && notificationType=='3'){
        getNotificationCustomStaff();
    }else{
        notificationClassSectionChange();
    }
}

function notificationClassSectionChange(){
    var notificationType=$("#notificationType").val();
    var receiverType=$("#receiverType").val();
    if(notificationType=='3' && receiverType!='2'){
        $('#resourceId').html('');
        $('#classSectionId :selected').each(function(i, obj){
            var objId=$(obj).val();
            $.ajax({
                url: "/common/notification_get_class_students/"+objId+"",
                dataType: "json",
                success: function( data ) {
                    if(data.length!=0){
                        var objName=$(obj).text();
                        $('#resourceId').append('<optgroup label="Class - '+objName+'">');
                        data.forEach(function(entry){
                            var selStr = (arrResourceStudentId.inArray(entry.id))?'selected = "selected"':'';

                            var fatherName='';
                            if(entry.fatherName)
                                fatherName=entry.fatherName;

                            var staffDisplayName=entry.name+' '+entry.guardianPrefix+' '+fatherName;
                            $('#resourceId').append('<option value="'+entry.id+'" '+selStr+'>'+staffDisplayName+'</option>');
                        });
                        $('#resourceId').append('</optgroup>');
                    }
                    
                }
            });

        });      
        

    }
}

function getNotificationCustomStaff(){
    $('#resourceId').html('<option value="">Please Wait...</option>');
    $.ajax({
        url: "/common/notification_get_staff/",
        dataType: "json",
        success: function( data ) {

            if(data.length!=0){
                $('#resourceId').html('');
                $('#resourceId').append('<optgroup label="Staff">');
                data.forEach(function(entry){
                    var selStr = (arrResourceStaffId.inArray(entry.id))?'selected = "selected"':'';
                    var staffDisplayName=entry.staffType+' - '+entry.name+'('+entry.email+')';
                    $('#resourceId').append('<option value="'+entry.id+'" '+selStr+'>'+staffDisplayName+'</option>');
                });
                $('#resourceId').append('</optgroup>');
            }
            
        }
    });
}

Array.prototype.inArray = function (value)
{
    var i;
    for (i=0; i < this.length; i++){

        if (this[i] == value)
            return true;
    }
    return false;
};

function changeTargetView(iterationType){
    $(".longTermIteration").css('display','');
    $(".shortTermIteration").css('display','');
    if(iterationType=='1'){
        //long term
        $(".shortTermIteration").css('display','none');
    }else{
        $(".longTermIteration").css('display','none');
    }
}

function showTemplateArgument(divId){
    $('#'+divId).slideToggle();
}

function addTemplateAgrument(val, textEditorId, argHolderId){
    var mode = $('#modeId').val();
    console.log("Mode="+mode+", textEditorId"+textEditorId);
    if(parseInt(mode)==3 && textEditorId=='textContent'){        
        //args for mail
        //var args = CKEDITOR.dom.element.createFromHtml("<span class='args' style='border:1px solid #4C9ED9;margin:0 5px;'>args</span>");
        //CKEDITOR.instances.textEditor.insertElement(args);
        var currentVal = CKEDITOR.instances.textContent.getData();
        console.log("currentVal="+currentVal);
        CKEDITOR.instances.textContent.setData(currentVal+" [[arg:"+val+"]] ");
    }else{
        //args for non email
        var currentVal = $('#'+textEditorId).val();
        $('#'+textEditorId).val(currentVal+" [[arg:"+val+"]] ");
    }

    $('#'+argHolderId).slideUp();
}

function addAutoCompleteNotificationTemplate(objId){
        ///source: arrAccountName ,
            //source:'/common/get_account_name',
        $('#'+objId).autocomplete({

            minLength: 2,
            select: function (event, ui) {
                //alert('asd');
                if(ui.item.value=='ADD'){
                    document.location.href='/account/add_account_name';
                }else{
                    
                    $('#'+objId).val(ui.item.label); // display the selected text
                    $('#'+objId+'Id').val(ui.item.value); // save selected id to hidden input
                }
                 
                 //alert($('#'+objId+'Id').val());
                 return false;
             },
            source:arrTemplateName,
            response: function( event, ui ) {
                ui.content.push({
                    label: 'Add New',
                    value: 'ADD'
                });
            },open: function (event, ui) { //Add href & class
                 //$(".ui-autocomplete").find("a").last().attr('href','/account/add_account_namme');
            }
               
        });
}

function addTemplateEntryRow(){
    var randomNumber=Math.floor((Math.random() * 100000) + 1);

    while($('#objTemplateName'+randomNumber).length>0){
        randomNumber=Math.floor((Math.random() * 100000) + 1);
    }

    var rowHtml='<tr class="row1">';
    rowHtml +='<td><select  onchange="notificationTemplateChange()" id="objTemplateName'+randomNumber+'""  name="templateId[]" class="templates form-control form-control-auto" >';
    //rowHtml +='<option value="0">Please Select Template</option>';
    if(arrTemplates.length>0){
        for(i=0; i<arrTemplates.length; i++){
            rowHtml +='<option value="'+arrTemplates[i].id+'">'+arrTemplates[i].name+'</option>';
        }
    }
    rowHtml +='</select></td>';
    rowHtml +='<td><a href="javascript:void(0)" onclick="removeTemplateEntryRow(this)"><i class="fa fa-remove red"></i></a></td>';
    rowHtml +='</tr>';
    $('#templateTable').append(rowHtml);
}

function removeTemplateEntryRow(aObj){
    $(aObj).parent().parent().remove();
    notificationTemplateChange();
}

function addNotificationConditionRow(){
    var randomNumber=Math.floor((Math.random() * 100000) + 1);

    while($('#objConditionName'+randomNumber).length>0){
        randomNumber=Math.floor((Math.random() * 100000) + 1);
    }

    var rowHtml='<tr>';
    rowHtml +='<td><select  id="objConditionName'+randomNumber+'""  name="metaData[condition][entityName][]" class="form-control form-control-auto" >';
    //rowHtml +='<option value="0">Select Condition Entity</option>';
    for (var key in arrConditionEntity) {
        rowHtml +='<option value="'+key+'">'+key+'</option>';
    }
    rowHtml +='</select></td>';

    rowHtml +='<td><select  id="objConditionCompareWith'+randomNumber+'""  name="metaData[condition][compareWith][]" class="form-control form-control-auto" >';
    //rowHtml +='<option value="0">Select Condition Compare With</option>';
    for (var key in arrConditionCompareWith) {
        rowHtml +='<option value="'+key+'">'+arrConditionCompareWith[key]+'</option>';
    }
    rowHtml +='</select></td>';

    rowHtml +='<td><select  id="objConditionCompareOperator'+randomNumber+'""  name="metaData[condition][compareOperator][]" class="form-control form-control-auto" >';
    //rowHtml +='<option value="0">Select Condition Compare Operator</option>';
    for (var key in arrCompareOperator) {
        rowHtml +='<option value="'+key+'">'+arrCompareOperator[key]+'</option>';
    }
    rowHtml +='</select></td>';

    rowHtml +='<td><input type="text"  id="objConditionCompareValue'+randomNumber+'""  name="metaData[condition][compareValue][]" />';
    rowHtml +='</td>';

    rowHtml +='<td><select  id="objConditionCompareType'+randomNumber+'""  name="metaData[condition][compareType][]" class="form-control form-control-auto" >';
    //rowHtml +='<option value="0">Select Condition Compare Type</option>';
    for (var key in arrConditionType) {
        rowHtml +='<option value="'+arrConditionType[key]+'">'+arrConditionType[key]+'</option>';
    }
    rowHtml +='</select>';

    rowHtml +='<a href="javascript:void(0)" onclick="removeNotificationConditionRow(this)"><i class="fa fa-remove red"></i></a></td>';
    rowHtml +='</tr>';
    $('#notificationConditionTable').append(rowHtml);
}

function removeNotificationConditionRow(aObj){
    $(aObj).parent().parent().remove();
}


function notificationTemplateChange(){
    var temps = new Array;
    $('.templates').each(function(){temps.push($(this).val())});

    var templates = temps.join(',');
    
    $.ajax({
        url:'/common/get_template_arguments/?templateIds='+templates
    }).success(function(data){

        try{
            var tempArguments = JSON.parse(data);
            /*tempArguments.forEach(function(argString){
                console.log(argString);
            });*/
            if($("#templateArgTable").find('.argRows').length>0){
                 $("#templateArgTable").find('.argRows').each(function(){

                    $(this).remove();
                 });       
            } 
            if(tempArguments.length>0){
                for(var i=0; i<tempArguments.length; i++){
                    var argString=tempArguments[i];
                    var arrArgString=argString.split(':');
                    var rowHtml='<tr class="argRows">';
                    rowHtml +='<td>'+arrArgString[1]+'</td>';
                    //console.log(arrTempArg[arrArgString[1]]);
                    if(arrTempArg[arrArgString[1]].isTableField=='0'){
                        var customArgValue='';
                        if(arrCutomArgValues!='' && arrCutomArgValues[arrArgString[1]])
                            customArgValue=arrCutomArgValues[arrArgString[1]];

                        if(arrTempArg[arrArgString[1]].columnName=='CustomText'){
                            rowHtml +='<td><textarea name="metaData[customArgValue]['+arrArgString[1]+']">'+customArgValue+'</textarea></td>';
                        }else{
                            rowHtml +='<td><input type="text" value="'+customArgValue+'" name="metaData[customArgValue]['+arrArgString[1]+']" /></td>';
                        }
                        
                    }else{
                        rowHtml +='<td>N/A</td>';
                    }
                    rowHtml +='</tr>';
                    $('#templateArgTable').append(rowHtml);
                }
            }

            
        }catch(e){
            console.log(e);
        }
    });        
}

function checkUncheckAll(obj, className){
    $("."+className).each(function () {
        $(this).prop("checked", $("#selectAll").is(':checked'));
    });
}

function tableToExcel(tableId, fileName){
    
    $("#"+tableId).table2excel({
        exclude: ".noExl",
        name: fileName
    }); 
}

function initEventFileUpload(){
    var url = '',
        uploadButton = $('<button/>')
            .addClass('btn btn-primary')
            .prop('disabled', true)
            .text('Processing...')
            .on('click', function () {
                var $this = $(this),
                    data = $this.data();
                $this
                    .off('click')
                    .text('Abort')
                    .on('click', function () {
                        $this.remove();
                        data.abort();
                    });
                data.submit().always(function () {
                    $this.remove();
                });
            });
    $('#fileupload').fileupload({
        url: url,
        dataType: 'json',
        autoUpload: false,
        acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
        maxFileSize: 999000,
        // Enable image resizing, except for Android and Opera,
        // which actually support image resizing, but fail to
        // send Blob objects via XHR requests:
        disableImageResize: /Android(?!.*Chrome)|Opera/
            .test(window.navigator.userAgent),
        previewMaxWidth: 200,
        previewCrop: true
    }).on('fileuploadadd', function (e, data) {
        data.context = $('<div/>').appendTo('#files');
        $.each(data.files, function (index, file) {
            var node = $('<p/>')
                    .append($('<span/>').text(file.name));
            if (!index) {
                node
                    .append('<br>')
                    .append(uploadButton.clone(true).data(data));
            }
            node.appendTo(data.context);
        });
    }).on('fileuploadprocessalways', function (e, data) {
        var index = data.index,
            file = data.files[index],
            node = $(data.context.children()[index]);
        if (file.preview) {
            node
                .prepend('<br>')
                .prepend(file.preview);
        }
        if (file.error) {
            node
                .append('<br>')
                .append($('<span class="text-danger"/>').text(file.error));
        }
        if (index + 1 === data.files.length) {
            data.context.find('button')
                .text('Upload')
                .prop('disabled', !!data.files.error);
        }
    }).on('fileuploadprogressall', function (e, data) {
        var progress = parseInt(data.loaded / data.total * 100, 10);
        $('#progress .progress-bar').css(
            'width',
            progress + '%'
        );
    }).on('fileuploaddone', function (e, data) {
        $.each(data.result.files, function (index, file) {
            if (file.url) {
                var link = $('<a>')
                    .attr('target', '_blank')
                    .prop('href', file.url);
                $(data.context.children()[index])
                    .wrap(link);
            } else if (file.error) {
                var error = $('<span class="text-danger"/>').text(file.error);
                $(data.context.children()[index])
                    .append('<br>')
                    .append(error);
            }
        });
    }).on('fileuploadfail', function (e, data) {
        $.each(data.files, function (index) {
            var error = $('<span class="text-danger"/>').text('File upload failed.');
            $(data.context.children()[index])
                .append('<br>')
                .append(error);
        });
    }).prop('disabled', !$.support.fileInput)
        .parent().addClass($.support.fileInput ? undefined : 'disabled');
}

function caSaPaClick(){
        var permanentAddress1 = $('#permanentAddress1').val();
        var permanentAddress2 = $('#permanentAddress2').val();
        var permanentAddressStateId = $('#permanentAddressStateId').val();
        var permanentAddressDistrictId = $('#permanentAddressDistrictId').val();
        var permanentAddressCountryCode = $('#permanentAddressCountryCode').val();
        var permanentAddressStdCode = $('#permanentAddressStdCode').val();
        var permanentAddressPhoneNumber = $('#permanentAddressPhoneNumber').val();
        var permanentAddressMobileNumber = $('#permanentAddressMobileNumber').val();
       
    if(document.getElementById('caSaPa').checked){
       // $('.cAddress').hide();
        $('#correspondenceAddress1').val(permanentAddress1);
        $('#correspondenceAddress2').val(permanentAddress2);
        $('#correspondenceAddressStateId').val(permanentAddressStateId);
        $('#correspondenceAddressDistrictId').val(permanentAddressDistrictId);
        $('#correspondenceAddressCountryCode').val(permanentAddressCountryCode);
        $('#correspondenceAddressStdCode').val(permanentAddressStdCode);
        $('#correspondenceAddressPhoneNumber').val(permanentAddressPhoneNumber);
        $('#correspondenceAddressMobileNumber').val(permanentAddressMobileNumber);

    }else{
       // $('.cAddress').show();
        $('#correspondenceAddress1').val('');
        $('#correspondenceAddress2').val('');
        $('#correspondenceAddressStateId').val('');
        $('#correspondenceAddressDistrictId').val('');
        $('#correspondenceAddressCountryCode').val('');
        $('#correspondenceAddressStdCode').val('');
        $('#correspondenceAddressPhoneNumber').val('');
        $('#correspondenceAddressMobileNumber').val('');
    }
}

$(document).ready(function(){
    $(".switchery").click(function(){
        if($("#partialPayment").length>0){
            partial_payment();
        }
        if($("#caSaPa").length>0){
            caSaPaClick();
        }
    });

    $(".iCheck-helper").click(function(){
        alert('hi');
        if($("#caSaPa").length>0){
            caSaPaClick();
        }
    });


    $('.umsfileUpload').on("change",function () {
        var fileExtension = ['jpeg', 'jpg','gif','png'];
        if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
             alert("Only jpeg,gif and png formats are allowed.");
             $(this).val('');
             return false;                    
        }                
 }) 


});


