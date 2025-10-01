schoolApp.service('UserAttandenceService',['$q', '$http', function($q, $http){
		this.getUserAttendanceStats = function(userId) { 
				var url = apiDomain+'attendance/student_stats/' + userId;
				var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

		 }; 
}]);

schoolApp.service('UserFeesService',['$q', '$http', function($q, $http){
        this.getUserFeeStats = function(userId) { 
                var url = apiDomain+'fees/stats/' + userId;
                var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

         }; 
}]);

schoolApp.service('FeeDailyCollectionReportService',['$q', '$http', function($q, $http){
        this.getFeeDayBookFeeHeadDetail = function(acedemicYearId, dayBookStrDateTime) { 
            //alert(arrFilters);
                var filterString=JSON.stringify(arrFilters);
                var url = apiDomain+'common/get_fee_day_book_head_detail/' + acedemicYearId + '/' + dayBookStrDateTime+'?filterString='+filterString;
                var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

         }; 
}]);


schoolApp.service('TransportFeeDailyCollectionReportService',['$q', '$http', function($q, $http){
        this.getTransportVehicleRoutePPFeeDetail = function(acedemicYearId, dayBookStrDateTime) { 
            //alert(arrFilters);
                var filterString=JSON.stringify(arrFilters);
                var url = apiDomain+'common/get_transport_fee_day_book_head_detail/' + acedemicYearId + '/' + dayBookStrDateTime+'?filterString='+filterString;
                var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

         }; 
}]);


schoolApp.service('AccountDayBook',['$q', '$http', function($q, $http){
        this.getAccountDayBookByDate = function(dayBookStrDateTime) { 
            //alert(arrFilters);
                var filterString=JSON.stringify(arrFilters);
                var url = apiDomain+'common/get_account_day_book_by_date/' + dayBookStrDateTime+'?filterString='+filterString;
                var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

         }; 
}]);

schoolApp.service('AttendanceService',['$q', '$http', function($q, $http){
        this.getStudentDailyAttendanceLecture = function(filters) { 
            //alert(arrFilters);
                var url = apiDomain+'common/get_student_daily_attendance_lecture/' + filters;
                var request = $q.defer();
                $http.get(url).success(function(response) {
                     request.resolve(response);
                }).error(function(error) {
                    request.reject(error);
                });
                return request.promise;

         }; 

         this.updateStudentMonthlyDateAttendance = function(monthDayDateTime, studentId, status, classId, sectionId, lectureTimeTableId) {
            //set timezone of user
            var request = $q.defer();
            //{'monthDayDateTime': monthDayDateTime, 'studentId': studentId, 'lectureTimeTableId': lectureTimeTableId}
            var url = '/attendance/manage_student_monthly_attendance?studentId='+studentId+'&monthDayDateTime='+monthDayDateTime+'&lectureTimeTableId='+lectureTimeTableId+'&status='+status+'&classId='+classId+'&sectionId='+sectionId;
            $http.get(url).success(function(response) {
                request.resolve(response);
            }).error(function(error) {
                request.reject(error);
            });
            return request.promise;
        }

        this.updateStaffMonthlyDateAttendance = function(monthDayDateTime, staffId, status) {
            //set timezone of user
            var request = $q.defer();
            //{'monthDayDateTime': monthDayDateTime, 'studentId': studentId, 'lectureTimeTableId': lectureTimeTableId}
            var url = '/attendance/manage_staff_monthly_attendance?staffId='+staffId+'&monthDayDateTime='+monthDayDateTime+'&status='+status;
            $http.get(url).success(function(response) {
                request.resolve(response);
            }).error(function(error) {
                request.reject(error);
            });
            return request.promise;
        }
}]);

schoolApp.service('EventService',['$q', '$http', function($q, $http){
        this.updateEventDetails = function(eventId, postData) {
            var url='/event/gallery/'+eventId;
            
            //set timezone of user
            var request = $q.defer();
            //{'monthDayDateTime': monthDayDateTime, 'studentId': studentId, 'lectureTimeTableId': lectureTimeTableId}
            $http({
                method: "POST",
                url: url,
                data: postData,
                headers: {'Content-Type': 'application/x-www-form-urlencoded'}
            }).success(function (response) {
                request.resolve(response);
            }).error(function(error) {
                request.reject(error);
            });

            return request.promise;
        }
}]);

