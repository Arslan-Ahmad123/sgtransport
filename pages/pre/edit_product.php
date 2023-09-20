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
@media only screen and (max-width: 500px) {
  .down {
    margin-top: 2px !important;
  }
}
</style>
</head>

<body class="">
  <div class="wrapper ">
     <div class="content">
     
   

       <?php if(isset($_GET['p_id']))
                {
                  $p_id = $_GET['p_id'];
                  $query = "SELECT * FROM products WHERE id='$p_id'";
                  $exe = $db->query($query);
                  $res = $exe->fetch_assoc();

       ?>
   <?php 
$pro_code = '';
$pro_name = '';
$pro_pur_rate = '';
$pro_qty='';
$pro_sale_rate = '';
$pro_min_stk = '';
$pro_desc = '';
$sale_rate_tax='';
if(isset($_POST['update']))
{
  if(isset($_GET['p_id']))
  {
     $id1= $_GET['p_id'];
   }
  // $pro_cat = $_POST['pro_cat'];
   $i_cat = $_POST['i_cat'];
   $i_cat = $db->query("SELECT * FROM product_categories WHERE id ='$i_cat'")->fetch_assoc();
   $i_sub_cat = $_POST['i_sub_cat'];
   $i_sub_cat = $db->query("SELECT * FROM product_sub_cat WHERE id ='$i_sub_cat'")->fetch_assoc();

  $pro_code = $_POST['pro_code'];
  $pro_name = $_POST['pro_name'];

if($i_sub_cat == '0')
  $targetDir = "img/".$i_cat['product_category'].'/';
else
  $targetDir = "img/".$i_cat['product_category'].'/'.$i_sub_cat['product_sub_cat'].'/';

  
  $fileName = $_FILES["file"]["name"];
  if(empty($fileName))
  {
    $targetFilePath = '';
  }
  else{
  $query= "SELECT * FROM products";
  $exe = $db->query($query);
  $count = mysqli_num_rows($exe) + 1;
  $targetFilePath = $targetDir.$count.$fileName;
  $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
}
  $pro_pur_rate = $_POST['pro_pur_rate'];
  $pro_sale_rate = $_POST['pro_sale_rate'];
  $pro_comp_name = $_POST['pro_comp_name'];
  $pro_min_stk = $_POST['pro_min_stk'];
  $pro_desc = $_POST['pro_desc'];
 
    
       if( $targetFilePath != ''){
           $exe = $db->query("SELECT * FROM products WHERE id='$id1'");
  $res = $exe->fetch_assoc();
  unlink($res['item_pic']);
       move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath);
      $query = "UPDATE products SET pro_name='$pro_name',pro_code='$pro_code',pro_pur_rate='$pro_pur_rate',pro_sale_rate='$pro_sale_rate',pro_comp_name='$pro_comp_name',pro_min_stk='$pro_min_stk',item_pic='$targetFilePath',pro_desc='$pro_desc' WHERE id='$id1'";
    if($db->query($query))
    {
       
                  echo '<div id="success_msg"><div class="alert alert-success" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong><b> Product Data Updated Successfully</b>.
                  </div></div>';
                  echo '<br/>';
    }
    else
    {
      echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong><b> Something Went Wrong.</b>
                  </div></div>';
                  echo '<br/>'; 
    }


}
else
{

  $exe = $db->query("SELECT * FROM products WHERE id='$id1'");
  $res = $exe->fetch_assoc();

  $targetFilePath = $res['item_pic'];
    $query = "UPDATE products SET pro_name='$pro_name',pro_code='$pro_code',pro_pur_rate='$pro_pur_rate',pro_sale_rate='$pro_sale_rate',pro_comp_name='$pro_comp_name',pro_min_stk='$pro_min_stk',item_pic='$targetFilePath',pro_desc='$pro_desc' WHERE id='$id1'";
    if($db->query($query))
    {
       
                  echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong><b>Product Data Updated Successfully</b>.
                  </div></div>';
                  echo '<br/>';
    }
    else
    {
      echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong><b> Something Went Wrong.</b>
                  </div></div>';
                  echo '<br/>'; 
    }

}
}

