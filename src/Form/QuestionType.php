<?php

namespace App\Form;

use App\Entity\Question;
use App\Entity\Theme;
use App\Entity\Image;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class QuestionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('theme', EntityType::class, [
                'class' => Theme::class,
                'choice_label' => 'title',
            ])
            ->add('text')
            ->add('explication')
            ->add('answers', CollectionType::class, [
                'entry_type' => AnswerType::class,
                'entry_options' => ['label' => false,'show_Question' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
            ->add('images', EntityType::class, [
                'class' => Image::class,
                'choice_label' => 'path',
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
            ->add('answers', CollectionType::class, [
                'entry_type' => AnswerType::class,
                'entry_options' => ['label' => false,'show_Question' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ]);
            
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Question::class,
        ]);
    }
}
