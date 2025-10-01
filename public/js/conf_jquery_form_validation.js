function check_uncheck_checkbox(isChecked) {
    if(isChecked) {
        $('.checkedClass').each(function() { 
            this.checked = true; 
        });
    } else {
        $('.checkedClass').each(function() {
            this.checked = false;
        });
    }
}
$( document ).ready( function () {
	 $("input").attr("autocomplete", "off"); 
	$( "#add_roll_frm" ).validate({
		
		rules: {
			"name": "required",
			"moduleAction[]": "required"
		},
		messages: {
			"name": "The Role Name is required.",
			"moduleAction[]": "The Module Action is required."
			
		},
	});
	
		$( "#add_class_frm" ).validate({
		
		
		rules: {
			"name": "required",
			"tcName": "required",
			"flow": "required"
		},
		messages: {
			"name": "The Class Name is required.",
			"tcName": "The TC Name is required.",
			"flow": "The Order is required."
			
		},
	});
	
	$( "#uploadfeeFrm" ).validate({
		rules: {
			"academic_year": "required",
		},
		messages: {
			"academic_year": "The Academic Year is required.",
		},
	});
	
	$( "#save_notification" ).validate({
		
		
		rules: {
			"cs_ids[]": "required",
			"templateId": "required",
		},
		messages: {
			"cs_ids[]": "Class Name is required.",
			"templateId": "Template Name is required.",
		},
	});
	
	$( "#daily_fee_collection" ).validate({
		
		
		rules: {
				"date_from":{
				required: true,
				mysqldateformate:true
			},
				"date_to":{
				required: true,
				mysqldateformate:true
			},
		},
		messages: {
			"date_from": "From Date is required.",
			"date_to": "To Date is required.",
		},
	});
	
	$( "#cheque_bounce" ).validate({
		
		
		rules: {
				"date_from":{
				required: true,
				mysqldateformate:true
			},
				"date_to":{
				required: true,
				mysqldateformate:true
			},
		},
		messages: {
			"date_from": "From Date is required.",
			"date_to": "To Date is required.",
		},
	});
	
	$( "#add_category_frm" ).validate({
		
		
		rules: {
			"promotedClassSectionId": "required",
			"promotedAcademicYearId": "required",
		},
		messages: {
			"promotedClassSectionId": "Class Name is required.",
			"promotedAcademicYearId": "Academic Name is required.",
		},
	});
	
		
	$( "#user_login_frm" ).validate({
		rules: {
			"password": "required",
			"new_password": "required|min_length[6]|max_length[25]",
			"conf_new_password": "required|min_length[6]|max_length[25]",
		},
		messages: {
			"password": "Old Password is required.",
			"new_password": "New Password is required.",
			"conf_new_password": "New Password is required.",
		},
	});

	$( "#promote_student_frm" ).validate({
		
		
		rules: {
			"name": "required",
		},
		messages: {
			"name": "Category Name is required.",
		},
	});
	
	$( "#notification_detail" ).validate({
		rules: {
			"date_from":{
				required: true,
				mysqldateformate:true
			},
		},
		messages: {
			"date_from": "From Date is required.",
		},
	});
	
	$( "#add_enquiry" ).validate({
		
		
		rules: {
			"academicYearId": "required",
			"class_id": "required",
			"mode_of_enquiry": "required",
			"student_name": "required",
			"m_number": {
			
					digits: true,
					minlength:10,
                	maxlength:10,
					required:true
				},
		},
		messages: {
			"academicYearId": "Academic Year is required.",
			"class_id": "Class is required.",
			"mode_of_enquiry": "Mode of Enquiry is required.",
			"student_name": "Student Name is required.",
			
			m_number:{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only",
				required:"Mobile Number is required"
		   },
		   
		},
	});
	
	$( "#add_bank_master_frm" ).validate({
		
		
		rules: {
			"name": "required",
		},
		messages: {
			"name": "Bank Name is required.",
		},
	});
	
	$( "#add_religion_frm" ).validate({
		
		
		rules: {
			"name": "required",
		},
		messages: {
			"name": "Religion Name is required.",
		},
	});
	
	$( "#add_house_master_frm" ).validate({
		
		
		rules: {
			"name": "required",
		},
		messages: {
			"name": "House Name is required.",
		},
	});
	
	
	$( "#edit_roll_frm" ).validate({
		
		rules: {
			"name": "required",
			"moduleAction[]": "required"
		},
		messages: {
			"name": "The Role Name is required.",
			"moduleAction[]": "The Module Action is required."
			
		},
	});
	/*********************ROLE************************/
	
	$( "#add_od_frm" ).validate({
		
		rules: {
			"name": "required",
			"roleId[]": "required"
		},
		messages: {
			"name": "The Designation Name is required.",
			"roleId[]": "The Role is required."
			
		},
	});
	
	$( "#edit_od_frm" ).validate({
		
		rules: {
			"name": "required",
			"roleId[]": "required"
		},
		messages: {
			"name": "The Designation Name is required.",
			"roleId[]": "The Role is required."
			
		},
	});
	
	/*******************designation*******************/
	
	$( "#add_ay_frm" ).validate({
		
		rules: {
			"name": "required",
			"startDate": "required",
			"endDate": "required"
		},
		messages: {
			"name": "The Academic Year is required.",
			"startDate": "The Start Date is required.",
			"endDate": "The End Date is required."
			
		},
	});
	
	
	$( "#edit_ay_frm" ).validate({
		
		rules: {
			"name": "required",
			"startDate": "required",
			"endDate": "required"
		},
		messages: {
			"name": "The Academic Year is required.",
			"startDate": "The Start Date is required.",
			"endDate": "The End Date is required."
			
		},
	});
	
	$( "#edit_mode_enq_frm" ).validate({
		
		rules: {
			"mode_name": "required"
		},
		messages: {
			"mode_name": "The Mode Name is required.",
		},
	});
	
	$( "#add_mode_enq_frm" ).validate({
		
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The Mode Name is required.",
		},
	});
	
	$( "#add_states_frm" ).validate({
		
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The State Name is required.",
		},
	});
	
	$( "#edit_states_frm" ).validate({
		
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The State Name is required.",
		},
	});
	
	$( "#add_district_frm" ).validate({
		
		rules: {
			"stateId" :"required",
			"name": "required"
		},
		messages: {
			"stateId" :"The State Name is required.",
			"name": "The District Name is required."
		},
	});
	
	$( "#edit_district_frm" ).validate({
		
		rules: {
			"stateId" :"required",
			"name": "required"
		},
		messages: {
			"stateId" :"The State Name is required.",
			"name": "The District Name is required."
		},
	});
	/**********************Acedmic Year**********************/
	
	$( "#add_class_frm" ).validate({
		
		
		rules: {
			"name": "required",
			"tcName": "required",
			"flow": "required"
		},
		messages: {
			"name": "The Class Name is required.",
			"tcName": "The TC Name is required.",
			"flow": "The Order is required."
			
		},
	});
	
	$( "#edit_class_frm" ).validate({
		

		rules: {
			"name": "required",
			"tcName": "required",
			"flow": "required"
		},
		messages: {
			"name": "The Class Name is required.",
			"tcName": "The TC Name is required.",
			"flow": "The Order is required."
			
		},
	});
	/******************** Class ***********************/
	
	$( "#add_class_section_frm" ).validate({
	
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The Class Section Name is required."
		},
	});
	
	$( "#edit_class_section_frm" ).validate({
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The Class Section Name is required."
		},
	});
	
	
	$( "#edit_rack_frm" ).validate({
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The Rack Name is required."
		},
	});

	/******************** Class Section ***********************/

	
	
	// $( "#add_subject_frm" ).validate({
		
		// rules: {
			// "name": "required"
		// },
		// messages: {
			// "name": "The Subject Name is required."
		// },
	// });
	
	$( "#edit_subject_frm" ).validate({
		
		rules: {
			"name": "required"
		},
		messages: {
			"name": "The Subject Name is required."
		},
	});


	/******************** Subject ***********************/

	$( "#add_aducation_frm" ).validate({
		rules: {
			"name": "required",
			"educationCategoryId":"required"
		},
		messages: {
			"name": "The Education is required.",
			"educationCategoryId": "The Education Category is required.",
		},
	});

	$( "#edit_aducation_frm" ).validate({
		
		rules: {
			"name": "required",
			"educationCategoryId":"required"
		},
		messages: {
			"name": "The Education is required.",
			"educationCategoryId": "The Education Category is required.",
		},
	});

	/******************** Education ***********************/
	
	
	$( "#add_adu_category_frm" ).validate({
		
		rules: {
			"name": "required",
			"flow":"required"
		},
		messages: {
			"name": "The Education Category Name is required.",
			"flow": "The Order is required."
		},
	});

	$( "#edit_adu_category_frm" ).validate({
		
		rules: {
			"name": "required",
			"flow":"required"
		},
		messages: {
			"name": "The Education Category Name is required.",
			"flow": "The Order is required.",
		},
	});
	$( "#frmEditStaff" ).validate({
		
		rules: {
			"firstName": "required",
			"staffTypeId": "required",
			
			"email": {
					email: true,
					required : true,
				},
		 	"odId[]": "required",
		 	// username: {
					// required: true
				// },
				
			joiningDate : {
					required: true,
					mysqldateformate:true
            	},
        	leavingDate : {
				mysqldateformate:true
        	},
            profilePic: {
			      extension: "jpeg|gif|png|jpg"
	    		}


		},
		messages: {
			"email": {
					email: "Please enter valid Email",
					required : "Email id is required",
				},
			"firstName": "First Name is required.",
			//"username": "Username is required.",
			"staffTypeId": "Staff type is required.",
			joiningDate: {
					required: 'Joining date is required.',
					mysqldateformate: 'Enter valid date in yyyy-mm-dd format.'
				},
			leavingDate: {
				
					mysqldateformate: 'Enter valid date in yyyy-mm-dd format.'
				},
		 	"odId[]": " Designation is required"

		},
	});


	// add staff
	$.validator.addMethod("dateFormat",
						    function(value, element) {
						        return value.match(/^dd?-dd?-dd$/);
						    },
						    "Please enter a date in the format dd-mm-yyyy.");
	$( "#frmStaff" ).validate({
		
		rules: {
			"firstName": "required",
			"staffTypeId": "required",
			email: {
				required: true,
					email: true
				},
		 	"odId[]": "required",
		 	profilePic: {
			      extension: "jpeg|gif|png|jpg"
	    		},
				joiningDate : {
					required: true,
					mysqldateformate:true
            	}	            


		},
		messages: {
			"firstName": "First Name is required.",
			 email: {
					required: 'Email is required',
					email: 'Enter valid email'
				},
				joiningDate: {
					required: 'Joining date is required.',
					mysqldateformate: 'Enter valid date in yyyy-mm-dd format.',
				},
		//	"username": "Username is required.",			
			"staffTypeId": "Staff type is required.",
			"dateFormat": "Joining date is invalid.",
		 	"odId[]": " Designation is required",
		 	 // password: {
		 	 			// required: "Password is required.",
                        // pwcheck: "The password should have at least one digit, a lowercase letter, an uppercase letter, and a password from @ # $%! ^ The symbol "
                    // },
                    profilePic: {
		 	 			extension: "Profile image should be only in jpeg|gif|png|jpg format."
                    }

		}
	});
