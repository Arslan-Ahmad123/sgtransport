<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
 // $query = 'SELECT * FROM users WHERE id = '.$_SESSION['MEMBER_ID'].'';
 // $result = $db->query($query)->fetch_assoc();

?>


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

   <div class="panel" style="margin-top: 0px">
          <?php 
        if(isset($_POST['done']))
  {
    $first_name = $_POST['firstname'];
    $last_name = $_POST['lastname'];
    $gender  = $_POST['gender'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $contact = $_POST['phone'];
    $city = $_POST['city'];
    if($db->query("UPDATE users SET first_name ='$first_name', last_name='$last_name', gender = '$gender', username='$username', password='$password', contact='$contact', city='$city' WHERE id='".$_SESSION['MEMBER_ID']."'"))
    {
      echo '<div id="success_msg"><div class="alert alert-success" style="padding-top:10px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Success...!</strong> <b>Profile Settings Has Been Updated Successfully.</b>
                  </div></div>';
                  echo '<br/>';
    }
    else
    {
      echo '<div id="faied_msg"><div class="alert alert-danger" style=" padding-top:15px; height:50px">
                      <button data-dismiss="alert" class="close" style="font-size:25px">×</button>
                      <strong>Error...!</strong> <b>Something Went Wrong.</b>
                  </div></div>';
                  echo '<br/>';
    }
 
  }
    ?>
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Edit Profile</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
      

            <form role="form" method="post">
              <input type="hidden" name="id" value="<?php echo $_SESSION['MEMBER_ID']; ?>" />

              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">First Name:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="First Name" name="firstname" value="<?php echo $result['first_name']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Last Name:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Last Name" name="lastname" value="<?php echo $result['last_name']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Gender:</b>
                </div>
                <div class="col-sm-5">
                  <select class='form-control' name='gender' value="<?php echo $result['gender']; ?>" required>
                    <option value="<?php echo $result['gender']; ?>"><?php echo $result['gender']; ?></option>
                    <?php 
                    if($result['gender'] != 'Male')
                    {
                      ?>
                    <option value="Male">Male</option>
                    <?php 
                  }
                  else{
                    ?>

                    <option value="Female">Female</option>
                    <?php 
                  }
                  ?>
                  </select>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Username:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="Username" name="username" value="<?php echo $result['username']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">Password:</b>
                </div>
                <div class="col-sm-5">
                  <input type="password" class="form-control" placeholder="Password" name="password" value="<?php echo $result['password']; ?>" required>
                </div>
              </div>
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                <b style="color:black;"> Contact #:</b>
                </div>
                <div class="col-sm-5">
                   <input class="form-control" placeholder="Contact #" name="phone" value="<?php echo $result['contact']; ?>" required>
                </div>
              </div>
  
              <div class="form-group row text-left text-primary">
                <div class="col-sm-3" style="padding-top: 5px;">
                 <b style="color:black;">City:</b>
                </div>
                <div class="col-sm-5">
                  <input class="form-control" placeholder="City / Municipality" name="city" value="<?php echo $result['city']; ?>" required>
                </div>
              </div>
              <hr>

                <button type="submit" name="done" class="btn btn-primary btn-block"><i class="fa fa-edit fa-fw"></i><b>Update</b></button>    
              </form>  
            </div>
          </div>  

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">  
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
              
                 document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
</script>      

<?php
include'../includes/footer.php';
?>

