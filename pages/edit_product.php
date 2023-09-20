<?php

include'../includes/connection.php';
include'../includes/sidebar.php';

?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



</head>

<body class="">
  <div class="wrapper ">
     <div class="content">
     
   

       <?php if(isset($_POST['p_id']) || isset($_POST['update']))
                {
                  $p_id = $_POST['p_id'];
                  $query = "SELECT * FROM products WHERE id='$p_id'";
                  $exe = $db->query($query);
                  $res = $exe->fetch_assoc();

       ?>
   <?php 
      if(isset($_POST['update']))
  {
      
   
    $pro_detail = $_POST['pro_detail'];
    $unit = $_POST['unit'];
    $pro_pur_rate  = $_POST['pro_pur_rate'];
    $pro_sale_rate = strtolower($_POST['pro_sale_rate']);

    if($db->query("UPDATE products SET product_detail='$pro_detail', product_unit='$unit', product_pur_rate='$pro_pur_rate', product_sale_rate='$pro_sale_rate' WHERE id='$p_id'"))
    {
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Product Has Been Registered Successfully.</b>
                  </div></div>';
                  echo '<br/>';
    }
    else
    {
      echo '<div id="failed_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Duplicate Product Not Allowed.</b>
                  </div></div>';
                  echo '<br/>';
    }
 
  }

    ?>
    <a href="manage_products" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product(s)</b></button>
      </a>
          <div class="panel-heading" style="background-color:#4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Product(s) Registration</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
      

            <form role="form" method="post">
              <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />
            
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Product Title:</b>
                </div>
                <div class="col-sm-5">
                  <select class='form-control' name='pro_type' id="pro_type" onchange="select_code()" required>
                    <option value="<?php echo $res['product_type']; ?>"><?php $p_type = $db->query("SELECT product_type FROM product_type WHERE id='".$res['product_type']."'")->fetch_assoc();
                    echo ucfirst($p_type['product_type']); ?></option>
                   
                    
                  </select>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Product Code:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Prodcut Code" value="<?php echo $res['product_code']; ?>" name="pro_code" id="pro_code" readonly>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Detail:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Product Detail" value="<?php echo $res['product_detail']; ?>" name="pro_detail"  required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Unit:</b>
                </div>
                <div class="col-sm-5">
                  <select class='form-control' name='unit' required>
                  <option value="<?php echo $res['product_unit']; ?>"><?php 
                  $p_unit = $db->query("SELECT product_unit FROM product_unit WHERE id='".$res['product_unit']."'")->fetch_assoc(); 
                  echo ucfirst($p_unit['product_unit']); ?></option>
                  <?php
                    	$pro_unit = $db->query("SELECT id,product_unit FROM product_unit WHERE id!='".$res['product_unit']."'");
                    
                        if($pro_unit->num_rows>0){
                          while($row = $pro_unit->fetch_assoc()){
                    
                    ?>
                    <option value="<?php echo $row['id']; ?>" style="color: black"><?php echo ucfirst($row['product_unit']); ?></option>
                    <?php
                        }
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Purchase Rate:</b>
                </div>
                <div class="col-sm-5">
                    <input type="hidden" name="p_id" value="<?php echo $res['id']; ?>" />
                  <input class="form-control" placeholder="Product Pruchase Rate" value="<?php echo $res['product_pur_rate'];?>" name="pro_pur_rate"  required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Product Sale Rate:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Product Sale Rate" value="<?php echo $res['product_sale_rate'];?>" name="pro_sale_rate"  required>
                </div>
              </div>
              <hr>

                <button type="submit" name="update" style="background-color: #4e73df; color: white" class="btn btn-block"><i class="fa fa-thumbs-up fa-fw"></i><b>Update</b></button>    
              </form>  
            </div>
          </div>  

<?php  }
else{
  //header("location:manage_products.php");
} 
?>
 
    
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
      $(document).ready(function() {
  

      $(document).on('change', '.btn-file :file', function() {
 
    var input = $(this),
      label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
    input.trigger('fileselect', [label]);
    });

    $('.btn-file :file').on('fileselect', function(event, label) {
        
        var input = $(this).parents('.input-group').find(':text'),
            log = label;
        
        if( input.length ) {
            input.val(log);
        } else {
            if( log ) log;
          
            }
            
      
    });
    function readURL(input) {

        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {

                $('#img-upload').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    

    $("#imgInp").change(function(){
         
      
  
       extension = this.value.split('.').pop();

       if(extension.toLowerCase() =="png" || extension.toLowerCase() =="jpg" || extension.toLowerCase() =="jpeg" )
       {
         readURL(this);
         document.getElementById("msg").innerHTML = '';

      }
      else
      {
       document.getElementById("msg").innerHTML = 'Error! Please Select Picture(png, jpg, jpeg)';
      }
    });
   
  });
        setTimeout(function(){
           $("#failed_msg").fadeOut(3000);
          }, 2000);

        setTimeout(function(){
           $("#success_msg").fadeOut(3000);
          }, 2000);
     // Load_Cat();
  function Load_Cat()
  {
    var load_cat = 1;
    $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                      load_cat : load_cat                     
                   },  
              success: function(data)
                      {
                           document.getElementById("pro_cat").innerHTML=data;
                           document.getElementById("pro_cat_m_d").innerHTML=data;
                           document.getElementById("m_edit_cat").innerHTML=data;                  

                      }
                      });
  }
        //Load_Units();
  function Load_Units()
  {
    var load_unit = 1;
    $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                      load_unit : load_unit                    
                   },  
              success: function(data)
                      {
                           document.getElementById("pro_unit").innerHTML=data;
                           document.getElementById("pro_unit_m_d").innerHTML=data;
                           document.getElementById("m_edit_unit").innerHTML=data;                  

                      }
                      });
  }
  //Load_Deps();
    function select_code(){
        
    var cat_id = document.getElementById("pro_type").value;
    
        $.ajax({
          url: 'backend2.php',
          type: 'post',
          data: {
            cat_id : cat_id
          },
          success: function(data) {
              
           document.getElementById("pro_code").value=cat_id+"-"+data;

          }
        });
            
        }
  </script>

  <div class="modal fade" id="AddCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Add Category</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="i_cat_m_s"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="i_cat_m_f"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-5 col-md-5" style="font-size: 15px; font-weight: bold">Product Category :</b>
                                       
                          <input class="form-control col-lg-7 col-md-7" id="pro_cat_m" name="pro_cat_m" type="text" placeholder="Enter Product Category" required>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Add_Cat();" class="btn btn-block btn-primary" style="">Done</button>
                </div>
              </div>
            </div>
  </div>
  <div class="modal fade" id="DelCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Delete Category</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_cat_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold " id="i_cat_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold"> Category :</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="pro_cat_m_d">      
                            <option value="0">Select Category</option>            
                        </select>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Del_Cat();" class="btn btn-block btn-primary" style="color:white">Done</button>
                </div>
              </div>
            </div>
  </div>


    <div class="modal fade" id="EditCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Edit Category Name</h5>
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
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">Category :</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="m_edit_cat">      
                            <option value="0">Select Category</option>            
                        </select>      
                                                
                      </div>
                </div>
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">New Name :</b>
                                       
                           <input class="form-control col-lg-8 col-md-8" type="text" name="e_name_cat" id="e_name_cat" placeholder="Enter New Category Name" />
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Edit_Cat_Name();" class="btn btn-block btn-primary" style="color:white" >Done</button>
                </div>
              </div>
            </div>
  </div>
    <div class="modal fade" id="AddUnitModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Add Unit</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="i_unit_m_s"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="i_unit_m_f"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">Product Unit :</b>
                                       
                          <input class="form-control col-lg-8 col-md-8" id="pro_unit_m" name="pro_unit_m" type="text" placeholder="Enter Product Unit" required>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Add_Unit();" class="btn btn-block btn-primary" style="">Done</button>
                </div>
              </div>
            </div>
  </div>
  <div class="modal fade" id="DelUnitModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Delete Unit</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_unit_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold " id="i_unit_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold"> Select Unit:</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="pro_unit_m_d">      
                            <option value="0">Select Unit</option>            
                        </select>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Del_Unit();" class="btn btn-block btn-primary" style="color:white">Done</button>
                </div>
              </div>
            </div>
  </div>


    <div class="modal fade" id="EditUnitModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Edit Product Unit</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_eunit_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold" id="i_eunit_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">Product Unit:</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="m_edit_unit">      
                            <option value="0">Select Unit</option>            
                        </select>      
                                                
                      </div>
                </div>
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">New Name :</b>
                                       
                           <input class="form-control col-lg-8 col-md-8" type="text" name="e_name_unit" id="e_name_unit" placeholder="Enter New Category Name" />
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Edit_Unit();" class="btn btn-block btn-primary" style="color:white" >Done</button>
                </div>
              </div>
            </div>
  </div>
      <div class="modal fade" id="AddDepModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Add Department</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="i_dep_m_s"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="i_dep_m_f"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-5 col-md-5" style="font-size: 15px; font-weight: bold">Product Deparment :</b>
                                       
                          <input class="form-control col-lg-7 col-md-7" id="pro_dep_m" name="pro_dep_m" type="text" placeholder="Enter Product Department" required>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Add_Dep();" class="btn btn-block btn-primary" style="">Done</button>
                </div>
              </div>
            </div>
  </div>
  <div class="modal fade" id="DelDepModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Delete Department</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_dep_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold " id="i_dep_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold"> Select Department:</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="pro_dep_m_d">      
                            <option value="0">Select Department</option>            
                        </select>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Del_Dep();" class="btn btn-block btn-primary" style="color:white">Done</button>
                </div>
              </div>
            </div>
  </div>


    <div class="modal fade" id="EditDepModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Edit Product Department</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_edep_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold" id="i_edep_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">Product Department:</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="m_edit_dep">      
                            <option value="0">Select Department</option>            
                        </select>      
                                                
                      </div>
                </div>
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">New Name :</b>
                                       
                           <input class="form-control col-lg-8 col-md-8" type="text" name="e_name_dep" id="e_name_dep" placeholder="Enter New Department Name" />
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Edit_Dep();" class="btn btn-block btn-primary" style="color:white" >Done</button>
                </div>
              </div>
            </div>
  </div>
        <div class="modal fade" id="AdditemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Add Item Class</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold; margin-bottom: 10px;" id="i_class_m_s"></div>
                  <div style="text-align:center; color:red; font-weight: bold; margin-bottom: 10px;" id="i_class_m_f"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold">Item Class :</b>
                                       
                          <input class="form-control col-lg-8 col-md-8" id="pro_class_m" name="pro_class_m" type="text" placeholder="Enter Item Class" required>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Add_Class();" class="btn btn-block btn-primary" style="">Done</button>
                </div>
              </div>
            </div>
  </div>
  <div class="modal fade" id="DelitemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Delete Item Class</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button> 
                </div>
                <div class="modal-body">
                  <div style="text-align:center; color:green; font-weight: bold" id="i_class_m_s1"></div>
                  <div style="text-align:center; color:red; font-weight: bold " id="i_class_m_f1"></div>
                   <form class="form-inline" >
                     <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-4 col-md-4" style="font-size: 15px; font-weight: bold"> Select Item Class:</b>
                                       
                        <select  class="form-control col-lg-8 col-md-8" id="pro_class_m_d">      
                            <option value="0">Select Item Class</option>            
                        </select>      
                                                
                      </div>
                </div>
              </form>
                   <button type="button" onclick="Del_Class();" class="btn btn-block btn-primary" style="color:white">Done</button>
                </div>
              </div>
            </div>
  </div>


    <div class="modal fade" id="EdititemModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                   <h5 class="modal-title" id="exampleModalLabelLogout">Edit Item Class</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                