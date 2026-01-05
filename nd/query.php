<?php  include_once"connection_open.php"; ?>
<?php 
	$obj=new connection();
	$obj->open();
  

	$sqlMax="SELECT * FROM sections";
	$resultat=mysql_query($sqlMax,$obj->lnk);
	$r2=0;
	while($row[$r2] = mysql_fetch_row($resultat))
	{
	$r2++;
	}


//Query to get all Category

$querycat="SELECT * from tblcategory order by catId";
	  $resultatcat=mysql_query($querycat,$obj->lnk);
	  $c=0;
		while($cat[$c] = mysql_fetch_row($resultatcat))
		{
		//echo "ID : "; echo $cat[$c][0];echo "&nbsp;-";
		//echo "Name : ";echo $cat[$c][1];echo "&nbsp;-";
		//echo "Date : ";echo $section[$i][2];echo "<br>";		
		$c++;
		}	
		
//------------end

//--------QUERY TO GET SECTION COVER ---------------------
/*$querythisSection="SELECT * from sections where ID=".$sectionId;
$resultatthisSection=mysql_query($querythisSection,$obj->lnk);
while($row=mysql_fetch_row($resultatthisSection))
{
 $sectionId=$row[0];
 $sectionNum=$row[1];
 $sectionName=$row[2];
 $sectionCover=$row[3];
}*/
//--------END---------------------

//--------QUERY TO GET Execlusive ---------------------
$queryExeclusive="SELECT * from items where itemPosition=1  and itemDisable=0 order by itemorder";
$resultatExeclusive=mysql_query($queryExeclusive,$obj->lnk);
$z=0;
while($rowExeclusive[$z]=mysql_fetch_row($resultatExeclusive))
{
//echo $rowExeclusive[$z][0];

$z++;
}


$querydisCat="SELECT DISTINCT category, catName, items.section from items, tblcategory where items.category=tblcategory.catId and itemPosition>2 and itemPosition<7 and itemDisable=0 order by itemPosition";
$resultatdisCat=mysql_query($querydisCat,$obj->lnk);
$disCat=0;
while($rowdisCat[$disCat]=mysql_fetch_row($resultatdisCat))
{
//echo $rowdisCat[$disCat][1]; echo "<br>";

$disCat++;
}

$querylastCat="SELECT catId, catName from tblcategory where section=10";
$resultatlastCat=mysql_query($querylastCat,$obj->lnk);
$lastCat=0;
while($rowlastCat[$lastCat]=mysql_fetch_row($resultatlastCat))
{
//echo $rowlastCat[$lastCat][1]; echo "<br>";

$lastCat++;
}

if($_GET['sectionId']!=''){
$querydisCatMenu="SELECT DISTINCT category, catName, items.section from items, tblcategory where items.section=".$_GET['sectionId']." and category=tblcategory.catId and itemDisable=0 order by catOrder";
$resultatdisCatMenu=mysql_query($querydisCatMenu,$obj->lnk);
$disCatMenu=0;
while($rowdisCatMenu[$disCatMenu]=mysql_fetch_row($resultatdisCatMenu))
{
//echo $rowdisCatMenu[$disCatMenu][1]; echo "<br>";

$disCatMenu++;
}
}
if($_GET['itemId']!=''){
$querydisCatItem="SELECT DISTINCT category, catName,items.section from items, tblcategory where category=tblcategory.catId and itemDisable=0 and ID=".$_GET['itemId']." order by itemPosition";
$resultatdisCatItem=mysql_query($querydisCatItem,$obj->lnk);
$disCatItem=0;
while($rowdisCatItem[$disCatItem]=mysql_fetch_row($resultatdisCatItem))
{
//echo $rowdisCatItem[$disCatItem][1]; echo "<br>";

$disCatItem++;
}
}

if($_GET['catId']!=''){
$querydisCategory="SELECT DISTINCT category, catName, items.section from items, tblcategory where category=tblcategory.catId and itemDisable=0 and category=".$_GET['catId']." order by itemPosition";
$resultatdisCategory=mysql_query($querydisCategory,$obj->lnk);
$disCategory=0;
while($rowdisCategory[$disCategory]=mysql_fetch_row($resultatdisCategory))
{
//echo $rowdisCategory[$disCategory][1]; echo "<br>";

$disCategory++;
}
}
//--------QUERY TO GET Columnists ---------------------

$queryColumnists="SELECT * from items where itemPosition=2  and itemDisable=0 order by itemorder";
$resultatColumnists=mysql_query($queryColumnists,$obj->lnk);
$x=0;
while($rowColumnists[$x]=mysql_fetch_row($resultatColumnists))
{
$x++;

}

//--------QUERY TO GET item details ---------------------

if($_GET['itemId']!=''){
$queryItem="SELECT * FROM items WHERE ID=".$_GET['itemId'];
$resultatItem=mysql_query($queryItem,$obj->lnk);
$r=mysql_fetch_assoc($resultatItem);
$section1=$r['SectionName1'];
$section2=$r['SectionName2'];
$currentcatId=$r['catId'];
$title=$r['Title'];
$photo=$r['Photo'];
$section=$r['section'];
$related=explode("~",$r['Related']);

$querybody="SELECT * from items where ID=".$_GET['itemId'];
$resultatbody=mysql_query($querybody,$obj->lnk);
$j=0;
while($rowbody[$j]=mysql_fetch_row($resultatbody))
{
$j++;
}
}
//echo $rowbody[0][8];
// GET ALL SECTIONS
$queryallSection="SELECT * from sections where publish=1 order by ID DESC ";
$resultatallSection=mysql_query($queryallSection,$obj->lnk);
$l=0;
while($allSection[$l]=mysql_fetch_row($resultatallSection))
{
$l++;
}
$queryallSection2="SELECT * from sections where publish=1 and ID not in (Select Max(ID) from sections) order by ID DESC ";
$resultatallSection2=mysql_query($queryallSection2,$obj->lnk);
$l2=0;
while($allSection2[$l2]=mysql_fetch_row($resultatallSection2))
{
$l2++;
}
//--Query Get all items in this category

//Query to get all Category
if($_GET['catId']!='' && $_GET['itemId']==''){

$queryItems="SELECT * FROM items WHERE category=".$_GET['catId']." and  section=".$_GET['sectionId']." order by itemorder";
$resultatItems=mysql_query($queryItems,$obj->lnk);
$b=0;
while($items[$b]=mysql_fetch_row($resultatItems))
{
//echo $items[$b][1];
//echo "<br>";
//echo $items[$b][2];

$b++;
}
$catt="SELECT * from tblcategory";
$resultatcatt=mysql_query($catt,$obj->lnk);
$abc=0;
while($categories[$abc]=mysql_fetch_row($resultatcatt))
{
//echo $categories[$abc][1];
//echo "<br>";
//echo $items[$b][2];

$abc++;

}


$currquerycat="SELECT * from tblcategory where catId=".$_GET['catId'];
$resultatCatName=mysql_query($currquerycat,$obj->lnk);
$currentCat=mysql_fetch_assoc($resultatCatName);
$currentCatName=$currentCat['catName'];
$currentCatColor=$currentCat['catColor'];

}

?>