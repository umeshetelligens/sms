schoolApp.controller('ParentDashboardController',['$scope', '$window','$http','UserFeesService','UserAttandenceService',function($scope,$window ,$http,UserFeesService, UserAttandenceService){
		  $scope.objChilds={};	 
		  

		    $scope.setChilds = function(objchilds) {
		    	var arrChilds=$window.arrChilds;
		    	var validChilds=[];
		    	for(var j=0; j<arrChilds.length; j++){

		    		if(arrChilds[j].isLink=='1')
		    			validChilds.push(arrChilds[j]);
		    	}
		    	$scope.objChilds=validChilds;

		    	for(var i=0; i<$scope.objChilds.length; i++){
		    		$scope.getFeeStats($scope.objChilds[i].id);
		    		$scope.getStudentAttendanceStats($scope.objChilds[i].id);
		    		//$scope.getFeeStats(18);
		    	}
		    };

		    $scope.getStudentAttendanceStats=function(studentId){
		    	var attendanceJsonObject = UserAttandenceService.getUserAttendanceStats(studentId);

		    	attendanceJsonObject.then(function(data) {
        			var jsonResponse	=	data;
        			var totalAttendance=0;var totalPresent=0;var totalApsent=0;
        			for(var i=0; i<jsonResponse.length; i++){
        				if(jsonResponse[i].status=="1"){
        					totalPresent++;
        				}else{
        					totalApsent++;
        				}
        				totalAttendance++;
        			}		

        			if(totalAttendance>0){
        				//totalPresent=parseInt((totalPresent/totalAttendance)*100);
        				totalApsent=parseInt((totalApsent/totalAttendance)*100);
        				totalPresent=100-totalApsent;
        			}	
        			var seriesData=[];

        			var serDetail={};serDetail.name='Present';serDetail.y=totalPresent;
        			seriesData.push(serDetail);
        			serDetail={};serDetail.name='Absent';serDetail.y=totalApsent;
        			seriesData.push(serDetail);
        			studentAttendanceStats('childAttendance_'+studentId, seriesData);

        		});  
		    }
		   

		   $scope.getFeeStats=function(studentId){
		    	var feeJsonObject = UserFeesService.getUserFeeStats(studentId);

		    	feeJsonObject.then(function(data) {
        			var feeJsonResponse	=	data;
        			var objFees=[]; var paidFees=[];var discountFees=[];var actualFees=[];var fineFees=[];
        			var objFeeNames=[]; var objSeries=[];
        			for(var i=0; i<feeJsonResponse.length; i++){
        				
        				if(feeJsonResponse[i].studentFeeMapId){
        					actualFees.push(parseFloat(feeJsonResponse[i].feeAmount));
        					paidFees.push(parseFloat(feeJsonResponse[i].paidAmount));
        					discountFees.push(parseFloat(feeJsonResponse[i].discountAmount));
        					fineFees.push(parseFloat(feeJsonResponse[i].feeFineAmount));
        				}else{
        					actualFees.push(parseFloat(feeJsonResponse[i].actualFees));
        					paidFees.push(0.0);
        					discountFees.push(0.0);
        					fineFees.push(0.0);
        				}

        				objFeeNames.push(feeJsonResponse[i].feeHead);
        			}   

        			var seriesDetails={};
        			seriesDetails.name='Paid';seriesDetails.data=paidFees;
        			objSeries.push(seriesDetails);

        			seriesDetails={};seriesDetails.name='Discount';seriesDetails.data=discountFees;
        			objSeries.push(seriesDetails);

        			seriesDetails={};seriesDetails.name='Fine';seriesDetails.data=fineFees;
        			objSeries.push(seriesDetails);

        			seriesDetails={};seriesDetails.name='Fees';seriesDetails.data=actualFees;
        			objSeries.push(seriesDetails);
        			

        			studentFeeStats('childFees_'+studentId, objFeeNames, objSeries);
        						

        		});  
		    }

		  
        	     
}]);

