
<?php
$conn = mysqli_connect("localhost:4307", "root", "", "bonafide_db");

if ($conn) {
    echo "Connected!";
} else {
    echo "Connection failed: " . mysqli_connect_error();
}

?>