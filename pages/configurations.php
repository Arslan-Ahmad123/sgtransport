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
<?php 
 if(isset($_POST['done']))
        {
            $site_title = $_POST['site_title']; 
            if($_FILES["file"]["name"])
            {           
            $targetDir ="img/";
            $fileName = basename($_FILES["file"]["name"]);  
            $targetFilePath = $targetDir.$fileName;
            $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
            move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath);
          }
          else
          {
               $query = "SELECT site_logo FROM configuration WHERE id = '1'";
                     $exe = $db->query($query);
                     $result = $exe->fetch_object();
                     $targetFilePath = $result->site_logo;
          }
            $site_footer = $_POST['site_footer'];
            $query = "UPDATE configuration SET site_title='$site_title', site_logo ='$targetFilePath', site_footer='$site_footer' WHERE id='1'";
            if($db->query($query))
            {
              echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>General Settings Has Been Updated Successfully.</b>
                  </div></div>';
                  echo '<br/>';

            }
            else
            {
              echo '<div id="failed_msg"><div class="alert alert-danger" style="padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong</b>.
                  </div></div>';
                  echo '<br/>';
            }
        }

?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
 



        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Configurations</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
          
            <?php $query = "SELECT * FROM configuration WHERE id = '1'";
                     $exe = $db->query($query);
                   $result = $exe->fetch_object();
                    ?>

          <form class="form-inline" method="POST" enctype="multipart/form-data">
               <div class="col-md-12 col-lg-12" style="margin-left:-29px;  margin-bottom: 10px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Site Title :</b>
                                       
                          <input id="site_title" name="site_title" class="form-control col-lg-5 col-md-5" type="text" value="<?php if(!empty($result->site_title))
                          {
                            echo $result->site_title;
                          }
                          else
                          {
                            echo '';
                          } 
                           ?>" placeholder="Enter Website Title" required>      
                                                
                      </div>
                </div> 
                               
                <div class="col-md-12 col-lg-12" style="margin-left:-29px; margin-bottom: 0px">
                      <div class="form-group">
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color:black">Site Logo :</b>
                      <div class="col-lg-9 col-md-9">
                      <img id='img-upload' src="<?php if(!empty($result->site_logo))
                          {
                            echo $result->site_logo;
                          }
                          else
                          {
                            echo 'http://www.placehold.it/400x400/E3EAEF/AAAAAA&amp;text=Select+Logo';
                          }  ?>" style="height: 150px; margin-left:-10px;  width:200px; border:1px solid black; " />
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
                        <b class="col-lg-3 col-md-3" style="font-size: 15px; font-weight: bold; color: black">Site Footer :</b>
                                       
                          <input id="site_footer" name="site_footer" value="<?php if(!empty($result->site_footer))
                          {
                            echo $result->site_footer;
                          }
                          else
                          {
                            echo '';
                          } 
                           ?>" class="form-control col-lg-5 col-md-5" type="text" placeholder="Enter Website Footer" required>      
                                                
                      </div>
                </div>
               
             
              
              
                 
                <button type="submit" class="btn btn-block btn-primary" name="done" style=" color:white; margin-left: -5px"><i class="fa fa-edit"></i> <b>Update</b></button>               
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
              
                //  document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }

  </script>



</body>

</html>
