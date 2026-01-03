<?php  
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
    $page_file = 'pages/' . $current_page . '.php';
    $page_title = ucfirst($current_page);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daev Cadiz | Personal Shopper - <?php echo $page_title; ?></title>
        <link href="style.css" rel="stylesheet">
    </head>
    <body>
        <div id="main-container">
            <?php require_once 'header.php'; ?>
            <?php require_once $page_file; ?>
            <?php require_once 'footer.php'; ?>
        </div>
    </body>
</html>
