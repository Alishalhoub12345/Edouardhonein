<?php error_reporting(E_ALL^E_NOTICE);
      class connection
      {     var $serverName;  //ACC_ALIA
            var $user;       // ssa
            var $pwd;       //  blank pwd
            var $DB;        //master
            var $lnk;       //link
			 /*function connection()
            {    
                  $this->serverName = 'localhost';
                  $this->user = 'root';
                  $this->pwd = '';
                  $this->DB = "nd_zalka"; 
                  $this->lnk = mysql_connect($this->serverName,$this->user, $this->pwd)
                   or die( "<strong>ERROR: Connection to the server failed</strong>" );
                    
            }*/
           function connection()
            {    
                  $this->serverName = '213.171.218.234';
                  $this->user = 'nduser';
                  $this->pwd = 'Nduser2013!';
                  $this->DB = "ndzalka"; 
                  $this->lnk = mysql_connect($this->serverName,$this->user, $this->pwd)
                   or die( "<strong>ERROR: Connection to the server failed</strong>" );
                    
            }
            function Open()
            {     mysql_select_db($this->DB, $this->lnk)
                  or die( "<strong>ERROR: Selecting database failed</strong>" );
            }
            function Close()
            {     mysql_close($this->lnk);
            }
      }
?>
