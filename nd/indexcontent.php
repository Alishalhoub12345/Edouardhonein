  <link type="text/css" href="style.css" rel="stylesheet" />
   <table border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff">
            
             <tr>
               <td colspan="2"><div style="position:absolute;margin-top:180px;  margin-right:1px;  width:234px; height:50px; opacity:0.6;filter:alpha(opacity=60); filter: progid:DXImageTransform.Microsoft.Alpha(opacity=60); background-color:#000000; color:#ffffff; font-size:18px; line-height:14px;">
               
<br /><span style="margin-right:16px;"><a href="items.php?var=2&sectionId=7" class="link">&#1578;&#1593;&#1585;&#1617;&#1601; &#1593;&#1603;&#1606;&#1610;&#1587;&#1578;&#1603;</a></span>
                         
                       
                    
               </div><img src="images/body1.jpg" width="234"/></td>
               <td colspan="2" >
             
             <?php 
                  $obj=new connection();
                  $obj->open();
                 $queryCatMenuz="SELECT catId, catName from tblcategory where section=8 order by catOrder";
                //echo $queryCatMenuz;
                $resultatCatMenuz=mysql_query($queryCatMenuz,$obj->lnk);
                $CatMenuz=0;
                while($rowCatMenuz[$CatMenuz]=mysql_fetch_row($resultatCatMenuz)){
                //echo $rowCatMenuz[$CatMenuz][1]; echo "<br>";
                $CatMenuz++;
                }
				
				$queryCatMenuz2="SELECT catId, catName from tblcategory where section=11 order by catOrder";
                //echo $queryCatMenuz;
                $resultatCatMenuz2=mysql_query($queryCatMenuz2,$obj->lnk);
                $CatMenuz2=0;
                while($rowCatMenuz2[$CatMenuz2]=mysql_fetch_row($resultatCatMenuz2)){
                //echo $rowCatMenuz[$CatMenuz][1]; echo "<br>";
                $CatMenuz2++;
                }
				?>
             <ul class="myMenu2" style="position:absolute; margin-top:180px;  margin-right:1px; font-weight:bold; width:232px; height:50px; background-color:#000000; opacity:0.95;filter:alpha(opacity=95); filter: progid:DXImageTransform.Microsoft.Alpha(opacity=95);">
             <li style=" color:#CCCCCC;" onclick="javascript:window.location.href='items.php?var=2&sectionId=8'">&nbsp;&nbsp;&nbsp;&nbsp; &#1575;&#1604;&#1605;&#1606;&#1592;&#1605;&#1575;&#1578; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577;
          <!--   <ul style="font-weight:normal">
            <?php //for($CatMenuz1=0; $CatMenuz1<$CatMenuz; $CatMenuz1++){?>
            <li style="z-index:5000;"><a href="items.php?var=2&sectionId=8&catId=<?php //echo $rowCatMenuz[$CatMenuz1][0];?>" style="border-right:none;"><?php //echo $rowCatMenuz[$CatMenuz1][1];?></a></li>
          <?php //}?>
          </ul>--></li>
          <li style=" color:#CCCCCC;" onclick="javascript:window.location.href='items.php?var=2&sectionId=11'">&nbsp;&nbsp;&nbsp;&nbsp; &#1575;&#1604;&#1580;&#1608;&#1602;&#1575;&#1578; &#1575;&#1604;&#1585;&#1593;&#1608;&#1610;&#1577;
         <!--    <ul style="font-weight:normal">
            <?php //for($CatMenuz3=0; $CatMenuz3<$CatMenuz2; $CatMenuz3++){?>
            <li style="z-index:5000;"><a href="items.php?var=2&sectionId=11&catId=<?php //echo $rowCatMenuz2[$CatMenuz3][0];?>" style="border-right:none;"><?php //echo $rowCatMenuz2[$CatMenuz3][1];?></a></li>
          <?php //}?>
          </ul>--></li>
        </ul>
              <!-- <a href="#"  class="link">&#1605;&#1606;&#1592;&#1605;&#1575;&#1578; &#1608;&#1580;&#1608;&#1602;&#1575;&#1578;</a>-->
           
               
               <img src="images/body2.jpg" width="234" /></td>
               <td dir="rtl"><div style="position:absolute; margin-top:180px;  margin-right:-1px;  width:235px; height:50px; opacity:0.6;filter:alpha(opacity=60); filter: progid:DXImageTransform.Microsoft.Alpha(opacity=60); background-color:#000000; color:#ffffff;  font-size:12px; line-height:23px;">
            <span style="margin-right:16px;"><a href="items.php?var=2&sectionId=9&catId=74" class="link">&#1589;&#1604;&#1608;&#1575;&#1578; </a></span>
             
             <br /><span style="margin-right:16px;"><a href="items.php?var=2&sectionId=12&catId=76" class="link">&#1586;&#1608;&#1617;&#1575;&#1583;&#1575;&#1578; &#1585;&#1608;&#1581;&#1610;&#1577;</a></span>
               
               </div><img src="images/body3.jpg"  /></td>
               
             </tr>
              <tr><td colspan="5" height="10"></td></tr>
             <tr>
               <td height="40" valign="top">
               <?php $queryItems="SELECT * FROM items WHERE itemPosition=3 order by itemorder";
									$resultatItems=mysql_query($queryItems,$obj->lnk);
									$itm=0;
									while($items[$itm]=mysql_fetch_row($resultatItems))
									{
									//echo $items[$b][1];
									//echo "<br>";
									//echo $items[$b][2];
									$itm++;
									}?>
                 <table border="0" cellpadding="0" cellspacing="0" height="20" width="100%">
                   <?php for($itm1=0;$itm1<$itm;$itm1++){?>
                   <tr>
                     <td class="titleleft" style="padding-right:8px; padding-bottom:2px;"><?php echo $items[$itm1][3];?></td>
                   </tr>
                   <tr><td height="1" bgcolor="#c9b78f"></td></tr>
                   <tr><td height="20" ></td></tr>
                   <tr><td height="20" class="txthome" style="border-right:0px solid #c9b78f; padding-right:8px;">
                   <div style="height:180px; overflow:hidden">
                   <?php if($items[$itm1][5]!='vide'){?>
                   <img src="images/item/<?php echo $items[$itm1][5];?>" style="padding:5px;" align="left" width="100" /><?php }?><?php echo $items[$itm1][7];?><br /><br />
                   <a href="item.php?var=2&sectionId=<?php echo $items[$itm1][1];?>&catId=<?php echo $items[$itm1][2];?>&itemId=<?php echo $items[$itm1][0];?>" class="readmore"> <img src="images/readmore.png" align="absmiddle" border="0" /> &nbsp;&#65239;&#65198;&#65165;&#65152;&#65171; &#65165;&#65247;&#65252;&#65200;&#65267;&#65194;</a>
                  </div>
</td>
                   </tr>
                  
                   <tr>
                     <td height="20" ></td>
                   </tr>
                    <?php }?>
                 </table>               </td>
               <td width="20"></td>
                <td height="20" valign="top">
                <?php $queryItems="SELECT * FROM items WHERE itemPosition=4 order by itemorder";
									$resultatItems=mysql_query($queryItems,$obj->lnk);
									$itm=0;
									while($items[$itm]=mysql_fetch_row($resultatItems))
									{
									//echo $items[$b][1];
									//echo "<br>";
									//echo $items[$b][2];
									$itm++;
									}?>
                  <table border="0" cellpadding="0" cellspacing="0" height="20" width="100%">
                   <?php for($itm1=0;$itm1<$itm;$itm1++){?>
                   <tr>
                     <td class="titleleft" style="padding-right:8px; padding-bottom:2px;"><?php echo $items[$itm1][3];?></td>
                   </tr>
                   <tr><td height="1" bgcolor="#c9b78f"></td></tr>
                   <tr><td height="20" ></td></tr>
                   <tr><td height="20" class="txthome" style="border-right:0px solid #c9b78f; padding-right:8px;">
                   <div style="height:180px; overflow:hidden">
                   <?php if($items[$itm1][5]!='vide'){?>
                   <img src="images/item/<?php echo $items[$itm1][5];?>" style="padding:5px;" align="left"  width="100" /><?php }?><?php echo $items[$itm1][7];?><br /><br />
                  <a href="item.php?var=2&sectionId=<?php echo $items[$itm1][1];?>&catId=<?php echo $items[$itm1][2];?>&itemId=<?php echo $items[$itm1][0];?>" class="readmore"> <img src="images/readmore.png" align="absmiddle" border="0" /> &nbsp;&#65239;&#65198;&#65165;&#65152;&#65171; &#65165;&#65247;&#65252;&#65200;&#65267;&#65194;</a>
                  </div>
</td>
                   </tr>
                  
                   <tr>
                     <td height="20" ></td>
                   </tr>
                    <?php }?>
                 </table></td>
                 
               <td width="20"></td>
                <td height="20" valign="top">
                 <?php $queryItems="SELECT * FROM items WHERE itemPosition=5 order by itemorder";
									$resultatItems=mysql_query($queryItems,$obj->lnk);
									$itm=0;
									while($items[$itm]=mysql_fetch_row($resultatItems))
									{
									//echo $items[$b][1];
									//echo "<br>";
									//echo $items[$b][2];
									$itm++;
									}?>
                 <table border="0" cellpadding="0" cellspacing="0" height="20" width="100%">
                   <?php for($itm1=0;$itm1<$itm;$itm1++){?>
                   <tr>
                     <td class="titleleft" style="padding-right:8px; padding-bottom:2px;"><?php echo $items[$itm1][3];?></td>
                   </tr>
                   <tr><td height="1" bgcolor="#c9b78f"></td></tr>
                   <tr><td height="20" ></td></tr>
                   <tr><td height="20" class="txthome" style="border-right:0px solid #c9b78f; padding-right:8px;">
                   <div style="height:180px; overflow:hidden">
                   <?php if($items[$itm1][5]!='vide'){?>
                   <img src="images/item/<?php echo $items[$itm1][5];?>" style="padding:5px;" align="left"  width="100" /><?php }?><?php echo $items[$itm1][7];?><br /><br />
                  <a href="item.php?var=2&sectionId=<?php echo $items[$itm1][1];?>&catId=<?php echo $items[$itm1][2];?>&itemId=<?php echo $items[$itm1][0];?>" class="readmore"> <img src="images/readmore.png" align="absmiddle" border="0" /> &nbsp;&#65239;&#65198;&#65165;&#65152;&#65171; &#65165;&#65247;&#65252;&#65200;&#65267;&#65194;</a>
                  </div>
</td>
                   </tr>
                  
                   <tr>
                     <td height="20" ></td>
                   </tr>
                    <?php }?>
                 </table>               </td>
             </tr>
           </table>