?>

    <a href="add_product.php" style="text-decoration:none;">
          <button class="btn" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Add Product(s)</b></button>
      </a>
          <a href="manage_product.php" style="text-decoration:none;">
          <button class="btn down" style="background-color: #4e73df; color:white; margin-bottom: 10px; margin-top: -15px;"><b>Manage Product(s)</b></button>
      </a>
    
    
        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Edit Product</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
             <form class="form-inline" method="POST" enctype="multipart/form-data">     
                    <input type="hidden" name="i_cat" value="<?php echo $res['i_cat']; ?>" />
                    <input type="hidden" name="i_sub_cat" value="<?php echo $res['i_sub_cat']; ?>" />
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Code :</b>
                                       
                          <input id="pro_code" name="pro_code" class="form-control col-lg-5 col-md-5" value="<?php echo $res['pro_code'] ?>" type="text" placeholder="Enter Product Name">      
                        
                                                
                      </div>
                </div>
                <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 0px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Image :</b>
                      <div class="col-lg-9 col-md-9">
                      <img id='img-upload' src="<?php 
                              if(!isset($_POST['update'])) 
                              {
                                 echo $res['item_pic'];
                              } 
                              else
                              {
                                  $product_id = $_GET['p_id'];
                                  $picture = $db->query("SELECT * FROM products WHERE id ='$product_id'")->fetch_assoc();
                                  echo $picture['item_pic'];
                              }
                      ?>" style="height: 150px; margin-left:-10px;  width:200px; border:1px solid black; " />
                    </div>
                    <div class="col-lg-3 col-md-3"></div>
                      <div class="input-group">

                       
                      
                         <span class="">
                        <span class="btn btn-file" style="">

                         <input type="file" style="margin-left: -10px" name="file" id="imgInp"  >
                        </span>
                        
                        </span>
                        <input type="hidden" id="i_img" name="i_img" style="color:white" readonly>
                        <br>
                        <b style="color:red;" id="msg"></b>
                      </div>                         
                      </div>
                      
                </div>
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Name :</b>
                                       
                          <input id="pro_name" name="pro_name" class="form-control col-lg-5 col-md-5" value="<?php echo $res['pro_name'] ?>" type="text" placeholder="Enter Product Name">      
                        
                                                
                      </div>
                </div>
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Company Name :</b>
                                       
                          <input id="pro_comp_name" name="pro_comp_name" class="form-control col-lg-5 col-md-5" value="<?php echo $res['pro_comp_name'] ?>" type="text" placeholder="Enter Company Name" >      
                                                
                      </div>
                </div> 
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Purchase Price :</b>
                                       
                          <input id="pro_pur_rate" name="pro_pur_rate" value="<?php echo $res['pro_pur_rate'] ?>" class="form-control col-lg-5 col-md-5" type="number" placeholder="Enter Purchase Price" required>      
                                                
                      </div>
                </div>
                                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Sale Price Tax (In % or Rs) :</b>
                                       
                          <input id="sale_rate_tax" name="sale_rate_tax" class="form-control col-lg-3 col-md-3" value="<?php echo $sale_rate_tax; ?>" type="number" placeholder="Enter Sale Rate Tax" > 
                          <select  class="form-control col-lg-2 col-md-2" id="p_method"  name="p_method" onchange="Calculate_total();">      
                            <option value="0">Select Method</option>  
                            <option value="Rs/">Rs/</option>
                            <option value="%">%</option>    

                          </select>
                           <div id="msg_p_method" style="margin-left: 5px; color:red; font-weight: bold; text-align: center"></div>
                      </div>     
                                                
                      </div>
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Sale Price :</b>
                                       
                          <input id="pro_sale_rate" name="pro_sale_rate" class="form-control col-lg-5 col-md-5" value="<?php echo $res['pro_sale_rate']; ?>"type="number" placeholder="Enter Sale Rate" >      
                                                
                      </div>
                </div> 


  
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Min. Stock Level :</b>
                                       
                          <input id="pro_min_stk" name="pro_min_stk" class="form-control col-lg-5 col-md-5" value="<?php echo $res['pro_min_stk']; ?>" type="number" placeholder="Enter Minimum Stock Level" >      
                                                
                      </div>
                </div>
                <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Product Description :</b>
                        <textarea id="pro_desc" name="pro_desc" rows="4" class="col-lg-5 col-md-5" value="" style="border:1px solid lightgrey" placeholder="Enter Product Description..." ><?php echo $res['pro_desc']; ?></textarea> 
                          
                           
                                                
                      </div>
                </div>
               
                <button type="submit" class="btn btn-block btn-primary" name="update" style=" margin-left: -5px;  color:white"><i class="fa fa-edit"></i> <b>Update</b></button>               
          </form>
      </div>
  </div>
