<?php
//Logout ka kaam admin ki session ko destroy karna hota hai, taki jab admin logout kare toh usko wapas login page pe bhej diya jaye.
session_start();
session_destroy();
header("Location: login.php");
exit();
?>
