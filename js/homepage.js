function focustobutton2(kevent)
{
    //move to up
   if(kevent.keyCode == 38)
   {
     document.getElementById('button1').focus();
   }
   //move to down
   else if(kevent.keyCode == 40)
   {
     document.getElementById('button3').focus();
   }
}
function focustobutton1(kevent)
{
    //move to down
   if(kevent.keyCode == 40)
   {
     document.getElementById('button2').focus();
   }
}
function focustobutton3(kevent)
{
    //move to up
   if(kevent.keyCode == 38)
   {
     document.getElementById('button2').focus();
   }
   //move to down
   else if(kevent.keyCode == 40)
   {
     document.getElementById('button4').focus();
   }
}
function focustobutton4(kevent)
{
    //move to up
   if(kevent.keyCode == 38)
   {
     document.getElementById('button3').focus();
   }
   //move to down
   else if(kevent.keyCode == 40)
   {
     document.getElementById('button5').focus();
   }
}
function focustobutton5(kevent)
{
    //move to up
   if(kevent.keyCode == 38)
   {
     document.getElementById('button4').focus();
   }
}