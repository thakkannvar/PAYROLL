function perbranch()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 //var PMT="PMT";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("abstract_test_report.php?branch="+branch+"&flag="+0);
}

function showbranch()
{
 document.getElementById('selectdiv').style.display='none';
 document.getElementById('branchdiv').style.display='block';
 document.getElementById('btndiv').style.display='none';
 document.getElementById('btnbranchdiv').style.display='block';
}