<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // À la création, le mot de passe est obligatoire ; à la modification, il est facultatif
        $contraintesMotDePasse = [
            new Length(
                min: 8,
                max: 4096,
                minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.'
            ),
        ];
        if ($options['mot_de_passe_obligatoire']) {
            array_unshift($contraintesMotDePasse, new NotBlank(message: 'Le mot de passe est obligatoire.'));
        }

        $builder
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('email', EmailType::class, ['label' => 'Adresse e-mail'])
            // Champ non lié à l'entité (mapped = false) : traité dans le contrôleur
            ->add('role', ChoiceType::class, [
                'label' => 'Rôle',
                'mapped' => false,
                'choices' => [
                    'Sportif (adhérent)' => 'ROLE_SPORTIF',
                    'Animateur (entraîneur)' => 'ROLE_ANIMATEUR',
                ],
            ])
            // Champ non lié à l'entité : le contrôleur le hache avant de l'enregistrer
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => $options['mot_de_passe_obligatoire'],
                'invalid_message' => 'Les deux mots de passe doivent être identiques.',
                'first_options' => [
                    'label' => 'Mot de passe',
                    'attr' => ['autocomplete' => 'new-password'],
                    'help' => $options['mot_de_passe_obligatoire']
                        ? '8 caractères minimum.'
                        : 'Laissez vide pour conserver le mot de passe actuel.',
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'constraints' => $contraintesMotDePasse,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'mot_de_passe_obligatoire' => true,
        ]);
        $resolver->setAllowedTypes('mot_de_passe_obligatoire', 'bool');
    }
}