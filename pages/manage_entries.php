<?php

include'../includes/connection.php';
include'../includes/sidebar.php';

?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
 
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css"/>


<style >
  input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
 
/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
  .row{
    margin-top:40px;
    padding: 0 10px;
}

.clickable{
    cursor: pointer;   
}

.panel-heading span {
  margin-top: -20px;
  font-size: 15px;
}
@media only screen and (max-width: 500px) {
  .down {
    margin-top: 2px !important;
  }
}
</style>
</head>
<?php 


?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
      <div class="row" style="margin-top:-10px">
    <div class=" col-lg-6 col-md-6" style=" margin-left: -13px">
          <a href="day_book.php" class="btn zoom" name="done" style="width:150px; margin-bottom: 10px; background-color: #4e73df; color:white;"> <b>Day Book</b></a>
    
     
          <a href="accounts_ledger.php" style="text-decoration: none; "><button class="btn zoom" name="done" style="width:150px; margin-bottom: 10px; background-color: #4e73df;color:white"><i class=""></i> <b>Ledger</b></button></a>
        
        </div>
</div>
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Day Book Entries</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 
            $dates = date("Y-m-d");
        
          $query = "SELECT * FROM day_book WHERE e_date='$dates' AND list_hint!='Opening Balance' ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $count= 1;
            
                        ?>
         <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black;">
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Date</th> 
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Entry #.</th>
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Name</th>
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Amount</th>
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Status</th>
                <th style="border: 1px solid black; width: 30%; background-color: #4e73df; color:white">Reason</th>
                <th style="border: 1px solid black; width: 15%; background-color: #4e73df; color:white">Action</th>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            while($row = $exe->fetch_assoc())
            {
                
         ?>
                     <tr style="border: 1px solid black;">
                <td style="border: 1px solid black;"><?php echo $row['e_date']; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['id']; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['name'].' ('.$row['code'].')'; ?></td>
                <td style="border: 1px solid black;"><?php echo $row['amount'] .' Rs/-'; ?></td>
                <td style="border: 1px solid black;"><?php if($row['list_hint'] == 'credit')
                {
                    echo "Receive";
                }
                else
                {
                    echo "Pay";
                }
                ?></td>
                <td style="border: 1px solid black;"><?php echo $row['reason']; ?></td>
                 <td style="border: 1px solid black; padding-top: 15px; color:black">
                     <i title="Edit Entry" onclick="edit_entry(<?php echo $row['id']; ?>)" class="fa fa-pencil" style="font-size:20px; color:black"></i>
                      <i title="Delete Entry" onclick="delete_entry(<?php echo $row['id']; ?>)" class="fa fa-trash" style="font-size:20px;margin-left:5px; color:black"></i> 
                </td
            </tr>
         
         <?php
      } 
}

else
{
  echo "<center><h5>No Entries Found...</h5></center>";
}



      ?>
        </tbody>
   
    </table>
      
      </div>
  </div>
 
    
      </div>
  

  </div>
    <div class="modal fade" id="del_modal_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><p style="color: black">Ready To Delete Entry?</p></h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><p style="color: black"></p>Are You Sure To Want To Delete This Entry?</p></div>
        <input type="hidden" id="del_ent_id" name="del_ent_id" />
         <div class="modal-footer">
          <button class="btn" type="button" data-dismiss="modal">Cancel</button>
          <button class="btn" style="background-color: #4e73df; color: white" onclick="delete_entry_record()" ><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><p style="color: black">Edit Entry Information</p></h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><p style="color: black">
            
          <div style="text-align:center; color:green; font-weight: bold" id="entry_success"></div>
          <div style="text-align:center; color:red; font-weight: bold" id="entry_failure"></div>
          <form class="form-inline">
            <div class="col-md-12 col-lg-12" style="margin-left:-20px;  margin-top:-20px;margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Date:</b>
                <input class="form-control col-lg-8 col-md-8" type="date" name="entry_date" id="entry_date" placeholder="Entry Date" />
              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-20px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Amount :</b>

                <input class="form-control col-lg-8 col-md-8" type="text" name="entry_amount" id="entry_amount" placeholder="Entry Amount" />

              </div>
            </div>
            <div class="col-md-12 col-lg-12" style="margin-left:-20px;  margin-bottom: 10px">
              <div class="form-group">
                <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold; color:black">Reason :</b>

                <textarea class="form-control col-lg-8 col-md-8"  name="entry_reason" id="entry_reason" placeholder="Entry reason" ></textarea>

              </div>
            </div>
            <input class="form-control col-lg-8 col-md-8" type="hidden" name="entry_id" id="entry_id" />
          </form>
          <button type="button" onclick="update_entry();" class="btn btn-block " style="color:white; background-color: #4e73df;"><b>Update</b></button>
        
        </div>
 
      </div>
    </div>
  </div>
<?php
include'../includes/footer.php';
?>
  <!--   Core JS Files   -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.3.1/js/dataTables.fixedHeader.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function() {

      $('#example1').DataTable({
        "ordering": false,
        fixedHeader: {
            header:true},
        responsive:false
      });

  });
  function edit_entry(entry_id)
{
   $.ajax({
       url:"backend2.php",
       type:"POST",
       data: { entry_id: entry_id
       },
       dataType: "json",
       success:function(data){
           
           $("#entry_date").val(data[0]);
           $("#entry_amount").val(data[1]);
           $("#entry_reason").val(data[2]);
           $("#entry_id").val(entry_id);
            
          var myModal = new bootstrap.Modal(document.getElementById("del_modal"), {});
          myModal.show();
                

           
       }
       
   });
}
  function update_entry()
{
    var u_entry_id = $("#entry_id").val();
    var u_entry_date = $("#entry_date").val();
    var u_entry_amount = $("#entry_amount").val();
    var u_entry_reason = $("#entry_reason").val();

  $.ajax({
      url:"backend2.php",
      type:"POST",
      data: { 
          u_entry_id: u_entry_id,
          u_entry_date : u_entry_date,
          u_entry_amount :  u_entry_amount,
          u_entry_reason : u_entry_reason
      },
      success:function(data){
           location.replace("manage_entries.php");
      }
       
  });
}
function delete_entry(del_entry_id)
{
   $.ajax({
       url:"backend2.php",
       type:"POST",
       data: { del_entry_id: del_entry_id
       },
       success:function(data){
           $("#del_ent_id").val(del_entry_id);
            
          var myModal = new bootstrap.Modal(document.getElementById("del_modal_1"), {});
          myModal.show();
                

           
       }
       
   });
}
function delete_entry_record()
{
    var del_ent_id = $("#del_ent_id").val();
       $.ajax({
       url:"backend2.php",
       type:"POST",
       data: { del_ent_id: del_ent_id
       },
       success:function(data){
          location.replace("manage_entries.php");
       }
       
   });
}
            cal_noti();
    function cal_noti()
        {
    var cal_noti = "cal_noti";
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cal_noti : cal_noti
          },
          success: function(data) {
              
                 //document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>


</body>

</html>
