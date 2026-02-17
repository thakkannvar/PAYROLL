function setfield(employeeid)
{
 document.getElementById('emphiddenid').value=employeeid;
}
function viewreport()
{
 var selectcompanyname = document.getElementById('selectcompanyname').value;
    if(selectcompanyname == "")
    {
        alert("Please select the Employee");
        return false;
    }
 var empid= document.getElementById('emphiddenid').value;
 window.open("ltregister_ajax.php?oper=viewdetails&empid="+empid);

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
    document.getElementById('view').focus();
    }
}