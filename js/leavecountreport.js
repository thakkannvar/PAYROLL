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
     var branch=document.getElementById('branch').value;
   // window.open("leaveconutreportajax.php?&fdate="+fdate+"&tdate="+tdate+"&branch="+branch);
      var all = document.getElementById('all').checked;
      var selected = document.getElementById('selected').checked;
      if(all == true)
      {
      window.open("leaveconutreportajax.php?&empid="+0+"&branch="+branch);
      }
      else if(selected == true)
      {
      var employeeid= document.getElementById('emp').value;
      if(employeeid == "")
      {
      alert("Please select the Employee");
      return false;
      }
      var empid= document.getElementById('emphideid').value;

      window.open("leaveconutreportajax.php?&empid="+empid+"&branch="+branch);
      }
   }