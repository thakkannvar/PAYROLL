//dropdown for branch name -incomeform.php
function load(inputid,ajaxpage,resultid)
{
 //document.getElementById('all').checked=false;
  //document.getElementById('indivisual_radio').checked=true;
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 220,
          		matchContains: true,
          		mustMatch: true,
          		selectFirst: false
          	});
          	$('#'+inputid).result(function(event, data, formatted) {

              document.getElementById('branchname').value=data[1];
          	});
}

function viewreport()
{
    document.getElementById("form1").action="adjustment_work_repajax.php?oper=reports";
    document.getElementById("form1").target="_blank";
    document.getElementById("form1").submit();
}