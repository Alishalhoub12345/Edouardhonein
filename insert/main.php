<?php  //include_once"session.php";  ?>
<?php error_reporting(E_ALL^E_NOTICE);?>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1256" />
<link rel="stylesheet" type="text/css" href="css/adm.css">
<?php include_once "adm_head.php";?>
<?php 

		


 ?>
<link rel="stylesheet" type="text/css" href="css/adm.css">
<table width="1000"cellpadding="0" cellspacing="0" border="0" align="center">
  <tr>
    <td width="162"></td>
  </tr>
     <tr>
      <td height="10" colspan="3"></td>
    </tr>
    <tr>
      <td height="30"  colspan="3" class="story" valign="bottom" align="left"><?php //include_once"storyboard.php"?>
      </td>
    </tr>
         <tr>
              <td height="39" width="165">
              
                 <table cellpadding="0" cellspacing="0" border="0">
              <tr>
      <td height="30" valign="top" colspan="3" class="story">
    
     <iframe marginheight="0" marginwidth="0"  frameborder="0" scrolling="no" src="http://www.admin.in2info.com/accountNo.php" width="150" height="21"> </iframe>
      </td>
    </tr>
    </table>
              </td>
              <td width="5">&nbsp;</td>
              <td width="800" class="bigTitle">
              <div style="overflow:hidden; margin-left:-1px;">
              
              
              
              </div></td>
              <td width="15" >&nbsp;</td>
        </tr>
    <tr valign="top">
      <td rowspan="2" width="162">
	 <?php include_once"leftMenu.php"?>
	  </td>
      <td width="5">&nbsp;</td>
      <td width="723" height="15"  align="left"   >
      <table height="230" border="1" cellpadding="0" cellspacing="0" frame="void" rules="none" class="data" style="width:810px">
      <tr>
      <td width="810" valign="top">
<table width="810" cellpadding="0" cellspacing="0" border="0">
     
   
 




       
       

     





 <tr>
    <td colspan="3" valign="top">
   
   
   
   
   
   
    <table cellpadding="0"  cellspacing="0" border="0">
       
      <tr>
        	<td width="14" bgcolor="#f4f4f4"><div style="width:14px; overflow:hidden">&nbsp;</div></td>
            <td height="30" bgcolor="#f4f4f4" class="title1">
             Add news </td> 
             <td colspan="3" class="errmsg" bgcolor="#f4f4f4"></td>      
       	</tr>
        <tr><td colspan="5" height="5"></td></tr>
		
		
       <tr>
       		<td></td>
            <td colspan="3" height="5">
                  		 </td></tr>
      <tr><td colspan="5" height="15"></td></tr> 	
            
       <form name="productFrm" action="mainaction.php" method="post">
		
       
        <tr><td colspan="2"></td></tr>
		<tr>
        	<td></td>
            <td width="126" class="data">Title</td>
			<td width="545">
	 		 <textarea rows="5" cols="76" name="newstitle" style="background:#FFFFFF;resize: none;"></textarea></td>
             <td width="110">&nbsp;</td>
            <td width="15" rowspan="3" valign="top" style="font-size:12px;"> </td> 
             
		</tr>
        <tr><td colspan="3" height="5"></td>
		<tr>      
	<td></td>
<td valign="top" class="data">Text</td>
<td align="left"> <textarea rows="7" cols="76" name="newstext" style="resize: none;"></textarea>
         </td>
		</tr>
        
        <tr><td colspan="3" height="5"></td>
		<tr>      
	<td></td>
<td valign="top" class="data">Page</td>
<td align="left"> <textarea rows="1" cols="76" name="page" style="resize: none;"></textarea>
         </td>
		</tr>
        <tr><td colspan="3" height="5"></td>
		<tr>      
	<td></td>
<td valign="top" class="data">SubcatId</td>
<td align="left"> <textarea rows="1" cols="76" name="subcatid" style="resize: none;"></textarea>
         </td>
		</tr>
        
        
     <tr><td colspan="5" height="15"></td></tr>
	    <tr>        	
   		  <td colspan="2"></td>
		  <td  align="left" colspan="2" ><input type="submit" value="Add"  name="ADD" class="submit"></td>

          <td>   </td>
          </tr>
     <tr><td colspan="5" height="15"></td></tr>
	 </form>
     <tr><td colspan="5" height="15"></td>
          <tr><td colspan="5" height="1" bgcolor="#CCCCCC"></td>
          
       
     
       </table> 
       
       
       
              
       
       
       
    
     </td>
    
</tr>



