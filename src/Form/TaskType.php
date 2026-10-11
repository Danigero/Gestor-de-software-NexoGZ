<?php

namespace App\Form;

use App\Entity\Project;
use App\Entity\Requirement;
use App\Entity\Sprint;
use App\Entity\Task;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('description')
            ->add('category')
            ->add('priority')
            ->add('status')
            ->add('due_date')
            ->add('created_at')
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'id',
            ])
            ->add('sprint', EntityType::class, [
                'class' => Sprint::class,
                'choice_label' => 'id',
            ])
            ->add('requirement', EntityType::class, [
                'class' => Requirement::class,
                'choice_label' => 'id',
            ])
            ->add('assigned_user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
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
