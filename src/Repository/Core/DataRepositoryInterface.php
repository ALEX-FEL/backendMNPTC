<?php

namespace App\Repository\Core;

use Doctrine\ORM\Tools\Pagination\Paginator;

interface DataRepositoryInterface
{
    public function findAllData(
        int $page = 1,
        int $limit = 10,
        ?\DateTimeImmutable $createdAtBefore = null,
        ?\DateTimeImmutable $createdAtStrictlyBefore = null,
        ?\DateTimeImmutable $createdAtAfter = null,
        ?\DateTimeImmutable $createdAtStrictlyAfter = null,
        ?string $search = null
    ): Paginator;
}