$.validator.addMethod("pwcheck", function(value) {
   return /^[A-Za-z0-9\d=!\-@._*]*$/.test(value) // consists of only these
       && /[a-z]/.test(value) // has a lowercase letter
       && /\d/.test(value) // has a digit
});
//validate file extension custom  method.
            $.validator.addMethod("extension", function (value, element, param) {
                param = typeof param === "string" ? param.replace(/,/g, '|') : "png|jpe?g|gif";
                return this.optional(element) || value.match(new RegExp(".(" + param + ")$", "i"));
            });

$( "#frmPersonalDetails" ).validate({
		
		rules: {
			mobileNumber: {
					digits: true,
					minlength:10,
                	maxlength:10
				},
				aadharNo: {
					digits: true,
					minlength:12,
                	maxlength:12
				},
		 		permanentAddressMobileNumber: {
					digits: true,
					minlength:10,
                	maxlength:10
				},
				correspondenceAddressMobileNumber: {
					digits: true,
					minlength:10,
               		maxlength:10
				},
				permanentAddressStdCode: {
					digits: true,
				},
				permanentAddressPhoneNumber: {
					digits: true,
				},

				correspondenceAddressStdCode: {
					digits: true,
				},
				correspondenceAddressPhoneNumber: {
					digits: true,
				},

				height: {
					digits: true,
				},
				weight: {
					digits: true,
				},
				correspondenceAddressPhoneNumber: {
					digits: true,
				},
				permanentAddressCountryCode: {
					digits: true,
					maxlength:3
				},
				correspondenceAddressCountryCode: {
					digits: true,
					maxlength:3
				},
		},
		messages: {
			mobileNumber:{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only"
		   },
		   permanentAddressMobileNumber:{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only"
		   },
		   permanentAddressMobileNumber:{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should 10 in digit only"
		   },
		   aadharNo:{
				digits: "Adhar Number should be in digit only",
				minlength:"Adhar Number should be 12 digit only",
				maxlength:"Adhar Number should be 12 digit only"
		   },
		   permanentAddressCountryCode:{
				digits: "Country Code should be in digit only",
				maxlength:"Country Code should be 3 digit only"
		   },
		   correspondenceAddressCountryCode:{
				digits: "Country Code should be in digit only",
				maxlength:"Country Code should be 3 digit only"
		   },
			

		},
	});
	$( "#add_student_frm" ).validate({
		
		rules: {
			"academicYearId": "required",
			"admissionYearId": "required",
			"firstName": "required",
			"gender": "required",
			"religion_id" : "required",
			"category_id" : "required",
			"house_id" : "required",
			"classSectionId":"required",
			"srId": {
				required:true,
				digits: true
			},
			"rollNo":{
				required:true,
				digits: true
			},
			"enrollmentNo": {
				required:true,
				specialChar: true
			},
			"email": "required",
			// "username": {
				// required:true,
				// specialChar: true
			// },
			// "password": {
			      // required: true,
			      // minlength: 6,
			      // pwcheck:true

			    // },
			    profilePic: {
			      extension: "jpeg|gif|png|jpg"
	    		},
		},
		messages: {
			"academicYearId": "The academic year field is required.",
			"admissionYearId": "The admission year field is required.",
			"firstName": "The name field is required.",
			"gender": "The gender field is required.",
			"religion_id": "The Religion field is required.",
			"category_id": "The Category field is required.",
			"house_id": "The House field is required.",
			"srId": {
				required: "The srId field is required.",
				digits: "Please enter only digits.",
			},
			"rollNo":{
				required: "The roll no field is required.",
				digits: "Please enter only digits.",
			} ,
			"profilePic": "The profile pic field is required.",
			"enrollmentNo":{
				required: "The enrollmentNo field is required.",
				specialChar: "Please Fill Correct Value in Field.",
			} ,
			"email": "The email field is required.",
			// "username":{
				// required: "The username field is required.",
				// specialChar: "Please Fill Correct Value in Field.",
			// } , 
			// "password": {
				// required: "The password field is required.",
                // minlength: "Enter at least {0} characters",
                // pwcheck: "The password should have at least one digit, a lowercase letter, an uppercase letter, and a password from @ # $%! ^ The symbol "

            // },
                    profilePic: {
		 	 			extension: "Profile image should be only in jpeg|gif|png|jpg format."
                    }


		},
	});

	$( "#add_student_details_frm" ).validate({
		
		rules: {					
			
			"dateOfBirth":{
				required: true,
				mysqldateformate:true
			},
			"permanentAddress1":{
				required: true
				
			},
			"permanentAddressStateId":{
				required: true
			},
			"permanentAddressDistrictId":{
				required: true
			},"mobileNumber": {
					digits: true,
					minlength:10,
               		maxlength:10
			},
			"permanentAddressMobileNumber": {
				digits: true,
				minlength:10,
				maxlength:10
			},
			"correspondenceAddressMobileNumber": {
				digits: true,
				minlength:10,
				maxlength:10
			},
			"correspondenceAddressCountryCode": {
				digits: true,
				maxlength:3
			},
			"permanentAddressCountryCode": {
				digits: true,
				maxlength:3
			},
			"aadharNo": {
				digits: true,
				minlength:12,
				maxlength:12
			},
			"fat_aadhar": {
				digits: true,
				minlength:12,
				maxlength:12
			},
			"mot_aadhar": {
				digits: true,
				minlength:12,
				maxlength:12
			}
			
			
			
			
		},
		messages: {
			"dateOfBirth": {
				required: "DOB is required.",
				mysqldateformate: 'Enter valid date in yyyy-mm-dd format.'

			},
			"permanentAddress1": {
				required: "Permanent Address1 is required."
			},			
			"permanentAddressStateId": {
				required: "Permanent State is required.",
			},
			"permanentAddressDistrictId": {
				required: "Permanent District  is required.",
			},"mobileNumber":{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only"
		   },
		   "permanentAddressMobileNumber":{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only"
		   },
		   "correspondenceAddressMobileNumber":{
				digits: "Mobile Number should be in digit only",
				minlength:"Mobile Number should be 10 digit only",
				maxlength:"Mobile Number should be 10 digit only"
		   },
		    "correspondenceAddressCountryCode":{
				digits: "Country Code should be in digit only",
				maxlength:"Country Code should be 3 digit only"
		   },
		    "permanentAddressCountryCode":{
				digits: "Country Code should be in digit only",
				maxlength:"Country Code should be 3 digit only"
		   },
		   "aadharNo":{
				digits: "Adhar Number should be in digit only",
				minlength:"Adhar Number should be 12 digit only",
				maxlength:"Adhar Number should be 12 digit only"
		   },
		   "fat_aadhar":{
				digits: "Adhar Number should be in digit only",
				minlength:"Adhar Number should be 12 digit only",
				maxlength:"Adhar Number should be 12 digit only"
		   },
		   "mot_aadhar":{
				digits: "Adhar Number should be in digit only",
				minlength:"Adhar Number should be 12 digit only",
				maxlength:"Adhar Number should be 12 digit only"
		   },
		   
		   
		}
	});
	
	

	$.validator.addMethod("mysqldateformate",function(value, element) {
        // yyyy-mm-dd
        var re = /^\d{4}-\d{1,2}-\d{1,2}$/;
        // valid if optional and empty OR if it passes the regex test
        return (this.optional(element) && value=="") || re.test(value);
    },
    "Please enter a date in the format!"
	);   
    
	jQuery.validator.addMethod("specialChar", function(value, element) {
     return this.optional(element) || /([0-9a-zA-Z\s])$/.test(value);
    }, "Please Fill Correct Value in Field.");


	/************* Book ***************/
    $("#add_almirah_frm").validate({
	
		rules: {
			"mfn": "required",
			"almirah_id": "required",
			"rack_id": "required",
			"accession_no": "required",
			"isbn": "required",
			"edition_no": "required",
			"author_name": "required",
			"book_name": "required",
			"photo":{
			
				 extension: "jpg|jpeg|png|gif"
			}
		},
		messages: {
			"mfn": "The MFN is required.",
			"almirah_id": "Almirh Name required.",
			"rack_id": "Rack Name required.",
			"accession_no": "The Accession No is required.",
			"isbn": "The ISBN No is required.",
			"edition_no": "The Edition No is required.",
			"author_name": "The Author Name is required.",
			"book_name": "The Book Name is required.",
			"photo":{
			
				extension: " Only jpg|jpeg|png|gif format is allowed."
			}
		}
	});
	
	 $("#edit_almirah_frm").validate({
	
		rules: {
			"name": "required",
		},
		messages: {
			"name": "The name is required.",

		}
	});

	$("#edit_book_frm").validate({
	
		rules: {
			"almirah_id": "required",
			"rack_id": "required",
			"mfn": "required",
			"accession_no": "required",
			"isbn": "required",
			"edition_no": "required",
			"author_name": "required",
			"book_name": "required",
		},
		messages: {
			"almirah_id": "The Almirah is required.",
			"rack_id": "The Rack is required.",
			"mfn": "The MFN is required.",
			"accession_no": "The Accession No is required.",
			"isbn": "The ISBN No is required.",
			"edition_no": "The Edition No is required.",
			"author_name": "The Author Name is required.",
			"book_name": "The Book Name is required."
		}
	});
	

	

	////////////////// Edit student
	$( "#edit_student_frm" ).validate({
		
		rules: {
			"academicYearId": "required",
			"admissionYearId": "required",
			"firstName": "required",
			"gender": "required",
			"classSectionId":"required",
			"srId": {				
				digits: true
			},
			"rollNo":{				
				digits: true,
				required:true
			},
			"enrollmentNo": {				
				specialChar: true,
				required:true
			},
			"email":  {
				email : true,
				required:true
				},
			"username": {
				required:true,
				specialChar: true
			},
			
			    profilePic: {
			      extension: "jpeg|gif|png|jpg"
	    		},
		},
		messages: {
			"academicYearId": "The academic year field is required.",
			"admissionYearId": "The admission year field is required.",
			"firstName": "The name field is required.",
			"gender": "The gender field is required.",
			"srId": {
				required: "The srId field is required.",
				digits: "Please enter only digits.",
			},
			"rollNo":{
				required: "The roll no field is required.",
				digits: "Please enter only digits.",
			} ,
			"profilePic": "The profile pic field is required.",
			"enrollmentNo":{
				required: "The enrollmentNo field is required.",
				specialChar: "Please Fill Correct Value in Field.",
			} ,
			"email": { 
				email : "Please enter valid email." ,
				required : "The email field is required." ,
				},
			// "username":{
				// required: "The username field is required.",
				// specialChar: "Please Fill Correct Value in Field.",
			// } , 
			// "password": {
				// required: "The password field is required.",
                // minlength: "Enter at least {0} characters",
                // pwcheck: "The password should have at least one digit, a lowercase letter, an uppercase letter, and a password from @ # $%! ^ The symbol "
            // },
                    profilePic: {
		 	 			extension: "Profile image should be only in jpeg|gif|png|jpg format."
                    }


		},
	});

	/******************** Add Damage ***********************/
	
	$( "#add_damage_frm" ).validate({		
		rules: {
			"accession_no": "required",
		},
		messages: {
			"accession_no": "The Accession No is required."
		},
	});

	/******************** Add Discard ***********************/
	$( "#add_discard_frm" ).validate({		
		rules: {
			"accession_no": "required",
		},
		messages: {
			"accession_no": "The Accession No is required."
		},
	});

	/******************** Add Library Member ***********************/
	$( "#add_library_member_frm" ).validate({		
		rules: {
			"name": "required",
			"registration_id": "required",
			"type": "required",
		},
		messages: {
			"name": "The Name is required.",
			"registration_id": "The Registration Id is required.",
			"type": "The Type is required."
		},
	});

	$( "#edit_library_member_frm" ).validate({		
		rules: {
			"name": "required",
			"registration_id": "required",
			"type": "required",
		},
		messages: {
			"name": "The Name is required.",
			"registration_id": "The Registration Id is required.",
			"type": "The Type is required."
		},
	});


	/////////////
	jQuery.validator.addMethod("validDate", function(value, element) {
        return this.optional(element) || moment(value,"DD/MM/YYYY").isValid();
    }, "Please enter a valid date in the format DD/MM/YYYY");

	/******************** Add Damage ***********************/
	
	$( "#library_member_book_details_frm" ).validate({		
		rules: {
			"member_id": "required",
		},
		messages: {
			"member_id": "The Member Id is required."
		},
	});

	// add hostel
	$( "#add_hostel" ).validate({
		
		
		rules: {

			"name":{
				required:true,
				specialChar: true
			},
			"address": {
				required:true,
				specialChar: true
			},
			"hostel_type":{
				required:true,
				specialChar: true
			},
			"number_of_floors": {
				required:true,
				specialChar: true
			},
			"hostel_incharge":{
				required:true,
				specialChar: true
			},
			"hostel_incharge_mobile_no": {
				required:true,
				specialChar: true,
				minlength:10,
                maxlength:10
			},
			"out_time": "required",
			"in_time": "required",
			

		},
		messages: {
			"name":{
				required:'Hostel name is required',
				specialChar: 'Only alphanumeric is allowed'
			},
			"address": {
				required:'Address is required',
				specialChar: 'Only alphanumeric is allowed'
			},
			"hostel_type":{
				required:'Hostel type is required',
				specialChar: 'Only alphanumeric is allowed'
			},
			"number_of_floors": {
				required:'Number of floor is required',
				digits: 'Only numeric value is required'
			},
			"hostel_incharge":{
				required:'Incharge name is required',
				specialChar: 'Only alphanumeric is allowed'
			},
			"hostel_incharge_mobile_no": {
				required:'Mobile number is required',
				digits: 'Only numeric value is required',
				minlength:"Please enter at least {0} characters.",
				maxlength:"Please enter no more than {0} characters."
			},
			"out_time": "Out time is required",
			"in_time": "In time is required",
			
		},
	});
	/// floor add

	$( "#add_hostel_floor" ).validate({		
		rules: {
			"floor_number":{
				required:true,
				digits: true
			},
			"no_of_rooms_on_floor": {
				required:true,
				digits: true

			}
		},
		messages: {
			"floor_number":{
				required:'Hostel name is required',
				digits: 'Only numeric value is allowed'
			},
			"no_of_rooms_on_floor": {
				required:'Number of rooms on floor is required',
				digits: 'Only numeric value is allowed'
			}
			
		},
	});
	// hostel room add

	$( "#hostel_room_add").validate({		
		rules: {
			"hostel_id":{
				required:true
			},
			"hostel_floor_detail_id": {
				required:true

			},
			"room_name": {
				required:true,
				specialChar: true

			},
			"room_sharing_properties": {
				required:true

			},
			"air_conditioned": {
				required:true

			},
			"room_fee_per_year": {
				required:true,
				digits: true
			}
			
		},
		messages: {

			"hostel_id":"Hostel name is required",
			"hostel_floor_detail_id":"Floor number is required",
			"room_sharing_properties":"Total bed is required",
			"air_conditioned":"Room type is required",
			"room_name":{
				required:'Hostel name is required',
				specialChar: 'Only alphanumeric value is allowed'
			},
			"room_fee_per_year": {
				required:'Room fee is required',
				digits: 'Only numeric value is allowed'
			}
			
		}
	});

	// hostel room add

	$( "#add_room_allotment").validate({		
		rules: {
			"bed_no":{
				required:true
			},
			"alloted_Student_id": {
				required:true
			},
			"alloted_person_id": {
				required:true
			},
			"joining_date": {
				required:true,
				mysqldateformate:true
			},
			"leaving_date": {
				required:true,
				mysqldateformate:true
			}
			
		},
		messages: {

			"bed_no":"Hostel name is required",
			"alloted_Student_id":"Floor number is required",
			"alloted_person_id":"Please select Allottee ",		
			"leaving_date":{
				required:'Room leaving date is required',
				mysqldateformate: 'Enter valid date in yyyy-mm-dd format.',

			},
			"joining_date": {
				required:'Room Joining date is required',
				mysqldateformate: 'Enter valid date in yyyy-mm-dd format.',

			}
			
		},
	});

	// add_parent

	jQuery.validator.addMethod("validate_email", function(value, element) {

    if (/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test(value)) {
        return true;
    } else {
        return false;
    }
}, "Please enter a valid Email.");

	$( "#add_parent").validate({		
		rules: {
			"firstName":{
				required:true,
				specialChar:true
			},
			"mobileNumber": {
				required:true,
				digits:true,
				minlength:10,
                maxlength:10
			},
			"username": {
				required:true,
				specialChar:true
			},
			"profession": {
				required:true,
				specialChar:true
			},
			"password": {
				required:true,
				 minlength: 6,
			      pwcheck:true
			},
			"email": {
				 validate_email:true
			}
						
		},
		messages: {

			"firstName":{
				required:"first name is required",
				specialChar: 'Only alphanumeric value is allowed'
			},
			"mobileNumber": {
				required:"Mobile number is required",
				digits: 'Only numeric value is allowed',
				minlength:"Please enter at least {0} digits.",
				maxlength:"Please enter no more than {0} digits."
			},
			"username": {
				required:"Username is required",
				specialChar: 'Only alphanumeric value is allowed'
			},
			"profession": {
				required:"Profession is required",
				specialChar: 'Only alphanumeric value is allowed'
			},
			"password": {
				required:"Password is required",
				minlength: "Enter at least {0} characters",
                pwcheck: "The password should have at least one digit, a lowercase letter, an uppercase letter, and a password from @ # $%! ^ The symbol "
           
			}
			,
			"email": {
					email: 'Enter valid email'

			}
		},
	});

