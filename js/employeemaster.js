function postRequest1(strURL,fromFunction)
{
	var xmlHttp;
	if (window.XMLHttpRequest)
	{
	// Mozilla, Safari, ...
	 var xmlHttp = new XMLHttpRequest();
	}
	else if (window.ActiveXObject)
	{ // IE
	 var xmlHttp = new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlHttp.open('POST', strURL, true);
	xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	xmlHttp.onreadystatechange = function()
	{
	if (xmlHttp.readyState == 4)
	{
	    updatepage(xmlHttp.responseText,fromFunction);
	}
	}
	xmlHttp.send(strURL);
}
function updatepage(str,fromFunction)
{
	  if(fromFunction=='toprecord')
        {
         //alert(str);
         var field=str.split("<###>");
         document.getElementById('status').value=field[0];
         document.getElementById('branch').value=field[1];
         document.getElementById('employee_id').value=field[2];
         document.getElementById('timesheet').value=field[3];
         document.getElementById('name').value=field[4];
         document.getElementById('address').value=field[5];
         document.getElementById('attendance_type').value=field[6];
         var bit=field[7];
         if(bit=="M")
         {
           document.getElementById('male').checked=true;
         }
         else
         {
            document.getElementById('female').checked=true;
         }
         document.getElementById('staffworker').value=field[8];
         document.getElementById('city').value=field[9];
         document.getElementById('state').value=field[10];
         document.getElementById('phoneno').value=field[11];
         document.getElementById('qualification').value=field[12];
         document.getElementById('basic').value=field[13];
         document.getElementById('da').value=field[14];
         document.getElementById('weeklyoff').value=field[15];
         document.getElementById('designation').value=field[16];
         document.getElementById('category').value=field[17];
         document.getElementById('group').value=field[18];
         document.getElementById('openingpl').value=field[19];
         document.getElementById('openingml').value=field[20];
         document.getElementById('openingcl').value=field[21];
         document.getElementById('creditedpl').value=field[22];
         document.getElementById('creditedml').value=field[23];
         document.getElementById('creditedcl').value=field[24];
         document.getElementById('enjoyedpl').value=field[25];
         document.getElementById('enjoyedml').value=field[26];
         document.getElementById('enjoyedcl').value=field[27];
         document.getElementById('balancepl').value=field[28];
         document.getElementById('balanceml').value=field[29];
         document.getElementById('balancecl').value=field[30];

         document.getElementById('birthdate').value=field[31];
         document.getElementById('leftdate').value=field[32];
         document.getElementById('fathername').value=field[33];
         document.getElementById('nomineerelation').value=field[34];
         document.getElementById('nomineebirthdate').value=field[35];
         document.getElementById('pfno').value=field[36];
         document.getElementById('esino').value=field[37];
         document.getElementById('gratuityno').value=field[38];
         document.getElementById('dispensary').value=field[39];
         document.getElementById('bankname').value=field[40];
         document.getElementById('accountno').value=field[41];
         document.getElementById('joindate').value=field[42];
         document.getElementById('attenallown').value=field[43];
         document.getElementById('prodallown').value=field[44];
         document.getElementById('convallown').value=field[45];
         document.getElementById('spallown').value=field[46];
         document.getElementById('teaallown').value=field[47];
         document.getElementById('medicalallown').value=field[48];
         document.getElementById('otherallown').value=field[49];
         document.getElementById('totalallowance').value=field[50];
         document.getElementById('nomineename').value=field[51];

         document.getElementById('uan').value=field[52];
         document.getElementById('aadhar').value=field[53];

          document.getElementById('bankbranch').value=field[54];
         document.getElementById('ifsc').value=field[55];
         document.getElementById('unexm_esi').value=field[56];
         document.getElementById('panno').value=field[58];
        }
	    if(fromFunction=='nextrecord')
        {
         //alert(str);
         var field=str.split("<###>");
         if(field[50] > 0)
         {
         document.getElementById('status').value=field[0];
         document.getElementById('branch').value=field[1];
         document.getElementById('employee_id').value=field[2];
         document.getElementById('timesheet').value=field[3];
         document.getElementById('name').value=field[4];
         document.getElementById('address').value=field[5];

         document.getElementById('attendance_type').value=field[6];

         var bit=field[7];
         if(bit=="M")
         {
           document.getElementById('male').checked=true;
         }
         else
         {
            document.getElementById('female').checked=true;
         }
         document.getElementById('staffworker').value=field[8];
         document.getElementById('city').value=field[9];
         document.getElementById('state').value=field[10];
         document.getElementById('phoneno').value=field[11];
         document.getElementById('qualification').value=field[12];
         document.getElementById('basic').value=field[13];
         document.getElementById('da').value=field[14];
         document.getElementById('weeklyoff').value=field[15];
         document.getElementById('designation').value=field[16];
         document.getElementById('category').value=field[17];
         document.getElementById('group').value=field[18];
         document.getElementById('openingpl').value=field[19];
         document.getElementById('openingml').value=field[20];
         document.getElementById('openingcl').value=field[21];
         document.getElementById('creditedpl').value=field[22];
         document.getElementById('creditedml').value=field[23];
         document.getElementById('creditedcl').value=field[24];
         document.getElementById('enjoyedpl').value=field[25];
         document.getElementById('enjoyedml').value=field[26];
         document.getElementById('enjoyedcl').value=field[27];
         document.getElementById('balancepl').value=field[28];
         document.getElementById('balanceml').value=field[29];
         document.getElementById('balancecl').value=field[30];

         document.getElementById('birthdate').value=field[31];
         document.getElementById('leftdate').value=field[32];
         document.getElementById('fathername').value=field[33];
         document.getElementById('nomineerelation').value=field[34];
         document.getElementById('nomineebirthdate').value=field[35];
         document.getElementById('pfno').value=field[36];
         document.getElementById('esino').value=field[37];
         document.getElementById('gratuityno').value=field[38];
         document.getElementById('dispensary').value=field[39];
         document.getElementById('bankname').value=field[40];
         document.getElementById('accountno').value=field[41];
         document.getElementById('joindate').value=field[42];

         document.getElementById('attenallown').value=field[43];
         document.getElementById('prodallown').value=field[44];
         document.getElementById('convallown').value=field[45];
         document.getElementById('spallown').value=field[46];
         document.getElementById('teaallown').value=field[47];
         document.getElementById('medicalallown').value=field[48];
         document.getElementById('otherallown').value=field[49];
         document.getElementById('nomineename').value=field[51];
         document.getElementById('totalallowance').value=field[52];

         document.getElementById('uan').value=field[53];
         document.getElementById('aadhar').value=field[54];
         document.getElementById('bankbranch').value=field[55];
         document.getElementById('ifsc').value=field[56];
         document.getElementById('unexm_esi').value=field[57];
         document.getElementById('panno').value=field[59];
        }
         else
         {
          bottomrecord();
         }

        }
	    if(fromFunction=='previousrecord')
        {
          //alert(str);
         var field=str.split("<###>");
        if(field[50] > 0)
         {
         document.getElementById('status').value=field[0];
         document.getElementById('branch').value=field[1];
         document.getElementById('employee_id').value=field[2];
         document.getElementById('timesheet').value=field[3];
         document.getElementById('name').value=field[4];
         document.getElementById('address').value=field[5];
         document.getElementById('attendance_type').value=field[6];
         var bit=field[7];
         if(bit=="M")
         {
           document.getElementById('male').checked=true;
         }
         else
         {
            document.getElementById('female').checked=true;
         }
         document.getElementById('staffworker').value=field[8];
         document.getElementById('city').value=field[9];
         document.getElementById('state').value=field[10];
         document.getElementById('phoneno').value=field[11];
         document.getElementById('qualification').value=field[12];
         document.getElementById('basic').value=field[13];
         document.getElementById('da').value=field[14];
         document.getElementById('weeklyoff').value=field[15];
         document.getElementById('designation').value=field[16];
         document.getElementById('category').value=field[17];
         document.getElementById('group').value=field[18];
         document.getElementById('openingpl').value=field[19];
         document.getElementById('openingml').value=field[20];
         document.getElementById('openingcl').value=field[21];
         document.getElementById('creditedpl').value=field[22];
         document.getElementById('creditedml').value=field[23];
         document.getElementById('creditedcl').value=field[24];
         document.getElementById('enjoyedpl').value=field[25];
         document.getElementById('enjoyedml').value=field[26];
         document.getElementById('enjoyedcl').value=field[27];
         document.getElementById('balancepl').value=field[28];
         document.getElementById('balanceml').value=field[29];
         document.getElementById('balancecl').value=field[30];

         document.getElementById('birthdate').value=field[31];
         document.getElementById('leftdate').value=field[32];
         document.getElementById('fathername').value=field[33];
         document.getElementById('nomineerelation').value=field[34];
         document.getElementById('nomineebirthdate').value=field[35];
         document.getElementById('pfno').value=field[36];
         document.getElementById('esino').value=field[37];
         document.getElementById('gratuityno').value=field[38];
         document.getElementById('dispensary').value=field[39];
         document.getElementById('bankname').value=field[40];
         document.getElementById('accountno').value=field[41];
         document.getElementById('joindate').value=field[42];

         document.getElementById('attenallown').value=field[43];
         document.getElementById('prodallown').value=field[44];
         document.getElementById('convallown').value=field[45];
         document.getElementById('spallown').value=field[46];
         document.getElementById('teaallown').value=field[47];
         document.getElementById('medicalallown').value=field[48];
         document.getElementById('otherallown').value=field[49];
         document.getElementById('totalallowance').value=field[51];

         document.getElementById('nomineename').value=field[52];

         document.getElementById('uan').value=field[53];
         document.getElementById('aadhar').value=field[54];
         document.getElementById('bankbranch').value=field[55];
         document.getElementById('ifsc').value=field[56];
         document.getElementById('unexm_esi').value=field[57];
         document.getElementById('panno').value=field[59];

        }
         else
         {
            toprecord();
         }

        }

	    if(fromFunction=='bottomrecord')
        {
          //alert(str);
         var field=str.split("<###>");
         document.getElementById('status').value=field[0];
         document.getElementById('branch').value=field[1];
         document.getElementById('employee_id').value=field[2];
         document.getElementById('timesheet').value=field[3];
         document.getElementById('name').value=field[4];
         document.getElementById('address').value=field[5];
         document.getElementById('attendance_type').value=field[6];
         var bit=field[7];
         if(bit=="M")
         {
           document.getElementById('male').checked=true;
         }
         else
         {
            document.getElementById('female').checked=true;
         }
         document.getElementById('staffworker').value=field[8];
         document.getElementById('city').value=field[9];
         document.getElementById('state').value=field[10];
         document.getElementById('phoneno').value=field[11];
         document.getElementById('qualification').value=field[12];
         document.getElementById('basic').value=field[13];
         document.getElementById('da').value=field[14];
         document.getElementById('weeklyoff').value=field[15];
         document.getElementById('designation').value=field[16];
         document.getElementById('category').value=field[17];
         document.getElementById('group').value=field[18];
         document.getElementById('openingpl').value=field[19];
         document.getElementById('openingml').value=field[20];
         document.getElementById('openingcl').value=field[21];
         document.getElementById('creditedpl').value=field[22];
         document.getElementById('creditedml').value=field[23];
         document.getElementById('creditedcl').value=field[24];
         document.getElementById('enjoyedpl').value=field[25];
         document.getElementById('enjoyedml').value=field[26];
         document.getElementById('enjoyedcl').value=field[27];
         document.getElementById('balancepl').value=field[28];
         document.getElementById('balanceml').value=field[29];
         document.getElementById('balancecl').value=field[30];

         document.getElementById('birthdate').value=field[31];
         document.getElementById('leftdate').value=field[32];
         document.getElementById('fathername').value=field[33];
         document.getElementById('nomineerelation').value=field[34];
         document.getElementById('nomineebirthdate').value=field[35];
         document.getElementById('pfno').value=field[36];
         document.getElementById('esino').value=field[37];
         document.getElementById('gratuityno').value=field[38];
         document.getElementById('dispensary').value=field[39];
         document.getElementById('bankname').value=field[40];
         document.getElementById('accountno').value=field[41];
         document.getElementById('joindate').value=field[42];

         document.getElementById('attenallown').value=field[43];
         document.getElementById('prodallown').value=field[44];
         document.getElementById('convallown').value=field[45];
         document.getElementById('spallown').value=field[46];
         document.getElementById('teaallown').value=field[47];
         document.getElementById('medicalallown').value=field[48];
         document.getElementById('otherallown').value=field[49];
         document.getElementById('totalallowance').value=field[50];
         document.getElementById('nomineename').value=field[51];

         document.getElementById('uan').value=field[52];
         document.getElementById('aadhar').value=field[53];
         document.getElementById('bankbranch').value=field[54];
         document.getElementById('ifsc').value=field[55];
         document.getElementById('unexm_esi').value=field[56];
         document.getElementById('panno').value=field[58];
        }
	    if(fromFunction=='loadlocate')
        {
         var field=str.split("<###>");
         document.getElementById('status').value=field[0];
         document.getElementById('branch').value=field[1];
         document.getElementById('employee_id').value=field[2];
         document.getElementById('timesheet').value=field[3];
         document.getElementById('name').value=field[4];
         document.getElementById('address').value=field[5];
         document.getElementById('attendance_type').value=field[6];
         var sex=field[7];
         if(sex=="M")
         {
           document.getElementById('male').checked=true;
         }
       else
         {
           document.getElementById('female').checked=true;
         }

        /* document.getElementById('sex').value=field[7]; */
         document.getElementById('staffworker').value=field[8];
         document.getElementById('city').value=field[9];
         document.getElementById('state').value=field[10];
         document.getElementById('phoneno').value=field[11];
         document.getElementById('qualification').value=field[12];
         document.getElementById('basic').value=field[13];
         document.getElementById('da').value=field[14];
         document.getElementById('weeklyoff').value=field[15];
         document.getElementById('designation').value=field[16];
         document.getElementById('category').value=field[17];
         document.getElementById('group').value=field[18];
         document.getElementById('openingpl').value=field[19];
         document.getElementById('openingml').value=field[20];
         document.getElementById('openingcl').value=field[21];
         document.getElementById('creditedpl').value=field[22];
         document.getElementById('creditedml').value=field[23];
         document.getElementById('creditedcl').value=field[24];
         document.getElementById('enjoyedpl').value=field[25];
         document.getElementById('enjoyedml').value=field[26];
         document.getElementById('enjoyedcl').value=field[27];
         document.getElementById('balancepl').value=field[28];
         document.getElementById('balanceml').value=field[29];
         document.getElementById('balancecl').value=field[30];

         document.getElementById('birthdate').value=field[31];
         document.getElementById('leftdate').value=field[32];
         document.getElementById('fathername').value=field[33];
         document.getElementById('nomineerelation').value=field[34];
         document.getElementById('nomineebirthdate').value=field[35];
         document.getElementById('pfno').value=field[36];
         document.getElementById('esino').value=field[37];
         document.getElementById('gratuityno').value=field[38];
         document.getElementById('dispensary').value=field[39];
         document.getElementById('bankname').value=field[40];
         document.getElementById('accountno').value=field[41];
         document.getElementById('joindate').value=field[42];

         document.getElementById('attenallown').value=field[43];
         document.getElementById('prodallown').value=field[44];
         document.getElementById('convallown').value=field[45];
         document.getElementById('spallown').value=field[46];
         document.getElementById('teaallown').value=field[47];
         document.getElementById('medicalallown').value=field[48];
         document.getElementById('otherallown').value=field[49];
         document.getElementById('totalallowance').value=field[50];
         document.getElementById('nomineename').value=field[51];

         document.getElementById('uan').value=field[52];
         document.getElementById('aadhar').value=field[53];

         document.getElementById('bankbranch').value=field[54];
         document.getElementById('ifsc').value=field[55];
         document.getElementById('unexm_esi').value=field[56];
         document.getElementById('panno').value=field[57];

        document.getElementById("locatediv").style.display="none";
        }
	    if(fromFunction=='createemployeeid')
        {
           //alert(str);
           document.getElementById('employee_id').value=str;
        }
	    if(fromFunction=='savedetails')
        {
           alert(str);

          var inputs = document.getElementsByTagName("input");
          for (var i = 0; i < inputs.length; i++) {
          	inputs[i].disabled = true;
          }

          var selects = document.getElementsByTagName("select");
          for (var i = 0; i < selects.length; i++) {
          	selects[i].disabled = true;
          }
          document.getElementById('top').disabled=false;
          document.getElementById('top').className='btn btn-primary';
          document.getElementById('next').disabled=false;
          document.getElementById('next').className='btn btn-primary';
          document.getElementById('previous').disabled=false;
          document.getElementById('previous').className='btn btn-primary';
          document.getElementById('bottom').disabled=false;
          document.getElementById('bottom').className='btn btn-primary';
          document.getElementById('edit').disabled=false;
          document.getElementById('edit').className='btn btn-primary';
          document.getElementById('cancel').disabled=false;
          document.getElementById('cancel').className='btn btn-primary';
          document.getElementById('return').disabled=false;
          document.getElementById('return').className='btn btn-primary';
          document.getElementById('addnew').disabled=false;
          document.getElementById('addnew').className='btn btn-primary';
          document.getElementById('return').disabled=false;
          document.getElementById('return').className='btn btn-primary';
          document.getElementById("allown").disabled=false;
          document.getElementById('addnew').focus();
        }
	    if(fromFunction=='deletedetails')
        {
                alert(str);
                document.getElementById("leftdate").disabled=true;
                document.getElementById('delete').disabled=false;
                document.getElementById('delete').className='btn btn-primary2';
        }
}
function addnew()
{
    var todayshiddendate=document.getElementById('todayshiddendate').value;
    document.getElementById('joindate').value=todayshiddendate;
    document.getElementById('birthdate').value=todayshiddendate;
    document.getElementById('nomineebirthdate').value=todayshiddendate;

    document.getElementById("statusoption").style.display="none";
    document.getElementById("attendance_type_option").style.display="none";
    document.getElementById("weeklyoff_option").style.display="none";
    document.getElementById("group_option").style.display="none";
    document.getElementById("male").disabled=false;
    document.getElementById("male").checked="";
    document.getElementById("female").disabled=false;
    document.getElementById("female").checked="";

    document.getElementById("status").disabled=false;
    document.getElementById("status").value=-1;
    document.getElementById("branch").disabled=false;
    document.getElementById("branch").value="";
    document.getElementById("employee_id").value="";
    document.getElementById("timesheet").disabled=false;
    document.getElementById("timesheet").value="";
    document.getElementById("name").disabled=false;
    document.getElementById("name").value="";
    document.getElementById("address").disabled=false;
    document.getElementById("address").value="";
    document.getElementById("attendance_type").disabled=false;
    document.getElementById("attendance_type").value=-1;
    document.getElementById("city").disabled=false;
    document.getElementById("city").value="";
    document.getElementById("state").disabled=false;
    document.getElementById("state").value="";
    document.getElementById("phoneno").disabled=false;
    document.getElementById("phoneno").value="";
    document.getElementById("qualification").disabled=false;
    document.getElementById("qualification").value="";
    document.getElementById("basic").disabled=false;
    document.getElementById("basic").value="";
    document.getElementById("da").disabled=false;
    document.getElementById("da").value="";
    document.getElementById("totalallowance").disabled=false;
    document.getElementById("totalallowance").value="";
    document.getElementById("weeklyoff").disabled=false;
    document.getElementById("weeklyoff").value="-1";
    document.getElementById("designation").disabled=false;
    document.getElementById("designation").value="";
    document.getElementById("category").disabled=false;
    document.getElementById("category").value="";
    document.getElementById("group").disabled=false;
    document.getElementById("group").value="-1";
    document.getElementById("birthdate").disabled=false;
    //document.getElementById("birthdate").value="";
    document.getElementById("leftdate").disabled=true;
    document.getElementById("leftdate").value="";
    document.getElementById("fathername").disabled=false;
    document.getElementById("fathername").value="";
    document.getElementById("nomineerelation").disabled=false;
    document.getElementById("nomineerelation").value="";
    document.getElementById("nomineename").disabled=false;
    document.getElementById("nomineename").value="";
    document.getElementById("nomineebirthdate").disabled=false;
    //document.getElementById("nomineebirthdate").value="";
    document.getElementById("pfno").disabled=false;
    document.getElementById("pfno").value="";
    document.getElementById("esino").disabled=false;
    document.getElementById("esino").value="";
    document.getElementById("gratuityno").disabled=false;
    document.getElementById("gratuityno").value="";
    document.getElementById("bankname").disabled=false;
    document.getElementById("bankname").value="";
    document.getElementById("accountno").disabled=false;
    document.getElementById("accountno").value="";
    document.getElementById("joindate").disabled=false;
    //document.getElementById("joindate").value="";
    document.getElementById("staffworker").disabled=false;
    document.getElementById("staffworker").value="";
    document.getElementById("dispensary").disabled=false;
    document.getElementById("dispensary").value="";

      document.getElementById("uan").disabled=false;
    document.getElementById("uan").value="";

  document.getElementById("aadhar").disabled=false;
    document.getElementById("aadhar").value="";



    document.getElementById("openingpl").disabled=false;
    document.getElementById("openingpl").value="";
    document.getElementById("openingml").disabled=false;
    document.getElementById("openingml").value="";
    document.getElementById("openingcl").disabled=false;
    document.getElementById("openingcl").value="";
    document.getElementById("creditedpl").disabled=false;
    document.getElementById("creditedpl").value="";
    document.getElementById("creditedml").disabled=false;
    document.getElementById("creditedml").value="";
    document.getElementById("creditedcl").disabled=false;
    document.getElementById("creditedcl").value="";
    document.getElementById("enjoyedpl").disabled=false;
    document.getElementById("enjoyedpl").value="";
    document.getElementById("enjoyedml").disabled=false;
    document.getElementById("enjoyedml").value="";
    document.getElementById("enjoyedcl").disabled=false;
    document.getElementById("enjoyedcl").value="";
    document.getElementById("balancepl").disabled=false;
    document.getElementById("balancepl").value="";
    document.getElementById("balanceml").disabled=false;
    document.getElementById("balanceml").value="";
    document.getElementById("balancecl").disabled=false;
    document.getElementById("balancecl").value="";
    document.getElementById("unexm_esi").disabled=false;
    document.getElementById("unexm_esi").value="-1";
    document.getElementById("panno").disabled=false;
    document.getElementById("panno").value=" ";


    document.getElementById("attenallown").disabled=false;
     document.getElementById("attenallown").value="";
    document.getElementById("prodallown").disabled=false;
    document.getElementById("prodallown").value="";
    document.getElementById("convallown").disabled=false;
    document.getElementById("convallown").value="";
    document.getElementById("spallown").disabled=false;
    document.getElementById("spallown").value="";
    document.getElementById("teaallown").disabled=false;
    document.getElementById("teaallown").value="";
    document.getElementById("medicalallown").disabled=false;
    document.getElementById("medicalallown").value="";
    document.getElementById("otherallown").disabled=false;
    document.getElementById("otherallown").value="";
    document.getElementById("bankbranch").disabled=false;
    document.getElementById("bankbranch").value="";
    document.getElementById("ifsc").disabled=false;
    document.getElementById("ifsc").value="";


    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('return').disabled=true;
    document.getElementById('return').className='btn';


}
function editdetails()
{
    document.getElementById("modifybit").value=1;
    document.getElementById("male").disabled=false;
    document.getElementById("female").disabled=false;

    document.getElementById("status").disabled=true;
    document.getElementById("branch").disabled=false;
        document.getElementById("timesheet").disabled=false;
    document.getElementById("name").disabled=false;
    document.getElementById("address").disabled=false;
    document.getElementById("attendance_type").disabled=false;
    document.getElementById("city").disabled=false;
    document.getElementById("state").disabled=false;
    document.getElementById("phoneno").disabled=false;
    document.getElementById("qualification").disabled=false;
    document.getElementById("basic").disabled=false;
    document.getElementById("da").disabled=false;
    document.getElementById("totalallowance").disabled=false;
    document.getElementById("weeklyoff").disabled=false;
    document.getElementById("designation").disabled=false;
    document.getElementById("category").disabled=false;
    document.getElementById("group").disabled=false;
    document.getElementById("birthdate").disabled=false;
    document.getElementById("leftdate").disabled=false;
    document.getElementById("fathername").disabled=false;
    document.getElementById("nomineerelation").disabled=false;
    document.getElementById("nomineename").disabled=false;
    document.getElementById("nomineebirthdate").disabled=false;
    document.getElementById("pfno").disabled=false;
    document.getElementById("esino").disabled=false;
    document.getElementById("gratuityno").disabled=false;
    document.getElementById("bankname").disabled=false;
    document.getElementById("accountno").disabled=false;
    document.getElementById("joindate").disabled=false;
    document.getElementById("staffworker").disabled=false;
    document.getElementById("dispensary").disabled=false;
    document.getElementById("unexm_esi").disabled=false;
    document.getElementById("panno").disabled=false;

    document.getElementById("openingpl").disabled=false;
    document.getElementById("openingml").disabled=false;
    document.getElementById("openingcl").disabled=false;
    document.getElementById("creditedpl").disabled=false;
    document.getElementById("creditedml").disabled=false;
    document.getElementById("creditedcl").disabled=false;
    document.getElementById("enjoyedpl").disabled=false;
    document.getElementById("enjoyedml").disabled=false;
    document.getElementById("enjoyedcl").disabled=false;
    document.getElementById("balancepl").disabled=false;
    document.getElementById("balanceml").disabled=false;
    document.getElementById("balancecl").disabled=false;

    document.getElementById("attenallown").disabled=false;
    document.getElementById("prodallown").disabled=false;
    document.getElementById("convallown").disabled=false;
    document.getElementById("spallown").disabled=false;
    document.getElementById("teaallown").disabled=false;
    document.getElementById("medicalallown").disabled=false;
    document.getElementById("otherallown").disabled=false;

     document.getElementById("bankbranch").disabled=false;

    document.getElementById("ifsc").disabled=false;


    document.getElementById('top').disabled=true;
    document.getElementById('top').className='btn';
    document.getElementById('next').disabled=true;
    document.getElementById('next').className='btn';
    document.getElementById('previous').disabled=true;
    document.getElementById('previous').className='btn';
    document.getElementById('bottom').disabled=true;
    document.getElementById('bottom').className='btn';
    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('return').disabled=true;
    document.getElementById('return').className='btn';
    document.getElementById('delete').disabled=true;
    document.getElementById('delete').className='btn';
    document.getElementById('locate').disabled=true;
    document.getElementById('locate').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';


    document.getElementById('uan').disabled=false;
    document.getElementById('aadhar').disabled=false;
    document.getElementById('name').focus();
}
function toprecord()
{
    document.getElementById("attenallown").value="";
    document.getElementById("prodallown").value="";
    document.getElementById("convallown").value="";
    document.getElementById("spallown").value="";
    document.getElementById("teaallown").value="";
    document.getElementById("medicalallown").value="";
    document.getElementById("otherallown").value="";

    document.getElementById('save').disabled=true;
    document.getElementById('save').className='btn';
    document.getElementById('next').disabled=false;
    document.getElementById('next').className='btn btn-primary';
    var url="employeemaster_ajax.php?sn=1&oper=toprecord";
    postRequest1(url,"toprecord");
}
function nextrecord()
{
    document.getElementById("attenallown").value="";
    document.getElementById("prodallown").value="";
    document.getElementById("convallown").value="";
    document.getElementById("spallown").value="";
    document.getElementById("teaallown").value="";
    document.getElementById("medicalallown").value="";
    document.getElementById("otherallown").value="";

      document.getElementById('save').disabled=true;
      document.getElementById('save').className='btn';
      document.getElementById('previous').disabled=false;
      document.getElementById('previous').className='btn btn-primary';

      var employee_id=document.getElementById('employee_id').value;
      var url="employeemaster_ajax.php?sn=1&oper=nextrecord&employee_id="+employee_id;
      postRequest1(url,"nextrecord");
}
function bottomrecord()
{
    document.getElementById("attenallown").value="";
    document.getElementById("prodallown").value="";
    document.getElementById("convallown").value="";
    document.getElementById("spallown").value="";
    document.getElementById("teaallown").value="";
    document.getElementById("medicalallown").value="";
    document.getElementById("otherallown").value="";

      document.getElementById('save').disabled=true;
      document.getElementById('save').className='btn';
      document.getElementById('previous').disabled=false;
      document.getElementById('previous').className='btn btn-primary';
      var url="employeemaster_ajax.php?sn=1&oper=bottomrecord";
      postRequest1(url,"bottomrecord");
}
function previousrecord()
{
    document.getElementById("attenallown").value="";
    document.getElementById("prodallown").value="";
    document.getElementById("convallown").value="";
    document.getElementById("spallown").value="";
    document.getElementById("teaallown").value="";
    document.getElementById("medicalallown").value="";
    document.getElementById("otherallown").value="";

      document.getElementById('save').disabled=true;
      document.getElementById('save').className='btn';
      document.getElementById('next').disabled=false;
      document.getElementById('next').className='btn btn-primary';

      var employee_id=document.getElementById('employee_id').value;
      var url="employeemaster_ajax.php?sn=1&oper=previousrecord&employee_id="+employee_id;
      postRequest1(url,"previousrecord");
}
function load(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage+"&state="+state, {
          		width: 160,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

}
function loaddesignation(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 160,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

}
function loadcategory(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 160,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

}
function loadtimesheet(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 160,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

}
function loadbankname(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 280,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});
}
function allowance()
{
  document.getElementById("allowancediv").style.display="block";
  document.getElementById("attenallown").focus();
  //document.getElementById("divhalfyearly").style.display="none";
}
function locate()
{
  //alert(str);
  document.getElementById("locatediv").style.display="block";
  document.getElementById("locateid").focus();
}

