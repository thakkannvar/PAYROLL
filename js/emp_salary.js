function load(inputid,ajaxpage,resultid)
{
                if(inputid=="designationname")
                {
                  document.getElementById('alldesg').checked=false;
                  document.getElementById('design').checked=true;
                }
                /*else if(inputid=="branch")
                {
                  document.getElementById('allbranch').checked=false;
                  document.getElementById('branch_r').checked=true;
                }*/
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

              if(inputid=="desg")
              {
                document.getElementById('designationname').value=data[0];
              }
              else if(inputid=="branch")
              {
                document.getElementById('branch').value=data[0];
              }
          	});
}
function viewreport()
{
     var all = document.getElementById('alldesg').checked;
     var designation = document.getElementById('design').checked;
     if(all == true)
     {
        flag=1;
        document.getElementById("form1").target="_blank";
        document.getElementById("form1").action="employee_salrepajax.php?oper=viewreport&flag="+flag;
        document.getElementById("form1").submit();
     }
     else if(designation == true)
     {
        flag=0;
         var desg = document.getElementById('designationname').value;
        if(desg == "")
        {
         alert("Please select the Designation");
         return false;
        }

        document.getElementById("form1").target="_blank";
        document.getElementById("form1").action="employee_salrepajax.php?oper=viewreport&flag="+flag;
        document.getElementById("form1").submit();
     }
     else
     {
       alert("Please select any one option!");
     }
}