<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ExpenseFilter
{
    public function __construct(
        #[Assert\Positive]
        public ?int $category = null,

        #[Assert\Regex('/^\d{4}-\d{2}$/')]
        public ?string $month = null,

        #[Assert\Positive]
        public int $page = 1,
    ) {}
}