<?php

namespace App\Form;

use App\Entity\Pays;
use App\Form\Model\RegistrationData;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('typeUtilisateur', ChoiceType::class, [
                'choices' => [
                    'Famille' => 'famille',
                    'Étudiant' => 'etudiant',
                ],
                'expanded' => true,
            ])
            ->add('typeEtudiant', ChoiceType::class, [
                'choices' => [
                    'Local' => 'local',
                    'International' => 'international',
                ],
                'expanded' => true,
                'multiple' => false,
                'required' => false,

                'placeholder' => false,
                'empty_data' => null,
            ])
            ->add('login', TextType::class, [
                'label' => 'Login',
                'constraints' => [
                    new NotBlank(message: 'Le login ne peut pas être vide.'),
                    new Regex(pattern: '/^\S+$/', message: 'Le login doit être un seul mot, sans espaces.'),
                ],
            ])
            ->add('email', EmailType::class)
            ->add('plainPassword', PasswordType::class)
            ->add('nomFamille', TextType::class, ['required' => false])
            ->add('nomEtud', TextType::class, ['required' => false])
            ->add('pnomEtud', TextType::class, ['required' => false])
            ->add('sexe', ChoiceType::class, [
                'choices' => ['Homme' => 'H', 'Femme' => 'F'],
                'required' => false,
            ])
            ->add('dateNais', DateType::class, [
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('formation', TextType::class, ['required' => false])
            ->add('pays', EntityType::class, [
                'class' => Pays::class,
                'choice_label' => 'nomPays',
                'placeholder' => 'Sélectionner un pays',
                'required' => false,
            ])
            ->add('acceptCgu', CheckboxType::class, [
                'mapped' => false,
                'label' => false,
                'constraints' => [
                    new IsTrue(message: 'Vous devez accepter les CGU pour continuer.'),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RegistrationData::class,
        ]);
    }
}
