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
}
function loadstate(inputid,ajaxpage,resultid)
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
}
function viewreport()
{
var all = document.getElementById('all').checked;
var branchwise = document.getElementById('branchwise').checked;
var statewise = document.getElementById('statewise').checked;
    if(all == true)
    {
     window.open("proftaxreport_ajax.php?flag="+1);
    }

   if(branchwise == true)
   {
   var Branchname = document.getElementById('branch').value;
      if(Branchname == "")
      {
        alert("Please select the branch");
        return false;
      }
     window.open("proftaxreport_ajax.php?flag="+2+"&Branchname="+Branchname);
   }

   if(statewise == true)
   {
   var state = document.getElementById('state').value;
      if(state == "")
      {
        alert("Please select the state");
        return false;
      }
     window.open("proftaxreport_ajax.php?flag="+3+"&state="+state);
   }
}
