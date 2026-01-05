<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblmounasabat
			(mounasabatTitle,mounasabatText,mounasabatPage)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\',
				    \''.encodeHTMLdata($_POST['newstext']).'\',
				  '.$page.'
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:mounasabat.php?var=8');

  ?>
  <? ob_flush(); ?>