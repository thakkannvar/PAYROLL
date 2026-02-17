function loadempname(inputid,ajaxpage,resultid)
{
	
	//alert("aaa");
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
function showbranch()
{
 document.getElementById('selectdiv').style.display='none';
 //document.getElementById('selectdiv1').style.display='none';
 document.getElementById('branchdiv').style.display='block';
 document.getElementById('branchdiv1').style.display='block';
 document.getElementById('btndiv').style.display='none';
 document.getElementById('btnbranchdiv').style.display='block';
}
function permanent()
{
  //alert("aaa");
 //var PMT="PMT";
 var branch="BELGAUM";

 var empname=document.getElementById('name').value;
 //window.location.href="mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("employeemustorroll_ajax.php?branch="+branch+"&flag="+1+"&name="+empname);
}
/*function permanent()
{
 var PMT="PMT";
 var branch="BELGAUM";
 //window.location.href="mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+1);
}*/
function temporary()
{
 var TMP="TMP";
 var branch="BELGAUM";
 //window.location.href="mustorroll_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("employeemustorroll_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+2);
}
function perbranch()
{
	/* var all = document.getElementById('all').checked;
     var branchwise = document.getElementById('branchwise').checked;
     if(all == true)
     {
        flag=1;
        window.open("empmonthlyreport_ajax.php?oper=viewreport&flag="+flag+"&branchname=all");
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
        window.open("empmonthlyreport_ajax.php?oper=viewreport&flag="+flag+"&branchname="+branchname);
     }*/
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var name = document.getElementById('name').value;
 if(name=="")
 {
  alert("Please select Employee.");
  return false;
 }
 //var PMT="PMT";
 //window.location.href="mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("employeemustorroll_ajax.php?branch="+branch+"&name="+name+"&flag="+3);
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
 //window.location.href="mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+3);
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
 //window.location.href="mustorroll_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+0;
 window.open("employeemustorroll_ajax.php?PMTMP="+TMP+"&branch="+branch+"&flag="+4);
}
/*function peremployee()
{
 var name = document.getElementById('name').value;
 if(name=="")
 {
  alert("Please select Employee.");
  return false;
 }
 //var PMT="PMT";
 //window.location.href="mustorroll_ajax.php?PMTMP="+PMT+"&branch="+branch+"&flag="+0;
 window.open("employeemustorroll_ajax.php?name="+name+"&flag="+5);
}*/
function allbranch()
{
 var branch=document.getElementById('branch').value;
 if(branch=="")
 {
  alert("Please select Branch.");
  return false;
 }
 var None=0;
 //window.location.href="mustorroll_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+1;
 window.open("employeemustorroll_ajax.php?PMTMP="+None+"&branch="+branch+"&flag="+0);
}