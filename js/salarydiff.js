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
      var year= document.getElementById('year').value;
      var year1= document.getElementById('year1').value;
      var month= document.getElementById('month').value;
      var month1= document.getElementById('month1').value;
      var branch= document.getElementById('branch').value;
      //var statename= document.getElementById('statename').value;
      var allchk= document.getElementById('allchk').checked;
      if(year == "-1" || year1 == "-1"|| month == "-1"|| month1 == "-1")
      {
       alert("Please select the Year Month!");
       return false;
      }
      if(allchk==true)
      {
        branch="";
      }
      else
      {
        if(branch == "")
        {
            alert("Please select the branch name!");
            return false;
        }

      }
      /*if(statename=="")
      {
        alert("Please select state!");
        return false;
      }*/

    /* alert("salarydiffajax.php?oper=viewreport&year="+year+"&year1="+year1+"&month="+month+"&month1="+month1+"&branch="+branch);*/
     window.open("salarydiffajax.php?oper=viewreport&year="+year+"&year1="+year1+"&month="+month+"&month1="+month1+"&branch="+branch);

}
function checkuncheck(id)
{
   if(id=="branch")
   {
      document.getElementById('allchk').checked=false
   }
   if(id=="allchk")
   {
      document.getElementById('branch').value="";
   }
}

function show()
{
   //alert("test");
   var less=document.getElementById("less").value;
   var more=document.getElementById("more").value;

   var total=+less + +more

   document.getElementById("total").value=total;
}
