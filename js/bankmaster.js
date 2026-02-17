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
                document.getElementById('bankid').value=str;
                document.getElementById('bankid').disable=true;
                document.getElementById('bankname').value="";
                document.getElementById('bankname').focus();
            }
        if(fromFunction=='setfield')
        {
            var a=str.split("--");
            document.getElementById('bankid').value=a[0];
            document.getElementById('bankname').value=a[1];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="bankmaster.php";
        }
}
function setfield(bank)
{
      var url="bankmaster_ajax.php?sn=1&oper=setfield&bank="+bank;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('bankname').disabled=false;
  document.getElementById('modifybit').value=1;
  document.getElementById('bankname').focus();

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
  document.getElementById('selectbank').disabled=true;
  document.getElementById('bankname').disabled=false;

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

    var url="bankmaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var bankid = document.getElementById("bankid").value;
  var bankname=document.getElementById("bankname").value;
  if(bankname=="")
  {
    alert("Please enter bank name");
    document.getElementById('bankname').focus();
    return false;
  }
    var url="bankmaster_ajax.php?sn=1&oper=savedetails&bankid="+bankid+"&bankname="+bankname+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}