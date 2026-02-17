function postRequest1(strURL,fromFunction)
{
    var xmlHttp;
	if (window.XMLHttpRequest)
	{
    	// Mozilla, Safari, ...
    	var xmlHttp = new XMLHttpRequest();
	}
	else if (window.ActiveXObject)
	{
	    // IE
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
      document.getElementById('holidayid').value=str;
      document.getElementById('holidayid').disabled=true;
      document.getElementById('holidaydate').value="";
      document.getElementById('holidaydate').focus();
      document.getElementById('description').value="";
      document.getElementById('statename').value="";
    }

    if(fromFunction=='setfield')
    {
      //alert(str);
      var a=str.split("--");
      document.getElementById('holidayid').value=a[0];
      document.getElementById('holidaydate').value=a[1];
      document.getElementById('description').value=a[2];
      document.getElementById('statename').value=a[3];
    }

    if(fromFunction=='savedetails')
    {
      alert(str);
      window.location.href="holidaymaster.php";
    }
}

function setfield(holiday)
{

    var url="holidaymaster_ajax.php?sn=1&oper=setfield&holiday="+holiday;
    
    postRequest1(url,"setfield");
}

function editdetails()
{
    document.getElementById('holidaydate').disabled=false;
    document.getElementById('modifybit').value=1;
    document.getElementById('holidaydate').focus();
    document.getElementById('description').disabled=false;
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
}

function adddetails()
{
    document.getElementById('selectholiday').disabled=true;
    document.getElementById('holidaydate').disabled=false;
    document.getElementById('description').disabled=false;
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

    var url="holidaymaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
    var modifybit = document.getElementById("modifybit").value;
    var holidayid = document.getElementById("holidayid").value;
    var holidaydate=document.getElementById("holidaydate").value;
    if(holidaydate=="")
    {
      alert("Please enter holiday date");
      document.getElementById('holidaydate').focus();
      return false;
    }
    var statename=document.getElementById("statename").value;
    if(statename=="")
    {
      alert("Please select state");
      document.getElementById('statename').focus();
      return false;
    }
    var description=document.getElementById("description").value;
    if(description=="")
    {
      alert("Please enter description");
      document.getElementById('description').focus();
      return false;
    }
    var url="holidaymaster_ajax.php?sn=1&oper=savedetails&holidayid="+holidayid+"&holidaydate="+holidaydate+"&statename="+statename+"&description="+description+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}