<?php

declare(strict_types=1);

final class Example
{
    public function __construct()
    {
    }

    /**
     * @return string
     */
    public function handle(): string
    {
        return 'baseの実装' . ' + bの実装';
    }
}
