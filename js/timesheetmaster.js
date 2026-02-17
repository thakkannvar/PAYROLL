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
                document.getElementById('timesheetid').value=str;
                document.getElementById('timesheetid').disable=true;
                document.getElementById('timesheetname').value="";
                document.getElementById('timesheetname').focus();
            }
        if(fromFunction=='setfield')
        {
            var a=str.split("--");
            document.getElementById('timesheetid').value=a[0];
            document.getElementById('timesheetname').value=a[1];
            document.getElementById('timefrom').value=a[2];
            document.getElementById('timeto').value=a[3];
            document.getElementById('sattimefrom').value=a[4];
            document.getElementById('sattimeto').value=a[5];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="timesheetmaster.php";
        }
}
function setfield(timesheet)
{
      var url="timesheetmaster_ajax.php?sn=1&oper=setfield&timesheet="+timesheet;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('timesheetname').disabled=false;
  document.getElementById('modifybit').value=1;
  document.getElementById('timesheetname').focus();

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
  document.getElementById('selecttimesheet').disabled=true;
  document.getElementById('timesheetname').disabled=false;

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

    var url="timesheetmaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var timesheetid = document.getElementById("timesheetid").value;
  var timesheetname=document.getElementById("timesheetname").value;
  var timefrom=document.getElementById("timefrom").value;
  var timeto=document.getElementById("timeto").value;
  var sattimefrom=document.getElementById("sattimefrom").value;
  var sattimeto=document.getElementById("sattimeto").value;
  if(timesheetname=="")
  {
    alert("Please enter time sheet name");
    document.getElementById('timesheetname').focus();
    return false;
  }
   if(timefrom=="")
  {
    alert("Please Enter From Time");
    document.getElementById('timefrom').focus();
    return false;
  }
   if(timeto=="")
  {
    alert("Please Enter To Time");
    document.getElementById('timeto').focus();
    return false;
  } if(sattimefrom=="")
  {
    alert("Please Enter Saturday To Time");
    document.getElementById('sattimefrom').focus();
    return false;
  } if(sattimeto=="")
  {
    alert("Please Enter Saturday To Time");
    document.getElementById('sattimeto').focus();
    return false;
  }
    var url="timesheetmaster_ajax.php?sn=1&oper=savedetails&timesheetid="+timesheetid+"&timesheetname="+timesheetname+"&modifybit="+modifybit+"&timefrom="+timefrom+"&timeto="+timeto+"&sattimefrom="+sattimefrom+"&sattimeto="+sattimeto;
    postRequest1(url,"savedetails");
}