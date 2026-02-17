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
                document.getElementById('categoryid').value=str;
                document.getElementById('categoryid').disable=true;
                document.getElementById('categoryname').value="";
                document.getElementById('categoryname').focus();
            }
        if(fromFunction=='setfield')
        {
            var a=str.split("--");
            document.getElementById('categoryid').value=a[0];
            document.getElementById('categoryname').value=a[1];
        }
        if(fromFunction=='savedetails')
        {
          alert(str);
          window.location.href="categorymaster.php";
        }
}
function setfield(category)
{
      var url="categorymaster_ajax.php?sn=1&oper=setfield&category="+category;
      postRequest1(url,"setfield");
}
function editdetails()
{
  document.getElementById('categoryname').disabled=false;
  document.getElementById('modifybit').value=1;
  document.getElementById('categoryname').focus();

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
  document.getElementById('selectcategory').disabled=true;
  document.getElementById('categoryname').disabled=false;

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

    var url="categorymaster_ajax.php?sn=1&oper=adddetails";
    postRequest1(url,"adddetails");
}
function savedetails()
{
  var modifybit = document.getElementById("modifybit").value;
  var categoryid = document.getElementById("categoryid").value;
  var categoryname=document.getElementById("categoryname").value;
  if(categoryname=="")
  {
    alert("Please enter category name");
    document.getElementById('categoryname').focus();
    return false;
  }
    var url="categorymaster_ajax.php?sn=1&oper=savedetails&categoryid="+categoryid+"&categoryname="+categoryname+"&modifybit="+modifybit;
    postRequest1(url,"savedetails");
}