schoolApp.controller('FeeDailyCollectionReportController',['$scope', '$window','$http','FeeDailyCollectionReportService',function($scope,$window ,$http,FeeDailyCollectionReportService){
        $scope.dateFeesDetails=[];
        $scope.studentFeesDetails=[];
        $scope.getFeeDayBookFeeHeadDetail=function(acedemicYearId, dayBookStrDateTime, objIndex){
                if($scope.dateFeesDetails[objIndex] && $scope.dateFeesDetails[objIndex].length>0){
                        $("#feeHead"+dayBookStrDateTime).toggle();
                }else{
                        $("#feeHeadLoderImg"+dayBookStrDateTime).show();  
                        var feeJsonObject = FeeDailyCollectionReportService.getFeeDayBookFeeHeadDetail(acedemicYearId, dayBookStrDateTime);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.objectIndex=i;
                                        objFeeHead.sNo=i+1;
                                        objFeeHead.parentRowIndex=objIndex;
                                        objFeeHead.dayBookStrDateTime=dayBookStrDateTime;
                                        objFeeHead.acedemicYearId=acedemicYearId;
                                        objFeeHead.name=feeJsonResponse[i].feeHead;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.feeHeadId=feeJsonResponse[i].feeHeadId;
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                $scope.dateFeesDetails[objIndex]=allfeeHeadDetails;
                                $("#feeHead"+dayBookStrDateTime).show();                                
                                                                
                                $("#feeHeadLoderImg"+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

        $scope.getFeeDayBookFeeHeadStudentDetail=function(acedemicYearId , feeHeadId , dayBookStrDateTime, parentRowIndex, objIndex){
               
                if($scope.studentFeesDetails[parentRowIndex] && $scope.studentFeesDetails[parentRowIndex][objIndex] && $scope.studentFeesDetails[parentRowIndex][objIndex].length>0){
                        $("#studentDetails"+feeHeadId+dayBookStrDateTime).toggle();
                }else{
                        $("#studentDetailsImg"+feeHeadId+dayBookStrDateTime).show();  
                        var dayBookStrDateTimeArg=dayBookStrDateTime+"/"+feeHeadId;
                        var feeJsonObject = FeeDailyCollectionReportService.getFeeDayBookFeeHeadDetail(acedemicYearId, dayBookStrDateTimeArg);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.sNo=i+1;                                        
                                        objFeeHead.studentSrId=feeJsonResponse[i].srId;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.studentName=feeJsonResponse[i].firstName;
                                        if(feeJsonResponse[i].middleName!=''){
                                                objFeeHead.studentName +=' '+feeJsonResponse[i].middleName;   
                                        }
                                        if(feeJsonResponse[i].lastName!=''){
                                                objFeeHead.studentName +=' '+feeJsonResponse[i].lastName;   
                                        }
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                if($scope.studentFeesDetails[parentRowIndex])
                                        $scope.studentFeesDetails[parentRowIndex][objIndex]=allfeeHeadDetails;
                                else{
                                        $scope.studentFeesDetails[parentRowIndex]=[];
                                        $scope.studentFeesDetails[parentRowIndex][objIndex]=allfeeHeadDetails;
                                }
                                $("#studentDetails"+feeHeadId+dayBookStrDateTime).show();                                
                                                                
                                $("#studentDetailsImg"+feeHeadId+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

}]);



schoolApp.controller('TransportFeeDailyCollectionReportController',['$scope', '$window','$http','TransportFeeDailyCollectionReportService',function($scope,$window ,$http,TransportFeeDailyCollectionReportService){
        $scope.dateFeesVehiclesDetails=[];
        $scope.dateFeesVehicleRouteDetails=[];
        $scope.dateFeesVehicleRoutePickPointDetails=[];
        $scope.dateFeesVehicleRoutePickPointIntervalDetails=[];
        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails=[];
        $scope.getVehicleFeeDetail=function(acedemicYearId, dayBookStrDateTime, objIndex){
                if($scope.dateFeesVehiclesDetails[objIndex] && $scope.dateFeesVehiclesDetails[objIndex].length>0){
                        $("#vehicle"+dayBookStrDateTime).toggle();
                }else{
                        $("#vehicleLoderImg"+dayBookStrDateTime).show();  
                        var feeJsonObject = TransportFeeDailyCollectionReportService.getTransportVehicleRoutePPFeeDetail(acedemicYearId, dayBookStrDateTime);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.objectIndex=i;
                                        objFeeHead.sNo=i+1;
                                        objFeeHead.parentRowIndex=objIndex;
                                        objFeeHead.dayBookStrDateTime=dayBookStrDateTime;
                                        objFeeHead.acedemicYearId=acedemicYearId;
                                        objFeeHead.name=feeJsonResponse[i].vehicleName;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.vehicleId=feeJsonResponse[i].vehicleId;
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                $scope.dateFeesVehiclesDetails[objIndex]=allfeeHeadDetails;
                                $("#vehicle"+dayBookStrDateTime).show();                                
                                                                
                                $("#vehicleLoderImg"+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

        $scope.getVehiclesRouteFeeDetails=function(acedemicYearId, vehcileId, dayBookStrDateTime, parentRowIndex, objIndex){
                
                if($scope.dateFeesVehicleRouteDetails[parentRowIndex] && $scope.dateFeesVehicleRouteDetails[parentRowIndex][objIndex] && $scope.dateFeesVehicleRouteDetails[parentRowIndex][objIndex].length>0){
                        $("#vehicleRouteDetails"+vehcileId+dayBookStrDateTime).toggle();
                }else{
                        $("#vehicleRouteDetailsImg"+vehcileId+dayBookStrDateTime).show();  
                        var dayBookStrDateTimeArg=dayBookStrDateTime+"/"+vehcileId;
                        var feeJsonObject = TransportFeeDailyCollectionReportService.getTransportVehicleRoutePPFeeDetail(acedemicYearId, dayBookStrDateTimeArg);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.sNo=i+1;   
                                        objFeeHead.objectIndex=i;
                                        objFeeHead.routeId=feeJsonResponse[i].routeId;                                     
                                        objFeeHead.name=feeJsonResponse[i].routeName;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                       
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                if($scope.dateFeesVehicleRouteDetails[parentRowIndex])
                                        $scope.studentFeesDetails[parentRowIndex][objIndex]=allfeeHeadDetails;
                                else{
                                        $scope.dateFeesVehicleRouteDetails[parentRowIndex]=[];
                                        $scope.dateFeesVehicleRouteDetails[parentRowIndex][objIndex]=allfeeHeadDetails;
                                }
                                $("#vehicleRouteDetails"+vehcileId+dayBookStrDateTime).show();                                
                                                                
                                $("#vehicleRouteDetailsImg"+vehcileId+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

        $scope.getVehiclesRoutePickPointFeeDetails=function(acedemicYearId, vehcileId, routeId, dayBookStrDateTime, parentRowIndex, vehicleParentRowIndex, objIndex){
                
                if($scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex] && $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex] && $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex][objIndex] && $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex][objIndex].length>0){
                        $("#vehicleRoutePickUpPointDetails"+vehcileId+routeId+dayBookStrDateTime).toggle();
                }else{
                        $("#vehicleRoutePickUpPointDetailsImg"+vehcileId+routeId+dayBookStrDateTime).show();  
                        var dayBookStrDateTimeArg=dayBookStrDateTime+"/"+vehcileId+"/"+routeId;
                        var feeJsonObject = TransportFeeDailyCollectionReportService.getTransportVehicleRoutePPFeeDetail(acedemicYearId, dayBookStrDateTimeArg);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.sNo=i+1;   
                                        objFeeHead.pickUpPointId=feeJsonResponse[i].pickUpPointId;                                     
                                        objFeeHead.name=feeJsonResponse[i].pickUpPointName;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.objectIndex=i;
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                if($scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex]){
                                        if($scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex]){
                                                $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex][objIndex]=allfeeHeadDetails;
                                        }else{
                                                $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex]=[]; 
                                                $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex][objIndex]=allfeeHeadDetails;
                                        }
                                        
                                }else{
                                        $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointDetails[parentRowIndex][vehicleParentRowIndex][objIndex]=allfeeHeadDetails;
                                }
                                $("#vehicleRoutePickUpPointDetails"+vehcileId+routeId+dayBookStrDateTime).show();                                
                                                                
                                $("#vehicleRoutePickUpPointDetailsImg"+vehcileId+routeId+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

        $scope.getVehiclesRoutePPIntervalFeeDetails=function(acedemicYearId, vehcileId, routeId, pickUpPointId ,dayBookStrDateTime, parentRowIndex, vehicleParentRowIndex, vehicleRouteParentIndex, objIndex){
                
                if($scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex] && $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex] && $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]  && $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][objIndex]  && $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][objIndex].length>0){
                        $("#vehicleRoutePPIntervalDetails"+vehcileId+routeId+pickUpPointId+dayBookStrDateTime).toggle();
                }else{
                        $("#vehicleRoutePPIntervalDetailsImg"+vehcileId+routeId+pickUpPointId+dayBookStrDateTime).show();  
                        var dayBookStrDateTimeArg=dayBookStrDateTime+"/"+vehcileId+"/"+routeId+"/"+pickUpPointId;
                        var feeJsonObject = TransportFeeDailyCollectionReportService.getTransportVehicleRoutePPFeeDetail(acedemicYearId, dayBookStrDateTimeArg);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.sNo=i+1;   
                                        objFeeHead.pickUpPointIntervalId=feeJsonResponse[i].pickUpPointIntervalId;                                     
                                        objFeeHead.name=feeJsonResponse[i].headName;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.objectIndex=i;
                                       
                                        allfeeHeadDetails.push(objFeeHead);
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                if($scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex]){
                                        if($scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex]){
                                                if($scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]){
                                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][objIndex]=allfeeHeadDetails;   
                                                }else{
                                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]=[];
                                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][objIndex]=allfeeHeadDetails;  
                                                }
                                                
                                        }else{
                                                $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex]=[]; 
                                                $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][objIndex]=allfeeHeadDetails;
                                        }
                                        
                                }else{
                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][objIndex]=allfeeHeadDetails;
                                }
                                $("#vehicleRoutePPIntervalDetails"+vehcileId+routeId+pickUpPointId+dayBookStrDateTime).show();                                
                                                                
                                $("#vehicleRoutePPIntervalDetailsImg"+vehcileId+routeId+pickUpPointId+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

        $scope.getVehiclesRoutePPIntervalStudentFeeDetails=function(acedemicYearId, vehcileId, routeId, pickUpPointId, pickUpPointIntervalId ,dayBookStrDateTime, parentRowIndex, vehicleParentRowIndex, vehicleRouteParentIndex, vehicleRouteParentPickUpPointIndex,objIndex){
                
                if($scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex] && 
                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex] && 
                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex] && 
                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]  && 
                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]  
                        && $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex].length>0){
                        $("#vehicleRoutePPIStudentDetails"+vehcileId+routeId+pickUpPointId+pickUpPointIntervalId+dayBookStrDateTime).toggle();
                }else{
                        $("#vehicleRoutePPIStudentDetailsImg"+vehcileId+routeId+pickUpPointId+pickUpPointIntervalId+dayBookStrDateTime).show();  
                        var dayBookStrDateTimeArg=dayBookStrDateTime+"/"+vehcileId+"/"+routeId+"/"+pickUpPointId+"/"+pickUpPointIntervalId;
                        var feeJsonObject = TransportFeeDailyCollectionReportService.getTransportVehicleRoutePPFeeDetail(acedemicYearId, dayBookStrDateTimeArg);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.sNo=i+1;                                        
                                        objFeeHead.studentSrId=feeJsonResponse[i].srId;
                                        objFeeHead.amount=feeJsonResponse[i].receiveAmount;
                                        objFeeHead.studentName=feeJsonResponse[i].firstName;
                                        if(feeJsonResponse[i].middleName!=''){
                                                objFeeHead.studentName +=' '+feeJsonResponse[i].middleName;   
                                        }
                                        if(feeJsonResponse[i].lastName!=''){
                                                objFeeHead.studentName +=' '+feeJsonResponse[i].lastName;   
                                        }
                                        allfeeHeadDetails.push(objFeeHead);
                                }
                                if($scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex]){
                                        if($scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex]){
                                                if($scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]){
                                                        if($scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]){
                                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]=allfeeHeadDetails; 
                                                        }else{
                                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]=[];
                                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]=allfeeHeadDetails; 
                                                        }
                                                          
                                                }else{
                                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]=[];
                                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]=[];
                                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]=allfeeHeadDetails;  
                                                }
                                                
                                        }else{
                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex]=[]; 
                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]=[];
                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]=[];
                                        
                                                $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]=allfeeHeadDetails;
                                        }
                                        
                                }else{
                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex]=[];
                                        $scope.dateFeesVehicleRoutePickPointIntervalStudentDetails[parentRowIndex][vehicleParentRowIndex][vehicleRouteParentIndex][vehicleRouteParentPickUpPointIndex][objIndex]=allfeeHeadDetails;
                                }
                                $("#vehicleRoutePPIStudentDetails"+vehcileId+routeId+pickUpPointId+pickUpPointIntervalId+dayBookStrDateTime).show();                                
                                                                
                                $("#vehicleRoutePPIStudentDetailsImg"+vehcileId+routeId+pickUpPointId+pickUpPointIntervalId+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

}]);


