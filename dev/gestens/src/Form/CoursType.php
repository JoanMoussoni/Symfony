<?php

namespace App\Form;

use App\Entity\Cours;
use App\Entity\Formations;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CoursType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Semestre')
            ->add('Nom')
            ->add('Description')
            ->add('CM')
            ->add('TD')
            ->add('TP')
            ->add('Etcs')
            ->add('formation', EntityType::class, [
                'class' => Formations::class,
                'choice_label' => function(Formations $formation) {
                    return $formation->getIntitule() . ' (' . $formation->getParcours() . ')';
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cours::class,
        ]);
    }
}
