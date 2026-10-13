<?php

namespace App\Form;

use App\Entity\Expense;
use App\Entity\Project;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpenseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('concept', null, [
                'label' => 'Concepto del gasto',
                'attr' => ['placeholder' => 'Ej. Servicio de alojamiento'],
            ])
            ->add('category', null, [
                'label' => 'Categoría',
                'attr' => ['placeholder' => 'Ej. Infraestructura'],
            ])
            ->add('amount', NumberType::class, [
                'label' => 'Importe',
                'scale' => 2,
                'html5' => true,
                'attr' => ['min' => 0, 'step' => '0.01'],
            ])
            ->add('date', null, [
                'label' => 'Fecha del gasto',
            ])
            ->add('project', EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'name',
                'placeholder' => 'Selecciona un proyecto',
                'label' => 'Proyecto',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Expense::class,
        ]);
    }
}
