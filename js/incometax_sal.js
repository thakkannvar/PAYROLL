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
      if(inputid=="emp")
      {
        $('#emp').val(data[0]);
        $('#emp_id').val(data[1]);
      }

  });
}

function viewreprot()
{
  var emp=document.getElementById('emp').value;
  var emp_id=document.getElementById('emp_id').value;
  var year=document.getElementById('year').value;

  var individual=document.getElementById('individual');
  var women=document.getElementById('women');
  var senior=document.getElementById('senior');
  var grpname="";
  if(individual.checked==true)
  {
     grpname=individual.value;
  }
  else if(women.checked==true)
  {
     grpname=women.value;
  }
  else if(senior.checked==true)
  {
     grpname=senior.value;
  }

  if(emp == "")
  {
    alert("Please select the Employee");
    return false;
  }
  if(year == "")
  {
    alert("Please select the Employee");
    return false;
  }                                                  

 window.open("incometax_sal_ajax.php?oper=viewreprot&emp="+emp+"&year="+year+"&emp_id="+emp_id+"&grpname="+grpname);
}
function ValidateAlpha(evt)
{
    var keyCode = (evt.which) ? evt.which : evt.keyCode;
    if ((keyCode < 65 || keyCode > 90) && (keyCode > 31 && (keyCode < 48 || keyCode > 57)) && keyCode != 32 && keyCode!=8 && keyCode!=6 && keyCode!=9 && keyCode!=46 )
    {
        return false;
    }
    return true;
}
function calincome()
{
  var basic=parseFloat(document.getElementById("basic").value);
  var leaveencash=parseFloat(document.getElementById("leaveencash").value);
  var bonus=parseFloat(document.getElementById("bonus").value);

  if(isNaN(basic))
  {
    basic=0;
  }
  if(isNaN(leaveencash))
  {
    leaveencash=0;
  }
  if(isNaN(bonus))
  {
    bonus=0;
  }
  var income=basic+leaveencash+bonus;
  document.getElementById("income").value=income.toFixed(2);

  var allownaces2=parseFloat(document.getElementById("allownaces2").value);
  var conveyallownace=parseFloat(document.getElementById("conveyallownace").value);

  if(isNaN(allownaces2))
  {
    allownaces2=0;
  }
  if(isNaN(conveyallownace))
  {
    conveyallownace=0;
  }
  var yes=document.getElementById("yes");
  var no=document.getElementById("no");
  var medallownace=0;
  if(yes.checked==true)
  {
     if(allownaces2 > conveyallownace)
     {
       if(allownaces2 < basic)
       {
         medallownace=allownaces2-conveyallownace;
       }
       else
       {
         medallownace=15000;
       }
     }
  }
  var allownaces=allownaces2-conveyallownace-medallownace;

  document.getElementById("medallownace").value=medallownace.toFixed(2);

  document.getElementById("allownaces").value=allownaces.toFixed(2);

  var incomefromint=parseFloat(document.getElementById("incomefromint").value);
  var less=parseFloat(document.getElementById("less").value);
  if(isNaN(incomefromint))
  {
    incomefromint=0;
  }
  if(isNaN(less))
  {
    less=0;
  }
  var otherincome=incomefromint-less;
  document.getElementById("otherincome").value=otherincome.toFixed(2);

  var grossincome=income+allownaces+otherincome;
  grossincome=parseFloat(grossincome);
  document.getElementById("grossincome").value=grossincome.toFixed(2);

  var providentfund=parseFloat(document.getElementById("providentfund").value);
  var licpremium=parseFloat(document.getElementById("licpremium").value);
  var tataaig=parseFloat(document.getElementById("tataaig").value);
  var donation=parseFloat(document.getElementById("donation").value);
  var tutionfees=parseFloat(document.getElementById("tutionfees").value);
  var housingloan=parseFloat(document.getElementById("housingloan").value);
  if(isNaN(providentfund))
  {
    providentfund=0;
  }
  if(isNaN(licpremium))
  {
    licpremium=0;
  }
  if(isNaN(tataaig))
  {
    tataaig=0;
  }
  if(isNaN(donation))
  {
    donation=0;
  }
  if(isNaN(tutionfees))
  {
    tutionfees=0;
  }
  if(isNaN(housingloan))
  {
    housingloan=0;
  }
  var totalus80c=providentfund+licpremium+tataaig+donation+tutionfees+housingloan;
  if(totalus80c <=150000)
  {
     document.getElementById("totalus80c").value=totalus80c.toFixed(2);
  }
  else
  {
    document.getElementById("totalus80c").value=150000;
    totalus80c=150000;
  }

  var mediclaimip=parseFloat(document.getElementById("mediclaimip").value);
  if(isNaN(mediclaimip))
  {
    mediclaimip=0;
  }
  var grpname=document.getElementById("grpname").value;
  //alert(grpname);
  if(grpname=="Under Senior Citizens")
  {
     if(mediclaimip>15000)
     {
       alert("Maximum Rs.15,000 for senior citizens");
       document.getElementById("mediclaimip").value=15000;
       mediclaimip=15000;
     }
  }
  else
  {
     if(mediclaimip>10000)
     {
       alert("Maximum Rs.10,000 for Others");
       document.getElementById("mediclaimip").value=10000;
       mediclaimip=10000;
     }
  }

  var professionaltax1=parseFloat(document.getElementById("professionaltax1").value);
  if(isNaN(professionaltax1))
  {
    professionaltax1=0;
  }

  var professionaltax2=parseFloat(professionaltax1);
  document.getElementById("professionaltax2").value=professionaltax2.toFixed(2);

  var houseloanint=parseFloat(document.getElementById("houseloanint").value);
  if(isNaN(professionaltax2))
  {
    professionaltax2=0;
  }
  if(isNaN(houseloanint))
  {
    houseloanint=0;
  }
  //alert(typeof(professionaltax2));
  var totalincome=((grossincome)-(professionaltax2+mediclaimip+totalus80c+houseloanint));
  document.getElementById("totalincome").value=totalincome.toFixed(2);

  var deductincome=parseFloat(document.getElementById("deductincome").value);
  if(isNaN(deductincome))
  {
    deductincome=0;
  }
  var nettaxablei=0;
  if(totalincome > deductincome)
  {
     nettaxablei=totalincome-deductincome;
  }
  document.getElementById("nettaxablei").value=nettaxablei.toFixed(2);

  var itper1=parseFloat(document.getElementById("itper1").value);
  var itper2=parseFloat(document.getElementById("itper2").value);
  var itper3=parseFloat(document.getElementById("itper3").value);
  var it1=0;
  var it2=0;
  var it3=0;
  if(isNaN(itper1))
  {
    itper1=0;
  }
  if(isNaN(itper2))
  {
    itper2=0;
  }
  if(isNaN(itper3))
  {
    itper3=0;
  }

  if(nettaxablei >= 300000)
  {
    it1=300000;
  }
  else
  {
    it1=nettaxablei;
  }

  if(nettaxablei >= 1000000)
  {
    it2=1000000;
  }
  else
  {
    it2=nettaxablei-it1;
  }

  if(nettaxablei >= 1000000)
  {
    it3=1000000;
  }
  else
  {
    it3=nettaxablei-it1-it2;
  }

  it1=parseFloat(it1);
  it2=parseFloat(it2);
  it3=parseFloat(it3);

  var next10=itper1*it1/100;
  var next20=itper2*it2/100;
  var balance30=itper3*it3/100;

//  next10=next10.toFixed(2);
//  next20=next20.toFixed(2);
//  balance30=balance30.toFixed(2);

  document.getElementById("it1").value=it1.toFixed(2);
  document.getElementById("it2").value=it2.toFixed(2);
  document.getElementById("it3").value=it3.toFixed(2);

  document.getElementById("next10").value=next10.toFixed(2);
  document.getElementById("next20").value=next20.toFixed(2);
  document.getElementById("balance30").value=balance30.toFixed(2);

  var incometax=0;
  incometax=next10+next20+balance30;
  incometax=parseFloat(incometax);
  document.getElementById("incometax").value=incometax.toFixed(2);

  var surcharge=0;
  if(totalincome>=1000000)
  {
    surcharge=(surcharge*10/100);
  }
  surcharge=parseFloat(surcharge);
  document.getElementById("surcharge").value=surcharge.toFixed(2);

  var itsurcharge=incometax+surcharge;
  itsurcharge=parseFloat(itsurcharge);
  document.getElementById("itsurcharge").value=itsurcharge.toFixed(2);

  var deductable87a=0;

  if(itsurcharge >= 2000)
  {
     deductable87a=2000
  }
  else
  {
     deductable87a=itsurcharge;
  }
  deductable87a=parseFloat(deductable87a);
  document.getElementById("deductable87a").value=deductable87a.toFixed(2);

  var netincometax=deductable87a-itsurcharge;
  netincometax=parseFloat(netincometax);
  document.getElementById("netincometax").value=netincometax.toFixed(2);

  var educationcess=netincometax*2/100;
  educationcess=parseFloat(educationcess);
  document.getElementById("educationcess").value=educationcess.toFixed(2);

  var highereducess=netincometax*1/100;
  highereducess=parseFloat(highereducess);
  document.getElementById("highereducess").value=highereducess.toFixed(2);

  var nettaxpay=netincometax+educationcess+highereducess;
  nettaxpay=parseFloat(nettaxpay);
  document.getElementById("nettaxpay").value=nettaxpay.toFixed(2);

  var itpaid=parseFloat(document.getElementById("itpaid").value);
  if(isNaN(itpaid))
  {
    itpaid=0;
  }

  var balance=nettaxpay+itpaid;
  balance=parseFloat(balance);
  document.getElementById("balance").value=balance.toFixed(2);

}
function savetds()
{
  document.getElementById("form1").action="incometax_sal_ajax2.php";
  document.getElementById("form1").submit();
}
