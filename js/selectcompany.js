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
	  if(fromFunction=='login')
        {
          //alert(str);
          if(str==1)
          {
              //alert(str);
            window.location.href="selectyearmonth.php";
          }

          else
          {
            alert(str);
          }

        }
	    if(fromFunction=='companyhome')
        {
          //alert(str);
          if(str==1)
          {
             window.location.href="companyhome.php";
          }
          else
          {
            alert("Please verify month selected");
          }

        }
	    if(fromFunction=='setyear')
        {
           // alert(str);
           window.location.href="companyhome.php";
        }
	    if(fromFunction=='setmonth')
        {
           // alert(str);
           window.location.href="companyhome.php";
        }
	    if(fromFunction=='showyearmonth')
        {
            alert(str);
            document.getElementById("compyear").value=str;
            document.getElementById("compyear").style.display="block";
           //window.location.href="companyhome.php";
        }
}
function loginfocus(kevent)
{
  if(kevent.keyCode==13)
  {
     document.getElementById('loginid').focus();
  }
}
function login()
{
     var password=document.getElementById('password').value;
      var confirm=document.getElementById('confirm').value;
      var selectt=document.getElementById('selectt').value;
      if(selectt=="")
      {
        alert("Please select the company.");
        return false;
      }
      if(password=="")
      {
        alert("Please enter the password.");
        return false;
      }
      if(confirm=="")
      {
        alert("Please confirm the password.");
        return false;
      }
      if(password!=confirm)
      {
        alert("Incorrect confirmation of password");
        document.getElementById('password').value="";
        document.getElementById('confirm').value="";
        document.getElementById('password').focus();
        return false;
      }

      var url="selectcompany_ajax.php?sn=1&selectt="+selectt+"&password="+password+"&confirm="+confirm;
      postRequest1(url,"login");

}
function companyhome()
{
      var compyear=document.getElementById('compyear').value;
      var month=document.getElementById('month').value;
      if(compyear=="")
      {
        alert("Please select the year to work.");
        return false;
      }
      if(month=="")
      {
        alert("Please select the month");
        return false;
      }
      var url="selectcompany_ajax.php?sn=1&oper=companyhome&compyear="+compyear+"&month="+month;
      postRequest1(url,"companyhome");
}

function setyear()
{
  var setcompyear=document.getElementById('setcompyear').value;
  var setmonth=document.getElementById('setmonth').value;
  if(setcompyear=="")
  {
        alert("Please select the year.");
        return false;
  }
  if(setmonth=="")
  {
        alert("Please select the month.");
        return false;
  }
  var url="selectcompany_ajax.php?sn=1&oper=setyear&setcompyear="+setcompyear+"&setmonth="+setmonth;
  postRequest1(url,"setyear");
}

function setmonth()
{
  var setmonth=document.getElementById('setmonth').value;
  if(setmonth=="")
  {
        alert("Please select the month.");
        return false;
  }
  var url="selectcompany_ajax.php?sn=1&oper=setmonth&setmonth="+setmonth;
  postRequest1(url,"setmonth");
}
function showyearmonth()
{
  var hidecompanyname=document.getElementById('hidecompanyname').value;
  var url="selectcompany_ajax.php?sn=1&oper=showyearmonth&hidecompanyname="+hidecompanyname;
  postRequest1(url,"showyearmonth");
}
function focuslogin(kevent)
{
  if(kevent.keyCode==13)
  {
    document.getElementById("loginid").focus();

  }
}
function focustobutton(kevent)
{
  if(kevent.keyCode==13)
  {
    document.getElementById("new").focus();

  }
}
function focustopassword(kevent)
{
      if(kevent.keyCode==13)
      {
        document.getElementById("password").focus();
      }
}
function focustoconfirm(kevent)
{
      if(kevent.keyCode==13)
      {
        document.getElementById("confirm").focus();
      }
}
function focustomonth(kevent)
{
      if(kevent.keyCode==13)
      {
        document.getElementById("month").focus();
      }
}
