<?php error_reporting(E_ALL ^ E_NOTICE); ?>
<?php require_once "service.php";
$service = new Service(); ?>

<?php $subs = $service->GetSubcategory($_GET['subcatid']); //naming
?>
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
<table border="0" cellpadding="0" cellspacing="0" width="980" height="500" dir="rtl" align="left" bgcolor="#ffffff">
  <tr>
    <td width="57">
      <div style="width:57px;"></div>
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
    <h2><?php echo $subs["subcatNamear"]; //echo"123";
        ?></h2>


    <table cellpadding="0" cellspacing="0" border="0" width="100%">
      <?php if ($a < 0) {
        echo "&#1607;&#1584;&#1607; &#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1602;&#1610;&#1583; &#1575;&#1604;&#1573;&#1606;&#1588;&#1575;&#1569;<br>
&#1610;&#1585;&#1580;&#1609; &#1575;&#1604;&#1573;&#1578;&#1589;&#1575;&#1604; &#1576;&#1606;&#1575; &#1593;&#1604;&#1609; &#1575;&#1604;&#1576;&#1585;&#1610;&#1583; &#1575;&#1604;&#1575;&#1604;&#1603;&#1578;&#1585;&#1608;&#1606;&#1610; &#1575;&#1604;&#1578;&#1575;&#1604;&#1610;: <a href='mailto:info@edouardhonein.com'  class='mouseover' style='font-size: 14px; text-decoration: none;'>info@edouardhonein.com</a>";
      } else { ?>
        <?php foreach ($items as $item) { ?>


          <tr>
            <td width="45%">
              <?php if ($item["itemText"] != "") { ?>
                <a href="categorydetails.php?itemid=<?php echo $item["itemId"] ?>&catid=<?php echo $_GET['catid'] ?>" class="mouseoverwhite" style="text-decoration:none"><?php echo $item["itemTitle"] ?></a>
              <?php } else { ?>
                <span style="color:#0400a9;"><?php echo $item["itemTitle"] ?></span>
              <?php } ?>
            </td>

            <?php if ($item["itemText"] != "") { ?>
              <td height="35"><a href="documents/<?php echo $item["itemDoc"] ?>"> <?php if ($item["itemDoc"] != "") { ?><img src="images/down.png" align="absmiddle" border="0"></a>&nbsp;<span style="font-size:8px;"><a href="documents/<?php echo $item["itemDoc"] ?>" class="mouseoverwhite" style="font-size:8px;">Download&nbsp;&nbsp;Word&nbsp;&nbsp;Document</a></span>&nbsp;<a href="documents/<?php echo $item["itemDoc"] ?>"><img src="images/word.png" align="absmiddle" border="0"></a><?php } ?></td>
          </tr>
        <?php } else { ?>
          <td height="35"><a href="documents/<?php echo $item["itemDoc"] ?>"><?php if ($item["itemDoc"] != "") { ?><img src="images/down.png" align="absmiddle" border="0"></a>&nbsp;<span style="font-size:8px;"><a href="documents/<?php echo $item["itemDoc"] ?>" class="mouseoverwhite" style="font-size:8px;">Download&nbsp;&nbsp;PDF&nbsp;&nbsp;Document</a></span>&nbsp;<a href="documents/<?php echo $item["itemDoc"] ?>"><img src="images/pdf.png" align="absmiddle" border="0"></a><?php } ?></td>
  </tr>
<?php } ?>

<tr>
  <td height="1" background="images/tdbg.png" style="background-repeat:no-repeat; background-position:right" colspan="2" dir="rtl"></td>
</tr>

<?php } ?>

<?php } ?>







<tr>
  <td height="50" colspan="5" align="center"></td>
</tr>
</table>