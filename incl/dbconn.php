<?php

/* 
 * DB connection include file.
 */

mysqli_report(MYSQLI_REPORT_ERROR);
    $conn = new mysqli(
            //server_name, user_name, password, db_name
            "localhost", "dev", "ifs242dev","remedies"
            );
    //echo $conn->host_info . "\n";
  