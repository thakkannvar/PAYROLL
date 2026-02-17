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
         document.getElementById('branchname').value=field[0];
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
         document.getElementById('arrears').value=field[13];
         document.getElementById('attnalown').value=field[14];
         document.getElementById('prodalown').value=field[15];
         document.getElementById('convalown').value=field[16];
         document.getElementById('spalown').value=field[17];
         document.getElementById('teaalown').value=field[18];
         document.getElementById('medicalalown').value=field[19];
         document.getElementById('otheralown').value=field[20];
         document.getElementById('advopbal').value=field[21];
         document.getElementById('advdeduction').value=field[22];
         document.getElementById('otherdeduction').value=field[23];
         document.getElementById('licdeduction').value=field[24];
         document.getElementById('pf').value=field[25];
         document.getElementById('esi').value=field[26];
         document.getElementById('rdamount').value=field[27];
         document.getElementById('tdsdeduction').value=field[28];
         document.getElementById('proftax').value=field[29];
         document.getElementById('paymentadjustment').value=field[30];
         document.getElementById('otworked').value=field[31];
         document.getElementById('otamount').value=field[32];
         document.getElementById('latedoublehrs').value=field[33];
         document.getElementById('latedoubleamount').value=field[34];
         document.getElementById('latesinglehrs').value=field[35];
         document.getElementById('latesingleamount').value=field[36];
         document.getElementById('grossamount').value=field[37];
         document.getElementById('netpayment').value=field[38];
         document.getElementById('totaladdition').value=field[39];
         document.getElementById('totaldeduction').value=field[40];
         document.getElementById('arrears_2').value=field[41];
         var changesmade=field[42];
             if(changesmade!='')
             {
                //alert(changesmade);
             }
         document.getElementById('otherpmtdeduct').value=field[43];
         document.getElementById('mobcharges').value=field[44];
         document.getElementById('loandeductamt').value=field[45];
         document.getElementById('tiffindeductamt').value=field[46];
        }
	  if(fromFunction=='bottomrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         document.getElementById('branchname').value=field[0];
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
         document.getElementById('arrears').value=field[13];
         document.getElementById('attnalown').value=field[14];
         document.getElementById('prodalown').value=field[15];
         document.getElementById('convalown').value=field[16];
         document.getElementById('spalown').value=field[17];
         document.getElementById('teaalown').value=field[18];
         document.getElementById('medicalalown').value=field[19];
         document.getElementById('otheralown').value=field[20];
         document.getElementById('advopbal').value=field[21];
         document.getElementById('advdeduction').value=field[22];
         document.getElementById('otherdeduction').value=field[23];
         document.getElementById('licdeduction').value=field[24];
         document.getElementById('pf').value=field[25];
         document.getElementById('esi').value=field[26];
         document.getElementById('rdamount').value=field[27];
         document.getElementById('tdsdeduction').value=field[28];
         document.getElementById('proftax').value=field[29];
         document.getElementById('paymentadjustment').value=field[30];
         document.getElementById('otworked').value=field[31];
         document.getElementById('otamount').value=field[32];
         document.getElementById('latedoublehrs').value=field[33];
         document.getElementById('latedoubleamount').value=field[34];
         document.getElementById('latesinglehrs').value=field[35];
         document.getElementById('latesingleamount').value=field[36];
         document.getElementById('grossamount').value=field[37];
         document.getElementById('netpayment').value=field[38];
         document.getElementById('totaladdition').value=field[39];
         document.getElementById('totaldeduction').value=field[40];
         document.getElementById('arrears_2').value=field[41];
         document.getElementById('otherpmtdeduct').value=field[42];
         document.getElementById('mobcharges').value=field[43];
         document.getElementById('loandeductamt').value=field[44];
         document.getElementById('tiffindeductamt').value=field[45];
        }
	  if(fromFunction=='previousrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         if(field[41] > 0)
         {
         document.getElementById('branchname').value=field[0];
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
         document.getElementById('arrears').value=field[13];
         document.getElementById('attnalown').value=field[14];
         document.getElementById('prodalown').value=field[15];
         document.getElementById('convalown').value=field[16];
         document.getElementById('spalown').value=field[17];
         document.getElementById('teaalown').value=field[18];
         document.getElementById('medicalalown').value=field[19];
         document.getElementById('otheralown').value=field[20];
         document.getElementById('advopbal').value=field[21];
         document.getElementById('advdeduction').value=field[22];
         document.getElementById('otherdeduction').value=field[23];
         document.getElementById('licdeduction').value=field[24];
         document.getElementById('pf').value=field[25];
         document.getElementById('esi').value=field[26];
         document.getElementById('rdamount').value=field[27];
         document.getElementById('tdsdeduction').value=field[28];
         document.getElementById('proftax').value=field[29];
         document.getElementById('paymentadjustment').value=field[30];
         document.getElementById('otworked').value=field[31];
         document.getElementById('otamount').value=field[32];
         document.getElementById('latedoublehrs').value=field[33];
         document.getElementById('latedoubleamount').value=field[34];
         document.getElementById('latesinglehrs').value=field[35];
         document.getElementById('latesingleamount').value=field[36];
         document.getElementById('grossamount').value=field[37];
         document.getElementById('netpayment').value=field[38];
         document.getElementById('totaladdition').value=field[39];
         document.getElementById('totaldeduction').value=field[40];
         document.getElementById('arrears_2').value=field[42];
         document.getElementById('otherpmtdeduct').value=field[43];
         document.getElementById('mobcharges').value=field[44];
         document.getElementById('loandeductamt').value=field[45];
         document.getElementById('tiffindeductamt').value=field[46];
         }
         else
         {
              document.getElementById('previous').disabled=true;
              document.getElementById('previous').className='btn';
         }
        }
	  if(fromFunction=='nextrecord')
        {
           //alert(str);
         var field=str.split("<###>");
         if(field[41] > 0)
         {
         document.getElementById('branchname').value=field[0];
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
         document.getElementById('arrears').value=field[13];
         document.getElementById('attnalown').value=field[14];
         document.getElementById('prodalown').value=field[15];
         document.getElementById('convalown').value=field[16];
         document.getElementById('spalown').value=field[17];
         document.getElementById('teaalown').value=field[18];
         document.getElementById('medicalalown').value=field[19];
         document.getElementById('otheralown').value=field[20];
         document.getElementById('advopbal').value=field[21];
         document.getElementById('advdeduction').value=field[22];
         document.getElementById('otherdeduction').value=field[23];
         document.getElementById('licdeduction').value=field[24];
         document.getElementById('pf').value=field[25];
         document.getElementById('esi').value=field[26];
         document.getElementById('rdamount').value=field[27];
         document.getElementById('tdsdeduction').value=field[28];
         document.getElementById('proftax').value=field[29];
         document.getElementById('paymentadjustment').value=field[30];
         document.getElementById('otworked').value=field[31];
         document.getElementById('otamount').value=field[32];
         document.getElementById('latedoublehrs').value=field[33];
         document.getElementById('latedoubleamount').value=field[34];
         document.getElementById('latesinglehrs').value=field[35];
         document.getElementById('latesingleamount').value=field[36];
         document.getElementById('grossamount').value=field[37];
         document.getElementById('netpayment').value=field[38];
         document.getElementById('totaladdition').value=field[39];
         document.getElementById('totaldeduction').value=field[40];
         document.getElementById('arrears_2').value=field[42];
         document.getElementById('otherpmtdeduct').value=field[43];
         document.getElementById('mobcharges').value=field[44];
         document.getElementById('loandeductamt').value=field[45];
         document.getElementById('tiffindeductamt').value=field[46];
         }
         else
         {
              document.getElementById('next').disabled=true;
              document.getElementById('next').className='btn';
         }
        }
	  if(fromFunction=='loadlocate')
        {
           //alert(str);
         var field=str.split("<###>");
         document.getElementById('branchname').value=field[0];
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
         document.getElementById('arrears').value=field[13];
         document.getElementById('attnalown').value=field[14];
         document.getElementById('prodalown').value=field[15];
         document.getElementById('convalown').value=field[16];
         document.getElementById('spalown').value=field[17];
         document.getElementById('teaalown').value=field[18];
         document.getElementById('medicalalown').value=field[19];
         document.getElementById('otheralown').value=field[20];
         document.getElementById('advopbal').value=field[21];
         document.getElementById('advdeduction').value=field[22];
         document.getElementById('otherdeduction').value=field[23];
         document.getElementById('licdeduction').value=field[24];
         document.getElementById('pf').value=field[25];
         document.getElementById('esi').value=field[26];
         document.getElementById('rdamount').value=field[27];
         document.getElementById('tdsdeduction').value=field[28];
         document.getElementById('proftax').value=field[29];
         document.getElementById('paymentadjustment').value=field[30];
         document.getElementById('otworked').value=field[31];
         document.getElementById('otamount').value=field[32];
         document.getElementById('latedoublehrs').value=field[33];
         document.getElementById('latedoubleamount').value=field[34];
         document.getElementById('latesinglehrs').value=field[35];
         document.getElementById('latesingleamount').value=field[36];
         document.getElementById('grossamount').value=field[37];
         document.getElementById('netpayment').value=field[38];
         document.getElementById('totaladdition').value=field[39];
         document.getElementById('totaldeduction').value=field[40];
         document.getElementById('arrears_2').value=field[41];
         document.getElementById('otherpmtdeduct').value=field[42];
         document.getElementById('mobcharges').value=field[43];
         document.getElementById('loandeductamt').value=field[44];
         document.getElementById('tiffindeductamt').value=field[45];
         document.getElementById("locatediv").style.display="none";
        }
	  if(fromFunction=='savedetails')
        {
         alert(str);
         document.getElementById('arrears').disabled=true;
         document.getElementById('advdeduction').disabled=true;
         document.getElementById('otherpmtdeduct').disabled=true;
         document.getElementById('mobcharges').disabled=true;
         document.getElementById('loandeductamt').disabled=true;
         document.getElementById('tiffindeductamt').disabled=true;
         document.getElementById('licdeduction').disabled=true;
         document.getElementById('rdamount').disabled=true;
         document.getElementById('tdsdeduction').disabled=true;
         document.getElementById('paymentadjustment').disabled=true;

         document.getElementById('edit').disabled=false;
         document.getElementById('edit').className='btn btn-primary';

         document.getElementById('save').disabled=true;
         document.getElementById('save').className='btn';
        }
}
/*function locatediv_close()
{
  $('body').keypress(function(e){
   // alert(e.which);
    if(e.which == 0){
        // Close my modal window
       // alert("keycode == 0");
       document.getElementById("locatediv").style.display="none";

    }
});
}*/
function toprecord()
{
    //var status=document.getElementById('hidden_status').value;
    document.getElementById('next').disabled=false;
    document.getElementById('next').className='btn btn-primary';
    var url="monthlydata_ajax.php?sn=1&oper=toprecord";
    postRequest1(url,"toprecord");
}
function bottomrecord()
{
    //var status=document.getElementById('hidden_status').value;
    document.getElementById('previous').disabled=false;
    document.getElementById('previous').className='btn btn-primary';
    var url="monthlydata_ajax.php?sn=1&oper=bottomrecord";
    postRequest1(url,"bottomrecord");
}
function previousrecord()
{
    //var status=document.getElementById('hidden_status').value;
    var empid=document.getElementById('empid').value;
    document.getElementById('next').disabled=false;
    document.getElementById('next').className='btn btn-primary';
    var url="monthlydata_ajax.php?sn=1&oper=previousrecord&empid="+empid;
    postRequest1(url,"previousrecord");
}
function nextrecord()
{
    //var status=document.getElementById('hidden_status').value;
    var empid=document.getElementById('empid').value;
    document.getElementById('previous').disabled=false;
    document.getElementById('previous').className='btn btn-primary';
    var url="monthlydata_ajax.php?sn=1&oper=nextrecord&empid="+empid;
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
      var url="monthlydata_ajax.php?sn=1&oper=loadlocate&locateid="+locateid;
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
     var arrears= document.getElementById('arrears').value;
     var advdeduction= document.getElementById('advdeduction').value;
     var otherdeduction= document.getElementById('otherdeduction').value;
     var otherpmtdeduct= document.getElementById('otherpmtdeduct').value;
     var mobcharges= document.getElementById('mobcharges').value;
     var loandeductamt= document.getElementById('loandeductamt').value;
     var tiffindeductamt= document.getElementById('tiffindeductamt').value;
     var licdeduction= document.getElementById('licdeduction').value;
     var rdamount= document.getElementById('rdamount').value;
     var tdsdeduction= document.getElementById('tdsdeduction').value;
     var paymentadjustment= document.getElementById('paymentadjustment').value;

     var totaladdition= document.getElementById('totaladdition').value;
     var totaldeduction= document.getElementById('totaldeduction').value;

     var empid= document.getElementById('empid').value;
     var status= document.getElementById('hidden_status').value;
     var arrears_2= document.getElementById('arrears_2').value;

     var url="monthlydata_ajax.php?sn=1&oper=savedetails&arrears="+arrears+"&advdeduction="+advdeduction+"&otherdeduction="+otherdeduction+"&licdeduction="+licdeduction+"&rdamount="+rdamount+"&tdsdeduction="+tdsdeduction+"&paymentadjustment="+paymentadjustment+"&empid="+empid+"&status="+status+"&totaladdition="+totaladdition+"&totaldeduction="+totaldeduction+"&arrears_2="+arrears_2+"&otherpmtdeduct="+otherpmtdeduct+"&mobcharges="+mobcharges+"&loandeductamt="+loandeductamt+"&tiffindeductamt="+tiffindeductamt;
     //alert(url);
     postRequest1(url,"savedetails");
}
function editdetails()
{
 document.getElementById('arrears').disabled=false;
 document.getElementById('advdeduction').disabled=false;
 // document.getElementById('otherdeduction').disabled=false;
 document.getElementById('otherpmtdeduct').disabled=false;
 document.getElementById('mobcharges').disabled=false;
 document.getElementById('loandeductamt').disabled=false;
 document.getElementById('tiffindeductamt').disabled=false;
 document.getElementById('licdeduction').disabled=false;
 document.getElementById('rdamount').disabled=false;
 document.getElementById('tdsdeduction').disabled=false;
 document.getElementById('paymentadjustment').disabled=false;
 document.getElementById('arrears_2').disabled=false;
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
function addarrear()
{
  var arrears= document.getElementById('arrears').value;

  var totaladdition= document.getElementById('totaladdition').value;
  if(totaladdition!="")
  {
    var totaladdition = parseInt(totaladdition);
  }

  if(arrears=="")
  {
    arrears=0;
  }
  else
  {
    var arrears = parseInt(arrears);
  }

  var varadd= totaladdition + arrears;
  document.getElementById('totaladdition').value=varadd;
}
function isnumadvdeduction(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('advdeduction').value="";
        document.getElementById('advdeduction').focus();
		return false;
	}

}
function advancededuction()
{
  var advdeduction= document.getElementById('advdeduction').value;
  var totaldeduction= document.getElementById('totaldeduction').value;
  if(totaldeduction!="")
  {
    var totaldeduction = parseInt(totaldeduction);
  }

  if(advdeduction=="")
  {
    advdeduction=0;
  }
  else
  {
    var advdeduction = parseInt(advdeduction);
  }
  var varadvadd= totaldeduction + advdeduction;
  document.getElementById('totaldeduction').value=varadvadd;
}
function isnumotherdeduction(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('otherdeduction').value="";
        document.getElementById('otherdeduction').focus();
		return false;
	}

}
function otherdeductions()
{
  var otherdeduction= document.getElementById('otherdeduction').value;
  var totaldeduction= document.getElementById('totaldeduction').value;
  if(totaldeduction!="")
  {
    var totaldeduction = parseInt(totaldeduction);
  }

  if(otherdeduction=="")
  {
    otherdeduction=0;
  }
  else
  {
    var otherdeduction = parseInt(otherdeduction);
  }
  var varotheradd= totaldeduction + otherdeduction;
  document.getElementById('totaldeduction').value=varotheradd;
}
function isnumlic(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('licdeduction').value="";
        document.getElementById('licdeduction').focus();
		return false;
	}

}
function licdeductions()
{
  var licdeduction= document.getElementById('licdeduction').value;
  var totaldeduction= document.getElementById('totaldeduction').value;
  if(totaldeduction!="")
  {
    var totaldeduction = parseInt(totaldeduction);
  }

  if(licdeduction=="")
  {
    licdeduction=0;
  }
  else
  {
    var licdeduction = parseInt(licdeduction);
  }
  var varlicadd= totaldeduction + licdeduction;
  document.getElementById('totaldeduction').value=varlicadd;
}
function isnumrdamt(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('rdamount').value="";
        document.getElementById('rdamount').focus();
		return false;
	}

}
function rddeduction()
{
  var rdamount= document.getElementById('rdamount').value;
  var totaldeduction= document.getElementById('totaldeduction').value;
  if(totaldeduction!="")
  {
    var totaldeduction = parseInt(totaldeduction);
  }

  if(rdamount=="")
  {
    rdamount=0;
  }
  else
  {
    var rdamount = parseInt(rdamount);
  }
  var varrdadd= totaldeduction + rdamount;
  document.getElementById('totaldeduction').value=varrdadd;
}
function isnumtds(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('tdsdeduction').value="";
        document.getElementById('tdsdeduction').focus();
		return false;
	}

}
function tdsdeductions()
{
  var tdsdeduction= document.getElementById('tdsdeduction').value;
  var totaldeduction= document.getElementById('totaldeduction').value;
  if(totaldeduction!="")
  {
    var totaldeduction = parseInt(totaldeduction);
  }

  if(tdsdeduction=="")
  {
    tdsdeduction=0;
  }
  else
  {
    var tdsdeduction = parseInt(tdsdeduction);
  }
  var vartdsadd= totaldeduction + tdsdeduction;
  document.getElementById('totaldeduction').value=vartdsadd;
}
function isnumpay(evt)
{
	var charCode = (evt.which) ? evt.which : evt.keyCode
	if((charCode < 48 || charCode > 57) && charCode != 43 && charCode != 45 && charCode != 47 && charCode != 8 && charCode != 46)
	{
		alert('Please enter a numeric value.');
        document.getElementById('paymentadjustment').value="";
        document.getElementById('paymentadjustment').focus();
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


