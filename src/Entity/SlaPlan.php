<?php

namespace App\Entity;

use App\Repository\SlaPlanRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SlaPlanRepository::class)]
class SlaPlan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $service_level_agreement = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $maintenance_matrix = null;

    #[ORM\Column]
    private ?\DateTime $created_at = null;

    #[ORM\ManyToOne(inversedBy: 'slaPlans')]
    private ?Project $project = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getServiceLevelAgreement(): ?string
    {
        return $this->service_level_agreement;
    }

    public function setServiceLevelAgreement(string $service_level_agreement): static
    {
        $this->service_level_agreement = $service_level_agreement;

        return $this;
    }

    public function getMaintenanceMatrix(): ?string
    {
        return $this->maintenance_matrix;
    }

    public function setMaintenanceMatrix(?string $maintenance_matrix): static
    {
        $this->maintenance_matrix = $maintenance_matrix;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTime $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): static
    {
        $this->project = $project;

        return $this;
    }
}