function getsubcode(inputid,ajaxpage,resultid)    //view, hidden
{
    $(document).ready(function(){

        $('#'+inputid).keyup(function(event){
            event.preventDefault();
            search_ajax_way(inputid,ajaxpage);
        });

    });
}
function search_ajax_way(inputid,ajaxpage){
    $(".ac_results" ).show();
    var search_this=$('#'+inputid).val();
    $.get(ajaxpage, {searchit : search_this}, function(data){
        $(locatesearchid).html(data);
    })
}

function setfield(employeeid)
{
document.getElementById('emphiddenid').value=employeeid;
}

function loadlocate(kevent)
{

  if(kevent.keyCode==13)
  {
      var locateid = document.getElementById("locateid").value;
      var url="employeemaster_ajax.php?sn=1&oper=loadlocate&locateid="+locateid;
      postRequest1(url,"loadlocate");
  }
}
function loadallowance()
{
  document.getElementById("allowancediv").style.display="none";
      var attenallown = document.getElementById("attenallown").value-0;
      var prodallown = document.getElementById("prodallown").value-0;
      var convallown = document.getElementById("convallown").value-0;
      var spallown = document.getElementById("spallown").value-0;
      var teaallown = document.getElementById("teaallown").value-0;
      var medicalallown = document.getElementById("medicalallown").value-0;
      var otherallown = document.getElementById("otherallown").value-0;
      var total=attenallown + prodallown + convallown + spallown + teaallown + medicalallown + otherallown;
      document.getElementById("totalallowance").value=total;
}
function savedetails()
{
     var deletebit=document.getElementById("deletebit").value;
      var modifybit=document.getElementById("modifybit").value;
     if(deletebit=="1")
     {
            var leftdate=document.getElementById("leftdate").value;
            var employee_id=document.getElementById("employee_id").value;
            if(confirm("Are you sure to delete this employee"))
            {
            var url="employeemaster_ajax.php?sn=1&oper=deletedetails&leftdate="+leftdate+"&employee_id="+employee_id+"&deletebit="+deletebit;
            postRequest1(url,"deletedetails");
            }
     }
     else
     {

      var employee_id=document.getElementById("employee_id").value;
      var status = document.getElementById("status").value;
      if(status=="-1")
      {
            alert("Status cannot be blank.");
            document.getElementById("status").focus();
            return false;
      }
      var dispensary = document.getElementById("dispensary").value;
      if(dispensary=="")
      {
            alert("Enter the dispensary name.");
            document.getElementById("dispensary").focus();
            return false;
      }
      var branch = document.getElementById("branch").value;
      if(branch=="")
      {
            alert("Branch cannot be blank.");
            document.getElementById("branch").focus();
            return false;
      }
      var timesheet = document.getElementById("timesheet").value;
      if(timesheet=="")
      {
            alert("Time Sheet cannot be blank.");
            document.getElementById("timesheet").focus();
            return false;
      }
      var name = document.getElementById("name").value;
      if(name=="")
      {
            alert("Please enter Employee's name.");
            document.getElementById("name").focus();
            return false;
      }
      var staffworker = document.getElementById("staffworker").value;
      if(staffworker=="")
      {
            alert("Please enter Staff/Worker.");
            document.getElementById("staffworker").focus();
            return false;
      }
      var attendance_type = document.getElementById("attendance_type").value;
      if(attendance_type=="-1")
      {
            alert("Attendance type cannot be blank.");
            document.getElementById("attendance_type").focus();
            return false;
      }
      var basic = document.getElementById("basic").value;
      if(basic=="")
      {
            alert("Please enter Employee's basic amount.");
            document.getElementById("basic").focus();
            return false;
      }
      var da = document.getElementById("da").value;
      if(da=="")
      {
            alert("Please enter Employee's DA amount.");
            document.getElementById("da").focus();
            return false;
      }
      var weeklyoff = document.getElementById("weeklyoff").value;
      if(weeklyoff=="")
      {
            alert("Please enter Employee's Weekly off day.");
            document.getElementById("weeklyoff").focus();
            return false;
      }
      var designation = document.getElementById("designation").value;
      if(designation=="")
      {
            alert("Please select Employee's designation.");
            document.getElementById("designation").focus();
            return false;
      }
      var category = document.getElementById("category").value;
      if(category=="")
      {
            alert("Please select Employee's Category.");
            document.getElementById("category").focus();
            return false;
      }
      var joindate = document.getElementById("joindate").value;
      if(joindate=="")
      {
            alert("Please check year of date joined.");
            document.getElementById("joindate").focus();
            return false;
      }
      var birthdate = document.getElementById("birthdate").value;
      if(birthdate=="")
      {
            alert("Please check Birth date.");
            document.getElementById("birthdate").focus();
            return false;
      }
      var pieces = birthdate.split("/");
      var birthdayyear=pieces[pieces.length-1];

      var pieces2 = joindate.split("/");
      var joinyear=pieces2[pieces2.length-1];
      //birthdayyear =Date.parse(birthdayyear)
      //joinyear=Date.parse(joinyear)

      if(birthdayyear >= joinyear)
      {
         //   alert("Please check Birth year cannot be more than working year.");
           // return false;
      }
      var nomineename = document.getElementById("nomineename").value;
      if(nomineename=="")
      {
            alert("Please enter Nominee name.");
            document.getElementById("nomineename").focus();
            return false;
      }
      var nomineebirthdate = document.getElementById("nomineebirthdate").value;
      if(nomineebirthdate=="")
      {
            alert("Please check Nominee's Birth date.");
            document.getElementById("nomineebirthdate").focus();
            return false;
      }
      var bankname = document.getElementById("bankname").value;
      if(bankname=="")
      {
            alert("Please select Bank name.");
            document.getElementById("bankname").focus();
            return false;
      }
      var unexm_esi = document.getElementById("unexm_esi").value;
      if(unexm_esi=="-1")
      {
            alert("Please Select Unexempted/Exempted ESI option");
            document.getElementById("unexm_esi").focus();
            return false;
      }
      var male = document.getElementById("male").checked;
      var female = document.getElementById("female").checked;
      if(male==true)
      {
          var sex="M";
      }
      else if(female==true)
      {
          var sex="F";
      }

      var city = document.getElementById("city").value;
      var state = document.getElementById("state").value;
      var phoneno = document.getElementById("phoneno").value;
      var qualification = document.getElementById("qualification").value;
      var address = document.getElementById("address").value;
      var group = document.getElementById("group").value;
      var nomineerelation = document.getElementById("nomineerelation").value;
      var pfno = document.getElementById("pfno").value;
      var esino = document.getElementById("esino").value;
      var gratuityno = document.getElementById("gratuityno").value;
      var accountno = document.getElementById("accountno").value;

      var attenallown = document.getElementById("attenallown").value;
      var prodallown = document.getElementById("prodallown").value;
      var convallown = document.getElementById("convallown").value;
      var spallown = document.getElementById("spallown").value;
      var teaallown = document.getElementById("teaallown").value;
      var medicalallown = document.getElementById("medicalallown").value;
      var otherallown = document.getElementById("otherallown").value;
      var totalallowance = document.getElementById("totalallowance").value;


      var openingpl = document.getElementById("openingpl").value;
      var openingml = document.getElementById("openingml").value;
      var openingcl = document.getElementById("openingcl").value;
      var creditedpl = document.getElementById("creditedpl").value;
      var creditedml = document.getElementById("creditedml").value;
      var creditedcl = document.getElementById("creditedcl").value;
      var enjoyedpl = document.getElementById("enjoyedpl").value;
      var enjoyedml = document.getElementById("enjoyedml").value;
      var enjoyedcl = document.getElementById("enjoyedcl").value;
      var balancepl = document.getElementById("balancepl").value;
      var balanceml = document.getElementById("balanceml").value;
      var balancecl = document.getElementById("balancecl").value;
      var pf_deduct = document.getElementById("pf_deduct").value;

      var fathername = document.getElementById("fathername").value;
        var leftdate=document.getElementById("leftdate").value;

        //UAN AND AADHAR CARD NO.
        var uan=document.getElementById("uan").value;
        var aadhar=document.getElementById("aadhar").value;
        var bankbranch=document.getElementById("bankbranch").value;
        var ifsccode=document.getElementById("ifsc").value;
        var panno=document.getElementById("panno").value;


      var company_name = document.getElementById("company_name").value;
      var url="employeemaster_ajax.php?sn=1&oper=savedetails&company_name="+company_name+"&status="+status+"&dispensary="+dispensary+"&branch="+branch+"&timesheet="+timesheet+"&name="+name+"&staffworker="+staffworker+"&basic="+basic+"&da="+da+"&weeklyoff="+weeklyoff+"&designation="+designation+"&category="+category+"&joindate="+joindate+"&nomineename="+nomineename+"&nomineebirthdate="+nomineebirthdate+"&city="+city+"&state="+state+"&phoneno="+phoneno
      +"&qualification="+qualification+"&address="+address+"&group="+group+"&nomineerelation="+nomineerelation+"&pfno="+pfno+"&esino="+esino+"&gratuityno="+gratuityno+"&accountno="+accountno
      +"&attenallown="+attenallown+"&prodallown="+prodallown+"&convallown="+convallown+"&spallown="+spallown+"&teaallown="+teaallown+"&medicalallown="+medicalallown+"&otherallown="+otherallown+"&totalallowance="+totalallowance
      +"&openingpl="+openingpl+"&openingml="+openingml+"&openingcl="+openingcl+"&creditedpl="+creditedpl+"&creditedml="+creditedml+"&creditedcl="+creditedcl+"&enjoyedpl="+enjoyedpl+"&enjoyedml="+enjoyedml+"&enjoyedcl="+enjoyedcl+"&balancepl="+balancepl+"&balanceml="+balanceml+"&balancecl="+balancecl
      +"&attendance_type="+attendance_type+"&birthdate="+birthdate+"&bankname="+bankname+"&fathername="+fathername+"&leftdate="+leftdate+"&sex="+sex+"&employee_id="+employee_id+"&modifybit="+modifybit+"&uan="+uan+"&aadhar="+aadhar+"&bankbranch="+bankbranch+"&ifsccode="+ifsccode+"&unexm_esi="+unexm_esi+"&panno="+panno+"&pf_deduct="+pf_deduct;
      postRequest1(url,"savedetails");

     }

}
function deletedetails()
{
    var leftdate = document.getElementById("leftdate").value;
    if(leftdate!="")
    {
      alert("This Employee is already deleted.");
      return false;
    }
    document.getElementById("leftdate").disabled=false;
    document.getElementById("leftdate").focus();
    document.getElementById("deletebit").value="1";
    document.getElementById('delete').disabled=true;
    document.getElementById('delete').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
}

