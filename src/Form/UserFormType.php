<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\{EmailType,TextType,TelType,CountryType,PasswordType};

class UserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullname',TextType::class,[
                "required"=>true,
                "label"=>"Fullname",
                "attr"=>[
                    "placeholder"=>"Type in your fullname"
                ]
            ])
            ->add('username',TextType::class,[
                "required"=>true,
                "label"=>"Username",
                "attr"=>[
                    "placeholder"=>"Type in your username"
                ]
            ])
            ->add('email',EmailType::class,[
                "required"=>true,
                "label"=>"Email Address",
                "attr"=>[
                    "placeholder"=>"Type in your email address"
                ]
            ])
            ->add('phone',TelType::class,[
                "required"=>true,
                "label"=>"Phone Number",
                "attr"=>[
                    "placeholder"=>"Type in your phone number"
                ]
            ])
            ->add('country',CountryType::class,[
                "required"=>true,
                "label"=>"Select Your Country Location",
                "data"=>"NG",
            ])
            ->add('password',PasswordType::class,[
                "label"=>"Password",
                "required"=>true,
                "attr"=>[
                    "placeholder"=>"Type in your password"
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
