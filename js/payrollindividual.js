function editdetails()
{
  var employeeid=document.getElementById("selectcompanyname").value;
 //window.location.href="leaveregister_individual_ajax.php";
 window.open('payrollindividualajax.php?oper=editdetails&employeeid='+employeeid);
}

function saveclick()
{
  var basicsal=document.getElementById("basicsal").value;
  var sbasic=document.getElementById("sbasic").value;
  var exgratia=document.getElementById("exgratia").value;
  var bonus=document.getElementById("bonus").value;
  var allowances=document.getElementById("allowances").value;
  var conallow=document.getElementById("conallow").value;
  var medallowselect=document.getElementById("medallowselect").value;
  var medallow=document.getElementById("medallow").value;
  var attachbills=document.getElementById("attachbills").value;
  var annualvalue=document.getElementById("annualvalue").value;
  var housingloan=document.getElementById("housingloan").value;
  var cortax=document.getElementById("cortax").value;
  var infrmint=document.getElementById("infrmint").value;
  var less=document.getElementById("less").value;
  var proftax1=document.getElementById("proftax1").value;
  var profund=document.getElementById("profund").value;
  var licprem=document.getElementById("licprem").value;
  var tata=document.getElementById("tata").value;
  var licfund=document.getElementById("licfund").value;
  var paychild=document.getElementById("paychild").value;
  var repayloan=document.getElementById("repayloan").value;
  var medinsu1=document.getElementById("medinsu1").value;
  var medinsu2=document.getElementById("medinsu2").value;
  var houseloan1=document.getElementById("houseloan1").value;
  var deductincome=document.getElementById("deductincome").value;
  var taxpaid=document.getElementById("taxpaid").value;
  var empid=document.getElementById("empid").value;
  var empname=document.getElementById("empname").value;

  if(sbasic=="")
  {
    alert("Enter the LEAVE ENCASHMENT");
    document.getElementById("sbasic").focus();
    return false;
  }
  if(exgratia=="")
  {
    alert("Enter the EXGRATIA");
    document.getElementById("exgratia").focus();
    return false;
  }
  if(bonus=="")
  {
    alert("Enter the Bonus");
    document.getElementById("bonus").focus();
    return false;
  }
  if(conallow=="")
  {
    alert("Enter the Conveyance Allowance");
    document.getElementById("conallow").focus();
    return false;
  }
  if(medallowselect=='-1')
  {
    alert("Select the Medical allowance");
    document.getElementById("medallowselect").focus();
    return false;
  }
  if(medallow=="")
  {
    alert("Enter the Medical allowance");
    document.getElementById("medallow").focus();
    return false;
  }
  if(attachbills=="")
  {
    alert("Enter the Attach Bills");
    document.getElementById("attachbills").focus();
    return false;
  }
  if(annualvalue=="")
  {
    alert("Enter the Annual Value");
    document.getElementById("annualvalue").focus();
    return false;
  }
  if(housingloan=="")
  {
    alert("Enter the Interest on Housing Loan");
    document.getElementById("housingloan").focus();
    return false;
  }
  if(cortax=="")
  {
    alert("Enter the Corporation Tax");
    document.getElementById("cortax").focus();
    return false;
  }
  if(infrmint=="")
  {
    alert("Enter the Income from Interest");
    document.getElementById("infrmint").focus();
    return false;
  }
  if(less=="")
  {
    alert("Enter the Less");
    document.getElementById("less").focus();
    return false;
  }
  if(tata=="")
  {
    alert("Enter the Tata AIG Invest Assure");
    document.getElementById("tata").focus();
    return false;
  }
  if(licfund=="")
  {
    alert("Enter the LIC Mutual Fund");
    document.getElementById("licfund").focus();
    return false;
  }
  if(paychild=="")
  {
    alert("Enter the Payment of tutuion fees of childrens");
    document.getElementById("paychild").focus();
    return false;
  }
  if(repayloan=="")
  {
    alert("Enter the Repayment of Principal amount of Housing Loan SCB");
    document.getElementById("repayloan").focus();
    return false;
  }
  if(medinsu1=="")
  {
    alert("Enter the Mediclaim Insurance Premium");
    document.getElementById("medinsu1").focus();
    return false;
  }
  if(medinsu2=="")
  {
    alert("Enter the Mediclaim Insurance Premium");
    document.getElementById("medinsu2").focus();
    return false;
  }
  if(houseloan1=="")
  {
    alert("Enter the Housing Loan Interest SCB");
    document.getElementById("houseloan1").focus();
    return false;
  }
  if(deductincome=="")
  {
    alert("Enter the Deduct first from income");
    document.getElementById("deductincome").focus();
    return false;
  }
  if(taxpaid=="")
  {
    alert("Enter the INCOME TAX PAID");
    document.getElementById("taxpaid").focus();
    return false;
  }
  //alert('payrollindividualajax1.php?oper=saveclick&basicsal='+basicsal+'&sbasic='+sbasic+'&exgratia='+exgratia+'&bonus='+bonus+'&allowances='+allowances+'&conallow='+conallow+'&medallowselect='+medallowselect+'&medallow='+medallow+'&attachbills='+attachbills+'&annualvalue='+annualvalue+'&cortax='+cortax+'&infrmint='+infrmint+'&less='+less+'&proftax1='+proftax1+'&profund='+profund+'&licprem='+licprem+'&tata='+tata+'&licfund='+licfund+'&paychild='+paychild+'&repayloan='+repayloan+'&medinsu1='+medinsu1+'&medinsu2='+medinsu2+'&houseloan1='+houseloan1+'&deductincome='+deductincome+'&taxpaid='+taxpaid);
 window.open('payrollindividualajax1.php?oper=saveclick&basicsal='+basicsal+'&empid='+empid+'&empname='+empname+'&sbasic='+sbasic+'&exgratia='+exgratia+'&bonus='+bonus+'&allowances='+allowances+'&conallow='+conallow+'&medallowselect='+medallowselect+'&medallow='+medallow+'&attachbills='+attachbills+'&annualvalue='+annualvalue+'&housingloan='+housingloan+'&cortax='+cortax+'&infrmint='+infrmint+'&less='+less+'&proftax1='+proftax1+'&profund='+profund+'&licprem='+licprem+'&tata='+tata+'&licfund='+licfund+'&paychild='+paychild+'&repayloan='+repayloan+'&medinsu1='+medinsu1+'&medinsu2='+medinsu2+'&houseloan1='+houseloan1+'&deductincome='+deductincome+'&taxpaid='+taxpaid);
 window.close();
}
