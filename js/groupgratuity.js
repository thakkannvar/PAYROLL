function postRequest(strURL,fromFunction)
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

function updatepage(str,fromFunction)
{
    if(fromFunction=='loaddiv')
    {
      //alert(str);
      document.getElementById('employeedetails').innerHTML=str;
    }
    if(fromFunction=='savedivdetails')
    {
      /*if(typeof(str)!='number')
      {
        alert('Failed to save detalis of '+str);
        return false;
      }*/
      var field=str.split("<$$$>");
      var field0=field[0];
      var field1=field[1];
      //alert(field0);
      var check=document.getElementById('totalrows').innerHTML;
      //alert("from\ncurr ::"+field1+"\nrows:"+check);
      if(parseInt(field1) < parseInt(check))
      {
        savedivdetails(field1);
      }
      else
      {
        alert("Records Saved successfully!");
        location.reload(true);
      }
    }
}

function loadbranch(inputid,ajaxpage,resultid)
{
  document.getElementById('griddetails').disabled=false;
  document.getElementById('all').checked=false;
  document.getElementById('branchwise').checked=true;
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

              document.getElementById('branchname').value=data[1];
          	});
}
function viewreport()
{
     var all = document.getElementById('all').checked;
     var branchwise = document.getElementById('branchwise').checked;
     if(all == true)
     {
        flag=1;
        window.open("groupgratuity_ajax.php?flag="+flag+"&branchname="+0);
     }
     else if(branchwise == true)
     {
        flag=0;
        var branchname= document.getElementById('branchname').value;
        if(branchname == "")
        {
         alert("Please select the Branch Name");
         return false;
        }
        window.open("groupgratuity_ajax.php?flag="+flag+"&branchname="+branchname);
     }
}
function loaddiv()
{
  document.getElementById('griddetails').disabled=true;
   var all = document.getElementById('all').checked;
   var branchwise = document.getElementById('branchwise').checked;
   if(all == true)
   {
      flag=1;
      var url="groupgratuity_dropdown.php?oper=loaddiv&flag="+flag+"&branchname="+0;
      postRequest(url,"loaddiv");
   }
   else if(branchwise == true)
   {
      flag=0;
      var branchname= document.getElementById('branchname').value;
      //alert(branchname);
      if(branchname == "")
      {
       alert("Please select the Branch Name");
       return false;
      }
      var url="groupgratuity_dropdown.php?oper=loaddiv&flag="+flag+"&branchname="+branchname;
      postRequest(url,"loaddiv");
   }
}
function savedivdetails(i)
{
  document.getElementById('save').disabled=true;
  var totalrow=document.getElementById('totalrows').innerHTML;
  //alert("div : "+totalrow+"\ncurr:"+i);
  if(parseInt(i)<parseInt(totalrow))
  {
    var id=document.getElementById('empid_'+i).innerHTML;
    var txtremark=document.getElementById('txtrmk_'+i).value;
    var url="groupgratuity_dropdown.php?oper=savedivdetails&id="+id+"&txtremark="+txtremark+"&sno="+i;
    postRequest(url,"savedivdetails");
	//alert(url);
  }
}