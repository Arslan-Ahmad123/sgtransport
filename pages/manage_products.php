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
@media only screen and (max-width: 500px){
  .down2{
     margin-top:-5px !important; 
     margin-bottom: 10px;
     margin-left:12px !important;
  }
   .down1{
    
     margin-left:12px !important;
  }
}
</style>
</head>
<?php 


?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
          <div class=" col-lg-12 col-md-12 col-sm-12" style=" margin-left: -12px">
        <a href="pro_reg" style="text-decoration:none;">
          <button class="btn down1 col-lg-2 col-md-3 col-sm-12" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Product(s) Reg.</b></button>
      </a>
      

        </div>

  

        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Manage Product(s)</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
      <?php 

          $query = "SELECT * FROM products ORDER BY id DESC";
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
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Category</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Code</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Detail</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Unit</th>
                 <?php 
                  if($_SESSION['MEMBER_ID'] == '1')
                  { 
                      ?>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Purchase Rate (Rs)</th>
                <?php
                  }
                  ?>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Sale Rate (Rs)</th>
                
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Added By</th>
                <th style="border: 1px solid black; background-color: #4e73df; color:white">Action</th>
            </tr>
        </thead>
        <tbody  style="">
            <?php 
            while($row = $exe->fetch_assoc())
            {
?>
            <tr style="border: 1px solid black;">
              
                <td style="border: 1px solid black;"><?php $cat = $db->query("SELECT product_type FROM product_type WHERE id='".$row['product_type']."'")->fetch_assoc(); 
                echo $cat['product_type'];
                ?>
                  
                </td>
             
             
                <td style="border: 1px solid black;"><?php echo $row['product_code']; ?></td>
                <td style="border: 1px solid black;"><?php echo  strtolower($row['product_detail']);?></td>
                <td style="border: 1px solid black;"><?php $unit = $db->query("SELECT product_unit FROM product_unit WHERE id='".$row['product_unit']."'")->fetch_assoc(); 
                echo $unit['product_unit']; ?></td>
                                <?php 
                  if($_SESSION['MEMBER_ID'] == '1')
                  { 
                      ?>
                <td style="border: 1px solid black;"><?php echo number_format($row['product_pur_rate']); ?></td>
            
                <?php 
                  }
                  ?>
                 <td style="border: 1px solid black;"><?php echo number_format($row['product_sale_rate']); ?></td>
                <td style="border: 1px solid black;"><?php $name = $db->query("SELECT first_name,last_name FROM users WHERE id='".$row['created_by']."'")->fetch_assoc(); 
                echo $name['first_name'].' '.$name['last_name'];
                ?></td>
                <td style="border: 1px solid black; padding-top: 15px; color:black">
                <form action="edit_product" method="POST" target="_blank">
                       <input type="hidden" name="p_id" value="<?php echo $row['id']; ?>" />
                       <button type="submit" name="done" style="border:none; background:none"><i  title="Edit Product" class="fa fa-pencil"  style="font-size:15px; color:black"></i></button>
                </form>
                <!-- <a ><i title="Delete Product" onclick="delete_product(<?php //echo $row['id']; ?>)" class="fa fa-trash" style="font-size:20px; margin-left: 05px; color: black" ></i></a> -->
                </td>
              
            </tr>
     <?php     
      $count++;
      } 
}
else
{
  echo "<center><h5>No Products Found...</h5></center>";
}



      ?>
        </tbody>
   
    </table>
      
      </div>
  </div>
 
    
      </div>
  

  </div>
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>
<?php
include'../includes/footer.php';
?>
  <div class="modal fade" id="del_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><p style="color: black">Ready To Delete Product?</p></h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><p style="color: black"></p>Are You Sure To Want To Delete This Product?</p></div>
        <div class="modal-footer">
          <button class="btn" type="button" data-dismiss="modal">Cancel</button>
          <button class="btn" style="background-color: #4e73df; color: white" onclick="delete_product_record(<?php echo $_SESSION['del_p_id']; ?>)" ><b>Done</b></button>
        </div>
      </div>
    </div>
  </div>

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
        function delete_product(del_p_id)
  {
       $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_p_id: del_p_id
       },
       success:function(data){
            var conf = confirm("Are You Sure To Want To Delete?");
            if(conf)
            {
          delete_product_record(data);
            }
           
       }
       
   });
  }
function delete_product_record(id)
{
   $.ajax({
       url:"backend1.php",
       type:"POST",
       data: { del_product_record: id
       },
       success:function(data){
      
          window.location.replace('manage_products?cat_id='+<?php echo $_GET['cat_id']; ?>);
                

           
       }
       
   });
}
var modal = document.getElementById("myModal");
$('.myImg').click(function(){
   
    var img = $(".myImg")[$(".myImg").index(this)];
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
});
// Get the image and insert it inside the modal - use its "alt" text as a caption


// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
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
