<?php

/**
 * Book type.
 */

namespace App\Form\Type;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Genre;
use App\Entity\Publisher;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

/**
 * Class BookType.
 */
class BookType extends AbstractType
{
    /**
     * Builds the form.
     *
     * This method is called for each type in the hierarchy starting from the
     * top most type. Type extensions can further modify the form.
     *
     * @param FormBuilderInterface $builder The form builder
     * @param array<string, mixed> $options Form options
     *
     * @see FormTypeExtensionInterface::buildForm()
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'title',
            TextType::class,
            [
                'label' => 'label.title',
                'required' => true,
                'attr' => [
                    'minlength' => 3,
                    'maxlength' => 255,
                ],
                'constraints' => [
                    new NotBlank(['message' => 'message.title_not_blank']),
                    new Length([
                        'min' => 3,
                        'max' => 255,
                        'minMessage' => 'message.title_too_short',
                        'maxMessage' => 'message.title_too_long',
                    ]),
                ],
            ]
        );
        $builder->add(
            'totalPages',
            IntegerType::class,
            [
                'label' => 'label.totalPages',
                'required' => true,
                'attr' => [
                    'min' => 20,
                    'max' => 3600,
                ],
                //                'constraints' => [
                //                    new NotBlank(['message' => 'message.totalPages_not_blank']),
                //                    new Range([
                //                        'min' => 20,
                //                        'max' => 3600,
                //                        'notInRangeMessage' => 'message.not_in_range',
                //                    ]),
                //                ],
            ]
        );
        $builder->add(
            'publishedYear',
            IntegerType::class,
            [
                'label' => 'label.publishedYear',
                'required' => true,
                'attr' => [
                    'min' => 1750,
                ],
                //                'constraints' => [
                //                    new NotBlank(['message' => 'message.publishedYear_not_blank']),
                //                    new Range([
                //                        'min' => 1750,
                //                        'minMessage' => 'message.publishedYear_too_early',
                //                    ]),
                //                ],
            ]
        );
        $builder->add(
            'genre',
            EntityType::class,
            [
                'class' => Genre::class,
                'choice_label' => fn (Genre $genre): ?string => $genre->getGenre(),
                'label' => 'label.genre',
                'placeholder' => 'label.select_genre',
                'required' => true,
                //                'constraints' => [
                //                    new NotBlank(['message' => 'message.genre_not_blank']),
                //                ],
            ]
        );
        $builder->add(
            'authors',
            EntityType::class,
            [
                'class' => Author::class,
                'choice_label' => fn (Author $author): ?string => $author->getFirstName().' '.$author->getLastName(),
                'label' => 'label.authors',
                'required' => true,
                'multiple' => true, // to daje że można wiele wybrać
                //                'constraints' => [
                //                    new NotBlank(['message' => 'message.authors_not_blank']),
                //                ],
            ]
        );
        $builder->add(
            'publisher',
            EntityType::class,
            [
                'class' => Publisher::class,
                'choice_label' => fn (Publisher $publisher): ?string => $publisher->getName(),
                'label' => 'label.publisher',
                'placeholder' => 'label.select_publisher',
                'required' => true,
                //                'constraints' => [
                //                    new NotBlank(['message' => 'message.publisher_not_blank']),
                //                ],
            ]
        );
    }

    /**
     * Configures the options for this type.
     *
     * @param OptionsResolver $resolver The resolver for the options
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Book::class]);
    }

    /**
     * Returns the prefix of the template block name for this type.
     *
     * The block prefix defaults to the underscored short class name with
     * the "Type" suffix removed (e.g. "UserProfileType" => "user_profile").
     *
     * @return string The prefix of the template block name
     *
     * @psalm-return 'book'
     */
    public function getBlockPrefix(): string
    {
        return 'book';
    }
}
