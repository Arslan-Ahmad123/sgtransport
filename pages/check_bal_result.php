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
            width: 15%;
            overflow: hidden;
          }
          tr td
          {
            width: 15%;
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


</style>
</head>
<?php 


?>
<body class="">
  <div class="wrapper ">
     <div class="content">
     
       

  

        <div class="panel" style=" margin-top: 0px">
          <div class="panel-heading" style="background-color: #4e73df; border-radius: 4px 4px 0px 0px">
          <h3 class="panel-title" style="color: white; padding-left:15px; padding-top:8px; padding-bottom: 8px; font-size: 16px" ><b><i class="fa fa-reorder" style="color:white"></i> Debited Account(s)</b></h3>
          
          </div>

          <div class="panel-body" style="border:1px solid #66615B; margin-top: -10px; padding:20px">
         <table id="example1" class="table table-striped table-bordered table-responsive" style="max-width: 100%; text-align:center; border: 1px solid black; background-color: white;" >
           
        <thead>
            <tr style="border: 1px solid black;">
                <th style="border: 1px solid black;">Code</th>
                <th style="border: 1px solid black;">Name</th>
                <th style="border: 1px solid black;">Contact</th>
                <th style="border: 1px solid black;">Debit</th>

            </tr>
        </thead>
        <tbody  style="">
      <?php


                  $num=0;
                  $exe_cust = $db->query("SELECT * FROM  customer_account");
                  $exe_emp = $db->query("SELECT * FROM  employee_aacount");
                  while($row_cust = $exe_cust->fetch_assoc())
                  {
                      $credit = 0;
                  $debit = 0;
                  
                  $acc_id  = $row_cust['acc_code'];
                  $exe_db = $db->query("SELECT * FROM day_book WHERE code ='$acc_id'");
                  if ($exe_db->num_rows > 0) {
                    while ($row = $exe_db->fetch_assoc()) {
                 
                     
                       
                       
                        
                           if ($row['list_hint'] == 'debit') {
                            
                            $debit = $debit + $row['amount'] * 1;
                          } 

                           if ($row['list_hint'] == 'credit') {
                            
                            $credit = $credit + $row['amount'] * 1;
                          }
                        
                        
                      
                    }
                  }
                  $exe_pi = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id' AND status=1");
                  if ($exe_pi->num_rows > 0) {
                    while ($row_pi = $exe_pi->fetch_assoc()) {
                      $id_pi = $row_pi['id'];
                      $exe_pi_pro = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi'");
                      while ($row_pi_pro = $exe_pi_pro->fetch_assoc()) {
                     
                        
                        
                        
                          
                                                                $tot_pro = $row_pi_pro['pro_qty'] * $row_pi_pro['pro_pur_amount'];
                                                                $credit = $credit + $tot_pro * 1;

                                                        
                         
                                                                
                    
                      
                      }
                      if(($row_pi['carrier']*1)>0)
                      {
                      
                      	   
                          
                          
                                                                
                                                                $credit = $credit+$row_pi['carrier'];

                                                            
                          
                      
                      	


                      }
                                        if(($row_pi['discount']*1)>0)
                      {
                      
                      	  
                          
                                                                
                                                                $credit = $credit-$row_pi['discount'];

                                                            
                      
                      	 


                      }
                    }
                  }

                  $exe_si = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id' AND status=1 AND inv_status=1" );
                  if ($exe_si->num_rows > 0) {
                    while ($row_si = $exe_si->fetch_assoc()) {
                      $id_si = $row_si['id'];
                      $exe_si_pro = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si'");
                      while ($row_si_pro = $exe_si_pro->fetch_assoc()) {
                     
                        
                         
                         
                          
                          
                                                               
                                                                
                          
                        
                                                                if ($row_si_pro['p_dis_per'] == 0) {
                                                                  $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $row_si_pro['p_dis_Rs']);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_si_pro['pro_sale_amount'] * $row_si_pro['p_dis_per'] / 100) ;
                                                                  $tot_pro_s = $row_si_pro['pro_qty'] * ($row_si_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $debit = $debit + $tot_pro_s * 1;
                                                                }

                                                            
                          
                      
                
                      }
                      if(($row_si['carrier']*1)>0)
                      {
                      	
                      	 
                              
                         										
                                                                $debit = $debit+$row_si['carrier'];
                                                                
                                                            
                        
                      	


                      }
                                        if(($row_si['discount']*1)>0)
                      {
                      
                      	          
                           									
                                                                $debit = $debit-$row_si['discount'];
                                                                
                                                            
                        
                      	


                      }
                                                              if(($row_si['advance_tot']*1)>0)
                      {
                      
                                  
                                            
                                                                $debit = $debit-$row_si['advance_tot'];
                                                                
                                                            
                        
                        


                      }
                    }
                  }
                   $exe_ri = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id' AND status=1");
                  if ($exe_ri->num_rows > 0) {
                    while ($row_ri = $exe_ri->fetch_assoc()) {
                      $id_ri = $row_ri['id'];
                      $exe_ri_pro = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri'");
                      while ($row_ri_pro = $exe_ri_pro->fetch_assoc()) {
                      
                         
                                                               
                                                                
                          
                              
                                                                if ($row_ri_pro['p_dis_per'] == 0) {
                                                                  $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $row_ri_pro['p_dis_Rs']);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                } else {
                                                                  $per_dis_spro = ($row_ri_pro['pro_sale_amount'] * $row_ri_pro['p_dis_per'] / 100) ;
                                                                  $tot_pro_s = $row_ri_pro['pro_qty'] * ($row_ri_pro['pro_sale_amount'] - $per_dis_spro);
                                                                  $credit = $credit + $tot_pro_s * 1;
                                                                }

                                                                

                                                                
                        
                
                      }
                      if(($row_ri['carrier']*1)>0)
                      {
                      
                      	   
                              
                         										
                                                                $credit = $credit+$row_ri['carrier'];
                                                                
                                                            
                          
                      	


                      }
                                        if(($row_ri['discount']*1)>0)
                      {
                      	
                      	      
                           									 
                                                                $credit = $credit-$row_ri['discount'];
                                                                
                                                               
                          
                                                               
                          											
                                                                
                        

                                                                
                        
                      	


                      }
                    }
                  }
                  
                   $tot_si = $credit - $debit;
                         if ($tot_si < 0) {
                                              ?>
        
        
       
            <tr style="border: 1px solid black;">
                <td style="border: 1px solid black;"><?php echo $acc_id; ?></td>
                <td style="border: 1px solid black;"><?php echo $row_cust['acc_name'];; ?></td>
                <td style="border: 1px solid black;"><?php echo $row_cust['acc_mobile'];; ?></td>
                <td style="border: 1px solid black;"><?php echo  $tot_si * (-1);?></td>
                
              
            </tr>


      
   
 
                                              <?php
                                                                  
                                                                } 
}



                
                                  while($row_emp = $exe_emp->fetch_assoc())
                  {
                      $credit = 0;
                  $debit = 0;
                  
                  $acc_id_e  = $row_emp['cust_id'];
                  $exe_db_e = $db->query("SELECT * FROM day_book WHERE code ='$acc_id_e'");
                  if ($exe_db_e->num_rows > 0) {
                    while ($row_e = $exe_db_e->fetch_assoc()) {
                 
                     
                       
                       
                        
                           if ($row_e['list_hint'] == 'debit') {
                            
                            $debit = $debit + $row_e['amount'] * 1;
                          } 

                           if ($row_e['list_hint'] == 'credit') {
                            
                            $credit = $credit + $row_e['amount'] * 1;
                          }
                        
                        
                      
                    }
                  }
                  $exe_pi_e = $db->query("SELECT * FROM purchase_invoices WHERE cust_id ='$acc_id' AND status=1");
                  if ($exe_pi_e->num_rows > 0) {
                    while ($row_pi_e = $exe_pi_e->fetch_assoc()) {
                      $id_pi_e = $row_pi_e['id'];
                      $exe_pi_pro = $db->query("SELECT * FROM purchase_invoices_products WHERE pur_list_id ='$id_pi_e'");
                      while ($row_pi_pro = $exe_pi_pro->fetch_assoc()) {
                     
                        
                        
                        
                          
                                                                $tot_pro = $row_pi_pro['pro_qty'] * $row_pi_pro['pro_pur_amount'];
                                                                $credit = $credit + $tot_pro * 1;

                                                        
                         
                                                                
                    
                      
                      }
                      if(($row_pi['carrier']*1)>0)
                      {
                      
                      	   
                          
                          
                                                                
                                                                $credit = $credit+$row_pi['carrier'];

                                                            
                          
                      
                      	


                      }
                                        if(($row_pi['discount']*1)>0)
                      {
                      
                      	  
                          
                                                                
                                                                $credit = $credit-$row_pi['discount'];

                                                            
                      
                      	 


                      }
                    }
                  }

                  $exe_si_e = $db->query("SELECT * FROM sale_invoices WHERE cust_id ='$acc_id_e' AND status=1 AND inv_status=1");
                  if ($exe_si_e->num_rows > 0) {
                    while ($row_si_e = $exe_si_e->fetch_assoc()) {
                      $id_si_e = $row_si_e['id'];
                      $exe_si_pro_e = $db->query("SELECT * FROM sale_invoices_products WHERE sale_inv_id ='$id_si_e'");
                      while ($row_si_pro_e = $exe_si_pro_e->fetch_assoc()) {
                     
                        
                         
                         
                          
                          
                                                               
                                                                
                          
                        
                                                                if ($row_si_pro_e['p_dis_per'] == 0) {
                                                                  $tot_pro_s_e = $row_si_pro_e['pro_qty'] * ($row_si_pro_e['pro_sale_amount'] - $row_si_pro_e['p_dis_Rs']);
                                                                  $debit = $debit + $tot_pro_s_e * 1;
                                                                } else {
                                                                  $per_dis_spro_e = ($row_si_pro_e['pro_sale_amount'] * $row_si_pro_e['p_dis_per'] / 100) ;
                                                                  $tot_pro_s_e = $row_si_pro_e['pro_qty'] * ($row_si_pro_e['pro_sale_amount'] - $per_dis_spro_e);
                                                                  $debit = $debit + $tot_pro_s_e * 1;
                                                                }

                                                            
                          
                      
                
                      }
                      if(($row_si_e['carrier']*1)>0)
                      {
                      	
                      	 
                              
                         										
                                                                $debit = $debit+$row_si_e['carrier'];
                                                                
                                                            
                        
                      	


                      }
                                        if(($row_si_e['discount']*1)>0)
                      {
                      
                      	          
                           									
                                                                $debit = $debit-$row_si_e['discount'];
                                                                
                                                            
                        
                      	


                      }
                                                             if(($row_si_e['advance_tot']*1)>0)
                      {
                      
                                  
                                            
                                                                $debit = $debit-$row_si_e['advance_tot'];
                                                                
                                                            
                        
                        


                      }

                    }
                  }
                   $exe_ri_e = $db->query("SELECT * FROM return_invoices WHERE cust_id ='$acc_id_e' AND status=1");
                  if ($exe_ri_e->num_rows > 0) {
                    while ($row_ri_e = $exe_ri_e->fetch_assoc()) {
                      $id_ri_e = $row_ri_e['id'];
                      $exe_ri_pro_e = $db->query("SELECT * FROM return_invoices_products WHERE sale_inv_id ='$id_ri_e'");
                      while ($row_ri_pro_e = $exe_ri_pro_e->fetch_assoc()) {
                      
                         
                                                               
                                                                
                          
                              
                                                                if ($row_ri_pro_e['p_dis_per'] == 0) {
                                                                  $tot_pro_s_e = $row_ri_pro_e['pro_qty'] * ($row_ri_pro_e['pro_sale_amount'] - $row_ri_pro_e['p_dis_Rs']);
                                                                  $credit = $credit + $tot_pro_s_e * 1;
                                                                } else {
                                                                  $per_dis_spro_e = ($row_ri_pro_e['pro_sale_amount'] * $row_ri_pro_e['p_dis_per'] / 100) ;
                                                                  $tot_pro_s_e = $row_ri_pro_e['pro_qty'] * ($row_ri_pro_e['pro_sale_amount'] - $per_dis_spro_e);
                                                                  $credit = $credit + $tot_pro_s_e * 1;
                                                                }

                                                                

                                                                
                        
                
                      }
                      if(($row_ri_e['carrier']*1)>0)
                      {
                      
                      	   
                              
                         										
                                                                $credit = $credit+$row_ri_e['carrier'];
                                                                
                                                            
                          
                      	


                      }
                                        if(($row_ri_e['discount']*1)>0)
                      {
                      	
                      	      
                           									 
                                                                $credit = $credit-$row_ri_e['discount'];
                                                                
                                                               
                          
                                                               
                          											
                                                                
                        

                                                                
                        
                      	


                      }
                    }
                  }
                  
                   $tot_si_e = $credit - $debit;
                         if ($tot_si_e < 0) {
                                              ?>
        
        
       
            <tr style="border: 1px solid black;">
                <td style="border: 1px solid black;"><?php echo $acc_id_e; ?></td>
                <td style="border: 1px solid black;"><?php echo $row_emp['cust_name'];; ?></td>
                <td style="border: 1px solid black;"><?php echo $row_emp['cust_contact'];; ?></td>
                <td style="border: 1px solid black;"><?php echo  $tot_si_e * (-1);?></td>
                
              
            </tr>


      
   
 
                                              <?php
                                                                  
                                                                } 
}



                ?>
      </tbody>
         </table>
      </div>
  </div>
 
    
      </div>
  

  </div>
<?php
  include '../includes/footer.php';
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
      $(document).ready(function() {

 
 $('#example1').DataTable(
{
     "ordering": false
}
  );   
  });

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
              
                //   document.getElementById("badge_id").innerHTML = '<b>'+data+'</b>';
                  document.getElementById("badge_id_1").innerHTML = '<b>'+data+'</b>';

          }
        });
            
        }
  </script>


</body>

</html>
