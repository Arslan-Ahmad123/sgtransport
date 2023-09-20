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

  <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

  <link href="assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />

  <link href="assets/demo/demo.css" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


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
</style>
</head>

<body class="">
  <div class="wrapper ">
     <div class="content">
     
 



        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Configurations</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
            <?php $query = "SELECT * FROM opening_balance";
                     $exe = $db->query($query);
                   $result = $exe->fetch_assoc();
                    ?>

          <form class="form-inline" method="POST" enctype="multipart/form-data">
               <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                      <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Opening Balance :</b> <input id="opening_balance" name="opening_balance" class="form-control col-lg-5 col-md-5" type="text" value="<?php echo $result['opening_balance']; ?>" placeholder="Enter Opening Balance" required>
                      <i class="fa fa-edit" style="font-size:30px; margin-left: 10px; color: black;" data-toggle="modal" data-target="#EditCatModal"></i>                                
                      </div>
                </div>                                        
                            
          </form>

      </div>
  </div>
 
    
      </div>
  

  </div>

<?php
include'../includes/footer.php';
?>

  <!--   Core JS Files   -->

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
   <script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

 
  <script type="text/javascript">
Set_Opening_Balance();
        setTimeout(function(){
          $("#failed_msg").empty();
          }, 3000);
                setTimeout(function(){
          $("#success_msg").empty();
          }, 3000);

    function Set_Opening_Balance()
    { 
      var set_opening_balance = "set_opening_balance";

              $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                       set_opening_balance: set_opening_balance                    
                   },  
              success: function(data)
                      {
                        
                           document.getElementById("e_opening_balance").value=data;       

                      }
                      });
    }
    function Edit_Opening_Balance(){
         var edit_opening_balance = document.getElementById("e_opening_balance").value; 
              $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                      edit_opening_balance: edit_opening_balance                     
                   },  
              dataType: 'json',
              success: function(data)
                      {

                                if(data[1]== '1')
                                {
                                  document.getElementById("i_ecat_m_s1").innerHTML = "Success ...! Opening Balance Edit Successfully";
                                  document.getElementById("i_ecat_m_f1").innerHTML = "";
                                  document.getElementById("opening_balance").value=data[0]; 
                                  setTimeout(function(){
                                  $("#i_ecat_m_s1").empty();
                                
                                  }, 3000);
                                 
                                }
                                else if(data[1] == '0')
                                {
                                   document.getElementById("i_ecat_m_f1").innerHTML = "Error ...! Something Went Wrong";
                                   document.getElementById("i_ecat_m_s1").innerHTML = "";
                                   document.getElementById("opening_balance").value=data[0]; 
                                   setTimeout(function(){
                                   $("#i_ecat_m_f1").empty();

                                   }, 3000);
                                 
                                }                  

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
              
                // document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>




    <div class="modal fade" id="EditCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Edit Opening Balance</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_ecat_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold" id="i_ecat_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">New Name :</b>
                                       
                           <input class="form-control col-lg-8 col-md-8" type="number" name="e_opening_balance" id="e_opening_balance" placeholder="Edit Opening Balance" />
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Edit_Opening_Balance();" class="btn btn-block btn-primary" style="color:white" >Done</button>
                </div>
              </div>
            </div>
  </div>


</body>

</html>
