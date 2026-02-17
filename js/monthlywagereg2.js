function showbranch()
{
 document.getElementById('selectdiv').style.display='none';
 document.getElementById('branchdiv').style.display='block';
 document.getElementById('btndiv').style.display='none';
 document.getElementById('btnbranchdiv').style.display='block';
}
function permanent()
{
 //var PMT="PMT";
 var branch="BELGAUM";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax2.php?branch="+branch+"&flag="+0);
}
/*function permanent()
{
 var PMT="PMT";
 var branch="BELGAUM";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0);
}*/
function temporary()
{
 var TMP="TMP";
 var branch="BELGAUM";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax2.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0);
}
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
 window.open("monthlywagereg_ajax2.php?branch="+branch+"&flag="+0+"&sh="+0);
}

function perbranch1()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 //var PMT="PMT";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax2.php?branch="+branch+"&flag="+0+"&sh="+1);
}
/*function perbranch()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var PMT="PMT";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0);
}*/
function tempbranch()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var TMP="TMP";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("monthlywagereg_ajax2.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0);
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
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+1;
 window.open("monthlywagereg_ajax2.php?PMTMP="+None+"&branch="+branch+"&flag="+1);
}
