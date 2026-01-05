<?php error_reporting(E_ALL^E_NOTICE);?>
<?php session_start();?>
<?php 
	/*if($_SESSION['userName']=="" && $_POST['txtusername']=="")
	{?>
	<script type="text/javascript">document.location.href = 'http://www.admin.in2info.com';</script>
	<?php }else if($_SESSION['userName']=="" && $_POST['txtusername']!=""){
		$_SESSION['userName']=$_POST['txtusername'];
	}*/
	?>
<HTML>
<HEAD>
<TITLE>Edouard Honein - Insert Section</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1256" />
<link rel="stylesheet" type="text/css" href="css/adm.css">
<?php session_start();?>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0 MARGINWIDTH=0 MARGINHEIGHT=0 alink="#000000" vlink="#000000"  link="#000000">




<table align="center" width="1027" cellpadding="0" cellspacing="0">
<tr> 
    <td colspan="2"><TABLE  BORDER=0  CELLPADDING=0 CELLSPACING=0>
       
        <TR> 
          <TD COLSPAN=3 align="left"><img src="images/adm_top.jpg" width="1000" border="0" usemap="#Map"></TD>
        </TR>
      </TABLE>
     </td>
</tr>
<tr bgcolor="#f4f4f4" style="background:url(images/sepleft.jpg);width:1000px;">
	  <!--<TD width="193" style="background:url(images/sepleft.jpg); width:100x;">&nbsp;</TD>-->
    <td width="900"  valign="bottom">
                                            

<table border="0" height="28" cellpadding="0" cellspacing="0">
            <tr align="center">
           
<?php if($_GET['var']==1 || $_GET['var']==""){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="insert.php?var=1"  class="menu" style="color:#880000;" >
           			 About</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="insert.php?var=1"  class="menu"  >
           			  About</a>                </td>    
              <?php }?>
              
              
      <?php if($_GET['var']==2){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="moufakertitle.php?var=2"  class="menu" style="color:#880000;" >
           			 Story Title</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="moufakertitle.php?var=2"  class="menu"  >
           			  Story Title</a>                </td>    
              <?php }?>        
              
              
              <?php if($_GET['var']==3){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="story.php?var=3"  class="menu" style="color:#880000;" >
           			 Story</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="story.php?var=3"  class="menu"  >
           			  Story</a>                </td>    
              <?php }?>   
             
			 
			 <?php if($_GET['var']==4){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="kitabatadabiatitle.php?var=4"  class="menu" style="color:#880000;" >
           			 Adabia Title</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="kitabatadabiatitle.php?var=4"  class="menu"  >
           			  Adabia Title</a>                </td>    
              <?php }?>
              
              <?php if($_GET['var']==5){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="adabia.php?var=5"  class="menu" style="color:#880000;" >
           			 Adabia</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="adabia.php?var=5"  class="menu"  >
           			  Adabia</a>                </td>    
              <?php }?>
             
             
             <?php if($_GET['var']==6){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="rasatitle.php?var=6"  class="menu" style="color:#880000;" >
           			 Rasaa Title</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="rasatitle.php?var=6"  class="menu"  >
           			  Rasaa Title</a>                </td>    
              <?php }?>
              
              
              <?php if($_GET['var']==7){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="rasa.php?var=7"  class="menu" style="color:#880000;" >
           			 Rasaa</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="rasa.php?var=7"  class="menu"  >
           			  Rasaa</a>                </td>    
              <?php }?>
             
              
                <?php if($_GET['var']==8){?>
                             <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button1.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button1.png)';" background="images/button1.png" >
            <a href="mounasabat.php?var=8"  class="menu" style="color:#880000;" >
           			 Mounasabat</a>               </td>    
            <?php }else{?>
                <td width="115" style="height:28px;" onMouseOver="this.style.backgroundImage='url(images/button-o.png)';" 
            onmouseout="this.style.backgroundImage='url(images/button.png)';" background="images/button.png" >
            <a href="mounasabat.php?var=8"  class="menu"  >
           			  Mounasabat</a>                </td>    
              <?php }?>
              <td width="000" align="right"><input type="button" name="Logout" value="Logout" onClick="javascript:window.location.href='logout.php';"></td>
                                            
        </tr>
    </table>
            
          
            
  </td>
</tr>

</table>



<map name="Map"><area shape="rect" coords="92,53,222,75" href="mailto:soupport@in2info.com"></map>