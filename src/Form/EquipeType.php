<?php

namespace App\Form;

use App\Entity\Equipe;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EquipeType extends AbstractType
{
    public function __construct(private readonly UtilisateurRepository $utilisateurRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'équipe',
            ])
            ->add('membres', EntityType::class, [
                'class' => Utilisateur::class,
                // Seuls les sportifs peuvent être membres d'une équipe
                'choices' => $this->utilisateurRepository->findSportifs(),
                'choice_label' => fn (Utilisateur $sportif) => $sportif->getPrenom().' '.$sportif->getNom(),
                'multiple' => true,
                'expanded' => true, // cases à cocher
                'required' => false,
                'label' => 'Membres de l\'équipe',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Equipe::class,
        ]);
    }
}