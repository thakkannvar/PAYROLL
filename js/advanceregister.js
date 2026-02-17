//vaibhav starts 19/8/2014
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

function setrow(val)
{
  //alert(val);
  document.getElementById("hid_row").value=val;
}

function getvoucherno(inputid,ajaxpage,resultid,val)
{

        var name = document.getElementById(val).value;

              	$('#'+inputid).autocomplete(ajaxpage+"&name="+name, {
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
     var url="advanceregister_ajax.php?&oper=getdetails&voucherno="+voucherno;
      //alert(url);
      postRequest1(url,"getdetails");
}


var processbar= "<img src='img/arrow.png'>";
function formSubmit()
{
 document.getElementById("formadvid").submit();
}
/*function onfocusrow(i,num,kevent)
{
   if(kevent.keyCode == 40 || kevent.keyCode == 38)
   {
          for(var k=1;k <= num;k++)
          {
           if(k==i)
           {
                document.getElementById('arrow'+k).innerHTML=processbar;
           }
           else
           {
                document.getElementById('arrow'+k).innerHTML="";
           }

          }
   }
}*/

function deductionmove(i,kevent)
{
   //this.select();
   //move to left
   if(kevent.keyCode == 37)
   {
         //kevent.keyCode = 13;
         //document.getElementById("textopnbal_"+i).focus();
          document.getElementById("textopnbal_"+i).select();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i++;
        document.getElementById('arrow'+i).innerHTML=processbar;
        //document.getElementById('textdeduction_'+i).focus();
        document.getElementById('textdeduction_'+i).select();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i--;
        document.getElementById('arrow'+i).innerHTML=processbar;
        //document.getElementById('textdeduction_'+i).focus();
        document.getElementById('textdeduction_'+i).select();
   }
   if(kevent.keyCode == 13)
   {
       document.getElementById('textdeduction_'+i).select();
   }
}
function opnbalmove(i,kevent)
{
   //move to left
   if(kevent.keyCode == 37)
   {
          document.getElementById('textname_'+i).focus();
   }
    //move to right
   if(kevent.keyCode == 39)
   {
       document.getElementById('textdeduction_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i++;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textopnbal_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i--;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textopnbal_'+i).focus();
   }
   if(kevent.keyCode == 13)
   {
       document.getElementById('textopnbal_'+i).select();
   }
}
function namemove(i,kevent)
{
   //move to left
   if(kevent.keyCode == 37)
   {
          document.getElementById('textempid_'+i).focus();
   }
    //move to right
   if(kevent.keyCode == 39)
   {
       document.getElementById('textopnbal_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i++;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textname_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i--;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textname_'+i).focus();
   }
}
function empidmove(i,kevent)
{
    //move to right
   if(kevent.keyCode == 39)
   {
       document.getElementById('textname_'+i).focus();
   }
    //move to down
   if(kevent.keyCode == 40)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i++;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textempid_'+i).focus();
   }
    //move to up
   if(kevent.keyCode == 38)
   {
        document.getElementById('arrow'+i).innerHTML="";
          i--;
        document.getElementById('arrow'+i).innerHTML=processbar;
          document.getElementById('textempid_'+i).focus();
   }
}


function updatepage(str,fromFunction)
{

    if(fromFunction=="getdetails")
    {
        val=document.getElementById("hid_row").value;
        fields=str.split("--");
      document.getElementById('advamount_'+val).value=fields[0];
      document.getElementById('textmdeduction_'+val).value=fields[1];

    }


}