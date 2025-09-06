 <?php
                        // Connecting to the Database
$servername = "sql202.epizy.com";
$username = "epiz_28889514";
$password = "FFihjUkHFO";
$database="epiz_28889514_idiscuss";

                    //create a connection

$conn=MySQLi_connect($servername, $username, $password,$database);
    //die if connection not successsful
if(!$conn)
{
    die("sorry we failed to connect ". mysqli_connect_error());
}

 ?