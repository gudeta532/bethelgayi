<?php
   session_start();
   session_destroy();
   
   
   $logout = "homepage.html";
   header("Location: $logout");

?> 
