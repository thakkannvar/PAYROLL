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


function load(inputid,ajaxpage,resultid)
{

  $('#'+inputid).autocomplete(ajaxpage, {
      width: 220,
      matchContains: true,
      mustMatch: true,
      //minChars: 0,
      //multiple: true,
      //highlight: false,
      //multipleSeparator: ",",
      selectFirst: false
  });
  $('#'+inputid).result(function(event, data, formatted) {


  });
}
function viewreport()
{
      var fromdate= document.getElementById('fromdate').value;
      var todate= document.getElementById('todate').value;
      var employee= document.getElementById('employee').value;
     

      if(fromdate == "" || todate == "")
      {
       alert("Please select the date");
       return false;
      }
   
     
     
     if( document.getElementById('employee').value=='')
     {
      window.open("outpassreport_ajax.php?oper=viewreport1&fromdate="+fromdate+"&todate="+todate);
     }
     else
     {
      window.open("outpassreport_ajax.php?oper=viewreport2&fromdate="+fromdate+"&todate="+todate+"&employee="+employee);
    }

}

