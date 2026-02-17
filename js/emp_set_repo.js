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

function viewreport1()
{
    var empid=document.getElementById('emphideid').value
    if(empid!='0')
    {
      window.open("emp_set_repo_ajax.php?flag=view&empid="+empid);
    }
    else
    {
      alert("Please select employee!!");
    }
}
function saveremark()
{
    var empid=document.getElementById('emphideid').value
    var rem=document.getElementById('remark').value
    if(empid!='0')
    {
      if(rem!='')
      {
        window.open("emp_set_repo_ajax.php?flag=view&empid="+empid+"&rem="+rem+"&oper=withremark");
      }
      else
      {
        alert("Please Enter Remark!!");
      }
    }
    else
    {
      alert("Please select employee!!");
    }

}