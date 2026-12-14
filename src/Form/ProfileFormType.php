<?php

namespace App\Form;

use App\Entity\Profile;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\BoldField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\ItalicField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\LinkField;
use Ehyiah\QuillJsBundle\DTO\QuillGroup;
use Ehyiah\QuillJsBundle\Form\QuillType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, ['label' => 'Jméno', 'constraints' => [new NotBlank()]])
            ->add('lastName', TextType::class, ['label' => 'Příjmení', 'constraints' => [new NotBlank()]])
            ->add('position', TextType::class, ['label' => 'Pozice', 'constraints' => [new NotBlank()]])
            ->add('location', TextType::class, ['label' => 'Lokalita', 'constraints' => [new NotBlank()]])
            ->add('email', EmailType::class, [
                'label' => 'E-mail',
                'required' => false,
                'help' => 'Zobrazí se v patičce webu.',
                'constraints' => [new Email()],
            ])
            ->add('shortDescription', TextareaType::class, [
                'label' => 'Krátký popis',
                'constraints' => [new NotBlank()],
                'attr' => ['rows' => 3, 'maxlength' => 255],
            ])
            ->add('longDescription', QuillType::class,[
                'label' => 'O mně',
                'quill_options' => [
                    QuillGroup::build(
                        new BoldField(),
                        new ItalicField(),
                        new LinkField(),
                    ),
                ],
            ])
            ->add('openToWork', CheckboxType::class, [
                'label' => 'Hledám práci',
                'required' => false,
                'help' => 'Nad jménem na úvodní stránce se zobrazí „Otevřen novým kariérním výzvám“ a v patičce „Máte zajímavou pracovní nabídku?“.',
            ])
            ->add('save',SubmitType::class,['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Profile::class,
        ]);
    }
}