<tr>
    <td colspan="3">
    <table cellpadding="0" cellspacing="0" border="0">
    
       
                    
      <?php /*?><tr>
            <td height="30" bgcolor="#f4f4f4" class="title1" colspan="3">
            <table width="801" border="0" cellpadding="0" cellspacing="0">
            <tr><td width="14" ></td>
            <td width="124" class="title1">Manage old News</td>
            <td width="663" class="errmsg"></td> 
            </tr></table>            </td>      
       	</tr>
        <tr><td  height="25"></td></tr> 
                   <tr><td>
           		    <table width="809" border="0" cellpadding="0" cellspacing="0">
                  		
                        <?php  for($nn=0;$nn<$countnews;$nn++){?>
                 <form method="post" action="newsaction.php?add=2" name="frmInfo">
                 <input type="hidden" value="<?php echo $newss[$nn][0]?>" name="infoIdupdate" />
                 
	                   <tr><td width="16"  rowspan="6">&nbsp;</td>
                       <td width="122" class="title1">Title</td>
                       
                   		 <td width="402" class="homeTitle">
						<textarea rows="1" cols="76" name="title" style="background:#FFFFFF;resize: none;"><?php  echo encodeHTMLinvers($newss[$nn][1]);?></textarea>                         </td>
                        
                        <td width="20" rowspan="8">&nbsp;</td>
                        <td width="249" rowspan="6" valign="top" class="title1">
                        <?php if($newss[$nn][5]!=''){?>
                        <img  src="../banners/<?php echo $newss[$nn][5]?>" width="130" height="130" border="1" style="border-color:#CCCCCC"/><?php }else {?>no picture added yet<?php }?></td>
	                   </tr>
    	              
                        <tr><td  height="5" colspan="3"></td></tr>
                       <tr> <td class="title1" valign="top">Text</td><td  class="text" valign="top" height="90"><textarea name="text"  rows="7" cols="76"style="resize: none;"><?php  echo encodeHTMLinvers($newss[$nn][2])?>
                       </textarea></td></tr>
                   <tr><td height="10" colspan="3"></td></tr>
                    <tr><td></td><td height="15" class="data">
                  
                    
                    
        <INPUT  value="1" <?php  if($newss[$nn][3]==1){echo "checked='checked'";}?>  type="radio"  name="newsAlignementupdate">Arabic &nbsp;&nbsp;
        <INPUT  value="2" <?php  if($newss[$nn][3]==2){echo "checked='checked'";}?> type="radio"  name="newsAlignementupdate">&nbsp;&nbsp;English</td></tr>
        
         <tr><td></td><td height="15" class="data">
                  
                                       
                    
        <input type="checkbox"  value="1" name="newsHome" <?php if($newss[$nn][4]==1){?> checked="checked"<?php }?>>post for professional &nbsp;&nbsp;
        </td></tr>
     <tr><td colspan="5" height="15"></td></tr>
                   <tr><td height="10"  colspan="2"></td><td colspan=""><input type="submit"  class="submit" value="Update"/>&nbsp;<img src="images/delete.png" border="0" style="cursor:pointer" onClick="if(confirm('are you sure do you want to delete <?php echo $info[$nn][1];?>?'))document.location.href='newsaction.php?add=3&infoId=<?php echo $newss[$nn][0]?>'" /></td>
                   <td>
                   <?php if($newss[$nn][5]!=''){?>
                   <input type="button" class="submit" value="Change picture" onclick="javascript:window.open('addnewspicture.php?infoId=<?php echo $newss[$nn][0];?>','','width=500,height=129')"  /><?php }else{?>
                   <input type="button" class="submit" value="Add picture"   onclick="javascript:window.open('addnewspicture.php?infoId=<?php echo $newss[$nn][0];?>','','width=500,height=129')" /><?php }?>
                   </td>
                   </tr>
                   <tr><td height="10" colspan="5"></td></tr>
                   <tr><td height="1" class="tdsep" colspan="6"></td></tr>
                   <tr><td height="20" colspan="6"></td></tr>
                   </form>
                   
                  		 <?php }?>
                   		</table>
                   </td></tr>
                  
                 
                   <tr>
            <td height="30"  align="left"bgcolor="#f4f4f4" class="title1" colspan="3"><table width="810" border="0" cellpadding="0" cellspacing="0">
              <tr>
                <td width="14" ></td>
                
                <td width="674"  align="left"  class="errmsg"></td>
              </tr>
            </table></td>      
       	</tr>
        <tr><td  height="25"></td></tr>  
                  <tr><td>
           		    <table cellpadding="0" cellspacing="0" border="0"  width="808">
                  			
                       
                
	                   
    	              
                       
                   <tr><td height="10" colspan="5"></td></tr>
                   <tr><td height="1" class="tdsep" colspan="6"></td></tr>
                   <tr><td height="20" colspan="6"></td></tr>
                   </form>
                   
                   
                   </table>
                   </td></tr><?php */?>
         
</table>
     </td>
    
</tr>
	

    		
</table>

      
   

      </td>
   
      </tr>
      

      
      </table>
      
      
      
    </tr> 
	
</table>     
     
     
      