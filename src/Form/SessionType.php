<?php

namespace App\Form;

use App\Entity\Session;
use App\Repository\SessionRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SessionType extends AbstractType
{
    public function __construct(private SessionRepository $sessionRepository)
    {
    }
    public function getProposedCode(): string {
        $taille=6;
        $cars="azertyiopqsdfghjklmwxcvbn0123456789";
        $long= strlen($cars);
        
        do {
            $proposedCode = '';
            for($i = 0; $i < $taille ;$i++){
                $proposedCode = $proposedCode.substr($cars,rand(0,$long-1),1);
            }
        } while ($this->sessionRepository->count(['Code' => $proposedCode]) != 0);

        return $proposedCode;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Code', null, [
                'data' => $this->getProposedCode(),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Session::class,
        ]);
    }
}
