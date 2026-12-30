<?php

namespace App\Form;

use App\Entity\Page;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class PageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('slug', TextType::class, [
                'label' => 'Slug',
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer un slug'),
                    new Regex(
                        pattern: '/^[a-z0-9][a-z0-9\-\/]*$/',
                        message: 'Le slug ne doit contenir que des lettres minuscules, des chiffres, des tirets et des slashs'
                    ),
                    new Length(max: 255, maxMessage: 'Slug cannot exceed {{ limit }} characters'),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'page-exemple',
                    'pattern' => '[a-z0-9\-/]+',
                ],
                'help' => 'Utilisez uniquement des lettres minuscules, des chiffres, des tirets et des slashs',
            ])
            ->add('metaTitle', TextType::class, [
                'label' => 'Titre méta',
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer un titre méta'),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Titre méta de la page pour le référencement',
                ],
                'help' => 'Enter your meta title',
            ])
            ->add('metaDescription', TextareaType::class, [
                'label' => 'Description méta',
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer une description méta'),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Description méta de la page pour le référencement',
                    'rows' => 3,
                ],
                'help' => 'Enter your meta description',
            ])
            ->add('metaKeywords', TextType::class, [
                'label' => 'Mots-clés méta',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'mots-clés, séparés, par, des, virgules',
                ],
                'help' => 'Liste de mots-clés séparés par des virgules pour le référencement',
            ])
            ->add('googleAdsId', TextType::class, [
                'label' => 'ID Google Ads',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'AW-XXXXXXXXXX',
                ],
                'help' => 'ID de suivi des conversions Google Ads',
            ])
            ->add('googleAnalyticsId', TextType::class, [
                'label' => 'ID Google Analytics',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'G-XXXXXXXXXX',
                ],
                'help' => 'ID de mesure Google Analytics 4',
            ])
            ->add('googleTagManagerId', TextType::class, [
                'label' => 'ID Google Tag Manager',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'GTM-XXXXXXX',
                ],
                'help' => 'ID du conteneur Google Tag Manager',
            ])
            ->add('h1', TextType::class, [
                'label' => 'En-tête H1',
                'constraints' => [
                    new NotBlank(message: 'Veuillez entrer un titre H1'),
                    new Length(max: 255, maxMessage: 'H1 heading cannot exceed {{ limit }} characters'),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Titre principal de la page',
                ],
            ])
            ->add('isPublished', CheckboxType::class, [
                'label' => 'Publié',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'help' => 'Les pages publiées seront visibles aux visiteurs',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Page::class,
        ]);
    }
}
