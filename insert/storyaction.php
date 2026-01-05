<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblmoufaker
			(moufakerTitle,moufakerText,moufakerPage)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\',
				    \''.encodeHTMLdata($_POST['newstext']).'\',
				  '.$page.'
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:story.php?var=3');

  ?>
  <? ob_flush(); ?>