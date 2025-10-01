$(function () {

   
    $('.editable').on('click', function () {
        var that = $(this);
        if (that.find('input').length > 0) {
            return;
        }
        var currentText = that.text();
        var varTodayDate = $("#BodyContent_TodayDate").val();
        var $input = $('<input>').val(currentText)
        .css({
            'position': 'absolute',
            top: '0px',
            left: '0px',
            width: '56px',
            height: '9px',
            opacity: 0.9,
            padding: '10px'
        }).attr({ "max": varTodayDate.split('/')[2], "min": 2000, "type": "number"});

        $(this).append($input);

        $(document).click(function (event) {

            if (!$(event.target).closest('.editable').length) {
                if (that.find('input').val()) {

                    if ($input.val()) {
                        var varDate = $("#BodyContent_Date").val();
                        var arrDate = varDate.split('/');
                        if (that.find('input').val() != parseInt(arrDate[2])) { 
                            $("#BodyContent_Date").val(parseInt(arrDate[0]) + '/' + parseInt(arrDate[1]) + '/' + that.find('input').val());
                            that.text(that.find('input').val());
                            GetStudentMonthAttendance();
                        }

                        that.find('input').remove();
                    }
                    return false;
                }
            }
        }); 
    });
    
});

$("input#inputBoxId").focusout(function () {
    alert("This is focus out event");
});

function onloadPage() {




    var mos = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC']
    var dayNames = new Array('SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT');
    var varDate = $("#BodyContent_Date").val();
    var arrDate = varDate.split('/');
    var varMonthHTML = '<table class="vtt-table" cellspacing="1" cellpadding="4"> <tbody>  <tr>';
    for (i = 0; i < 12; i++) {
        varMonthHTML += '<td class="' + (parseInt(arrDate[1]) == i + 1 ? "r-select" : "vtt-table-r") + '" onclick="SelectMonth(' + (i + 1) + ',this)" >' + mos[i] + '</td>';
        //<td class="r-select">DEC</td>
    }
    varMonthHTML += '</tr> </tbody></table>';
    $('.editable').text(parseInt(arrDate[2]));
    $("#divMonth").html(varMonthHTML);
    GetStudentMonthAttendance();
    //alert(1);

}
function SelectMonth(i, evn) {

    $('#divMonth tr td').removeClass('r-select').addClass('vtt-table-r');

    $(evn).removeClass('vtt-table-r').addClass('r-select');

    var varDate = $("#BodyContent_Date").val();
    var arrDate = varDate.split('/');
    $("#BodyContent_Date").val(parseInt(arrDate[0]) + '/' + i + '/' + parseInt(arrDate[2]));
    GetStudentMonthAttendance();
    

}

