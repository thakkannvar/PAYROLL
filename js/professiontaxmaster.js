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
              document.getElementById('griddiv').innerHTML=str;
            }
    	  if(fromFunction=='assign')
            {
              var a=str.split("$--$");

              document.getElementById('branch').value=a[1];
              document.getElementById('slabfrom').value=a[2];
              document.getElementById('slabto').value=a[3];
              document.getElementById('amount').value=a[4];
              document.getElementById('state').value=a[5];
              displaytable();
            }
    	  if(fromFunction=='displaytable')
            {
              //alert(str);
               document.getElementById('griddiv').innerHTML=str;
            }

    	  if(fromFunction=='assignfield')
            {
              var a=str.split("$--$");

              document.getElementById('branch').value=a[1];
              document.getElementById('slabfrom').value=a[2];
              document.getElementById('slabto').value=a[3];
              document.getElementById('amount').value=a[4];
              document.getElementById('state').value=a[5];
              setfield(a[1]);  //new
            }
    	  if(fromFunction=='addgrid')
            {
/*                 var selectproftax=document.getElementById('selectproftax').value;
                 if(selectproftax=="")
                 {
                     document.getElementById("selectproftax").value=str;
                     document.getElementById("selectproftax").selectedIndex=str;
                 }*/

              document.getElementById('slabfrom').value="";
              document.getElementById('slabfrom').focus();
              document.getElementById('slabto').value="";
              document.getElementById('amount').value="";
              document.getElementById('griddiv').innerHTML=str;

            }
    	  if(fromFunction=='savedetails')
            {
               alert(str);
               window.location.href="professiontaxmaster.php";
            }
    	  if(fromFunction=='adddetails')
            {
               //alert(str);
               document.getElementById('griddiv').innerHTML="";
               //window.location.href="professiontaxmaster.php";

            }
}
function setfield(selectproftax)
{
      var url="professiontaxmaster_ajax.php?sn=1&oper=setfield&selectproftax="+selectproftax;
      postRequest1(url,"setfield");
}
function assign(i,branchname)
{
  var url="professiontaxmaster_ajax.php?sn=1&oper=assign&i="+i+"&branchname="+branchname;
      postRequest1(url,"assign");
}
function displaytable()
{
  var url="professiontaxmaster_ajax.php?sn=1&oper=displaytable";
      postRequest1(url,"displaytable");
}
function adddetails()
{
  document.getElementById('selectproftax').disabled=true;
  document.getElementById('state').disabled=false;
  document.getElementById('branch').disabled=false;
  document.getElementById('slabfrom').disabled=false;
  document.getElementById('slabto').disabled=false;
  document.getElementById('amount').disabled=false;

    document.getElementById('new').disabled=true;
    document.getElementById('new').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';

 var url="professiontaxmaster_ajax.php?sn=1&oper=adddetails";
      postRequest1(url,"adddetails");

}
function editdetails()
{
  document.getElementById('modifybit').value=1;
  document.getElementById('state').disabled=false;
  document.getElementById('branch').disabled=false;
  document.getElementById('slabfrom').disabled=false;
  document.getElementById('slabto').disabled=false;
  document.getElementById('amount').disabled=false;

    document.getElementById('new').disabled=true;
    document.getElementById('new').className='btn';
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
    var modifybit=document.getElementById('modifybit').value;
    if(modifybit == 1)
    {
      var selectproftax=document.getElementById('selectproftax').value;
    var url="professiontaxmaster_ajax.php?sn=1&oper=savedetails&modifybit="+modifybit+"&selectproftax="+selectproftax;
    postRequest1(url,"savedetails");
    }
    else
    {
    var url="professiontaxmaster_ajax.php?sn=1&oper=savedetails&modifybit="+modifybit;
    postRequest1(url,"savedetails");
    }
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
function loadstate(inputid,ajaxpage,resultid)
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
function addgrid()
{
  var state = document.getElementById("state").value;
  if(state=="")
  {
    alert("Please select the state.");
    document.getElementById('state').focus();
    return false;
  }
  var branch = document.getElementById("branch").value;
  if(branch=="")
  {
    alert("Please select the branch.");
    document.getElementById('branch').focus();
    return false;
  }
  var slabfrom=document.getElementById("slabfrom").value;
  if(slabfrom=="")
  {
    alert("Please enter Slabfrom amount.");
    document.getElementById('slabfrom').focus();
    return false;
  }
  var slabto=document.getElementById("slabto").value;
  if(slabto=="")
  {
    alert("Please enter SlabTo amount.");
    document.getElementById('slabto').focus();
    return false;
  }
  var amount=document.getElementById("amount").value;
  if(amount=="")
  {
    alert("Please enter Prof. tax cutting amount.");
    document.getElementById('amount').focus();
    return false;
  }
    var url="professiontaxmaster_ajax.php?sn=1&oper=addgrid&state="+state+"&branch="+branch+"&slabfrom="+slabfrom+"&slabto="+slabto+"&amount="+amount;
    postRequest1(url,"addgrid");
}
function removefromtextbox()
{
  document.getElementById('state').value="";
  document.getElementById('branch').value="";
  document.getElementById('slabfrom').value="";
  document.getElementById('slabto').value="";
  document.getElementById('amount').value="";
}