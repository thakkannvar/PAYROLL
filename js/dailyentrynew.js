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
        if(fromFunction=='setdate')
        {
          //alert(str);
            var a=str.split("<###>");
            if(a[0]==1)
            {
            var date=a[1];
            changetimesheet();
            //settimesheetorder();
             assign();
            }
            else
            {
            alert(str);
            document.getElementById('todaydate').value="";
            document.getElementById('todaydate').focus();
            }
        }
if (fromFunction === 'scandetails') {
    let str1 = null;

    try {
        str1 = JSON.parse(str);
    } catch (e) {
        console.error("Failed to parse JSON:", e);
        document.getElementById('processBar').innerHTML = '';
        return;
    }

    if (!str1) {
        console.warn("No data received (str1 is null or empty).");
        document.getElementById('processBar').innerHTML = '';
        return;
    }

    console.log("Parsed JSON data:", str1);

    var rowcount = document.getElementById('attdntab').getElementsByTagName("tr").length;

    for (var j = 0; j < rowcount; j++) {
        var flag = 0;

        if (!str1[j]) continue;

        for (var k = 0; k < str1[j].length; k++) {
            var rawField = str1[j][k];
            console.log(`Row ${j}, Col ${k} → Raw:`, rawField);

            if (!rawField) continue;

            var field = rawField.split("<###>");
            console.log(`Parsed field [${j}][${k}]:`, field);

            if (field.length === 0 || (field.length === 1 && field[0] === "")) continue;

            var a = field[0] || "";
            var b = field[1] || "";
            var c = field[2] || "";

            // "No records" check
            if (a === "1" && b === "1" && c === "1") {
                flag = 1;

                [
                    'timein1_', 'timeout1_', 'timein2_', 'timeout2_',
                    'timein3_', 'timeout3_', 'timein4_', 'timeout4_',
                    'ampmin1_', 'ampmout1_', 'ampmin2_', 'ampmout2_',
                    'ampmin3_', 'ampmout3_', 'ampmin4_', 'ampmout4_',
                    'substatus_'
                ].forEach(prefix => {
                    var el = document.getElementById(prefix + j);
                    if (el) el.value = "";
                });

                var timein1 = document.getElementById('timein1_' + j);
                if (timein1) timein1.value = '00.00';

                var todayStatusEl = document.getElementById('todaystatus_' + j);
                if (todayStatusEl)
                 {

                    var statusVal = todayStatusEl.value.trim().toUpperCase();
                    if (statusVal === "WO" || statusVal === "PL" || statusVal === "UPL" || statusVal === "PL/2" || statusVal === "ML") {
    // keep as is
} else if (!statusVal || statusVal === "") {
    todayStatusEl.value = "Absent";
} else {
    todayStatusEl.value = "Absent";
}

                }

                break; // No further fields to fill for this row
            }

            // Fill each field by index
            switch (k) {
                case 0:
                    document.getElementById('timein1_' + j).value = a;
                    document.getElementById('ampmin1_' + j).value = b;
                    if (c === "1") {
                        document.getElementById('todaystatus_' + j).value = "Present";
                    }
                    break;
                case 1:
                    document.getElementById('timeout1_' + j).value = a;
                    document.getElementById('ampmout1_' + j).value = b;
                    break;
                case 2:
                    document.getElementById('timein2_' + j).value = a;
                    document.getElementById('ampmin2_' + j).value = b;
                    break;
                case 3:
                    document.getElementById('timeout2_' + j).value = a;
                    document.getElementById('ampmout2_' + j).value = b;
                    break;
                case 4:
                    document.getElementById('timein3_' + j).value = a;
                    document.getElementById('ampmin3_' + j).value = b;
                    break;
                case 5:
                    document.getElementById('timeout3_' + j).value = a;
                    document.getElementById('ampmout3_' + j).value = b;
                    break;
                case 6:
                    document.getElementById('timein4_' + j).value = a;
                    document.getElementById('ampmin4_' + j).value = b;
                    break;
                case 7:
                    document.getElementById('timeout4_' + j).value = a;
                    document.getElementById('ampmout4_' + j).value = b;
                    break;
                case 8:
                    document.getElementById('substatus_' + j).value = a;
                    break;
                case 9:
                    // Status override
                    let statusVal = "Absent";
                    switch (a) {
                        case "A": statusVal = "Absent"; break;
                        case "L": statusVal = "Leave"; break;
                        case "H": statusVal = "Holiday"; break;
                        case "WO": statusVal = "Week Off"; break;
                        case "P": statusVal = "Present"; break;
                    }
                    document.getElementById("todaystatus_" + j).value = statusVal;
                    break;
            }
        }
    }

    document.getElementById('processBar').innerHTML = '';
alert('Data Processing Completed');
                 document.getElementById('savesheet').disabled = false;
                 document.getElementById('scansheet').disabled = true;

    // Optionally call savedetails() here if needed
    // savedetails();
}



        if(fromFunction=='changetimesheet') 
        {

             var a=document.getElementById('attdntab').innerHTML = str;
    document.getElementById('processBar').innerHTML = '';

              //  document.getElementById('attdntab').style.display = 'none';

             document.getElementById('scansheet').disabled = false;

        }
       // if(fromFunction=='settimesheetorder')
       //  {
       //        document.getElementById('timesheet').innerHTML=str;
             
       //  }
        if(fromFunction=='adjworkfunction')
        {
            if(str == 0)
            {
              var rn=document.getElementById('rowid').value;
              alert("There is no adjustment work.");
              document.getElementById('prefixsuffix_'+rn).style.display="none";
              document.getElementById('todaystatus_'+rn).value="select";
              return false;
            }
            // else
            // {
            //  document.getElementById('adjustleave_'+rn).style.display="block";
            // // document.getElementById('adjdatetextbox').focus();
            //  document.getElementById('adjustleave_'+rn).innerHTML=str;
            // }

        }

       
}


