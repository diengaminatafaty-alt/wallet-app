<?php

declare(strict_types=1);

namespace App\Entity;

class Transaction
{
    public const TYPE_DEPOSIT  = 'deposit';
    public const TYPE_WITHDRAW = 'withdraw';

    private ?int   $id;
    private int    $walletId;
    private string $type;
    private float  $amount;
    private string $createdAt;

    public function __construct(
        int    $walletId,
        string $type,
        float  $amount,
        string $createdAt = '',
        ?int   $id        = null
    ) {
        if (!in_array($type, [self::TYPE_DEPOSIT, self::TYPE_WITHDRAW], true)) {
            throw new \InvalidArgumentException("Type de transaction invalide : {$type}");
        }

        $this->walletId  = $walletId;
        $this->type      = $type;
        $this->amount    = $amount;
        $this->createdAt = $createdAt ?: date('Y-m-d H:i:s');
        $this->id        = $id;
    }

    // --- Getters ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWalletId(): int
    {
        return $this->walletId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
