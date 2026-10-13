<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Nombre completo',
                'constraints' => [new NotBlank(message: 'Ingresa tu nombre.')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
                'constraints' => [
                    new NotBlank(message: 'Ingresa tu correo electrónico.'),
                    new Email(message: 'Ingresa un correo electrónico válido.'),
                ],
            ])
            ->add('profileImage', FileType::class, [
                'label' => 'Foto de perfil (JPG)',
                'mapped' => false,
                'required' => false,
                'help' => 'Solo archivos JPG de hasta 5 MB.',
                'attr' => ['accept' => '.jpg,image/jpeg'],
                'constraints' => [
                    new Image(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg'],
                        extensions: ['jpg'],
                        mimeTypesMessage: 'La imagen debe ser un archivo JPG válido.',
                        extensionsMessage: 'La imagen debe tener extensión .jpg.',
                    ),
                ],
            ])
            ->add('currentPassword', PasswordType::class, [
                'label' => 'Contraseña actual',
                'mapped' => false,
                'required' => false,
                'attr' => ['autocomplete' => 'current-password'],
                'help' => 'Necesaria para cambiar el correo o la contraseña.',
            ])
            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'invalid_message' => 'Las contraseñas nuevas no coinciden.',
                'first_options' => [
                    'label' => 'Nueva contraseña',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'second_options' => [
                    'label' => 'Confirmar contraseña nueva',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
