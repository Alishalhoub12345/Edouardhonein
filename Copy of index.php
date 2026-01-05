<?php error_reporting(E_ALL^E_NOTICE);?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edward Henein</title>
<link href="style.css" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="scripts/jquery.js"></script>
	<script type="text/javascript" src="scripts/jquery.slideshow.min.js"></script>
	
	<script type="text/javascript">
		$(document).ready(function() {
			$('#slideshow').slideshow({
				timeout: 2000,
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
</style>

</head>

<body>
<table border="0" cellpadding="0" cellspacing="0" width="980" align="center">
  <tr><td height="40" colspan="2"></td></tr>
  <tr>
    <td colspan="2">
       <table border="0" cellpadding="0" cellspacing="0" width="980" align="center">
          <tr>
            <td height="50" width="3" bgcolor="#FFFFFF"></td>
            <td width="27"></td>
            <td valign="middle" width="200" class="logo">EDWARD HNEIN</td>
            <td width="50"></td>
            <td><a href="index.php" class="title">HOME</a></td><td width="5"></td>
            <td><a href="about.php" class="title">ABOUT</a></td><td width="5"></td>
            <td><a href="portraits.php" class="title">PORTRAITS</a></td><td width="5"></td>
            <td><a href="documentary.php" class="title">DOCUMENTARY</a></td><td width="5"></td>
            <td><a href="contactus.php" class="title">CONTACT US</a></td>
            
          </tr>
       </table>
    </td>
  </tr>
  <tr><td height="20" colspan="2"></td></tr>
  <tr>
    <td width="280" bgcolor="#FFFFFF" height="600"></td>
    <td width="700" valign="top">
    <div>
        
        <div id="slideshow" style="z-index:-1">
        
        <img src="images/edward1.jpg" width="700" />
        <img src="images/edward12.jpg" width="700" />
        <img src="images/edward6.jpg" width="700" />
        </div>
        
    </div>
    
    
    </td>
  </tr>
</table>

</body>
</html>
