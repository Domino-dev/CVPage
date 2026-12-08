<?php

namespace App\Form;

use App\Entity\Experience;
use Ehyiah\QuillJsBundle\DTO\Fields\BlockField\HeaderGroupField;
use Ehyiah\QuillJsBundle\DTO\Fields\BlockField\ListField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\BoldField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\ItalicField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\LinkField;
use Ehyiah\QuillJsBundle\DTO\QuillGroup;
use Ehyiah\QuillJsBundle\Form\QuillType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class ExperienceFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('company', TextType::class, [
                'label' => 'Firma / škola',
                'constraints' => [new NotBlank()],
            ])
            ->add('position', TextType::class, [
                'label' => 'Pozice / obor',
                'constraints' => [new NotBlank()],
            ])
            ->add('dateFrom', DateType::class, [
                'label' => 'Od',
                'widget' => 'single_text',
                'constraints' => [new NotBlank()],
            ])
            ->add('dateTo', DateType::class, [
                'label' => 'Do',
                'widget' => 'single_text',
                'required' => false,
                'help' => 'Nechte prázdné, pokud zde stále pracujete.',
            ])
            ->add('shortDescription', TextareaType::class, [
                'label' => 'Krátký popis',
                'constraints' => [new NotBlank()],
                'attr' => ['rows' => 3, 'maxlength' => 255],
            ])
            ->add('longDescription', QuillType::class,[
                'label' => 'Detailní popis',
                'required' => false,
                'help' => 'Nepovinné – když je vyplněné, položka na webu prokliká na detail.',
                'quill_options' => [
                    QuillGroup::build(
                        new HeaderGroupField(),
                        new BoldField(),
                        new ItalicField(),
                        new LinkField(),
                        new ListField('bullet')
                    ),
                ],
            ])
            ->add('save',SubmitType::class,['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Experience::class,
        ]);
    }
}
