// JavaScript Document// JavaScript Document
function ajaxs_point(url,optionId,Idvalue) {		
		
		var xmlhttp=false;
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		
		var req =  xmlhttp;
		//var strURL="includes/ajaxsphp/"+url+"?option_id="+optionId;
		var strURL="code/ajax_output/"+url+"?option_id="+optionId;
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
						
					if (req.status == 200) {						
						document.getElementById(Idvalue).innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			req.open("GET", strURL, true);
			req.send(null);
		}		

}

//pages dropdown
function ajaxs_point_page_drop_down(url,optionId,Idvalue) {		
		
		var xmlhttp=false;
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}
		
		var req =  xmlhttp;
		//var strURL="includes/ajaxsphp/"+url+"?option_id="+optionId;
		var strURL="code/ajax_output/"+url+"?option_id="+optionId;
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
						
					if (req.status == 200) {						
						document.getElementById(Idvalue).innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			req.open("GET", strURL, true);
			req.send(null);
		}		

}

//end pades drop down


