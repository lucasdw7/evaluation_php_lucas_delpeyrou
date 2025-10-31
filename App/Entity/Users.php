<?php

namespace App\Entity;

use Mithridatem\Validation\Attributes\Email;
use Mithridatem\Validation\Attributes\NotBlank;
// use Mithridatem\Validation\Attributes\Pattern;


class Users
{
    /** Bloc attributs  **/
    private ?int $id;
    #[NotBlank]
    private ?string $lastname;
    #[NotBlank]
    private ?string $firstname;
    #[NotBlank]
    private ?string $email;
    #[NotBlank]
    private ?string $password;

    /** Bloc constructeur   **/

    public function __construct(
        ?string $firstname = null,
        ?string $lastname = null,
        ?string $email = null,
        ?string $password = null,
    ) {
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->password = $password;
        $this->id = null;
    }

    /** Bloc Getters et Setters   **/

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): void
    {
        $this->firstname;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    /** Bloc méthodes   **/
    /**
     * Méthode pour hasher le password
     * @return void
     */
    public function hashPassword(): void
    {
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
    }

    /**
     * Méthode pour vérifier si le hash password est valide
     * @param string $plainPassword mot de passe en clair
     * @return bool true si valide false si invalide
     */
    public function verifPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->password);
    }

    /**
     * Méthode pour hydrater un Objet Users à partir d'un tableau de données
     * @param array $userData (tableau de données d'un Users)
     * @return Users retourne un Objet Users
     */
    public static function hydrateUser(array $userData): Users
    {
        $user = new Users(
            $userData['firstname'] ?? null,
            $userData['lastname'] ?? null,
            $userData['email'] ?? null,
            $userData['password'] ?? null
        );

        if (isset($userData['id'])) {
            $user->setId((int) $userData['id']);
        }

        return $user;
    }

    /**
     * Méthode pour convertir un Objet User en tableau de données
     * @return array retourne un tableau de données d'un User
     */
    public function toArray(): array
    {
        $userData =  [];
        //Crée un tableau de données à partir des attributs de l'objet User
        foreach ($this as $key => $value) {
            if ($key === 'grants' && is_array($value)) {
                $value = implode(',', $value);
            }
            $userData[$key] = $value;
        }
        return $userData;
    }
}
