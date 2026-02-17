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

function adjustleave_close()
{
  $('body').keypress(function(e){
   // alert(e.which);
    if(e.which == 0){
        // Close my modal window
       // alert("keycode == 0");
       document.getElementById("adjustleave").style.display="none";

    }
});
}




function updatepage(str,fromFunction)
{
	  if(fromFunction=='toprecord')
        {
         //alert(str);
         var field=str.split("<###>");
         if(field[20]>0)
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value=field[4];
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value=field[8];
         document.getElementById('timeout1').value=field[9];
         document.getElementById('timein2').value=field[10];
         document.getElementById('timeout2').value=field[11];
         document.getElementById('timein3').value=field[12];
         document.getElementById('timeout3').value=field[13];
         document.getElementById('timein4').value=field[14];
         document.getElementById('timeout4').value=field[15];
         document.getElementById('totalwork').value=field[16];
         document.getElementById('overtime').value=field[17];
         document.getElementById('latehours').value=field[18];
         document.getElementById('remarks').value=field[19];
         document.getElementById('remarks').value=field[20];
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             document.getElementById('todaystatus').value=field[4];
         }
         else
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value="-1";
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('totalwork').value="";
         document.getElementById('overtime').value="";
         document.getElementById('latehours').value="";
         document.getElementById('remarks').value="";
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
         }
          document.getElementById('halfdaydiv').style.display="none";
          document.getElementById('prefixsuffix').style.display="none";
        }
	  if(fromFunction=='bottomrecord')
        {
         //alert(str);
         var field=str.split("<###>");
         if(field[20]>0)
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value=field[4];
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value=field[8];
         document.getElementById('timeout1').value=field[9];
         document.getElementById('timein2').value=field[10];
         document.getElementById('timeout2').value=field[11];
         document.getElementById('timein3').value=field[12];
         document.getElementById('timeout3').value=field[13];
         document.getElementById('timein4').value=field[14];
         document.getElementById('timeout4').value=field[15];
         document.getElementById('totalwork').value=field[16];
         document.getElementById('overtime').value=field[17];
         document.getElementById('latehours').value=field[18];
         document.getElementById('remarks').value=field[19];
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             document.getElementById('todaystatus').value=field[4];
         }
         else
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value="-1";
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('totalwork').value="";
         document.getElementById('overtime').value="";
         document.getElementById('latehours').value="";
         document.getElementById('remarks').value="";
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
         }
        document.getElementById('halfdaydiv').style.display="none";
        document.getElementById('prefixsuffix').style.display="none";
        }
	    if(fromFunction=='nextrecord')
        {
        //alert(str);
         var field=str.split("<###>");
         if(field[23]=="0")
         {
           bottomrecord();
         }
         else if(field[20] > 0)
         {

         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value=field[4];
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value=field[8];
         document.getElementById('timeout1').value=field[9];
         document.getElementById('timein2').value=field[10];
         document.getElementById('timeout2').value=field[11];
         document.getElementById('timein3').value=field[12];
         document.getElementById('timeout3').value=field[13];
         document.getElementById('timein4').value=field[14];
         document.getElementById('timeout4').value=field[15];
         document.getElementById('totalwork').value=field[16];
         document.getElementById('overtime').value=field[17];
         document.getElementById('latehours').value=field[18];
         document.getElementById('remarks').value=field[19];
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo' selected>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol' selected>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
            document.getElementById('todaystatus').value=field[4];
         }
         else
         {
             document.getElementById('branch').value=field[0];
             document.getElementById('empid').value=field[1];
             document.getElementById('name').value=field[2];
             document.getElementById('status').value=field[3];
             document.getElementById('todaystatus').value="-1";
             document.getElementById('balancecl').value=field[5];
             document.getElementById('balancepl').value=field[6];
             document.getElementById('balanceml').value=field[7];
             document.getElementById('timein1').value="";
             document.getElementById('timeout1').value="";
             document.getElementById('timein2').value="";
             document.getElementById('timeout2').value="";
             document.getElementById('timein3').value="";
             document.getElementById('timeout3').value="";
             document.getElementById('timein4').value="";
             document.getElementById('timeout4').value="";
             document.getElementById('totalwork').value="";
             document.getElementById('overtime').value="";
             document.getElementById('latehours').value="";
             document.getElementById('remarks').value="";
             document.getElementById('staffwrk').innerHTML=field[21];
             document.getElementById('str').innerHTML=field[22];
                 if(field[22]=="W.O.")
                 {
                    var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                    document.getElementById('todaystatus').innerHTML=str;
                 }
                 else if(field[22]=="HOL.")
                 {
                    var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                    document.getElementById('todaystatus').innerHTML=str;
                 }
                 else
                 {
                    var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                    document.getElementById('todaystatus').innerHTML=str;
                 }
         }
         document.getElementById('halfdaydiv').style.display="none";
         document.getElementById('prefixsuffix').style.display="none";
         }
	    if(fromFunction=='previousrecord')
        {
            //alert(str);
         var field=str.split("<###>");

         if(field[23]=="0")
         {
           toprecord();
         }
         else if(field[20] > 0)
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value=field[4];
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value=field[8];
         document.getElementById('timeout1').value=field[9];
         document.getElementById('timein2').value=field[10];
         document.getElementById('timeout2').value=field[11];
         document.getElementById('timein3').value=field[12];
         document.getElementById('timeout3').value=field[13];
         document.getElementById('timein4').value=field[14];
         document.getElementById('timeout4').value=field[15];
         document.getElementById('totalwork').value=field[16];
         document.getElementById('overtime').value=field[17];
         document.getElementById('latehours').value=field[18];
         document.getElementById('remarks').value=field[19];
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo' selected>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol' selected>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
              document.getElementById('todaystatus').value=field[4];
         }
         else
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value="-1";
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('totalwork').value="";
         document.getElementById('overtime').value="";
         document.getElementById('latehours').value="";
         document.getElementById('remarks').value="";
         document.getElementById('staffwrk').innerHTML=field[21];
         document.getElementById('str').innerHTML=field[22];
             if(field[22]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[22]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>PL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>PL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='CL'>CL</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
         }
         document.getElementById('halfdaydiv').style.display="none";
         document.getElementById('prefixsuffix').style.display="none";
       }
	    if(fromFunction=='savedetails')
        {
           var field=str.split("<###>");
           var date=field[0];
           document.getElementById('balancepl').value=field[1];
           document.getElementById('balanceml').value=field[2];
           // alert(field[2]);
           //alert(str);
           alert("Record saved successfully.");
           document.getElementById('next').focus();
        }
	    if(fromFunction=='adjworkfunction')
        {
            if(str == 0)
            {
              alert("There is no adjustment work.");
              document.getElementById('prefixsuffix').style.display="none";
              document.getElementById('todaystatus').value="select";
              return false;
            }
            else
            {
             document.getElementById('adjustleave').style.display="block";
            // document.getElementById('adjdatetextbox').focus();
             document.getElementById('adjustleave').innerHTML=str;
            }

        }
	    if(fromFunction=='settimesheetorder')
        {
              document.getElementById('timesheet').innerHTML=str;
              assign();
        }
	    if(fromFunction=='changetimesheet')
        {
        //alert(str);
         var field=str.split("<###>");
         if(field[22]>0 || field[22]=="0")
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
                  //alert(field[4]);

         document.getElementById('todaystatus').value=field[4];
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         // alert(field[7]);

         document.getElementById('timein1').value=field[8];
         document.getElementById('timeout1').value=field[9];
         document.getElementById('timein2').value=field[10];
         document.getElementById('timeout2').value=field[11];
         document.getElementById('timein3').value=field[12];
         document.getElementById('timeout3').value=field[13];
         document.getElementById('timein4').value=field[14];
         document.getElementById('timeout4').value=field[15];
         document.getElementById('totalwork').value=field[16];
         document.getElementById('overtime').value=field[17];
         document.getElementById('latehours').value=field[18];
         document.getElementById('remarks').value=field[19];
         document.getElementById('staffwrk').innerHTML=field[20];
         document.getElementById('str').innerHTML=field[21];

             if(field[21]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo' selected>W.O.</option><option value='Absent'>Absent</option><option value='PL'>CL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[21]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol' selected>HOL</option><option value='UPL'>UPL</option><option value='PL'>CL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>CL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
              document.getElementById('todaystatus').value=field[4];
         }
         else
         {
         document.getElementById('branch').value=field[0];
         document.getElementById('empid').value=field[1];
         document.getElementById('name').value=field[2];
         document.getElementById('status').value=field[3];
         document.getElementById('todaystatus').value="-1"
	 
         document.getElementById('balancecl').value=field[5];
         document.getElementById('balancepl').value=field[6];
         document.getElementById('balanceml').value=field[7];
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('totalwork').value="";
         document.getElementById('overtime').value="";
         document.getElementById('latehours').value="";
         document.getElementById('remarks').value="";
         document.getElementById('staffwrk').innerHTML=field[20];
         document.getElementById('str').innerHTML=field[21];

             if(field[21]=="W.O.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='wo'>W.O.</option><option value='Absent'>Absent</option><option value='PL'>CL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else if(field[21]=="HOL.")
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='AdjW'>AdjW</option><option value='hol'>HOL</option><option value='UPL'>UPL</option><option value='PL'>CL</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
             else
             {
                var str="<option value='select'></option><option value='Present'>Present</option><option value='Absent'>Absent</option><option value='UPL'>UPL</option><option value='PL'>CL</option><option value='hol'>Hol.</option><option value='wo'>W.O.</option><option value='Tour'>Tour</option><option value='VL'>VL</option><option value='halfday'>Half-Day</option><option value='AdjW'>AdjW.</option><option value='AdjL'>AdjL.</option>";
                document.getElementById('todaystatus').innerHTML=str;
             }
         }

        document.getElementById('halfdaydiv').style.display="none";
        document.getElementById('prefixsuffix').style.display="none";

        //var hiddentimesheet=document.getElementById('hiddentimesheet').value;
        document.getElementById('timesheet').value=field[23];
       /* assign(field[23]);*/
        }


	    if(fromFunction=='locate')
        {
         //alert(str);
         document.getElementById("locatediv").style.display="block";
        document.getElementById('locatediv').innerHTML=str;
        document.getElementById("locateid").focus();

        }
	    if(fromFunction=='browse')
        {
         //alert(str);
         document.getElementById("browse").style.display="block";
         document.getElementById('browse').innerHTML=str;

        }
	    if(fromFunction=='adjleaveclick')
        {
         document.getElementById('timein1').value="00:00";
         document.getElementById('timeout1').value="00:00";
         document.getElementById('timein2').value="00:00";
         document.getElementById('timeout2').value="00:00";
         document.getElementById('timein3').value="00:00";
         document.getElementById('timeout3').value="00:00";
         document.getElementById('timein4').value="00:00";
         document.getElementById('timeout4').value="00:00";
           document.getElementById('remarks').focus();

        }
	    if(fromFunction=='loadlocate')
        {
         //alert(str);
         var field=str.split("<###>");
         if(field[21]> 0)
         {
         document.getElementById('empid').value=field[0];
         document.getElementById('timesheet').value=field[1];
         document.getElementById('branch').value=field[2];
         document.getElementById('name').value=field[3];
         document.getElementById('status').value=field[4];
         document.getElementById('todaystatus').value=field[5];
         document.getElementById('timein1').value=field[6];
         document.getElementById('timeout1').value=field[7];
         document.getElementById('timein2').value=field[8];
         document.getElementById('timeout2').value=field[9];
         document.getElementById('timein3').value=field[10];
         document.getElementById('timeout3').value=field[11];
         document.getElementById('timein4').value=field[12];
         document.getElementById('timeout4').value=field[13];
         document.getElementById('totalwork').value=field[14];
         document.getElementById('overtime').value=field[15];
         document.getElementById('latehours').value=field[16];
         document.getElementById('remarks').value=field[17];
         document.getElementById('balancepl').value=field[18];
         document.getElementById('balanceml').value=field[19];
         document.getElementById('balancecl').value=field[20];
         document.getElementById('staffwrk').innerHTML=field[22];
        document.getElementById("locatediv").style.display="none";
         }
         else
         {
         document.getElementById('empid').value=field[0];
         document.getElementById('timesheet').value=field[1];
         document.getElementById('branch').value=field[2];
         document.getElementById('name').value=field[3];
         document.getElementById('status').value=field[4];
         document.getElementById('balancepl').value=field[18];
         document.getElementById('balanceml').value=field[19];
         document.getElementById('balancecl').value=field[20];
         document.getElementById('staffwrk').innerHTML=field[22];
        document.getElementById("locatediv").style.display="none";
         }

        }

	    if(fromFunction=='browselocate')
        {
         //alert(str);
         var field=str.split("<###>");
         if(field[18]>0)
         {
         document.getElementById('empid').value=field[0];
         document.getElementById('timesheet').value=field[1];
         document.getElementById('branch').value=field[2];
         document.getElementById('name').value=field[3];
         document.getElementById('status').value=field[4];
         document.getElementById('todaystatus').value=field[5];
         document.getElementById('timein1').value=field[6];
         document.getElementById('timeout1').value=field[7];
         document.getElementById('timein2').value=field[8];
         document.getElementById('timeout2').value=field[9];
         document.getElementById('timein3').value=field[10];
         document.getElementById('timeout3').value=field[11];
         document.getElementById('timein4').value=field[12];
         document.getElementById('timeout4').value=field[13];
         document.getElementById('totalwork').value=field[14];
         document.getElementById('overtime').value=field[15];
         document.getElementById('latehours').value=field[16];
         document.getElementById('remarks').value=field[17];
         document.getElementById('balancepl').value=field[19];
         document.getElementById('balanceml').value=field[20];
         document.getElementById('balancecl').value=field[21];

        document.getElementById("browse").style.display="none";
         }
         else
         {
         document.getElementById('empid').value=field[0];
         document.getElementById('timesheet').value=field[1];
         document.getElementById('branch').value=field[2];
         document.getElementById('name').value=field[3];
         document.getElementById('status').value=field[4];

         document.getElementById('todaystatus').value="-1";
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('totalwork').value="";
         document.getElementById('overtime').value="";
         document.getElementById('latehours').value="";
         document.getElementById('remarks').value="";

         document.getElementById('balancepl').value=field[19];
         document.getElementById('balanceml').value=field[20];
         document.getElementById('balancecl').value=field[21];

        document.getElementById("browse").style.display="none";
         }

        }
	    if(fromFunction=='scandetails')
        {
        // alert(str);
         var field=str.split("<###>");
         var length=field.length;

        // alert(length);

        
         var a=field[0];
         var b=field[1];
         var c=field[2];
         //document.getElementById('substatus').value="";
         var flag=1;
         if(a==1 && b==1 && c==1)
         {
         document.getElementById('timein1').value="";
         document.getElementById('timeout1').value="";
         document.getElementById('timein2').value="";
         document.getElementById('timeout2').value="";
         document.getElementById('timein3').value="";
         document.getElementById('timeout3').value="";
         document.getElementById('timein4').value="";
         document.getElementById('timeout4').value="";
         document.getElementById('ampmin1').value="";
         document.getElementById('ampmout1').value="";
         document.getElementById('ampmin2').value="";
         document.getElementById('ampmout2').value="";
         document.getElementById('ampmin3').value="";
         document.getElementById('ampmout3').value="";
         document.getElementById('ampmin4').value="";
         document.getElementById('ampmout4').value="";
         document.getElementById('substatus').value="";
         alert("No records to Display");
         var flag=1;
         document.getElementById('timein1').focus();
         }
         else
         {
         document.getElementById('timein1').value=a;
         document.getElementById('ampmin1').value=b;
         if(c==1)
         {
          document.getElementById('todaystatus').value="Present";
         }

        

          if(length > 4)
          {
               document.getElementById('timeout1').value=field[3];
               document.getElementById('ampmout1').value=field[4];
          }
          else
          {
              document.getElementById('timeout2').value="";
              document.getElementById('ampmout2').value="";
              document.getElementById("timeout1").focus();
              document.getElementById("timeout1").select();
          }
          if(length > 7)
          {
               document.getElementById('timein2').value=field[5];
               document.getElementById('ampmin2').value=field[6];
          }
          else
          {
              document.getElementById('timeout2').value="";
              document.getElementById('ampmout2').value="";
              document.getElementById("timeout1").focus();
              document.getElementById("timeout1").select();
          }


          if(length > 9)
          {
               document.getElementById('timeout2').value=field[7];
               document.getElementById('ampmout2').value=field[8];
          }
          else
          {
              document.getElementById('timeout2').value="";
              document.getElementById('ampmout2').value="";
              document.getElementById("timeout1").focus();
              document.getElementById("timeout1").select();
          }

          if(length > 11)
          {
               document.getElementById('timein3').value=field[9];
               document.getElementById('ampmin3').value=field[10];
          }
          else
          {
              document.getElementById('timeout3').value="";
              document.getElementById('ampmout3').value="";
              document.getElementById("timeout1").focus();
              document.getElementById("timeout1").select();
          }
         }

          if(flag != 1)
          {
              var d=field[5];

              if(d==1)
              {
              document.getElementById('timein1').value=field[6];
              document.getElementById('ampmin1').value=field[7];
                if(field[8]==3 || field[8]==5)  /*field[8]==5 added extra*/
                {
                    document.getElementById('timeout1').value=field[9];
                    document.getElementById('ampmout1').value=field[10];
                    document.getElementById('timein2').value=field[11];
                    document.getElementById('ampmin2').value=field[12];
                     document.getElementById('timein3').focus();
                     document.getElementById('timein3').select();
                }
              }
              if(d==2)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==3)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==4)
              {
                var checktimein2=document.getElementById('timein2').value;
                if(checktimein2 == "") //for half-day ie only two entries
                {
                    document.getElementById('timeout1').value=field[6];
                    document.getElementById('ampmout1').value=field[7];
                    document.getElementById('timeout2').value="";
                    document.getElementById('ampmout2').value="";
                    document.getElementById('timein2').focus();
                }
                else
                {
                    document.getElementById('timeout1').value=field[6];
                    document.getElementById('ampmout1').value=field[7];
                }
              }
              if(d==5)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==6)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timeout2').value=field[10];
              document.getElementById('ampmout2').value=field[11];
              document.getElementById('timein3').value=field[12];
              document.getElementById('ampmin3').value=field[13];
              document.getElementById('timeout3').value=field[3];
              document.getElementById('ampmout3').value=field[4];

              document.getElementById('timein4').focus();
              document.getElementById('timein4').select();
              }
              if(d==7)
              {
              document.getElementById('timein1').value=field[6];
              document.getElementById('ampmin1').value=field[7];
              document.getElementById('timeout1').value=field[8];
              document.getElementById('ampmout1').value=field[9];
              document.getElementById('timein2').value=field[10];
              document.getElementById('ampmin2').value=field[11];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
            /*if(d==8)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              }*/
              if(d==9)
              {
                var checktimein2=document.getElementById('timein2').value;
                if(checktimein2 == "") //for half-day ie only two entries
                {
                    document.getElementById('timeout1').value=field[6];
                    document.getElementById('ampmout1').value=field[7];
                    document.getElementById('timeout2').value="";
                    document.getElementById('ampmout2').value="";
                    document.getElementById('timein2').focus();
                }
                else
                {
                    document.getElementById('timeout1').value=field[6];
                    document.getElementById('ampmout1').value=field[7];
                }

              }
              if(d==10)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timeout2').value=field[10];
              document.getElementById('ampmout2').value=field[11];
              document.getElementById('timein3').value=field[12];
              document.getElementById('ampmin3').value=field[13];
              document.getElementById('timeout3').value=field[14];
              document.getElementById('ampmout3').value=field[15];
              document.getElementById('timein4').select();
              }
              if(d==11)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==12)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==13)
              {
              document.getElementById('timein1').value=field[6];
              document.getElementById('ampmin1').value=field[7];
               if(field[8]==14)
                {
                    document.getElementById('timeout1').value=field[9];
                    document.getElementById('ampmout1').value=field[10];
                    document.getElementById('timein2').value=field[11];
                    document.getElementById('ampmin2').value=field[12];
                     document.getElementById('timein3').focus();
                     document.getElementById('timein3').select();
                }
              }
              if(d==14)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==15)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              }
              if(d==16)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              }
              if(d==17)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              }
              if(d==18)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              document.getElementById('timein2').value=field[8];
              document.getElementById('ampmin2').value=field[9];
              document.getElementById('timein3').focus();
              document.getElementById('timein3').select();
              }
              if(d==19)
              {
              document.getElementById('timeout1').value=field[6];
              document.getElementById('ampmout1').value=field[7];
              }

          }

        }

}
function toprecord()
{
    var todaydate=document.getElementById('todaydate').value;
    var timesheet=document.getElementById('timesheet').value;
              document.getElementById('next').disabled=false;
              document.getElementById('next').className='btn btn-primary';

    var url="dailyentry_ajax.php?sn=1&oper=toprecord&todaydate="+todaydate+"&timesheet="+timesheet;
    postRequest1(url,"toprecord");
}
function bottomrecord()
{
    var todaydate=document.getElementById('todaydate').value;
    var timesheet=document.getElementById('timesheet').value;
              document.getElementById('previous').disabled=false;
              document.getElementById('previous').className='btn btn-primary';
      var url="dailyentry_ajax.php?sn=1&oper=bottomrecord&todaydate="+todaydate+"&timesheet="+timesheet;
      postRequest1(url,"bottomrecord");
}
function nextrecord()
{
    var empid=document.getElementById('empid').value;
    //alert(empid);
    var todaydate=document.getElementById('todaydate').value;
    var timesheet=document.getElementById('timesheet').value;
              document.getElementById('previous').disabled=false;
              document.getElementById('previous').className='btn btn-primary';
      var url="dailyentry_ajax.php?sn=1&oper=nextrecord&todaydate="+todaydate+"&empid="+empid+"&timesheet="+timesheet;
      postRequest1(url,"nextrecord");
}
function previousrecord()
{
    var empid=document.getElementById('empid').value;
    var todaydate=document.getElementById('todaydate').value;
    var timesheet=document.getElementById('timesheet').value;
              document.getElementById('next').disabled=false;
              document.getElementById('next').className='btn btn-primary';
    var url="dailyentry_ajax.php?sn=1&oper=previousrecord&todaydate="+todaydate+"&empid="+empid+"&timesheet="+timesheet;
    postRequest1(url,"previousrecord");
}
function changetimesheet()
{
    var timesheet=document.getElementById('timesheet').value;
    var todaydatehidden=document.getElementById('todaydatehidden').value;
    var branch=document.getElementById('branch').value;
    var url="dailyentry_ajax.php?sn=1&oper=changetimesheet&timesheet="+timesheet+"&todaydatehidden="+todaydatehidden;
    postRequest1(url,"changetimesheet");
}
function substatus()
{

 var selectddd=document.getElementById('todaystatus').value;
 //alert(selectddd);
 if(selectddd=="-1")
 {
   document.getElementById('substatus').style.display="none";
 }
 if(selectddd=="Present")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('substatus').value="select";
   document.getElementById('prefixsuffix').style.display="none";
 }
 if(selectddd=="Absent")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('substatus').value="select";
   document.getElementById('prefixsuffix').style.display="none";