////

$( "#add_passanger").validate({		
		rules: {
			"passangerId":{
				required:true
			},
			"academicYearId": {
				required:true
			},
			"pickUpPointId": {
				required:true
			},
			"vehicleId": {
				required:true
			}			
		},
		messages: {

			"passangerId":{
				required:"S.R. ID/ Staff Id is required",
			},
			"academicYearId": {
				required:"Academic year is required",
			},
			"pickUpPointId": {
				required:"Pick-up point is required",
			},
			"vehicleId": {
				required:"Vehicle is required",
			}
		},
	});


$( "#add_route").validate({		
		rules: {
			"name":{
				required:true
			},
			"pickUpPointId[]": {
				required:true
			}			
		},
		messages: {

			"name":{
				required:"Route name is required",
			},
			"pickUpPointId": {
				required:"Pick-up point is required",
			}
		},
	});

$( "#add_vehicle").validate({		
		rules: {
			"name":{
				required:true
			},
			"registrationNo": {
				required:true
			}
			,
			"purchaseDate": {
				required:true,
				mysqldateformate:true

			}
			,
			"vehicleType": {
				required:true
			}
			,
			"capacity": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"name":{
				required:"Vehicle name is required"
			},
			"registrationNo": {
				required:"Registration no. is required"
			}
			,
			"purchaseDate": {
				required:"Purchase date is required",
			     mysqldateformate:'Enter valid date'

			}
			,
			"vehicleType": {
				required:"Vehicle Type no. is required"
			}
			,
			"capacity": {
				required:"Capacity is required",
				digits: 'Only numeric value is allowed'
			}
		},
	});

