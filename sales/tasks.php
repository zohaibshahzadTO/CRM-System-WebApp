<?php
  use phpCtrl\C_DataGrid;
  require_once('../phpGrid_Lite/conf.php');
  include_once('../inc/head.php');
?>

<?php 
  $currentPage = 'tasks';
  include_once('../inc/menu.php'); 
?>

<h3>Tasks</h3>

<?php
  $dg = new C_DataGrid("SELECT id, Date, Notes, Is_New_Todo, Todo_Type_ID, Todo_Desc_ID, Todo_Due_Date, Contact, Task_Status, Task_Update, Sales_Rep FROM notes", "id", "notes");

  $dg -> set_col_readonly("id");
  
  $dg -> set_col_property("Is_New_Todo", array("editoptions" => array("defaultValue" => "0")));
  $dg -> set_col_property("Todo_Type_ID", array("editoptions" => array("defaultValue" => "1")));
  $dg -> set_col_property("Todo_Desc_ID", array("editoptions" => array("defaultValue" => "1")));
  $dg -> set_col_property("Task_Status", array("editoptions" => array("defaultValue" => "1")));
  $dg -> set_col_property("Sales_Rep", array("editoptions" => array("defaultValue" => "1")));
  
  $dg -> set_col_property("Date", array("editoptions" => array("defaultValue" => date("Y-m-d"))));
  
  $dg -> set_col_required("Date, Notes, Contact");

  $dg -> enable_edit("FORM", "CRUD");

  $dg -> display();
?>

<?php include_once('../inc/footer.php'); ?>
