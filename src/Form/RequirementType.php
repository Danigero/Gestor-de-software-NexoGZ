<?php

namespace App\Form;

use App\Entity\Requirement;
use App\Entity\Project;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RequirementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Título',
                'attr' => ['placeholder' => 'Escribe el título del requerimiento'],
            ])
            ->add('description', null, [
                'label' => 'Descripción',
                'attr' => ['placeholder' => 'Describe el requerimiento y su alcance', 'rows' => 5],
            ])
            ->add('type', null, [
                'label' => 'Tipo',
                'attr' => ['placeholder' => 'Ej. Funcional'],
            ])
            ->add('priority', null, [
                'label' => 'Prioridad',
                'attr' => ['placeholder' => 'Ej. Alta'],
            ])
            ->add('created_at', null, [
                'label' => 'Fecha de creación',
            ])
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'name',
                'placeholder' => 'Selecciona un proyecto',
                'label' => 'Proyecto relacionado',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Requirement::class,
        ]);
    }
}
