var processBar = "<div align = 'center'><img src = 'img/ajax-loader.gif' width = '252px' height = '10px' border = '0'></div>";

function postRequest(strURL,fromFunction,targetdiv)
{
	var xmlHttp;
	//stopCount();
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

			updatepage(xmlHttp.responseText, fromFunction);
		}
	}
	xmlHttp.send(strURL);
}
function updatepage(str,fromFunction)
{

	     if(fromFunction == "updateleaves")
	    {
	           //alert(str);
	            if(str=='success')
                {
	                document.getElementById('processBar').innerHTML="<p style='color:green'>Records Successfully Updated.!</p>";
                }
                else
                {

                    document.getElementById('processBar').innerHTML="<p align='center'>"+str+"</p>";
                }
	    }

}
function updateleaves()
{
   document.getElementById('processBar').innerHTML=processBar;
   postRequest("leaveadjust_ajax.php","updateleaves");
}