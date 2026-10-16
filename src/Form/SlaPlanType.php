<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\SlaPlan;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SlaPlanType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre del plan',
                'attr' => ['placeholder' => 'Ej. Soporte estándar'],
            ])
            ->add('service_level_agreement', TextareaType::class, [
                'label' => 'Acuerdo de nivel de servicio',
                'attr' => ['placeholder' => 'Describe los tiempos de respuesta y niveles de atención', 'rows' => 5],
            ])
            ->add('maintenance_matrix', TextareaType::class, [
                'label' => 'Matriz de mantenimiento',
                'required' => false,
                'attr' => ['placeholder' => 'Describe ventanas, actividades o frecuencia de mantenimiento', 'rows' => 5],
            ])
            ->add('created_at', DateTimeType::class, [
                'label' => 'Fecha de registro',
                'widget' => 'single_text',
            ])
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'name',
                'placeholder' => 'Selecciona un proyecto',
                'required' => false,
                'label' => 'Proyecto relacionado',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SlaPlan::class,
        ]);
    }
}
