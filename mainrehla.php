<?php error_reporting(E_ALL ^ E_NOTICE); ?>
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
    <td width="57">
      <div style="width:57px;"></div>
    </td>
    <td valign="top" align="right" width="320"><?php if ($_GET['catid'] == 1) { ?>
        <img src="images/siasi.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" />
    </td>
  <?php } else if ($_GET['catid'] == 2) { ?>
    <img src="images/sahafi.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" /></td>
  <?php } else if ($_GET['catid'] == 3) { ?>
    <img src="images/about.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" /></td>
  <?php } ?>
  <td width="25">&nbsp;</td>
  <td width="535" valign="top">
    <h1>&#1573;&#1583;&#1608;&#1575;&#1585; &#1581;&#1606;&#1610;&#1606; &#1575;&#1604;&#1605;&#1601;&#1603;&#1585; &#1608;&#1575;&#1604;&#1571;&#1583;&#1610;&#1576; <br></h1>
    <h2>&#1571;&#1583;&#1576; &#1575;&#1604;&#1585;&#1581;&#1604;&#1575;&#1578;</h2>
    <table cellpadding="0" cellspacing="0" border="0" width="100%">
      <?php foreach ($moufakers as $moufaker) { ?>
        <tr>
          <td width="45%"><a href="adabelrehladetails.php?id=<?php echo $moufaker["moufakermainId"] ?>&catid=3" class="mouseoverwhite" style="text-decoration:none"><?php echo $moufaker["moufakermainTitle"] ?></a></td>


          <td height="35"><a href="documents/<?php echo $moufaker["moufakermainDoc"] ?>"><?php if ($moufaker["moufakermainDoc"] != "") { ?><img src="images/down.png" align="absmiddle" border="0"></a>&nbsp;<span style="font-size:8px;"><a href="documents/<?php echo $moufaker["moufakermainDoc"] ?>" class="mouseoverwhite" style="font-size:8px;">Download&nbsp;&nbsp;Word&nbsp;&nbsp;Document</a></span>&nbsp;<a href="documents/<?php echo $moufaker["moufakermainDoc"] ?>"><img src="images/word.png" align="absmiddle" border="0"></a><?php } ?></td>
        </tr>
        <tr>
          <td height="1" background="images/tdbg.png" style="background-repeat:no-repeat; background-position:right" colspan="2" dir="rtl"></td>
        </tr>

      <?php } ?>









      <tr>
        <td height="50" colspan="5" align="center"></td>
      </tr>
    </table>