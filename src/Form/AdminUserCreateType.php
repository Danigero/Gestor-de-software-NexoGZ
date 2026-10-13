<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class AdminUserCreateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('full_name', TextType::class, [
                'label' => 'Nombre completo',
                'constraints' => [
                    new NotBlank(message: 'Ingresa el nombre completo.'),
                    new Length(max: 255, maxMessage: 'El nombre no puede superar {{ limit }} caracteres.'),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
                'constraints' => [
                    new NotBlank(message: 'Ingresa el correo electrónico.'),
                    new Email(message: 'Ingresa un correo electrónico válido.'),
                    new Length(max: 180, maxMessage: 'El correo no puede superar {{ limit }} caracteres.'),
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Contraseña inicial',
                'mapped' => false,
                'trim' => false,
                'help' => 'Debe tener al menos 12 caracteres.',
                'constraints' => [
                    new NotBlank(message: 'Ingresa una contraseña inicial.'),
                    new Length(
                        min: 12,
                        minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.',
                    ),
                ],
            ])
            ->add('role', ChoiceType::class, [
                'label' => 'Rol',
                'mapped' => false,
                'choices' => [
                    'Usuario' => User::ROLE_USER,
                    'Auditor (solo lectura)' => User::ROLE_AUDITOR,
                    'Administrador' => User::ROLE_ADMIN,
                ],
                'data' => User::ROLE_USER,
            ])
            ->add('projects', EntityType::class, [
                'label' => 'Proyectos autorizados',
                'class' => Project::class,
                'choice_label' => 'name',
                'multiple' => true,
                'expanded' => true,
                'mapped' => false,
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
