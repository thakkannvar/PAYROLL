function branchreport()
{
 var branch=document.getElementById('branch').value;
 window.open("monthlyjvreport_ajax.php?&branch="+branch);
}