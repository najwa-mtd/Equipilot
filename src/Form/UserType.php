<?php

namespace App\Form;

use App\Entity\Equipe;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom')

            ->add('nom')

            ->add('email')

            ->add('roles', ChoiceType::class, [
            'choices' => ['Administrateur' => 'ROLE_ADMIN'],
            'multiple' => true,
            'expanded' => true,
             ])

            ->add('plainPassword', PasswordType::class, [
            'mapped' => false, 'required' => false, 'label' => 'Mot de passe',
            ])

            ->add('telephone')

            ->add('poste')

            ->add('equipe', EntityType::class, [
            'class' => Equipe::class, 'choice_label' => 'nom', 'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}