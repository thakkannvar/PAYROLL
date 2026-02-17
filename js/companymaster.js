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

function addnew()
{

   document.getElementById("flag").value=1;
   document.getElementById('compname').value="";
   document.getElementById('occupier').value="";
   document.getElementById('manager').value="";
   document.getElementById('address').value="";
   document.getElementById('shortname').value="";
   document.getElementById('city').value="";
   document.getElementById('state').value="";
   document.getElementById('phoneno').value="";
  document.getElementById('kstno').value="";
  document.getElementById('cst').value="";
  document.getElementById('pfno').value="";
  document.getElementById('esino').value="";
  document.getElementById('proftaxno').value="";
  document.getElementById('password').value="";


  document.getElementById('selectcompanyname').disabled=true;
  document.getElementById('compname').disabled=false;
  document.getElementById('occupier').disabled=false;
  document.getElementById('manager').disabled=false;
  document.getElementById('shortname').disabled=false;
  document.getElementById('city').disabled=false;
  document.getElementById('state').disabled=false;
  document.getElementById('phoneno').disabled=false;
  document.getElementById('kstno').disabled=false;
  document.getElementById('cst').disabled=false;
  document.getElementById('pfno').disabled=false;
  document.getElementById('esino').disabled=false;
  document.getElementById('proftaxno').disabled=false;
  document.getElementById('password').disabled=false;
  document.getElementById('address').disabled=false;

    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';


}

function setfield(companyname)
{
   var flag = document.getElementById("flag").value;
   if(flag==0)
   {
       document.getElementById('save').disabled=false;
      var url="companymaster_ajax.php?sn=1&oper=setfield&companyname="+companyname;
      postRequest1(url,"setfield");
   }
}

function updatepage(str,fromFunction)
{
	  if(fromFunction=='setfield')
        {
            //alert(str);
            var a=str.split("<###>");
            document.getElementById('compname').value=a[0];
            document.getElementById('shortname').value=a[1];
            document.getElementById('city').value=a[2];
            document.getElementById('state').value=a[3];
            document.getElementById('phoneno').value=a[4];
            document.getElementById('kstno').value=a[5];
            document.getElementById('cst').value=a[6];
            document.getElementById('pfno').value=a[7];
            document.getElementById('esino').value=a[8];
            document.getElementById('proftaxno').value=a[9];
            document.getElementById('password').value=a[10];
            document.getElementById('address').value=a[11];
            document.getElementById('occupier').value=a[12];
            document.getElementById('manager').value=a[13];
        }
	  if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="companymaster.php";
        }
}

function activate()
{
 document.getElementById('save').disabled=false;
}

function autotab(current,to)
{
if (current.getAttribute && current.value.length==current.getAttribute("maxlength"))
{
        to.focus()
    }
}

function editdetails()
{
  document.getElementById("modflag").value=1;
  document.getElementById('compname').disabled=true;
  document.getElementById('occupier').disabled=false;
  document.getElementById('manager').disabled=false;
  document.getElementById('shortname').disabled=false;
  document.getElementById('city').disabled=false;
  document.getElementById('state').disabled=false;
  document.getElementById('phoneno').disabled=false;
   document.getElementById('kstno').disabled=false;
   document.getElementById('cst').disabled=false;
   document.getElementById('pfno').disabled=false;
   document.getElementById('esino').disabled=false;
   document.getElementById('proftaxno').disabled=false;
  document.getElementById('password').disabled=false;
  document.getElementById('address').disabled=false;

    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';
}

function savedetails()
{
  var modflag = document.getElementById("modflag").value;
  var compname=document.getElementById("compname").value;
  var address=document.getElementById("address").value;
  var shortname=document.getElementById("shortname").value;
  var city=document.getElementById("city").value;
  var state=document.getElementById("state").value;
  var phoneno=document.getElementById("phoneno").value;

  var occupier=document.getElementById("occupier").value;
  var manager=document.getElementById("manager").value;

  if(compname=="")
  {
    alert("Please enter company name.");
    document.getElementById("compname").focus();
    return false;
  }
  if(occupier=="")
  {
    alert("Please enter occupier name.");
    document.getElementById("occupier").focus();
    return false;
  }
  if(manager=="")
  {
    alert("Please enter manager name.");
    document.getElementById("manager").focus();
    return false;
  }
  if(shortname=="")
  {
    alert("Please enter shortname.");
    document.getElementById("shortname").focus();
    return false;
  }
  if(city=="")
  {
    alert("Please enter city.");
    document.getElementById("city").focus();
    return false;
  }
  if(state=="")
  {
    alert("Please enter state.");
    document.getElementById("state").focus();
    return false;
  }
  var kstno=document.getElementById('kstno').value;
  var cst=document.getElementById('cst').value;
  var pfno=document.getElementById('pfno').value;
  if(pfno=="")
  {
    alert("Please enter PF no.");
    document.getElementById("pfno").focus();
    return false;
  }
  var esino=document.getElementById('esino').value;
  if(esino=="")
  {
    alert("Please enter ESI no.");
    document.getElementById("esino").focus();
    return false;
  }
  var proftaxno=document.getElementById('proftaxno').value;
  if(proftaxno=="")
  {
    alert("Please enter Profession Tax no.");
    document.getElementById("proftaxno").focus();
    return false;
  }
  var password=document.getElementById('password').value;
      if(password=="")
      {
        alert("Please enter password.");
        document.getElementById("password").focus();
        return false;
      }
    var url="companymaster_ajax.php?sn=1&oper=savedetails&compname="+compname+"&address="+address+"&shortname="+shortname+"&city="+city+"&state="+state+"&phoneno="+phoneno+"&kstno="+kstno+"&cst="+cst
                            +"&pfno="+pfno+"&esino="+esino+"&proftaxno="+proftaxno+"&password="+password+"&modflag="+modflag+"&occupier="+occupier+"&manager="+manager;
      	postRequest1(url,"savedetails");
}
function load(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage+"&state="+state, {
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
