<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\Sprint;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SprintType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $sprint = $options['data'];
        $statuses = [
            'Pendiente' => 'Pendiente',
            'En progreso' => 'En progreso',
            'En revisión' => 'En revisión',
            'Completado' => 'Completado',
        ];
        $currentStatus = $sprint instanceof Sprint ? $sprint->getStatus() : null;

        if ($currentStatus !== null && !in_array($currentStatus, $statuses, true)) {
            $statuses['Actual: '.$currentStatus] = $currentStatus;
        }

        $builder
            ->add('name', null, [
                'label' => 'Nombre del sprint',
            ])
            ->add('goal', null, [
                'label' => 'Objetivo',
            ])
            ->add('start_date', null, [
                'label' => 'Fecha de inicio',
            ])
            ->add('end_date', null, [
                'label' => 'Fecha de finalización',
            ])
            ->add('status', ChoiceType::class, [
                'choices' => $statuses,
                'label' => 'Estado',
            ])
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'name',
                'label' => 'Proyecto',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sprint::class,
        ]);
    }
}
