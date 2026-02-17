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
                document.getElementById('designationid').value=str;
                document.getElementById('designationid').disable=true;
                document.getElementById('designationname').value="";
                document.getElementById('designationname').focus();
            }
        if(fromFunction=='setfield')
        {
         //alert(str);
            var a=str.split("--");
            document.getElementById('designationid').value=a[0];
            document.getElementById('designationname').value=a[1];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="designationmaster.php";
        }
}
function setfield(designation)
{
      var url="designationmaster_ajax.php?sn=1&oper=setfield&designation="+designation;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('designationname').disabled=false;
  document.getElementById('designationname').focus(); 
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
  document.getElementById('selectdesignation').disabled=true;
  document.getElementById('designationname').disabled=false;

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

    var url="designationmaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var designationid = document.getElementById("designationid").value;
  var designationname=document.getElementById("designationname").value;
  if(designationname=="")
  {
    alert("Please enter designation name");
    document.getElementById('designationname').focus();
    return false;
  }
    var url="designationmaster_ajax.php?sn=1&oper=savedetails&designationid="+designationid+"&designationname="+designationname+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}