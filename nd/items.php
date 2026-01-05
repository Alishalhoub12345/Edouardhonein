<?php include_once"top.php"; ?>
<script type="text/javascript">
var replaceDigits = function() {
	var map = ["&\#1632;","&\#1633;","&\#1634;","&\#1635;","&\#1636;", "&\#1637;","&\#1638;","&\#1639;","&\#1640;","&\#1641;"]
	document.body.innerHTML = document.body.innerHTML.replace(/\d(?=[^<>]*(<|$))/g, function($0) { return map[$0]});
}

</script>
      <table  border="0" cellpadding="0" cellspacing="0" width="920" align="center" bgcolor="#FFFFFF" >

        <tr>
         <td width="230" height="700" bgcolor="#f9f3e8" valign="top">
          <?php include_once"left.php"; ?>
         
         </td>
         <td width="690" valign="top">
        
            <table border="0" cellpadding="0" cellspacing="0" width="650" align="center">
                    <?php 
							  
	if($_GET['sectionId']!=''){
							  $querysection="SELECT * FROM sections WHERE ID=".$_GET['sectionId'];
								$resultatsection=mysql_query($querysection,$obj->lnk);
								while($sections=mysql_fetch_row($resultatsection))
							   {
								$sectionName=$sections[1];
								
		                       }}
								  ?>
                     <tr><td  height="10" align="left" style="font-size:11px; color:#371C00"> &gt; <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>" style="font-size:11px; color:#371C00"><?php echo $sectionName;?></a>
                     <?php if($_GET['catId']!=''){
					  $querycat="SELECT * FROM tblcategory WHERE catId=".$_GET['catId'];
								$resultatcat=mysql_query($querycat,$obj->lnk);
								while($cats=mysql_fetch_row($resultatcat))
									{
								$catName=$cats[1];
								
		}
					 ?>
                     &gt; <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>&catId=<?php echo $_GET['catId'];?>" style="font-size:11px; color:#371C00"><?php echo $catName;?></a>
                     <?php }?>
                     </td></tr>
                      <tr><td height="10"></td></tr>
                     <tr><td height="7">
                                    <?php if($_GET['sectionId']==11){?>
                <table dir="rtl" border="0" style="border-color:#FFFFFF; font-size:12px; font-family:Arial, Helvetica, sans-serif" cellspacing="0" cellpadding="5" width="100%" bgcolor="#f4f4f4">
  <tbody>
    <tr height="24">
      <td dir="rtl" height="24" width="417" colspan="6"><p align="center"><strong>&#1605;&#1608;&#1575;&#1593;&#1610;&#1583; &#1578;&#1605;&#1575;&#1585;&#1610;&#1606; &#1608;&#1582;&#1583;&#1605;&#1577; &#1575;&#1604;&#1580;&#1608;&#1602;&#1575;&#1578; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577;</strong></p></td>
    </tr>
   
    <tr height="24">
      <td dir="rtl" height="24"><p align="center"><strong>&#1575;&#1587;&#1605; &#1575;&#1604;&#1580;&#1608;&#1602;&#1577;</strong></p></td>
      <td dir="rtl"><p align="center"><strong>&#1605;&#1608;&#1593;&#1583; &#1575;&#1604;&#1578;&#1605;&#1585;&#1610;&#1606;</strong></p></td>
      <td dir="rtl"><p align="center"><strong>&#1605;&#1603;&#1575;&#1606; &#1575;&#1604;&#1578;&#1605;&#1585;&#1610;&#1606;</strong></p></td>
      <td dir="rtl"><p align="center"><strong>&#1582;&#1583;&#1605;&#1577; &#1602;&#1583;&#1617;&#1575;&#1587;</strong></p></td>
      <td dir="rtl"><p align="center"><strong>&#1575;&#1604;&#1593;&#1605;&#1585;</strong></p></td>
      <td dir="rtl"><p align="center"><strong>&#1575;&#1604;&#1605;&#1587;&#1572;&#1608;&#1604;</strong></p></td>
    </tr>
   
    <tr height="24">
      <td dir="rtl" height="24" width="64"><p align="center">&#1587;&#1610;&#1617;&#1583;&#1577; &#1575;&#1604;&#1606;&#1580;&#1575;&#1577;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1582;&#1605;&#1610;&#1587; 00&#1548; 8 &#1605;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1603;&#1606;&#1610;&#1587;&#1577;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1571;&#1581;&#1583; 00&#1548; 11 &#1589;</p></td>
      <td dir="rtl"><p align="center">18&nbsp; &#1608;&#1605;&#1575; &#1601;&#1608;&#1602;</p></td>
      <td dir="rtl"><p align="center">&#1585;&#1608;&#1586;&#1610; &#1575;&#1604;&#1581;&#1575;&#1580;</p></td>
    </tr>
    
    <tr height="24">
      <td dir="rtl" height="24" width="64"><p align="center">&#1575;&#1604;&#1588;&#1576;&#1610;&#1576;&#1577;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1580;&#1605;&#1593;&#1577; 30&#1548; 8 &#1605;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1603;&#1606;&#1610;&#1587;&#1577;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1571;&#1581;&#1583; 00&#1548; 6 &#1605;</p></td>
      <td dir="rtl"><p align="center">16 &#1608;&#1605;&#1575; &#1601;&#1608;&#1602;</p></td>
      <td dir="rtl"><p align="center">&#1591;&#1608;&#1606;&#1610; &#1576;&#1610;&#1604;&#1608;&#1606;&#1610;</p></td>
    </tr>
    
    <tr height="24">
      <td dir="rtl" height="24" width="64"><p align="center">&#1575;&#1604;&#1601;&#1600;&#1585;&#1581;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1587;&#1576;&#1578; 00&#1548; 11 &#1589;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1603;&#1606;&#1610;&#1587;&#1577;</p></td>
      <td dir="rtl"><p align="center">&#1575;&#1604;&#1571;&#1581;&#1583; 30&#1548; 9 &#1589;</p></td>
      <td dir="rtl" align="right"><p align="center">8&nbsp; &#1600; 16</p></td>
      <td dir="rtl" align="right"><p align="center">&#1580;&#1610;&#1607;&#1575;&#1606; &#1605;&#1593;&#1604;&#1608;&#1601;</p></td>
    </tr>
  </tbody>
</table>
         <?php }?>
                                    
                                    </td></tr>    
                <tr><td height="10"></td></tr>
                  <!--<tr><td height="20"><a href="items.php?var=2&sectionId=<?php //echo $_GET['sectionId'];?>" style="font-size:18px"><?php //echo $sectionName;?></a></td></tr>-->
                   <?php if($_GET['catId']==''){?>
                 <?php for ($disCatMenu1=0; $disCatMenu1<$disCatMenu; $disCatMenu1++){?>
                  
                  <?php if($disCatMenu1!=0){?> <tr><td height="10"></td></tr><?php }?>
                    <tr><td style="line-height:30px;">
						  
						   
                         <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>&catId=<?php echo  $rowdisCatMenu[$disCatMenu1][0]?>"  class="linkTitle"><?php echo $rowdisCatMenu[$disCatMenu1][1];?></a>
                           </td>
                       </tr>
                 
                 <tr><td height="1" bgcolor="#c9b78f"></td></tr>
              <tr><td height="10" ></td></tr>
                  <tr>
                    <td valign="top">   
                     <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#FFFFFF">
                        
                                     <tr><td height="10" ></td></tr>
                           <tr>
                             
                              <td colspan="2">           
                               
                              <?php $queryItems="SELECT * FROM items WHERE category=".$rowdisCatMenu[$disCatMenu1][0]."  and  section=".$_GET['sectionId']." order by itemOrder DESC";
									$resultatItems=mysql_query($queryItems,$obj->lnk);
									$b=0;
									while($items[$b]=mysql_fetch_row($resultatItems))
									{
									//echo $items[$b][1];
									//echo "<br>";
									//echo $items[$b][2];
									
									$b++;
									}?>
                                   
                                   <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                 
                                  <?php 
								  if($b<4){$bvar=$b;}else{$bvar=4;}
								  for($b1=0;$b1<$bvar;$b1++){
								
								  ?>
                            
                                  <?php if($b1!=0){?>
                                  
                                  
                             <tr style="background-image:url(images/spacer-point.png); background-position:left; background-repeat:repeat-x"><td colspan="3" height="2"></td></tr>
                 
                  <?php }?>
                  <?php  if($_GET['sectionId']!=8 && $_GET['sectionId']!=11){?>
                                   <tr>
                                   
                                    <td>
                                      <table  border="0" cellpadding="5" cellspacing="0" <?php if($b1%2==0){ echo "bgcolor='#d2c096'";}else{ echo "bgcolor='#f4ead4'";}?> width="100%">
                                         <tr> <?php if($items[$b1][5]!='vide'){?>
                                           <td width="100">
                                          
                                            <a href="item.php?var=2&sectionId=<?php echo $_GET['sectionId']?>&catId=<?php echo $items[$b1][2]?>&itemId=<?php echo $items[$b1][0];?>"><img src="images/item/<?php echo $items[$b1][5];?>"  width="100" border="0"/></a>
                                          
                                        <!--   <a href="item.php?sectionId=<?php //echo $sectionId?>&catId=<?php //echo $items[$b1][2]?>&&itemId=<?php //echo $items[$b1][0];?>"><img src="images/logo.jpg"   width="165" height="100" border="1"/></a>-->
                                           
                                          
                                           </td><td width="25"></td> <?php }?>
                                           <td height="15" class="titleleft" valign="top">
                                         <?php echo $b1 + 1;?> -  
										  <?php if($items[$b1][14] ==''){?>   
                                      <a href="item.php?var=2&sectionId=<?php echo $_GET['sectionId']?>&catId=<?php echo $items[$b1][2]?>&itemId=<?php echo $items[$b1][0] ?>" class="linkitem"  style="font-size:12px;"><?php echo $items[$b1][4];?></a><br>
									<?php }else{?>
									<a href="<?php echo $items[$b1][14];?>" class="linkitem" style="font-size:12px;"><?php echo $items[$b1][4];?></a><br>
                                   <?php }?>
                                       
                                           <span style="font-weight:normal; color:#fff"><?php echo $items[$b1][7]?></span></td>
                                         </tr>
                                         <!-- <tr><td height="10" colspan="3"></td></tr>-->
                                        
                                        
                                       
                                      </table>       
                                   
                                 
                                    
                                    </td>
                                    
                                   </tr>
                      <?php }?>                   
                                    <?php }?>
                                  
                                   
                                    
                           
                                 
                             </table>
                                 
                                 
                              </td>
                             </tr>
                        </table>
                   </td>
                  </tr>
              
                  <?php }
				  }else{?>
                  <tr><td  style="line-height:30px;">
						    <!--  <a href="items.php?sectionId=<?php //echo $_GET['sectionId'];?>" class="linkTitle"><?php //echo $sectionName;?></a> &gt;  --> 
						   
                         <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>&catId=<?php echo $rowdisCategory[0][0];?>" class="linkTitle">   <?php  echo $rowdisCategory[0][1];?></a>
                           </td>
                       </tr>
                  
                   <tr>
                    <td valign="top">   
                     <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#FFFFFF">
                    <tr><td height="1" bgcolor="#c9b78f" colspan="2"></td></tr>
              <tr><td height="10" ></td></tr>
                         <tr><td height="7"> <?php if($_GET['sectionId']==1 && $_GET['catId']==8){?>
                                    <br /><img src="images/map_zalka_2.jpg" border="0" usemap="#Map9" />
                                    <?php }?>
                               
                                    
                                    </td></tr>
                           <tr><td height="10" ></td></tr>
                           <tr>
                             
                              <td colspan="2">           
                               
                               <?php $queryItems="SELECT * FROM items WHERE category=".$_GET['catId']."  and  section=".$_GET['sectionId']." order by itemOrder DESC";
									$resultatItems=mysql_query($queryItems,$obj->lnk);
									$b=0;
									while($items[$b]=mysql_fetch_row($resultatItems))
									{
									//echo $items[$b][1];
									//echo "<br>";
									//echo $items[$b][2];
									
									$b++;
									}?>
                                 
                                   <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                 
                                  <?php for($b1=0;$b1<$b;$b1++){
								
								  ?>
                                  <?php if ($b==1){?>
                                 <script language="javascript">
								 window.location.href='item.php?sectionId=<?php echo $_GET['sectionId']?>&catId=<?php echo $items[$b1][2]?>&&itemId=<?php echo $items[$b1][0];?>';
								 </script>
                                  <?php }?>
                                   <!--    <?php if($b1!=0){?>
                             
                  <tr style="background-image:url(images/spacer-point.png); background-position:left; background-repeat:repeat-x"><td colspan="3" height="2"></td></tr>
                 
                  <?php }?> --><tr><td height="2"></td></tr>
                                <?php if($_GET['sectionId']!=8 && $_GET['sectionId']!=11  || $_GET['catId']!=''){?>
                                   <tr>
                                   
                                    <td>
                                      <table border="0" cellpadding="5" cellspacing="0"  <?php if($b1%2==0){ echo "bgcolor='#d2c096'";}else{ echo "bgcolor='#f4ead4'";}?> width="100%">
                                         <tr> <?php if($items[$b1][5]!='vide'){?>
                                           <td width="100">
                                          
                                            <a href="item.php?sectionId=<?php echo $_GET['sectionId']?>&catId=<?php echo $items[$b1][2]?>&&itemId=<?php echo $items[$b1][0];?>" class="link"><img src="images/item/<?php echo $items[$b1][5];?>"  width="100" border="0"/></a>
                                         
                                           <!--<a href="item.php?sectionId=<?php //echo $sectionId?>&catId=<?php //echo $items[$b1][2]?>&&itemId=<?php //echo $items[$b1][0];?>"><img src="images/logo.jpg"   width="165" height="100" border="1"/></a>-->
                                           
                                           
                                           </td><td width="25"></td>
                                           <?php }?>
                                        <td class="titleleft" valign="top">
                                        <?php echo $b1 +1;?> -  
                                    <?php if($items[$b1][14] ==''){
										if($items[$b1][0] == 819) { ?>
											<a href="pdf/2017.pdf" class="linkitem" style="font-size:12px;"><?php echo $items[$b1][4];?></a>
										<?php } else {
										?>   
                                     <a href="item.php?var=2&sectionId=<?php echo $_GET['sectionId']?>&catId=<?php echo $items[$b1][2]?>&itemId=<?php echo $items[$b1][0] ?>" class="linkitem" style="font-size:12px;"><?php echo $items[$b1][4];?></a><br>
									<?php } }else{?>
									<a href="<?php echo $items[$b1][14];?>" class="linkitem" style="font-size:12px;"><?php echo $items[$b1][4];?></a><br>
                                   <?php }?>
                                           <span style="font-weight:normal; color:#fff"><?php echo $items[$b1][7]?></span></td>
                                        
                                         
                                         </tr>
                                         <!-- <tr><td height="10" colspan="3"></td></tr>-->
                                        
                                        
                                       
                                      </table>       
                                   
                                 
                                    
                                    </td>
                                    
                                   </tr>
                                 <?php }?>   
                                    <?php }?>
                                  
                                   
                                    
                           
                                 
                             </table>
                                 
                                 
                              </td>
                             </tr>
                        </table>
                   </td>
                  </tr>
                   
                  
                 <?php }?> 
                  
                
             
                  <tr><td height="10"></td></tr>
                  
                  
                </table>
         
         
         </td>
       </tr>
        <script>replaceDigits();</script>
      </table>
      <map name="Map9" id="Map9">
<area shape="circle" coords="222,155,14" href="item.php?var=2&sectionId=1&catId=8&itemId=77" />
<area shape="circle" coords="326,134,12" href="item.php?var=2&sectionId=1&catId=8&itemId=78" />
<area shape="circle" coords="97,140,12" href="item.php?var=2&sectionId=1&catId=8&itemId=79" />
<area shape="circle" coords="326,190,13" href="item.php?var=2&sectionId=1&catId=8&itemId=80" />
<area shape="circle" coords="182,248,13" href="item.php?var=2&sectionId=1&catId=8&itemId=81" />
<area shape="circle" coords="121,256,15" href="item.php?var=2&sectionId=1&catId=8&itemId=82" />
<area shape="circle" coords="314,249,18" href="item.php?var=2&sectionId=1&catId=8&itemId=83" />
<area shape="circle" coords="184,313,19" href="item.php?var=2&sectionId=1&catId=8&itemId=84" />
<area shape="circle" coords="117,416,16" href="item.php?var=2&sectionId=1&catId=8&itemId=85" />
</map>
    <?php include_once"bottom.php"; ?> 
