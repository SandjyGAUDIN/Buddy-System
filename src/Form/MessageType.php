<?php

namespace App\Form;

use App\Entity\Message;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MessageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $login = $options['user_login'] ?? '';

        $builder->add('contenu', TextareaType::class, [
            'label' => false,
            'attr' => [
                'placeholder' => 'Envoyer un message à @'.$login,
                'rows' => 1,
                'class' => 'form-control',
                'id' => 'message_contenu',
                'name' => 'message[contenu]',
                'autocomplete' => 'off',
            ],
            'translation_domain' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Message::class,
            'user_login' => null,
        ]);
    }
}
