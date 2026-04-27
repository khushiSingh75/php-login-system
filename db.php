<?php
class Database{
  private $host = "localhost:3307";
  private $username = "root";
  private $password = "";
  private $dbname = "login_system";

  public $conn;

  public function getConnection(){
    $this->conn = new mysqli(
      $this->host, $this->username, $this->password, $this->dbname
    );
    iF($this->conn->connect_error){
      die("Connection failed: ".$this->conn->connect_error);
    }
    return $this->conn;
  }
}
?>