<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblrasamain
			(rasamainTitle)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\'
				    
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:rasatitle.php?var=6');

  ?>
  <? ob_flush(); ?>