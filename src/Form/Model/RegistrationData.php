<?php

namespace App\Form\Model;

use App\Entity\Pays;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class RegistrationData
{
    public ?string $typeUtilisateur = null; // 'famille' ou 'etudiant'
    public ?string $typeEtudiant = null;    // 'local' ou 'international'

    public ?string $login = null;
    public ?string $email = null;
    public ?string $plainPassword = null;

    // Champs Famille
    public ?string $nomFamille = null;

    // Champs Étudiant
    public ?string $nomEtud = null;
    public ?string $pnomEtud = null;
    public ?string $sexe = null;
    public ?\DateTime $dateNais = null;
    public ?string $formation = null;

    // transformer en propriété publique pour EntityType
    public ?int $paysId = null;
    public ?Pays $pays = null;

    public function getPays(): ?Pays
    {
        return $this->pays;
    }

    public function setPays(?Pays $pays): void
    {
        $this->pays = $pays;
    }

    #[Assert\Callback]
    public function validate(ExecutionContextInterface $context): void
    {
        // ================= FAMILLE =================
        if ('famille' === $this->typeUtilisateur) {
            if (empty($this->nomFamille)) {
                $context->buildViolation('Le nom de la famille est obligatoire.')
                    ->atPath('nomFamille')
                    ->addViolation();
            }
        }

        // ================= ÉTUDIANT =================
        if ('etudiant' === $this->typeUtilisateur) {
            $requiredFields = [
                'nomEtud' => 'Le nom est obligatoire.',
                'pnomEtud' => 'Le prénom est obligatoire.',
                'sexe' => 'Le sexe est obligatoire.',
                'dateNais' => 'La date de naissance est obligatoire.',
                'formation' => 'La formation est obligatoire.',
            ];

            foreach ($requiredFields as $field => $message) {
                if (empty($this->$field)) {
                    $context->buildViolation($message)
                        ->atPath($field)
                        ->addViolation();
                }
            }

            // ================= INTERNATIONAL =================
            if ('international' === $this->typeEtudiant && null === $this->pays) {
                $context->buildViolation('Le pays est obligatoire pour un étudiant international.')
                    ->atPath('pays')
                    ->addViolation();
            }

            // Sécurité supplémentaire
            if (!$this->typeEtudiant) {
                $context->buildViolation('Veuillez choisir un type d’étudiant.')
                    ->atPath('typeEtudiant')
                    ->addViolation();
            }
        }

        // ================= TYPE UTILISATEUR =================
        if (!$this->typeUtilisateur) {
            $context->buildViolation('Veuillez choisir un type d’utilisateur.')
                ->atPath('typeUtilisateur')
                ->addViolation();
        }
    }
}
