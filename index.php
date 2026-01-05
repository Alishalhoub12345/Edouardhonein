<?php error_reporting(E_ALL^E_NOTICE);?>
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
  $bg = array('images/bgblue.jpg'); // array of filenames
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

</style>

</head>

<body style="background-color:#0400a9;">
 <table border="0" cellpadding="0" cellspacing="0" width="980" align="center" class="shadow2">
<!--<tr><td height="20"></td></tr>-->

  <tr>
     <td>
<table border="0" cellpadding="0" cellspacing="0" width="980" align="center" style="background-image:url(<?php echo $selectedBg; ?>);background-position:center; background-repeat:no-repeat; height:700px" dir="rtl" id="yourid">
  <tr><td height="40" colspan="2"></td></tr>
 <?php  include "top.php";?>
  <tr><td height="20" colspan="2"></td></tr>
  <tr>
   
  </tr>
</table>
</td>
</tr>
<tr><td height="2" bgcolor="#FFFFFF"></td></tr>
<!--<tr><td class="footer1" height="120">
<div style="font-size:16px; margin-right:60px;">
<h1>&#1607;&#1584;&#1575; &#1575;&#1604;&#1605;&#1608;&#1602;&#1593; &#1602;&#1610;&#1583; &#1575;&#1604;&#1573;&#1606;&#1588;&#1575;&#1569;</h1>
<h3>&#1610;&#1585;&#1580;&#1609; &#1575;&#1604;&#1573;&#1578;&#1589;&#1575;&#1604; &#1576;&#1606;&#1575; &#1593;&#1604;&#1609; &#1575;&#1604;&#1576;&#1585;&#1610;&#1583; &#1575;&#1604;&#1575;&#1604;&#1603;&#1578;&#1585;&#1608;&#1606;&#1610; &#1575;&#1604;&#1578;&#1575;&#1604;&#1610;:
<a href="mailto:info@edouardhonein.com" class="mouseover">info@edouardhonein.com</a>
</h3>
</div>
</td></tr>-->
<?php  include "footer.php";?>
<tr><td height="20" bgcolor="0400a9"></td></tr>
</table>
</body>
</html>