/*   document.getElementById('substatus').style.display="block";
  var str="<option value='adjl'>AdjLeave</option>";
  document.getElementById('substatus').innerHTML=str;*/
 }
 if(selectddd=="UPL")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="PL")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="hol")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="Tour")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="CL")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="VLVL")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('prefixsuffix').style.display="none";
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="wo")
 {
   document.getElementById('substatus').style.display="none";
   document.getElementById('substatus').value="select";
   document.getElementById('prefixsuffix').style.display="none";
/*   document.getElementById('substatus').style.display="block";
  var str="<option value='adjw'>AdjW</option>";
  document.getElementById('substatus').innerHTML=str;*/
 }
 if(selectddd=="halfday")
 {
    document.getElementById('halfdaydiv').style.display="block";
   document.getElementById('substatus').style.display="block";
  var str="<option value='select'></option><option value='hupl'>H-UPL</option><option value='hcl'>H-CL</option><option value='hvl'>H-VL</option>";
  document.getElementById('substatus').innerHTML=str;
  document.getElementById('prefixsuffix').style.display="none";
 }
 if(selectddd=="AdjW")
 {
   document.getElementById('substatus').style.display="none";
 }
 if(selectddd=="AdjL")
 {
   document.getElementById('substatus').style.display="none";
 }
 if(selectddd=="AdjW")
 {
   document.getElementById('prefixsuffix').style.display="block";
   document.getElementById('suffix').checked=true;
   document.getElementById('substatus').value="select";
 }
 if(selectddd=="AdjL")
 {
   document.getElementById('prefixsuffix').style.display="block";
   document.getElementById('prefix').checked=true;
   document.getElementById('substatus').value="select";
   //document.getElementById('adjustleave').style.display="block";
   //document.getElementById('adjdatetextbox').focus();

   var empid=document.getElementById('empid').value;
  var url="dailyentry_ajax.php?sn=1&oper=adjworkfunction&empid="+empid;
  postRequest1(url,"adjworkfunction");
 }
