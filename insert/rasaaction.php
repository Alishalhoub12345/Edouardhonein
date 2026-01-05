<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblrasa
			(rasaTitle,rasaText,rasaPage)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\',
				    \''.encodeHTMLdata($_POST['newstext']).'\',
				  '.$page.'
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:rasa.php?var=7');

  ?>
  <? ob_flush(); ?>