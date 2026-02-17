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
                document.getElementById('stateid').value=str;
                document.getElementById('stateid').disable=true;
                document.getElementById('statename').value="";
                document.getElementById('statename').focus();
            }
        if(fromFunction=='setfield')
        {
            var a=str.split("--");
            document.getElementById('stateid').value=a[0];
            document.getElementById('statename').value=a[1];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="statemaster.php";
        }
}
function setfield(state)
{
      var url="statemaster_ajax.php?sn=1&oper=setfield&state="+state;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('statename').disabled=false;
  document.getElementById('statename').focus();
  document.getElementById('modifybit').value=1;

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
  document.getElementById('selectstate').disabled=true;
  document.getElementById('statename').disabled=false;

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

    var url="statemaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var stateid = document.getElementById("stateid").value;
  var statename=document.getElementById("statename").value;
  if(statename=="")
  {
    alert("Please enter state name");
    document.getElementById('statename').focus();
    return false;
  }
    var url="statemaster_ajax.php?sn=1&oper=savedetails&stateid="+stateid+"&statename="+statename+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}