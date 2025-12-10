<!DOCTYPE Html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head>
    <title>Customer Relationship Management (CRM) System</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link type="text/css" rel="Stylesheet" href="../css/style.css" />
    <?php
    if (defined('SERVER_ROOT')) {
        $phpgrid_path = SERVER_ROOT;
        echo '<script src="' . $phpgrid_path . '/js/jquery-2.1.4.min.js"></script>' . "\n";
        echo '<link rel="stylesheet" type="text/css" href="' . $phpgrid_path . '/css/start/jquery-ui.css" />' . "\n";
        echo '<link rel="stylesheet" type="text/css" href="' . $phpgrid_path . '/css/ui.jqgrid.css" />' . "\n";
        echo '<script src="' . $phpgrid_path . '/js/i18n/grid.locale-pt-br.js"></script>' . "\n";
        echo '<script src="' . $phpgrid_path . '/js/jquery.jqGrid.min.js"></script>' . "\n";
    }
    ?>
  </head>
  <body>
  <h1>My Custom CRM</h1>