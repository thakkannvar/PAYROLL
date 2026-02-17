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
                document.getElementById('branchid').value=str;
                document.getElementById('branchid').disable=true;
                document.getElementById('branchname').value="";
                document.getElementById('branchname').focus();
                document.getElementById('shortname').value="";
            }
        if(fromFunction=='setfield')
        {
            var a=str.split("--");
            document.getElementById('branchid').value=a[0];
            document.getElementById('branchname').value=a[1];
            document.getElementById('shortname').value=a[2];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="branchmaster.php";
        }
}
function setfield(branch)
{
      var url="branchmaster_ajax.php?sn=1&oper=setfield&branch="+branch;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('branchname').disabled=false;
  document.getElementById('shortname').disabled=false;
  document.getElementById('modifybit').value=1;
  document.getElementById('branchname').focus();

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
  document.getElementById('selectbranch').disabled=true;
  document.getElementById('branchname').disabled=false;
  document.getElementById('shortname').disabled=false;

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

    var url="branchmaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var branchid = document.getElementById("branchid").value;
  var branchname=document.getElementById("branchname").value;
  if(branchname=="")
  {
    alert("Please enter branch name");
    document.getElementById('branchname').focus();
    return false;
  }
  var shortname=document.getElementById("shortname").value;
  if(shortname=="")
  {
    alert("Please enter short name");
    document.getElementById('shortname').focus();
    return false;
  }
    var url="branchmaster_ajax.php?sn=1&oper=savedetails&branchid="+branchid+"&branchname="+branchname+"&shortname="+shortname+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}