<?php  }
else{
  //header("location:manage_products.php");
} 
?>
 
    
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
  function Load_Deps()
  {
    var load_dep = 1;
    $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                      load_dep : load_dep                    
                   },  
              success: function(data)
                      {
                           document.getElementById("pro_depart").innerHTML=data;
                           document.getElementById("pro_dep_m_d").innerHTML=data;
                           document.getElementById("m_edit_dep").innerHTML=data;                  

                      }
                      });
  }
   // Load_Class();
  function Load_Class()
  {
    var load_class = 1;
    $.ajax({
              url: 'backend.php',
              type: 'post',
              data:{
                      load_class : load_class                   
                   },  
              success: function(data)
                      {
                           document.getElementById("pro_item_class").innerHTML=data;
                           document.getElementById("pro_class_m_d").innerHTML=data;
                           document.getElementById("m_edit_class").innerHTML=data;                  

                      }
                      });
  }

    function Add_Cat()
    {
      var pro_cat_m = document.getElementById("pro_cat_m").value.trim();
      if(pro_cat_m == '')
      {
        document.getElementById("i_cat_m_s").innerHTML = "";
        document.getElementById("i_cat_m_f").innerHTML = "Please Enter The Category First";
        setTimeout(function(){
          $("#i_cat_m_f").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_cat_m : pro_cat_m
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_cat_m_s").innerHTML = "Success .. Category Entered Successfully";
                      document.getElementById("i_cat_m_f").innerHTML = "";
                      setTimeout(function(){
                      $("#i_cat_m_s").empty();
                    
                      }, 3000);
                      Load_Cat();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_cat_m_f").innerHTML = "Error .. Category Already Exists";
                       document.getElementById("i_cat_m_s").innerHTML = "";
                       setTimeout(function(){
                       $("#i_cat_m_f").empty();

                       }, 3000);
                       Load_Cat();
                    }  
                  }
              });
      }
  }
      function Del_Cat()
    {
      var pro_cat_m_d = document.getElementById("pro_cat_m_d").value.trim();
      if(pro_cat_m_d == 0)
      {
        document.getElementById("i_cat_m_s1").innerHTML = "";
        document.getElementById("i_cat_m_f1").innerHTML = "Please Select The Category First";
        setTimeout(function(){
          $("#i_cat_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_cat_m_d : pro_cat_m_d
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_cat_m_s1").innerHTML = "Success .. Category Deleted Successfully";
                      document.getElementById("i_cat_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_cat_m_s1").empty();
                    
                      }, 3000);
                      Load_Cat();
                    }
       
                  }
              });
      }
  }
  function Edit_Cat_Name(){
    var pro_cat_id = document.getElementById("m_edit_cat").value;
    var pro_cat_name = document.getElementById("e_name_cat").value.trim();
    if(pro_cat_name == '')
      {
        document.getElementById("i_ecat_m_s1").innerHTML = "";
        document.getElementById("i_ecat_m_f1").innerHTML = "Please Enter The New Name";
        setTimeout(function(){
          $("#i_ecat_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_cat_id : pro_cat_id,
                        pro_cat_name : pro_cat_name
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_ecat_m_s1").innerHTML = "Success .. Category Updated Successfully";
                      document.getElementById("i_ecat_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_ecat_m_s1").empty();
                    
                      }, 3000);
                      Load_Cat();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_ecat_m_f1").innerHTML = "Error .. Category Already Exists";
                       document.getElementById("i_ecat_m_s1").innerHTML = "";
                       setTimeout(function(){
                       $("#i_ecat_m_f1").empty();

                       }, 3000);
                       Load_Cat();
                    }  
                  }
              });
      }
  }
    function Add_Unit()
    {
      var pro_unit_m = document.getElementById("pro_unit_m").value.trim();
      if(pro_unit_m == '')
      {
        document.getElementById("i_unit_m_s").innerHTML = "";
        document.getElementById("i_unit_m_f").innerHTML = "Please Enter The Unit First";
        setTimeout(function(){
          $("#i_cat_m_f").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_unit_m : pro_unit_m
                      }, 
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_unit_m_s").innerHTML = "Success .. Product Unit Entered Successfully";
                      document.getElementById("i_unit_m_f").innerHTML = "";
                      setTimeout(function(){
                      $("#i_unit_m_s").empty();
                    
                      }, 3000);
                      Load_Units();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_unit_m_f").innerHTML = "Error .. Product Unit Already Exists";
                       document.getElementById("i_unit_m_s").innerHTML = "";
                       setTimeout(function(){
                       $("#i_unit_m_f").empty();

                       }, 3000);
                       Load_Units();
                    }  
                  }
              });
      }
  }
        function Del_Unit()
    {
      var pro_unit_m_d = document.getElementById("pro_unit_m_d").value.trim();
      if(pro_unit_m_d == 0)
      {
        document.getElementById("i_unit_m_s1").innerHTML = "";
        document.getElementById("i_unit_m_f1").innerHTML = "Please Select The Unit First";
        setTimeout(function(){
          $("#i_unit_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_unit_m_d : pro_unit_m_d
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_unit_m_s1").innerHTML = "Success .. Product Unit Deleted Successfully";
                      document.getElementById("i_unit_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_unit_m_s1").empty();
                    
                      }, 3000);
                      Load_Units();
                    }
       
                  }
              });
      }
  }
    function Edit_Unit(){
    var pro_unit_id = document.getElementById("m_edit_unit").value;
    var pro_unit_name = document.getElementById("e_name_unit").value.trim();
    if(pro_unit_name == '')
      {
        document.getElementById("i_eunit_m_s1").innerHTML = "";
        document.getElementById("i_eunit_m_f1").innerHTML = "Please Enter The New Unit Name";
        setTimeout(function(){
          $("#i_eunit_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_unit_id : pro_unit_id,
                        pro_unit_name : pro_unit_name
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_eunit_m_s1").innerHTML = "Success .. Unit Updated Successfully";
                      document.getElementById("i_eunit_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_eunit_m_s1").empty();
                    
                      }, 3000);
                      Load_Units();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_eunit_m_f1").innerHTML = "Error .. Unit Already Exists";
                       document.getElementById("i_eunit_m_s1").innerHTML = "";
                       setTimeout(function(){
                       $("#i_eunit_m_f1").empty();

                       }, 3000);
                       Load_Cat();
                    }  
                  }
              });
      }
  }
      function Add_Dep()
    {
      var pro_dep_m = document.getElementById("pro_dep_m").value.trim();
      if(pro_dep_m == '')
      {
        document.getElementById("i_dep_m_s").innerHTML = "";
        document.getElementById("i_dep_m_f").innerHTML = "Please Enter The Department First";
        setTimeout(function(){
          $("#i_dep_m_f").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_dep_m : pro_dep_m
                      }, 
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_dep_m_s").innerHTML = "Success .. Product Department Entered Successfully";
                      document.getElementById("i_dep_m_f").innerHTML = "";
                      setTimeout(function(){
                      $("#i_dep_m_s").empty();
                    
                      }, 3000);
                      Load_Deps();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_dep_m_f").innerHTML = "Error .. Product Department Already Exists";
                       document.getElementById("i_dep_m_s").innerHTML = "";
                       setTimeout(function(){
                       $("#i_dep_m_f").empty();

                       }, 3000);
                       Load_Deps();
                    }  
                  }
              });
      }
  }
        function Del_Dep()
    {
      var pro_dep_m_d = document.getElementById("pro_dep_m_d").value.trim();
      if(pro_dep_m_d == 0)
      {
        document.getElementById("i_dep_m_s1").innerHTML = "";
        document.getElementById("i_dep_m_f1").innerHTML = "Please Select The Department First";
        setTimeout(function(){
          $("#i_dep_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_dep_m_d : pro_dep_m_d
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      
                      document.getElementById("i_dep_m_s1").innerHTML = "Success .. Product Department Deleted Successfully";
                      document.getElementById("i_dep_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_dep_m_s1").empty();
                    
                      }, 3000);
                      Load_Deps();
                    }
       
                  }
              });
      }
  }
    function Edit_Dep(){
    var pro_dep_id = document.getElementById("m_edit_dep").value;
    var pro_dep_name = document.getElementById("e_name_dep").value.trim();
    if(pro_dep_name == '')
      {
        document.getElementById("i_edep_m_s1").innerHTML = "";
        document.getElementById("i_edep_m_f1").innerHTML = "Please Enter The New Department Name";
        setTimeout(function(){
          $("#i_edep_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_dep_id : pro_dep_id,
                        pro_dep_name : pro_dep_name
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_edep_m_s1").innerHTML = "Success .. Department Updated Successfully";
                      document.getElementById("i_edep_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_edep_m_s1").empty();
                    
                      }, 3000);
                      Load_Deps();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_edep_m_f1").innerHTML = "Error .. Department Already Exists";
                       document.getElementById("i_edep_m_s1").innerHTML = "";
                       setTimeout(function(){
                       $("#i_edep_m_f1").empty();

                       }, 3000);
                       Load_Deps();
                    }  
                  }
              });
      }
  }
  function Add_Class()
    {
      var pro_class_m = document.getElementById("pro_class_m").value.trim();
      if(pro_dep_m == '')
      {
        document.getElementById("i_class_m_s").innerHTML = "";
        document.getElementById("i_class_m_f").innerHTML = "Please Enter The Class First";
        setTimeout(function(){
          $("#i_class_m_f").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_class_m : pro_class_m
                      }, 
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_class_m_s").innerHTML = "Success .. Item Class Entered Successfully";
                      document.getElementById("i_class_m_f").innerHTML = "";
                      setTimeout(function(){
                      $("#i_class_m_s").empty();
                    
                      }, 3000);
                      Load_Class();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_class_m_f").innerHTML = "Error .. Item Class Already Exists";
                       document.getElementById("i_class_m_s").innerHTML = "";
                       setTimeout(function(){
                       $("#i_class_m_f").empty();

                       }, 3000);
                       Load_Class();
                    }  
                  }
              });
      }
  }
        function Del_Class()
    {
      var pro_class_m_d = document.getElementById("pro_class_m_d").value.trim();
      if(pro_class_m_d == 0)
      {
        document.getElementById("i_class_m_s1").innerHTML = "";
        document.getElementById("i_class_m_f1").innerHTML = "Please Select The Item Class First";
        setTimeout(function(){
          $("#i_class_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_class_m_d : pro_class_m_d
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      
                      document.getElementById("i_class_m_s1").innerHTML = "Success .. Item Class Deleted Successfully";
                      document.getElementById("i_class_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_class_m_s1").empty();
                    
                      }, 3000);
                      Load_Class();
                    }
       
                  }
              });
      }
  }
    function Edit_Class(){
    var pro_class_id = document.getElementById("m_edit_class").value;
    var pro_class_name = document.getElementById("e_name_class").value.trim();
    if(pro_class_name == '')
      {
        document.getElementById("i_eclass_m_s1").innerHTML = "";
        document.getElementById("i_eclass_m_f1").innerHTML = "Please Enter The New Item Class";
        setTimeout(function(){
          $("#i_eclass_m_f1").empty();
          }, 3000);
      }
      else
      {
              $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                        pro_class_id : pro_class_id,
                        pro_class_name : pro_class_name
                      },  
                success: function(data)
                  {
                    
                    if(data == 1)
                    {
                      document.getElementById("i_eclass_m_s1").innerHTML = "Success .. Item Class Updated Successfully";
                      document.getElementById("i_eclass_m_f1").innerHTML = "";
                      setTimeout(function(){
                      $("#i_eclass_m_s1").empty();
                    
                      }, 3000);
                      Load_Class();
                    }
                    else if(data == 0)
                    {
                       document.getElementById("i_eclass_m_f1").innerHTML = "Error .. Item Class Already Exists";
                       document.getElementById("i_eclass_m_s1").innerHTML = "";
                       setTimeout(function(){
                       $("#i_eclass_m_f1").empty();

                       }, 3000);
                       Load_Class();
                    }  
                  }
              });
      }
  }
    function Calculate_total()
  {

     var p_s_r = document.getElementById("pro_pur_rate").value;
     var p_s_r_t = document.getElementById("sale_rate_tax").value;
     var p_method = document.getElementById("p_method").value;
 
     if(p_method == 0)
     {
      document.getElementById("msg_p_method").innerHTML = "Please Select The Sale Rate Tax Method";
     }
     else
 {
        document.getElementById("msg_p_method").innerHTML = "";
        if(p_method == 'Rs/')
        {
          total = p_s_r*1 + p_s_r_t*1;
          document.getElementById("pro_sale_rate").value = total;
        }
        else if(p_method == '%')
        {

          total = (p_s_r*1 * p_s_r_t*1)/100;
          tot = p_s_r*1 + total*1;
          document.getElementById("pro_sale_rate").value = tot;     
        }

 }
  }
    function get_cat_serial()
  {
    var value_cat = document.getElementById('pro_cat').value;

       $.ajax({
                url:  'backend.php',
                type: 'post',
                data: {
                      value_cat: value_cat
                      },  
                success: function(data)
                  {
                    document.getElementById('pro_code').value = data;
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
  // function Add_Pro_Data()
  // {
  //   var pro_cat = document.getElementById("pro_cat").value.trim();
  //   var pro_code = document.getElementById("pro_code").value.trim();
  //   var pro_name = document.getElementById("pro_name").value.trim();
  //   var pro_unit = document.getElementById("pro_unit").value.trim();
  //   var pro_pur_rate = document.getElementById("pro_pur_rate").value.trim();
  //   var pro_sale_rate = document.getElementById("pro_sale_rate").value.trim();
  //   var pro_depart = document.getElementById("pro_depart").value.trim();
  //   var pro_item_class = document.getElementById("pro_item_class").value.trim();
  //   var pro_min_stk = document.getElementById("pro_min_stk").value.trim();
    

  //   if(pro_cat == '' || pro_code == '' || pro_name == '' || pro_unit == '' || pro_pur_rate == '' || pro_sale_rate == '' || pro_depart == '' || pro_item_class == '' || pro_min_stk == '')
  //   {
  //     document.getElementById("pro_s").innerHTML = "";
  //     document.getElementById("pro_f").innerHTML = "Error...! Please Fill All Fields ";
  //     setTimeout(function(){
  //       $("#pro_f").empty();
  //     }, 3000);
  //   }
  //   else
  //   {
  //       $.ajax({
  //               url:  'backend.php',
  //               type: 'post',
  //               data: {
  //                       pro_cat : pro_cat,
  //                       pro_code: pro_code,
  //                       pro_name : pro_name,
  //                       pro_unit: pro_unit,
  //                       pro_pur_rate: pro_pur_rate,
  //                       pro_sale_rate: pro_sale_rate,
  //                       pro_depart: pro_depart,
  //                       pro_item_class: pro_item_class,
  //                       pro_min_stk: pro_min_stk
                        
  //                     },  
  //               success: function(data)
  //                 {
  //                   alert(data);
  //                   if(data == 1)
  //                   {
  //                     document.getElementById("pro_s").innerHTML = "Success...! Product Information Added Successfully";
  //                     document.getElementById("pro_f").innerHTML = "";
  //                     setTimeout(function(){
  //                     $("#pro_s").empty();
                    
  //                     }, 3000);
                      
  //                   }
  //                   else if(data == 0)
  //                   {
  //                      document.getElementById("pro_f").innerHTML = "Error...! Something Went Wrong. Try Again ";
  //                      document.getElementById("pro_s").innerHTML = "";
  //                      setTimeout(function(){
  //                      $("#pro_f").empty();

  //                      }, 3000);
                       
  //                   }  
  //                 }
  //             });
  //   }

  // }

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
                