<?php

namespace App\Form;

use App\Entity\Sortie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SortieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('descSortie', TextareaType::class, [
                'label' => 'Description de la sortie',
                'attr' => ['placeholder' => 'Ex : Soirée bowling au centre-ville...'],
            ])
            ->add('adrSortie', TextType::class, [
                'label' => 'Adresse du rendez-vous',
            ])
            ->add('villeSortie', TextType::class, [
                'label' => 'Ville',
            ])
            ->add('cpSortie', TextType::class, [
                'label' => 'Code postal',
                'attr' => [
                    'maxlength' => 5,
                    'pattern' => '[0-9]{5}',
                    'placeholder' => 'Ex : 51100',
                ],
            ])
            ->add('dateSortie', DateTimeType::class, [
                'label' => 'Date et heure du rendez-vous',
                'widget' => 'single_text',
                'view_timezone' => 'Europe/Paris',
                'attr' => [
                    'min' => (new \DateTime('now'))->format('Y-m-d\TH:i'),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sortie::class,
        ]);
    }
}
