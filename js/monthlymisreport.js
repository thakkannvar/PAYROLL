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
    if(fromFunction=='changebranch')
    {
    	//alert(str);
    	var oldbranch = document.getElementById("branch");
    	var xaa = document.getElementById("branch").length;
    	if(xaa!=0)
    	{
    		for(i=1;i<=xaa;i++)
	    	{
	        	oldbranch.remove(oldbranch);
	    	}
    	}

    	var brname=str.split("<$$$>");
    	var brlength=brname.length;
    	branch = document.getElementById('branch');
		for (var i=1; i<brlength; i++)
		{
		    var opt = document.createElement('option');
		    opt.value = brname[i];
		    opt.innerHTML = brname[i] ;
		    branch.appendChild(opt);
		}
    }
}
function branchreport()
{
	var branch=document.getElementById('branch').value;
	var selectcompany=document.getElementById('selectcompany').value;
	//alert(selectcompany+" "+branch);
	window.open("monthlymisreport_ajax.php?&branch="+branch+"&selectcompany="+selectcompany);
}
function checkbranch(company) 
{
  var companyname=company;
  //alert(company);
  url="monthlymisreport_ajax.php?&oper=checkbranch&companyname="+companyname;
  postRequest(url,"changebranch")
}