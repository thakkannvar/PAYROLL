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
        var a=str.split("<###>");
        if(a[0]==1)
        {
            var date=a[1];
            window.location.href="dailyentrygrid.php?&date="+date;
            /*          document.getElementById("screen1").style.display="none";
             document.getElementById("screen2").style.display="block";
             document.getElementById("btn1").style.display="none";
             document.getElementById("btn2").style.display="block";*/
        }
        else
        {
            alert(str);
            document.getElementById('datemonth').value="";
            document.getElementById('datemonth').focus();
        }
    }
    if(fromFunction=='updatetable')
    {
        //alert(str);
        var a=str.split("--");
        if(a[0]==1)
        {
            var dateup=a[1];
            if(confirm("Record already exists.Do you want to update?"))
            {
                var url="dailyentryprevgrid_ajax.php?sn=1&oper=updatetable2&dateup="+dateup;
                postRequest1(url,"updatetable2");
            }
        }
        else
        {
            //alert(str);
            var date=a[1];
            window.location.href="dailyentrygrid.php?&date="+date;
        }
    }
    if(fromFunction=='updatetable2')
    {
        //alert(str);
        var date=str;
        window.location.href="dailyentrygrid.php?&date="+date;
    }
}

function setdate()
{
    var datemonth=document.getElementById('datemonth').value;
    if(datemonth=="")
    {
        alert("Please enter valid date");
        return false;
    }
    var url="dailyentryprevgrid_ajax.php?sn=1&oper=setdate&datemonth="+datemonth;
    postRequest1(url,"setdate");
}
function updatetable()
{
    var datemonth=document.getElementById('datemonth').value;
    var url="dailyentryprevgridgrid_ajax.php?sn=1&oper=updatetable&datemonth="+datemonth;
    postRequest1(url,"updatetable");
}