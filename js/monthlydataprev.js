function setmonthdata()
{
     var pertemp=document.getElementById('pertemp').value;
     if(pertemp=="p" || pertemp=="P" || pertemp=="t" || pertemp=="T")
     {
      window.location.href="monthlydata.php?&pertemp="+pertemp;
     }
    else
    {
     alert("Please enter P or T");
     document.getElementById('pertemp').value="";
     document.getElementById('pertemp').focus();
     return false;
    }
}