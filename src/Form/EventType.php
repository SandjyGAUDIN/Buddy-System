<?php

namespace App\Form;

use App\Entity\Evenement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    /**
     * @throws \Exception
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('descEv', TextareaType::class, [
                'label' => 'Description de l’événement',
            ])
            ->add('adrEv', TextType::class, [
                'label' => 'Adresse de l`événement',
            ])
            ->add('villeEv', TextType::class, [
                'label' => 'Ville de l`événement',
            ])
            ->add('cpEv', TextType::class, [
                'label' => 'Code postal de l’événement',
                'attr' => [
                    'maxlength' => 5,
                    'pattern' => '[0-9]{5}',
                    'placeholder' => 'Ex : 51100',
                ],
            ])
            ->add('dateEv', DateTimeType::class, [
                'label' => 'Date et heure',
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
            'data_class' => Evenement::class,
        ]);
    }
}
