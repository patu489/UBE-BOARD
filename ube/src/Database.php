<?php
class Database {
  private $pdo;
  public function __construct($config) {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
      $config['db']['host'],
      $config['db']['port'],
      $config['db']['name'],
      $config['db']['charset']
    );
    $opt = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $this->pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $opt);
  }
  public function pdo() { return $this->pdo; }
}
