<?php

namespace App\Form;

use App\Entity\Etudiant;
use App\Entity\Hobby;
use App\Repository\HobbyRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HobbiesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('hobbies', EntityType::class, [
            'class' => Hobby::class,
            'choice_label' => 'nomHobby',
            'multiple' => true,
            'expanded' => true,
            'required' => false,
            'by_reference' => false,
            'label' => 'Mes Hobbies',
            'query_builder' => function (HobbyRepository $repo) {
                return $repo->createQueryBuilder('h')
                    ->orderBy('h.nomHobby', 'ASC');
            },
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etudiant::class,
        ]);
    }
}
