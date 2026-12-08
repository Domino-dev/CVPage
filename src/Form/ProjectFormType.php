<?php

namespace App\Form;

use App\Entity\Project;
use App\Enum\ProjectType;
use Ehyiah\QuillJsBundle\DTO\Fields\BlockField\HeaderGroupField;
use Ehyiah\QuillJsBundle\DTO\Fields\BlockField\ListField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\BoldField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\ItalicField;
use Ehyiah\QuillJsBundle\DTO\Fields\InlineField\LinkField;
use Ehyiah\QuillJsBundle\DTO\QuillGroup;
use Ehyiah\QuillJsBundle\Form\QuillType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProjectFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $imageConstraints = static fn (bool $required) => array_filter([
            $required ? new NotBlank(message: 'Nahrajte prosím obrázek.') : null,
            new Image(maxSize: '10M', mimeTypesMessage: 'Soubor musí být obrázek (JPG, PNG, WebP…).'),
        ]);

        $builder
            ->add('name', TextType::class, [
                'label' => 'Název',
                'constraints' => [new NotBlank()],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Typ projektu',
                'choices' => ProjectType::cases(),
                'choice_label' => fn(ProjectType $type) => $type->label(),
                'choice_value' => fn(?ProjectType $type) => $type?->value,
                'placeholder' => 'Vyber typ projektu',
                'constraints' => [new NotBlank()],
            ])
            ->add('date', DateType::class, [
                'label' => 'Datum',
                'widget' => 'single_text',
            ])
            ->add('shortDescription', TextareaType::class, [
                'label' => 'Krátký popis',
                'help' => 'Zobrazí se na kartě projektu a jako úvod detailu.',
                'constraints' => [new NotBlank()],
                'attr' => ['rows' => 3, 'maxlength' => 255],
            ])
            ->add('longDescription', QuillType::class,[
                'label' => 'Popis projektu',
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
            ->add('skills', TextType::class, [
                'label' => 'Technologie',
                'help' => 'Oddělte středníkem, např. PHP;Symfony;MySQL',
                'constraints' => [new NotBlank()],
            ])
            ->add('sImage',FileType::class, [
                'label' => 'Náhledový obrázek (karta)',
                'required' => $options['images_required'],
                'data_class' => null,
                'mapped' => false,
                'constraints' => $imageConstraints($options['images_required']),
                'attr' => ['accept' => 'image/*'],
            ])
            ->add('mImage',FileType::class, [
                'label' => 'Hlavní obrázek (detail)',
                'required' => $options['images_required'],
                'data_class' => null,
                'mapped' => false,
                'constraints' => $imageConstraints($options['images_required']),
                'attr' => ['accept' => 'image/*'],
            ])
            ->add('save',SubmitType::class,['label' => 'Uložit']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Project::class,
            'images_required' => false,
        ]);
        $resolver->setAllowedTypes('images_required', 'bool');
    }
}