$( "#add_vehicle_route,#edit_vehicle_route").validate({		
		rules: {
			"vehicleId":{
				required:true
			},
			"routeId": {
				required:true
			}			
		},
		messages: {

			"vehicleId":{
				required:"Vehicle name is required",
			},
			"routeId": {
				required:"Route is required",
			}
		},
	});


$( "#vehicle_driver").validate({		
		rules: {
			"vehicleId":{
				required:true
			},
			"staffId": {
				required:true
			},"name": {
				required:true
			},
			"mobileNo": {
				required:true,
				digits:true,
				minlength:10,
                maxlength:10
			}			
		},
		messages: {

			"vehicleId":{
				required:"Vehicle name is required",
			},
			"staffId": {
				required:"Employee ID is required",
			},
			"name": {
				required:"Driver name is required",
			},
			"mobileNo": {
				required:"Mobile no. is required",
				digits: 'Only numeric value is allowed',
				minlength:"Please enter at least {0} digits.",
				maxlength:"Please enter no more than {0} digits."			}

		}
		
	});


$( "#add_trans_fee_head").validate({		
		rules: {
			"accountNameId":{
				required:true
			},
			"name": {
				required:true
			},
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"accountNameId":{
				required:"Account name is required",
			},
			"name": {
				required:"Fee head name is required",
			},
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});

$( "#aad_lecture_time_table").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"classSectionId": {
				required:true
			},
			"subjectId": {
				required:true,
			},
			"weekDay": {
				required:true,
			},
			"weekDay[]": {
				required:true,
			},
			"lectureIntervalId": {
				required:true
			},
			"staffId": {
				required:true
			}
				
		},
		messages: {

			"academicYearId":{
				required:"Academic Year  is required",
			},
			"classSectionId": {
				required:"Class Section is required",
			},
			"weekDay[]": {
				required:"WeekDay is required",
			},
			"weekDay": {
				required:"WeekDay is required",
			},
			"subjectId": {
				required:"Subject is required",
			},
			"lectureIntervalId": {
				required:"Lecture Interval is required",
			},
			"staffId": {
				required:"Staff name is required",
			}		
		
		}
	});



