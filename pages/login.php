<?php require('session.php'); 
include ('../includes/connection.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title><?php 
          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
          echo $exe['site_title'];

   ?></title>
 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

    <link rel="icon" href="<?php 
          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
          echo $exe['site_logo'];

   ?>">

</head>

<body style="background-color:#4e73df">
  <div class="container">
    <!-- Outer Row -->
    <div class="row justify-content-center">
      <div class="col-xl-5 col-lg-12 col-md-9">
        <div class="card  my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-12">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4"><b>
                    <?php  
                        $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
                        echo $exe['site_title']; 
                    ?>
                        </b></h1>
                  </div>
                  <form class="user" role="form" action="processlogin.php" method="post">
                    <?php 
                        if(isset($_GET['msg']))
                        {
                          if($_GET['msg'] == 0)
                          {
                            echo '<center><b style="color: red" id="failed_msg"> Error...! Invalid Credentials, Try Again</b></center>';
                          }
                          if($_GET['msg'] == 2)
                          {
                            echo '<center><b style="color: red" id="failed_msg"> Account Has Been Inactived Kindly Contact With Administration</b></center>';
                          }
                        }
                    ?>
                    <div class="form-group" style="margin-top: 10px">
                      <b style="color:black;"> Username:</b>
                        <input class="form-control" style="margin-top: 10px" placeholder="Username" name="user" type="text" autofocus required>
                    </div>
                    <div class="form-group">
                      <b style="color:black;"> Password:</b>
                        <input class="form-control" style="margin-top: 10px" placeholder="Password" name="password" type="password"  required>
                    </div>
                    <button class="btn btn-primary btn-user btn-block" style="background-color: #4e73df" type="submit" name="btnlogin"><b>Login</b></button>
                    <hr>
                </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">  
        setTimeout(function(){
           $("#failed_msg").fadeOut(2000);
          }, 3000);
</script>
</body>
<script type="text/javascript">
  $(document).bind("contextmenu",function(e){
  return false;
    });
document.onkeydown = function(e) {
  if(event.keyCode == 123) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
     return false;
  }
  if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
     return false;
  }
    if(e.ctrlKey && e.keyCode == 'S'.charCodeAt(0)) {
     return false;
  }
}
</script>
</html>
<?php if(logged_in()){ ?>
          <script type="text/javascript">
            window.location = "index";
          </script>
<?php } ?>









