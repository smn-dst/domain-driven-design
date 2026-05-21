<?php

namespace App\Domain\Entity;

use App\Domain\Exception\AucunProduitSelectionneException;
use App\Domain\Exception\ProduitIntrouvableException;
use App\Domain\Message\CommandePassee;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'commande')]
class Commande
{
    public const STATUT_EN_ATTENTE = 'EN_ATTENTE';
    public const STATUT_EXPEDIEE = 'EXPEDIEE';
    public const STATUT_ANNULEE = 'ANNULEE';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $clientEmail;

    #[ORM\Column(type: 'string', length: 50)]
    private string $statut = self::STATUT_EN_ATTENTE;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private float $total = 0;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    /** @var Collection<int, LigneCommande> */
    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: LigneCommande::class, cascade: ['persist'])]
    private Collection $lignes;

    private bool $commandePasseePending = false;

    private function __construct()
    {
        $this->lignes = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public static function pourFixture(string $email, string $statut = self::STATUT_EN_ATTENTE): self
    {
        $commande = new self();
        $commande->clientEmail = $email;
        $commande->statut = $statut;

        return $commande;
    }

    /**
     * @param array<int, Produit> $produitsById indexé par id produit
     * @param array<int|string, int|string> $items [produitId => quantite]
     */
    public static function passer(Email $email, array $produitsById, array $items): self
    {
        $commande = new self();
        $commande->clientEmail = $email->value();

        $hasItems = false;
        foreach ($items as $produitId => $quantite) {
            if ((int) $quantite > 0) {
                $hasItems = true;
                break;
            }
        }

        if (!$hasItems) {
            throw new AucunProduitSelectionneException();
        }

        $total = 0.0;

        foreach ($items as $produitId => $quantite) {
            $quantite = (int) $quantite;
            if ($quantite <= 0) {
                continue;
            }

            $produitId = (int) $produitId;
            $produit = $produitsById[$produitId] ?? null;

            if (!$produit) {
                throw new ProduitIntrouvableException($produitId);
            }

            $produit->reserverStock($quantite);

            $ligne = new LigneCommande();
            $ligne->setCommande($commande);
            $ligne->setProduit($produit);
            $ligne->setQuantite($quantite);
            $ligne->setPrixUnitaire($produit->getPrix());

            $commande->addLigne($ligne);
            $total += $produit->getPrix() * $quantite;
        }

        $commande->total = $total;
        $commande->commandePasseePending = true;

        return $commande;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getClientEmail(): string
    {
        return $this->clientEmail;
    }

    public function setClientEmail(string $email): void
    {
        $this->clientEmail = $email;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): void
    {
        $this->total = $total;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * @return Collection<int, LigneCommande>
     */
    public function getLignes(): Collection
    {
        return $this->lignes;
    }

    public function addLigne(LigneCommande $ligne): void
    {
        $this->lignes->add($ligne);
    }

    /**
     * @return object[]
     */
    public function pullDomainEvents(): array
    {
        if (!$this->commandePasseePending || $this->id === null) {
            return [];
        }

        $this->commandePasseePending = false;

        return [CommandePassee::fromCommande($this)];
    }
}
