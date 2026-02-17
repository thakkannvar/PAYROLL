function loadbranch(inputid,ajaxpage,resultid)
{
 document.getElementById('all').checked=false;
  document.getElementById('branchwise').checked=true;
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
     var all = document.getElementById('all').checked;
     var branchwise = document.getElementById('branchwise').checked;
     if(all == true)
     {
        flag=1;
        window.open("employee_details_repajax.php?oper=viewreport&flag="+flag+"&branchname=all");
     }
     else if(branchwise == true)
     {
        flag=0;
        var branchname= document.getElementById('branch').value;
        if(branchname == "")
        {
         alert("Please select the Branch Name");
         return false;
        }
        window.open("employee_details_repajax.php?oper=viewreport&flag="+flag+"&branchname="+branchname);
     }
}