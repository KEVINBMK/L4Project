<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Web\Form;

use App\Module\Document\Domain\Entity\TypeDocument;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TypeDocumentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class)
            ->add('libelle', TextType::class)
            ->add('description', TextareaType::class, ['required' => false])
            ->add('validationRequise', CheckboxType::class, ['required' => false, 'label' => 'Nécessite une validation'])
            ->add('actif', CheckboxType::class, ['required' => false, 'label' => 'Actif'])
            ->add('ordreAffichage', IntegerType::class, ['label' => 'Ordre d’affichage']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => TypeDocument::class]);
    }
}
