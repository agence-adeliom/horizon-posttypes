<?php

declare(strict_types=1);

namespace Adeliom\HorizonPostTypes\PostTypes;

use Adeliom\HorizonTools\Fields\Text\WysiwygField;
use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Services\ObjectLabelService;
use Extended\ACF\Fields\Text;

class FAQ extends AbstractPostType
{
    public static ?string $slug = 'faq';

    public const string FIELD_QUESTION = 'question';
    public const string FIELD_ANSWER = 'answer';

    // Blade component used to render the card in the listing
    public static ?string $card = 'cards.card-listing';

    public function getConfig(array $config = []): array
    {
        $config['args'] = [
            // Chaque élément est une question ; le menu et le titre de la liste gardent « FAQ ».
            'labels' => array_merge(
                ObjectLabelService::postType(
                    Noun::fr('Question', 'Questions', Gender::Feminine),
                    Noun::en('Question', 'Questions'),
                    Noun::de('Frage', 'Fragen', Gender::Feminine),
                    Noun::es('Pregunta', 'Preguntas', Gender::Feminine),
                    Noun::it('Domanda', 'Domande', Gender::Feminine),
                ),
                ['name' => __('FAQ', 'horizon-posttypes'), 'menu_name' => __('FAQ', 'horizon-posttypes')],
            ),
            'menu_icon' => 'dashicons-format-status',
            'supports' => ['title'],
            'publicly_queryable' => false,
            // 'rewrite'=> ['slug'=> 'custom'],
        ];

        return parent::getConfig($config);
    }

    public function getFieldsTitle(): string
    {
        return __('Question', 'horizon-posttypes');
    }

    public function getStyle(): string
    {
        return 'seamless';
    }

    public function getFields(): ?iterable
    {
        yield Text::make(__('Intitulé de la question', 'horizon-posttypes'), self::FIELD_QUESTION)->required();
        yield WysiwygField::minimal(__('Réponse de la question', 'horizon-posttypes'), self::FIELD_ANSWER)->required();
    }
}
