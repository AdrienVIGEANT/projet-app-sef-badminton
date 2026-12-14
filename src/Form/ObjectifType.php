<?php

namespace App\Form;

use App\Entity\Objectif;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ObjectifType extends AbstractType
{
    public function __construct(private readonly UtilisateurRepository $utilisateurRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sportif', EntityType::class, [
                'class' => Utilisateur::class,
                // Seuls les sportifs sont proposés dans la liste
                'choices' => $this->utilisateurRepository->findSportifs(),
                'choice_label' => fn (Utilisateur $sportif) => $sportif->getPrenom().' '.$sportif->getNom(),
                'placeholder' => 'Choisir un sportif',
                'label' => 'Sportif',
            ])
            ->add('titre', TextType::class, [
                'label' => 'Titre de l\'objectif',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('atteint', CheckboxType::class, [
                'label' => 'Objectif atteint (compétence validée)',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Objectif::class,
        ]);
    }
}