/* else
 {
   document.getElementById('prefixsuffix').style.display="none";
 }*/
}
function locate()
{
  var timesheet = document.getElementById("timesheet").value;
  var todaydate = document.getElementById("todaydate").value;
  //document.getElementById("locateid").focus();
  var url="dailyentry_ajax.php?sn=1&oper=locate&timesheet="+timesheet+"&todaydate="+todaydate;
  postRequest1(url,"locate");
}
function loadlocate(kevent)
{
  if(kevent.keyCode==13)
  {
      var locateid = document.getElementById("locateid").value;
      var timesheet = document.getElementById("timesheet").value;
      var todaydate = document.getElementById("todaydate").value;
      var url="dailyentry_ajax.php?sn=1&oper=loadlocate&locateid="+locateid+"&timesheet="+timesheet+"&todaydate="+todaydate;
      postRequest1(url,"loadlocate");
  }
}
function browse()
{
  var timesheet = document.getElementById("timesheet").value;
  var todaydate = document.getElementById("todaydate").value;
  var url="dailyentry_ajax.php?sn=1&oper=browse&timesheet="+timesheet+"&todaydate="+todaydate;
  postRequest1(url,"browse");
}
function browselocate()
{
      var browseid = document.getElementById("browseid").value;
      var todaydate = document.getElementById("todaydate").value;
      var url="dailyentry_ajax.php?sn=1&oper=browselocate&browseid="+browseid+"&todaydate="+todaydate;
      postRequest1(url,"browselocate");
}
function sheetfocus()
{
 document.getElementById("timesheet").focus();
}

