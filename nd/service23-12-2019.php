<?php


class Service{

	public $dbh;
	public function connect(){	
		
		$DB_NAME= 'ElhamFrieha';
		$DB_USER='ElhamUserDb';
		$DB_PASS= 'Upload@123';
		$this->dbh = new PDO('mysql:host=213.171.200.99;dbname=' . $DB_NAME, $DB_USER,$DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'UTF8'"));
        $this->dbh->exec("SET CHARACTER SET UTF8");

  //       $DB_NAME= 'elham';
		// $DB_USER='root';
		// $DB_PASS= '';
		// $this->dbh = new PDO('mysql:host=localhost;dbname=' . $DB_NAME, $DB_USER,$DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'UTF8'"));
  //       $this->dbh->exec("SET CHARACTER SET UTF8");


	}

	//disconnect from database
	public function disconnect(){
		$this->dbh=null;
	}
	
	function GetlatestIssue(){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT issueID FROM issues where published=1 ORDER BY issueID DESC LIMIT 1");
	$stm->execute();
	$issueID = $stm->fetchAll();
	$this->disconnect();
	return $issueID[0][0];
	}
	
	
		function GetlatestIssue2(){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT issueID FROM issues where published=1 ORDER BY issueID DESC LIMIT 1");
	$stm->execute();
	$issueID2 = $stm->fetchAll();
	$this->disconnect();
	return $issueID2[0][0];
	}
	function GetlatestInsertedArticle($articleID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT *  FROM articles  ORDER BY articleID DESC LIMIT 1 articleID = ".$articleID."");
	$stm->execute();
	$articleID = $stm->fetchAll();
	$this->disconnect();
	return $articleID[0][0];
	}
		function GetIssueById($issueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM issues WHERE  issueID = ".$issueID." ");
	$stm->execute();
	$issueID = $stm->fetchAll();
	$this->disconnect();
	return $issueID;

	}
	function GetIssueById1($issueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM issues WHERE  issueID = ".$issueID." And CategoriesID=1 ASC  LIMIT 1");
	$stm->execute();
	$issueID = $stm->fetchAll();
	$this->disconnect();
	return $issueID;

	}
	/*function AllArticlesById($issueID,$articleID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$issueID." and articleID = ".$articleID."");
	$stm->execute();
	$AllArticles = $stm->fetchAll();
	$this->disconnect();
	return $AllArticles;

	}*/
		function GetArticleById($articleID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT *  FROM articles  WHERE articleID=".$articleID."");
	$stm->execute();
	$articleID = $stm->fetchAll();
	$this->disconnect();
	return $articleID;

	}

	function GetArticlesByIssueAndCategory($issue_id,$cat_id)
	{
		$this->connect();
		$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$issue_id." AND categoryID=".$cat_id."  ORDER  BY articleID ASC");
		$stm->execute();
		$AllArticles = $stm->fetchAll();
		$this->disconnect();
		return $AllArticles;
		}
	
