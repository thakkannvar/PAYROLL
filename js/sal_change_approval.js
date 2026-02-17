function postRequest(strURL,fromFunction)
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
  if(fromFunction=="loadchangedsal")
  {
    document.getElementById("salchangetable").innerHTML=str;
  }
  else if(fromFunction=="pass_sal")
  {
    alert(str);
    window.location.href="sal_change_approval.php"
  }
  else if(fromFunction=="old_sal")
  {
    //alert(str);
    //window.location.href="sal_change_approval.php"
    document.getElementById("pass").style.display="none";
    document.getElementById("old").style.display="none";
   /* var old=document.getElementById("salchangetable").innerHTML;
    str=old+str;*/

    document.getElementById("salchangetable2").innerHTML=str;
    document.getElementById("popup57").style.display='block';
  }
}
function load(inputid,ajaxpage,resultid)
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
    	$('#'+inputid).result(function(event, data, formatted) {


    	});
}

function loadchangedsal()
{
     var url="sal_change_approval_ajax.php?oper=loadchangedsal";
    postRequest(url,"loadchangedsal");
}

function pass_sal(id)
{
    var url="sal_change_approval_ajax.php?oper=pass_sal&id="+id;
    postRequest(url,"pass_sal");
}

function old_sal(id)
{
  //alert(id);
  // var empid=document.getElementById('empid').value;

  var url="sal_change_approval_ajax.php?oper=old_sal&id="+id;
  postRequest(url,"old_sal");
}

/*function div_show()
{
document.getElementById('loadchangedsal').style.display = "block";
}
//Function to Hide Popup
function div_hide()
{
document.getElementById('loadchangedsal').style.display = "none";
}*/

function okfun()
{
   //var url="sal_change_approval_ajax.php";
       document.getElementById("popup57").style.display='none';

}