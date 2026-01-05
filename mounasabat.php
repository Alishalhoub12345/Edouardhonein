<?php error_reporting(E_ALL ^ E_NOTICE); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="ar" xml:lang="ar">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=windows-1256" />
  <meta http-equiv="Content-Language" content="ar-sy">
  <title>Edouard Honein</title>
  <link href="style.css" type="text/css" rel="stylesheet" />
  <script type="text/javascript" src="scripts/jquery.js"></script>
  <script type="text/javascript" src="scripts/jquery.slideshow.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#slideshow').slideshow({
        timeout: 5000,
        type: 'sequence', //random
        pauselink: 'pause1',
        pausecallback: function(self) {
          self.html('Play')
        },
        playcallback: function(self) {
          self.html('Pause');
        }
      });
    });


    $(function() {

      /*
      Add this code to every page.

      We start by hiding the body, and then fading it in.
      */
      $('body').hide().fadeIn('fast');

      /*
      Now we deal with all 'a' tags...
      */
      $('a').click(function() {
        /*
        Get the url from this anchors href
        */
        var link = $(this).attr('href');
        /*
        Fade out the whole page
        */
        $('body').fadeOut('fast', function() {
          /*
          When that's done (on the 'callback') send the browser to the link.
          */
          window.location.href = link;
        });
        return false;
      });

    });
  </script>


  <script type="text/javascript">
    function MM_swapImgRestore() { //v3.0
      var i, x, a = document.MM_sr;
      for (i = 0; a && i < a.length && (x = a[i]) && x.oSrc; i++) x.src = x.oSrc;
    }

    function MM_preloadImages() { //v3.0
      var d = document;
      if (d.images) {
        if (!d.MM_p) d.MM_p = new Array();
        var i, j = d.MM_p.length,
          a = MM_preloadImages.arguments;
        for (i = 0; i < a.length; i++)
          if (a[i].indexOf("#") != 0) {
            d.MM_p[j] = new Image;
            d.MM_p[j++].src = a[i];
          }
      }
    }

    function MM_findObj(n, d) { //v4.01
      var p, i, x;
      if (!d) d = document;
      if ((p = n.indexOf("?")) > 0 && parent.frames.length) {
        d = parent.frames[n.substring(p + 1)].document;
        n = n.substring(0, p);
      }
      if (!(x = d[n]) && d.all) x = d.all[n];
      for (i = 0; !x && i < d.forms.length; i++) x = d.forms[i][n];
      for (i = 0; !x && d.layers && i < d.layers.length; i++) x = MM_findObj(n, d.layers[i].document);
      if (!x && d.getElementById) x = d.getElementById(n);
      return x;
    }

    function MM_swapImage() { //v3.0
      var i, j = 0,
        x, a = MM_swapImage.arguments;
      document.MM_sr = new Array;
      for (i = 0; i < (a.length - 2); i += 3)
        if ((x = MM_findObj(a[i])) != null) {
          document.MM_sr[j++] = x;
          if (!x.oSrc) x.oSrc = x.src;
          x.src = a[i + 2];
        }
    }
    //
  </script>

</head>

<body>

  <?php require_once "service.php";
  $service = new Service(); ?>
  <?php $mounasabats = $service->GetMounasabats(); //namingmain
  ?>

  <table border="0" cellpadding="0" cellspacing="0" width="980" align="center" bgcolor="#0400a9" class="shadow2">

    <tr>
      <td>
        <table border="0" cellpadding="0" cellspacing="0" width="980" align="center" style="height:700px" dir="rtl" class="footer" bgcolor="#0400a9">
          <tr>
            <td height="40" colspan="2"></td>
          </tr>
          <?php include "top.php"; ?>
          <tr>
            <td height="20" colspan="2"></td>
          </tr>
          <tr>
            <td height="2" bgcolor="#FFFFFF"></td>
          </tr>
          <tr>
            <td height="20" colspan="2" bgcolor="#FFFFFF"></td>
          </tr>
          <tr>
            <td valign="top">

              <div lang='ar' dir="rtl" style="width:920px; margin-right:60px;">

                <?php
                if ($_GET['id'] == "") {
                  include_once "mainmounasabat.php";
                } else {
                  include_once "mounasabatdetails.php";
                }
                ?>

              </div>




            </td>
          </tr>
          <tr>
            <td height="40" colspan="2"></td>
          </tr>
          <tr>

          </tr>
        </table>
      </td>
    </tr>


    <tr>
      <td height="2" bgcolor="#FFFFFF"></td>
    </tr>
    <?php include "footer.php"; ?>
    <tr>
      <td height="20"></td>
    </tr>
  </table>
</body>

</html>