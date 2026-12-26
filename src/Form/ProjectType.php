<?php

namespace App\Form;

use App\Entity\Project;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $methodologies = [
            'Scrum' => 'Scrum',
            'Kanban' => 'Kanban',
            'Cascada' => 'Waterfall',
        ];
        $project = $options['data'];
        $currentMethodology = $project instanceof Project ? $project->getMethodology() : null;

        if ($currentMethodology !== null && !in_array($currentMethodology, $methodologies, true)) {
            $methodologyLabel = $currentMethodology === 'Waterfall' ? 'Cascada' : $currentMethodology;
            $methodologies['Actual: '.$methodologyLabel] = $currentMethodology;
        }

        $statuses = [
            'En planificación' => 'En Planificación',
            'En progreso' => 'En Progreso',
            'En revisión' => 'En Revisión',
            'Completado' => 'Completado',
        ];
        $projectStatus = $project instanceof Project ? $project->getStatus() : null;

        if ($projectStatus !== null && !in_array($projectStatus, $statuses, true)) {
            $statuses['Actual: '.$projectStatus] = $projectStatus;
        }

        $builder
            ->add('name', null, [
                'label' => 'Nombre del proyecto',
            ])
            ->add('client', null, [
                'label' => 'Cliente',
            ])
            ->add('description', null, [
                'label' => 'Descripción',
            ])
            ->add('total_budget', null, [
                'label' => 'Presupuesto total',
            ])
            ->add('currency', null, [
                'label' => 'Moneda',
            ])
            ->add('methodology', ChoiceType::class, [
                'choices' => $methodologies,
                'label' => 'Metodología',
                'placeholder' => 'Selecciona una metodología',
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'choices' => $statuses,
                'label' => 'Estado',
                'placeholder' => 'Selecciona un estado',
            ])
            ->add('start_date', null, [
                'label' => 'Fecha de inicio',
            ])
            ->add('end_date', null, [
                'label' => 'Fecha de cierre',
            ])
            ->add('created_at', null, [
                'label' => 'Fecha de registro',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Project::class,
        ]);
    }
}
