<?php

class Database{
  private $server_name = "localhost";
  private $username = "root";
  private $password = "root";
  private $db_name = "the_company";
  protected $conn;

  public function __construct()
  {
                      # like briedge PHP and DB
    $this->conn = new mysqli($this->server_name, $this->username, $this->password, $this->db_name);

    if($this->conn->connect_error){
      die("Unable to connect to the datebase: " . $this->conn->connect_error);
    }
  }
}
?>