<?php include_once"top.php"; ?>
      <table border="0" cellpadding="0" cellspacing="0" width="920" align="center" bgcolor="#FFFFFF">
        <tr>
         <td width="230" height="700" bgcolor="#f9f3e8" valign="top">
          <?php include_once"left.php"; ?>
         
         </td>
         <td width="690" valign="top">
         
         <table border="0" cellspacing="0" cellpadding="5" width="100%">
                    <tr class="bgredpic" style="background-repeat:repeat-x; line-height:24px"   height="24"><td width="10" height="24"></td>
                    <td>
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                      <tr><td height="5"></td></tr>
                      <tr>
                        <td width="100">&#1576;&#1581;&#1579; &#1593;&#1606; :</td><td> <span style="color:#999">(<i><?php echo $_GET['query']?>)</i></span></td>
                        
                      </tr>
                     </table>
                    </td>
                    </tr>
                        <tr><td width="10"></td>
							<td valign="top" height="430" class="item">
													
						<?php
    $query = $_GET['query'];
    // gets value sent over search form
    // echo $query;
    $min_length = 3;
    // you can set minimum length of the query if you want
     
    if(strlen($query) >= $min_length){ // if query length is more or equal minimum length then
         
        //$query = htmlspecialchars($query);
        // changes characters used in html to their equivalents, for example: < to &gt;
         
       // $query = mysql_real_escape_string($query);
		//echo $query;
        // makes sure nobody uses SQL injection
         
        $raw_results = mysql_query("SELECT * FROM items
            WHERE (`title` LIKE '%".$query."%')  OR (`homeTitle` LIKE '%".$query."%')  OR (`intro` LIKE '%".$query."%') OR (`body` LIKE '%".$query."%') order by section DESC,category") or die(mysql_error());
			
			
		/*   HIGHT LIGHT WORD	*/
       //      $str = "my bird is funny";
    // $keyword = "fun";
    // $str = preg_replace("/\w*?".preg_quote($keyword)."\w*/i", "<b>$0</b>", $str);
	// echo $str;
      
	  
	    // * means that it selects all fields, you can also write: `id`, `title`, `text`
        // items is the name of our table
         
        // '%$query%' is what we're looking for, % means anything, for example if $query is Hello
        // it will match "hello", "Hello man", "gogohello", if you want exact match use `title`='$query'
        // or if you want to match just full word so "gogohello" is out use '% $query %' ...OR ... '$query %' ... OR ... '% $query'
         
        if(mysql_num_rows($raw_results) > 0){ // if one or more rows are returned do following
             
            while($results = mysql_fetch_array($raw_results)){
            // $results = mysql_fetch_array($raw_results) puts data from database into array, while it's valid it does the loop
           $raw_cat = mysql_query("SELECT * FROM tblcategory
            WHERE catId=".$results['category']) or die(mysql_error());
		   if(mysql_num_rows($raw_cat) > 0){ // if one or more rows are returned do following
             
            while($resultscat = mysql_fetch_array($raw_cat)){
			$cat=$resultscat['catName'];
			
			}}
			
			$raw_section = mysql_query("SELECT * FROM sections
            WHERE ID=".$results['section']) or die(mysql_error());
		   if(mysql_num_rows($raw_section) > 0){ // if one or more rows are returned do following
             
            while($resultssection = mysql_fetch_array($raw_section)){
			$varsection=$resultssection['SectionTitle'];
			//echo $varsection; echo "helo";
			}}
		   ?>  
              <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                         <tr><td height="10" align="right" colspan="3"></td></tr>
                                         <tr> <?php if($results['imageHome']!='vide'){?>
                                           <td width="100">
                                          
                                            <a href="item.php?var=2&sectionId=<?php echo $results['section']?>&catId=<?php echo $results['category']?>&&itemId=<?php echo $results['ID'];?>"><img src="images/item/<?php echo $results['imageHome'];?>"  width="100" border="0"/></a>
                                           </td><td width="25"></td> <?php }?>
                                           <td height="25" class="intro" valign="top">
                                           
                                             <a href="item.php?var=2&sectionId=<?php echo $results['section']?>&catId=<?php echo $results['category']?>&&itemId=<?php echo $results['ID'];?>" class="linkhome" style="text-decoration:none; color:#666666;">
                                           <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                          
                                            <tr><td>
                                       
                                       </td><td align="right">  <span style="color:#999">(<?php echo preg_replace("/\w*?".preg_quote($query)."\w*/i", "<b style='color:red'><u>$0</u></b>", $varsection);?> |  <?php echo preg_replace("/\w*?".preg_quote($query)."\w*/i", "<b style='color:red'><u>$0</u></b>", $cat)?> |  <?php echo preg_replace("/\w*?".preg_quote($query)."\w*/i", "<b style='color:red'><u>$0</u></b>", $results['homeTitle']); //echo '<br>';?>)</span>
                                       <br />
                                         <?php echo preg_replace("/\w*?".preg_quote($query)."\w*/i", "<b style='color:red'><u>$0</u></b>", $results['title'])?>
                                       </td></tr>
                                       <tr><td colspan="2" style="font-size:13px">
                                          <?php echo preg_replace("/\w*?".preg_quote($query)."\w*/i", "<b style='color:red; '><u>$0</u></b>", $results['intro'])?>
                                           </td></tr></table>
                                           
                                           </a>
                                           </td>
                                         </tr>
                                           <tr style="background-image:url(images/spacer-point.png); background-position:left; background-repeat:repeat-x"><td colspan="3" height="12"></td></tr>
                                        
                                        
                                       
                                      </table>   
           
           
                
            <?php 
			//echo $results['homeTitle']."</h3>".$results['blurb'];
                // posts results gotten from database(title and text) you can also show id ($results['id'])
			}
             
        }
        else{ // if there is no matching rows do following
           echo "<i  style='color:#660000'>No results</i>";
        }
         
    }
    else{ // if query length is less than minimum
        echo "<i style='color:#660000'>Minimum length is ".$min_length."</i>";
    }
?>


							</td>
						</tr>
                        <tr><td height="20"></td></tr>
					</table>
                    
             
         </td>
       </tr>
      </table>
    <?php include_once"bottom.php"; ?> 

