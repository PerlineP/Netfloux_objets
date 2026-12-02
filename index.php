<?php

//On déclare le typage strict.
declare(strict_types=1);

session_start(); // Il suffit de le mettre une seule fois comparer à la méthode procédurale.


// On importe tous les fichiers directement dans index (comparer à la méthode procédurale.
//Pour traver les routes (car tous les Controller doivent passer par le fichier index).
require_once 'src/Core/ControllerInterface.php';
require_once 'src/Controller/CategoryCtrl.php';
require_once 'src/Controller/MovieCtrl.php';
require_once 'src/Controller/UserCtrl.php';
require_once 'src/Core/Database.php';
require_once 'src/Core/Model.php';

require_once 'src/Model/CategoryModel.php';
require_once 'src/Model/MovieModel.php';
require_once 'src/Model/UserModel.php';
require_once 'src/Service/OmdbService.php';

// Récupère la valeur à page= dans l'url.
// Comme $_GET mais ne renvoi  pasd'erreur si  la page n'xiste pas.
// Peut contenir NULL ou ou le nom de la page
$page = filter_input(INPUT_GET, 'page');

// La liste de toutes nos routes. Pour chaques routes un controller.
// Cibler une classe entière. La syntaxe: "index" => nomdelaClass::class qui signifie que route["movie"] fait référence à  une classe).
// Enregistre une classe en tant que valeur. (C'est un tableau associatif).
$route = [
  "movie" => MovieCtrl::class,
  "category" => CategoryCtrl::class,
  "user" => UserCtrl::class,
];

$controller = null;

// Boucle pour comparer et essayer de trouver le bon controller et la  correspondance entre $page et une valeur de $route [] une correspondance 

foreach ($route as $routeValue  =>  $className) {
  // A chaque tour de boucle :
  // $routeValue : Prend comme valeur la clé du tableau route[]
  // $className : Prend comme valeur la valeur de $route[$routeValue]

  if ($page === $routeValue) {
    $controller = new $className();
    $controller->manage();
    break;
  }
}


if ($controller === null) {
  $controller = new MovieCtrl();
  $controller->manage();
}
