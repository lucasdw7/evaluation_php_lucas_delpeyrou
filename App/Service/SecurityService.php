<?php

namespace App\Service;

use App\Repository\UsersRepository;
use App\Entity\Users;
use Mithridatem\Validation\Validator;
use Mithridatem\Validation\Exception\ValidationException;
// use App\Utils\StringTools;

class SecurityService
{
    private readonly UsersRepository $UsersRepository;
    private readonly Validator $validator;

    public function __construct()
    {
        $this->UsersRepository = new UsersRepository();
        $this->validator = new Validator();
    }

    //Logique métier de la création de compte
    public function addUser(array $user): string
    {

        //Test si les mots de passe sont identiques
        if ($user["password"] != $user["verif_password"]) {
            return "Les mots de passe ne sont pas identiques";
        }

        //Nettoyer les entrées
        // $user = StringTools::sanitize_array($user);

        //Test si l'utilisateur existe 
        if ($this->UsersRepository->isUserExistWithEmail($user["email"])) {
            return "Les informations email / password sont incompatibles avec l'ajout d'un compte";
        }

        //Assigner les valeurs par défault
        $user["imgProfil"] = "profil.png";
        $user["status"] = true;
        $user["grants"] = "ROLE_USER";

        //Hydratation en User
        $newUser = Users::hydrateUser($user);

        try {
            $this->validator->validate($newUser);
        } catch (ValidationException $e) {
            return $e->getMessage();
        }

        //Hash du password
        $newUser->hashPassword();

        try {
            //code//Save en BDD du User
            $this->UsersRepository->saveUser($newUser);
        } catch (\PDOException $ex) {
            return "Erreur d'enregistrement";
        }

        return "Le compte " . $newUser->getEmail() . " a été ajouté en BDD";
    }

    //Logique métier de la connexion
    public function connexion(array $post): string
    {
        //Nettoyer
        // $user = StringTools::sanitize_array($post);

        //Récupére l'objet User
        $user = $this->UsersRepository->findUserByEmail($post["email"]);
        
        //Si le compte n'existe pas
        if (!isset($user)) {
            return "Les informations de connexion email et ou password sont invalides";
        }
        
        //test si les champs sont valides
        try {
            $this->validator->validate($user);
        } catch (ValidationException $e) {
            return $e->getMessage();
        }

        //Test si le password est correct
        if ($user instanceof Users && $user->verifPassword($post["password"])) {
            $this->onAuthentificationSuccess($user);
            return "Connecté";
        }

        $this->onAuthentificationFailed();
        
        return "Les informations de connexion email et ou password ne sont pas correctes";
    }
    
    private function onAuthentificationSuccess(Users $user): void 
    {
        //Création des super globales de session
        $_SESSION["email"] = $user->getEmail();
        $_SESSION["firstname"] = $user->getFirstname();
        $_SESSION["lastname"] = $user->getLastname();
        header("Refresh:2; url=/");
    }

    private function onAuthentificationFailed(): void
    {
        session_destroy();
        header("Refresh:3; url=/login");
    }

    //Logique métier de la déconnexion
    public function deconnexion() {
        session_destroy();
        header("Location:/");
    }
    
}
