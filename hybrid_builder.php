<?php

class AsyncManager
{
    private int $state;

    public function __construct(int $seed = 32)
    {
        $this->state = $seed;
    }

    public function run_factory(int $count): int
    {
        $value = 0;
        for ($i = 0; $i < $count; $i++) {
            $value += ($this->state + $i * 32) % 997;
        }
        return $value;
    }
}

$obj = new AsyncManager();
echo $obj->run_factory(32), PHP_EOL;
