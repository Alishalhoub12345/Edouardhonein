<?php


class Service
{

	public $dbh;
	public function connect()
	{
		//date_default_timezone_set('Europe/London');
		$this->dbh = new PDO('mysql:host=213.171.200.103;dbname=edouardhonein;charset=utf8', 'edouardhonein', 'Honein@123');
		//	$this->dbh=new PDO('mysql:host=localhost;dbname=menzaman;charset=utf8','root','');

	}

	//disconnect from database
	public function disconnect()
	{
		$this->dbh = null;
	}
	function GetAbout($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select * from  tblabout where tblabout.aboutPage=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetAbouts()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("SELECT  tblabout.aboutPage FROM tblabout ");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}

	function GetCount()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("	SELECT Count(tblabout.aboutId) AS CountOflistId FROM tblabout");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetGallery()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblgallery ");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}

	function GetItems($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select tblitems.itemId, tblitems.itemTitle, tblitems.itemDoc, tblitems.itemText  from  tblitems where tblitems.subcatId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetSubcategory($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select tblsubcategory.subcatNamear from  tblsubcategory where tblsubcategory.subcatId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetCategory($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select tblcategory.categoryNamear from  tblcategory where tblcategory.categoryId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetDetails($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblitems where tblitems.itemId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetMoufaker()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblmoufakermain");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetRasamain()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblrasamain");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetRasa($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblrasa where tblrasa.rasamainId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetMoufakere($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblmoufaker where tblmoufaker.moufakermainId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetKitabats()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblkitabatmain");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetAdabia($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tbladabia where tbladabia.kitabatmainId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
	function GetMounasabats()
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select tblmounasabat.mounasabatId, tblmounasabat.mounasabatTitle, tblmounasabat.mounasabatDoc   from  tblmounasabat");
		$stmt->execute();
		$res = $stmt->fetchAll();
		$this->disconnect();
		return $res;
	}
	function GetMounasabat($id)
	{
		$this->connect();
		$stmt = $this->dbh->prepare("select *  from  tblmounasabat where mounasabatId=:id");
		$stmt->bindParam(':id', $id);
		$stmt->execute();
		$res = $stmt->fetch();
		$this->disconnect();
		return $res;
	}
}
//end class