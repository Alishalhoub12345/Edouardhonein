<?php error_reporting(E_ALL ^ E_NOTICE); ?>
<?php require_once "service.php";
$service = new Service(); ?>
<?php $cats = $service->GetCategory($_GET['catid']); //namingmain
?>
<style>
  h1 {

    font-size: 24px;
    padding: 0px 0px;
    margin: -3px 0px 15px 0px;
    color: #0400a9;
    font-weight: bold;
  }

  h2 {

    font-size: 20px;
    padding: 0px 0px;
    margin: -8px 0px 15px 0px;
    color: #0400a9;

  }
</style>
<link href="style.css" rel="stylesheet" type="text/css" />
<table border="0" cellpadding="0" cellspacing="0" width="980" height="500" dir="rtl" align="left" bgcolor="#FFFFFF">
  <tr>
    <td width="90">
      <div style="width:93px;"></div>
    </td>
    <td valign="top" align="right" width="320">
      <?php if ($_GET['catid'] == 1) { ?>
        <img src="images/siasi.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" />
    </td>
  <?php } else if ($_GET['catid'] == 2) { ?>
    <img src="images/sahafi.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" /></td>
  <?php } else if ($_GET['catid'] == 3) { ?>
    <img src="images/about.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" /></td>
  <?php } ?>
  <td width="25">&nbsp;</td>
  <td width="535" valign="top">
    <h1><?php echo $cats["categoryNamear"] ?><br></h1>
    <?php if ($item["itemTitle"] != "") { ?><h2><?php echo $item["itemTitle"]; ?></h2><?php } ?>
    <span class="text"><?php echo $item["itemText"]; ?></span>
  </td>
  <td width="30">
    <div style="width:33px;"></div>
  </td>
  </tr>


  <tr>
    <td height="30" colspan="5" align="center">

  <tr>
    <td colspan="3"></td>
    <td colspan="2" align="center">
      <?php /*?> <?php if($_GET['page']!=1){?>
   <a href="about.php?page=<?php echo $_GET['page']-1?>" class="page" >&#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1575;&#1604;&#1587;&#1575;&#1576;&#1602;&#1577;</a>
   <?php } ?>
   <?php for($b=0;$b<=$orderNb;$b++){?>
   <a href="about.php?page=<?php echo $pagenum[$b]['aboutPage']?>" class="page" ><?php echo $pagenum[$b]['aboutPage']?></a>
   <?php } ?>
   <?php if($_GET['page']<$count){?>
   <a href="about.php?page=<?php echo $_GET['page']+1?>" class="page" >&#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1575;&#1604;&#1578;&#1575;&#1604;&#1610;&#1577;</a>
   <?php } ?><?php */ ?>
    </td>
  </tr>




  <tr>
    <td height="50" colspan="5" align="center">
</table>