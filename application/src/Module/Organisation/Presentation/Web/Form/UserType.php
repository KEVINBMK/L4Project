<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Web\Form;

use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\Role;
use App\Module\Organisation\Domain\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('postnom', TextType::class, ['label' => 'Postnom', 'required' => false])
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('matricule', TextType::class, ['label' => 'Matricule', 'required' => false])
            ->add('email', EmailType::class, ['label' => 'Adresse électronique'])
            ->add('fonction', TextType::class, ['label' => 'Fonction', 'required' => false])
            ->add('bureau', EntityType::class, [
                'class' => Bureau::class,
                'choice_label' => 'nom',
                'required' => false,
                'label' => 'Bureau',
            ])
            ->add('roleEntities', EntityType::class, [
                'class' => Role::class,
                'choice_label' => 'libelle',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Rôles fonctionnels',
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'required' => !$options['editing'],
                'label' => $options['editing'] ? 'Réinitialiser le mot de passe (facultatif)' : 'Mot de passe',
                'constraints' => $options['editing'] ? [] : [new Assert\NotBlank(message: 'Le mot de passe est obligatoire.')],
            ])
            ->add('actif', CheckboxType::class, ['label' => 'Compte actif', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class, 'editing' => false]);
        $resolver->setAllowedTypes('editing', 'bool');
    }
}
