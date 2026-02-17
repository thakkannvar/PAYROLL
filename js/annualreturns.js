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
      var branch= document.getElementById('branch').value;
      //var statename= document.getElementById('statename').value;
      var allchk= document.getElementById('allchk').checked;
      if(year == "-1")
      {
       alert("Please select the Financial Year!");
       return false;
      }
      if(allchk==true)
      {
        branch="";
      }
      else
      {
        if(year == "-1")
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

     window.open("annualreturnsajax.php?oper=viewreport&year="+year+"&branch="+branch);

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
