<?php

declare(strict_types=1);

namespace App\Services;

use App\Entity\Transaction;
use App\Repository\TransactionRepository;
use App\Services\WalletService;

class TransactionService
{
    public function __construct(
        private TransactionRepository $transactionRepository,
        private WalletService         $walletService
    ) {}

    public function getTransactionsByWallet(int $walletId): array
    {
        return $this->transactionRepository->findByWalletId($walletId);
    }

    public function getAllTransactions(): array
    {
        return $this->transactionRepository->findAll();
    }

    public function deposit(int $walletId, float $amount): Transaction
    {
        $this->validateAmount($amount);

        $wallet = $this->walletService->getWalletById($walletId);

        if ($wallet === null) {
            throw new \RuntimeException("Portefeuille introuvable (id={$walletId}).");
        }

        $wallet->credit($amount);
        $this->walletService->updateBalance($wallet);

        $transaction = new Transaction($walletId, Transaction::TYPE_DEPOSIT, $amount);

        return $this->transactionRepository->save($transaction);
    }

    public function withdraw(int $walletId, float $amount): Transaction
    {
        $this->validateAmount($amount);

        $wallet = $this->walletService->getWalletById($walletId);

        if ($wallet === null) {
            throw new \RuntimeException("Portefeuille introuvable (id={$walletId}).");
        }

        $wallet->debit($amount);  // lève une exception si solde insuffisant
        $this->walletService->updateBalance($wallet);

        $transaction = new Transaction($walletId, Transaction::TYPE_WITHDRAW, $amount);

        return $this->transactionRepository->save($transaction);
    }

    private function validateAmount(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Le montant doit être supérieur à 0.');
        }
    }
}