function editdetails()
{
  document.getElementById('modifybit').value=1;
 document.getElementById('todaystatus').focus();
}
function cancel()
{
      var date = document.getElementById("todaydate").value;
      window.location.href="dailyentry.php?&date="+date;
}
function scandetails()
{
  //alert("hi");
 var empid=document.getElementById('empid').value;
 var todaydate=document.getElementById('todaydate').value;
 //document.getElementById('substatus').value="";
  var url="dailyentry_ajax.php?sn=1&oper=scandetails&empid="+empid+"&todaydate="+todaydate;
 //alert(url);
  postRequest1(url,"scandetails");
}
function outtime1(kevent)
{
  var timeout1=document.getElementById('timeout1').value;
        if(timeout1 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout1').value="00:00";
                  document.getElementById('timein2').focus();
                  document.getElementById('timein2').select();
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
                        document.getElementById('timein2').focus();
                        document.getElementById('timein2').select();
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
                                           document.getElementById('timein2').focus();
                                           document.getElementById('timein2').select();

                                           var timeout1=document.getElementById('timeout1').value;
                                           if (timeout1 >="00:00" && timeout1 <="12:00")
                                           {
                                             document.getElementById('ampmout1').value="AM";
                                           }
                                           else
                                           {
                                             document.getElementById('ampmout1').value="PM";
                                           }
                                           document.getElementById('timein2').focus();
                                           document.getElementById('timein2').select();
                              }
                         }
                        if(length == 3)
                         {
                              if(kevent.keyCode == 13)
                              {
                                  document.getElementById('timeout1').value=timeout1+"0";
                                  document.getElementById('timein2').focus();
                                  document.getElementById('timein2').select();
                              }
                         }
                                if(length == 5)
                                {
                                     if(kevent.keyCode == 13)
                                     {
                                          document.getElementById('timein2').focus();
                                          document.getElementById('timein2').select();
                                      }
                                }
                }
         }
}
function intime2(kevent)
{
  var timein2=document.getElementById('timein2').value;
        if(timein2 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein2').value="00:00";
                  document.getElementById('timeout2').focus();
                  document.getElementById('timeout2').select();
             }
        }
        else
        {
              var length = timein2.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein2').value=timein2+"0:00";
                        if (timein2 >="00:00" && timein2 <="12:00")
                        {
                            document.getElementById('ampmin2').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin2').value="PM";
                        }
                        document.getElementById('timeout2').focus();
                        document.getElementById('timeout2').select();
                    }
              }
              else
              {
                        if(length == 2 && ( timein2.indexOf(":") <= -1 ))
                        {
                         document.getElementById('timein2').value=timein2+":";
                        }
                        var s=timein2.charAt(3);
                        if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                        {
                             if(kevent.keyCode == 13)
                             {
                                          if(length !=5)
                                          {
                                            document.getElementById('timein2').value=timein2+"0";
                                          }
                                          document.getElementById('timeout2').focus();
                                          document.getElementById('timeout2').select();

                                          var timein2=document.getElementById('timein2').value;
                                          if (timein2 >="00:00" && timein2 <="12:00")
                                          {
                                            document.getElementById('ampmin2').value="AM";
                                          }
                                          else
                                          {
                                            document.getElementById('ampmin2').value="PM";
                                          }
                                          document.getElementById('timeout2').focus();
                                          document.getElementById('timeout2').select();
                             }
                        }
                       if(length == 3)
                        {
                             if(kevent.keyCode == 13)
                             {
                                 document.getElementById('timein2').value=timein2+"0";
                                 document.getElementById('timeout2').focus();
                                 document.getElementById('timeout2').select();
                             }
                        }
                        if(length == 5)
                        {
                          if(kevent.keyCode == 13)
                          {
                              document.getElementById('timeout2').focus();
                              document.getElementById('timeout2').select();
                          }
                        }
              }
        }
}
function outtime2(kevent)
{
  var timeout2=document.getElementById('timeout2').value;
        if(timeout2 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout2').value="00:00";
                  document.getElementById('timein3').focus();
                  document.getElementById('timein3').select();
             }
        }
        else
        {
              var length = timeout2.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout2').value=timeout2+"0:00";
                        if (timeout2 >="00:00" && timeout2 <="12:00")
                        {
                            document.getElementById('ampmout2').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout2').value="PM";
                        }
                        document.getElementById('timein3').focus();
                        document.getElementById('timein3').select();
                    }
              }
              else
              {
                      if(length == 2 && ( timeout2.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timeout2').value=timeout2+":";
                      }
                      var s=timeout2.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timeout2').value=timeout2+"0";
                                        }
                                        document.getElementById('timein3').focus();
                                        document.getElementById('timein3').select();

                                        var timeout2=document.getElementById('timeout2').value;
                                        if (timeout2 >="00:00" && timeout2 <="12:00")
                                        {
                                          document.getElementById('ampmout2').value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmout2').value="PM";
                                        }
                                        document.getElementById('timein3').focus();
                                        document.getElementById('timein3').select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timeout2').value=timeout2+"0";
                               document.getElementById('timein3').focus();
                               document.getElementById('timein3').select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timein3').focus();
                            document.getElementById('timein3').select();
                        }
                      }
            }
        }
}
function intime3(kevent)
{
  var timein3=document.getElementById('timein3').value;
        if(timein3 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein3').value="00:00";
                  document.getElementById('timeout3').focus();
                  document.getElementById('timeout3').select();
             }
        }
        else
        {
              var length = timein3.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein3').value=timein3+"0:00";
                        if (timein3 >="00:00" && timein3 <="12:00")
                        {
                            document.getElementById('ampmin3').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin3').value="PM";
                        }
                        document.getElementById('timeout3').focus();
                        document.getElementById('timeout3').select();
                    }
              }
              else
              {
                       if(length == 2 && ( timein3.indexOf(":") <= -1 ))
                       {
                        document.getElementById('timein3').value=timein3+":";
                       }
                       var s=timein3.charAt(3);
                       if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                       {
                            if(kevent.keyCode == 13)
                            {
                                         if(length !=5)
                                         {
                                           document.getElementById('timein3').value=timein3+"0";
                                         }
                                         document.getElementById('timeout3').focus();
                                         document.getElementById('timeout3').select();

                                         var timein3=document.getElementById('timein3').value;
                                         if (timein3 >="00:00" && timein3 <="12:00")
                                         {
                                           document.getElementById('ampmin3').value="AM";
                                         }
                                         else
                                         {
                                           document.getElementById('ampmin3').value="PM";
                                         }
                                         document.getElementById('timeout3').focus();
                                         document.getElementById('timeout3').select();
                            }
                       }
                      if(length == 3)
                       {
                            if(kevent.keyCode == 13)
                            {
                                document.getElementById('timein3').value=timein3+"0";
                                document.getElementById('timeout3').focus();
                                document.getElementById('timeout3').select();
                            }
                       }
                       if(length == 5)
                       {
                         if(kevent.keyCode == 13)
                         {
                             document.getElementById('timeout3').focus();
                             document.getElementById('timeout3').select();
                         }
                       }
              }
        }
}
function outtime3(kevent)
{
  var timeout3=document.getElementById('timeout3').value;
        if(timeout3 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout3').value="00:00";
                  document.getElementById('timein4').focus();
                    document.getElementById('timein4').select();
             }
        }
        else
        {
              var length = timeout3.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout3').value=timeout3+"0:00";
                        if (timeout3 >="00:00" && timeout3 <="12:00")
                        {
                            document.getElementById('ampmout3').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout3').value="PM";
                        }
                        document.getElementById('timein4').focus();
                        document.getElementById('timein4').select();
                    }
              }
              else
              {
                      if(length == 2 && ( timeout3.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timeout3').value=timeout3+":";
                      }
                      var s=timeout3.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timeout3').value=timeout3+"0";
                                        }
                                        document.getElementById('timein4').focus();
                                        document.getElementById('timein4').select();

                                        var timeout3=document.getElementById('timeout3').value;
                                        if (timeout3 >="00:00" && timeout3 <="12:00")
                                        {
                                          document.getElementById('ampmout3').value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmout3').value="PM";
                                        }
                                        document.getElementById('timein4').focus();
                                        document.getElementById('timein4').select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timeout3').value=timeout3+"0";
                               document.getElementById('timein4').focus();
                               document.getElementById('timein4').select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timein4').focus();
                            document.getElementById('timein4').select();
                        }
                      }
              }
        }
}
function intime4(kevent)
{
  var timein4=document.getElementById('timein4').value;
        if(timein4 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timein4').value="00:00";
                  document.getElementById('timeout4').focus();
                  document.getElementById('timeout4').select();
             }
        }
        else
        {
              var length = timein4.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timein4').value=timein4+"0:00";
                        if (timein4 >="00:00" && timein4 <="12:00")
                        {
                            document.getElementById('ampmin4').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmin4').value="PM";
                        }
                        document.getElementById('timeout4').focus();
                         document.getElementById('timeout4').select();
                    }
              }
              else
              {
                      if(length == 2 && ( timein4.indexOf(":") <= -1 ))
                      {
                       document.getElementById('timein4').value=timein4+":";
                      }
                      var s=timein4.charAt(3);
                      if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                      {
                           if(kevent.keyCode == 13)
                           {
                                        if(length !=5)
                                        {
                                          document.getElementById('timein4').value=timein4+"0";
                                        }
                                        document.getElementById('timeout4').focus();
                                        document.getElementById('timeout4').select();

                                        var timein4=document.getElementById('timein4').value;
                                        if (timein4 >="00:00" && timein4 <="12:00")
                                        {
                                          document.getElementById('ampmin4').value="AM";
                                        }
                                        else
                                        {
                                          document.getElementById('ampmin4').value="PM";
                                        }
                                        document.getElementById('timeout4').focus();
                                        document.getElementById('timeout4').select();
                           }
                      }
                     if(length == 3)
                      {
                           if(kevent.keyCode == 13)
                           {
                               document.getElementById('timein4').value=timein4+"0";
                               document.getElementById('timeout4').focus();
                               document.getElementById('timeout4').select();
                           }
                      }
                      if(length == 5)
                      {
                        if(kevent.keyCode == 13)
                        {
                            document.getElementById('timeout4').focus();
                            document.getElementById('timeout4').select();
                        }
                      }
              }
        }
}
function outtime4(kevent)
{
  var timeout4=document.getElementById('timeout4').value;
        if(timeout4 == "")
        {
             if(kevent.keyCode == 13)
             {
                document.getElementById('timeout4').value="00:00";
             }
        }
        else
        {
              var length = timeout4.length;
              if(length == 1)
              {
                   if(kevent.keyCode == 13)
                   {
                        document.getElementById('timeout4').value=timeout4+"0:00";
                        if (timeout4 >="00:00" && timeout4 <="12:00")
                        {
                            document.getElementById('ampmout4').value="AM";
                        }
                        else
                        {
                            document.getElementById('ampmout4').value="PM";
                        }
                    }
              }
              else
              {
                         if(length == 2 && ( timeout4.indexOf(":") <= -1 ))
                         {
                          document.getElementById('timeout4').value=timeout4+":";
                         }
                         var s=timeout4.charAt(3);

                         if(s == 0 || s == 1 || s == 2 || s == 3 || s == 4 || s == 5 || s == 6 || s == 7 || s == 8 || s == 9)
                         {
                              if(kevent.keyCode == 13)
                              {
                                           if(length !=5)
                                           {
                                             document.getElementById('timeout4').value=timeout4+"0";
                                           }


                                           var timeout4=document.getElementById('timeout4').value;
                                           if (timeout4 >="00:00" && timeout4 <="12:00")
                                           {
                                             document.getElementById('ampmout4').value="AM";
                                           }
                                           else
                                           {
                                             document.getElementById('ampmout4').value="PM";
                                           }

                              }
                         }
                        if(length == 3)
                         {
                              if(kevent.keyCode == 13)
                              {
                                  document.getElementById('timeout4').value=timeout4+"0";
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
        var timein1=document.getElementById('timein1').value;
        var timeout1=document.getElementById('timeout1').value;
        var timein2=document.getElementById('timein2').value;
        var timeout2=document.getElementById('timeout2').value;
        var timein3=document.getElementById('timein3').value;
        var timeout3=document.getElementById('timeout3').value;
        var timein4=document.getElementById('timein4').value;
        var timeout4=document.getElementById('timeout4').value;



        var officework=document.getElementById('staffwrk').innerHTML;
        //ert(officework);
        var strwohol=document.getElementById('str').innerHTML;
        //alert(strwohol);
        if(timeout1 == "00:00" &&  timein2 == "00:00" && timeout2 == "00:00" && timein3 == "00:00" && timeout3 == "00:00" && timein4 == "00:00" && timeout4 == "00:00")
        {
            document.getElementById('totalwork').value="0";
            document.getElementById('overtime').value="0";
            document.getElementById('latehours').value="0";

            document.getElementById('remarks').focus();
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

             var CmbTodayStatus=document.getElementById('todaystatus').value;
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
            var staffwrk =document.getElementById('staffwrk').innerHTML;
            var todaystatus =document.getElementById('todaystatus').value;
            if(staffwrk=='W' && todaystatus=="halfday")
            {
                document.getElementById('latehours').value="00:00";
            }
            else
            {
            document.getElementById('latehours').value=TxtLTHrs;
            }
             //end of code to set OT zero for half day and emp is worker
            
            if (officework == "O" && strwohol== "W.O." && (CmbTodayStatus) == "Present")
             {
                 TxtOTHours = "00:00";
                 TxtLTHrs = "00:00";
             }

            document.getElementById('overtime').value=TxtOTHours;
            document.getElementById('totalwork').value=TXtTotalWork;


              //end govind code
        }

/*         document.getElementById('single').disabled=true;
         document.getElementById('double').disabled=true;*/
      //focus to remark
      document.getElementById('remarks').focus();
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
function funremarks(kevent)
{
   if(kevent.keyCode == 13 )
    {
     document.getElementById('save').focus();
     //savedetails();
    }
}
/*function savedetails()
{
      var modifybit=document.getElementById('modifybit').value;
      var todaydate = document.getElementById("todaydate").value;
     var timesheet=document.getElementById('timesheet').value;
     var todaystatus=document.getElementById('todaystatus').value;
     var wohol=document.getElementById('str').innerHTML;

     if(todaystatus == "-1")
     {
       alert("Please select today status");
       document.getElementById('todaystatus').focus();
       return false;
     }
     var substatus=document.getElementById('substatus').value;
      var prefix = document.getElementById("prefix").checked;
      var suffix = document.getElementById("suffix").checked;
      if(prefix==true)
      {
          var presuffix="prefix";
      }
      else if(suffix==true)
      {
          var presuffix="suffix";
      }
    var timein1=document.getElementById('timein1').value;
    var timeout1=document.getElementById('timeout1').value;
    var timein2=document.getElementById('timein2').value;
    var timeout2=document.getElementById('timeout2').value;
    var timein3=document.getElementById('timein3').value;
    var timeout3=document.getElementById('timeout3').value;
    var timein4=document.getElementById('timein4').value;
    var timeout4=document.getElementById('timeout4').value;

    var totalwork=document.getElementById('totalwork').value;
    var overtime=document.getElementById('overtime').value;
    var latehours=document.getElementById('latehours').value;
    var remarks=document.getElementById('remarks').value;
    var empid=document.getElementById('empid').value;
    var name=document.getElementById('name').value;
    var branch=document.getElementById('branch').value;
    var status=document.getElementById('status').value;
    var BalancePL=document.getElementById('balancepl').value;
    var balancecl=document.getElementById('balancecl').value;
    var balanceml=document.getElementById('balanceml').value;

      var single = document.getElementById("single").checked;
      var double = document.getElementById("double").checked;

      if(single==true)
      {
          var singledouble="single";
      }
      else if(double==true)
      {
          var singledouble="double";
      }
      var url="dailyentry_ajax.php?sn=1&oper=savedetails&timesheet="+timesheet+"&todaystatus="+todaystatus+"&substatus="+substatus+"&presuffix="+presuffix+"&timein1="+timein1+"&timeout1="+timeout1+"&timein2="+timein2+"&timeout2="+timeout2+"&timein3="+timein3+"&timeout3="+timeout3+"&timein4="+timein4+"&timeout4="+timeout4+"&totalwork="+totalwork+"&overtime="+overtime+"&latehours="+latehours+"&remarks="+remarks+"&singledouble="+singledouble+"&empid="+empid+"&todaydate="+todaydate+"&name="+name+"&branch="+branch+"&status="+status+"&modifybit="+modifybit+"&BalancePL="+BalancePL+"&balancecl="+balancecl+"&balanceml="+balanceml+"&wohol="+wohol;
      postRequest1(url,"savedetails");

}*/
function savedetails(kevent)
{
    if(kevent.keyCode==13)
    {
      var modifybit=document.getElementById('modifybit').value;
      var todaydate = document.getElementById("todaydate").value;
     var timesheet=document.getElementById('timesheet').value;
     var todaystatus=document.getElementById('todaystatus').value;
     var wohol=document.getElementById('str').innerHTML;
     if(todaystatus == "-1")
     {
       alert("Please select today status");
       document.getElementById('todaystatus').focus();
       return false;
     }
     var substatus=document.getElementById('substatus').value;
      var prefix = document.getElementById("prefix").checked;
      var suffix = document.getElementById("suffix").checked;
      var presuffix='';
      if(prefix==true)
      {
          var presuffix="prefix";
      }
      else if(suffix==true)
      {
          var presuffix="suffix";
      }
      //alert(presuffix);
    var timein1=document.getElementById('timein1').value;
    var timeout1=document.getElementById('timeout1').value;
    var timein2=document.getElementById('timein2').value;
    var timeout2=document.getElementById('timeout2').value;
    var timein3=document.getElementById('timein3').value;
    var timeout3=document.getElementById('timeout3').value;
    var timein4=document.getElementById('timein4').value;
    var timeout4=document.getElementById('timeout4').value;

    var totalwork=document.getElementById('totalwork').value;
    var overtime=document.getElementById('overtime').value;
    var latehours=document.getElementById('latehours').value;
    var remarks=document.getElementById('remarks').value;
    var empid=document.getElementById('empid').value;
    var name=document.getElementById('name').value;
    var branch=document.getElementById('branch').value;
    var status=document.getElementById('status').value;
    var BalancePL=document.getElementById('balancepl').value;
    var balancecl=document.getElementById('balancecl').value;
    var balanceml=document.getElementById('balanceml').value;

      var single = document.getElementById("single").checked;
      var double = document.getElementById("double").checked;

      if(single==true)
      {
          var singledouble="single";
      }
      else if(double==true)
      {
          var singledouble="double";
      }
    var url="dailyentry_ajax.php?sn=1&oper=savedetails&timesheet="+timesheet+"&todaystatus="+todaystatus+"&substatus="+substatus+"&presuffix="+presuffix+"&timein1="+timein1+"&timeout1="+timeout1+"&timein2="+timein2+"&timeout2="+timeout2+"&timein3="+timein3+"&timeout3="+timeout3+"&timein4="+timein4+"&timeout4="+timeout4+"&totalwork="+totalwork+"&overtime="+overtime+"&latehours="+latehours+"&remarks="+remarks+"&singledouble="+singledouble+"&empid="+empid+"&todaydate="+todaydate+"&name="+name+"&branch="+branch+"&status="+status+"&modifybit="+modifybit+"&BalancePL="+BalancePL+"&balancecl="+balancecl+"&balanceml="+balanceml+"&wohol="+wohol;
    //alert(url);
      postRequest1(url,"savedetails");
    }

}
function focustoremark(kevent)
{
    if(kevent.keyCode == 13 )
    {
      var wo=document.getElementById('todaystatus').value;
      // alert(wo);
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
function prefixclick(kevent)
{
  if(kevent.keyCode==13)
  {
    document.getElementById('adjustleave').style.display="block";
    var empid=document.getElementById('empid').value;
      var url="dailyentry_ajax.php?sn=1&oper=prefixclick&empid="+empid;
      postRequest1(url,"prefixclick");
  }
}
function adjleaveclick(kevent,adjwork)
{
  if(kevent.keyCode==13)
  {
    alert(adjwork);
   document.getElementById('adjustleave').style.display="none";
    var empid=document.getElementById('empid').value;
    var todaydate=document.getElementById('todaydate').value;
      var url="dailyentry_ajax.php?sn=1&oper=adjleaveclick&empid="+empid+"&todaydate="+todaydate+"&adjwork="+adjwork;
      postRequest1(url,"adjleaveclick");
  }

   if(kevent.keyCode == 27)
   {
     document.getElementById('adjustleave').style.display="none";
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
function settimesheetorder()
{
    var url="dailyentry_ajax.php?sn=1&oper=settimesheetorder";
    postRequest1(url,"settimesheetorder");
}
function settimesheetvalue(ajaxvalue)
{
    document.getElementById('hiddentimesheet').value=ajaxvalue;
}
function assign()
{
  var a=document.getElementById('hiddentimesheet').value;
  document.getElementById('timesheet').value=a;
}