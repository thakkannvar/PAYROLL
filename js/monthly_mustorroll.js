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
 var frommonth= document.getElementById('fmonth').value;
 var tomonth= document.getElementById('tmonth').value;
 var empid= document.getElementById('emphideid').value;
//alert("monthly_mustorroll_ajax.php?oper=viewreport&frommonth="+frommonth+"&tomonth="+tomonth+"&empid="+empid);
 window.open("monthly_mustorroll_ajax.php?oper=viewreport&frommonth="+frommonth+"&tomonth="+tomonth+"&empid="+empid);

}