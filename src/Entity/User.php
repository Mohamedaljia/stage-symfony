<?php

namespace App\Entity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
    class User implements UserInterface, PasswordAuthenticatedUserInterface
{
        #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "nom est requise.")]
    #[Assert\Regex(
    pattern: "/^[a-zA-ZÀ-ÿ\s\-]+$/",
    message: "Le nom ne doit contenir que des lettres."
)]

    private ?string $nom = null;

    #[ORM\Column(length: 255)]
     #[Assert\NotBlank(message: "nom est requise.")]
    #[Assert\Regex(
    pattern: "/^[a-zA-ZÀ-ÿ\s\-]+$/",
    message: "Le prenom ne doit contenir que des lettres."
)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "L'email est requis.")]
#[Assert\Email(message: "L'email '{{ value }}' n'est pas valide.")]
#[Assert\Regex(
    pattern: '/@gmail\.com$/',
    message: "L'email doit être une adresse Gmail (ex: exemple@gmail.com)."
)]
    private ?string $email = null;

#[ORM\Column(length: 255)]
#[Assert\NotBlank(message: "Le mot de passe est requis.")]
#[Assert\Regex(
    pattern: '/[!@#$%^&*(),.?":{}|<>]/',
    message: "Le mot de passe doit contenir au moins un caractère spécial."
)]    private ?string $mdp = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->mdp;
    }
    public function setPassword(string $password): self
{
    $this->mdp = $password;
    return $this;
}

    public function getSalt()
    {
        // not needed when using bcrypt or argon2i
    }

    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getMdp(): ?string
    {
        return $this->mdp;
    }

    public function setMdp(string $mdp): static
    {
        $this->mdp = $mdp;

        return $this;
    }
}
