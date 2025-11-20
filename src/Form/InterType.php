<?php

namespace App\Form;

use App\Entity\Devices;
use App\Entity\Inter;
use App\Entity\Vlan;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('ip_address')
            ->add('status')
            ->add('speed')
            ->add('device', EntityType::class, [
                'class' => Devices::class,
                'choice_label' => 'id',
            ])
            ->add('vlan', EntityType::class, [
                'class' => Vlan::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Inter::class,
        ]);
    }
}
