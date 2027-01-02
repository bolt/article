<?php

declare(strict_types=1);

namespace Bolt\Article\Entity;

use Bolt\Entity\Field;
use Bolt\Entity\Field\Excerptable;
use Bolt\Entity\FieldInterface;
use Doctrine\ORM\Mapping as ORM;
use Override;
use Twig\Markup;

#[ORM\Entity]
class ArticleField extends Field implements Excerptable, FieldInterface
{
    public const TYPE = 'article';

    /**
     * Override getTwigValue to render field as html
     */
    #[Override]
    public function getTwigValue(): Markup
    {
        $value = parent::getTwigValue();

        return new Markup($value, 'UTF-8');
    }
}
