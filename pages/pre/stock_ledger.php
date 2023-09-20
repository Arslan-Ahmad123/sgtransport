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


<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }
    @media only screen and (max-width: 767px) {
          #right {
            text-align:left !important;
          }

          #right1 {
            margin-top:10px !important;
          }
   
          #right2 {
            margin-top:20px !important;
          }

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


<body class="">
  <div class="wrapper ">
    <div class="content">  
            <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Stock Position</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:10px">
            <form action="" method="POST">
            <?php 
              if(!isset($_POST['done']))
              {
            ?>

          <div class="row" style="margin-top:10px">
                <div class="col-lg-4">
          <b>Shop :</b>
         <select  class="form-control" id="dpt" style="margin-top: 5px;" name="dpt" required="">      
            <option value="Stock">Stock</option>  
          
            
            
        </select> 

        </div>
             <div class="col-lg-4 col-md-4" style="margin-bottom: 10px;">
        <b>Department :</b>
        <input id="name" name="name" class="form-control" style="margin-top: 5px;" value="Stock" type="text" placeholder="Name"  readonly> 
    </div>
             <div class="col-lg-4">
          <b>Category :</b>
         <select  class="form-control" id="cat" style="margin-top: 5px;" name="cat" required="">
             <option value="">Select Product Category</option>  
             <?php
                    $query_cat = $db->query("SELECT * FROM product_categories");
                    if($query_cat->num_rows > 0)
                    {
                        while($cat_row = $query_cat->fetch_assoc())
                        {
             ?>
            <option value="<?php echo $cat_row['id']; ?>"><?php echo $cat_row['product_category']; ?></option>  
            <?php 
                        }
                    }
                    ?>
          
            
            
        </select> 

        </div>
  </div>

                <div class="row" style="margin-top: 0px">
          <div class="col-lg-12 col-md-12" >
            <button id="right2" type="submit" class="btn btn-block" name="done" style=" margin-bottom: 10px; background-color: #4e73df;color:white" ><i class=""></i> <b>Show Report</b></button> 
          </div>


        </div>
        <?php 
      }

      ?>
      <?php 
          if(isset($_POST['done']))
          {
            ?>
            
              <table width="100%">
              <tr >
              <td style="border:none;"> 
                <center>
                  <h4><b><u>Stock Position</u></b></h4>
                </center>
              </td>
            </tr>
          </table>
          <table width="100%">
             <tr>
              <td style="border:none; float: left"> 
                <center>
                  <b> Department:</b> <u><?php  
                  $cat_name = $db->query("SELECT * FROM product_categories WHERE id='" .$_POST['cat']."'")->fetch_assoc();
                  echo $cat_name['product_category']; 
                  ?></u>
                </center>
              </td>
               <td style="border:none; float: right"> 
                <center>
                  <b>Shop :</b> <u><?php echo $_POST['name']; ?></u>
                </center>
              </td>
            </tr>
          </table>


         <table id="example1" class="table table-striped table-bordered" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="s_msg"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="f_msg"></div>
        <thead>
            <tr style="border: 1px solid black;">
            
                <th style="border: 1px solid black;">Product Code</th>
                <th style="border: 1px solid black;">Product Name</th>
                <th style="border: 1px solid black;">Quantity</th>
             
            </tr>
        </thead>
        <input class="form form-control sticky" id="myInput_tab" type="text" placeholder="Search Product ...." autofocus><br />

        <tbody id="rec" style="">
            <?php 

        
          $query = "SELECT * FROM products WHERE i_cat='".$cat_name['id']."' ORDER BY id DESC";
          $exe = $db->query($query);
          if($exe->num_rows > 0)
          { 
            $total_qty= 0;
            $count= 1;
                      
            while($row = $exe->fetch_assoc())
          {
            $pur_qty = 0;
            $stk_qty = 0;
            $sale_qty = 0;
            $return_qty = 0;
            $pro_id = $row['id'];
            $stk_count_query = $db->query("SELECT * FROM stk_invoices_products WHERE pro_id='$pro_id'");
            if($stk_count_query->num_rows > 0)
            {
                
              while($rowop = $stk_count_query->fetch_assoc())
              {
                  
                       $stk_qty = $stk_qty + $rowop['pro_qty'];
                       $total_qty = $total_qty + $rowop['pro_qty'];
                  
              }

            }
            $purchase_count_query = $db->query("SELECT * FROM purchase_invoices_products WHERE pro_id='$pro_id'");
            if($purchase_count_query->num_rows > 0)
            {
                
              while($row1 = $purchase_count_query->fetch_assoc())
              {
                  
                       $pur_qty = $pur_qty + $row1['pro_qty'];
                       $total_qty = $total_qty + $row1['pro_qty'];
                 
              }

            }
            $sale_count_query = $db->query("SELECT * FROM sale_invoices_products WHERE pro_id='$pro_id'");
            if($sale_count_query->num_rows > 0)
            {
              while($row2 = $sale_count_query->fetch_assoc())
              {
                  
                      $sale_qty = $sale_qty + $row2['pro_qty'];
                      $total_qty = $total_qty - $row2['pro_qty'];
                 
              }

            }
            $return_count_query = $db->query("SELECT * FROM return_invoices_products WHERE pro_id='$pro_id'");
            if($return_count_query->num_rows > 0)
            {
              while($row3 = $return_count_query->fetch_assoc())
              {
                   
                      $return_qty = $return_qty + $row3['pro_qty'];
                      $total_qty = $total_qty + $row3['pro_qty'];
                   
              }

            }


?>
            <tr style="border: 1px solid black;">
                
                <td style="border: 1px solid black;"><?php echo $row['pro_code']; ?></td>
                <td style="border: 1px solid black;"><?php echo  $row['pro_name'];?></td>
                <td style="border: 1px solid black;"><?php echo ($stk_qty + $pur_qty - $sale_qty + $return_qty); ?></td>
            </tr>
     <?php     
      $count++;
      } 
             ?>
             <br>
             <tr style="border: 1px solid black;">
                <td  style="border: 1px solid black;"></td>
                <td  style="border: 1px solid black;"><?php echo "<b>Total Quantity Remaining</b>"?></td>
                <td  style="border: 1px solid black;"><?php echo '<b>'.$total_qty.'</b>'; ?></td>
            </tr>
            <?php
}

      ?>
        </tbody>
   
    </table>
      
            <?php 

          }

      ?>
    </form>
      
      </div>
  </div>
      </div>
  

  </div>

