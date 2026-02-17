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
 var branch=document.getElementById('branch').value;
 //var branch="BELGAUM";
 //alert(branch);
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("bonusreg_ajax.php?&branch="+branch+"&flag="+1);
}
function editview()
{
 //var PMT="PMT";
 var branch=document.getElementById('branch').value;
 //var branch="BELGAUM";
 //alert(branch);
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("bonusreg_ajax_act.php?&branch="+branch+"&flag="+1);
}
function permanent1()
{
 //var PMT="PMT";
  var branch=document.getElementById('branch').value;
  //alert(branch);
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("bonusreg_ajax_201516.php?&branch="+branch+"&flag="+1);
}
/*function permanent()
{
 var PMT="PMT";
 var branch="BELGAUM";
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("bonusreg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+1);
}*/
function temporary()
{
 var TMP="TMP";
  var branch=document.getElementById('branch').value;
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("bonusreg_ajax_tmp.php?PMTMP="+TMP+"&branch="+branch+"&flag="+2);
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
 window.open("bonusreg_ajax.php?branch="+branch+"&flag="+3);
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
 window.open("bonusreg_ajax_201516.php?branch="+branch+"&flag="+3);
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
 window.open("bonusreg_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+3);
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
 window.open("bonusreg_ajax_tmp.php?PMTMP="+TMP+"&branch="+branch+"&flag="+4);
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
 window.open("bonusreg_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+0);
}

function allbranchtmp()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var None=0;
 //window.location.href="monthlywagereg_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+1;
 window.open("bonusreg_ajax_tmp.php?PMTMP="+None+"&branch="+branch+"&flag="+0);
}