		function AllArticlesById($issueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$issueID."  ORDER  BY articleID ");
	$stm->execute();
	$AllArticles = $stm->fetchAll();
	$this->disconnect();
	return $AllArticles;
	
	}
	function GetFirstArticle($issueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$issueID."  AND categoryID = 1 AND articlestatus = 1 ORDER BY articleID DESC limit 1 ");
	$stm->execute();
	$AllArticles = $stm->fetch();
	$this->disconnect();
	return $AllArticles;
	
	}

		function GetSerElyom($issueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$issueID."  AND categoryID = 3 AND articlestatus = 1 ORDER BY articleID DESC limit 1 ");
	$stm->execute();
	$AllArticles = $stm->fetch();
	$this->disconnect();
	return $AllArticles;
	
	}


	function GetArchiveFirstArticle($ArchiveIssueID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$ArchiveIssueID."  AND categoryID = 1 AND articlestatus = 1 ORDER BY articleID DESC  ");
	$stm->execute();
	$AllArticles = $stm->fetch();
	$this->disconnect();
	return $AllArticles;
	
	}
	
	
	// function GetSecondArticle(){
	// $this->connect();
	// $stm = $this->dbh->prepare("SELECT * FROM articles WHERE  categoryID = 2 AND articlestatus = 1 ORDER BY articleID DESC limit 1 ");
	// $stm->execute();
	// $SecondArticle = $stm->fetch();
	// $this->disconnect();
	// return $SecondArticle;
	
	// }

		function GetSecondArticle()
	{
		$this->connect();
		$stm = $this->dbh->prepare("SELECT * FROM articles WHERE  categoryID = 2 AND articlestatus = 1 ORDER BY articleID DESC");
		$stm->execute();
		$articles = $stm->fetchAll();
		foreach ($articles as $article) {

		$stmt = $this->dbh->prepare("SELECT * FROM issues WHERE published=1 AND issueID = ".$article['issueID']." ORDER BY issueID DESC");
		$stmt->execute();
		$issue = $stmt->fetch();
		if (!empty($issue)) {
			return $article;
		}
		}

		
		
		$this->disconnect();
		//return $issue;
	}

	function GetAllIssues(){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM issues ORDER BY issueID DESC ");
	$stm->execute();
	$issueID = $stm->fetchAll();
	$this->disconnect();
	return $issueID;
	}
	
	
	function DoQuery($query){
		$this->connect();
		$st = $this->dbh->prepare($query);
		$st->execute();
		$rs = $st->fetchAll();
		$this->disconnect();
		return $rs;
	}
	function DoQueryGetID($query){
		$this->connect();
		$st = $this->dbh->prepare($query);
		$st->execute();
		$rs = $this->dbh->lastInsertId();
		$this->disconnect();
		return $rs;
	}
		
	function GetMainArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT *  FROM articles  WHERE issueID = ".$c." AND articlestatus = 1 AND mainorder > 0 ORDER BY mainorder ASC  LIMIT 5");
	$stm->execute();
	$mainarticles = $stm->fetchAll();
	$this->disconnect();
	return $mainarticles;
	
	}
	
	function GetMainMohallel($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c."  AND articlestatus = 1  AND categoryID=1  AND articleorder=3");
	$stm->execute();
	$MainMohallel = $stm->fetchAll();
	$this->disconnect();
	return $MainMohallel;
	
	}
	function GetMostReadingArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID =  ".$c." ORDER BY articleread DESC LIMIT 10");
	$stm->execute();
	$MostReading = $stm->fetchAll();
	$this->disconnect();
	return $MostReading;
	
	}
	
	function GetMainMakal($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c."  AND articlestatus = 1  AND categoryID=3  AND articleorder = 1  LIMIT 1");
	$stm->execute();
	$MainMakal = $stm->fetchAll();
	$this->disconnect();
	return $MainMakal;
	
	}
	
	function GetMainNadira($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=2 AND articleorder = 1 LIMIT 1");
	$stm->execute();
	$MainNadira = $stm->fetchAll();
	$this->disconnect();
	return $MainNadira;
	
	}
		function GetMainSaid($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE categoryID = 1 AND articlestatus = 1 AND issueID = ".$c." AND articleorder = 4");
	$stm->execute();
	$MainSaid = $stm->fetchAll();
	$this->disconnect();
	return $MainSaid;
	
	}

	function GetLatestArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("	
	SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1  AND categoryID=12 ORDER BY articleorder ASC LIMIT 4 ");
	$stm->execute();
	$LatestArticles = $stm->fetchAll();
	$this->disconnect();
	return $LatestArticles;
	
	}
	
	function GetMaintahkikat($c){
	$this->connect();
	$stm = $this->dbh->prepare("	
	SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID = 6  LIMIT 5");
	$stm->execute();
	$Maintahkikat = $stm->fetchAll();
	$this->disconnect();
	return $Maintahkikat;
	
	}
	
	function GetMainiktisad($c){
	$this->connect();
	$stm = $this->dbh->prepare("	
	SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=5  LIMIT 5");
	$stm->execute();
	$Mainiktisad = $stm->fetchAll();
	$this->disconnect();
	return $Mainiktisad;
	
	}
	
	
		function GetMainSport($c){
	$this->connect();
	$stm = $this->dbh->prepare("	
	SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=9 AND articleorder = 1 ");
	$stm->execute();
	$MainSport = $stm->fetchAll();
	$this->disconnect();
	return $MainSport;
	
	}
	
	function GetCategories(){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM categories ");
	$stm->execute();
	$Categories = $stm->fetchAll();
	$this->disconnect();
	return $Categories;
	
	}
		function GetCategoriesID(){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT categories.categoryID, categories.categoryname
								FROM categories
								ORDER BY categories.categoryID ASC ");
	$stm->execute();
	$CategoriesID = $stm->fetchAll();
	$this->disconnect();
	return $CategoriesID;
	
	}
	
		
	function GetArtilcesFirstPage($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=1 ORDER BY articleorder ASC");
	$stm->execute();
	$ArtilcesFirstPage = $stm->fetchAll();
	$this->disconnect();
	return $ArtilcesFirstPage;
	
	}
	
	function GetArticlesByCategoryId($c,$categoryID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c." AND categoryID=".$categoryID." ORDER BY articleorder ASC");
	$stm->execute();
	$ArticlesById = $stm->fetchAll();
	$this->disconnect();
	return $ArticlesById;
	
	}
	function GetArticleDetailsById($c,$articleID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT* FROM articles WHERE issueID = ".$c." AND articleID=".$articleID." ORDER BY articleorder ASC");
	$stm->execute();
	$ArticleDetailsById = $stm->fetchAll();
	$this->disconnect();
	return $ArticleDetailsById;
	
	}
	function GetArticlePicByCatId($articleID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articlespictures WHERE articleID = ".$articleID."  ORDER BY articlepictureorder ASC");
	$stm->execute();
	$ArticlePicByCatId = $stm->fetchAll();
	$this->disconnect();
	return $ArticlePicByCatId;
	
	}
	function FirstPageById($c,$articleID,$categoryID){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND  categoryID=".$categoryID." AND articleID =".$articleID."");
	$stm->execute();
	//$stm->bindParam(":articleID",$articleID);
	$FirstPageByDetails = $stm->fetchAll();
	$this->disconnect();
	return $FirstPageByDetails;
	
	}
	
	function GetArtilcesLastPage($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=12 ORDER BY articleorder ASC limit 6");
	$stm->execute();
	$ArtilcesLastPage = $stm->fetchAll();
	$this->disconnect();
	return $ArtilcesLastPage;
	
	}	
	function GetArabMainArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=7 ORDER BY articleorder ASC");
	$stm->execute();
	$ArabMainArticles = $stm->fetchAll();
	$this->disconnect();
	return $ArabMainArticles;
	
	}

    function GetWorldMainArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=8 ORDER BY articleorder ASC limit 5");
	$stm->execute();
	$WorldMainArticles = $stm->fetchAll();
	$this->disconnect();
	return $WorldMainArticles;
	
	}	
	
	
	 function GetMahaleyatMainArticles($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=4 ORDER BY articleorder ASC");
	$stm->execute();
	$MahaleyatMainArticles = $stm->fetchAll();
	$this->disconnect();
	return $MahaleyatMainArticles;
	
	}
	
	 function GetMonawwaatMainArticle($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=11 ORDER BY articleorder = 1 LIMIT 1");
	$stm->execute();
	$MonawwaatMainArticle = $stm->fetchAll();
	$this->disconnect();
	return $MonawwaatMainArticle;
	
	}
	
    function GetSakafaMainArticle($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=10 ORDER BY articleorder = 1 LIMIT 1");
	$stm->execute();
	$SakafaMainArticle = $stm->fetchAll();
	$this->disconnect();
	return $SakafaMainArticle;
	
	}
	
	
	function GetAllArtilcesFirstPage($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=1 ORDER BY articleorder ASC");
	$stm->execute();
	$ArtilcesAllFirstPage = $stm->fetchAll();
	$this->disconnect();
	return $ArtilcesAllFirstPage;
	
	}
   function GetAds($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=13 ORDER BY articleorder ASC");
	$stm->execute();
	$Ads = $stm->fetchAll();
	$this->disconnect();
	return $Ads;
	
	}
	
	function GetArabArticleHome($c){
	$this->connect();
	$stm = $this->dbh->prepare("SELECT  * FROM articles WHERE issueID = ".$c." AND articlestatus = 1 AND categoryID=7 ORDER BY articleorder ASC limit 1");
	$stm->execute();
	$ArabArticle = $stm->fetchAll();
	$this->disconnect();
	return $ArabArticle;
	
	}
	
	function GetArchiveArticleOneByDate($date)
	{
		$this->connect();
		$stm = $this->dbh->prepare("SELECT * FROM issues WHERE issuedate = '".$date."'");
		$stm->execute();
		$issue = $stm->fetch();
		$issuenumber = $issue['issueID'];
		$stmt = $this->dbh->prepare("SELECT * FROM articles WHERE  issueID=".$issuenumber." AND categoryID = 1");
		$stmt->execute();
		$article = $stmt->fetch();
		$this->disconnect();
		return $article;
	}
	
	function GetArchiveArticleTwoByDate($date)
	{
		$this->connect();
		$stm = $this->dbh->prepare("SELECT * FROM issues WHERE issuedate <= '".$date."' ORDER BY issueID DESC");
		$stm->execute();
		$issues = $stm->fetchAll();
		foreach ($issues as $issue) {
			$stmt = $this->dbh->prepare("SELECT * FROM articles WHERE issueID=".$issue['issueID']." AND categoryID = 2");
			$stmt->execute();
			$articletwo = $stmt->fetch();
			if (!empty($articletwo)) {
				$this->disconnect();
				return $articletwo;
			}
		}
		$this->disconnect();
		return $articletwo;
	}
	// Rating Articles 
	
	
	// Function updatecounter
	
		function updatecounter($readcounter, $mincoeff, $maxcoeff, $minhits, $maxhits)
	{
		if($readcounter<$minhits) $readcounter = $minhits + mt_rand(1, 5);
		elseif($readcounter<$maxhits) $readcounter = $readcounter + mt_rand($mincoeff, $maxcoeff);
		else $readcounter++;
		return $readcounter;
	}

		// end of Function  update counter
			// Function calculate interval
	function calculateinterval()
	{
		$interval = time() % 86400;
		$interval = ceil($interval / 1800) ;
		return $interval;
	}


	//Rating FirstArticle//

	function ratingFirstArticle($FirstArticle){
	if($j=1)
	{
		$interval = $this->calculateinterval();
		switch($interval)

		{
         case 5:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 5,97332, 107239);
					break;
			case 6:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 5,107239, 117027);
					break;
			case 7:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 5,117027, 127667);
					break;
			case 8:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 5,127667, 138305);
					break;
			case 9:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1, 15,138305, 134315);
					break;
			case 10:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 15,134315, 170222);
					break;
			case 11:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 15,170222, 180861);
					break;
			case 12:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],  1, 15,180861, 212778);
					break;
			case 13:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 21, 212778, 223417);
					break;
			case 14:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1, 21,223417, 215876);
					break;
			case 15:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1,21, 215876, 203912);
					break;
			case 16:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1,21,203912, 265973);
					break;
			case 29:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1,15, 265973, 276611);
					break;
			case 30:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1,15, 276611, 305474);
					break;
			case 31:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1,21, 305474, 340445);
					break;
			case 32:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 21, 340445, 390542);
					break;
			case 33:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1,21, 390542, 393640);
					break;
			case 34:
					$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1,21, 393640, 425557);
					break;
			
			case 35:
					// $FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1, 21, 421344, 431877);
			       $FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'],1, 21, 425557, 436195);
					break;
			case 36:
					// $FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 21, 431877, 518252);
			$FirstArticle['articleread'] = $this->updatecounter($FirstArticle['articleread'], 1, 21, 436195, 518252);
					break;
			
			default:
					$FirstArticle['articleread']++;
		}





		//var_dump($FirstArticle['articleread']);

		$rs3 = $this->DoQuery('UPDATE articles SET articleread = '.$FirstArticle['articleread'].' WHERE articleID = '.$FirstArticle['articleID']);

	}
		
		

	}

