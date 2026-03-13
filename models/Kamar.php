<?php
namespace App\Models;

interface RoomInterface {
    public function calculateTotal(int $duration): float;
}

abstract class Room implements RoomInterface {
    protected string $number;
    protected float $price;

    public function __construct(string $number, float $price) {
        $this->number = $number;
        $this->price = $price;
    }

    public function getNumber(): string {
        return $this->number;
    }

    abstract public function calculateTotal(int $duration): float;
}

class StandardRoom extends Room {
    public function calculateTotal(int $duration): float {
        return $this->price * $duration;
    }
}

class VipRoom extends Room {
    private float $serviceFee = 150000;

    public function calculateTotal(int $duration): float {
        return ($this->price * $duration) + $this->serviceFee;
    }
}