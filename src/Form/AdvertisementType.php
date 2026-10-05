<?php

namespace App\Form;

use App\Entity\Advertisement;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<Advertisement>
 */
class AdvertisementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'attr' => [
                    'minlength' => 10,
                    'maxlength' => 100,
                    'placeholder' => 'Titre de l\'annonce',
                ],
            ])
            ->add('description', null, [
                'attr' => [
                    'minlength' => 20,
                    'maxlength' => 1000,
                    'rows' => 5,
                    'placeholder' => 'Description détaillée...',
                ],
            ])
            ->add('price', null, [
                'attr' => [
                    'min' => 0,
                    'step' => 'any',
                    'placeholder' => '0.00',
                ],
            ])
            ->add('location', null, [
                'attr' => [
                    'minlength' => 2,
                    'maxlength' => 100,
                    'placeholder' => 'Ville ou région',
                ],
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez une catégorie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Advertisement::class,
        ]);
    }
}
