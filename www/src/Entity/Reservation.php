<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $beginReservation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $endReservation = null;

    #[ORM\Column]
    private ?int $nbrAdult = null;

    #[ORM\Column]
    private ?int $nbrChildren = null;

    #[ORM\Column]
    private ?\DateTime $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $updatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbrAdultPool = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbrChildrenPool = null;

    #[ORM\Column]
    private ?bool $isPayed = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    private ?User $userId = null;

    /**
     * @var Collection<int, Place>
     */
    #[ORM\ManyToMany(targetEntity: Place::class, inversedBy: 'reservations')]
    private Collection $place;

    public function __construct()
    {
        $this->place = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBeginReservation(): ?\DateTime
    {
        return $this->beginReservation;
    }

    public function setBeginReservation(\DateTime $beginReservation): static
    {
        $this->beginReservation = $beginReservation;

        return $this;
    }

    public function getEndReservation(): ?\DateTime
    {
        return $this->endReservation;
    }

    public function setEndReservation(\DateTime $endReservation): static
    {
        $this->endReservation = $endReservation;

        return $this;
    }

    public function getNbrAdult(): ?int
    {
        return $this->nbrAdult;
    }

    public function setNbrAdult(int $nbrAdult): static
    {
        $this->nbrAdult = $nbrAdult;

        return $this;
    }

    public function getNbrChildren(): ?int
    {
        return $this->nbrChildren;
    }

    public function setNbrChildren(int $nbrChildren): static
    {
        $this->nbrChildren = $nbrChildren;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTime $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getNbrAdultPool(): ?int
    {
        return $this->nbrAdultPool;
    }

    public function setNbrAdultPool(?int $nbrAdultPool): static
    {
        $this->nbrAdultPool = $nbrAdultPool;

        return $this;
    }

    public function getNbrChildrenPool(): ?int
    {
        return $this->nbrChildrenPool;
    }

    public function setNbrChildrenPool(?int $nbrChildrenPool): static
    {
        $this->nbrChildrenPool = $nbrChildrenPool;

        return $this;
    }

    public function isPayed(): ?bool
    {
        return $this->isPayed;
    }

    public function setIsPayed(bool $isPayed): static
    {
        $this->isPayed = $isPayed;

        return $this;
    }

    public function getUserId(): ?User
    {
        return $this->userId;
    }

    public function setUserId(?User $userId): static
    {
        $this->userId = $userId;

        return $this;
    }

    /**
     * @return Collection<int, Place>
     */
    public function getPlace(): Collection
    {
        return $this->place;
    }

    public function addPlace(Place $place): static
    {
        if (!$this->place->contains($place)) {
            $this->place->add($place);
        }

        return $this;
    }

    public function removePlace(Place $place): static
    {
        $this->place->removeElement($place);

        return $this;
    }
}
