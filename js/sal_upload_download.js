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
	  if(fromFunction=="uploadatt")
      {
        document.getElementById("imgupload").style.display="none";
         alert(str);
      }
      else if(fromFunction=="downloadatt")
      {
        document.getElementById("imgdownload").style.display="none";
        alert(str);
      }

}
function load(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 160,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

}

function uploadatt()
{
   document.getElementById("imgupload").style.display="block";

   var url="sal_upload_download_ajax.php?oper=uploadatt";
   postRequest1(url,"uploadatt");
}
function downloadatt()
{

  var branch=document.getElementById("branch").value;
  var datemonth=document.getElementById("datemonth").value;
  if(datemonth=="")
  {
    alert("Please select date!");
    return false;
  }
  if(branch=="")
  {
    alert("Please select Branch!");
    return false;
  }
  document.getElementById("imgdownload").style.display="block";

   var url="sal_upload_download_ajax.php?oper=downloadatt&branch="+branch+"&datemonth="+datemonth;
   postRequest1(url,"downloadatt");
}



