<?php
 $db = mysqli_connect('localhost', 'sgtransport_user','pms@sec786','sgtransport_db') or
        die ('Unable to connect. Check your connection parameters.');
        mysqli_select_db($db, 'sgtransport_db' ) or die(mysqli_error($db));
