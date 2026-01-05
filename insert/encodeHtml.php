<?php
	function encodeHTMLnbsp($sHTML)
	{	$sHTML=str_replace("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;","",$sHTML);
		$sHTML=str_replace("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;","",$sHTML);
		$sHTML=str_replace("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;","",$sHTML);
		$sHTML=str_replace("<br>","&nbsp;",$sHTML);
		return $sHTML;
	}
	
	function encodeHTMLhtml($sHTML)
	{
				
		$sHTML=str_replace("&rsquo;","'",$sHTML);
		$sHTML=str_replace("<br>","\n",$sHTML);
		$sHTML=str_replace("<br />","\n",$sHTML);
		$sHTML=str_replace("<br/>","\n",$sHTML);
		return $sHTML;
	}
function encodeHTMLtextArea($sHTML)
	{
		$sHTML=str_replace("<br>","\n",$sHTML);
		$sHTML=str_replace("<br />","\n",$sHTML);
		$sHTML=str_replace("<br/>","\n",$sHTML);
		return $sHTML;
	}
	function encodeHTMLdata($sHTML)
	{
		$sHTML=str_replace("&","&amp;",$sHTML);
		/*$sHTML=str_replace("<","&lt;",$sHTML);
		$sHTML=str_replace(">","&gt;",$sHTML);*/
		$sHTML=str_replace("'","&rsquo;",$sHTML);
		$sHTML=str_replace("’","&rsquo;",$sHTML);
		$sHTML=str_replace("®","&copy;",$sHTML);
		/*$sHTML=str_replace("á","&aacute;",$sHTML);
		$sHTML=str_replace("à","&agrave;",$sHTML);*/
		$sHTML=str_replace("ç","&ccedil;",$sHTML);
		//$sHTML=str_replace("é","&eacute;",$sHTML);
		$sHTML=str_replace("\n","<br/>",$sHTML);
		//$sHTML=str_replace("ê","&ecirc;",$sHTML);
//		$sHTML=str_replace("è","&egrave;",$sHTML);
//		
		
		return $sHTML;
	}
	
	function encodeHTMLinvers($sHTML)
	{
		
		$sHTML=str_replace("<br/>","\n",$sHTML);
		$sHTML=str_replace("&amp;","&",$sHTML);
		$sHTML=str_replace("&lt;","<",$sHTML);
		$sHTML=str_replace("&gt;",">",$sHTML);
		$sHTML=str_replace("&rsquo;","'",$sHTML);
		$sHTML=str_replace("&copy;","®",$sHTML);
		$sHTML=str_replace("&aacute;","á",$sHTML);
		$sHTML=str_replace("&agrave;","à",$sHTML);
		$sHTML=str_replace("&ccedil;","ç",$sHTML);
		$sHTML=str_replace("&eacute;","é",$sHTML);
		$sHTML=str_replace("&ecirc;","ê",$sHTML);
		$sHTML=str_replace("&egrave;","è",$sHTML);
		return $sHTML;
	}
?>

