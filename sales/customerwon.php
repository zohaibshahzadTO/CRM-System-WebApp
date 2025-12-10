<?php
  use phpCtrl\C_DataGrid;
  require_once('../phpGrid_Lite/conf.php');
  include_once('../inc/head.php');
?>

<?php 
  $currentPage = 'customerwon';
  include_once('../inc/menu.php');
?>

<h3>Customers / Won</h3>

<?php
  $dg = new C_DataGrid("SELECT * FROM contact", "id", "contact");
  $dg -> set_query_filter("Status = 3 && sales_rep = 1");
  $dg -> display();
?>

<?php include_once('../inc/footer.php'); ?>
