<?php
declare(strict_types=1);


class UserCtrl {
     private string|null $msgError = null;
     private string|null $msgSucess = null;
     private UserModel $userModel;
    
     public function __construct() {
       $this->userModel = new UserModel();
     }
    
     public function manage(): void {
         $action =  filter_input(INPUT_GET, 'action');
         if($action === 'signin') {
           $this->showSignIn();
          
         } elseif ($action === 'signup') {
           $this->showSignUp();
          
         } elseif ($action === 'adduser') {
             $this->signUp();
         } elseif ($action === 'login') {
            $this->signIn();
         } elseif ($action ==='logout') {
            $this->logOut();
          // $this->showSignIn();
         } else {
           header('Location: index.php');
           exit();
         }
      }

      private function logOut(): void {
          $_SESSION = [];
          session_destroy();
          header('Location: index.php');
          exit();
      }

      private function showsignIn(): void {
        require_once 'src/view/signIn.php';
      }

      private function showsignUp(): void {
        require_once 'src/view/signUp.php';
      }

      private function signUp(): void {
        $email         =filter_input(INPUT_POST, 'email');
        $pseudo        =filter_input(INPUT_POST, 'pseudo');
        $password      =filter_input(INPUT_POST, 'password');
      
        $email = is_string($email)       ? trim($email)    : '';
        $pseudo =  is_string($pseudo)    ? trim($pseudo)   : '';
        $pseudo =  is_string($password)  ? $password       : '';
      
          if(empty($email) || empty($pseudo) || empty($password)) {
           $this->msgError = 'Veuillez remplir tous les champs.';
          } else {
          
           $userEmail= $this->userModel->getUserByEmail($email);
           $userPseudo= $this->userModel->getUserByEmail($pseudo);
          
          if ($userEmail === null || $userPseudo === null) {
            $this->msgError = "Impossible de vérifier votre compte.";
          } else if ($userEmail || $userPseudo) {
            $this->msgError = "Un utilisateur existe déjà avec ce pseudo ou cet email.";
          } else {

            $password = password_hash($password, PASSWORD_DEFAULT);

            $userId = $this->userModel->addUser($email, $password, $pseudo);

            if ($userId !== false) {

              $_SESSION['user'] = [
                  'id'   => $userId,
                  'pseudo'   => $pseudo,
                  'isAdmin'   => false,
              ];
              header('Location: index.php?page=movie&action&movieList');
              exit();
            }

            $this->msgError = "Impossible d'ajouter l'utlisateur.";
          }
         }

         require_once 'src/view/signIn.php';
     }

     private function signIn(): void
    {
        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');
 
        $email = is_string($email) ? trim($email) : '';
        $password = is_string($password) ? $password : '';
 
        if (empty($email) || empty($password)) {
            $this->msgError = "Veuillez renseigner tous les champs.";
        } else {
          $user = $this->userModel->getUserByEmail($email);

          if ($user === null) {

              // Ce cas est lié à un pb de récupération de données (erreur système)
              $this->msgError = "Impossible de vérifier votre compte.";

          } else if (!$user || !(password_verify($password, $user['user_password']))) {

              // Ce cas est lié à un pb utilisateur (différent du 1er if)
              $this->msgError = "Email ou mot de passe incorrect.";

          } else {

              $_SESSION['user'] = [
                  'id'        => $user['user_id'],
                  'pseudo'    => $user['user_pseudo'],
                  'is_admin'  => $user['user_is_admin']
              ];

              header('Location: index.php?page=movie&action=list');
              exit();
            }
        }
 
        //require_once 'src/view/signIn.php'; // l'une ou l'autre
        $this->showSignIn();
    }

  

}