//End of Rating FirstArticle//
	
	//Rating SecondArticle//

function ratingSecondArticle($SecondArticle){
	if($j=1)
	{
		$interval = $this->calculateinterval();

		switch($interval)
		{
			case 5:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 200, 300);
					break;
			case 6:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 300, 400);
					break;
			case 7:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 400, 500);
					break;
			case 8:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'],1, 1, 500, 600);
					break;
			case 9:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 2, 600, 700);
					break;
			case 10:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 2, 700, 800);
					break;
			case 11:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 2,800, 900);
					break;
			case 12:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 2,900, 1000);
					break;
			case 13:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,1050, 1150);
					break;
			case 14:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 1150,1200);
					break;
			case 15:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1200, 1250);
					break;
			case 20:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1200, 1250);
					break;
			case 21:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1200, 1250);
					break;
			case 24:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1200, 1250);
					break;
						case 25:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1200, 1280);
					break;
			case 29:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1250, 1300);
					break;
			case 30:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 3,1300, 1350);
					break;
			case 31:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'],  1, 1,1350,1400);
					break;
			case 32:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 1500,2000);
					break;
					
			case 33:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,2000, 2600);
					break;
					
	        case 34:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1, 2600, 2700);
					break;
					
	        case 35:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,2700, 2900);
					break;
			
            			
	        case 36:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,2900, 3000);
					break;
								
			       			
	        case 37:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,3000, 3150);
					break;
						       			
	        case 38:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,3150, 3250);
					break;
						       			
	        case 39:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,3250, 3500);
					break;
						       			
	        case 40:
					$SecondArticle['articleread'] = $this->updatecounter($SecondArticle['articleread'], 1, 1,3500, 3750);
					break;
					
			default:
					$SecondArticle['articleread']++;
		}
		//var_dump($SecondArticle['articleread']);

		$rs3 = $this->DoQuery('UPDATE articles SET articleread = '.$SecondArticle['articleread'].' WHERE articleID = '.$SecondArticle['articleID']);
	}
}
	//End Rating SecondArticle	
}//end class

	
	
	if(isset($_POST['callback']))
{
	if($_POST['callback'] == 'GetAllIssues')
	{
		$service = new Service();
		echo json_encode($service->GetAllIssues());
	}

	
}
?>