function GetStudentMonthAttendance() {
   
    var dayNames = new Array('SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT');
    var varDate = $("#BodyContent_Date").val();
    var varTodayDate = $("#BodyContent_TodayDate").val();
    var arrDate = varDate.split('/');
    var varDateHTML = "";
    var varAttHTML = "";
    var lastDate = new Date(parseInt(arrDate[2]), parseInt(arrDate[1]), 0);
    $("#trDate").html('');
    $("#trAtt").html('');
    $.ajax({
        type: "POST",
        url: SITE_ROOT_URL+"/attendance/get_student_monthly_attendance",
        data: JSON.stringify({ StudentID: $("#BodyContent_StudentID").val(), Date: (parseInt(arrDate[2]) + "/" + parseInt(arrDate[1]) + "/01") }),
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        beforeSend: function () {
            Showloader(1);
        },
        complete: function () {
            Showloader(0);
        },
        success: function (response) {
           
            var StudentAttendance = response.d;
            var arrTodayDate = varTodayDate.split('/');

            for (i = 1; i <= lastDate.getDate() ; i++) {

                var varNewDate = new Date(parseInt(arrDate[2]), parseInt(arrDate[1]) - 1, i);
                varDateHTML += '<td  id="date_' + i + '-' + (parseInt(arrDate[1]) - 1) + '-' + +parseInt(arrDate[2]) + '"  class="' + (parseInt(arrDate[0]) == i && parseInt(arrTodayDate[1]) == parseInt(arrDate[1]) && parseInt(arrTodayDate[2]) == parseInt(arrDate[2]) ? "vtt-table-r1-selected" : "vtt-table-r1") + '" onclick="selectedMonth(1,12,2016)">' + dayNames[varNewDate.getDay()] + '<br>' + i + '</td>';

                var j = i - 1;                
                if (StudentAttendance[j] != null) {
                    var date = new Date(StudentAttendance[j].AttendanceDate);                   
                    varAttHTML += ' <td  class="' + (parseInt(arrDate[0]) == i && parseInt(arrTodayDate[1]) == parseInt(arrDate[1]) && parseInt(arrTodayDate[2]) == parseInt(arrDate[2]) ? "vtt-table-r1-selected" : "vtt-table-r1") + '" >';
                    if (StudentAttendance[j].Status == "P")
                        varAttHTML += '<div class="inTime" title="In Time"> ' + (StudentAttendance[j].TimeIn.replace("AM", "<br>AM").replace("PM", "<br>PM")) + ' </div> ';
                    varAttHTML += '<ul class="div_na" style="margin-right: 7px;"><li class="dropdown" style="background: transparent;"><a href="javascript:;" data-toggle="dropdown">';
                    varAttHTML += '<div  id="date_' + i + '-' + (parseInt(arrDate[1]) - 1) + '-' + parseInt(arrDate[2]) + '-' + StudentAttendance[j].AttendanceId + '" class=" back-' + (StudentAttendance[j].Status == "A" ? "StatusA" : StudentAttendance[j].Status == "P" ? "StatusP" : StudentAttendance[j].Status == "L" ? "StatusL" : "StatusNA") + '">' + StudentAttendance[j].Status + '</div></a>';
                    varAttHTML += '<div class="dropdown-menu pull-right" style="top: 27px; left: 0px;" id="maindiv0">';
                    varAttHTML += ' <div class="div_auro" style="text-align: left; left: -10px; text-indent: 8px; top: -17px;"><i class="fa fa-caret-up"></i></div><ul>';

                    if (!StudentAttendance[j].MarkBy && $("#BodyContent_IsCanceled").val() == 'false') {
						
                        varAttHTML += ' </br><li class="clandr_sel" style="padding: 8px 0px; cursor: pointer; border-bottom: 1px solid rgb(0, 141, 255); color: #fff;" onclick="Updatettendance(' + i + ',1)">Present</li>';
						
                        varAttHTML += ' <li class="clandr_sel" style="padding: 8px 0px; cursor: pointer; border-bottom: 1px solid rgb(0, 141, 255); color: #fff;" onclick="Updatettendance(' + i + ',0)">Absent</li>';
                    } else {
                        varAttHTML += '<li class="clandr_sel" style="background-color: #c52f2f !important;padding: 8px 0px; cursor: pointer; border-bottom:1px solid rgb(204, 78, 78); color: #fff;" >Can not be Updated</li>';
                    }
                    varAttHTML += '</ul></div></li></ul>';
                    if (StudentAttendance[j].Status == "P")
                        varAttHTML += '<div class="outTime" title="Out Time">' + StudentAttendance[j].TimeOut.replace("AM", "<br>AM").replace("PM", "<br>PM") + ' </div></td>';
                } else {
                    varAttHTML += '<td class="vtt-table-r1"><img src="../../public/images/disable.png"></td>';
                }
            }
            $("#trDate").html(varDateHTML);
            $("#trAtt").html(varAttHTML);



        },
        failure: function (response) {
            alert("Some Error occurred. Pease try Again!");
        }
    });
}

function Updatettendance(day, i) {
debugger;
    var varDate = $("#BodyContent_Date").val();
    var arrDate = varDate.split('/');
    var status = (i == 1 ? "P" : "A");
    $.ajax({
        type: "POST",
        url: SITE_ROOT_URL+"/attendance/update_attendance_status",
        data: JSON.stringify({ status: status, Date: (parseInt(arrDate[2]) + "/" + parseInt(arrDate[1]) + "/" + day), StudentID: $("#BodyContent_StudentID").val() }),
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        beforeSend: function () {
            Showloader(1);
        },
        complete: function () {
            Showloader(0);
            GetStudentMonthAttendance();
        },
        failure: function (msg) {
            alert(msg);
        },
        success: function (result) {
            GetStudentMonthAttendance();
            
        }
    });
}
function Showloader(IsShow) {
    if (IsShow == 1) {
        $("#loader-wrapper").show();
        $("#loader").show();
    } else {
        $("#loader-wrapper").delay(150).fadeOut("slow");
        $("#loader").hide();
    }
}

function showattendancemsg(text) {
    alert(text);
    
}



