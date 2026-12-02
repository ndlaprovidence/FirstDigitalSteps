<?php

namespace App\Form;

use App\Entity\Image;
use App\Entity\Slide;
use App\Entity\SlideShow;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class SlideType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('Position')
            ->add('Image', EntityType::class, [
                'class' => Image::class,
                'choice_label' => 'id',
                'label' => 'Images (facultatif)',
                'multiple' => true,
                'required' => false,
            ])
            ->add('imageFiles', FileType::class, [
                'label' => 'Ajouter des images',
                'mapped' => false,
                'multiple' => true,
                'required' => false,
                'constraints' => [
                    new Assert\All([
                        new Assert\File(
                            maxSize: '5M',
                            mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                        ),
                    ]),
                ],
            ])
            ->add('creditAuthor', TextType::class, [
                'label' => 'Auteur des images envoyées',
                'mapped' => false,
                'required' => false,
            ])
            ->add('creditSource', TextType::class, [
                'label' => 'Source des images (facultatif)',
                'mapped' => false,
                'required' => false,
            ])
            ->add('SlideShow', EntityType::class, [
                'class' => SlideShow::class,
                'choice_label' => 'title',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Slide::class,
        ]);
    }
}
