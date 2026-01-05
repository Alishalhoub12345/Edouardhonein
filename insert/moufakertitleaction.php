<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblmoufakermain
			(moufakermainTitle)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\'
				    
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:moufakertitle.php');

  ?>
  <? ob_flush(); ?>