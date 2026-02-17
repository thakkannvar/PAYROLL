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
         document.getElementById('branchname').value=field[0].trim();
         //alert(field[0]);
         document.getElementById('empid').value=field[1];
         document.getElementById('empname').value=field[2];
         document.getElementById('daysinmonth').value=field[3];
         document.getElementById('staffworker').value=field[4];
         document.getElementById('basic').value=field[5];
         document.getElementById('da').value=field[6];
         document.getElementById('present').value=field[7];
         document.getElementById('absent').value=field[8];
         document.getElementById('weeklyholiday').value=field[9];
         document.getElementById('pl').value=field[10];
         document.getElementById('ml').value=field[11];
         document.getElementById('cl').value=field[12];
         document.getElementById('attenallown').value=field[14];
         document.getElementById('prodallown').value=field[15];
         document.getElementById('convallown').value=field[16];
         document.getElementById('spallown').value=field[17];
         document.getElementById('teaallown').value=field[18];
         document.getElementById('medicalallown').value=field[19];
         document.getElementById('otherallown').value=field[20];
         document.getElementById('totalallowance').value=parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('grossdips').value=parseFloat(field[5])+parseFloat(field[6])+parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('jdate').value=field[47];
        // salaryhistory();
        }
	  if(fromFunction=='bottomrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         document.getElementById('branchname').value=field[0].trim();
         document.getElementById('empid').value=field[1];
         document.getElementById('empname').value=field[2];
         document.getElementById('daysinmonth').value=field[3];
         document.getElementById('staffworker').value=field[4];
         document.getElementById('basic').value=field[5];
         document.getElementById('da').value=field[6];
         document.getElementById('present').value=field[7];
         document.getElementById('absent').value=field[8];
         document.getElementById('weeklyholiday').value=field[9];
         document.getElementById('pl').value=field[10];
         document.getElementById('ml').value=field[11];
         document.getElementById('cl').value=field[12];
         document.getElementById('attenallown').value=field[14];
         document.getElementById('prodallown').value=field[15];
         document.getElementById('convallown').value=field[16];
         document.getElementById('spallown').value=field[17];
         document.getElementById('teaallown').value=field[18];
         document.getElementById('medicalallown').value=field[19];
         document.getElementById('otherallown').value=field[20];
         document.getElementById('totalallowance').value=parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('grossdips').value=parseFloat(field[5])+parseFloat(field[6])+parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('jdate').value=field[46];
        // salaryhistory();
        }
	  if(fromFunction=='previousrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         if(field[41] > 0)
         {
         document.getElementById('branchname').value=field[0].trim();
         document.getElementById('empid').value=field[1];
         document.getElementById('empname').value=field[2];
         document.getElementById('daysinmonth').value=field[3];
         document.getElementById('staffworker').value=field[4];
         document.getElementById('basic').value=field[5];
         document.getElementById('da').value=field[6];
         document.getElementById('present').value=field[7];
         document.getElementById('absent').value=field[8];
         document.getElementById('weeklyholiday').value=field[9];
         document.getElementById('pl').value=field[10];
         document.getElementById('ml').value=field[11];
         document.getElementById('cl').value=field[12];
         document.getElementById('attenallown').value=field[14];
         document.getElementById('prodallown').value=field[15];
         document.getElementById('convallown').value=field[16];
         document.getElementById('spallown').value=field[17];
         document.getElementById('teaallown').value=field[18];
         document.getElementById('medicalallown').value=field[19];
         document.getElementById('otherallown').value=field[20];
         document.getElementById('totalallowance').value=parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('grossdips').value=parseFloat(field[6])+parseFloat(field[5])+parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('jdate').value=field[47];
         }
         else
         {
              document.getElementById('previous').disabled=true;
              document.getElementById('previous').className='btn';
         }
        // salaryhistory();
        }
	  if(fromFunction=='nextrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         if(field[41] > 0)
         {
         document.getElementById('branchname').value=field[0].trim();
         document.getElementById('empid').value=field[1];
         document.getElementById('empname').value=field[2];
         document.getElementById('daysinmonth').value=field[3];
         document.getElementById('staffworker').value=field[4];
         document.getElementById('basic').value=field[5];
         document.getElementById('da').value=field[6];
         document.getElementById('present').value=field[7];
         document.getElementById('absent').value=field[8];
         document.getElementById('weeklyholiday').value=field[9];
         document.getElementById('pl').value=field[10];
         document.getElementById('ml').value=field[11];
         document.getElementById('cl').value=field[12];
         document.getElementById('attenallown').value=field[14];
         document.getElementById('prodallown').value=field[15];
         document.getElementById('convallown').value=field[16];
         document.getElementById('spallown').value=field[17];
         document.getElementById('teaallown').value=field[18];
         document.getElementById('medicalallown').value=field[19];
         document.getElementById('otherallown').value=field[20];
         document.getElementById('totalallowance').value=parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('grossdips').value=parseFloat(field[5])+parseFloat(field[6])+parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('jdate').value=field[47];
         }
         else
         {
              document.getElementById('next').disabled=true;
              document.getElementById('next').className='btn';
         }
         //salaryhistory();
        }
	  if(fromFunction=='loadlocate')
        {
           //alert(str);
         var field=str.split("<###>");
         document.getElementById('branchname').value=field[0].trim();
         document.getElementById('empid').value=field[1];
         document.getElementById('empname').value=field[2];
         document.getElementById('daysinmonth').value=field[3];
         document.getElementById('staffworker').value=field[4];
         document.getElementById('basic').value=field[5];
         document.getElementById('da').value=field[6];
         document.getElementById('present').value=field[7];
         document.getElementById('absent').value=field[8];
         document.getElementById('weeklyholiday').value=field[9];
         document.getElementById('pl').value=field[10];
         document.getElementById('ml').value=field[11];
         document.getElementById('cl').value=field[12];
         document.getElementById('attenallown').value=field[14];
         document.getElementById('prodallown').value=field[15];
         document.getElementById('convallown').value=field[16];
         document.getElementById('spallown').value=field[17];
         document.getElementById('teaallown').value=field[18];
         document.getElementById('medicalallown').value=field[19];
         document.getElementById('otherallown').value=field[20];
         document.getElementById('totalallowance').value=parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('grossdips').value=parseFloat(field[5])+parseFloat(field[6])+parseFloat(field[14])+parseFloat(field[15])+parseFloat(field[16])+parseFloat(field[17])+parseFloat(field[18])+parseFloat(field[19])+parseFloat(field[20]);
         document.getElementById('jdate').value=field[46];
         document.getElementById("locatediv").style.display="none";
         //salaryhistory();
        }
	  if(fromFunction=='savedetails')
        {
         alert(str);
         document.getElementById('basic').disabled=true;
         document.getElementById('da').disabled=true;
         document.getElementById('attenallown').disabled=true;
         document.getElementById('prodallown').disabled=true;
         document.getElementById('convallown').disabled=true;
         document.getElementById('spallown').disabled=true;
         document.getElementById('teaallown').disabled=true;
         document.getElementById('medicalallown').disabled=true;
         document.getElementById('otherallown').disabled=true;

         document.getElementById('edit').disabled=false;
         document.getElementById('edit').className='btn btn-primary';

         document.getElementById('save').disabled=true;
         document.getElementById('save').className='btn';
        }
        if(fromFunction=='salaryhistory')
        {
         //alert(str);
         document.getElementById('employeedetails').innerHTML=str;
        }
}
function locatediv_close()
{
  $('body').keypress(function(e)
  {
   // alert(e.which);
    if(e.which == 0){
        // Close my modal window
       // alert("keycode == 0");
       document.getElementById("locatediv").style.display="none";

    }
   });
}
function toprecord()
{
    //var status=document.getElementById('hidden_status').value;
    document.getElementById('next').disabled=false;
    document.getElementById('next').className='btn btn-primary';
    var url="salaryincrement_ajax.php?sn=1&oper=toprecord";
    postRequest1(url,"toprecord");
}
function bottomrecord()
{
    //var status=document.getElementById('hidden_status').value;
    document.getElementById('previous').disabled=false;
    document.getElementById('previous').className='btn btn-primary';
    var url="salaryincrement_ajax.php?sn=1&oper=bottomrecord";
    postRequest1(url,"bottomrecord");
}
function previousrecord()
{
    //var status=document.getElementById('hidden_status').value;
    var empid=document.getElementById('empid').value;
    document.getElementById('next').disabled=false;
    document.getElementById('next').className='btn btn-primary';
    var url="salaryincrement_ajax.php?sn=1&oper=previousrecord&empid="+empid;
    postRequest1(url,"previousrecord");
}
function nextrecord()
{
    //var status=document.getElementById('hidden_status').value;
    var empid=document.getElementById('empid').value;
    document.getElementById('previous').disabled=false;
    document.getElementById('previous').className='btn btn-primary';
    var url="salaryincrement_ajax.php?sn=1&oper=nextrecord&empid="+empid;
    postRequest1(url,"nextrecord");
}
function locate()
{
  document.getElementById("locatediv").style.display="block";
  document.getElementById("locateid").focus();
}
function loadlocate(kevent)
{
  if(kevent.keyCode==13)
  {
      var locateid = document.getElementById("locateid").value;
      var url="salaryincrement_ajax.php?sn=1&oper=loadlocate&locateid="+locateid;
	  //alert(url);
      postRequest1(url,"loadlocate");
  }
}
function focustonext(kevent,id)
{
      var otherpmtdeduct = document.getElementById("otherpmtdeduct").value-0;
      var mobcharges = document.getElementById("mobcharges").value-0;
      var loandeductamt = document.getElementById("loandeductamt").value-0;
      var tiffindeductamt = document.getElementById("tiffindeductamt").value-0;
      var total=otherpmtdeduct + mobcharges + loandeductamt + tiffindeductamt;
      document.getElementById("otherdeduction").value=total;
      // document.getElementById("licdeduction").focus();
   if(id=='tiffindeductamt' && kevent.keyCode==13)
   {
    document.getElementById("deductionsdiv").style.display="none";
   }
    if(kevent.keyCode==13 && id=='otherpmtdeduct')
   {        
    document.getElementById("mobcharges").focus();
   }
   else if(kevent.keyCode==13 && id=='mobcharges')
   {        
    document.getElementById("loandeductamt").focus();
   }
   else if(kevent.keyCode==13 && id=='loandeductamt')
   {        
    document.getElementById("tiffindeductamt").focus();
   }
}
function isnum(evt)
{
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46 && charCode!=13)
    {
        alert('Please enter a numeric value.');
        return false;
    }

}
function openotherdeduction() 
{
    document.getElementById("deductionsdiv").style.display="block";
    document.getElementById("otherpmtdeduct").focus();
}
function closeotherdeductions() 
{
    document.getElementById("deductionsdiv").style.display="none";
}
function savedetails()
{
     var basic= document.getElementById('basic').value;
     var da= document.getElementById('da').value;
     var attenallown= document.getElementById('attenallown').value;
     var prodallown= document.getElementById('prodallown').value;
     var convallown= document.getElementById('convallown').value;
     var spallown= document.getElementById('spallown').value;
     var teaallown= document.getElementById('teaallown').value;
     var medicalallown= document.getElementById('medicalallown').value;
     var otherallown= document.getElementById('otherallown').value;

     var empid= document.getElementById('empid').value;
     var status= document.getElementById('hidden_status').value;

     var url="salaryincrement_ajax.php?sn=1&oper=savedetails&basic="+basic+"&da="+da+"&attenallown="+attenallown+"&prodallown="+prodallown+"&convallown="+convallown+"&spallown="+spallown+"&teaallown="+teaallown+"&medicalallown="+medicalallown+"&otherallown="+otherallown+"&empid="+empid+"&status="+status;
     //alert(url);
     postRequest1(url,"savedetails");
}
function editdetails()
{
 document.getElementById('basic').disabled=false;
 document.getElementById('da').disabled=false;
 document.getElementById('attenallown').disabled=false;
 document.getElementById('prodallown').disabled=false;
 document.getElementById('convallown').disabled=false;
 document.getElementById('spallown').disabled=false;
 document.getElementById('teaallown').disabled=false;
 document.getElementById('medicalallown').disabled=false;
 document.getElementById('otherallown').disabled=false;
       //alert('here');
 document.getElementById('save').disabled=false;
 document.getElementById('save').className='btn btn-primary1';
 document.getElementById('edit').disabled=true;
 document.getElementById('edit').className='btn';
}
function isnumeric(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('arrears').value="";
        document.getElementById('arrears').focus();
		return false;
	}

}

