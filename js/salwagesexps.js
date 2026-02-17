function loadbranch(inputid,ajaxpage,resultid)
{
  if(inputid=="branch")
  {
      $('#allbranch').attr('checked', false);
      $('#branchwise').attr('checked', true);
      $('#allcomp').attr('checked', false);
  }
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

    document.getElementById('branchname').value=data[1];

  });
}
function viewreport()
{
     var allbranch = document.getElementById('allbranch').checked;
     var branchwise = document.getElementById('branchwise').checked;
     var allcomp = document.getElementById('allcomp').checked;
      var year= document.getElementById('year').value;
      if(year == "-1")
      {
       alert("Please select the Financial Year!");
       return false;
      }
     if(allbranch == true)
     {
        flag=1;
        window.open("salwagesexps_ajax.php?oper=viewreport&flag="+flag+"&year="+year);
     }
     else if(branchwise == true)
     {
        flag=2;
        var branchname= document.getElementById('branch').value;
        if(branchname == "")
        {
         alert("Please select the Branch Name");
         return false;
        }
        window.open("salwagesexps_ajax.php?oper=viewreport&flag="+flag+"&year="+year+"&branchname="+branchname);
     }
     else if(allcomp == true)
     {
        flag=3;

        window.open("salwagesexps_ajax.php?oper=viewreport&flag="+flag+"&year="+year+"&allcomp=allcomp");
     }
     else
     {
       alert("Please select checkbox!");
     }
}
function chk_check(chk_id)
{
  $('#allbranch').attr('checked', false);
  $('#branchwise').attr('checked', false);
  $('#allcomp').attr('checked', false);

  $('#'+chk_id).attr('checked', true);
}