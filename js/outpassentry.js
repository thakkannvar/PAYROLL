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
      if(fromFunction=='savedetails')
        {



           if(str==1)
           {
           alert("Record saved successfully.");
           window.location.href='outpassentry.php'
           }
           else
           {

           alert("Record saving Failed.");
         window.location.href='outpassentry.php'

          
           }
       }

}




function intime1(kevent)
{
var todaystatusbitfortimein1=document.getElementById('todaystatusbitfortimein1').value;
             if(kevent.keyCode == 13)
             {
              document.getElementById('todaystatusbitfortimein1').value="0";
             }
if(todaystatusbitfortimein1 == 0)
{
  var timein1=document.getElementById('timein1').value;
        if(timein1 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein1').value="00:00";
                  document.getElementById('timeout1').focus();
                  document.getElementById('timeout1').select();
             }
        }
        else
        {
              var length = timein1.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein1').value=timein1+"0:00";
                        if (timein1 >="00:00" && timein1 <="12:00")
                        {
                            document.getElementById('ampmin1').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin1').value="PM";
                        }
                        document.getElementById('timeout1').focus();
                        document.getElementById('timeout1').select();
                    }
              }
              else
              {
                     if(length == 2 && ( timein1.indexOf(":") <= -1 ))
                     {
                      document.getElementById('timein1').value=timein1+":";
                     }
                     var s=timein1.charAt(3);
                     if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                     {
                          if(kevent.keyCode == 13)
                          {
                                       if(length !=5)
                                       {
                                         document.getElementById('timein1').value=timein1+"0";
                                       }
                                       document.getElementById('timeout1').focus();
                                       document.getElementById('timeout1').select();

                                       var timein1=document.getElementById('timein1').value;
                                       if (timein1 >="00:00" && timein1 <="12:00")
                                       {
                                         document.getElementById('ampmin1').value="AM";
                                       }
                                       else
                                       {
                                         document.getElementById('ampmin1').value="PM";
                                       }
                                         document.getElementById('timeout1').focus();
                                         document.getElementById('timeout1').select();
                          }
                     }
                    if(length == 3)
                     {
                          if(kevent.keyCode == 13)
                          {
                              document.getElementById('timein1').value=timein1+"0";
                              document.getElementById('timeout1').focus();
                              document.getElementById('timeout1').select();
                          }
                     }
                     if(length == 5)
                     {
                          if(kevent.keyCode == 13)
                          {
                               document.getElementById('timeout1').focus();
                                document.getElementById('timeout1').select();
                          }
                     }
              }

        }

}

}


function outtime1(kevent)
{
  var timeout1=document.getElementById('timeout1').value;

  var timein1=document.getElementById('timein1').value;
  var timeout1=document.getElementById('timeout1').value;


       if(timeout1 == "00:00" &&  timein2 == "00:00" )
        {
            document.getElementById('totalhours').value="0";
         

        }
        else
        {


        //'--------------Time In1,Out1-----------------
         var in1=timein1.split(':');
         var out1=timeout1.split(':');
       
         var TXtTotalWork="00:00";
       
         var Text1="0.0";
        
         
         TXtTotalWork1=TXtTotalWork.split(':');
        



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


               Text1=Text1.split('.');
            

              TXtTotalWork1=TXtTotalWork.split(':');

              TXtTotalWork1[0] = parseInt(Text1[0]);

              var k =parseInt(Text1[1]);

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
          }



        if(timeout1 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout1').value="00:00";

                document.getElementById('totalhours').value=TXtTotalWork;
                  
             }
        }
        else
        {
              var length = timeout1.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout1').value=timeout1+"0:00";
                        if (timeout1 >="00:00" && timeout1 <="12:00")
                        {
                            document.getElementById('ampmout1').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout1').value="PM";
                        }
                      document.getElementById('totalhours').value=TXtTotalWork;

                        
                    }
              }
              else
              {
                         if(length == 2 && ( timeout1.indexOf(":") <= -1 ))
                         {
                          document.getElementById('timeout1').value=timeout1+":";
                         }
                         var s=timeout1.charAt(3);
                         if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                         {
                              if(kevent.keyCode == 13)
                              {
                                           if(length !=5)
                                           {
                                             document.getElementById('timeout1').value=timeout1+"0";
                                           }
                                         
                document.getElementById('totalhours').value=TXtTotalWork;

                                           var timeout1=document.getElementById('timeout1').value;
                                           if (timeout1 >="00:00" && timeout1 <="12:00")
                                           {
                                             document.getElementById('ampmout1').value="AM";
                                           }
                                           else
                                           {
                                             document.getElementById('ampmout1').value="PM";
                                           }
                                    document.getElementById('totalhours').value=TXtTotalWork;

                                           
                              }
                         }
                        if(length == 3)
                         {
                              if(kevent.keyCode == 13)
                              {
                                  document.getElementById('timeout1').value=timeout1+"0";
                                   document.getElementById('totalhours').value=TXtTotalWork;

                              }
                         }
                                if(length == 5)
                                {
                                     if(kevent.keyCode == 13)
                                     {
                                      document.getElementById('totalhours').value=TXtTotalWork;
 
                                      }
                                }
                }
         }
}

function savedetails()
{

  var timein1=document.getElementById('timein1').value;
  var timeout1=document.getElementById('timeout1').value;
  var todaydate=document.getElementById('todaydate').value;
  var work=document.getElementById('work').value;
  var employee=document.getElementById('employee').value;
  var totalhours=document.getElementById('totalhours').value;

    var url="outpassentry_ajax.php?sn=1&oper=savedetails&timein1="+timein1+"&timeout1="+timeout1+"&todaydate="+todaydate+"&work="+work+"&employee="+employee+"&totalhours="+totalhours;
      postRequest1(url,"savedetails");
}

function newdata()
{
        document.getElementById('timein1').disabled=false;
        document.getElementById('timeout1').disabled=false;
        document.getElementById('work').disabled=false;
        document.getElementById('employee').disabled=false;
        document.getElementById('save').disabled=false;
        document.getElementById('new').disabled=true;

}