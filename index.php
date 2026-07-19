<?php
    session_start();
    require_once 'configs.php';
    global $CONFIGS;
    $conf = $CONFIGS;
    $link = $conf['url'][0];
    if(file_exists('configs.php')){
        header("$link/views/error/404.php");

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once 'views/layout/head.php'; ?>
	<title><?= $conf['app']['name'] ?> &reg; - Admin Panel </title>
</head>
<body>
<!-- PRELOADER -->
<?= include_once 'loader.php' ?>
<div id="main">

</div>
</body>
<script>
	$(function(){
		handlePreloader();
		// location.href = '';
	});
</script>
</html>

