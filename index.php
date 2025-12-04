<?php   
require 'config.php';
  // Get the requested page from the URL
  $page = $_GET['page'] ?? 'login';
 require "controllers/". $page. ".php";
?>