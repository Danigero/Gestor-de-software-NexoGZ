<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\Requirement;
use App\Entity\Sprint;
use App\Entity\Task;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $task = $options['data'];
        $priorities = [
            'Alta' => 'Alta',
            'Media' => 'Media',
            'Baja' => 'Baja',
        ];
        $statuses = [
            'Pendiente' => 'Pendiente',
            'En proceso' => 'En proceso',
            'En desarrollo' => 'En desarrollo',
            'En revisión' => 'En revisión',
            'Completada' => 'Completada',
        ];
        $currentPriority = $task instanceof Task ? $task->getPriority() : null;
        $currentStatus = $task instanceof Task ? $task->getStatus() : null;

        if ($currentPriority !== null && !in_array($currentPriority, $priorities, true)) {
            $priorities['Actual: '.$currentPriority] = $currentPriority;
        }

        if ($currentStatus !== null && !in_array($currentStatus, $statuses, true)) {
            $statuses['Actual: '.$currentStatus] = $currentStatus;
        }

        $builder
            ->add('title', null, [
                'label' => 'Título',
            ])
            ->add('description', null, [
                'label' => 'Descripción',
            ])
            ->add('category', null, [
                'label' => 'Categoría',
            ])
            ->add('priority', ChoiceType::class, [
                'choices' => $priorities,
                'label' => 'Prioridad',
            ])
            ->add('status', ChoiceType::class, [
                'choices' => $statuses,
                'label' => 'Estado',
            ])
            ->add('due_date', null, [
                'label' => 'Fecha de entrega',
            ])
            ->add('created_at', null, [
                'label' => 'Fecha de creación',
            ])
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'name',
                'label' => 'Proyecto',
                'placeholder' => 'Sin proyecto',
                'required' => false,
            ])
            ->add('sprint', EntityType::class, [
                'class' => Sprint::class,
                'choice_label' => static fn (Sprint $sprint): string => sprintf(
                    '%s · %s',
                    $sprint->getName(),
                    $sprint->getProject()?->getName() ?? 'Sin proyecto',
                ),
                'label' => 'Sprint',
                'placeholder' => 'Sin sprint',
                'required' => false,
            ])
            ->add('requirement', EntityType::class, [
                'class' => Requirement::class,
                'choice_label' => static fn (Requirement $requirement): string => sprintf(
                    '%s · %s',
                    $requirement->getTitle(),
                    $requirement->getProject()?->getName() ?? 'Sin proyecto',
                ),
                'label' => 'Requerimiento',
                'placeholder' => 'Sin requerimiento',
                'required' => false,
            ])
            ->add('assigned_user', EntityType::class, [
                'class' => User::class,
                'choice_label' => static fn (User $user): string => trim((string) $user->getFullName()) ?: (string) $user->getEmail(),
                'label' => 'Usuario asignado',
                'placeholder' => 'Sin asignar',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Task::class,
        ]);
    }
}
