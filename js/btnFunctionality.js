/* Coded by Akshatha Rai
   Date : 2-10-2013
   Generic function defined used in all the files
*/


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

function dropdown(inputid,divid,ajaxpage,oper,data)
{

        var p = -1; //INTIAL VARIABLE UNTIL 'KEYUP/DOWN' IS PRESSED IN THE <input> TAG


        $(function()
          {
            $(this).children('button').prop('disabled', true);
            $('#'+inputid).keyup(function(e)
                            {
                                e.preventDefault(); //PREVENTS DEFAULT 'keyup' and 'keydown' FUNCTIONS
                                var str = $(this).val(); //QUERY
                                var l = $('.item').length; //NUMBERS TOP RESULTS
                                //IF QUERY IS NOT EMPTY
                                if(str)
                                {
                                    $('#'+divid).show();
                                    //IF 'ENTER' AND 'KEYUP/DOWN' ARE NOT PRESSED, REFRESH RESULTS
                                    if(e.keyCode!=38&&e.keyCode!=40&&e.keyCode!=13)
                                    {
                                        p = -1;
                                        $.get(ajaxpage+'?oper='+oper+'&q='+str+'&data='+data, function(data)
                                        {
                                            $('#'+divid).html(data); //DISPLAYS RIGHTS UNDER <input> TAG
                                        });
                                    }
                                    //HIGHLIGHTS THE PREVIOUS RESULT
                                    if(e.keyCode==38)
                                    {
                                        if(p>0)
                                        {
                                            p--;
                                        }
                                        else
                                        {
                                            p = l-1;
                                        }
                                        //FILLS THE HIGHLIGHTED VALUE OF DIV IN THE INPUT
                                        var res = $('.item:eq('+p+')').text();
                                         r1=res.split("$--$");
                                        $('#'+inputid).val(r1[0]);


                                    }
                                    //HIGHLIGHTS THE NEXT RESULT
                                    if(e.keyCode==40)
                                    {
                                        if(p<l-1)
                                        {
                                            p++;
                                        }
                                        else
                                        {
                                            p = 0;
                                        }
                                        //FILLS THE HIGHLIGHTED VALUE OF DIV IN THE INPUT
                                        var res = $('.item:eq('+p+')').text();     // a
                                          r1=res.split("$--$");
                                        $('#'+inputid).val(r1[0]);


                                    }
                                    //CSS HIGHLIGHTS THE SELECTED RESULT
                                    $('.item').css({'background':'#F0F0F0'});
                                    $('.item:eq('+p+')').css({'background':'#cccccc'});
                                    /*$('.item:eq('+p+')').css({'height':'19px'});  */

                                    //IF 'ENTER' IS PRESSED, PAGE WILL REDIRECT TO THE LINK OF HIGHLIGHTED RESULT
                                    //var k = $('.item:eq('+p+') a').attr('href');

                                    if(e.keyCode==13)
                                    {
                                          var dropdowndata= $('.item:eq('+p+')').text();
                                          /*var id= $('#h1:eq('+p+')').text();*/
                                          //var acid= $('.item:eq('+p+')').id();
                                          addfunc(dropdowndata,inputid,divid);
                                    }

                                }
                                else
                                {
                                    $('#'+divid).hide(); //HIDES RESULTS IF QUERY IS EMPTY
                                }
                            }).blur(function()
                                {
                                //IF <input> IS NOT FOCUSED, THE RESULTS BECOME HIDDEN
                                $('body').click(function(){
                                $('#'+divid).hide();
                                });
                                }).focus(function(e){
                                //IF <input> IS FOCUSED, THE RESULTS REAPPEAR, ONLY IF QUERY IS NOT EMPTY
                                e.preventDefault();
                        $('body').click(function(){
                        var str = $('#'+inputid).val();
                        if(str)
                        {
                       /* $('#'+divid).show();    */
                        }
                });
            });
        });
}

function btnnew()
{
  // enabled buttons
   document.getElementById("save").className="btn btn-primary";
   document.getElementById("clear").className="btn btn-primary";
   document.getElementById("close").className="btn btn-primary";

  // disabled buttons
   document.getElementById("modify").className="btn";
   document.getElementById("delete").className="btn";
   document.getElementById("new").className="btn";
   document.getElementById("search").className="btn";

   document.getElementById("save_modifybit").value=1;

   enableBtns();// function to enable ui elements

}

function btnclear()
{
  // enabled buttons
   document.getElementById("new").className="btn btn-primary";
   document.getElementById("search").className="btn btn-primary";
   document.getElementById("clear").className="btn btn-primary";
   document.getElementById("close").className="btn btn-primary";

  // disabled buttons
   document.getElementById("save").className="btn";
   document.getElementById("modify").className="btn";
   document.getElementById("delete").className="btn";

   document.getElementById("save_modifybit").value=1;

    document.getElementById('searchdiv').style.display="none";
    document.getElementById('newdiv').style.display="block";

  var arrtextbox=document.getElementsByTagName("input");
   //alert(arrtextbox.length);
   for(var i=0;i<arrtextbox.length;i++)
   {
     if(arrtextbox[i].type=="text")
     {
       arrtextbox[i].value="";
     }
     if(arrtextbox[i].type=="checkbox" || arrtextbox[i].type=="radio")
     {
       if(arrtextbox[i].checked)
       {
         arrtextbox[i].checked=false;
       }
     }
   }

   var arrtextbox=document.getElementsByTagName("select");
   for(var i=0;i<arrtextbox.length;i++)
   {
       arrtextbox[i].value=-1;
   }
}

function btnsearch()
{

  // enabled buttons and text box
   document.getElementById("modify").className="btn btn-primary";
   document.getElementById("delete").className="btn btn-primary";
   document.getElementById("clear").className="btn btn-primary";
   document.getElementById("close").className="btn btn-primary";

   document.getElementById("inputIcon").disabled=false;

  // disabled buttons
   document.getElementById("search").className="btn";
   document.getElementById("new").className="btn";
   document.getElementById("save").className="btn";
}

function btnmodify()
{
  // enabled buttons
   document.getElementById("save").className="btn btn-primary";
   document.getElementById("clear").className="btn btn-primary";
   document.getElementById("close").className="btn btn-primary";

  // disabled buttons
   document.getElementById("modify").className="btn";
   document.getElementById("delete").className="btn";
   document.getElementById("new").className="btn";
   document.getElementById("search").className="btn";

   enableBtns();//code to enable ui elements
}
function deleteConfirm()
{
  var r=confirm("Do you wish to delete the record");
  if(r==true)
  {
    return 1;
  }
  else
  {
    return 2;
  }
}
function enableBtns()
{
   var arrtextbox=document.getElementsByTagName("input");
   for(var i=0;i<arrtextbox.length;i++)
   {
     if(arrtextbox[i].type=="text" || arrtextbox[i].type=="checkbox" || arrtextbox[i].type=="radio")
     {
       arrtextbox[i].disabled=false;
     }
   }

   var arrselectbox=document.getElementsByTagName("select");
   for(var i=0;i<arrselectbox.length;i++)
   {
       arrselectbox[i].disabled=false;
   }

}
function disableBtns()
{
   var arrtextbox=document.getElementsByTagName("input");
   for(var i=0;i<arrtextbox.length;i++)
   {
     if(arrtextbox[i].type=="text" || arrtextbox[i].type=="checkbox" || arrtextbox[i].type=="radio")
     {
       arrtextbox[i].disabled=true;
     }
   }

   var arrselectbox=document.getElementsByTagName("select");
   for(var i=0;i<arrselectbox.length;i++)
   {
       arrselectbox[i].disabled=true;
   }
}



