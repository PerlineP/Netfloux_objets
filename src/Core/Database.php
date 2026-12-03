<?php

declare(strict_types=1);

class Database
{

  private static PDO|null $pdo  = null;

  public static function getConnection(): PDO
  {

    if (self::$pdo === null) {

      $config = self::loadConfig();
      try {
        self::$pdo = new PDO(
          'mysql:host=' . $config['host'] . ';dbname=' . $config['dbname'],
          $config['user'],
          $config['password'],
          [
            PDO::ATTR_ERRMODE               => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE    => PDO::FETCH_ASSOC
          ]
        );
      } catch (PDOException $e) {

        die('Echec connexion BDD : ' . $e->getMessage());
      }
    }

    return self::$pdo;
  }

  private static function loadConfig(): array
  {
    $configFile = __DIR__ . '/../../config/database.php';

    if (!is_file($configFile)) {

      die('Configuration manquante : Copiez config/database.exemple.php en ' . 'config/database.php
     et renseignez vos identifiants!');
    }

    return require $configFile;
  }
}