schoolApp.controller('AccountDayBookController',['$scope', '$window','$http','AccountDayBook',function($scope,$window ,$http,AccountDayBook){
        $scope.printDateDetails=[];

        $scope.dateFeesDetails=[];
        $scope.cancelDateFeesDetails=[];
        $scope.arrFeeHeads=JSON.stringify(arrFeeHeads);
        $scope.arrPickUpPoint=JSON.stringify(arrPickUpPoint);
        $scope.arrVehicle=JSON.stringify(arrVehicle);
        $scope.arrRoute=JSON.stringify(arrRoute);
        $scope.arrPickUpPointInterval=JSON.stringify(arrPickUpPointInterval);
        $scope.arrClasseSections=JSON.stringify(arrClasseSections);
        $scope.arrClasses=JSON.stringify(arrClasses);
        $scope.totalCancelDebit=[];
        $scope.totalCancelCredit=[];
        $scope.expensesDateDetails=[];
        $scope.totalExpensesDebit=[];
        $scope.totalExpensesCredit=[];
        $scope.getFeeHeadName=function(objId){
                var objName='';
              if(arrFeeHeads.length>0){
                for(var j=0; j<arrFeeHeads.length; j++){
                        if((arrFeeHeads[j]['id']+'')==objId){
                                objName=arrFeeHeads[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getVehicleName=function(objId){
                var objName='';
              if(arrVehicle.length>0){
                for(var j=0; j<arrVehicle.length; j++){
                        if((arrVehicle[j]['id']+'')==objId){
                                objName=arrVehicle[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getRouteName=function(objId){
                var objName='';
              if(arrRoute.length>0){
                for(var j=0; j<arrRoute.length; j++){
                        if((arrRoute[j]['id']+'')==objId){
                                objName=arrRoute[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getPickUpPointIntervalName=function(objId){
                var objName='';
              if(arrPickUpPointInterval.length>0){
                for(var j=0; j<arrPickUpPointInterval.length; j++){
                        if((arrPickUpPointInterval[j]['id']+'')==objId){
                                objName=arrPickUpPointInterval[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getPickUpPointName=function(objId){
                var objName='';
              if(arrPickUpPoint.length>0){
                for(var j=0; j<arrPickUpPoint.length; j++){
                        if((arrPickUpPoint[j]['id']+'')==objId){
                                objName=arrPickUpPoint[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getClassName=function(objId){
                var objName='';
              if(arrClasses.length>0){
                for(var j=0; j<arrClasses.length; j++){
                        if((arrClasses[j]['id']+'')==objId){
                                objName=arrClasses[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.getClassSectionName=function(objId){
                var objName='';
              if(arrClasseSections.length>0){
                for(var j=0; j<arrClasseSections.length; j++){
                        if((arrClasseSections[j]['id']+'')==objId){
                                objName=arrClasseSections[j]['name'];
                                break;
                        }
                }
              }  
              return objName;
        }

        $scope.callAllGetAccountDayBookByDate=function(){
                
                if(arrAccountDateData.length>0){
                        for(var i=0; i<arrAccountDateData.length; i++){
                                $scope.getAccountDayBookByDate(arrAccountDateData[i].voucherDateTimeStamp ,i);
                        }
                        //$scope.printDateDetails=arrAccountDateData;
                }
        }
        $scope.getAccountDayBookByDate=function(dayBookStrDateTime, objIndex){
                //alert(dayBookStrDateTime);
                if($scope.dateFeesDetails[objIndex] && $scope.dateFeesDetails[objIndex].length>0){
                        $("#feeHead"+dayBookStrDateTime).toggle();
                }else{
                        if($("#feeHeadLoderImg"+dayBookStrDateTime))
                                $("#feeHeadLoderImg"+dayBookStrDateTime).show();  

                        var feeJsonObject = AccountDayBook.getAccountDayBookByDate(dayBookStrDateTime);
                        feeJsonObject.then(function(data) {
                                var feeJsonResponse     =       data;
                                var allfeeHeadDetails=[];
                                var cancelFeeReceipt=[];
                                var expensesDateDetails=[];
                                var cancelDebit=0;
                                var cancelCredit=0;
                                var prevDebit=0;var prevCredit=0;
                                for(var i=0; i<feeJsonResponse.length; i++){
                                        var objFeeHead={};
                                        objFeeHead.objectIndex=i;
                                        objFeeHead.sNo=i+1;

                                        objFeeHead.accountName=feeJsonResponse[i].accountName;
                                        objFeeHead.hasNarration=0;
                                        if(feeJsonResponse[i].transactionMemo!=''){
                                                objFeeHead.hasNarration=1;
                                        }
                                        objFeeHead.narration=feeJsonResponse[i].transactionMemo;
                                        objFeeHead.hasFromTo=0;
                                        objFeeHead.hasFeeHead=0;
                                        objFeeHead.fromToDetail='';
                                        objFeeHead.feeHeadDetail='';
                                        if(feeJsonResponse[i].feeHeadId!=''){
                                                objFeeHead.hasFeeHead=1; 
                                                objFeeHead.feeHeadDetail=$scope.getFeeHeadName(feeJsonResponse[i].feeHeadId+''); 
                                        }else if(feeJsonResponse[i].pickUpPointId!=''){
                                                objFeeHead.hasFeeHead=1; 
                                                objFeeHead.feeHeadDetail=$scope.getVehicleName(feeJsonResponse[i].vehicleId+'');
                                                objFeeHead.feeHeadDetail +=' - '+$scope.getRouteName(feeJsonResponse[i].routeId+''); 
                                                objFeeHead.feeHeadDetail +=' - '+$scope.getPickUpPointName(feeJsonResponse[i].pickUpPointId+''); 
                                                objFeeHead.feeHeadDetail +=' - '+$scope.getPickUpPointIntervalName(feeJsonResponse[i].pickUpPointIntervalId+''); 
                                        }

                                        if(feeJsonResponse[i].staffId!='' && feeJsonResponse[i].staffId!='0'){
                                                objFeeHead.hasFromTo=1;  
                                                objFeeHead.fromToDetail +=' '+feeJsonResponse[i].staffFirstName; 
                                                if(feeJsonResponse[i].staffMiddleName!=''){
                                                        objFeeHead.fromToDetail +=' '+feeJsonResponse[i].staffMiddleName;   
                                                }
                                                if(feeJsonResponse[i].staffLastName!=''){
                                                        objFeeHead.fromToDetail +=' '+feeJsonResponse[i].staffLastName;   
                                                }
                                                objFeeHead.fromToDetail +=' ('+feeJsonResponse[i].username+') ';
                                                

                                        }else if(feeJsonResponse[i].studentId!='' && feeJsonResponse[i].studentId!='0'){
                                                objFeeHead.hasFromTo=1;  
                                                objFeeHead.fromToDetail=feeJsonResponse[i].firstName;
                                                if(feeJsonResponse[i].middleName!=''){
                                                        objFeeHead.fromToDetail +=' '+feeJsonResponse[i].middleName;   
                                                }
                                                if(feeJsonResponse[i].lastName!=''){
                                                        objFeeHead.fromToDetail +=' '+feeJsonResponse[i].lastName;   
                                                }
                                                objFeeHead.fromToDetail +=' (S.R.Id: '+feeJsonResponse[i].srId;
                                                objFeeHead.fromToDetail +=' | '+$scope.getClassName(feeJsonResponse[i].classId)+'-'+$scope.getClassSectionName(feeJsonResponse[i].sectionId);
                                                objFeeHead.fromToDetail +=')';
                                        }

                                        if(feeJsonResponse[i].voucherNo!=''){
                                            objFeeHead.receiptVoucherNo=feeJsonResponse[i].voucherNo;   
                                        }else{
                                             objFeeHead.receiptVoucherNo=feeJsonResponse[i].feeReceiptNo;   
                                        }

                                        objFeeHead.debitAmount=feeJsonResponse[i].debitAmount;
                                        objFeeHead.creditAmount=feeJsonResponse[i].creditAmount;

                                        if(feeJsonResponse[i].paymentStatus=='0'){
                                                cancelDebit=cancelDebit+parseFloat(objFeeHead.debitAmount);
                                                cancelCredit=cancelCredit+parseFloat(objFeeHead.creditAmount);
                                                cancelFeeReceipt.push(objFeeHead);     
                                        }else{
                                                if(feeJsonResponse[i].flowType=='1')
                                                        expensesDateDetails.push(objFeeHead);
                                                else
                                                        allfeeHeadDetails.push(objFeeHead);
                                        }
                                        
                                        //$scope.dateFeesDetails[objIndex].push(feeJsonResponse); 
                                }
                                $scope.dateFeesDetails[objIndex]=allfeeHeadDetails;
                                $scope.cancelDateFeesDetails[objIndex]=cancelFeeReceipt;
                                $scope.expensesDateDetails[objIndex]=expensesDateDetails;
                                $scope.totalCancelDebit[objIndex]=parseFloat(cancelDebit).toFixed(2);
                                $scope.totalCancelCredit[objIndex]=parseFloat(cancelCredit).toFixed(2);
                                if($("#feeHead"+dayBookStrDateTime))
                                        $("#feeHead"+dayBookStrDateTime).show();   

                                if($("#feeHeadLoderImg"+dayBookStrDateTime))                                        
                                        $("#feeHeadLoderImg"+dayBookStrDateTime).hide();  
                        });   
                }
                 
        }

}]);

schoolApp.controller('AttendanceController',['$scope', '$window','$http','AttendanceService',function($scope,$window ,$http,AttendanceService){
        $scope.studentYearlyReport=function(){
                studentYearlyAttendanceReport('container',monthlyData,monthlyDetailData);
        }

        $scope.staffYearlyReport=function(){
                studentYearlyAttendanceReport('container',monthlyData,monthlyDetailData);
        }

        $scope.classStudentAttendancePercentage=function(){
                studentAttendanceReport('container',arrCategory,arrCategoryData);
        }

        $scope.getStudentDailyAttendanceLecture = function(selectedValue){
           var attendanceDate= $('#attendanceDate').val();
           var classSectionId= $('#classSectionId').val();
           
           if($('#lectureTimeTableId').length>0 && classSectionId!='' && attendanceDate!=''){
                var arrClassSection=classSectionId.split('-');
                var classId=arrClassSection[0];
                var sectionId=arrClassSection[1];
                var filters='?filters[classId]='+classId+'&filters[sectionId]='+sectionId+'&filters[attendanceDate]='+attendanceDate;
                
                var jsonObject = AttendanceService.getStudentDailyAttendanceLecture(filters);
                jsonObject.then(function(data) {
                        var jsonResponse     =       data;
                        //console.log(jsonResponse);
                        var timeTableHtml='';
                        timeTableHtml='<option value="">Select Lecture</option>';
                        if(jsonResponse.length>0){
                                
                                for(var i=0; i<jsonResponse.length; i++){
                                        var lectureName='';
                                        //console.log(jsonResponse[i]);
                                        if(jsonResponse[i].name!=''){
                                               lectureName +=jsonResponse[i].name; 
                                        }
                                        lectureName +='('+jsonResponse[i].startTime;
                                        lectureName +=jsonResponse[i].endTime+')';
                                        //console.log('<option value="'+jsonResponse[i].lectureTimeTableId+'">'+lectureName+'</option>');
                                        timeTableHtml=timeTableHtml+'<option value="'+jsonResponse[i].lectureTimeTableId+'">'+lectureName+'</option>';
                                }
                        }
                        //console.log(timeTableHtml);
                        $('#lectureTimeTableId').html(timeTableHtml);
                });
           }
           
        }



        /*
        Manage Daily Attendance
        */
        $scope.month;
        $scope.year;
        $scope.day;//month day
        $scope.classId;
        $scope.sectionId;
        $scope.lectureTimeTableId;

        $scope.initManageStudent = function(classId, sectionId, year, month, lectureTimeTableId){
                $scope.classId=classId;$scope.sectionId=sectionId;
                $scope.year=year;$scope.month=month;
                $scope.lectureTimeTableId=lectureTimeTableId;               
           
        }

        $scope.updateStudentMonthlyDateAttendance = function(item, monthDayDateTime, studentId){
                
                var status=item.currentTarget.getAttribute("data-status");     
                var currClass='';var newClass='';
                if(status=='-1'){
                        status='1';
                        newClass='present';
                        $(item.currentTarget).html('P');
                }else if(status=='1'){
                        currClass='present';
                        newClass='absent';
                        status='0';
                        $(item.currentTarget).html('A');
                }else{
                      status='-1';  
                      currClass='absent';
                      $(item.currentTarget).html('');
                }    
                item.currentTarget.setAttribute("data-status", status);  
                if(currClass!=''){
                        $(item.currentTarget).removeClass(currClass);
                }

                if(newClass!=''){
                      $(item.currentTarget).addClass(newClass);  
                }

                var totalPresent=$(item.currentTarget).parent().find('.present').length;
                var totalAbsent=$(item.currentTarget).parent().find('.absent').length;
                $(item.currentTarget).parent().find('.totalPresent').html(totalPresent);
                $(item.currentTarget).parent().find('.totalAbsent').html(totalAbsent);

                var jsonObject = AttendanceService.updateStudentMonthlyDateAttendance(monthDayDateTime, studentId, status, $scope.classId, $scope.sectionId,$scope.lectureTimeTableId);
                jsonObject.then(function(data) {
                        var jsonResponse     =       data;    
                                                    
                });
        }

        $scope.initManageStaff = function(year, month){
                $scope.year=year;$scope.month=month;
                 
        }

        $scope.updateStaffMonthlyDateAttendance = function(item, monthDayDateTime, staffId){
                
                var status=item.currentTarget.getAttribute("data-status");     
                var currClass='';var newClass='';
                if(status=='-1'){
                        status='1';
                        newClass='present';
                        $(item.currentTarget).html('P');
                }else if(status=='1'){
                        currClass='present';
                        newClass='absent';
                        status='0';
                        $(item.currentTarget).html('A');
                }else{
                      status='-1';  
                      currClass='absent';
                      $(item.currentTarget).html('');
                }    
                item.currentTarget.setAttribute("data-status", status);  
                if(currClass!=''){
                        $(item.currentTarget).removeClass(currClass);
                }

                if(newClass!=''){
                      $(item.currentTarget).addClass(newClass);  
                }

                var totalPresent=$(item.currentTarget).parent().find('.present').length;
                var totalAbsent=$(item.currentTarget).parent().find('.absent').length;
                $(item.currentTarget).parent().find('.totalPresent').html(totalPresent);
                $(item.currentTarget).parent().find('.totalAbsent').html(totalAbsent);

                var jsonObject = AttendanceService.updateStaffMonthlyDateAttendance(monthDayDateTime, staffId, status);
                jsonObject.then(function(data) {
                        var jsonResponse     =       data;    
                                                    
                });
        }

        $scope.todayStaffStats = function(){
                var staffStats=[];
                var pointDetail={};
                var totalStaff=0;
                if(arrStaffCount.totalActiveStaff)
                        totalStaff=parseInt(arrStaffCount.totalActiveStaff);
                

                pointDetail={};
                pointDetail.name='Present';

                if(arrStaffAttendaceStats.totalPresent)
                        pointDetail.y=parseInt(arrStaffAttendaceStats.totalPresent);
                else
                        pointDetail.y=0;
                staffStats.push(pointDetail);

                pointDetail={};
                pointDetail.name='Absent';

                if(arrStaffAttendaceStats.totalAbsent)
                        pointDetail.y=parseInt(arrStaffAttendaceStats.totalAbsent);
                else
                        pointDetail.y=0;

                staffStats.push(pointDetail);

                todayStaffStats('divTodayStaffStats',totalStaff, staffStats);

        }

        $scope.summaryStaffStats = function(){
                
                var totalStaff=0;
                var seriesStatsData=[];var pointDetail={};
                var seriesStatsDrillDownData=[];var seriesName='';
                var pointSubDetail=[];
                if(arrStaffCount.totalActiveStaff)
                        totalStaff=parseInt(arrStaffCount.totalActiveStaff);               

               
                if(arrStaffAttendaceStats.length){
                        for(i=0; i<arrStaffAttendaceStats.length; i++){
                                var arrStaffDateAttenStats=arrStaffAttendaceStats[i];
                                seriesName=arrStaffDateAttenStats['attendanceDate'];

                                pointDetail={};
                                pointDetail.name=seriesName;
                                pointDetail.drilldown=seriesName;
                                pointDetail.y=parseInt(arrStaffDateAttenStats['totalPresent'])+parseInt(arrStaffDateAttenStats['totalAbsent']);
                                pointDetail.submitDate=arrStaffDateAttenStats['submitDate'];
                                pointDetail.lastUpdate=arrStaffDateAttenStats['lastUpdate'];

                                seriesStatsData.push(pointDetail);



                                pointDetail={};
                                pointDetail.name=seriesName;pointDetail.id=seriesName;
                                pointDetail.data=[];

                                pointSubDetail=[];
                                pointSubDetail.push('Present');
                                pointSubDetail.push(parseInt(arrStaffDateAttenStats['totalPresent']));
                                pointDetail.data.push(pointSubDetail);

                                pointSubDetail=[];
                                pointSubDetail.push('Absent');
                                pointSubDetail.push(parseInt(arrStaffDateAttenStats['totalAbsent']));
                                pointDetail.data.push(pointSubDetail);

                                seriesStatsDrillDownData.push(pointDetail);

                        }

                }
                var mainDrillDown={};
                mainDrillDown.series=seriesStatsDrillDownData;
                //use one level drill down
                todayStudentStats(1,'divTodayStaffStats',seriesStatsData, mainDrillDown);

                

        }

        $scope.todayStudentStats = function(){
                var seriesStatsData=[];var pointDetail={};
                var seriesStatsDrillDownData=[];var seriesName='';
                var pointSubDetail=[];
                var mainDrillDown={};
                if(arrStudentAttendaceStats.length){
                        
                        for(i=0; i<arrStudentAttendaceStats.length; i++){
                                seriesName=arrStudentAttendaceStats[i]['className'];
                                seriesName=seriesName+'-'+arrStudentAttendaceStats[i]['classSectionName'];

                                pointDetail={};
                                pointDetail.name=seriesName;
                                pointDetail.drilldown=seriesName;
                                pointDetail.y=parseInt(arrStudentAttendaceStats[i]['totalPresent'])+parseInt(arrStudentAttendaceStats[i]['totalAbsent']);

                                seriesStatsData.push(pointDetail);

                                pointDetail={};
                                pointDetail.name=seriesName;pointDetail.id=seriesName;
                                pointDetail.data=[];

                                pointSubDetail=[];
                                pointSubDetail.push('Present');
                                pointSubDetail.push(parseInt(arrStudentAttendaceStats[i]['totalPresent']));
                                pointDetail.data.push(pointSubDetail);

                                pointSubDetail=[];
                                pointSubDetail.push('Absent');
                                pointSubDetail.push(parseInt(arrStudentAttendaceStats[i]['totalAbsent']));
                                pointDetail.data.push(pointSubDetail);

                                seriesStatsDrillDownData.push(pointDetail);

                        }
                }
               
                mainDrillDown.series=seriesStatsDrillDownData;
                todayStudentStats(2, 'divTodayStudentStats',seriesStatsData, mainDrillDown);


        }

        $scope.summaryStudentStats = function(){
                
                var totalStaff=0;
                var seriesStatsData=[];var pointDetail={};
                var seriesStatsDrillDownData=[];var seriesName='';
                var pointSubDetail={};

                var allDate=[];
                var mainDrillDown={};var subPointDetail={};
                var subSeriesStatsDrillDownData=[];var pointSubSubDetail={};
                if(arrStudentAttendaceStats.length){
                        for(i=0; i<arrStudentAttendaceStats.length; i++){
                                var arrDateAttenStats=arrStudentAttendaceStats[i];
                                seriesName=arrDateAttenStats['attendanceDate'];
                                
                                var classDateTotal=parseInt(arrDateAttenStats['totalPresent'])+parseInt(arrDateAttenStats['totalAbsent']);

                                pointDetail={};
                                pointDetail.name=seriesName;
                                pointDetail.drilldown=seriesName;
                                pointDetail.y=classDateTotal;

                                var pos = allDate.indexOf(seriesName);
                                
                                if(pos<0){
                                    allDate.push(seriesName);
                                    pos = allDate.indexOf(seriesName);

                                    seriesStatsData.push(pointDetail);

                                    pointDetail={};
                                    pointDetail.name=seriesName;pointDetail.id=seriesName;
                                    pointDetail.data=[]; 
                                }else{
                                    seriesStatsData[pos].y= parseInt(seriesStatsData[pos].y)+classDateTotal;  
                                    
                                    pointDetail=seriesStatsDrillDownData[pos];
                                }
                                //seriesName+'|'+
                                var subSeriesName=arrDateAttenStats['className'];
                                subSeriesName=subSeriesName+'-'+arrDateAttenStats['classSectionName'];


                                pointSubDetail={};
                                pointSubDetail.name=(subSeriesName);
                                pointSubDetail.y=(classDateTotal);
                                pointSubDetail.submitDate=arrDateAttenStats['submitDate'];
                                pointSubDetail.lastUpdate=arrDateAttenStats['lastUpdate'];
                                pointSubDetail.present=parseInt(arrDateAttenStats['totalPresent']);
                                pointSubDetail.absent=parseInt(arrDateAttenStats['totalAbsent']);
                                //pointSubDetail.drilldown=arrDateAttenStats['attendanceDate']+'|'+subSeriesName;
                                //pointSubDetail.id=seriesName+'|'+subSeriesName;


                                /*subPointDetail={};
                                subPointDetail.name=subSeriesName;
                                subPointDetail.id=arrDateAttenStats['attendanceDate']+'|'+subSeriesName;
                                subPointDetail.data=[]; 

                                pointSubSubDetail={};
                                pointSubSubDetail.name='Present';
                                pointSubSubDetail.y=arrDateAttenStats['totalPresent'];
                                subPointDetail.data.push(pointSubSubDetail);

                                pointSubSubDetail={};
                                pointSubSubDetail.name='Absent';
                                pointSubSubDetail.y=arrDateAttenStats['totalAbsent'];
                                subPointDetail.data.push(pointSubSubDetail);
                                subSeriesStatsDrillDownData.push(subPointDetail);*/


                                pointDetail.data.push(pointSubDetail);
                                seriesStatsDrillDownData[pos]=pointDetail;

                        }

                }

                mainDrillDown.series=seriesStatsDrillDownData;

                /*var subDrillDown={};
                subDrillDown.series=subSeriesStatsDrillDownData;
                mainDrillDown.drilldown=subDrillDown;*/

                //use one level drill down
                todayStudentStats(2,'divTodayStudentStats',seriesStatsData, mainDrillDown);

                

        }
                  
                     
}]);

schoolApp.controller('AccountController',['$scope', '$window','$http',function($scope,$window ,$http){
        $scope.journalVoucherData;

        $scope.monthlyReport=function(){
                monthlyAccountVouherGraph('container',arrMonthlyVoucherGraphData);
        }

        $scope.addJournalEntryRow=function(){                
                addJournalEntryRow();
        }

        $scope.setJournalVoucherData=function(){
            $scope.journalVoucherData=JSON.stringify(journalVoucherData);    
        }
        $scope.setAutoCompleteJournalVoucherData=function(){
                if($scope.journalVoucherData.length>0){
                        for(i=0; i<$scope.journalVoucherData.length; i++){
                                addAutoCompleteJournelAccountName('objAccountName'+i);
                        }
                }
        }

        $scope.addAutoCompletePaymentReceiptVocuher=function(){                
                 addAutoCompletePaymentReceiptStudentId('srId');
        }

        $scope.toggleAccountTypePaymentReceiptVocuher=function(which){                
                toggleAccountTypePaymentReceiptVocuher(which);
        }
        
                  
                     
}]);

schoolApp.controller('TransportController',['$scope', '$window','$http',function($scope,$window ,$http){
	
        $scope.get_pickup_point_vehicle=function(pickUpPointId){
                
                get_pickup_point_vehicle(document.getElementById("pickUpPointId"+pickUpPointId));
        }
        
                  
                     
}]);


schoolApp.controller('NotificationController',['$scope', '$window','$http',function($scope,$window ,$http){
        $scope.notification_template_mode_change=function(modeId){
                
                notification_template_mode_change(modeId);
        }

        $scope.notification_template_change=function(){
               
                notificationReceiverTypeChange();
                notificationTemplateChange();
        }
        
                  
                     
}]);


schoolApp.controller('EventController',['$scope', '$window','$http','EventService',function($scope,$window ,$http, EventService){
        $scope.initEventFileUpload=function(){                
                initEventFileUpload();
        }

        $scope.saveEventGalleryPic=function(eventGalleryId){
            var title=$("#title"+eventGalleryId).val();
            var description=$("#description"+eventGalleryId).val();
            var flow=$("#flow"+eventGalleryId).val();

            var isAlbumCover=0;
            if(document.getElementById('isAlbumCover'+eventGalleryId).checked){
                isAlbumCover=1;
            }
            if(isAlbumCover==1){
                $('.thumbnail').removeClass('albumCover');
                $('#gal_cover'+eventGalleryId).addClass('albumCover');
            }

            $('#gal_title'+eventGalleryId).html(title);
            $('#gal_des'+eventGalleryId).html(description);
           
            if(title!=''){
                var postData='eventGalleryId='+eventGalleryId+'&title='+title+'&description='+description+'&flow='+flow+'&isAlbumCover='+isAlbumCover;
                $scope.updateEventDetails($('#eventId').val(), postData);
            }
        }

        $scope.deleteEventGalleryPic=function(eventGalleryId){
            $('#gal_detail'+eventGalleryId).remove();
            
            var postData='eventGalleryId='+eventGalleryId+'&isActive=0';
            $scope.updateEventDetails($('#eventId').val(), postData);
        }
		
        $scope.updateEventDetails=function(eventId, postData){
                var jsonObject = EventService.updateEventDetails(eventId, postData);

                jsonObject.then(function(data) {
                        var jsonResponse = data;
                        if(jsonResponse.message)
                                alert(jsonResponse.message);
                });
        }     
                     
}]);

