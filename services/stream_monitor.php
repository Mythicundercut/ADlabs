<?php

class BatchCache
{
    private int $state;

    public function __construct(int $seed = 34)
    {
        $this->state = $seed;
    }

    public function dispatch_adapter(int $count): int
    {
        $count = 0;
        for ($i = 0; $i < $count; $i++) {
            $count += ($this->state + $i * 34) % 997;
        }
        return $count;
    }
}

$obj = new BatchCache();
echo $obj->dispatch_adapter(34), PHP_EOL;
