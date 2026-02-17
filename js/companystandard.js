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
        if(fromFunction=='setfield')
        {
            //alert(str);
            var a=str.split("--");
            document.getElementById('serial').value=a[0];
            document.getElementById('company').value=a[1];
            document.getElementById('branch').value=a[2];
            document.getElementById('pf').value=a[3];
            document.getElementById('esi').value=a[4];
            document.getElementById('pfslabamt').value=a[5];
            document.getElementById('esislabamt').value=a[6];
            document.getElementById('pfacno1').value=a[7];
            document.getElementById('fpfacno10').value=a[8];
            document.getElementById('esi1').value=a[9];
            document.getElementById('gratuity').value=a[10];
            document.getElementById('adminacno2').value=a[11];
            document.getElementById('edliacno22').value=a[12];
            document.getElementById('inspacno21').value=a[13];
            document.getElementById('bonus').value=a[14];
            document.getElementById('overtime').value=a[15];
            document.getElementById('latehours').value=a[16];
            document.getElementById('edliamt').value=a[17];
            document.getElementById('edlidate').value=a[18];
            document.getElementById('edlibalance').value=a[19];
            document.getElementById('edlibaldate').value=a[20];
            document.getElementById('fdate').value=a[21];
            document.getElementById('tdate').value=a[22];
        }
    	  if(fromFunction=='adddetails')
            {
                document.getElementById('serial').value=str;
                document.getElementById('company').value="";
                document.getElementById('company').focus();
            }
          if(fromFunction=='savedetails')
          {
            alert(str);
            window.location.href="companystandard.php";
          }
}
function setfield(branch)
{
	   var str=branch.split("--");
	   //alert(str[0]);
	   //alert(str[1]);
	   //return false;
      var url="companystandard_ajax.php?sn=1&oper=setfield&branch="+str[0]+"&id="+str[1];
      postRequest1(url,"setfield");
}
function loadcompany(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 220,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});
}
function loadbranch(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 220,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});
}
function adddetails()
{
  /*to enable all the inputs */
    var inputs = document.getElementsByTagName("input");
    for (var i = 0; i < inputs.length; i++) {
    	inputs[i].disabled = false;
    }
    var inputs = document.getElementsByTagName("input");
    for (var i = 0; i < inputs.length; i++) {
    	inputs[i].value = "";
    }

    document.getElementById('serial').disabled=true;
    document.getElementById('selectbranch').disabled=true;
    document.getElementById('new').disabled=true;
    document.getElementById('new').className='btn';
    document.getElementById('new').value='Add New';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('edit').value='Edit';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';
    document.getElementById('close').value='Close';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('save').value='Save';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('cancel').value='Cancel';

    var url="companystandard_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var serial = document.getElementById("serial").value;
  var company = document.getElementById("company").value;
  if(company=="")
  {
    alert("Please enter company name");
    document.getElementById("company").focus();
    return false;
  }
  var branch = document.getElementById("branch").value;
  if(branch=="")
  {
    alert("Please enter branch name");
    document.getElementById("branch").focus();
    return false;
  }
  var pf = document.getElementById("pf").value;
  if(pf=="")
  {
    alert("Please enter PF");
    document.getElementById("pf").focus();
    return false;
  }
  var esi = document.getElementById("esi").value;
  if(esi=="")
  {
    alert("Please enter ESI");
    document.getElementById("esi").focus();
    return false;
  }
  var pfslabamt = document.getElementById("pfslabamt").value;
  if(pfslabamt=="")
  {
    alert("Please enter PF slab");
    document.getElementById("pfslabamt").focus();
    return false;
  }
  var esislabamt = document.getElementById("esislabamt").value;
  if(esislabamt=="")
  {
    alert("Please enter ESI slab");
    document.getElementById("esislabamt").focus();
    return false;
  }
  var pfacno1 = document.getElementById("pfacno1").value;
  if(pfacno1=="")
  {
    alert("Please enter PF A/C No.1");
    document.getElementById("pfacno1").focus();
    return false;
  }
  var fpfacno10 = document.getElementById("fpfacno10").value;
  if(fpfacno10=="")
  {
    alert("Please enter PF A/C No.10");
    document.getElementById("fpfacno10").focus();
    return false;
  }
  var esi1 = document.getElementById("esi1").value;
  if(esi1=="")
  {
    alert("Please enter ESI-1(%)");
    document.getElementById("esi1").focus();
    return false;
  }
  var gratuity = document.getElementById("gratuity").value;
  if(gratuity=="")
  {
    alert("Please enter Gratuity");
    document.getElementById("gratuity").focus();
    return false;
  }
  var adminacno2 = document.getElementById("adminacno2").value;
  if(adminacno2=="")
  {
    alert("Please enter ADMIN A/C No.2 amount");
    document.getElementById("adminacno2").focus();
    return false;
  }
  var inspacno21 = document.getElementById("inspacno21").value;
  if(inspacno21=="")
  {
    alert("Please enter INSP A/C No.2 amount");
    document.getElementById("inspacno21").focus();
    return false;
  }
  var edliacno22 = document.getElementById("edliacno22").value;
  if(edliacno22=="")
  {
    alert("Please enter EDLI A/C No.2 amount");
    document.getElementById("edliacno22").focus();
    return false;
  }
  var overtime = document.getElementById("overtime").value;
  if(overtime=="")
  {
    alert("Please enter over time");
    document.getElementById("overtime").focus();
    return false;
  }
  var latehours = document.getElementById("latehours").value;
  if(latehours=="")
  {
    alert("Please enter late hours deduction");
    document.getElementById("latehours").focus();
    return false;
  }
  var bonus = document.getElementById("bonus").value;
  if(bonus=="")
  {
    alert("Please enter bonus(%)");
    document.getElementById("bonus").focus();
    return false;
  }
  var edliamt = document.getElementById("edliamt").value;
  if(edliamt=="")
  {
    alert("Please enter edli amount(%)");
    document.getElementById("edliamt").focus();
    return false;
  }
  var edlibalance = document.getElementById("edlibalance").value;
  if(edlibalance=="")
  {
    alert("Please enter edli balance(%)");
    document.getElementById("edlibalance").focus();
    return false;
  }
  var edlidate = document.getElementById("edlidate").value;
  if(edlidate=="")
  {
    alert("Please enter edli date");
    document.getElementById("edlidate").focus();
    return false;
  }
  var edlibaldate = document.getElementById("edlibaldate").value;
  if(edlibaldate=="")
  {
    alert("Please enter edli balance date");
    document.getElementById("edlibaldate").focus();
    return false;
  }
  
  var fdate = document.getElementById("fdate").value;
  if(fdate=="")
  {
    alert("Please enter from date date");
    document.getElementById("fdate").focus();
    return false;
  }
  
  var tdate = document.getElementById("tdate").value;
  if(tdate=="")
  {
    alert("Please enter To date date");
    document.getElementById("tdate").focus();
    return false;
  }
    var url="companystandard_ajax.php?sn=1&oper=savedetails&serial="+serial+"&company="+company+"&branch="+branch+"&pf="+pf+"&esi="+esi+"&pfslabamt="+pfslabamt+"&esislabamt="+esislabamt+"&pfacno1="+pfacno1+"&fpfacno10="+fpfacno10+"&esi1="+esi1+"&gratuity="+gratuity+"&edliamt="+edliamt+"&edlidate="+edlidate+"&overtime="+overtime+"&adminacno2="+adminacno2+"&inspacno21="+inspacno21+"&edliacno22="+edliacno22+"&bonus="+bonus+"&edlibalance="+edlibalance+"&edlibaldate="+edlibaldate+"&latehours="+latehours+"&modifybit="+modifybit+"&fdate="+fdate+"&tdate="+tdate;
    postRequest1(url,"savedetails");
}
function editdetails()
{
  document.getElementById('modifybit').value=1;
  /*to enable all the inputs */
    var inputs = document.getElementsByTagName("input");
    for (var i = 0; i < inputs.length; i++) {
    	inputs[i].disabled = false;
    }
    document.getElementById('serial').disabled=true;
    document.getElementById('company').disabled=true;
    document.getElementById('branch').disabled=true;

    document.getElementById('new').disabled=true;
    document.getElementById('new').className='btn';
    document.getElementById('new').value='Add New';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('save').value='Save';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('edit').value='Edit';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('cancel').value='Cancel';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';
    document.getElementById('close').value='Close';
}