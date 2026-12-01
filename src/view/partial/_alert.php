<?php

// $this peut être ici utiliser car on à acces à tous les 
if ($this->msgError) { ?>
  <div class="alert alert-danger" role="alert">
      <?=  $this->msgError ?>
  </div>

<?php }

if ($this->msgSucess) { ?>
    <div class="alert alert-sucess" role="alert">
      <?= $this->msgSucess ?>
    </div>

<?php } ?>