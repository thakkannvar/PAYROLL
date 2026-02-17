function postRequest1(strURL,fromFunction)
{
	var xmlHttp;
	if (window.XMLHttpRequest)
	{
	// Mozilla, Safari, ...
	 var xmlHttp = new XMLHttpRequest();
	}
	else if (window.ActiveXObject)
	{ // IE
	 var xmlHttp = new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlHttp.open('POST', strURL, true);
	xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	xmlHttp.onreadystatechange = function()
	{
	if (xmlHttp.readyState == 4)
	{
	    updatepage(xmlHttp.responseText,fromFunction);
	}
	}
	xmlHttp.send(strURL);
}

function getbranchname(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 260,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

          	$('#'+inputid).result(function(event, data, formatted) {
            document.getElementById(resultid).value=data;
            // alert(data);


          	});
    ;
}
function getvoucherno(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 260,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

          	$('#'+inputid).result(function(event, data, formatted) {
            document.getElementById(resultid).value=data;
            // alert(data);
            getdetails(data);

          	});
    ;
}

function getdetails(voucherno)
{
     var url="advanceregisterentry_ajax.php?&oper=getdetails&voucherno="+voucherno;
      //alert(url);
      postRequest1(url,"getdetails");
}

function getemployeename(inputid,ajaxpage,resultid)
{
   var branchname=document.getElementById("txtBranch").value;
   ajaxpage=ajaxpage+"&branchname="+branchname;
        	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 260,
          		matchContains: true,
          		mustMatch: true,
          		//minChars: 0,
          		//multiple: true,
          		//highlight: false,
          		//multipleSeparator: ",",
          		selectFirst: false
          	});

          	$('#'+inputid).result(function(event, data, formatted) {
            document.getElementById(resultid).value=data;
            // alert(data);


          	});
    ;
}

function adddetails()
{
  var maxid=document.getElementById("maxid").value;
  document.getElementById('txtVoucherNo').value=maxid;
  document.getElementById('txtBranch').disabled=false;
  document.getElementById('txtEmployeeName').disabled=false;
  document.getElementById('txtAdvAmount').disabled=false;
  document.getElementById('txtMonthlyded').disabled=false;

    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';

    var url="advanceregisterentry_ajax.php?&oper=adddetails";
      postRequest1(url,"adddetails");

}

function search()
{
  document.getElementById('txtVoucherNo').disabled=false;
  document.getElementById('txtBranch').disabled=true;
  document.getElementById('txtEmployeeName').disabled=true;
  document.getElementById('txtAdvAmount').disabled=true;
  document.getElementById('txtMonthlyded').disabled=true;
  document.getElementById('search').disabled=true;
  document.getElementById('search').className='btn';
    document.getElementById('delete').disabled=false;
    document.getElementById('delete').className='btn btn-primary';
}
function savedetails()
{
   var branch=document.getElementById('txtBranch').value;
   var employeename=document.getElementById('txtEmployeeName').value;
   var amount=document.getElementById('txtAdvAmount').value;
   var ded=document.getElementById('txtMonthlyded').value;
   var date = document.getElementById("txtDateofTransfer").value;
   var modifybit=document.getElementById('modifybit').value;
   if(branch=="")
   {
     alert("Enter Branch Name");
     document.getElementById("txtBranch").focus();
     return false;
   }
    if(employeename=="")
   {
     alert("Enter Employee Name");
     document.getElementById("txtEmployeeName").focus();
     return false;
   }
   if(amount=="")
   {
     alert("Enter Advance Amount");
     document.getElementById("txtAdvAmount").focus();
     return false;
   }
      if(ded=="")
   {
     alert("Enter Monthly Deduction Amount");
     document.getElementById("txtMonthlyded").focus();
     return false;
   }



    if(modifybit == 1)
    {
      var voucherno=document.getElementById("txtVoucherNo").value;
      var url="advanceregisterentry_ajax.php?&oper=savedetails&modifybit="+modifybit+"&branch="+branch+"&employeename="+employeename+"&amount="+amount+"&ded="+ded+"&date="+date+"&voucherno="+voucherno;

      postRequest1(url,"savedetails");
    }
    else
    {
      var url="advanceregisterentry_ajax.php?&oper=savedetails&modifybit="+modifybit+"&branch="+branch+"&employeename="+employeename+"&amount="+amount+"&ded="+ded+"&date="+date;

      postRequest1(url,"savedetails");
    }

}

function editdetails()
{
  document.getElementById('modifybit').value=1;
  document.getElementById('txtVoucherNo').disabled=true;
  document.getElementById('txtBranch').disabled=false;
  document.getElementById('txtEmployeeName').disabled=false;
  document.getElementById('txtAdvAmount').disabled=false;
  document.getElementById('txtMonthlyded').disabled=false;


    document.getElementById('addnew').disabled=true;
    document.getElementById('addnew').className='btn';
    document.getElementById('save').disabled=false;
    document.getElementById('save').className='btn btn-primary';
    document.getElementById('edit').disabled=true;
    document.getElementById('edit').className='btn';
    document.getElementById('cancel').disabled=false;
    document.getElementById('cancel').className='btn btn-primary';
    document.getElementById('close').disabled=true;
    document.getElementById('close').className='btn';

}

function deletefunc()
{

  document.getElementById('txtVoucherNo').disabled=true;
  document.getElementById('txtBranch').disabled=false;
  document.getElementById('txtEmployeeName').disabled=false;
  document.getElementById('txtAdvAmount').disabled=false;
  document.getElementById('txtMonthlyded').disabled=false;

  var con=confirm("Do you wish to delete the record")
  if(con==true)
  {
     var voucherno=document.getElementById("txtVoucherNo").value;
     var url="advanceregisterentry_ajax.php?&oper=deletedetails&voucherno="+voucherno;
     postRequest1(url,"deletedetails");
  }
  else
  {
    return false;
  }

}

function updatepage(str,fromFunction)
{
    if(fromFunction=='savedetails')
    {
      // alert(str);

       if(str==1)
       {
         alert("Record Saved Successfully");
         window.location.href="advanceregisterentry.php";
       }
       else if(str==0)
       {
         alert("Record Not Saved");
         window.location.href="advanceregisterentry.php";
       }
       else if(str==2)
       {
         alert("Record Updated");
         window.location.href="advanceregisterentry.php";
       }
       else if(str==3)
       {
         alert("Record Not Updated");
         window.location.href="advanceregisterentry.php";
       }
    }

    if(fromFunction=="getdetails")
    {
        //alert(str);
        fields=str.split("--");

        // document.getElementById('txtVoucherNo').value=maxid;
     document.getElementById('txtBranch').value=fields[0];
     document.getElementById('txtEmployeeName').value=fields[1];
     document.getElementById('txtAdvAmount').value=fields[2];
     document.getElementById('txtMonthlyded').value=fields[3];
     document.getElementById("txtDateofTransfer").value=fields[4];
    }

    if(fromFunction=="deletedetails")
    {
       if(str==1)
       {
         alert("Record Deleted Successfully");
         window.location.href="advanceregisterentry.php";
       }
       else
       {
         alert("Record Deleting Failed");
         window.location.href="advanceregisterentry.php";
       }
    }
}