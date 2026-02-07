<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: 'email', message: 'This email address is already registered.')]
#[UniqueEntity(fields: 'username', message: 'This username is already registered.')]
#[UniqueEntity(fields: 'phone', message: 'This phone number is already registered.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message:"Email address form input shouldn't be left empty")]
    #[Assert\Email(message:"Enter a valid email")]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    /**
     * The hashed password stored in the DB
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * Plain password used only for form input / validation
     * Not persisted!
     */
    #[Assert\NotBlank(message:"Password form input shouldn't be left empty", groups: ['registration'])]
    #[Assert\Regex(
        pattern:"/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[#&%._$*-]).{6,30}$/",
        message:"Password must be 6–30 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character (# & % . _ $ * -).",
        groups: ['registration']
    )]
    private ?string $plainPassword = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:"Fullname form input shouldn't be left empty")]
    #[Assert\Regex(
        pattern:"/^[\w\' ]+$/",
        message:"Fullname can only have alphabet, whitespace and symbols like(underscore and ')"
    )]
    private ?string $fullname = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:"Username form input shouldn't be left empty")]
    #[Assert\Regex(
        pattern:"/^[\w\'\-]+$/",
        message:"Username can only have alphabet and symbols like(- ' and underscore)"
    )]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:"Phone number form input shouldn't be left empty")]
    #[Assert\Regex(
        pattern: "/^\+?\d{7,15}$/",
        message: "Phone number must contain only digits, optionally starting with '+', and be 7 to 15 digits long."
    )]
    private ?string $phone = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message:"Country form input shouldn't be left empty")]
    private ?string $country = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ip_address = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reset_password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reset_password_link = null;

    // ===== Getters and Setters =====

    public function getId(): ?int
    {
        return $this->id;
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

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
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
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): static
    {
        $this->plainPassword = $plainPassword;
        return $this;
    }

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    public function getFullname(): ?string
    {
        return $this->fullname;
    }

    public function setFullname(string $fullname): static
    {
        $this->fullname = $fullname;
        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;
        return $this;
    }

    public function getIpAddress(): ?string
    {
        return $this->ip_address;
    }

    public function setIpAddress(?string $ip_address): static
    {
        $this->ip_address = $ip_address;
        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getResetPassword(): ?string
    {
        return $this->reset_password;
    }

    public function setResetPassword(?string $reset_password): static
    {
        $this->reset_password = $reset_password;
        return $this;
    }

    public function getResetPasswordLink(): ?string
    {
        return $this->reset_password_link;
    }

    public function setResetPasswordLink(?string $reset_password_link): static
    {
        $this->reset_password_link = $reset_password_link;
        return $this;
    }
}