$( "#add_exam_frm").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"examIntervalId": {
				required:true
			},
			"examPartId": {
				required:true,
			},
			"examSkillsId": {
				required:true
			},
			"examAssessmentId": {
				required:true
			},
			"examType": {
				required:true
			},
			"classSectionId": {
				required:true
			},
			"subjectId": {
				required:true
			},
			"name": {
				required:true
			},
			"reportCardName": {
				required:true
			},
			"examMarks": {
				required:true,
				number:true
			},
			"reportCardMarks": {
				required:true,
				number:true
			},
			"examDate": {
				required:true,
				mysqldateformate:true

			},
			"reportCardObtainedMarksRounding": {
				required:true,
				number:true
			},
			
			"passingMarks": {
				required:true,
				number:true
			}
			,
			"flow": {
				required:true,
				number:true
			}	
		}
	});



$( "#add_exam_interval").validate({		
		rules: {
			"examIntervalName":{
				required:true
			},
			
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"examIntervalName":{
				required:"Exam Interval Name is required",
			},
			
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});
	
	
$( "#edit_exam_inter_frm").validate({		
		rules: {
			"examIntervalName":{
				required:true
			},
			
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"examIntervalName":{
				required:"Exam Interval Name is required",
			},
			
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});



$( "#add_skill_category").validate({		
		rules: {
			"name":{
				required:true
			},
			
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"name":{
				required:"Category Name is required",
			},
			
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});


$( "#add_part").validate({		
		rules: {
			"name":{
				required:true
			},
			
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"name":{
				required:"Exam Part is required",
			},
			
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});


$( "#add_skill").validate({		
		rules: {
			"name":{
				required:true
			},
			"skillCategoryId":{
				required:true
			},
			
			"flow": {
				required:true,
				digits:true
			}			
		},
		messages: {

			"name":{
				required:"Skill name is required",
			},
			"skillCategoryId":{
				required:"Skill Category is required",
			},
			
			"flow": {
				required:"Flow order is required",
				digits: 'Only numeric value is allowed',
			}
		
		}
	});

$( "#add_pick_up_point").validate({		
		rules: {
			"name":{
				required:true
			},
			"address":{
				required:true
			},
			"distance":{
				required:true,
				number:true

			},
			"perMonthCharges":{
				required:true,
				number:true
			}		
		},
		messages: {

			"name":{
				required:"Pick-up Point name is required",
			},
			"address":{
				required:"Address is required",
			},
			"distance":{
				required:"Distance is required",
				number: 'Only numeric value is allowed',

			},
			
			"perMonthCharges": {
				required:"Per Month Charges is required",
				number: 'Only numeric value is allowed',
			}
		
		}
	});

$( "#add_fee_type" ).validate({	
		rules: {
			"name": "required"			
		},
		messages: {
			"name": "Fee type name is required."
		}
	});
	$( "#addfeehead" ).validate({	
		rules: {
			"feeTypeId": "required",
			"name": "required"	

		},
		messages: {
			"feeTypeId": "Fee type is required.",
			"name": "Fee head name is required."
		}
	});

	$("#add_fee").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"class_id":{
				required:true,

			},
			"new_old":{
				required:true,
			}		
		}
	});

$( "#student_add_fee").validate({		
		rules: {
			"paymentModeId":{
				required:true
			},
			"location":{
				required:true
			},
			"classSectionId[]":{
				required:true,
			},"bankAccountId":{
				required:true
			},"bankName":{
				required:true
			},"accountHolderName":{
				required:true
			},"chequeDDNo":{
				required:true
			},
			"chequeDDDate":{
				required:true,
			},"chequeDDCashStatus":{
				required:true
			},"partialPaymentAmount":{
				required:true,
				number:true
			}		
		}
	});
$( "#upload_exam_scheme").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"examIntervalId":{
				required:true
			},
			"classSectionId":{
				required:true,

			},"examSchemeCsvFile":{
				required:true
				
			}	
		}
	});