<?php
include'../includes/footer.php';
?>

  <!--   Core JS Files   -->

   
  <!--  Google Maps Plugin    -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->

  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.21/datatables.min.js"></script>

 
  <script type="text/javascript">
      $(document).ready(function(){
     readRecords();
    
    $("#myInput_tab").on("keyup", function() {
           var value = $(this).val().toLowerCase();
           $("#rec tr").filter(function() {
           $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
           //when user enters the something in search bar then it will filter data from the table 
           //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.
        
    
  });
});
     
     
           $("#myInput").on("keyup", function() {
           var value = $(this).val().toLowerCase();
           $("#records tr").filter(function() {
           $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
           //when user enters the something in search bar then it will filter data from the table 
           //rows. Toggle here doing work for filteration in a sense that when user enters something in search bar then it will hide the data which will not required or in other words which will not match with the desired query.
        
    
  });
});
   });

    function readRecords()
    {
      var read_pro_records = "read_pro_records";
      $.ajax({
        url:"backend.php",
        type: 'post',
        data: {read_pro_records:read_pro_records},
        success: function(data,status)
        {
          $('#records').html(data);
        }
        
      });
    }
    function add_product_in_list(id)
    {
           var pro_id = id;

      $.ajax({
        url:"backend.php",
        type: 'post',
        data: {pro_id:pro_id},
        dataType: 'json',
        success: function(data,status)
        {
        
          $('#code').val(data[0]);
          $('#name').val(data[1]);
          
          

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
              
                 document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
   
  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1"  role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true" style=" height:600px;">
            <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Search Vendor</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body" >
               
                <div class ="container" >
                
          <h4 class="text-primary"> <b></b></h4>
          <input class="form form-control sticky" id="myInput" type="text" placeholder="Search Vendors ...." autofocus><br />
            <table  id = "table1" class="table table-bordered table-stripped table-condensed table-hover table-reponsive" style="overflow-y: scroll;" >
        <tr >
          <th style="text-align:center; color:black">Sr. #</th>
            <th style="text-align:center; color: black">Code</th>
          <th style="text-align:center; color: black">Name</th>
          <th style="text-align:center; color: black">Actions</th>
        </tr>
        <tbody id="records" style=" height:400px;overflow-y: scroll;">
        </tbody>

      </table>

</div>

                </div>
              </div>
            </div>
  </div>

</body>

</html>
