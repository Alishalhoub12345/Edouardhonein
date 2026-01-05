<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];
$id = $_POST['subcatid'];

$sqladd = 'INSERT INTO  tblitems
			(itemTitle,itemText,itemPage,subcatId)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\',
				    \''.encodeHTMLdata($_POST['newstext']).'\',
				  '.$page.',
				  '.$id.'
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:main.php?var=10');

  ?>
  <? ob_flush(); ?>