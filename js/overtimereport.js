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
    document.getElementById('branchname').value=data[1];


  });
}
function viewreport()
{
      var fromdate= document.getElementById('fromdate').value;
      var todate= document.getElementById('todate').value;
      var branch= document.getElementById('branch').value;

      if(fromdate == "" || todate == "")
      {
       alert("Please select the date");
       return false;
      }
   
        if(branch == "")
        {
            alert("Please select the branch name!");
            return false;
        }
     /*var monthradio= document.getElementById('month').checked;
     alert(monthradio);*/
     if( document.getElementById('month').checked==true)
     {
      window.open("overtimerepoer_ajax.php?oper=viewreportmonthwise&fromdate="+fromdate+"&todate="+todate+"&branch="+branch);
     }
     else
     {
      window.open("overtimerepoer_ajax.php?oper=viewreport&fromdate="+fromdate+"&todate="+todate+"&branch="+branch);
    }

}
function checkuncheck(id)
{
   if(id=="branch")
   {
      //document.getElementById('allchk').checked=false
   }
   if(id=="allchk")
   {
      document.getElementById('branch').value="";
   }
}
