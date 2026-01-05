<style>
  h1 {

    font-size: 24px;
    padding: 0px 0px;
    margin: -3px 0px 15px 0px;
    color: #0400a9;
    font-weight: bold;
  }
</style>
<link href="style.css" rel="stylesheet" type="text/css" />
<table border="0" cellpadding="0" cellspacing="0" width="980" height="500" dir="rtl" align="left" bgcolor="#FFFFFF">
  <tr>
    <td width="57">
      <div style="width:57px;"></div>
    </td>
    <td valign="top" align="right" width="320"><img src="images/moufaker.jpg" height="580" align="right" width="320" style="margin-top:80px" class="shadow" /></td>
    <td width="25">&nbsp;</td>
    <td width="535" valign="top">
      <?php if ($abou['aboutTitle'] != "") { ?><h1><?php echo $abou['aboutTitle']; ?></h1><?php } ?>
      <span class="text"><?php echo $abou['aboutText']; ?></span>
    </td>
    <td width="30">
      <div style="width:33px;"></div>
    </td>
  </tr>


  <tr>
    <td height="50" colspan="5" align="center">&nbsp;</td>
  </tr>

  <tr>
    <td colspan="3"></td>
    <td colspan="2" align="center">
      <?php if ($_GET['page'] != 1) { ?>
        <a href="about.php?page=<?php echo $_GET['page'] - 1 ?>" class="page">&#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1575;&#1604;&#1587;&#1575;&#1576;&#1602;&#1577;</a>
      <?php } ?>
      <?php foreach ($about as $abouts) { ?>
        <a href="about.php?page=<?php echo $abouts['aboutPage'] ?>" class="page"><?php echo $abouts['aboutPage'] ?></a>
      <?php } ?>
      <?php if ($_GET['page'] < $count) { ?>
        <a href="about.php?page=<?php echo $_GET['page'] + 1 ?>" class="page">&#1575;&#1604;&#1589;&#1601;&#1581;&#1577; &#1575;&#1604;&#1578;&#1575;&#1604;&#1610;&#1577;</a>
      <?php } ?>
    </td>
  </tr>




  <tr>
    <td height="90" colspan="5" align="center">&nbsp;</td>
  </tr>
</table>