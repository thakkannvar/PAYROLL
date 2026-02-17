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
    var bankname=document.getElementById("bankname").value;
    var cheque=document.getElementById("cheque").value;
    var reportdate=document.getElementById("reportdate").value;
    window.open("bonusreport.php?&bankname="+bankname+"&cheque="+cheque+"&reportdate="+reportdate);
}