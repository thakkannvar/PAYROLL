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
        if(fromFunction=='setdate')
        {
          //alert(str);
            var a=str.split("<###>");
            if(a[0]==1)
            {
            showtimesheet();
            }
            else
            {
            alert(str);
            document.getElementById('todaydate').value="";
            document.getElementById('todaydate').focus();
            }
        }
}
function setdate()
{
  var datemonth=document.getElementById('todaydate').value;
  if(datemonth=="")
  {
    alert("Please enter valid date");
    return false;
  }
      var url="dailyentryprev_ajax.php?sn=1&oper=setdate&datemonth="+datemonth;
      postRequest(url,"setdate");
}
function showtimesheet()
{
    var timesheet=document.getElementById('timesheet').value;
    var todaydate=document.getElementById('todaydate').value;
    window.open("dailyentry_new_reportajax.php?sn=1&oper=changetimesheet&timesheet="+timesheet+"&todaydate2="+todaydate);
    //postRequest1(url,"showtimesheet");
}
