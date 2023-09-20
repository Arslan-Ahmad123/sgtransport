<?php

include '../includes/connection.php';
include '../includes/sidebar.php';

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
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.css" />


  <style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }

    .row {
      margin-top: 40px;
      padding: 0 10px;
    }

    .clickable {
      cursor: pointer;
    }

    .panel-heading span {
      margin-top: -20px;
      font-size: 15px;
    }
    .myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}


.myImg:hover {opacity: 0.7;}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  max-height: 500px;
}

/* Caption of Modal Image */
#caption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation */
.modal-content, #caption {  
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 0.6s;
  animation-name: zoom;
  animation-duration: 0.6s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)} 
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)} 
  to {transform:scale(1)}
}

/* The Close Button */
.close {
  position: absolute;
  top: 15px;
  right: 35px;
  color: #f1f1f1;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: #bbb;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content {
    width: 100%;
  }
}
             tr th
          {
            width: 20%;
            overflow: hidden;
          }
          tr td
          {
            width: 20%;
            overflow: hidden;
          }
  </style>
</head>
<?php 
$from_date= date("Y-m-d");
$to_date = date("Y-m-d");
if(isset($_POST['done']))
{
    $from_date = $_POST['from'];
    $to_date = $_POST['to'];
}

?>
<body class="">
  <div class="wrapper ">
    <div class="content">
      <a href="purchase_invoice.php" style="text-decoration:none;">
        <button class="btn btn-primary" style=" margin-bottom: 10px; margin-top: -15px; background-color: #4e73df"><b>Add Purchase Inv.</b></button>
      </a>
<form class="form-inline" action="" method="POST">
   
  <label for="email" class="mr-sm-2"><b>From Date:</b></label>
  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-4" value="<?php echo $from_date; ?>" placeholder="Enter From Date" name="from">
  <label for="pwd" class="mr-sm-2"><b>To Date:</b></label>
  <input type="date" class="form-control mb-2 mr-sm-2 col-lg-4" value="<?php echo $to_date; ?>" placeholder="Enter To Date" name="to">

  <button type="submit" name="done" class="btn btn-primary mb-2" style=" margin-bottom: 10px; background-color: #4e73df;  "><i style="color:white" class="fa fa-search"></i></button>
</form>


      <div class="panel" style=" margin-top: 0px">
        <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px"><b><i class="fa fa-reorder" style="color:white"></i> Manage Purchase Lists</b></h3>

        </div>

        <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">

          <?php

          $query = "SELECT * FROM purchase_invoices  WHERE status = 1 AND (pur_date>='$from_date' AND pur_date<='$to_date') ORDER BY id DESC";
          $exe = $db->query($query);
          if ($exe->num_rows > 0) {
            $count = 1;
          ?>
            <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;">
              <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
              <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
              <thead>
                <tr style="border: 1px solid black;">
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Builty Img.</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Name</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Reffernce #.</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Date</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Net Amt.</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Carriage</th>
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Discount</th>
                  
                  <th style="border: 1px solid black; background-color: #4e73df; color:white">Action</th>
                 
                </tr>
              </thead>
              <tbody style="">
                <?php
                $num = 1;
                while ($row = $exe->fetch_assoc()) {
                ?>
                  <tr style="border: 1px solid black;">
                    <td style="border: 1px solid black;"><img class="myImg" src="<?php echo $row['image_path']; ?>" width="100" height="70"></td>
                    <td style="border: 1px solid black;"><?php
                                                          echo $row['cust_name'] . ' (' . $row['cust_id'] . ')'; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['pur_ref_no']; ?></td>
                    <td style="border: 1px solid black;"><?php echo  $row['pur_date']; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['net_amt'] . ' Rs/'; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['carrier'] . ' Rs/'; ?></td>
                    <td style="border: 1px solid black;"><?php echo $row['discount'] . ' Rs/'; ?></td>
                   
                    <td style="border: 1px solid black; padding-top: 15px; color:black">
                    <a target="_blank" href="prints/purchase_gatepass.php?post_id=<?php echo $row['id'];?>" ><i  title="Post Purchase Invoice GatePass" class="fa fa-print"  style="font-size:20px; color:black"></i></a>
                    <a target="_blank" href="prints/purchase_bill_id.php?post_id=<?php echo $row['id'];?>" ><i  title="Post Purchase Invoice Bill" class="fa fa-money"  style="font-size:20px; color:black"></i></a>

                      <a href="edit_purchase.php?pur_id=<?php echo $row['id']; ?>"><i title="Edit Purchase Invoice" class="fa fa-pencil" style="font-size:20px; color:black"></i></a>
                      
                      <?php 
                    if($_SESSION['acc_level'] == '1')
                    {
                  ?>
                  <a ><i title="Delete Purchase Invoice" onclick="del_invoice(<?php echo $row['id']; ?>)" class="fa fa-trash" style="font-size:20px; color: black" ></i></a>
                   <?php 
                }
                ?>
                    </td>
                 
                  </tr>
              <?php
                  $count++;
                }
              } else {
                echo "<center><h5>No Purchase Inovice List Found...</h5></center>";
              }
              ?>
              </tbody>

            </table>

        </div>
      </div>


    </div>


  </div>
<!-- The Modal -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>
  <?php
  include '../includes/footer.php';
  ?>

  <!--   Core JS Files   -->


  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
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
var modal = document.getElementById("myModal");

$('.myImg').click(function(){
   
    var img = $(".myImg")[$(".myImg").index(this)];
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
});

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
          function del_invoice(del_inv_id)
  {
    var con = confirm("Are You Sure To Want To Delete Post Inv.?");
       if(con)
        {
          $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_inv_id: del_inv_id
       },
       success:function(data){
          
          if(data==1)
          {
            window.location.replace("manage_purchase_lists.php");
           
       }
          }
    });
        }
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