<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Edouard Honein</title>
<link href="style.css" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="scripts/jquery.js"></script>
	<script type="text/javascript" src="scripts/jquery.slideshow.min.js"></script>
	
	<script type="text/javascript">
		$(document).ready(function() {
			$('#slideshow').slideshow({
				timeout: 5000,
				type: 'sequence',//random
				pauselink: 'pause1',
				pausecallback: function(self){
					self.html('Play')
				},
				playcallback: function(self){
					self.html('Pause');
				}
			});
		});
		
		
		$(function(){

    /*
    Add this code to every page.

    We start by hiding the body, and then fading it in.
    */
    $('body').hide().fadeIn('fast');

    /*
    Now we deal with all 'a' tags...
    */
    $('a').click(function(){
        /*
        Get the url from this anchors href
        */
        var link = $(this).attr('href');
        /*
        Fade out the whole page
        */
        $('body').fadeOut('fast', function(){
            /*
            When that's done (on the 'callback') send the browser to the link.
            */
            window.location.href = link;
        });
        return false;
    });

});
		
	</script>
<?php
  $bg = array('images/homeblue.jpg'); // array of filenames
  $i = rand(0, count($bg)-1); // generate random number size of the array
  $selectedBg = "$bg[$i]"; // set variable equal to which random filename was chosen
?>  
    


<style type="text/css"> 
	.slideTogglebox{
	margin-top:0px;
		/*background-color:#000000;*/
		display:none;
		position:absolute;
		/*opacity:0.7;filter:alpha(opacity=70); filter: progid:DXImageTransform.Microsoft.Alpha(opacity=70);*/ color:#FFFFFF 
	}
	.clear{
		clear:both;
		
	}
	.footer1{
    font-family:'GE Dinar Two Light', Arial;
    background-color:#0400a9;
    color:#ffffff;
    font-size:12px;
	width:759px;
}

h1 {
	
	font-size:24px;
	padding: 0px 0px;
	margin: -3px 0px 10px 0px;
	color:#FFF;
	font-weight:bold;
	
}
h2 {
	
	font-size:20px;
	padding: 0px 0px;
	margin: -20px 0px 15px 0px;
	color:#FFF;
	
}

h3 {
	
	font-size:16px;
	padding: 0px 0px;
	margin: -20px 60px 15px 0px;
	color:#FFF;
	
}

</style>

</head>

<body>
 <table border="0" cellpadding="0" cellspacing="0" width="759" align="center">
<tr><td height="60"></td></tr>

  <tr>
     <td valign="top">
<table border="0" cellpadding="0" cellspacing="0" width="600" align="center" style="background-image:url(<?php echo $selectedBg; ?>);background-position:top; background-repeat:no-repeat; height:459px" dir="rtl" id="yourid">
  <tr><td height="70" colspan="2"></td></tr>
 <?php  include "toptest.php";?>
  <tr><td height="320">
  <?php if($_GET['page']==1){?>
  <h3>&#1573;&#1583;&#1608;&#1575;&#1585; &#1581;&#1606;&#1610;&#1606; &#1575;&#1604;&#1608;&#1586;&#1610;&#1585;
</h3>
  <?php } else if($_GET['page']==2) {?>
  <h3>&#1573;&#1583;&#1608;&#1575;&#1585; &#1581;&#1606;&#1610;&#1606; &#1608;&#1575;&#1604;&#1580;&#1576;&#1607;&#1577; &#1575;&#1604;&#1608;&#1591;&#1606;&#1610;&#1577;
</h3>
  <?php } else if($_GET['page']==3) {?>
  <h3>&#1605;&#1580;&#1604;&#1577; &#1575;&#1604;&#1601;&#1589;&#1608;&#1604;
</h3>
  <?php } else if($_GET['page']==4) {?>
  <h3>&#1605;&#1602;&#1575;&#1604;&#1575;&#1578; &#1576;&#1608; &#1575;&#1576;&#1585;&#1575;&#1607;&#1610;&#1605;
</h3>
  <?php } else if($_GET['page']==5) {?>
  <h3>&#1605;&#1602;&#1575;&#1604;&#1575;&#1578; &#1605;&#1578;&#1601;&#1585;&#1602;&#1577;
</h3>
  <?php } else if($_GET['page']==6) {?>
  <h3>&#1575;&#1585;&#1588;&#1610;&#1601; &#1575;&#1604;&#1589;&#1608;&#1578;
</h3>
  <?php } else if($_GET['page']==7) {?>
  <h3>&#1571;&#1585;&#1588;&#1610;&#1601; &#1575;&#1604;&#1571;&#1601;&#1604;&#1575;&#1605;
</h3>
  <?php } else if($_GET['page']==8) {?>
  <h3>&#1575;&#1585;&#1588;&#1610;&#1601; &#1575;&#1604;&#1603;&#1578;&#1576;
</h3>
   <?php } else if($_GET['page']==9) {?>
  <h3>&#1604;&#1605;&#1593;&#1604;&#1608;&#1605;&#1575;&#1578;&#1603; &#1575;&#1604;&#1575;&#1590;&#1575;&#1601;&#1610;&#1577;
</h3>
  <?php } else if($_GET['page']==10) {?>
  <h3>&#1604;&#1583;&#1610;&#1603; &#1605;&#1582;&#1591;&#1608;&#1591;&#1575;&#1578; &#1594;&#1610;&#1585; &#1605;&#1606;&#1588;&#1608;&#1585;&#1577; 

</h3>
  <?php } ?>
  </td></tr>
  <tr><td height="2" bgcolor="#FFFFFF"></td></tr>
<tr><td  height="120" class="footer1" width="500" >
<div style="font-size:14px; margin-right:60px; width:459px;">
<h2>&#1607;&#1584;&#1607; &#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1602;&#1610;&#1583; &#1575;&#1604;&#1575;&#1606;&#1588;&#1575;&#1569;</h2>

</h3>
</div>
</td></tr>
</table>
</td>
</tr>

<?php //include "footerindex.php";?>
<tr><td height="20"></td></tr>
</table>
</body>
</html>