function focustolocate(kevent)
{
  if(kevent.keyCode == 40)
  {
    document.getElementById('locateid').focus();
  }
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

function salaryhistory()
{
   var empid= document.getElementById('empid').value;
   var status= document.getElementById('hidden_status').value;
   var url="salaryincrement_ajax.php?oper=salaryhistory&empid="+empid+"&status="+status;
   postRequest1(url,"salaryhistory");
}
function allowance()
{
  document.getElementById("allowancediv").style.display="block";
  document.getElementById("attenallown").focus();
  //document.getElementById("divhalfyearly").style.display="none";
}
function closeallowancediv()
{
   document.getElementById("allowancediv").style.display="none";
}
function focustonext(kevent,id)
{
      var attenallown = document.getElementById("attenallown").value-0;
      var prodallown = document.getElementById("prodallown").value-0;
      var convallown = document.getElementById("convallown").value-0;
      var spallown = document.getElementById("spallown").value-0;
      var teaallown = document.getElementById("teaallown").value-0;
      var medicalallown = document.getElementById("medicalallown").value-0;
      var otherallown = document.getElementById("otherallown").value-0;
      var total=attenallown + prodallown + convallown + spallown + teaallown + medicalallown + otherallown;
      document.getElementById("totalallowance").value=total;
      // document.getElementById("licdeduction").focus();
   if(id=='otherallown' && kevent.keyCode==13)
   {
    document.getElementById("allowancediv").style.display="none";
   }
    if(kevent.keyCode==13 && id=='attenallown')
   {        
    document.getElementById("prodallown").focus();
   }
   else if(kevent.keyCode==13 && id=='prodallown')
   {        
    document.getElementById("convallown").focus();
   }
   else if(kevent.keyCode==13 && id=='convallown')
   {        
    document.getElementById("spallown").focus();
   }
   else if(kevent.keyCode==13 && id=='spallown')
   {        
    document.getElementById("teaallown").focus();
   }
   else if(kevent.keyCode==13 && id=='teaallown')
   {        
    document.getElementById("medicalallown").focus();
   }
   else if(kevent.keyCode==13 && id=='medicalallown')
   {        
    document.getElementById("otherallown").focus();
   }
}