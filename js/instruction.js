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
  if(fromFunction=="loadinstruction")
  {
    document.getElementById("instruction_table").innerHTML=str;
  }
  else if(fromFunction=="addinstruction")
  {
    alert(str);
    window.location.href="instruction.php"
  }
}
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


    	});
}
function loadinstruction()
{

    var url="instruction_ajax.php?oper=loadinstruction";
    postRequest(url,"loadinstruction");

}
function addinstruction()
{
    var txtnote=document.getElementById("txtnote").value;

    //var selectcompanyname=document.getElementById("selectcompanyname").value;
    var form=document.getElementById("form1");
    if(txtnote=="")
    {
      alert("Blank note!");
      return false;
    }

    form.action="instruction_ajax.php?oper=addinstruction";
    form.submit();
}


function focustopreview(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('preview').focus();
  }
}

function focustolocate(kevent)
{

  if(kevent.keyCode == 40)
  {
    document.getElementById('selectcompanyname').focus();
  }

}
function getsubcode(inputid,ajaxpage,resultid)    //view, hidden
{
    $(document).ready(function(){

        $('#'+inputid).keyup(function(event){
            event.preventDefault();
            search_ajax_way(inputid,ajaxpage);
        });

    });
}
function search_ajax_way(inputid,ajaxpage){
    $(".ac_results" ).show();
    var search_this=$('#'+inputid).val();
    $.get(ajaxpage, {searchit : search_this}, function(data){
        $(locatesearchid).html(data);
    })
}