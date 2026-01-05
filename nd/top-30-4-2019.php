<?php error_reporting(E_ALL^E_NOTICE);?>
<?php include_once"query.php";?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml" lang="ar" xml:lang="ar" > 
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=windows-1256" />
<meta http-equiv="Content-Language" content="ar-sy"> 
<meta charset="UTF-8" />
<link  type="text/css" href="style.css" rel="stylesheet" />

<title>Notre dame de la D&eacute;livrance - Zalka &nbsp; --- &nbsp; &#1585;&#1593;&#1610;&#1577; &#1587;&#1610;&#1583;&#1577; &#1575;&#1604;&#1606;&#1580;&#1575;&#1577; - &#1575;&#1604;&#1586;&#1604;&#1602;&#1575; </title>



<script type="text/javascript" src="scripts/jquery.js"></script>
<script type="text/javascript">
$(document).ready(function() {
		$('.myMenu > li').bind('mouseover', openSubMenu);
		$('.myMenu > li').bind('mouseout', closeSubMenu);
		
		function openSubMenu() {
			$(this).find('ul').css('visibility', 'visible');	
		};
		
		function closeSubMenu() {
			$(this).find('ul').css('visibility', 'hidden');	
		};
				   
});


$(document).ready(function() {
		$('.myMenu2 > li').bind('mouseover', openSubMenu);
		$('.myMenu2 > li').bind('mouseout', closeSubMenu);
		
		function openSubMenu() {
			$(this).find('ul').css('visibility', 'visible');	
		};
		
		function closeSubMenu() {
			$(this).find('ul').css('visibility', 'hidden');	
		};
				   
});
</script>
	<script type="text/javascript" src="scripts/jquery.slideshow.min.js"></script>
	
	<script type="text/javascript">
		$(document).ready(function() {
			$('#slideshow').slideshow({
				timeout: 4000,
				type: 'sequence',//random
				pauselink: 'pause1',
				pausecallback: function(self){
					self.html('Play')
				},
				playcallback: function(self){
					self.html('Pause');
				}
			});
			$('#slideshow1').slideshow({
				timeout: 4000,
				type: 'sequence',//random
				pauselink: 'pause1',
				pausecallback: function(self){
					self.html('Play')
				},
				playcallback: function(self){
					self.html('Pause');
				}
			});
			$('#slideshow2').slideshow({
				timeout: 4000,
				fadetime: 4000,
				type: 'sequence',
				pauselink: 'pause2'
			});
	        });
	</script>
    
  

    
</head>

<body>
<script language="JavaScript1.2">mmLoadMenus();</script>
<table border="0" cellpadding="0" cellspacing="0" width="920" align="center" dir="rtl" class="shadow">
  <tr>
    <td height="262"><div style="position:absolute; margin-right:20px;">
    <a href="index.php"><img src="images/title.png" border="0" /></a></div>
    <div><div id="slideshow" style="z-index:-1; height:262px; position:fixed">
        <img src="images/cover2345.jpg" />
        <img src="images/ndzalka1.jpg" />
    	<img src="images/top3.jpg" />
<!--        <img src="images/moukhalla3.jpg"/> -->
       <!--<img src="images/cover103.jpg"/>-->
       <!--<img src="images/abras-2.jpg"/>-->
	   <img src="images/a3ma.jpg"/>
	   <!-- <img src="images/salib.jpg"/> -->
	   <!-- <img src="images/3adra.jpg"/> -->
</div></div>
    </td>
  </tr>
  
  <tr>
    <td height="50">
    <?php include_once"menu.php"; ?>
        
    </td>
  </tr>
 
  <tr>
    <td valign="top" bgcolor="#FFFFFF">