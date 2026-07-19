<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Web\Form;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Enum\DeviationReason;
use App\Shared\Domain\Enum\Priority;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TaskAssignmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', \Symfony\Component\Form\Extension\Core\Type\TextType::class, ['label' => 'Titre de la tâche'])
            ->add('description', \Symfony\Component\Form\Extension\Core\Type\TextareaType::class, [
                'required' => false,
                'label' => 'Instruction / description',
            ])
            ->add('responsableOfficiel', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'nomComplet',
                'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('u')->andWhere('u.actif = true')->orderBy('u.nom', 'ASC')->addOrderBy('u.prenom', 'ASC'),
                'label' => 'Responsable officiel',
            ])
            ->add('executantReel', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'nomComplet',
                'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('u')->andWhere('u.actif = true')->orderBy('u.nom', 'ASC')->addOrderBy('u.prenom', 'ASC'),
                'label' => 'Exécutant réel',
                'required' => false,
                'placeholder' => 'Même personne que le responsable officiel',
            ])
            ->add('motifEcart', EnumType::class, [
                'class' => DeviationReason::class,
                'choice_label' => static fn (DeviationReason $reason): string => $reason->label(),
                'label' => 'Motif de l’écart',
                'required' => false,
                'placeholder' => 'Aucun écart',
            ])
            ->add('priorite', EnumType::class, [
                'class' => Priority::class,
                'choice_label' => static fn (Priority $priority): string => $priority->label(),
                'label' => 'Priorité',
            ])
            ->add('echeance', DateTimeType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
                'label' => 'Échéance',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Tache::class]);
    }
}
