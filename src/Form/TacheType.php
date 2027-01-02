<?php

namespace App\Form;

use App\Entity\Projet;
use App\Entity\Tache;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class TacheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')

            ->add('description')

            ->add('priorite', ChoiceType::class, [
            'choices' => ['Moyenne' => 'moyenne', 'Basse' => 'basse', 'Haute' => 'haute'],
            ])

            ->add('statut', ChoiceType::class, [
            'choices' => ['À faire' => 'à faire', 'En cours' => 'en cours', 'Terminée' => 'terminée'],
            ])

            ->add('dateLimite', null, [
                'widget' => 'single_text'
            ])
            ->add('projet', EntityType::class, [
                'class' => Projet::class,
                'choice_label' => 'nom',
            ])
            ->add('utilisateur', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'nomComplet',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tache::class,
        ]);
    }
}
