<div id="menu">
  <ul>
    <?php 
      $page = isset($currentPage) ? $currentPage : (isset($_GET['currentPage']) ? $_GET['currentPage'] : '');
    ?>
    <li><a href="tasks.php" <?php if($page == 'tasks') echo 'class="active"'; ?>>Tasks</a></li>
    <li><a href="leads.php" <?php if($page == 'leads') echo 'class="active"'; ?>>Leads</a></li>
    <li><a href="opportunity.php" <?php if($page == 'opportunities') echo 'class="active"'; ?>>Opportunities</a></li>
    <li><a href="customerwon.php" <?php if($page == 'customerwon') echo 'class="active"'; ?>>Customers/Won</a></li>
  </ul>
</div>
