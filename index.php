<?php
include 'includes/connection.php';
?>
<html>
<head>

<title>  
<?php $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
          echo $exe['site_title']; ?>
          </title>
  <link rel="icon" href="<?php 
          $exe = $db->query("SELECT * FROM configuration")->fetch_assoc();
          echo $exe['site_logo'];

   ?>">
</head>
<script language="javascript">
    window.location.href = "pages/index.php";
</script>
<!--<body>-->
<!--Go to <a href="pages/index.php">/pages/index.php</a>-->
<!--</body>-->
</html>