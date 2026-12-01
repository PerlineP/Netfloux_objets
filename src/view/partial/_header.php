<!-- Navbar -->
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <a class="navbar-brand" href="index.php">Netfloux</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="add.php">Ajouter</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="list.php">Liste</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Compte
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">

              <!-- Vérifier si l'user n'est pas connecter -->
              <!-- SESSION['user'] n'existe que si l'utilisateur est connecté 
              Signup() le créer, lgOut() le  supprime avec session_destroy()) -->
              <?php if (!isset($_SESSION['user'])) { ?>
              <a class="dropdown-item" href="index.php?page=user&action=signin">Connexion</a>
              <a class="dropdown-item" href="index.php?page=user&action=signup">Création de compte</a>
              <?php } else { ?>
              <a class="dropdown-item" href="index.php?page=user&action=logout">Déconnexion</a>
              <?php } ?>
            </div>
          </li>

          <!-- Si l'user est connecté on verifie son pseudo et on affiche son pseudo dans la navbar -->
          <?php if (isset($_SESSION['user'])) { ?> 
          <li class="nav-item">
            <a class="nav-link disabled" href="#"><?= $_SESSION['user']['pseudo'] ?></a>
          </li>
          <?php } ?>
        </ul>
        <form class="form-inline my-2 my-lg-0">
          <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
      </div>
    </nav>
</header>