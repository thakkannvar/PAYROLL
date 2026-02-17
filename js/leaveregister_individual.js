function setfield(employeeid)
{
 document.getElementById('emphiddenid').value=employeeid;
}
function editdetails()
{
  var selectcompanyname=document.getElementById('selectcompanyname').value;
  //alert(selectcompanyname);
  if(selectcompanyname == "")
  {
      alert("Please select the Employee");
      return false;
  }
 var employeeid= document.getElementById('emphiddenid').value;
 //alert(employeeid);
 //window.location.href="leaveregister_individual_ajax.php";
 window.open("leaveregister_individual_ajax.php?oper=previewdetails&employeeid="+selectcompanyname);
}

function focustolocate(kevent)
{
  
  if(kevent.keyCode == 40)
  {
    document.getElementById('selectcompanyname').focus();
  }

}
function focustopreview(kevent)
{

  if(kevent.keyCode == 13)
  {
    document.getElementById('preview').focus();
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