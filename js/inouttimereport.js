function loadempname(inputid,ajaxpage,resultid)
{
    
    //alert("aaa");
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
}

function viewreport()
{
 var selectcompanyname = document.getElementById('selectcompanyname').value;
 var emp=document.getElementById("name").value;
 var branch=document.getElementById("branch").value;
 var empid= document.getElementById('emphiddenid').value;
 //alert(empid);
 window.open("inouttimereport_ajax.php?oper=viewdetails&empid="+empid+"&emp="+emp+"&branch="+branch);

}
function setfield(employeeid)
{
document.getElementById('emphiddenid').value=employeeid;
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