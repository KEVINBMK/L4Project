<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Web\Form;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Entity\TypeDocument as TypeDocumentEntity;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Shared\Domain\Enum\ConfidentialityLevel;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class DocumentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('designation', TextType::class, ['label' => 'Objet / désignation'])
            ->add('provenance', TextType::class)
            ->add('destination', TextType::class)
            ->add('dateReception', DateType::class, ['widget' => 'single_text', 'input' => 'datetime_immutable', 'label' => 'Date de réception'])
            ->add('typeDocument', EntityType::class, [
                'class' => TypeDocumentEntity::class,
                'choice_label' => 'libelle',
                'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('t')
                    ->andWhere('t.actif = true')
                    ->orderBy('t.ordreAffichage', 'ASC')
                    ->addOrderBy('t.libelle', 'ASC'),
                'label' => 'Type de document',
            ])
            ->add('bureauCourant', EntityType::class, [
                'class' => Bureau::class,
                'choice_label' => 'nom',
                'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('b')->andWhere('b.actif = true')->orderBy('b.nom', 'ASC'),
                'label' => 'Bureau courant',
            ])
            ->add('bureauOrigine', EntityType::class, [
                'class' => Bureau::class,
                'choice_label' => 'nom',
                'required' => false,
                'placeholder' => 'Identique au bureau courant',
                'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('b')->andWhere('b.actif = true')->orderBy('b.nom', 'ASC'),
                'label' => 'Bureau d’origine',
            ])
            ->add('niveauConfidentialite', EnumType::class, [
                'class' => ConfidentialityLevel::class,
                'choice_label' => static fn (ConfidentialityLevel $level): string => $level->label(),
                'label' => 'Confidentialité',
            ])
            ->add('observation', TextareaType::class, [
                'required' => false,
                'label' => 'Observation (facultative)',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Document::class]);
    }
}