$( "#upload_exam_marks").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"classSectionId":{
				required:true
			},
			"examIntervalId":{
				required:true,

			}	
		}
	});

$( "#add_assessment").validate({		
		rules: {
			"name":{
				required:true
			},
			"flow":{
				required:true,
				number:true
			}	
		}
	});

$( "#add_assignment").validate({		
		rules: {
			"academicYearId":{
				required:true
			},
			"name":{
				required:true
			},
			"classSectionId":{
				required:true,

			},"subjectId":{
				required:true
				
			},
			"staffId":{
				required:true
			},
			"topic":{
				required:true,

			},"submissionStartDate":{
				required:true,
				mysqldateformate:true

				
			},
			"submissionEndDate":{
				required:true,
				mysqldateformate:true

			},
			"maxMarks":{
				number:true,

			},"passingMarks":{
				number:true
				
			}	
		}
	});



$( "#add_my_leave").validate({		
		rules: {
			"staffId":{
				required:true
			},
			"leaveTypeId":{
				required:true
			},
			"leavePeriodId":{
				required:true,

			},"leaveReasonId":{
				required:true
				
			},
			"startDate":{
				required:true
			},
			"endDate":{
				required:true,

			}	
		}
	});

$( "#add_leave_type").validate({		
		rules: {
			"name":{
				required:true
			}	
		}
	});

