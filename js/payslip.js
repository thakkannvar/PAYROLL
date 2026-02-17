var processbar= "<img src='img/ajax-loader.gif'>";

function load(inputid,ajaxpage,resultid)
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

          	$('#'+inputid).result(function(event, data, formatted) {

              document.getElementById('emphideid').value=data[1];
          	});

}
function viewreport()
{
var all = document.getElementById('all').checked;
var selected = document.getElementById('selected').checked;
if(all == true)
{
 flag=1;
 window.open("payslip_ajax.php?flag="+flag+"&empid="+0);
}
else if(selected == true)
{
 flag=0;
 var employeeid= document.getElementById('emp').value;
 if(employeeid == "")
 {
  alert("Please select the Employee");
  return false;
 }
 var empid= document.getElementById('emphideid').value;

 window.open("payslip_ajax.php?flag="+flag+"&empid="+empid);
}

}

function viewreport1()
{
var all = document.getElementById('all').checked;
var selected = document.getElementById('selected').checked;
if(all == true)
{
 flag=1;
 window.open("payslip_ajax1.php?flag="+flag+"&empid="+0);
}
else if(selected == true)
{
 flag=0;
 var employeeid= document.getElementById('emp').value;
 if(employeeid == "")
 {
  alert("Please select the Employee");
  return false;
 }
 var empid= document.getElementById('emphideid').value;

 window.open("payslip_ajax1.php?flag="+flag+"&empid="+empid);
}

}