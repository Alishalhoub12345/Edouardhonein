<?php include_once"top.php"; ?>
      <table border="0" cellpadding="0" cellspacing="0" width="1050" align="center" bgcolor="#FFFFFF">
        <tr>
         <td width="230" height="700" bgcolor="#f9f3e8" valign="top">
          <?php include_once"left.php"; ?>
         
         </td>
         <td width="690" valign="top">       
       
       
       
        <?php 
							  
	if($_GET['sectionId']!=''  && $_GET['sectionId']!=13){
							  $querysection="SELECT * FROM sections WHERE ID=".$_GET['sectionId'];
								$resultatsection=mysql_query($querysection,$obj->lnk);
								while($sections=mysql_fetch_row($resultatsection))
									{
								$sectionName=$sections[1];
								
		}}
								  ?>
        <table border="0" cellpadding="0" cellspacing="0" width="650" align="center">
                                 <tr><td height="10" align="left" style="font-size:11px; color:#371C00"> &gt; <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>" style="font-size:11px; color:#371C00"><?php echo $sectionName;?></a>
                     <?php if($_GET['catId']!='' && $_GET['sectionId']!=13){
					  $querycat="SELECT * FROM tblcategory WHERE catId=".$_GET['catId'];
								$resultatcat=mysql_query($querycat,$obj->lnk);
								while($cats=mysql_fetch_row($resultatcat))
									{
								$catName=$cats[1];
								
		}
					 ?>
                     &gt; <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>&catId=<?php echo $_GET['catId'];?>" style="font-size:11px; color:#371C00"><?php echo $catName;?></a>
                     <?php }?>
                     
                      <?php if($_GET['itemId']!=''  && $_GET['sectionId']!=13){
					  $queryitem="SELECT * FROM items WHERE ID=".$_GET['itemId'];
								$resultatitem=mysql_query($queryitem,$obj->lnk);
								while($items=mysql_fetch_row($resultatitem))
									{
								$itemName=$items[3];
								
		}
					 ?>
                     
                     &gt; <a href="items.php?sectionId=<?php echo $_GET['sectionId'];?>&catId=<?php echo $_GET['catId'];?>&itemId=<?php echo $_GET['itemId'];?>" style="font-size:11px; color:#371C00"><?php echo $itemName;?></a>
                     <?php }?>
                     
                     
                     </td></tr>
                                 <!--   <tr><td height="20"><a href="items.php?var=2&sectionId=<?php //echo $_GET['sectionId'];?>" style="font-size:18px"><?php //echo $sectionName;?></a></td></tr> -->       
                                         <tr>
                                          
                                           <td class="item"   style="line-height:30px;">
                             
                               
                <?php 
							  
	if($_GET['catId']!=''){
							  $querycat="SELECT * FROM tblcategory WHERE catId=".$_GET['catId'];
								$resultatcat=mysql_query($querycat,$obj->lnk);
								while($cats=mysql_fetch_row($resultatcat))
									{
								$catName=$cats[1];
								
		}}
								  ?>              
                            <!--<a href="items.php?sectionId=<?php //echo $_GET['sectionId'];?>" class="linkTitle"><?php //echo $sectionName;?></a> &gt; -->   <!-- <a href="items.php?sectionId=<?php //echo $_GET['sectionId'];?>&catId=<?php //echo $_GET['catId'];?>" class="linkTitle"><?php //echo $catName;?></a> - -->      <!--By --><a href="#" class="linkTitle"><?php echo $rowbody[0][4];?></a>
                                    </td>
                                    </tr>
                                     <tr><td height="1" bgcolor="#c9b78f"></td></tr>
                                    <tr><td height="10"></td></tr>
                                    <tr>
                                    <td valign="top">
                                  
                                    <span class="itembody"><?php echo $rowbody[0][8];?></span><br />
                                    <br />
                                    <?php if($rowbody[0][6]!='vide'){?>
                              <img  align="right" src="images/item/<?php echo $rowbody[0][6];?>" border="15"  style="border-color:#FFFFFF; border-bottom-width:15px; border-right-width:0px; border-left-width:15px; border-top-width:0px; border-bottom-style:solid" />
                              <?php }
							  if($rowbody[0][9]!='vide'){?>
                                 <img  align="right" src="images/item/<?php echo $rowbody[0][9];?>" border="15"  style="border-color:#FFFFFF; border-bottom-width:15px; border-right-width:0px; border-left-width:15px; border-top-width:0px; border-bottom-style:solid" />
                               <?php }?>
                               
                               
                                           <!-- AddThis Button BEGIN -->
                                           <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                           <tr>
                                           <td></td><td width="50"></td><td align="right">
                                           
                                           
<!--<div class="addthis_toolbox addthis_default_style" style="float:right">
<a class="addthis_button_preferred_1"></a>
<a class="addthis_button_preferred_2"></a>
<a class="addthis_button_preferred_3"></a>
<a class="addthis_button_preferred_4"></a>
<a class="addthis_button_compact"></a>
<a class="addthis_counter addthis_bubble_style"></a>
</div>
<script type="text/javascript">var addthis_config = {"data_track_addressbar":true};</script>
<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#pubid=ra-503dff946f1c72b2"></script>-->
<!-- AddThis Button END -->
       </td></tr></table>                                    
                                           </td>
          </tr>
                                          <tr><td height="30"></td></tr>
                                        
                                       <tr><td class="item">
                                       
                                       </td></tr>
                                        <tr><td height="20"></td></tr>
                                      </table>     
         
         
         </td>
       </tr>
      </table>
      <map id="Map3" name="Map3">
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=77" shape="circle" coords="222,155,14" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=78" shape="circle" coords="326,134,12" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=79" shape="circle" coords="97,140,12" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=80" shape="circle" coords="326,190,13" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=81" shape="circle" coords="182,248,13" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=82" shape="circle" coords="121,256,15" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=83" shape="circle" coords="314,249,18" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=84" shape="circle" coords="184,313,19" />
  <area href="item.php?var=2&amp;sectionId=1&amp;catId=8&amp;itemId=85" shape="circle" coords="117,416,16" />
</map>
    <?php include_once"bottom.php"; ?> 


