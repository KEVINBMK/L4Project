<?php

declare(strict_types=1);

namespace App\Module\Validation\Presentation\Web\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class DecisionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('motif', TextareaType::class, [
                'required' => (bool) $options['motif_required'],
                'label' => 'Motif',
                'attr' => ['rows' => 3],
            ])
            ->add('observation', TextareaType::class, [
                'required' => false,
                'label' => 'Observation complémentaire',
                'attr' => ['rows' => 3],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'motif_required' => false,
        ]);
        $resolver->setAllowedTypes('motif_required', 'bool');
    }
}