$( "#add_holiday").validate({		
		rules: {
			"name":{
				required:true
			},"holidayStartDate":{
				required:true
			},"holidayEndDate":{
				required:true
			}	
		}
	});
$.validator.addMethod('utime', function(value, element, param) {
    return value == '' || value.match(/^([01][0-9]|2[0-3]):[0-5][0-9]$/);
}, 'Enter a valid time: hh:mm');
$( "#add_lecture_time_interval").validate({		
		rules: {
			"name":{
				required:true
			},"startTime":{
				required:true,
				utime:true
			},"endTime":{
				required:true,
				utime:true
			}	
		},
		messages: {
			"name":{
				required:'Lecture interval name is required'
			},"startTime":{
				required:'Lecture interval name is required',
			},"endTime":{
				required:'End Time is required',

			}	
		}
	});

$( "#add_class_attendance_manager").validate({		
		rules: {
			"staffId":{
				required:true
			},"classSectionId":{
				required:true
			}
		}
	});

$( "#add_account_name").validate({		
		rules: {
			"refererUrl":{
				required:true
			},"ledgerName":{
				required:true
			},"flow":{
				required:true,
				number:true
			}
		}
	});

$( "#add_account_group").validate({		
		rules: {
			"accountClassId":{
				required:true
			},"name":{
				required:true
			},"flow":{
				required:true,
				number:true
			}
		}
	});
