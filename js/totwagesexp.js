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
      if(year == "-1")
      {
       alert("Please select the Financial Year!");
       return false;
      }
     window.open("totwagesexp_ajax.php?oper=viewreport&year="+year);

}