function changetimesheet() {
    var timesheet = document.getElementById('timesheet').value;
    var todaydate = document.getElementById('todaydate').value;
    var active_inactivebit = document.querySelector('input[name="active_inactivebit"]:checked').value;
    document.getElementById('processBar').innerHTML = processbar;

    var url = "dailyentrynew_ajax1.php?sn=1&oper=changetimesheet"
        + "&timesheet=" + encodeURIComponent(timesheet)
        + "&todaydate2=" + encodeURIComponent(todaydate)
        + "&active_inactivebit=" + encodeURIComponent(active_inactivebit);

    postRequest1(url, "changetimesheet");
}

// function settimesheetorder()
// {
//     var url="dailyentrynew_ajax1.php?sn=1&oper=settimesheetorder";
//     postRequest1(url,"settimesheetorder");
// }

function assign()
{
  var a=document.getElementById('hiddentimesheet').value;
  document.getElementById('timesheet').value=a;
}

function settimesheetvalue()
{
   var ajaxvalue=document.getElementById('timesheet').value;
    document.getElementById('hiddentimesheet').value=ajaxvalue;
}
function savedetails()
{
    var processbar1= "<img src='img/ajax-loader.gif' style=width:280px;height:100px;>";

    document.getElementById('scansheet').disabled = true;
    document.getElementById('processBar').innerHTML=processbar1;

    var rowcount=document.getElementById('attdntab').getElementsByTagName("tr").length;
    //alert(rowcount);
    var timesheet=document.getElementById('timesheet').value;
    var todaydate=document.getElementById('todaydate').value;
    var presuffix=[];
    var singledouble=[];
    for(var j=0;j<rowcount-1;j++)
    {
      //alert(j);
      var tostatus=document.getElementById("todaystatus_"+j).value;
      if(tostatus=="AdjW")
      {
        var prefix = document.getElementById("prefix_"+j).checked;
        var suffix = document.getElementById("suffix_"+j).checked;

        if(prefix==true)
        {
        presuffix.push("prefix");
        }
        if(suffix==true)
        {
        presuffix.push("suffix");
        }
      }
      else
      {
        presuffix.push("");
      }

       var single = document.getElementById("single_"+j).checked;
       //alert(single);
      var double = document.getElementById("double_"+j).checked;
      // alert(double);

     
      if(single==true)
      {
           singledouble.push("single");
      }
     if(double==true)
      {
           singledouble.push("double");
      }
       
   // alert(singledouble[j]);
    }
    //console.log(presuffix);

    document.getElementById('formid').action="dailyentrynew_ajax1.php?oper=savedetails&rowcount="+rowcount+"&timesheet="+timesheet+"&todaydate="+todaydate+"singledouble="+singledouble+"presuffix="+presuffix;
    document.getElementById('formid').target='_self';
    document.getElementById('formid').submit();
}

function substatus(rn)
{

 var selectddd=document.getElementById('todaystatus_'+rn).value;
 //alert(selectddd);
 if(selectddd=="-1")
 {
   document.getElementById('substatus_'+rn).style.display="none";
 }
 if(selectddd=="Present")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
 }
 if(selectddd=="Absent")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
