<?php
class config{
  private $pdo;
  public function konek(){
    $host = '127.0.0.1';
    $db = 'blog';
    $user = 'root';
    $pass = 'admin';
    $dsn = "mysql:host=$host;dbname=$db;";
    try{
      $pdo = new PDO($dsn, $user, $pass);
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
      return $pdo;
  
    }catch(PDOException $e){
      echo "koneksi gagal" . $e->getMessage();
    }
    return $this->pdo;
  }
}


