var processbar= "<img src='img/ajax-loader.gif' style=width:280px;height:100px;>";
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
	  if(fromFunction=='updateall')
        {
           alert(str);
          
           document.getElementById('processBar').innerHTML="";
        }
}
function updateall()
{
    var flag=0;
    if(confirm("Are you want to work in current month"))
    {
      flag=1;
    }
        if(confirm("Are you sure to update all"))
        {
         document.getElementById('processBar').innerHTML=processbar;
         var todaymonth=document.getElementById('todaymonth').value;

          var url="updatemonth_ajax.php?oper=updateall&todaymonth="+todaymonth+"&flag="+flag;
          postRequest1(url,"updateall");
        }

}