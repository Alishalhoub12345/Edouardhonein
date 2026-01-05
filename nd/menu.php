<link href="style.css" rel="stylesheet" type="text/css">
<table border="0" cellpadding="0" cellspacing="0" width="920" height="50" dir="ltr" align="center" bgcolor="#3d2318">
        
        <!--<tr><td height="1" bgcolor="#c9b78f" colspan="15"></td></tr>-->
         <!--<tr><td bgcolor="#c9b78f" colspan="3"></td><td height="1" bgcolor="#3d2318" colspan="12"></td></tr>-->
        <tr height="50">
<td width="20" bgcolor="#3d2318"></td>
<td bgcolor="#3d2318" ><a href="index.php"><img src="images/logo.png" height="40" border="0" /></a></td>
<td width="20" bgcolor="#3d2318"></td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>
<td>
  <ul class="myMenu">
    <?php for($r1=0; $r1<6; $r1++){
	$sectionId=$row[$r1][0];
	?>
    <li><a href="items.php?var=2&sectionId=<?php echo $sectionId;?>" <?php if($row[$r1][0]==$_GET['sectionId']){?> style="background-color:#c9b78f; color:#ffffff;"<?php  }?>><?php echo $row[$r1][1];?></a>
       <ul style="border-right:none; z-index:4000">
        <?php 
		$obj=new connection();
	$obj->open();
		$queryCatMenu="SELECT catId, catName, section from tblcategory where section=".$sectionId;
//echo $queryCatMenu;
$resultatCatMenu=mysql_query($queryCatMenu,$obj->lnk);
$CatMenu=0;
while($rowCatMenu[$CatMenu]=mysql_fetch_row($resultatCatMenu))
{
//echo $rowCat[$Cat][1]; echo "<br>";

$CatMenu++;
}
		
		for($CatMenu1=0; $CatMenu1<$CatMenu; $CatMenu1++){?>
        <li style="z-index:5000;"><a href="items.php?var=2&sectionId=<?php echo $sectionId;?>&catId=<?php echo $rowCatMenu[$CatMenu1][0];?>" style="border-right:none;"  ><?php echo $rowCatMenu[$CatMenu1][1];?></a></li>
      <?php }?>
        </ul>
    </li>
 <?php }?>
</ul>
<?php //echo $rowCatMenu[0][2];//echo $_GET['sectionId'];?>
</td>
</tr>
</table>
<!--
<td style="width:auto" class="td" onmouseover="this.className='tdover'" onmouseout="this.className='td'" >&#1575;&#1604;&#1605;&#1580;&#1604;&#1577; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577;</td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>

<td style="width:auto" class="td" onmouseover="this.className='tdover'" onmouseout="this.className='td'" >&#1604;&#1580;&#1606;&#1577; &#1575;&#1604;&#1608;&#1602;&#1601;</td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>

<td style="width:auto" class="td" onmouseover="this.className='tdover'" onmouseout="this.className='td'" >&#1575;&#1604;&#1581;&#1610;&#1575;&#1577; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577; &#1575;&#1604;&#1575;&#1580;&#1578;&#1605;&#1575;&#1593;&#1610;&#1577;</td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>

<td style="width:auto" class="td" onmouseover="this.className='tdover'" onmouseout="this.className='td'" >&#1575;&#1604;&#1581;&#1610;&#1575;&#1577; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577; &#1575;&#1604;&#1585;&#1608;&#1581;&#1610;&#1577;</td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>


<td style="width:auto" onmouseover="this.className='tdover'; MM_showMenu(window.mm_menu_1022141915_0,-100,52,null,'link1')" onmouseout="this.className='td', MM_startTimeout();" class="td" name="link1" id="link1">&#1575;&#1604;&#1576;&#1585;&#1606;&#1575;&#1605;&#1580; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;</td>
<td width="1" bgcolor="#3d2318"><div style="width:1px;"></div></td>

<td style="width:auto" class="menucurrent">&#1585;&#1593;&#1610;&#1577; &#1587;&#1610;&#1583;&#1577; &#1575;&#1604;&#1606;&#1580;&#1575;&#1577;</td>
          
       </tr>
        
        <!--<tr><td bgcolor="#c9b78f" colspan="3"></td><td height="1" bgcolor="#3d2318" colspan="12"></td></tr>--
        <!--<tr><td height="1" bgcolor="#c9b78f" colspan="15"></td></tr>--
        
     </table>-->