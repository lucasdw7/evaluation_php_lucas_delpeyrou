<?php

namespace App\Entity;

use Mithridatem\Validation\Attributes\NotBlank;
// use Mithridatem\Validation\Attributes\Pattern;

class Category

{
    /** Bloc attributs  **/
    private ?int $id;
    #[NotBlank]
    private ?string $name;
    #[NotBlank]

    /** Bloc constructeur   **/

    public function __construct(
        ?string $firstname = null,
        ?string $name = null,
       
    ) {
        $this->name = $name;
        $this->id = null;
    }

    /** Bloc Getters et Setters **/
    
     public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name;
    }

}    