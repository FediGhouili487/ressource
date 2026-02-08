<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Ressource;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RessourceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de la ressource',
                'attr' => [
                    'placeholder' => 'Entrez un titre accrocheur',
                    'class' => 'form-control form-control-lg bg-light border-0'
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'rows' => 5,
                    'class' => 'form-control bg-light border-0',
                    'placeholder' => 'Présentez brièvement le contenu...'
                ]
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Format de la ressource',
                'choices'  => [
                    'Article' => 'Article',
                    'Vidéo'   => 'Video',
                    'Podcast' => 'Podcast',
                    'E-book'  => 'Ebook',
                ],
                'expanded' => false,
                'multiple' => false,
                'attr' => ['class' => 'form-select bg-light border-0']
            ])
            ->add('lien', UrlType::class, [
                'label' => 'Lien de la ressource (URL)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'https://...',
                    'class' => 'form-control bg-light border-0'
                ]
            ])
            ->add('image', TextType::class, [
                'label' => 'Nom ou URL de l\'image',
                'required' => false,
                'attr' => [
                    'placeholder' => 'image.jpg',
                    'class' => 'form-control bg-light border-0'
                ]
            ])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'Thématique / Catégorie',
                'placeholder' => 'Choisir une catégorie',
                'attr' => ['class' => 'form-select bg-light border-0']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ressource::class,
        ]);
    }
}