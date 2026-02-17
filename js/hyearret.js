function loadbranch(inputid,ajaxpage,resultid)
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
      var sixmonth= document.getElementById('sixmonth').value;
      var branch= document.getElementById('branch').value;
      var allchk= document.getElementById('allchk').checked;
      if(year == "-1")
      {
       alert("Please select the Financial Year!");
       return false;
      }
      if(sixmonth == "-1")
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
     window.open("hyearret_ajax.php?oper=viewreport&year="+year+"&sixmonth="+sixmonth+"&branch="+branch);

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
