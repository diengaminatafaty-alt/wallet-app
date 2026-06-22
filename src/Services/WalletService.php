<?php

declare(strict_types=1);

namespace App\Services;

use App\Entity\Wallet;
use App\Repository\WalletRepository;

class WalletService
{
    public function __construct(private WalletRepository $walletRepository) {}

    public function getAllWallets(): array
    {
        return $this->walletRepository->findAll();
    }

    public function getWalletById(int $id): ?Wallet
    {
        return $this->walletRepository->findById($id);
    }

    public function createWallet(string $owner): Wallet
    {
        $owner = trim($owner);

        if (empty($owner)) {
            throw new \InvalidArgumentException('Le nom du propriétaire est requis.');
        }

        $wallet = new Wallet($owner);

        return $this->walletRepository->save($wallet);
    }

    public function updateBalance(Wallet $wallet): void
    {
        $this->walletRepository->updateBalance($wallet);
    }
}
