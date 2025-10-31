<?php

namespace App\Repository;

use App\Entity\Users;
use App\Database\SqlDB;

class UsersRepository
{
    //Constructeur
    public function __construct() 
    {
        $this->setConnexion();
    }

    //Attribut pour la connexion
    protected \PDO $connexion;

    //Initialisation de la connexion à la BDD
    protected function setConnexion(): void
    {
        $this->connexion = (new SqlDB())->connectBdd();
    }

    /**
     * Méthode pour enregistrer un User en BDD
     * @param Users $user (Objet User à ajouter en BDD)
     * @return void ne retourne rien
     */
    public function saveUser(Users $user): void
    {
        //1 écrire la requête SQL
        $request = "INSERT INTO users(firstname, lastname, email, pseudo, `password`, img_profile, grants, `status`)
        VALUE (?,?,?,?,?,?,?,?)";
        //2 préparation de la requête
        $req = $this->connexion->prepare($request);
        //3 assigner les paramètres
        $req->bindValue(1, $user->getFirstname(), \PDO::PARAM_STR);
        $req->bindValue(2, $user->getLastname(), \PDO::PARAM_STR);
        $req->bindValue(3, $user->getEmail(), \PDO::PARAM_STR);
        $req->bindValue(5, $user->getPassword(), \PDO::PARAM_STR);
        //4 exécuter la requête
        $req->execute();
    }

    /**
     * Méthode pour rechercher un User avec son id
     * @param int $id id du User à chercher en BDD
     * @return Entity|null retourne un Objet User(Entity) ou null
     */
    public function find(int $id): ?Users
    {
        $request = "SELECT id, firstname, lastname, email,`password`,
        FROM users WHERE id = ?";
        $req = $this->connexion->prepare($request);
        $req->bindParam(1, $id, \PDO::PARAM_INT);
        $req->execute();
        $userTab = $req->fetch(\PDO::FETCH_ASSOC);
        $user = Users::hydrateUser($userTab);
        return $user;
    }

    /**
     * Méthode pour rechercher tous les User
     * @return array<Users> retourne un tableau avec tous les User
     */
    public function findAll(): array
    {
        $request = "SELECT id, firstname, lastname, email, `password` AS imgProfil FROM users";
        $req = $this->connexion->prepare($request);
        $req->execute();
        $req->setFetchMode(\PDO::FETCH_CLASS | \PDO::FETCH_PROPS_LATE, Users::class);
        $users = $req->fetchAll();
        //Réassigner le tableau de roles grants
        foreach ($users as $key => $value) {
            $value->setGrants($value->roles);
        }
        return $users;
    }

    public function isUserExistWithEmail(string $email): bool 
    {
        $request = "SELECT u.id FROM users AS u WHERE email = ?";
        $req = $this->connexion->prepare($request);
        $req->bindParam(1, $email, \PDO::PARAM_STR);
        $req->execute();
        
        //Test si le compte n'existe pas
        return $req->fetch(\PDO::FETCH_ASSOC);
    }
    //Modifier un Utilisateur
    public function findUserByEmail(string $email): ?Users
    {
        $request = "SELECT u.id, u.firstname, u.lastname, u.email FROM users AS u WHERE u.email = ?";
        $req = $this->connexion->prepare($request);
        $req->bindParam(1, $email, \PDO::PARAM_STR);
        $req->execute();
        $userTab = $req->fetch(\PDO::FETCH_ASSOC);
        //Test si l'utilisateur n'existe pas
        if (!$userTab) {
            return null;
        }
        //hydrater le tableau
        $user = Users::hydrateUser($userTab);
        
        return $user;
    }
}
