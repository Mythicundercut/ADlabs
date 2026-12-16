<?php

class AsyncResolver
{
    private int $state;

    public function __construct(int $seed = 19)
    {
        $this->state = $seed;
    }

    public function handle_worker(int $count): int
    {
        $value = 0;
        for ($i = 0; $i < $count; $i++) {
            $value += ($this->state + $i * 19) % 997;
        }
        return $value;
    }
}

$obj = new AsyncResolver();
echo $obj->handle_worker(19), PHP_EOL;
