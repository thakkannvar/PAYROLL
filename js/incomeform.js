//dropdown for branch name -incomeform.php
function loadbranch(inputid,ajaxpage,resultid)
{
 //document.getElementById('all').checked=false;
  //document.getElementById('indivisual_radio').checked=true;
              	$('#'+inputid).autocomplete(ajaxpage, {
          		width: 220,
          		matchContains: true,
          		mustMatch: true,
          		selectFirst: false
          	});
          	$('#'+inputid).result(function(event, data, formatted) {

              document.getElementById('branchname').value=data[1];
          	});
}
//when form loads first time textbox of indivual is defaultly disabled.if user checked indivisual checkbox.Text box is enabled.
function enable_branch()
{
  if(document.getElementById("indivisual_chkbox").checked==true)
  {
    document.getElementById("indivisual_textbox").disabled=false;

    document.getElementById("branch_name").value="";
    document.getElementById("branch_all").checked=false;
    document.getElementById("status").value="-1";
    document.getElementById("status_all").checked=false;

    document.getElementById("branch_name").disabled=true;
    document.getElementById("branch_all").disabled=true;
    document.getElementById("status").disabled=true;
    document.getElementById("status_all").disabled=true;
  }
  else
  {
    document.getElementById("branch_name").value="";
    document.getElementById("branch_all").checked=false;
    document.getElementById("status").value="-1";
    document.getElementById("status_all").checked=false;

    document.getElementById("indivisual_textbox").disabled=true;
    document.getElementById("branch_name").disabled=false;
    document.getElementById("branch_all").disabled=false;
    document.getElementById("status").disabled=false;
    document.getElementById("status_all").disabled=false;
  }
}
//Function from incomeform.php
function incomeform_report()
{
   var str="";
   //Indivisual
   if(document.getElementById("indivisual_chkbox").checked)
   {
     var indivisual=document.getElementById("indivisual_textbox").value;
     if(indivisual=="")
     {
       alert("Please select Indivisual name");
       return false;
     }
     indivisual=indivisual.split("-");   //just taking ID

     str=str+"&indivisual="+indivisual[0];
   }
   //TDS summary
   if(document.getElementById("tds_summary_chkbox").checked)
   {
     str=str+"&summary=true";
   }
   //Branch name

   if(document.getElementById("branch_name").disabled==false)
   {
      if(document.getElementById("branch_name").value!="")
      {
           var branch_name=document.getElementById("branch_name").value;
           str=str+"&branch_name="+branch_name;
      }
   }


   

   if(document.getElementById("branch_all").checked)
   {
     str=str+"&branch_all=true";
   }
   if(document.getElementById("status").disabled==false)
   {
      if(document.getElementById("status").value!="-1")
      {
           var status=document.getElementById("status").value;
           str=str+"&status="+status;
      }
   }
   if(document.getElementById("status_all").checked)
   {
     str=str+"&status_all=true";
   }

   if(document.getElementById('month1').checked==true)
   {
     var cdate=document.getElementById("cdate").value;

     /*var data=cdate.split("-");
     var newdate=data[0]+"/"+data[2]+"/"+data[1];*/
     
     str=str+"&cdate="+cdate;
     window.open("incomeformajax_month.php?oper=reports"+str);
   }
   else
   {
     window.open("incomeformajax.php?oper=reports"+str);
   }
   
}


function branch_all_fun()
{
    if(document.getElementById("branch_all").checked)
    {
        document.getElementById("branch_name").value='';
        document.getElementById("branch_name").disabled=true;
    }
    else
    {
        document.getElementById("branch_name").disabled=false;
    }
}
function status_all_fun()
{
    if(document.getElementById("status_all").checked)
    {
        document.getElementById("status").value="-1";
        document.getElementById("status").disabled=true;
    }
    else
    {
        document.getElementById("status").disabled=false;
    }
}