/*   document.getElementById('substatus').style.display="block";
  var str="<option value='adjl'>AdjLeave</option>";
  document.getElementById('substatus').innerHTML=str;*/
 }
 if(selectddd=="UPL")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="PL")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="hol")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="Tour")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="CL")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="ML")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="wo")
 {
   document.getElementById('substatus_'+rn).style.display="none";
   document.getElementById('substatus_'+rn).value="select";
   document.getElementById('prefixsuffix_'+rn).style.display="none";
/*   document.getElementById('substatus').style.display="block";
  var str="<option value='adjw'>AdjW</option>";
  document.getElementById('substatus').innerHTML=str;*/
 }
 if(selectddd=="halfday")
 {
    document.getElementById('halfdaydiv_'+rn).style.display="block";
   document.getElementById('substatus_'+rn).style.display="block";
  var str="<option value='hupl'>H-UPL</option><option value='hpl'>H-PL</option><option value='hcl'>H-CL</option><option value='hml'>H-ML</option>";
  document.getElementById('substatus_'+rn).innerHTML=str;
  document.getElementById('prefixsuffix_'+rn).style.display="none";
 }
 if(selectddd=="AdjW")
 {
   document.getElementById('substatus_'+rn).style.display="none";
 }
 if(selectddd=="AdjL")
 {
   document.getElementById('substatus_'+rn).style.display="none";
 }
 if(selectddd=="AdjW")
 {
   document.getElementById('prefixsuffix_'+rn).style.display="block";
   document.getElementById('suffix_'+rn).checked=true;
   document.getElementById('substatus_'+rn).value="select";
 }
 if(selectddd=="AdjL")
 {
   document.getElementById('prefixsuffix_'+rn).style.display="block";
   document.getElementById('prefix_'+rn).checked=true;
   document.getElementById('substatus_'+rn).value="select";
   //document.getElementById('adjustleave').style.display="block";
   //document.getElementById('adjdatetextbox').focus();
   document.getElementById('rowid').value=rn;
   var empid=document.getElementById('empid_'+rn).value;
  var url="dailyentry_ajax.php?sn=1&oper=adjworkfunction&empid="+empid;
  alert(url);
  postRequest1(url,"adjworkfunction");
 }
 
}
function focustoremark(kevent)
{
    if(kevent.keyCode == 13 )
    {
      var wo=document.getElementById('todaystatus').value;
       alert(wo);
      if(wo=="wo" || wo=="hol" || wo=="Absent" || wo=="UPL"|| wo=="Tour" || wo=="PL")
      {
       document.getElementById('timein1').value="00:00";
       document.getElementById('timeout1').value="00:00";
       document.getElementById('timein2').value="00:00";
       document.getElementById('timeout2').value="00:00";
       document.getElementById('timein3').value="00:00";
       document.getElementById('timeout3').value="00:00";
       document.getElementById('timein4').value="00:00";
       document.getElementById('timeout4').value="00:00";

       document.getElementById('totalwork').value="0";
       document.getElementById('overtime').value="0";
       document.getElementById('latehours').value="0";
       document.getElementById('remarks').value="0";
       document.getElementById('save').focus();
      }
      else if(wo == "Present")
      {
        document.getElementById('todaystatusbitfortimein1').value="1";
        var todaystatusbitfortimein1=document.getElementById('todaystatusbitfortimein1').value;
        if(todaystatusbitfortimein1 == 1)
        {
          document.getElementById('timein1').focus();
          document.getElementById('timein1').select();
        }
      }
      else if(wo == "AdjW")
      {
        document.getElementById('todaystatusbitfortimein1').value="1";
        var todaystatusbitfortimein1=document.getElementById('todaystatusbitfortimein1').value;
        if(todaystatusbitfortimein1 == 1)
        {
          document.getElementById('timein1').focus();
          document.getElementById('timein1').select();
        }
      }
      else
      {
      document.getElementById('remarks').focus();
      }

    }
}
function halfdayfocustime1(kevent)
{
  if(kevent.keyCode==13)
  {
        document.getElementById('todaystatusbitfortimein1').value="1";
        var todaystatusbitfortimein1=document.getElementById('todaystatusbitfortimein1').value;
        if(todaystatusbitfortimein1 == 1)
        {
          document.getElementById('timein1').focus();
          document.getElementById('timein1').select();
        }
  }
}
function intime1(kevent,rn)
{
var todaystatusbitfortimein1=document.getElementById('todaystatusbitfortimein1_'+rn).value;
             if(kevent.keyCode == 13)
             {
              document.getElementById('todaystatusbitfortimein1_'+rn).value="0";
             }
if(todaystatusbitfortimein1 == 0)
{
  var timein1=document.getElementById('timein1_'+rn).value;
        if(timein1 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein1_'+rn).value="00:00";
                  document.getElementById('timeout1_'+rn).focus();
                  document.getElementById('timeout1_'+rn).select();
             }
        }
        else
        {
              var length = timein1.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein1_'+rn).value=timein1+"0:00";
                        if (timein1 >="00:00" && timein1 <="12:00")
                        {
                            document.getElementById('ampmin1_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin1_'+rn).value="PM";
                        }
                        document.getElementById('timeout1_'+rn).focus();
                        document.getElementById('timeout1_'+rn).select();
                    }
              }
              else
              {
                     if(length == 2 && ( timein1.indexOf(":") <= -1 ))
                     {
                      document.getElementById('timein1_'+rn).value=timein1+":";
                     }
                     var s=timein1.charAt(3);
                     if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                     {
                          if(kevent.keyCode == 13)
                          {
                                       if(length !=5)
                                       {
                                         document.getElementById('timein1_'+rn).value=timein1+"0";
                                       }
                                       document.getElementById('timeout1_'+rn).focus();
                                       document.getElementById('timeout1_'+rn).select();

                                       var timein1=document.getElementById('timein1_'+rn).value;
                                       if (timein1 >="00:00" && timein1 <="12:00")
                                       {
                                         document.getElementById('ampmin1_'+rn).value="AM";
                                       }
                                       else
                                       {
                                         document.getElementById('ampmin1_'+rn).value="PM";
                                       }
                                         document.getElementById('timeout1_'+rn).focus();
                                         document.getElementById('timeout1_'+rn).select();
                          }
                     }
                    if(length == 3)
                     {
                          if(kevent.keyCode == 13)
                          {
                              document.getElementById('timein1_'+rn).value=timein1+"0";
                              document.getElementById('timeout1_'+rn).focus();
                              document.getElementById('timeout1_'+rn).select();
                          }
                     }
                     if(length == 5)
                     {
                          if(kevent.keyCode == 13)
                          {
                               document.getElementById('timeout1_'+rn).focus();
                                document.getElementById('timeout1_'+rn).select();
                          }
                     }
              }

        }

}

}
function outtime1(kevent,rn)
{
  var timeout1=document.getElementById('timeout1_'+rn).value;
        if(timeout1 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout1_'+rn).value="00:00";
                  document.getElementById('timein2_'+rn).focus();
                  document.getElementById('timein2_'+rn).select();
             }
        }
        else
        {
              var length = timeout1.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout1_'+rn).value=timeout1+"0:00";
                        if (timeout1 >="00:00" && timeout1 <="12:00")
                        {
                            document.getElementById('ampmout1_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout1_'+rn).value="PM";
                        }
                        document.getElementById('timein2_'+rn).focus();
                        document.getElementById('timein2_'+rn).select();
                    }
              }
              else
              {
                         if(length == 2 && ( timeout1.indexOf(":") <= -1 ))
                         {
                          document.getElementById('timeout1_'+rn).value=timeout1+":";
                         }
                         var s=timeout1.charAt(3);
                         if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                         {
                              if(kevent.keyCode == 13)
                              {
                                           if(length !=5)
                                           {
                                             document.getElementById('timeout1_'+rn).value=timeout1+"0";
                                           }
                                           document.getElementById('timein2_'+rn).focus();
                                           document.getElementById('timein2_'+rn).select();

                                           var timeout1=document.getElementById('timeout1_'+rn).value;
                                           if (timeout1 >="00:00" && timeout1 <="12:00")
                                           {
                                             document.getElementById('ampmout1_'+rn).value="AM";
                                           }
                                           else
                                           {
                                             document.getElementById('ampmout1_'+rn).value="PM";
                                           }
                                           document.getElementById('timein2_'+rn).focus();
                                           document.getElementById('timein2_'+rn).select();
                              }
                         }
                        if(length == 3)
                         {
                              if(kevent.keyCode == 13)
                              {
                                  document.getElementById('timeout1_'+rn).value=timeout1+"0";
                                  document.getElementById('timein2_'+rn).focus();
                                  document.getElementById('timein2_'+rn).select();
                              }
                         }
                                if(length == 5)
                                {
                                     if(kevent.keyCode == 13)
                                     {
                                          document.getElementById('timein2_'+rn).focus();
                                          document.getElementById('timein2_'+rn).select();
                                      }
                                }
                }

         }
}
function intime2(kevent,rn)
{
  var timein2=document.getElementById('timein2_'+rn).value;
        if(timein2 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein2_'+rn).value="00:00";
                  document.getElementById('timeout2_'+rn).focus();
                  document.getElementById('timeout2_'+rn).select();
             }
        }
        else
        {
              var length = timein2.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein2_'+rn).value=timein2+"0:00";
                        if (timein2 >="00:00" && timein2 <="12:00")
                        {
                            document.getElementById('ampmin2_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin2_'+rn).value="PM";
                        }
                        document.getElementById('timeout2_'+rn).focus();
                        document.getElementById('timeout2_'+rn).select();
                    }
              }
              else
              {
                        if(length == 2 && ( timein2.indexOf(":") <= -1 ))
                        {
                         document.getElementById('timein2_'+rn).value=timein2+":";
                        }
                        var s=timein2.charAt(3);
                        if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                        {
                             if(kevent.keyCode == 13)
                             {
                                          if(length !=5)
                                          {
                                            document.getElementById('timein2_'+rn).value=timein2+"0";
                                          }
                                          document.getElementById('timeout2_'+rn).focus();
                                          document.getElementById('timeout2_'+rn).select();

                                          var timein2=document.getElementById('timein2_'+rn).value;
                                          if (timein2 >="00:00" && timein2 <="12:00")
                                          {
                                            document.getElementById('ampmin2_'+rn).value="AM";
                                          }
                                          else
                                          {
                                            document.getElementById('ampmin2_'+rn).value="PM";
                                          }
                                          document.getElementById('timeout2_'+rn).focus();
                                          document.getElementById('timeout2_'+rn).select();
                             }
                        }
                       if(length == 3)
                        {
                             if(kevent.keyCode == 13)
                             {
                                 document.getElementById('timein2_'+rn).value=timein2+"0";
                                 document.getElementById('timeout2_'+rn).focus();
                                 document.getElementById('timeout2_'+rn).select();
                             }
                        }
                        if(length == 5)
                        {
                          if(kevent.keyCode == 13)
                          {
                              document.getElementById('timeout2_'+rn).focus();
                              document.getElementById('timeout2_'+rn).select();
                          }
                        }
              }
        }
}
function outtime2(kevent,rn)
{
  var timeout2=document.getElementById('timeout2_'+rn).value;
        if(timeout2 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout2_'+rn).value="00:00";
                  document.getElementById('timein3_'+rn).focus();
                  document.getElementById('timein3_'+rn).select();
             }
        }
        else
        {
              var length = timeout2.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout2_'+rn).value=timeout2+"0:00";
                        if (timeout2 >="00:00" && timeout2 <="12:00")
                        {
                            document.getElementById('ampmout2_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout2_'+rn).value="PM";
                        }
                        document.getElementById('timein3_'+rn).focus();
                        document.getElementById('timein3_'+rn).select();
                    }
              }
              else
              {
                      if(length == 2 && ( timeout2.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timeout2_'+rn).value=timeout2+":";
                      }
                      var s=timeout2.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timeout2_'+rn).value=timeout2+"0";
                                        }
                                        document.getElementById('timein3_'+rn).focus();
                                        document.getElementById('timein3_'+rn).select();

                                        var timeout2=document.getElementById('timeout2_'+rn).value;
                                        if (timeout2 >="00:00" && timeout2 <="12:00")
                                        {
                                          document.getElementById('ampmout2_'+rn).value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmout2_'+rn).value="PM";
                                        }
                                        document.getElementById('timein3_'+rn).focus();
                                        document.getElementById('timein3_'+rn).select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timeout2_'+rn).value=timeout2+"0";
                               document.getElementById('timein3_'+rn).focus();
                               document.getElementById('timein3_'+rn).select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timein3_'+rn).focus();
                            document.getElementById('timein3_'+rn).select();
                        }
                      }
            }
        }
}
function intime3(kevent,rn)
{
  var timein3=document.getElementById('timein3_'+rn).value;
        if(timein3 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein3_'+rn).value="00:00";
                  document.getElementById('timeout3_'+rn).focus();
                  document.getElementById('timeout3_'+rn).select();
             }
        }
        else
        {
              var length = timein3.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein3_'+rn).value=timein3+"0:00";
                        if (timein3 >="00:00" && timein3 <="12:00")
                        {
                            document.getElementById('ampmin3_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin3_'+rn).value="PM";
                        }
                        document.getElementById('timeout3_'+rn).focus();
                        document.getElementById('timeout3_'+rn).select();
                    }
              }
              else
              {
                       if(length == 2 && ( timein3.indexOf(":") <= -1 ))
                       {
                        document.getElementById('timein3_'+rn).value=timein3+":";
                       }
                       var s=timein3.charAt(3);
                       if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                       {
                            if(kevent.keyCode == 13)
                            {
                                         if(length !=5)
                                         {
                                           document.getElementById('timein3_'+rn).value=timein3+"0";
                                         }
                                         document.getElementById('timeout3_'+rn).focus();
                                         document.getElementById('timeout3_'+rn).select();

                                         var timein3=document.getElementById('timein3_'+rn).value;
                                         if (timein3 >="00:00" && timein3 <="12:00")
                                         {
                                           document.getElementById('ampmin3_'+rn).value="AM";
                                         }
                                         else
                                         {
                                           document.getElementById('ampmin3_'+rn).value="PM";
                                         }
                                         document.getElementById('timeout3_'+rn).focus();
                                         document.getElementById('timeout3_'+rn).select();
                            }
                       }
                      if(length == 3)
                       {
                            if(kevent.keyCode == 13)
                            {
                                document.getElementById('timein3_'+rn).value=timein3+"0";
                                document.getElementById('timeout3_'+rn).focus();
                                document.getElementById('timeout3_'+rn).select();
                            }
                       }
                       if(length == 5)
                       {
                         if(kevent.keyCode == 13)
                         {
                             document.getElementById('timeout3_'+rn).focus();
                             document.getElementById('timeout3_'+rn).select();
                         }
                       }
              }
        }
}
function outtime3(kevent,rn)
{
  var timeout3=document.getElementById('timeout3_'+rn).value;
        if(timeout3 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout3_'+rn).value="00:00";
                  document.getElementById('timein4_'+rn).focus();
                    document.getElementById('timein4_'+rn).select();
             }
        }
        else
        {
              var length = timeout3.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout3_'+rn).value=timeout3+"0:00";
                        if (timeout3 >="00:00" && timeout3 <="12:00")
                        {
                            document.getElementById('ampmout3_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout3_'+rn).value="PM";
                        }
                        document.getElementById('timein4_'+rn).focus();
                        document.getElementById('timein4_'+rn).select();
                    }
              }
              else
              {
                      if(length == 2 && ( timeout3.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timeout3_'+rn).value=timeout3+":";
                      }
                      var s=timeout3.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timeout3_'+rn).value=timeout3+"0";
                                        }
                                        document.getElementById('timein4_'+rn).focus();
                                        document.getElementById('timein4_'+rn).select();

                                        var timeout3=document.getElementById('timeout3_'+rn).value;
                                        if (timeout3 >="00:00" && timeout3 <="12:00")
                                        {
                                          document.getElementById('ampmout3_'+rn).value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmout3_'+rn).value="PM";
                                        }
                                        document.getElementById('timein4_'+rn).focus();
                                        document.getElementById('timein4_'+rn).select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timeout3_'+rn).value=timeout3+"0";
                               document.getElementById('timein4_'+rn).focus();
                               document.getElementById('timein4_'+rn).select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timein4_'+rn).focus();
                            document.getElementById('timein4_'+rn).select();
                        }
                      }
              }
        }
}
function intime4(kevent,rn)
{
  var timein4=document.getElementById('timein4_'+rn).value;
        if(timein4 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein4_'+rn).value="00:00";
                  document.getElementById('timeout4_'+rn).focus();
                  document.getElementById('timeout4_'+rn).select();
             }
        }
        else
        {
              var length = timein4.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein4_'+rn).value=timein4+"0:00";
                        if (timein4 >="00:00" && timein4 <="12:00")
                        {
                            document.getElementById('ampmin4_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin4_'+rn).value="PM";
                        }
                        document.getElementById('timeout4_'+rn).focus();
                         document.getElementById('timeout4_'+rn).select();
                    }
              }
              else
              {
                      if(length == 2 && ( timein4.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timein4_'+rn).value=timein4+":";
                      }
                      var s=timein4.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timein4_'+rn).value=timein4+"0";
                                        }
                                        document.getElementById('timeout4_'+rn).focus();
                                        document.getElementById('timeout4_'+rn).select();

                                        var timein4=document.getElementById('timein4_'+rn).value;
                                        if (timein4 >="00:00" && timein4 <="12:00")
                                        {
                                          document.getElementById('ampmin4_'+rn).value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmin4_'+rn).value="PM";
                                        }
                                        document.getElementById('timeout4_'+rn).focus();
                                        document.getElementById('timeout4_'+rn).select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timein4_'+rn).value=timein4+"0";
                               document.getElementById('timeout4_'+rn).focus();
                               document.getElementById('timeout4_'+rn).select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timeout4_'+rn).focus();
                            document.getElementById('timeout4_'+rn).select();
                        }
                      }
              }
        }
}
function outtime4(kevent,rn)
{
  var timeout4=document.getElementById('timeout4_'+rn).value;
        if(timeout4 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout4_'+rn).value="00:00";
             }
        }
        else
        {
              var length = timeout4.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout4_'+rn).value=timeout4+"0:00";
                        if (timeout4 >="00:00" && timeout4 <="12:00")
                        {
                            document.getElementById('ampmout4_'+rn).value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout4_'+rn).value="PM";
                        }
                    }
              }
              else
              {
                         if(length == 2 && ( timeout4.indexOf(":") <= -1 ))
                         {
                          document.getElementById('timeout4_'+rn).value=timeout4+":";
                         }
                         var s=timeout4.charAt(3);

                         if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                         {
                              if(kevent.keyCode == 13)
                              {
                                           if(length !=5)
                                           {
                                             document.getElementById('timeout4_'+rn).value=timeout4+"0";
                                           }


                                           var timeout4=document.getElementById('timeout4_'+rn).value;
                                           if (timeout4 >="00:00" && timeout4 <="12:00")
                                           {
                                             document.getElementById('ampmout4_'+rn).value="AM";
                                           }
                                           else
                                           {
                                             document.getElementById('ampmout4_'+rn).value="PM";
                                           }

                              }
                         }
                        if(length == 3)
                         {
                              if(kevent.keyCode == 13)
                              {
                                  document.getElementById('timeout4_'+rn).value=timeout4+"0";
                              }
                         }
              }
        }
    if(kevent.keyCode == 13 )
    {
      /////////////earlier code
  /*  var timeout4=document.getElementById('timeout4').value
       if (timeout4=="")
       {
       document.getElementById('timeout4').value="00:00";
       }
       if (timeout4>="00:00" && timeout4<="12:00")
       {
         document.getElementById('ampmout4').value="AM";
       }
       else
       {
         document.getElementById('ampmout4').value="PM";
       }*/
       /////////////end of earlier code
        var timein1=document.getElementById('timein1_'+rn).value;
        var timeout1=document.getElementById('timeout1_'+rn).value;
        var timein2=document.getElementById('timein2_'+rn).value;
        var timeout2=document.getElementById('timeout2_'+rn).value;
        var timein3=document.getElementById('timein3_'+rn).value;
        var timeout3=document.getElementById('timeout3_'+rn).value;
        var timein4=document.getElementById('timein4_'+rn).value;
        var timeout4=document.getElementById('timeout4_'+rn).value;



        var officework=document.getElementById('staffwrk_'+rn).innerHTML;
        //ert(officework);
        var strwohol=document.getElementById('str_'+rn).innerHTML;
        //alert(strwohol);
        if(timeout1 == "00:00" &&  timein2 == "00:00" && timeout2 == "00:00" && timein3 == "00:00" && timeout3 == "00:00" && timein4 == "00:00" && timeout4 == "00:00")
        {
            document.getElementById('totalwork_'+rn).value="0";
            document.getElementById('overtime_'+rn).value="0";
            document.getElementById('latehours_'+rn).value="0";

            document.getElementById('remarks_'+rn).focus();
        }
        else
        {
        //var firstdiff = timein1 - timeout1;


        //'--------------Time In1,Out1-----------------
         var in1=timein1.split(':');
         var out1=timeout1.split(':');
         var in2=timein2.split(':');
         var out2=timeout2.split(':');
         var in3=timein3.split(':');
         var out3=timeout3.split(':');
         var in4=timein4.split(':');
         var out4=timeout4.split(':');
         var TXtTotalWork="00:00";
         var TxtOTHours="00:00";
         var TxtLTHrs="00:00";
         var Text1="0.0";
         var Text2="0.0";
         var Text3="0.0";
         var Text4="0.0";
         //alert(Text3);
         TxtOTHours1=TxtOTHours.split(':');
         TXtTotalWork1=TXtTotalWork.split(':');
         TxtLTHrs1=TxtLTHrs.split(':');



             if(timeout1!="00:00")
            //If (parseInt(out1[0],10)>"00")
            {
                var i = parseInt(out1[0],10) - parseInt(in1[0],10);

                if (i < 0)
                {
                    i = 24 + i;
                }

                

                var j = parseInt(out1[1],10) -parseInt(in1[1],10);

               
                if (j < 0)
                {
                    j = 60 + j ;
                    i = i - 1 ;
                }

                
                

                Text1 = i+"."+j;


           }

           //'--------------Time In2,Out2-----------------


              if (timeout2!= "00:00")
              {
                  if (timein2 == "00:00" && timeout1 == "00:00")
                  {
                          var i = parseInt(out2[0],10) - parseInt(in1[0],10);

                          if (i < 0)
                          {
                             i = 24 + i;
                          }

                          var j = parseInt(out2[1],10) - parseInt(in1[1],10);

                          if (j < 0)
                          {
                              j = 60 + j;
                              i = i - 1;
                          }
                  }
                  else
                  {
                         var i = parseInt(out2[0],10) -parseInt(in2[0],10);

                          if (i < 0)
                          {
                              i = 24 + i;
                          }


                          var j = parseInt(out2[1],10) -parseInt(in2[1],10);

                          if (j < 0)
                          {
                              j = 60 + j;
                              i = i - 1;
                          }
                   }

                           Text2 =i+"."+j;


              }

              //'--------------Time In3,Out3-----------------
              if (timeout3!= "00:00")
              {

                  var i = parseInt(out3[0],10) -parseInt(in3[0],10);

                            if (i < 0)
                          {
                             i = 24 + i;
                          }

                          var j = parseInt(out3[1],10) - parseInt(in3[1],10);

                          if (j < 0)
                          {
                              j = 60 + j;
                              i = i - 1;
                          }

                  Text3 =i+"."+j;

              }
             // '--------------Time In4,Out4-----------------
              if(timeout4!= "00:00")
              {
                var i = parseInt(out4[0],10) -parseInt(in4[0],10);

                            if (i < 0)
                          {
                             i = 24 + i;
                          }

                          var j = parseInt(out4[1],10) - parseInt(in4[1],10);

                          if (j < 0)
                          {
                              j = 60 + j;
                              i = i - 1;
                          }

                  Text4 = i+"."+j;


              }


             // '----------------------------------------------
              if (Text2 == "")
              {
                  Text2 = 0.0;
              }
              if (Text3 == "")
              {
                  Text3 = 0.0;
              }
              if (Text4 == "")
              {
                  Text4 = 0.0;
              }

              //alert(Text1);
              //alert(Text2);
              //alert(Text3);
              //alert(Text4);

               Text1=Text1.split('.');
               Text2=Text2.split('.');
               Text3=Text3.split('.');
               Text4=Text4.split('.');

              TXtTotalWork1=TXtTotalWork.split(':');

              TXtTotalWork1[0] = parseInt(Text1[0]) + parseInt(Text2[0]) + parseInt(Text3[0])+ parseInt(Text4[0]);

              //alert(TXtTotalWork1);

              var k =parseInt(Text1[1]) + parseInt(Text2[1]) + parseInt(Text3[1])+ parseInt(Text4[1]);



              TXtTotalWork=TXtTotalWork1[0]+":"+k;

               //alert(TXtTotalWork);

               TXtTotalWork1=TXtTotalWork.split(':');

              if (k == 60)
              {
                  TXtTotalWork=TXtTotalWork1[0]+":"+k;
                  TXtTotalWork1[0] = parseInt(TXtTotalWork1[0]) + 1;
                  if(k=="60")
                  {
                    k="00";          //added here for rounding if minute part is 60
                  }
                  TXtTotalWork = TXtTotalWork1[0]+":"+k;

              }
              if (k == 0)
              {
                  TXtTotalWork = TXtTotalWork;
              }

              if (k > 60)
              {
                    TXtTotalWork=TXtTotalWork1[0]+":"+k;
                  TXtTotalWork = (parseInt(TXtTotalWork1[0]) + 1)+":"+Math.abs(60 - k);
                    TXtTotalWork1=TXtTotalWork.split(':');
                   //alert("value"+TXtTotalWork[2]+TXtTotalWork[3]);
                   k=TXtTotalWork[2]+TXtTotalWork[3];
              }
              else if(k < 60 && k > 0)
              {
                    TXtTotalWork=TXtTotalWork1[0]+":"+k;

                    TXtTotalWork=TXtTotalWork1[0]+":"+Math.abs(0 - k);
                    TXtTotalWork1=TXtTotalWork.split(':');

              }

              //var totalwork = TXtTotalWork;
              var iHoursComparision = 8;

              //govind  code for ot cal

             var CmbTodayStatus=document.getElementById('todaystatus_'+rn).value;
             var DTPicker3 = TXtTotalWork;
            if (CmbTodayStatus == "Half-Day")
            {
                var DTPicker4 = "04:00";
                iHoursComparision = 4;
            }
            else
            {
                var DTPicker4 = "08:00";
                iHoursComparision = 8 ;
            }

              //alert(TXtTotalWork[0]);
if ((TXtTotalWork1[0]) > iHoursComparision)
{
       //alert(officework);
     TxtOTHours1=TxtOTHours.split(':');
     TxtOTHours1[0] = (parseInt(TXtTotalWork1[0])) - parseInt(iHoursComparision);
      //alert(TxtOTHours1[1]) ;
  TxtOTHours = TxtOTHours1[0]+":"+k;


    if (officework == "O")
    {
         //alert("hi2");
         TxtOTHours="00:00";
         TxtLTHrs="00:00";
         var DTPicker6 = TxtOTHours;
         //DTPicker6 = DTPicker6.replace(".", ":");
         var DTPicker7 = TxtLTHrs;
         // DTPicker7 = DTPicker7.replace(".", ":");

    }


        if (strwohol == "W.O." && CmbTodayStatus == "Present")
        {
             TxtLTHrs = "00:00";
             TxtOTHours = TXtTotalWork;
        }

        if(strwohol == "W.O." && (CmbTodayStatus == "AdjW." || CmbTodayStatus == "TOUR"))
        {
            TxtLTHrs = "00:00";
            TxtOTHours = TxtOTHours;
        }


        if (strwohol == "Hol." && CmbTodayStatus == "Present")
        {

           TxtLTHrs="00:00";
            TxtOTHours= TXtTotalWork;
        }

        if (strwohol == "Hol." && ((CmbTodayStatus) == "AdjW." || (CmbTodayStatus) == "TOUR"))
        {
            TxtLTHrs="00:00";
            TxtOTHours= TxtOTHours;
        }

}
else if (TXtTotalWork1[0] >= iHoursComparision && (TXtTotalWork1[1]) >= 0)
{

/*    if(TXtTotalWork1[1]== "60")
    {
      TXtTotalWork1[0]=TXtTotalWork1[0]+1;
      TXtTotalWork1[1]="00";
    }*/
     //alert(TXtTotalWork1[0]);
    //TXtTotalWork = TXtTotalWork;
    TxtOTHours1=TxtOTHours.split(':');
    TxtOTHours1[0] = (parseInt(TXtTotalWork[0])) - parseInt(iHoursComparision);
    if (TxtOTHours1[0]==0)
    {
       TxtOTHours1[0]="00";    //append 00 when othours comes like "0:30"
    }

    TxtOTHours = TxtOTHours1[0]+":"+k;

    if (TxtOTHours < "00:30")
    {
        TXtTotalWork = "08:00";
        TxtOTHours = "00:00";
    }

    if (officework == "O")
    {
      //alert("hi");
      TxtOTHours="00:00";
         TxtLTHrs="00:00";
        var DTPicker6 = (TxtOTHours);
         //DTPicker6 = DTPicker6.replace(".", ":");
         var DTPicker7 = (TxtLTHrs);
         // DTPicker7 = DTPicker7.replace(".", ":");
        //Exit Sub
    }


   if  (officework == "W")
   {
        if (strwohol== "W.O." && (CmbTodayStatus) == "Present")
        {
             TxtLTHrs="00:00";
            TxtOTHours = TXtTotalWork;
        }

        if (strwohol== "W.O." && (CmbTodayStatus) == "AdjW.")
        {
             TxtLTHrs="00:00";
            TxtOTHours = TxtOTHours;
        }


        if (strwohol== "Hol." && (CmbTodayStatus) == "Present")
        {
             TxtLTHrs="00:00";
            TxtOTHours = TXtTotalWork;
        }

        if (strwohol== "Hol." && (CmbTodayStatus) == "AdjW.")
        {
             TxtLTHrs="00:00";
            TxtOTHours = TxtOTHours;
        }



    }
   }

else if (TXtTotalWork1[0] < iHoursComparision)
{
   if(TXtTotalWork1[1] == 60)  //added code on 12 april
   {
     TXtTotalWork1[1]="00";
   }
   TXtTotalWork = TXtTotalWork1[0]+":"+TXtTotalWork1[1];

   TXtTotalWork1=TXtTotalWork.split(":");


   var mn = 0;
   var hr = 0;

   var x=iHoursComparision*60;
   var y=TXtTotalWork1[0]*60;

   //var tm = Abs(DateDiff("n", Format(Date & " " & DTPicker4.Value, "dd/mm/yyyy hh:nn"), Format(Date & " " & DTPicker3.Value, "dd/mm/yyyy hh:nn")))
   var tm=(x-(y))-parseInt(TXtTotalWork1[1]);



   if (tm > 60)
   {
        mn = (tm % 60);
        hr = parseInt(tm / 60);
        TxtLTHrs = hr+":"+mn;

   }
   else if (tm == 60)
   {
        TxtLTHrs = "01:00";
   }
   else
   {
        mn = tm % 60;
        TxtLTHrs = hr+":"+mn;

   }

   if (officework == "O")
   {
        //alert("hi3");
        TxtOTHours = "00:00";
        TxtLTHrs = "00:00";
        var DTPicker6= TxtOTHours;
        //var DTPicker6= DTPicker6.replace( ".", ":");
        var DTPicker7 = TxtLTHrs;
       // var DTPicker7= DTPicker7.replace( ".", ":")

    }


   if (officework == "W")
   {
        if (strwohol == "W.O." && (CmbTodayStatus) == "Present")
        {
            TxtLTHrs = "00:00";
            TxtOTHours = TXtTotalWork;
        }

        if (strwohol == "W.O." && (CmbTodayStatus) == "AdjW.")
        {
             TxtLTHrs = "00:00";
             TxtOTHours = "00:00";
        }


        if (strwohol == "Hol." && (CmbTodayStatus) == "Present")
        {
            TxtLTHrs = "00:00";
            TxtOTHours = TXtTotalWork;
        }

        if (strwohol == "Hol."  && (CmbTodayStatus) == "AdjW.")
        {
             TxtLTHrs = "00:00";
             TxtOTHours = "00:00";
        }
    }

}
            //code to set OT zero for half day and emp is worker
            var staffwrk =document.getElementById('staffwrk_'+rn).innerHTML;
            var todaystatus =document.getElementById('todaystatus_'+rn).value;
            if(staffwrk=='W' && todaystatus=="halfday")
            {
                document.getElementById('latehours_'+rn).value="00:00";
            }
            else
            {
            document.getElementById('latehours_'+rn).value=TxtLTHrs;
            }
             //end of code to set OT zero for half day and emp is worker
            
            if (officework == "O" && strwohol== "W.O." && (CmbTodayStatus) == "Present")
             {
                 TxtOTHours = "00:00";
                 TxtLTHrs = "00:00";
             }

            document.getElementById('overtime_'+rn).value=TxtOTHours;
            document.getElementById('totalwork_'+rn).value=TXtTotalWork;


              //end govind code
        }

/*         document.getElementById('single').disabled=true;
         document.getElementById('double').disabled=true;*/
      //focus to remark
      document.getElementById('remarks_'+rn).focus();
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
function scandetails() {
    var rowcount = document.getElementById('attdntab').getElementsByTagName("tr").length;
    var empiarr = [];

    var todaydateEl = document.getElementById('todaydate');
    var todaydate = todaydateEl ? todaydateEl.value : "";

    // Read active/inactive bit once
    var active_inactivebitEl = document.querySelector('input[name="active_inactivebit"]:checked');
    var active_inactivebit = active_inactivebitEl ? parseInt(active_inactivebitEl.value) : 0;

    for (var j = 0; j < rowcount; j++) {
        var statusEl = document.getElementById("todaystatus_" + j);
        var stat = statusEl ? statusEl.value.trim().toUpperCase() : "";

        // Rule 1: If WO found, stop everything
        if (stat === 'WO') {
            alert('Data Processing Completed');
            document.getElementById('savesheet').disabled = false;
            document.getElementById('scansheet').disabled = true;
            return;
        }

        // Rule 2: If active_inactivebit = 1 and HOL found, stop everything
        if (active_inactivebit === 1 && stat === 'HOL') {
            alert('Data Processing Completed');
            document.getElementById('savesheet').disabled = false;
            document.getElementById('scansheet').disabled = true;
            return;
        }

        // Rule 3: If PL, skip this employee but continue loop
        if (stat === 'PL' || stat === 'PL/2' || stat === 'ML' || stat === 'UPL' || stat === 'PL') {
            continue;
        }

        // Otherwise, push \employee ID
        var eidEl = document.getElementById("empid_" + j);
        var eid = eidEl ? eidEl.value : "";
        if (eid !== "") {
            empiarr.push(eid);
        }
    }

    // Only proceed if there are employees to scan
    if (empiarr.length > 0) {
        document.getElementById('processBar').innerHTML = processbar;

        var url = "dailyentrynew_ajax1.php?sn=1&oper=scandetails" +
            "&empiarr=" + encodeURIComponent(empiarr.join(',')) +
            "&todaydate=" + encodeURIComponent(todaydate) +
            "&rowcount=" + rowcount;

        postRequest(url, "scandetails");
    } else {
        // Nothing to process
        alert("No employees to process.");
        document.getElementById('savesheet').disabled = false;
        document.getElementById('scansheet').disabled = true;
    }
}


function abc()

{
                document.getElementById('todaydate').disabled=false;

}