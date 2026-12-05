<?php

namespace App\Form;

use App\Entity\Image;
use App\Entity\Question;
use App\Entity\SlideShow;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ImageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('path')
            ->add('Question', EntityType::class, [
                'class' => Question::class,
                'choice_label' => 'Text',
                'multiple' => true,
                'required' => false,
            ])
            ->add('slideShows', EntityType::class, [
                'class' => SlideShow::class,
                'choice_label' => 'title',
                'multiple' => true,
                'required' => false,
            ])
            
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Image::class,
        ]);
    }
}
