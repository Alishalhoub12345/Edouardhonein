<? ob_start(); ?>

<?php include_once"encodeHtml.php"?>
<?php include_once"connection_open.php"?>

<?php
$page = $_POST['page'];

$sqladd = 'INSERT INTO  tblkitabatmain
			(kitabatmainTitle)
			VALUES
				( 
				  \''.encodeHTMLdata($_POST['newstitle']).'\'
				    
				  
  				)
		';
//echo $sqladd;
$rsadd=$conn->Execute($sqladd);
header('location:kitabatadabiatitle.php?var=4');

  ?>
  <? ob_flush(); ?>