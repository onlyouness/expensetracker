<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class IncomeFilter
{
    public function __construct(
        #[Assert\Regex('/^\d{4}-\d{2}$/')]
        public ?string $month = null,
        #[Assert\Positive]
        public int $page = 1
    ) {}
}
