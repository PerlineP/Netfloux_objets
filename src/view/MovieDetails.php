<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

!
<?php if (!$this->movieDetails) { ?>
  <h1>Film Inconnu</h1>
<?php } else { ?>
  <main class="container">

    <h1><?php ($this->movieDetails['movie_title']) ?></h1>

    <div class="card-body" style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
      <h1 class="card-title"><?= htmlspecialchars($this->movieDetails['movie_title']) ?></h1>
      <h5 class="card-title"> • <?= htmlspecialchars($this->movieDetails['movie_year']) ?></h5>
      <h5 class="card-title"> • <?= htmlspecialchars($this->movieDetails['movie_time']) ?>min</h5>

    </div>

    <!-- Affiche & synopsis-->
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; min-width: 200px;">
      <img class="card-img-top"
        src="<?= htmlspecialchars($this->movieDetails['movie_picture']) ?>"
        alt="Affiche du film"
        style="border-radius: 10px; height: 30%; width: 30%;">
    </div>

    <div class="card-body">
      <p class="card-text"><b>Synopsis:</b> <?= htmlspecialchars($this->movieDetails['movie_summary']) ?></p>
    </div>

    <!-- Note-->
    <div>Ma note:
      <?php for ($i = 1; $i <= 5; $i++) { ?>

        <?php if ($i <= $this->movieDetails["movie_rank"]) { ?>
          ★
        <?php } else { ?>
          ☆
        <?php } ?>
      <?php } ?>
    </div>

    <?php if ($this->movieDetails["movie_is_watched"] === 0) { ?>
      <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; min-width: 200px;">
        <i class="fa-regular fa-eye" style="color: rgb(0, 0, 0);"></i>
        <p class="card-text">Marquer comme regardé</p>
      </div>
    <?php } else { ?>
      <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; min-width: 200px;">
        <i class="fa-regular fa-eye-slash" style="color: rgb(0, 0, 0);"></i>
        <p class="card-text">Marquer comme non regardé</p>
      </div>
    <?php } ?>




    <div class="card">
      <?php if ($this->movieDetails['category_name']) { ?>
        <h5 class="card-title"><b>Genre:</b> <?= htmlspecialchars($this->movieDetails['category_name']) ?></h5>
      <?php } ?>
    </div>

  </main>

<?php } ?>





<?php
require_once 'src/view/partial/_footer.php';
?>