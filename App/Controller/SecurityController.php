<?php

namespace App\Controller;

use App\Service\SecurityService;

class SecurityController 
{
    private readonly SecurityService $securityService;

    public function __construct()
    {
        $this->securityService = new SecurityService();
    }

    /**
     * Méthode pour rendre une vue avec un template
     * @param string $template Le nom du template à inclure
     * @param string|null $title Le titre de la page
     * @param array $data Les données à passer au template
     * @return void
     */
    public function render(string $template, ?string $title, array $data = []): void
    {
        include __DIR__ . "/../../templates/template_" . $template . ".php";
    }

    /**
     * Méthode pour envoyer une réponse JSON
     * @param array $data Les données à encoder en JSON
     * @param int $statusCode Le code de statut HTTP
     * @return void
     */
    public function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_PRETTY_PRINT);
    }
    
    /**
     * Méthode pour vérifier si un formulaire a été soumis
     * @param array $post Les données POST
     * @return bool Vrai si le formulaire a été soumis, faux sinon
     */
    public function isFormSubmitted(array $post): bool
    {
        return isset($post["submit"]);
    }

    //Méthode login (se connecter)
    public function login() {
        //

        if ($this->isFormSubmitted($_POST)) {
            $data["message"] = $this->securityService->connexion($_POST);
        }

        $this->render('login','connexion',$data??[]);
    }

    //Méthode logout (se déconnecter)
    public function logout() {
        $this->securityService->deconnexion();
    }

    //Méthode register (créer un compte User)
    public function register() {
        //Test si le formulaire est submit
        if ($this->isFormSubmitted($_POST)) {
            //Appel de la logique du service
            $data["message"] = $this->securityService->addUser($_POST);
        }
        
        //rendu de la vue
        $this->render('register','register', $data ?? []);
    }
}