function GetStudentMonthAttendance_ByBatch(ddlBatch)
{
    debugger;
    var selectedValue = ddlBatch.value;
    if (selectedValue == -1)
    {
        GetStudentMonthAttendance();
    }
    else
    {
        var dayNames = new Array('SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT');
        var varDate = $("#BodyContent_Date").val();
        var varTodayDate = $("#BodyContent_TodayDate").val();
        var arrDate = varDate.split('/');
        var varDateHTML = "";
        var varAttHTML = "";
        var lastDate = new Date(parseInt(arrDate[2]), parseInt(arrDate[1]), 0);
        $("#trDate").html('');
        $("#trAtt").html('');
        $.ajax({
            type: "POST",
            url: "studentAttendance.aspx/GetStudentMonthAttendanceByBatch",
            data: JSON.stringify({ StudentID: $("#BodyContent_StudentID").val(), Date: (parseInt(arrDate[2]) + "/" + parseInt(arrDate[1]) + "/01"), BatchId: selectedValue }),
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            beforeSend: function () {
                Showloader(1);
            },
            complete: function () {
                Showloader(0);
            },
            success: function (response) {
                var StudentAttendance = jQuery.parseJSON(response.d);
                var arrTodayDate = varTodayDate.split('/');

                for (i = 1; i <= lastDate.getDate() ; i++) {
                    var varNewDate = new Date(parseInt(arrDate[2]), parseInt(arrDate[1]) - 1, i);
                    varDateHTML += '<td  id="date_' + i + '-' + (parseInt(arrDate[1]) - 1) + '-' + +parseInt(arrDate[2]) + '"  class="' + (parseInt(arrDate[0]) == i && parseInt(arrTodayDate[1]) == parseInt(arrDate[1]) && parseInt(arrTodayDate[2]) == parseInt(arrDate[2]) ? "vtt-table-r1-selected" : "vtt-table-r1") + '" onclick="selectedMonth(1,12,2016)">' + dayNames[varNewDate.getDay()] + '<br>' + i + '</td>';

                    var j = i - 1;
                    if (StudentAttendance[j] != null) {
                        var date = new Date(parseInt(StudentAttendance[j].AttendanceDate.substr(6)));

                        varAttHTML += ' <td  class="' + (parseInt(arrDate[0]) == i && parseInt(arrTodayDate[1]) == parseInt(arrDate[1]) && parseInt(arrTodayDate[2]) == parseInt(arrDate[2]) ? "vtt-table-r1-selected" : "vtt-table-r1") + '" >';
                        if (StudentAttendance[j].Status.trim() == "P")
                            varAttHTML += '<div class="inTime" title="In Time"> ' + (StudentAttendance[j].TimeIn.replace("AM", "<br>AM").replace("PM", "<br>PM")) + ' </div> ';
                        varAttHTML += '<ul class="div_na" style="margin-right: 7px;"><li class="dropdown" style="background: transparent;"><a href="javascript:;" data-toggle="dropdown">';
                        varAttHTML += '<div  id="date_' + i + '-' + (parseInt(arrDate[1]) - 1) + '-' + parseInt(arrDate[2]) + '-' + StudentAttendance[j].AttendanceId + '" class=" back-' + (StudentAttendance[j].Status.trim() == "A" ? "StatusA" : StudentAttendance[j].Status.trim() == "P" ? "StatusP" : StudentAttendance[j].Status.trim() == "L" ? "StatusL" : "StatusNA") + '">' + StudentAttendance[j].Status + '</div></a>';
                        varAttHTML += '<div class="dropdown-menu pull-right" style="top: 27px; left: 0px;" id="maindiv0">';
                        varAttHTML += ' <div class="div_auro" style="text-align: left; left: -10px; text-indent: 8px; top: -17px;"><i class="fa fa-caret-up"></i></div><ul>';

                        if (!StudentAttendance[j].MarkBy && $("#BodyContent_IsCanceled").val() == 'false') {
                            varAttHTML += ' <li class="clandr_sel" style="padding: 8px 0px; cursor: pointer; border-bottom: 1px solid rgb(0, 141, 255); color: #fff;" onclick="Updatettendance(' + i + ',1)">Present</li>';
                            varAttHTML += ' <li class="clandr_sel" style="padding: 8px 0px; cursor: pointer; border-bottom: 1px solid rgb(0, 141, 255); color: #fff;" onclick="Updatettendance(' + i + ',0)">Absent</li>';
                        } else {
                            varAttHTML += '<li class="clandr_sel" style="background-color: #c52f2f !important;padding: 8px 0px; cursor: pointer; border-bottom:1px solid rgb(204, 78, 78); color: #fff;" >Can not be Updated</li>';
                        }
                        varAttHTML += '</ul></div></li></ul>';
                        if (StudentAttendance[j].Status.trim() == "P")
                            varAttHTML += '<div class="outTime" title="Out Time">' + StudentAttendance[j].TimeOut.replace("AM", "<br>AM").replace("PM", "<br>PM") + ' </div></td>';
                    } else {
                        varAttHTML += '<td class="vtt-table-r1"><img src="../images/Icons/disable.png"></td>';
                    }
                }
                $("#trDate").html(varDateHTML);
                $("#trAtt").html(varAttHTML);



            },
            failure: function (response) {
                alert("Some Error occurred. Pease try Again!");
            }
        });

}

}