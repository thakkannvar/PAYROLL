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
  	    if(fromFunction=='adddetails')
        {
            var inputptr=document.getElementsByTagName('input');
            for(var i=0;i<inputptr.length;i++)
            {
              if(inputptr[i].type=='text')
              {
                 inputptr[i].disabled=false;
                 inputptr[i].value='';

              }
            }
            document.getElementById('username').disabled=true;
            document.getElementById('userid').value=str;
            document.getElementById('userid').disabled=true;
        }
        if(fromFunction=='setfield')
        {
           //alert(str);
            var a=str.split("--");
            document.getElementById('userid').value=a[0];
            document.getElementById('usertype').value=a[1];
            document.getElementById('username').value=a[2];
            document.getElementById('userpwd').value=a[3];
            document.getElementById('txtloc').value=a[4];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="usermaster.php";
        }
        if(fromFunction=="display")
        {
          document.getElementById('userdiv').innerHTML=str;
        }
}
function setfield(usertype)
{
      var url="usermastera.php?sn=1&oper=setfield&usertype="+usertype;
      postRequest1(url,"setfield");
}
function editdetails()
{
    document.getElementById('selectuser').disabled=false;
    document.getElementById('modifybit').value=1;
    var inputptr=document.getElementsByTagName('input');
    for(var i=0;i<inputptr.length;i++)
    {
      if(inputptr[i].type=='text')
      {
         inputptr[i].disabled=false;
      }
    }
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
function adddetails()
{
    document.getElementById('selectuser').disabled=true;
    document.getElementById('usertype').disabled=false;
    //document.getElementById('username').disabled=false;
    //document.getElementById('userpwd').disabled=false;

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

    var url="usermastera.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
      var modifybit = document.getElementById("modifybit").value;
      var userid = document.getElementById("userid").value;
      var usertype=document.getElementById("usertype").value;
      //var txtloc=document.getElementById("txtloc").value;
      if(usertype=="")
      {
        alert("Please Select Type");
        document.getElementById('usertype').focus();
        return false;
      }
      usertype=usertype.replace("&","ampersand");
      usertype=usertype.replace("#","hashcode");
      usertype=usertype.replace("%","percentsign");
      /*if(txtloc=="")
      {
        alert("Please Select location");
        document.getElementById('txtloc').focus();
        return false;
      }
      txtloc=txtloc.replace("&","ampersand");
      txtloc=txtloc.replace("#","hashcode");
      txtloc=txtloc.replace("%","percentsign");*/
      var username=document.getElementById("username").value;
      if(username=="")
      {
        alert("Please enter User name");
        document.getElementById('username').focus();
        return false;
      }
      username=username.replace("&","ampersand");
      username=username.replace("#","hashcode");
      username=username.replace("%","percentsign");
      var userpwd=document.getElementById("userpwd").value;
      if(userpwd=="")
      {
        alert("Please enter User password");
        document.getElementById('userpwd').focus();
        return false;
      }

      userpwd=userpwd.replace("&","ampersand");
      userpwd=userpwd.replace("#","hashcode");
      userpwd=userpwd.replace("%","percentsign");
      var url="usermastera.php?sn=1&oper=savedetails&userid="+userid+"&usertype="+usertype+"&modifybit="+modifybit+"&userpwd="+userpwd+"&username="+username;
      postRequest1(url,"savedetails");
}

/*function displayM()
{
    document.getElementById('username').style.display='none';
    var url="usermastera.php?oper=moulding";
    postRequest1(url,"display");
}

function displayT()
{
    document.getElementById('username').style.display='none';
    var url="usermastera.php?oper=tufting";
    postRequest1(url,"display");
}

function displayP()
{
    document.getElementById('username').style.display='none';
    var url="usermastera.php?oper=packing";
    postRequest1(url,"display");
}

function displayPP()
{
    document.getElementById('username').style.display='none';
    var url="usermastera.php?oper=padprinting";
    postRequest1(url,"display");
}*/


function load(inputid,ajaxpage)
{
  //var field=inputid.split('_');
  if(inputid=='username' || inputid=='txtloc')
  {
  var usertype=document.getElementById("usertype").value;
  ajaxpage=ajaxpage+"&usertype="+usertype;
  }

  $('#'+inputid).autocomplete(ajaxpage, {
  width: 260,
  matchContains: true,
  mustMatch: true,
  selectFirst: false
  });

  $('#'+inputid).result(function(event, data, formatted)
  {

  });
}

function seluser()
{
  document.getElementById('username').disabled=false;
  document.getElementById('userpwd').disabled=false;
}
