<?php
       $all_contents = "<table width='80%' align='center'>
            
                    
                    <tr>
                        <td style='font-family:Times New Roman;' align='left'>
                        <h2 style='font-family:Times New Roman; margin-top:10px; color:#034375' ><b>Used Sweden Machines</b></h2>
                        <div style='margin-top:20px'>
                        <b style='font-size:17px'>Mob:</b> <a href='tel:+92 (321) 7415373' style='font-size:17px'>+92 (321) 7415373</a><br>
                        <b style='font-size:17px'>Landline:</b> <a href='tel:+92 (55) 3845988' style='font-size:17px'>+92 (55) 3845988</a>
                        </div>
                        </td>
                        <td>
                        <center>
                    
                        <center>
                        </td>
                    <td style='font-family:Times New Roman;'  align='right'>
                    <div style='margin-top:55px'>
                        <b style='font-size:17px'>Website:</b> <a href='www.usedswedenmachines.com' style='font-size:17px'>www.usedswedenmachines.com</a><br>
                        <b style='font-size:17px'>Email:</b> <a href='mailto:info@usm.com.pk' style='font-size:17px'>info@usm.com.pk</a>
                    <div>
                        </td>
                    </tr>
                    <tr>
                    <td colspan='3' style='background-color:black; '><center><b style='font-size:17px; color:white'>" . strtoupper($product->company) . " Has Uploaded Machine Information</b></center></td>
                    </tr>
                    <br>
                
                    <tr style='padding:10px'>
                        <td colspan='3'>
                    <span align='right' style='font-size:15px'><b>Machine Name: </b>X-rays</span><br>
                    <span align='right' style='font-size:15px'><b>Your Name: </b>X-rays</span><br>
                    <span align='right' style='font-size:15px'><b>Email ID: </b>X-rays</span><br>
                    <span align='right' style='font-size:15px'><b>Phone #: </b>X-rays</span><br>
                    <span align='right' style='font-size:15px'><b>Technical Specification: </b>X-rays</span>
                    </td>
                    </tr>
                    <br>
                  <tr style='padding:10px; margin:10px'>
                    <td colspan='3'>
                                            <hr style='border:2px solid black'>

            
                    
                
                    
                    </td>
                
                    </tr>
";





        $all_contents .= '</table>';
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers .= 'From: <shahzaib@pms.net.pk>' . "\r\n";

        $subject =  "Shahzaib Iftikhar Uploaded Machine At Used Sweden Machines";
        mail("shahzaibiftikhar78@gmail.com", $subject, "$all_contents", $headers);
?>