function focustolocate(kevent)
{
  if(kevent.keyCode == 40)
  {
    document.getElementById('locateid').focus();
  }
}

function createemployeeid()
{
  var status=document.getElementById('status').value;
  var url="employeemaster_ajax.php?&oper=createemployeeid&status="+status;
  //alert(url);
  postRequest(url,"createemployeeid");
}
function focustobranch(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('branch').focus();
  }
}
function focustotimesheet(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('timesheet').focus();
  }
}
function focustoname(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('name').focus();
  }
}
function focustoaddress(kevent,val)
{

  var add=document.getElementById('address').value;
  if(kevent.keyCode == 13)
  {
    document.getElementById('address').focus();
    document.getElementById('address').value=add.trim();
  }
}
function focustoattndancetype(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('attendance_type').focus();
  }
}
function focustosex(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('male').focus();
  }
}
function focustostaffwork(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('staffworker').focus();
  }
}
function setfocussave(kevent)
{
   if(kevent.keyCode == 13)
  {
    document.getElementById('save').focus();
  }
}
function checkstaffworker(str,evt)
{
  if(evt.keyCode == 13)
  {
      var staffworker=document.getElementById('staffworker').value;
      //alert(staffworker);
      if(staffworker =="W" || staffworker =="O")
      {
        document.getElementById('city').focus();
      }
      else
      {
        alert("Please enter w or o");
        document.getElementById('staffworker').value="";
        return false;
      }
  }
}
function focustostate(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('state').focus();
  }
}
function focustophoneno(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('phoneno').focus();
  }
}
function focustoqualification(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('qualification').focus();
  }
}
function checkbasic(evt)
{

	var charCode = (evt.which) ? evt.which : evt.keyCode
	//alert(charCode);
    if(evt.keyCode == 13)
    {
      document.getElementById('da').focus();
    }
	else if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('basic').value="";
        document.getElementById('basic').focus();
		return false;
	}

}
function checkda(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	//alert(charCode);
    if(evt.keyCode == 13)
    {
      document.getElementById('allown').focus();
    }
	else if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('da').value="";
        document.getElementById('da').focus();
		return false;
	}
}
function focustobasic(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('basic').focus();
  }
}
function focustoprod(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('prodallown').focus();
  }
}
function focustoconv(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('convallown').focus();
  }
}
function focustosp(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('spallown').focus();
  }
}
function focustotea(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('teaallown').focus();
  }
}
function focustomedical(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('medicalallown').focus();
  }
}
function focustoother(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('otherallown').focus();
  }
}
function focustoweeklyoff(kevent)
{
  if(kevent.keyCode == 13)
  {
   document.getElementById("allowancediv").style.display="none";
      var attenallown = document.getElementById("attenallown").value-0;
      var prodallown = document.getElementById("prodallown").value-0;
      var convallown = document.getElementById("convallown").value-0;
      var spallown = document.getElementById("spallown").value-0;
      var teaallown = document.getElementById("teaallown").value-0;
      var medicalallown = document.getElementById("medicalallown").value-0;
      var otherallown = document.getElementById("otherallown").value-0;
      var total=attenallown + prodallown + convallown + spallown + teaallown + medicalallown + otherallown;
      document.getElementById("totalallowance").value=total;
       document.getElementById('weeklyoff').focus();
  }
}
function closeallowancediv()
{
   document.getElementById("allowancediv").style.display="none";
}
function focustodesignation(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('designation').focus();
  }
}
function focustocategory(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('category').focus();
  }
}
function focustogroup(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('group').focus();
  }
}
function focustojoindate(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('joindate').focus();
  }
}
function focustobirthdate(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('birthdate').focus();
  }
}

