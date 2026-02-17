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
      if(branch == "")
      {
       alert("Please select the Branch!");
       return false;
      }
     window.open("formno21_ajax.php?oper=viewreport&year="+year+"&sixmonth="+sixmonth+"&branch="+branch);

}
