<?php

namespace App\Enums;

enum StoryPage: string
{
    case Opening = 'opening';
    case Appreciation = 'appreciation';
    case Memories = 'memories';
    case Gift = 'gift';
    case ThankYou = 'thank-you';

    public function next(): ?self
    {
        return match ($this) {
            self::Opening => self::Appreciation,
            self::Appreciation => self::Memories,
            self::Memories => self::Gift,
            self::Gift => self::ThankYou,
            self::ThankYou => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Opening => 'Pembukaan',
            self::Appreciation => 'Perjalanan Kita',
            self::Memories => 'Kenangan',
            self::Gift => 'Hadiah Untukmu, Ra.',
            self::ThankYou => 'Terima kasih',
        };
    }

    public function url(): string
    {
        return $this === self::Opening ? route('story.opening') : route('story.show', $this->value);
    }
}
