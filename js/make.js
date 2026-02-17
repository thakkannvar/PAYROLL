function updatepage(str,fromFunction)
{

   if(fromFunction=='make_save')
   {
        if(str=='1')
        {
             alert("Record saved Successfully");
             group_clear();
             disableBtns();
        }
        else if(str=='2')
        {
             alert("Record could not be saved,Please try again");
        }
        else if(str=='3')
        {
             alert("Record already exists");
        }
   }
   if(fromFunction=='make_modify')
   {

        if(str=='1')
        {
             alert("Record Updated Successfully");
             group_clear();
             disableBtns();
        }
        else if(str==2)
        {
             alert("Record could not be Updated,Please try again");
        }
        else if(str=='3')
        {
             alert("Record already exists");
        }
   }
   if(fromFunction=='make_delete')
   {
        if(str=='1')
        {
             alert("Record Deleted Successfully");
             group_clear();
             disableBtns();
        }
        else if(str=='2')
        {
             alert("Record could not be Deleted,Please try again");
        }
   }

   if(fromFunction=='verifyuipw')
   {
     //alert(str);
     if(str==1)
     {

      document.getElementById("user_name").value="";
      document.getElementById("password").value="";
      document.getElementById("reason").value="";
      var modifybit=document.getElementById("modifyclkbit").value;
      var deletebit=document.getElementById("deleteclkbit").value;
      //alert(modifybit);
      //alert(deletebit);
      if(modifybit==1)
      {
            make_modify();
      }
      else if(deletebit==1)
      {
            make_delete();
      }

     }
     else
     {
       alert("You are not authorised to perform this operation");
       document.getElementById("user_name").value="";
       document.getElementById("password").value="";
       document.getElementById("reason").value="";
       document.getElementById("modifyclkbit").value=0;
       document.getElementById("deleteclkbit").value=0;
     }
   }
}
function load(inputid,ajaxpage,resultid)
{
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 260,
          		matchContains: true,
          		mustMatch: true,
          		selectFirst: false
          	});

          	$('#'+inputid).result(function(event, data, formatted) {
          	 document.getElementById(resultid).value=data;
             demo(resultid,data[1]);

          	});
    ;
}
function demo(resultid,data)
{
  if(resultid=='makeid')
  {
     document.getElementById(resultid).value=data;
  }
}


function make_save()
{
        var save_modifybit=document.getElementById("save_modifybit").value;
        if(save_modifybit==1)
        {
               var makename=document.getElementById('makename').value;
               if(makename!='')
               {
                  var url="makeAjax.php?oper=newsave&makename="+makename;
                  postRequest(url,"make_save");
               }
               else
               {
                 alert("GroupArea field is blank");
                  window.location.href="make.php";
               }

        }
        else if(save_modifybit==2)
        {
              var makeid=document.getElementById('makeid').value;
              if(makeid!=0)
              {
                   var makename=document.getElementById('inputIcon').value;
                   var makeid=document.getElementById('makeid').value;
                   var url="makeAjax.php?oper=modifysave&makename="+makename+"&makeid="+makeid;
                   postRequest(url,"make_modify");
              }
              else
              {
                   alert("The make entered doesnot exist");
                   make_search();
                   window.location.href="make.php";
              }
        }
}
function make_search()
{
  document.getElementById('save_modifybit').value=2;
   document.getElementById('makeid').value=0;
  document.getElementById('searchdiv').style.display="block";
  document.getElementById('newdiv').style.display="none";
  btnsearch();
}
function make_modify()
{
  btnmodify();
  document.getElementById('inputIcon').disabled=false;
}
function make_delete()
{
  var res=deleteConfirm();
  if(res==1)
  {
    var makeid=document.getElementById('makeid').value;
    var url="makeAjax.php?oper=delete&makeid="+makeid;
    postRequest(url,"make_delete");
  }
}
function make_clear()
{
    btnclear();
    document.getElementById('inputIcon').value="";
    document.getElementById('inputIcon').disabled=false;
    disableBtns();
}
function setmodifyclkbit()
{
  document.getElementById("modifyclkbit").value=1;
  document.getElementById("deleteclkbit").value=0;
  document.getElementById("user_name").value="";
  document.getElementById("password").value="";
  document.getElementById("reason").value="";
  document.getElementById("user_name").disabled=false;
  document.getElementById("reason").disabled=false;
  document.getElementById("user_name").focus();
}
function setdeleteclkbit()
{
  document.getElementById("deleteclkbit").value=1;
  document.getElementById("modifyclkbit").value=0;
  document.getElementById("user_name").value="";
  document.getElementById("password").value="";
  document.getElementById("reason").value="";
  document.getElementById("user_name").disabled=false;
  document.getElementById("reason").disabled=false;
  document.getElementById("user_name").focus();
}
function verifyuipw()
{
  var username=document.getElementById("user_name").value;
  var password=document.getElementById("password").value;
  var reason=document.getElementById("reason").value;
  if(username!="" && password!="" && reason!="")
  {
        var url="invoiceajax.php?oper=verifyuipw&username="+username+"&password="+password+"&reason="+reason;
        postRequest(url,"verifyuipw");
  }
  else
  {
         alert("Some fields are blank")
  }
}
