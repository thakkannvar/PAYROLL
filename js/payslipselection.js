function showbranch()
{
 //alert ("hi");
 document.getElementById('selectdiv').style.display='none';
 document.getElementById('branchdiv').style.display='block';
 document.getElementById('btndiv').style.display='none';
 document.getElementById('btnbranchdiv').style.display='block';
}
function permanent()
{
 //var PMT="PMT";
 var flag=1;
// var branch="BELGAUM";
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?flag="+flag);
}

function permanent1()
{
 //var PMT="PMT";
 var flag=1;
// var branch="BELGAUM";
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax1.php?flag="+flag);
}
/*function permanent()
{
 var PMT="PMT";
 var flag=1;
// var branch="BELGAUM";
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?PMTMP="+PMT+"&flag="+flag);
}*/
function temporary()
{
 var TMP="TMP";
 //var branch="BELGAUM";
 var flag=2;
 //window.location.href="payslipselection_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?PMTMP="+TMP+"&flag="+flag);
}
function perbranch()
{
  //alert("vaibhav");
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 //var PMT="PMT";
 var flag=3;
 //alert(flag);
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?branch="+branch+"&flag="+flag);
}

function perbranch1()
{
  //alert("vaibhav");
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 //var PMT="PMT";
 var flag=3;
 //alert(flag);
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax1.php?branch="+branch+"&flag="+flag);
}
/*function perbranch()
{
  //alert("vaibhav");
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var PMT="PMT";
 var flag=3;
 //alert(flag);
 //window.location.href="payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+flag);
}*/
function tempbranch()
{
 var flag=4;
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var TMP="TMP";
 //window.location.href="payslipselection_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("payslipselection_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+flag);
}
function allbranch()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var None=0;
 //window.location.href="payslipselection_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+1;
 window.open("payslipselection_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+0);
}