$( "#add_account_class").validate({		
		rules: {
			"name":{
				required:true
			},"flow":{
				required:true,
				number:true
			}
		}
	});

$( "#receipt_voucher").validate({		
		rules: {
			"accountType":{
				required:true
			},"amount":{
				required:true,
				number:true
			},
			"srId":{
				required:true
			},"staffId":{
				required:true
			},"accountNameId":{
				required:true
			}
		}
	});

$( "#add_bank_account").validate({		
		rules: {
			"name":{
				required:true
			},"bankAccountNumber":{
				required:true,
				number:true
			}
		}
	});



$( "#add_leave").validate({		
		rules: {
			"academicYearId":{
				required:true
			},"leaveTypeId":{
				required:true
			},"totalLeave":{
				required:true,
				number:true
			}
		}
	});




	$( "#add_student_details_update_frm" ).validate({
		
		rules: {
					
			"firstName": "required",
			"gender": "required",
			"dateOfBirth":{
				date:true,
				mysqldateformate:true
			},
			
			"height":{
				 number: true
			},
			"weight":{
				 number: true
			},
			"aadharNo":{
				digits: true,
			},
			"permanentAddressCountryCode":{
				digits: true,
				minlength:2,
                maxlength:2
			},
			"permanentAddressStdCode":{
				digits: true
			},
			"permanentAddressPhoneNumber":{
				digits: true,
				minlength:10,
                maxlength:10
			},
			"permanentAddressMobileNumber": {
				digits: true,
				minlength:10,
                maxlength:10
			},
			"fatherFirstName": {
				required: true			
			},
			"motherFirstName": {
				required: true			
			},
			"mobileNumber": {
				digits: true,
				minlength:10,
                maxlength:10
			},
			"correspondenceAddressMobileNumber": {
				digits: true,
				minlength:10,
                maxlength:10
			},	
			
		},
		messages: {
			"firstName": {
				required: "The student name is required."
			},
			"gender": {
				required: "The student gender is required."
			},
			"fatherFirstName": {
				required: "The father name is required."
			},
			"motherFirstName": {
				required: "The Mother name is required."
			},			
			"mobileNumber": {
				digits: "Please enter only digits.",
				minlength:"Please enter at least {0} characters.",
				maxlength:"Please enter no more than {0} characters."
			},
			"permanentAddressMobileNumber": {
				digits: "Please enter only digits.",
				minlength:"Please enter at least {0} characters.",
				maxlength:"Please enter no more than {0} characters."
			},
			"correspondenceAddressMobileNumber": {
				digits: "Please enter only digits.",
				minlength:"Please enter at least {0} characters.",
				maxlength:"Please enter no more than {0} characters."
			}


		},
	});


	// end


	$( "#add_contra").validate({		
		rules: {
			"voucherDate":{
				required:true
			},"amount":{
				required:true,
				number:true
			},
			"creditBankAccountId":{
				required:true
			},
			"chequeNo":{
				required:true
			},
			"chequeDated":{
				required:true
			},
			"draftPayableAt":{
				required:true
			},
			"debitBankAccountId":{
				required:true
			}
		}
	});

$( "#manage_child").validate({		
		rules: {
			"registrationNo":{
				required:true
			}
		}
	});

// notification
$( "#add_mode").validate({		
		rules: {
			"name":{
				required:true
			}
		}
	});

$( "#add_frequency").validate({		
		rules: {
			"name":{
				required:true
			}
		}
	});

$( "#add_iteration").validate({		
		rules: {
			"frequencyId":{
				required:true
			},
			"name":{
				required:true
			},
			"weekMonthYearDay":{
				digits:true
			}
		}
	});

$( "#add_template").validate({		
		rules: {
			"modeId":{
				required:true
			},
			"name":{
				required:true
			}
		}
	});


$( "#add_module").validate({		
		rules: {
			
			"name":{
				required:true
			}
		}
	});
$( "#add_gate_pass").validate({		
		rules: {
			
			"gardien_name":{
				required:true
			},
			"contact_no":{
				required:true,
				digits: true,
					minlength:10,
                	maxlength:10
			},
			"address":{
				required:true
			},
			"relationship":{
				required:true
			}
		}
	});
////

});


$(function(){
 
	$('input[type="text"],textarea').keyup(function()
	{
		var yourInput = $(this).val();
		re = /[`~!#$%^&*()_|\=?;:'",<>\{\}\[\]\\\/]/gi;
		var isSplChar = re.test(yourInput);
		if(isSplChar)
		{
			var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|\=?;:'",<>\{\}\[\]\\\/]/gi, '');
			$(this).val(no_spl_char);
		}
	});

	////////////
	$(".unum").on("keypress keyup blur",function (event) {
            //this.value = this.value.replace(/[^0-9\.]/g,'');
     $(this).val($(this).val().replace(/[^0-9\.]/g,''));
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
	$(".utime").on("keypress keyup blur",function (event) {
            //this.value = this.value.replace(/[^0-9\.]/g,'');
     $(this).val($(this).val().replace(/[^0-9\.]/g,''));
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
 $(".udec").on("keypress keyup blur",function (event) {    
           $(this).val($(this).val().replace(/[^\d].+/, ""));
            if ((event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });
 
});


