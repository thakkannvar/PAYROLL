/*var processbar= "<img src='img/ajax-loader.gif'>";*/
function postRequest(strURL, fromFunction) 
{
  //alert("fromFunction: "+fromFunction);
  var xmlHttp;
  //stopCount();
  //alert("hiii");

  if (window.XMLHttpRequest) {
    // Mozilla, Safari, ...
    var xmlHttp = new XMLHttpRequest();
  } else if (window.ActiveXObject) {// IE
    var xmlHttp = new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlHttp.open('POST', strURL, true);
  xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xmlHttp.onreadystatechange = function() {
    if (xmlHttp.readyState == 4) {
      updatepage(xmlHttp.responseText, fromFunction);
    }
  }
  xmlHttp.send(strURL);
}

function updatepage(str, fromFunction)
{
 
  if(fromFunction=="op")
  {
   // alert(str);
     document.getElementById('emps').innerHTML=str;
  }


  if(fromFunction=="mail")
  {

      
      document.getElementById('processBar').innerHTML=str;
      //alert(str);

  }


}
String.prototype.ReplaceAll = function(stringToFind,stringToReplace)
{

var temp = this;

var index = temp.indexOf(stringToFind);

while(index != -1)
{
temp = temp.replace(stringToFind,stringToReplace);
index = temp.indexOf(stringToFind);
}
return temp;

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

            $('#'+inputid).result(function(event, data, formatted) 
            {

              document.getElementById('emphideid').value=data[1];
            });

}

function viewreport(j)
{
      var all = document.getElementById('all').checked;
      var selected = document.getElementById('selectd1').checked;
      if(all == true)
      {
       flag=1;
       window.open("payslipmail_ajax.php?flag="+flag+"&empid="+0);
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

       window.open("payslipmail_ajax.php?flag="+flag+"&empid="+empid);
      }


       var row=document.getElementById('row').value;
       //alert(row);


       var i=0;
       for(i=0;i<row;i++)
       {

              if(document.getElementById('ch_'+i).checked==true)
              {
                     // alert('hii');
                      flag=0;
                    // document.getElementById('processBar').innerHTML=processbar;
                   
                    var eid=document.getElementById('id_'+i).innerHTML;
                  
                    var mail=document.getElementById('mail_'+i).innerHTML;

                  
                 window.open("payslipmailview_ajax.php?flag="+flag+"&eid="+eid);
                   //alert(url11);
                  // postRequest(url1,"mail");
                  /*document.getElementById('processBar').action="payslipmailview_ajax.php?flag="+flag+"&eid="+eid;
                  document.getElementById('processBar').target='_self';
                  document.getElementById('processBar').submit();*/
                  document.getElementById('ch_'+i).checked=false;

              }
        }

}

/*var checked_val = "null";
$(".no_option").on("click", function()
{
  if($(this).val() == checked_val)
  {
    $('input[name=allselect][value=null]').prop("checked",true);
    checked_val = "null";
  }
  else
  {
    checked_val = $(this).val();
  }
});

*/


function chkpreview(j)
{

    var row=document.getElementById('row').value;
    //alert(row);


       var i=0;
       for(i=0;i<row;i++)
       {

              if(document.getElementById('ch_'+i).checked==true)
              {
                     // alert('hii');
                    document.getElementById('processBar').innerHTML=processBar;
                   
                    var eid=document.getElementById('id_'+i).innerHTML;
                  
                    var mail=document.getElementById('mail_'+i).innerHTML;

                   //alert(mail);

                   mail = mail.ReplaceAll('@',"aaaatttt");
                   mail = mail.ReplaceAll('.','ddoott');
                   mail = mail.ReplaceAll('&','ampersand');
                   mail = mail.ReplaceAll(',','comma_akash');

                   // window.open("email/index.php/cpayslip/sendmail/"+eid+"/"+mail);
                   var url1="email/index.php/cpayslip/sendmail/"+eid+"/"+mail;
                   
                  alert(url1);
                    postRequest(url1,"mail");
                    document.getElementById('ch_'+i).checked=false;


              }
            if(i == row-1)
             {
              // alert(i);

             }

       }


}
function selectr()
{
  
   //alert("HIII");
    document.getElementById("eid").disabled = true;
  var aa=document.getElementById("etab").style.display = "block";
  alert(aa);
  var url="payslipmail_ajax.php?flag=3";
   
   postRequest(url,"op");
}
