<?php

declare(strict_types=1);

namespace Adeliom\HorizonPostTypes\PostTypes;

use Adeliom\HorizonTools\Fields\Buttons\ButtonField;
use Adeliom\HorizonTools\Labels\Gender;
use Adeliom\HorizonTools\Labels\Noun;
use Adeliom\HorizonTools\PostTypes\AbstractPostType;
use Adeliom\HorizonTools\Services\ObjectLabelService;

class LandingPage extends AbstractPostType
{
    public static ?string $slug = 'landing-page';

    // Blade component used to render the card in the listing
    public static ?string $card = 'cards.card-listing';

    public const string BTN_HIGHLIGHT = 'btn-highlight';

    public function getConfig(array $config = []): array
    {
        $config['args'] = [
            'labels' => ObjectLabelService::postType(
                Noun::fr('Landing page', 'Landing pages', Gender::Feminine),
                Noun::en('Landing page', 'Landing pages'),
                Noun::de('Landingpage', 'Landingpages', Gender::Feminine),
                Noun::es('Landing page', 'Landing pages', Gender::Feminine),
                Noun::it('Landing page', 'Landing page', Gender::Feminine),
            ),
            'menu_icon' => 'dashicons-admin-post',
            'supports' => ['title', 'editor'],
            // 'rewrite'=> ['slug'=> 'custom'],
        ];

        return parent::getConfig($config);
    }

    public function getFields(): ?iterable
    {
        yield ButtonField::make(__('Bouton principal', 'horizon-posttypes'), self::BTN_HIGHLIGHT);
    }

    public function getPosition(): string
    {
        return 'side';
    }
}
