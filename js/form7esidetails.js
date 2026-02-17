function loadbranch(inputid,ajaxpage,resultid)
{
 document.getElementById('pmt').checked=false;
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
}