function focustofathername(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('fathername').focus();
  }
}
function focustonomineerel(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('nomineerelation').focus();
  }
}
function focustonomineename(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('nomineename').focus();
  }
}
function focustonomineebday(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('nomineebirthdate').focus();
  }
}
function focustopfno(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('pfno').focus();
  }
}
function focustoesino(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('esino').focus();
  }
}
function focustogratuityno(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('gratuityno').focus();
  }
}
function focustodispensary(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('dispensary').focus();
  }
}
function focustobankname(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('bankname').focus();
  }
}
function focustoaccno(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('accountno').focus();
  }
}
function focustouan(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('uan').disabled=false;
    document.getElementById('uan').focus();
  }
}
function focustobankbranch(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('bankbranch').disabled=false;
    document.getElementById('bankbranch').focus();
  }
}
function focustoifsccode(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('ifsc').disabled=false;
    document.getElementById('ifsc').focus();
  }
}
function focustoaadhar(kevent)
{
  if(kevent.keyCode == 13)
  {
    document.getElementById('aadhar').disabled=false;
    document.getElementById('aadhar').focus();
  }
}
function focustoopeningML(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('openingml').focus();
  }
}
function focustoopeningCL(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('openingcl').focus();
  }
}
function focustocreditedPL(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('creditedpl').focus();
  }
}
function focustocreditedML(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('creditedml').focus();
  }
}
function focustocreditedCL(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('creditedcl').focus();
  }
}
function focustoenjoyedPL(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('enjoyedpl').focus();
  }
}
function focustoenjoyedML(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('enjoyedml').focus();
  }
}
function focustoenjoyedCL(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('enjoyedcl').focus();
  }
}
function focustoopeningpl(kevent)
{
  if(kevent.keyCode == 13)
  {

    document.getElementById('openingpl').focus();
  }
}