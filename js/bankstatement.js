function loadbankname(inputid,ajaxpage,resultid)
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
 var bankname=document.getElementById('bankname').value;
 if(bankname=="")
 {
  alert("Please select the Bank.");
  return false;
 }
 var statementdate=document.getElementById('statementdate').value;
  var chequeno=document.getElementById('chequeno').value;

 window.location.href="bankstatement_ajax.php?bankname="+bankname+"&statementdate="+statementdate+"&chequeno="+chequeno;
}