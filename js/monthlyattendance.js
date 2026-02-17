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
	  if(fromFunction=='loadlocate')
        {
          //alert(str);
         var field=str.split("---");

         var noofrows=field[8];
         if(field[6]>0)
         {
         var j=9;
         var present=0;
         var absent=0;
         var leave=0;
         var holiday=0;
         var wo=0;
         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('status_'+i).value=field[j];
             if(field[j]=="Present")
             {
              present++;
             }
             if(field[j]=="Absent")
             {
              absent++;
             }
             if(field[j]=="UPL"||field[j]=="PL" ||field[j]=="CL" ||field[j]=="ML")
             {
                leave++;
             }
             if(field[j]=="Holiday")
             {
                holiday++;
             }
             if(field[j]=="W.O.")
             {
                wo++;
             }
         j++;
         }
         document.getElementById('present').value=present;
         document.getElementById('absent').value=absent;
         document.getElementById('leave').value=leave;
         document.getElementById('holiday').value=holiday;
         document.getElementById('wo').value=wo;
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ot_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ltd_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('lts_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('oswo_'+i).value=field[j];
         j++;
         }
        document.getElementById("locatediv").style.display="none";

        }
         else
         {
              var inputs = document.getElementsByTagName("input");
              for (var i = 0; i < inputs.length; i++) {
    	      inputs[i].value = "";
            }
          document.getElementById('top').value="Top";
          document.getElementById('next').value="Next";
          document.getElementById('previous').value="Previous";
          document.getElementById('bottom').value="Bottom";
          document.getElementById('save').value="Save";
          document.getElementById('edit').value="Edit";
          document.getElementById('locate').value="Locate";
          document.getElementById('branchbutton').value="Branch";
          document.getElementById('return').value="Return";

         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         document.getElementById("locatediv").style.display="none";
         }
  }
	  if(fromFunction=='toprecord')
        {
          //alert(str);
         var field=str.split("<###>");

         var noofrows=field[6];
         if(noofrows!=0)
         {
         var j=8;
         var present=0;
         var absent=0;
         var leave=0;
         var holiday=0;
         var wo=0;
         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('status_'+i).value=field[j];
             if(field[j]=="Present")
             {
              present++;
             }
             if(field[j]=="Absent")
             {
              absent++;
             }
             if(field[j]=="UPL"||field[j]=="PL" ||field[j]=="CL" ||field[j]=="ML")
             {
                leave++;
             }
             if(field[j]=="Holiday")
             {
                holiday++;
             }
             if(field[j]=="W.O.")
             {
                wo++;
             }
         j++;
         }
         document.getElementById('present').value=present;
         document.getElementById('absent').value=absent;
         document.getElementById('leave').value=leave;
         document.getElementById('holiday').value=holiday;
         document.getElementById('wo').value=wo;

         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ot_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ltd_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('lts_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('oswo_'+i).value=field[j];
         j++;
         }


        }
         else
         {
              var inputs = document.getElementsByTagName("input");
              for (var i = 0; i < inputs.length; i++) {
    	      inputs[i].value = "";
            }
          document.getElementById('top').value="Top";
          document.getElementById('next').value="Next";
          document.getElementById('previous').value="Previous";
          document.getElementById('bottom').value="Bottom";
          document.getElementById('save').value="Save";
          document.getElementById('edit').value="Edit";
          document.getElementById('locate').value="Locate";
          document.getElementById('branchbutton').value="Branch";
          document.getElementById('return').value="Return";

         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         }
        }
	  if(fromFunction=='nextrecord')
        {
              //alert(str);
             var field=str.split("<######>");
             var field1=field[1].split("<###>");
             //alert(field1);
             if(field1[13]>0)
             {
             document.getElementById('abc').innerHTML=field[0];
             document.getElementById('cl').value=field1[0];
             document.getElementById('pl').value=field1[1];
             document.getElementById('ml').value=field1[2];
             document.getElementById('empid').value=field1[3];
             document.getElementById('branch').value=field1[4];
             document.getElementById('name').value=field1[5];
             document.getElementById('pmtmp').innerHTML=field1[6];
             document.getElementById('present').value=field1[7];
             document.getElementById('absent').value=field1[8];
             document.getElementById('leave').value=field1[9];
             document.getElementById('holiday').value=field1[10];
             document.getElementById('wo').value=field1[11];
             document.getElementById('totaldays').value=field1[12];
             }
             else
             {

             }

        }
	    if(fromFunction=='bottomrecord')
        {
          //alert(str);
         var field=str.split("---");

         var noofrows=field[6];
         if(noofrows!=0)
         {
         var j=8;
         var present=0;
         var absent=0;
         var leave=0;
         var holiday=0;
         var wo=0;
         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('status_'+i).value=field[j];
             if(field[j]=="Present")
             {
              present++;
             }
             if(field[j]=="Absent")
             {
              absent++;
             }
             if(field[j]=="UPL"||field[j]=="PL" ||field[j]=="CL" ||field[j]=="ML")
             {
                leave++;
             }
             if(field[j]=="Holiday")
             {
                holiday++;
             }
             if(field[j]=="W.O.")
             {
                wo++;
             }
         j++;
         }
         document.getElementById('present').value=present;
         document.getElementById('absent').value=absent;
         document.getElementById('leave').value=leave;
         document.getElementById('holiday').value=holiday;
         document.getElementById('wo').value=wo;

         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ot_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ltd_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('lts_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('oswo_'+i).value=field[j];
         j++;
         }


        }
         else
         {
              var inputs = document.getElementsByTagName("input");
              for (var i = 0; i < inputs.length; i++) {
    	      inputs[i].value = "";
            }
          document.getElementById('top').value="Top";
          document.getElementById('next').value="Next";
          document.getElementById('previous').value="Previous";
          document.getElementById('bottom').value="Bottom";
          document.getElementById('save').value="Save";
          document.getElementById('edit').value="Edit";
          document.getElementById('locate').value="Locate";
          document.getElementById('branchbutton').value="Branch";
          document.getElementById('return').value="Return";

         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         }
        }
	    if(fromFunction=='previousrecord')
        {
          //alert(str);
         var field=str.split("---");

         var noofrows=field[8];

         if(field[6]>0)
         {
         var j=9;
         var present=0;
         var absent=0;
         var leave=0;
         var holiday=0;
         var wo=0;
         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('status_'+i).value=field[j];
             if(field[j]=="Present")
             {
              present++;
             }
             if(field[j]=="Absent")
             {
              absent++;
             }
             if(field[j]=="UPL"||field[j]=="PL" ||field[j]=="CL" ||field[j]=="ML")
             {
                leave++;
             }
             if(field[j]=="Holiday")
             {
                holiday++;
             }
             if(field[j]=="W.O.")
             {
                wo++;
             }
         j++;
         }
         document.getElementById('present').value=present;
         document.getElementById('absent').value=absent;
         document.getElementById('leave').value=leave;
         document.getElementById('holiday').value=holiday;
         document.getElementById('wo').value=wo;

         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ot_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ltd_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('lts_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('oswo_'+i).value=field[j];
         j++;
         }


        }
         else
         {
      /*        var inputs = document.getElementsByTagName("input");
              for (var i = 0; i < inputs.length; i++) {
    	      inputs[i].value = "";
            }
          document.getElementById('top').value="Top";
          document.getElementById('next').value="Next";
          document.getElementById('previous').value="Previous";
          document.getElementById('bottom').value="Bottom";
          document.getElementById('save').value="Save";
          document.getElementById('edit').value="Edit";
          document.getElementById('locate').value="Locate";
          document.getElementById('branchbutton').value="Branch";
          document.getElementById('return').value="Return";

         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         document.getElementById('pmtmp').innerHTML=field[7];*/
             /* document.getElementById('previous').disabled=true;
              document.getElementById('previous').className='btn';*/
              toprecord();
         }
        }
	    if(fromFunction=='changebranch')
        {
          //alert(str);
         var field=str.split("---");

         var noofrows=field[6];
         if(noofrows!=0)
         {
         var j=7;
         var present=0;
         var absent=0;
         var leave=0;
         var holiday=0;
         var wo=0;
         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('status_'+i).value=field[j];
             if(field[j]=="Present")
             {
              present++;
             }
             if(field[j]=="Absent")
             {
              absent++;
             }
             if(field[j]=="UPL"||field[j]=="PL" ||field[j]=="CL" ||field[j]=="ML")
             {
                leave++;
             }
             if(field[j]=="Holiday")
             {
                holiday++;
             }
             if(field[j]=="W.O.")
             {
                wo++;
             }
         j++;
         }
         document.getElementById('present').value=present;
         document.getElementById('absent').value=absent;
         document.getElementById('leave').value=leave;
         document.getElementById('holiday').value=holiday;
         document.getElementById('wo').value=wo;

         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ot_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('ltd_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('lts_'+i).value=field[j];
         j++;
         }
         for(var i=1;i<=noofrows;i++)
         {
         document.getElementById('oswo_'+i).value=field[j];
         j++;
         }


        }
         else
         {
              var inputs = document.getElementsByTagName("input");
              for (var i = 0; i < inputs.length; i++) {
    	      inputs[i].value = "";
            }
          document.getElementById('top').value="Top";
          document.getElementById('next').value="Next";
          document.getElementById('previous').value="Previous";
          document.getElementById('bottom').value="Bottom";
          document.getElementById('save').value="Save";
          document.getElementById('edit').value="Edit";
          document.getElementById('locate').value="Locate";
          document.getElementById('branchbutton').value="Branch";
          document.getElementById('return').value="Return";

         document.getElementById('cl').value=field[0];
         document.getElementById('pl').value=field[1];
         document.getElementById('ml').value=field[2];
         document.getElementById('empid').value=field[3];
         document.getElementById('branch').value=field[4];
         document.getElementById('name').value=field[5];


         }
        }
	    if(fromFunction=='loadnew')
        {
        // alert(str);

         var field=str.split("<###>");
          if(field[0]==1)
          {
               var status_1=document.getElementById('status_1').value
               //alert("field[0]==1="+status_1);
               if(status_1!="")
               {
                  document.getElementById('status_1').value=status_1;

               }
               else if(status_1=="W.O.")
               {
                  document.getElementById('status_1').value="W.O.";
                  document.getElementById('ot_1').value=field[1];
                  document.getElementById('ltd_1').value=field[2];
                  document.getElementById('lts_1').value=field[3];
                  document.getElementById('oswo_1').value=field[4];
                  document.getElementById('status_1').focus();
               }
                else if(status_1=="HOL.")
               {
                //alert("basla");
                  document.getElementById('status_1').value="HOL.";
                 // document.getElementById('ot_1').value="0.00";
                 // document.getElementById('ltd_1').value="0.00";
                 // document.getElementById('lts_1').value="0.00";
                 // document.getElementById('oswo_1').value="0.00";
                 // document.getElementById('status_1').focus();
               }
               else
               {
                  document.getElementById('status_1').value="Present";
                  document.getElementById('ot_1').value=field[1];
                  document.getElementById('ltd_1').value=field[2];
                  document.getElementById('lts_1').value=field[3];
                  document.getElementById('oswo_1').value=field[4];
                  document.getElementById('status_1').focus();
               }
                  document.getElementById('status_1').focus();
          }
          else
          {
               var status_1=document.getElementById('status_1').value;
               //alert("outside condition="+status_1);
               if(status_1!="")
               {
                  document.getElementById('status_1').value=status_1;

               }
               else if(status_1=="W.O.")
               {
                  document.getElementById('status_1').value="W.O.";
                  //document.getElementById('ot_1').value="0.00";
                  //document.getElementById('ltd_1').value="0.00";
                  //document.getElementById('lts_1').value="0.00";
                  //document.getElementById('oswo_1').value="0.00";
                  //document.getElementById('status_1').focus();
               }

               else if(status_1=="HOL.")
               {
                  document.getElementById('status_1').value="HOL.";
                 // document.getElementById('ot_1').value="0.00";
                 // document.getElementById('ltd_1').value="0.00";
                 // document.getElementById('lts_1').value="0.00";
                //  document.getElementById('oswo_1').value="0.00";
                 // document.getElementById('status_1').focus();
               }
               else
               {

                  document.getElementById('status_1').value="Present";
                //  document.getElementById('ot_1').value="0.00";
                //  document.getElementById('ltd_1').value="0.00";
                //  document.getElementById('lts_1').value="0.00";
                 // document.getElementById('status_1').focus();
               }
                  document.getElementById('status_1').focus();
          }
        }
	    if(fromFunction=='checkstaffwork')
        {
            var field=str.split("<###>");
            var i=field[1];
            var textchk = document.getElementById('ot_'+i).value;
            if(textchk != "0.00")
            {
                          if(field[0] == "O")
                          {
                            alert("OT is not applicable for Staff");
                            document.getElementById('ot_'+i).value="0.00";
                            return false;
                          }
                          else
                          {
                            var othours=document.getElementById('ot_'+i).value;
                            if(othours >= 24)
                            {
                              alert("OT should not exceed 24 hours");
                              document.getElementById('ot_'+i).value="0.00";
                              return false;
                            }
                          }
            }

        }
	    if(fromFunction=='pendingleave')
        {
           var data=str.split("###");
           if(data[0]==0)
           {
             document.getElementById("adjustleave").style.display="none";
             alert("There is no adjustment work!");
             document.getElementById("status_"+data[1]).value="";
           }
           else
           {
             document.getElementById("adjustleave").innerHTML=str;
           }
        }
	    if(fromFunction=='adjleaveclick')
        {

          //alert("hi");
           alert(str);
           var data=str.split("-");
           var d=parseInt(data[2])+1;
           var numofdays=document.getElementById('numofdays').value;
          if(d>=numofdays)
          {
            formSubmit();
            document.getElementById('next').focus();
          }
          else
          {
           document.getElementById('status_'+d).focus();
          }

        }
}

