
        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer bg-white text-center" id="footer1" style="height:70px;bottom:0;overflow:hidden !important;width:82%;margin-top:auto;width:100%;">
        <div class="container my-auto w-100 mx-0 px-0">
          <div class="copyright my-auto w-100">
              <span><b>Copyright ©</b> <b style="color:black"><?php $query = "SELECT * FROM configuration";
    $exe = $db->query($query);
    $result = $exe->fetch_assoc();   
    echo  '<b>'.$result['site_footer'].'</b>'; ?> </b> </span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body"><?php $result = $db->query("SELECT * FROM users WHERE id='".$_SESSION['MEMBER_ID']."'")->fetch_assoc();
        echo ucfirst($result['first_name']).' '.ucfirst($result['last_name']); ?> are you sure do you want to logout?</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="../js/demo/datatables-demo.js"></script>
  <script src="../js/city.js"></script> 
  <script>
    // var height1=document.body.scrollHeight;
    // var height2=Math.max($(document).height(), $(window).height());
    // console.log($(document).height());
    // console.log(document.getElementsByClassName("content1")[0].offsetHeight);
    // console.log(screen.height);
    // console.log(window.innerHeight);
    // if(height1<850) {
    //     document.getElementById("footer1").style.position = "absolute";
        // document.body.overflow-x='hidden';
        // document.getElementById("footer1").style.overflow-x = "hidden !important";
        // $("#footer1").style.position='fixed';
        // $("#footer1").style.bottom='0';
    // }
      
  </script>
  


</body>

</html>

<?php
  include 'modal.php';
// JOB SELECT OPTION TAB
// 
mysqli_close($db);
      ?>