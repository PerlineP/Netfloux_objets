<?php

declare(strict_types=1);


class MovieCtrl implements ControllerInterface
{

  private array $omdbGenres = [
    'Action'    => 'Action',
    'Adventure' => 'Aventure',
    'Comedy'    => 'Comédie',
    'Drama'     => 'Drame',
    'Horror'    => 'Horreur',
    'Romance'   => 'Romance',
    'Sci-Fi'    => 'SF',
    'Thriller'  => 'Thriller',
    'Western'   => 'Western',
    'Fantasy'   => 'Fantastique',
  ];

  private string|null $msgError = null;
  private string|null $msgSuccess = null;

  private MovieModel $movieModel;
  private array $movies = [];

  private string $search = "";

  private OmdbService $omdbService;
  private array $searchResult = [];

  private CategoryModel $categoryModel;
  private array $categories = [];

  private array $movieDetails = [];

  public function __construct()
  {
    $this->movieModel = new MovieModel();
  }


  public function manage(): void
  {

    if (!isset($_SESSION['user'])) {
      header('Location: index.php?page=user&action=signin');
      exit();
    }

    $action = filter_input(INPUT_GET, 'action');

    if ($action === 'movieList') {
      $this->showMovieList();
    } elseif ($action === 'addMovie') {
      $this->showAddMovie();
    } elseif ($action === 'movieDetails') {
      $this->showMovieDetails();
    }
  }

  private function showAddMovie(): void
  {

    $this->omdbService = new OmdbService();
    $this->categoryModel =  new CategoryModel();
    $categories          = $this->categoryModel->getAll();

    if ($categories === null) {
      $this->msgError = "Impossible de récupérer les catégories";
      $this->categories = [];
    } else {
      $this->categories = $categories;
    }

    $imdbId = filter_input(INPUT_POST, 'imdbID');

    if (is_string($imdbId)) {
      $this->addMovieFromOmdb(trim($imdbId));
    }

    $this->searchOmdb();
    require_once 'src/view/addMovie.php';
  }

  private function showMovieDetails(): void
  {
    $movieId = filter_input(INPUT_GET, 'id');
    $this->movieDetails = $this->movieModel->getMoviebyId($movieId);

    if (!$this->movieDetails) {

      $this->msgError = "Impossible d'afficher les informations du film.";
    }
    require_once 'src/view/MovieDetails.php';
  }

  private function addMovieFromOmdb(string $imdbId): void
  {

    $movie = $this->omdbService->getMovie($imdbId);

    if ($movie === null) {
      $this->msgError = "Ce film est introuvable sur Omdb";
      return;
    }

    $category = $this->findCategory($movie['genres']);

    $added = $this->movieModel->addMovie(
      $movie['title'],
      $movie['summary'],
      $movie['year'],
      $movie['time'],
      $movie['picture'],
      $movie['category_id'] ?? null
    );

    if ($added) {
      $this->msgSuccess = "Le film " . $movie['title'] . " a été ajouté" . ($category ? ' à la category ' . $category['category_name'] . '.' : ', sans catégorie.');
    } else {
      $this->msgError = " Le  film " . $movie['title'] . " n'a pas pu être enregistré.";
    }
  }

  private function findCategory(array $genres): array|null
  {

    foreach ($genres as $genre) {
      $categoryName = $this->omdbGenres[$genre] ?? null;

      foreach ($this->categories as $category) {

        if ($category['category_name'] === $categoryName) {

          return $category;
        }
      }
    }

    return null;
  }

  private function searchOmdb(): void
  {
    $search = filter_input(INPUT_GET,  'search');
    $this->search =  is_string($search) ? trim($search) : '';

    if ($this->search === '') {
      return;
    }

    $this->searchResult = $this->omdbService->search($this->search);

    if (empty($this->searchResult)) {
      $this->msgError = "Aucun film trouvé pour : $this->search";
    }
  }

  private function showMovieList(): void
  {

    $movies = $this->movieModel->getAll();
    if ($movies === null) {
      $this->msgError = "Impossible de charger la liste des films.";
    } else if ($movies === false) {
      $this->msgError = "Aucun film trouvé.";
    } else {
      $this->movies     = $movies;
      $nbrMovies        = count($movies);

      $this->msgSuccess = "Il y a $nbrMovies film" . ($nbrMovies > 1 ? 's' : '');
    }

    require_once 'src/view/MovieList.php';
  }

  private function addMovieList(): void
  {
    $title = filter_input(INPUT_POST, 'title');
    $summary = filter_input(INPUT_POST, 'summary');
    $year = filter_input(INPUT_POST, 'year');
    $time = filter_input(INPUT_POST, 'time');
    $isWatched = filter_input(INPUT_POST, 'is_watched');
    $rank = filter_input(INPUT_POST, 'rank');
    $picture = filter_input(INPUT_POST, 'picture');
  }
}
