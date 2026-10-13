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
            'Cascada (Waterfall)' => 'Waterfall',
        ];
        $project = $options['data'];
        $currentMethodology = $project instanceof Project ? $project->getMethodology() : null;

        if ($currentMethodology !== null && !in_array($currentMethodology, $methodologies, true)) {
            $methodologies['Actual: '.$currentMethodology] = $currentMethodology;
        }

        $builder
            ->add('name')
            ->add('client')
            ->add('description')
            ->add('total_budget')
            ->add('currency')
            ->add('methodology', ChoiceType::class, [
                'choices' => $methodologies,
                'placeholder' => 'Selecciona una metodología',
                'required' => false,
            ])
            ->add('status')
            ->add('start_date')
            ->add('end_date')
            ->add('created_at')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Project::class,
        ]);
    }
}