function load_records()
{
  //alert("load records()");
  nextrecord('next');
  nextrecord('previous');
}


function editdetails()
{
    //alert("hi");
    document.getElementById('status_1').focus();
    var inputs = document.getElementsByTagName("input");

    for (var i = 0; i < inputs.length; i++) {
    	inputs[i].readOnly = false;
    }
    document.getElementById('modifybit').value="1";

    document.getElementById('empid').readOnly=true;
    document.getElementById('name').readOnly=true;
    document.getElementById('cl').disabled=true;
    document.getElementById('pl').disabled=true;
    document.getElementById('ml').disabled=true;
    document.getElementById('present').disabled=true;
    document.getElementById('absent').disabled=true;
    document.getElementById('leave').disabled=true;
    document.getElementById('holiday').disabled=true;
    document.getElementById('wo').disabled=true;

    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary1';

    var empid = document.getElementById('empid').value;
    var branch = document.getElementById('branch').value;

      var url="monthlyattendance_ajax.php?sn=1&oper=loadnew&empid="+empid+"&branch="+branch;
      postRequest1(url,"loadnew");
}
function formSubmit()
{
   document.getElementById("formid").action='monthlyattendance_save.php';
   document.getElementById("formid").target='_blank';
   document.getElementById("formid").submit();
 //document.getElementById("formid").submit();
}
function focusbranch()
{
 document.getElementById('branch').focus();
}
function locate_div()
{
  document.getElementById("locatediv").style.display="block";
  document.getElementById("locateid").focus();

}
function loadlocate(kevent)
{
  if(kevent.keyCode==13)
  {
      var locateid = document.getElementById("locateid").value;
      var url="monthlyattendance_ajax.php?sn=1&oper=loadlocate&locateid="+locateid;
      postRequest1(url,"loadlocate");
  }
}
function toprecord()
{
    document.getElementById('save').disabled=true;
    document.getElementById('save').className='btn';
    document.getElementById('edit').disabled=false;
    document.getElementById('edit').className='btn btn-primary';
    var numofdays=document.getElementById('numofdays').value;
    var branch=document.getElementById('branch').value;
    var url="monthlyattendance_ajax.php?sn=1&oper=toprecord&numofdays="+numofdays+"&branch="+branch;
    postRequest1(url,"toprecord");
}
function nextrecord(action)
{   //alert(action);
    document.getElementById('save').disabled=true;
    document.getElementById('save').className='btn';
    document.getElementById('edit').disabled=false;
    document.getElementById('edit').className='btn btn-primary';
    var empid=document.getElementById('empid').value;
    var branch=document.getElementById('branch').value;
    var numofdays=document.getElementById('numofdays').value;

      var url="monthlyattendance_ajax.php?sn=1&oper=nextrecord&empid="+empid+"&numofdays="+numofdays+"&branch="+branch+"&action="+action;
      postRequest1(url,"nextrecord");

}
function bottomrecord()
{
    document.getElementById('save').disabled=true;
    document.getElementById('save').className='btn';
    document.getElementById('edit').disabled=false;
    document.getElementById('edit').className='btn btn-primary';
    var branch=document.getElementById('branch').value;
    var numofdays=document.getElementById('numofdays').value;
    //alert(numofdays);
      var url="monthlyattendance_ajax.php?sn=1&oper=bottomrecord&numofdays="+numofdays+"&branch="+branch;
      postRequest1(url,"bottomrecord");
}
function previousrecord()
{
    document.getElementById('save').disabled=true;
    document.getElementById('save').className='btn';
    document.getElementById('edit').disabled=false;
    document.getElementById('edit').className='btn btn-primary';
    var numofdays=document.getElementById('numofdays').value;
    var empid=document.getElementById('empid').value;
    var branch=document.getElementById('branch').value;
      var url="monthlyattendance_ajax.php?sn=1&oper=previousrecord&empid="+empid+"&numofdays="+numofdays+"&branch="+branch;
      postRequest1(url,"previousrecord");

}
function changebranch()
{
    var branch=document.getElementById('branch').value;
    var numofdays=document.getElementById('numofdays').value;
      var url="monthlyattendance_ajax.php?sn=1&oper=changebranch&branch="+branch+"&numofdays="+numofdays;
      postRequest1(url,"changebranch");
}
function changetextbox(ival,kevent)
{
	//alert(kevent.keyCode);
        if(kevent.keyCode==32 || kevent.keyCode==0)
        {
          var checkstatus=document.getElementById('status_'+ival).value;
          //alert(checkstatus);
          if(checkstatus == "W.O." || checkstatus == "AdjWork")
          {
            document.getElementById("statustext"+ival).style.display="none";
            document.getElementById("statusselect"+ival).style.display="block";

            document.getElementById('statust_'+ival).value="AdjWork";
            document.getElementById('ot_'+ival).value="0.00";
            document.getElementById('ltd_'+ival).value="0.00";
            document.getElementById('lts_'+ival).value="0.00";
            document.getElementById("statust_"+ival).focus();
          }
          else if(checkstatus == "HOL.")
          {
            document.getElementById("statustext"+ival).style.display="none";
            document.getElementById("statusholiday"+ival).style.display="block";
            document.getElementById("statushol_"+ival).focus();
          }
           else if(checkstatus == "Holiday.")
          {
            document.getElementById("statustext"+ival).style.display="none";
            document.getElementById("statusholiday"+ival).style.display="block";
            document.getElementById("statushol_"+ival).focus();
          }
          else
          {
            document.getElementById("statustext"+ival).style.display="none";
            document.getElementById("statusselectnew"+ival).style.display="block";

            document.getElementById('status_'+ival).value="Present";
            document.getElementById('ot_'+ival).value="0.00";
            document.getElementById('ltd_'+ival).value="0.00";
            document.getElementById('lts_'+ival).value="0.00";
            document.getElementById("statusnew_"+ival).focus();

            //document.getElementById('oswo_'+ival).value="W.O.";
          }
        }
        //to move right side of status text
        else if(kevent.keyCode == 39)
        {
          document.getElementById('ot_'+ival).value="";
          document.getElementById('ot_'+ival).focus();
        }
          //move to up
         else if(kevent.keyCode == 38)
         {
           ival--;
            document.getElementById('status_'+ival).focus();
         }
}
function assigntext(ival,kevent)
{
    if(kevent.keyCode==32 || kevent.keyCode==0 || kevent.keyCode==13)
    {
    document.getElementById("statustext"+ival).style.display="block";
    document.getElementById("statusselect"+ival).style.display="none";

    var val = document.getElementById('statust_'+ival).value;
    document.getElementById('status_'+ival).value=val;
    document.getElementById("status_"+ival).focus();
    }
}
function assigntextholiday(ival,kevent)
{
    if(kevent.keyCode==32 || kevent.keyCode==0 || kevent.keyCode==13)
    {
    document.getElementById("statustext"+ival).style.display="block";
    document.getElementById("statusholiday"+ival).style.display="none";

    var val = document.getElementById('statushol_'+ival).value;
    document.getElementById('status_'+ival).value=val;
    document.getElementById("status_"+ival).focus();
    }
}
function assigntextnew(ival,kevent)
{

    if(kevent.keyCode==32 || kevent.keyCode==0  || kevent.keyCode==13)
    {
    document.getElementById("statustext"+ival).style.display="block";
    document.getElementById("statusselectnew"+ival).style.display="none";
    var stat=document.getElementById('statusnew_'+ival).value;

    if(stat == "Present")
    {
      document.getElementById('oswo_'+ival).value="";
    }
    else if(stat == "TOUR")
    {
      document.getElementById('oswo_'+ival).value="";
    }
    else if(stat == "AdjWork")
    {

    }
    else if(stat == "AdjLeave")
    {

    }
    document.getElementById('status_'+ival).value=stat;
    document.getElementById('status_'+ival).focus();
    }
    pendingleave(ival);

}
function changetextother(i,kevent)
{

   if(kevent.keyCode==32 || kevent.keyCode==0)
   {
        var woval=document.getElementById('oswo_'+i).value;
        //alert(woval);
        if(woval=="")
        {

        }
        else
        {
        document.getElementById("otherstatustext"+i).style.display="none";
        document.getElementById("otherstatusselect"+i).style.display="block";
        document.getElementById('otherstatus_'+i).focus();
        }
        var statusi=document.getElementById('status_'+i).value;
        if(statusi == "Half-Day")
        {
        document.getElementById("otherstatustext"+i).style.display="none";
        document.getElementById("otherstatushalfday"+i).style.display="block";
        document.getElementById('otherstatushalf_'+i).focus();
        }
   }
    //move to down
   else if(kevent.keyCode == 40)
   {
          var val=document.getElementById('oswo_'+i).value;
          document.getElementById('oswo_'+i).value=val;
          //alert(val);
          i++;
          var val=document.getElementById('oswo_'+i).value;
          if(val=="W.O.")
          {
          document.getElementById('oswo_'+i).focus();
          }
          else
          {
          document.getElementById('oswo_'+i).value="";
          document.getElementById('oswo_'+i).focus();
          }


   }
    //move to up
   else if(kevent.keyCode == 38)
   {
          var val=document.getElementById('oswo_'+i).value;
          document.getElementById('oswo_'+i).value=val;
          i--;
          var val=document.getElementById('oswo_'+i).value;
          if(val=="W.O.")
          {
          document.getElementById('oswo_'+i).focus();
          }
          else
          {
          document.getElementById('oswo_'+i).value="";
          document.getElementById('oswo_'+i).focus();
          }
   }
   //move to left
   else if(kevent.keyCode == 37)
   {
          var val=document.getElementById('oswo_'+i).value;
          document.getElementById('oswo_'+i).value=val;
          document.getElementById('lts_'+i).value="";
          document.getElementById('lts_'+i).focus();
   }
}
function assignothertext(ival,kevent)
{
 if(kevent.keyCode == 13 || kevent.keyCode==32 || kevent.keyCode==0)
 {
    var val = document.getElementById('otherstatus_'+ival).value;
    document.getElementById('oswo_'+ival).value=val;

    document.getElementById("otherstatustext"+ival).style.display="block";
    document.getElementById("otherstatusselect"+ival).style.display="none";
    document.getElementById('oswo_'+ival).focus();
    }
}
function assignothertexthalfday(ival,kevent)
{
 if(kevent.keyCode == 13 || kevent.keyCode==32 || kevent.keyCode==0)
 {
    var val = document.getElementById('otherstatushalf_'+ival).value;
    document.getElementById('oswo_'+ival).value=val;

    document.getElementById("otherstatustext"+ival).style.display="block";
    document.getElementById("otherstatushalfday"+ival).style.display="none";
    document.getElementById('oswo_'+ival).focus();
    }
}
function enterdata(i,kevent)
{

   if(kevent.keyCode == 40)
   {


    var numofdays=document.getElementById('numofdays').value;
    if(i==numofdays)
    {
      var status =document.getElementById('status_'+i).value;
               if(status == "W.O.")
            {
                    document.getElementById('status_'+i).value="W.O.";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "Holiday.")
            {
                    document.getElementById('status_'+i).value="Hol.";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "TOUR")
            {
                    document.getElementById('status_'+i).value="TOUR";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "AdjWork")
            {
                    document.getElementById('status_'+i).value="AdjWork";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }

                    var empid=document.getElementById('empid').value;
                    var url="monthlyattendance_ajax.php?sn=1&oper=adjwork1&empid="+empid+"&d="+i;
                    //alert(url);
                    postRequest1(url,"adjwork1");

                    document.getElementById('status_'+i).focus();
            }
            else if(status == "AdjLeave")
            {
                    document.getElementById('status_'+i).value="AdjLeave";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();

            }
             else if(status == "CL")
            {
                    document.getElementById('status_'+i).value="CL";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
             else if(status == "ML")
            {
                    document.getElementById('status_'+i).value="ML";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "Holiday")
            {
                    document.getElementById('status_'+i).value="Holiday";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "HOL.")
            {
                    document.getElementById('status_'+i).value="Holiday";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "Hol.")
            {
                    document.getElementById('status_'+i).value="Holiday";
                    var oswo=document.getElementById('oswo_'+i).value;
                    if(oswo == "")
                    {
                    document.getElementById('oswo_'+i).value="W.O.";
                    }
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "PL")
            {
                    document.getElementById('status_'+i).value="PL";
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "Absent")
            {
                    document.getElementById('status_'+i).value="Absent";
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "UPL")
            {
                    document.getElementById('status_'+i).value="UPL";
                    document.getElementById('status_'+i).focus();
            }
            else if(status == "Half-Day")
            {
                    document.getElementById('status_'+i).value="Half-Day";
                    document.getElementById('status_'+i).focus();
            }
            else
            {
                    document.getElementById('status_'+i).value="Present";
                    document.getElementById('status_'+i).focus();
                    var a=document.getElementById('status_'+i).value;
            }
              var ot= document.getElementById('ot_'+i).value;
              if(ot== "")
              {
                document.getElementById('ot_'+i).value="0.00";
              }
              var ltd=document.getElementById('ltd_'+i).value;
              if(ltd == "")
              {
               document.getElementById('ltd_'+i).value="0.00";
              }
              var lts=document.getElementById('lts_'+i).value;
              if(lts == "")
              {
               document.getElementById('lts_'+i).value="0.00";
              }
      formSubmit();
      document.getElementById('next').focus();
    }

    //alert("enterdata=> "+status);
    var status =document.getElementById('status_'+i).value;
    if(status == "W.O.")
    {
            document.getElementById('status_'+i).value="W.O.";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "Holiday.")
    {
            document.getElementById('status_'+i).value="Hol.";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "TOUR")
    {
            document.getElementById('status_'+i).value="TOUR";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "AdjWork")
    {
            document.getElementById('status_'+i).value="AdjWork";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }

            var empid=document.getElementById('empid').value;
            var url="monthlyattendance_ajax.php?sn=1&oper=adjwork1&empid="+empid+"&d="+i;
            //alert(url);
            postRequest1(url,"adjwork1");

            document.getElementById('status_'+i).focus();
    }
    else if(status == "AdjLeave")
    {
            document.getElementById('status_'+i).value="AdjLeave";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();

    }
     else if(status == "CL")
    {
            document.getElementById('status_'+i).value="CL";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
     else if(status == "ML")
    {
            document.getElementById('status_'+i).value="ML";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "Holiday")
    {
            document.getElementById('status_'+i).value="Holiday";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "HOL.")
    {
            document.getElementById('status_'+i).value="Holiday";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "Hol.")
    {
            document.getElementById('status_'+i).value="Holiday";
            var oswo=document.getElementById('oswo_'+i).value;
            if(oswo == "")
            {
            document.getElementById('oswo_'+i).value="W.O.";
            }
            document.getElementById('status_'+i).focus();
    }
    else if(status == "PL")
    {
            document.getElementById('status_'+i).value="PL";
            document.getElementById('status_'+i).focus();
    }
    else if(status == "Absent")
    {
            document.getElementById('status_'+i).value="Absent";
            document.getElementById('status_'+i).focus();
    }
    else if(status == "UPL")
    {
            document.getElementById('status_'+i).value="UPL";
            document.getElementById('status_'+i).focus();
    }
    else if(status == "Half-Day")
    {
            document.getElementById('status_'+i).value="Half-Day";
            document.getElementById('status_'+i).focus();
    }
    else
    {
            document.getElementById('status_'+i).value="Present";
            document.getElementById('status_'+i).focus();
            var a=document.getElementById('status_'+i).value;
    }
      var ot= document.getElementById('ot_'+i).value;
      if(ot== "")
      {
        document.getElementById('ot_'+i).value="0.00";
      }
      var ltd=document.getElementById('ltd_'+i).value;
      if(ltd == "")
      {
       document.getElementById('ltd_'+i).value="0.00";
      }
      var lts=document.getElementById('lts_'+i).value;
      if(lts == "")
      {
       document.getElementById('lts_'+i).value="0.00";
      }
        i++;

       if(i<=numofdays)
      {
        document.getElementById('status_'+i).focus();
        if(document.getElementById('status_'+i).value=="")
        {
        document.getElementById('status_'+i).value="Present";
        }
      }
      else
      {
        document.getElementById('next').focus();
      }

   }
   //alert(blankfill);
}
function moveonot(i,kevent)
{
    //move to right
   if(kevent.keyCode == 39)
   {
          checkstaffwork(i);
          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          document.getElementById('ltd_'+i).value="";
          document.getElementById('ltd_'+i).focus();
   }
   //move to left
   if(kevent.keyCode == 37)
   {
          checkstaffwork(i);
          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          document.getElementById('status_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
/*          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          i++;
          document.getElementById('ot_'+i).value="";
          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          document.getElementById('ot_'+i).focus();*/
          checkstaffwork(i);
          i++;
          document.getElementById('ot_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
/*          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          i--;
          var val=document.getElementById('ot_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ot_'+i).value=val;
          document.getElementById('ot_'+i).focus();*/
          checkstaffwork(i);
          i--;
          document.getElementById('ot_'+i).focus();
   }
}
function checkstaffwork(i)
{
     var empid=document.getElementById('empid').value;
      var url="monthlyattendance_ajax.php?sn=1&oper=checkstaffwork&empid="+empid+"&i="+i;
      postRequest1(url,"checkstaffwork");
}
function moveonltd(i,kevent)
{
    //move to right
   if(kevent.keyCode == 39)
   {
          var val=document.getElementById('ltd_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ltd_'+i).value=val;
          document.getElementById('lts_'+i).value="";
          document.getElementById('lts_'+i).focus();
   }
   //move to left
   if(kevent.keyCode == 37)
   {
          var val=document.getElementById('ltd_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ltd_'+i).value=val;
          document.getElementById('ot_'+i).value="";
          document.getElementById('ot_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
          var val=document.getElementById('ltd_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ltd_'+i).value=val;
          i++;
          document.getElementById('ltd_'+i).value="";
          document.getElementById('ltd_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
          var val=document.getElementById('ltd_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('ltd_'+i).value=val;
          i--;
          document.getElementById('ltd_'+i).value="";
          document.getElementById('ltd_'+i).focus();
   }
}
function moveonlts(i,kevent)
{
    //move to right
   if(kevent.keyCode == 39)
   {
          var val=document.getElementById('lts_'+i).value;
          var oswoval=document.getElementById('oswo_'+i).value;

          if(oswoval == "")
          {
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('lts_'+i).value=val;
          document.getElementById('oswo_'+i).value="";
          document.getElementById('oswo_'+i).focus();
          }
          else
          {
           document.getElementById('oswo_'+i).focus();
          }
   }
   //move to left
   if(kevent.keyCode == 37)
   {
          var val=document.getElementById('lts_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('lts_'+i).value=val;
          document.getElementById('ltd_'+i).value="";
          document.getElementById('ltd_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
          var val=document.getElementById('lts_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('lts_'+i).value=val;
          i++;
          //document.getElementById('lts_'+i).value="";
          document.getElementById('lts_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
          var val=document.getElementById('lts_'+i).value;
          if(val == "")
          {
            val="0.00";
          }
          document.getElementById('lts_'+i).value=val;
          i--;
          //document.getElementById('lts_'+i).value="";
          document.getElementById('lts_'+i).focus();
   }
}

function focustolocate(kevent)
{
  if(kevent.keyCode == 40)
  {
    document.getElementById('locateid').focus();
  }
}

function getsubcode(inputid,ajaxpage,resultid)    //view, hidden
{
    $(document).ready(function(){

        $('#'+inputid).keyup(function(event){
            event.preventDefault();
            search_ajax_way(inputid,ajaxpage);
        });

    });
}
function search_ajax_way(inputid,ajaxpage){
    $(".ac_results" ).show();
    var search_this=$('#'+inputid).val();
    $.get(ajaxpage, {searchit : search_this}, function(data){
        $(locatesearchid).html(data);
    })
}

function setfield(employeeid)
{
document.getElementById('emphiddenid').value=employeeid;
}
function pendingleave(dt)
{

    var st=document.getElementById('statusnew_'+dt).value;
    if(st=="AdjLeave")
    {
          var empid=document.getElementById("adjustleave").style.display="block";
          var empid=document.getElementById("empid").value;
          var url="monthlyattendance_ajax.php?oper=pendingleave&empid="+empid+"&dayofmonth="+dt;
          postRequest1(url,"pendingleave");
    }

}

function adjleaveclick(kevent,adjwork,d)
{
  if(kevent.keyCode==13)
  {
    //alert(adjwork);
   document.getElementById('adjustleave').style.display="none";
    var empid=document.getElementById('empid').value;
      var url="monthlyattendance_ajax.php?oper=adjleaveclick&empid="+empid+"&d="+d+"&adjwork="+adjwork;
      postRequest1(url,"adjleaveclick");
  }

   if(kevent.keyCode == 27)
   {
     document.getElementById('adjustleave').style.display="none";
   }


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
function closediv(d)
{
   document.getElementById("status_"+d).value="";
   document.getElementById("adjustleave").style.display="none";
   document.getElementById("status_"+d).focus();
}