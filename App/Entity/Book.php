<?php

namespace App\Entity;

use DateTime;
use Mithridatem\Validation\Attributes\NotBlank;
// use Mithridatem\Validation\Attributes\Pattern;

class Book

{
    /** Bloc attributs  **/
    private ?int $id;
    #[NotBlank]
    private ?string $title;
    #[NotBlank]
    private ?string $description;
    #[NotBlank]
    private ?DateTime $publicationDate;
    #[NotBlank]
    private ?string $author;
    #[NotBlank]
    private ?Users $user;
    #[NotBlank]
    private ?Category $category;
    #[NotBlank]

    /** Bloc constructeur   **/

    public function __construct(
        ?string $title = null,
        ?string $description = null,
        ?string $publicationDate = null,
        ?string $author = null,
        ?string $user = null,
        ?string $category = null,

       
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->publicationDate = $publicationDate;
        $this->author = $author;
        $this->user = $user;
        $this->category = $category;
        $this->id = null;
    }

    /** Bloc Getters et Setters **/
    
     public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description;
    }
    
    public function getPublicationDate(): ?DateTime
    {
        return $this->publicationDate;
    }

    public function setPublicationDate(?DateTime $publicationDate): void
    {
        $this->publicationDate;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(?string $author): void
    {
        $this->author;
    }

    public function getUser(): ?Users
    {
        return $this->user;
    }

    public function setUser(?Users $user): void
    {
        $this->user;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): void
    {
        $this->category;
    }

}    