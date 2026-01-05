<?php
	$conn = new COM('ADODB.Connection');
	$db = realpath("../data/edouardhounein.mdb");
	$conn->Open("Provider=Microsoft.Jet.OLEDB.4.0; Data Source=$db");
?>