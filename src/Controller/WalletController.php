<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\WalletRepository;
use App\Repository\TransactionRepository;
use App\Services\WalletService;
use App\Services\TransactionService;
use PDO;

class WalletController
{
    private WalletService $walletService;
    private TransactionService $transactionService;

    public function __construct(PDO $pdo)
    {
        $walletRepo = new WalletRepository($pdo);
        $transactionRepo = new TransactionRepository($pdo);
        $walletService = new WalletService($walletRepo);

        $this->walletService = $walletService;
        $this->transactionService = new TransactionService(
            $transactionRepo,
            $walletService
        );
    }

    public function index(): void
    {
        $wallets = $this->walletService->getAllWallets();
        $transactions = $this->transactionService->getAllTransactions();
        $error = null;
        $success = null;

        require __DIR__ . '/../Views/wallet/index.php';
    }

    public function create(): void
    {
        try {
            $owner = trim($_POST['owner'] ?? '');

            $this->walletService->createWallet($owner);

            header('Location: /');
            exit;
        } catch (\Throwable $e) {
            $wallets = $this->walletService->getAllWallets();
            $transactions = $this->transactionService->getAllTransactions();
            $error = $e->getMessage();
            $success = null;

            require __DIR__ . '/../Views/wallet/index.php';
        }
    }

    public function deposit(): void
    {
        try {
            $walletId = (int) ($_POST['wallet_id'] ?? 0);
            $amount = (float) ($_POST['amount'] ?? 0);

            $this->transactionService->deposit($walletId, $amount);

            header('Location: /');
            exit;
        } catch (\Throwable $e) {
            $wallets = $this->walletService->getAllWallets();
            $transactions = $this->transactionService->getAllTransactions();
            $error = $e->getMessage();
            $success = null;

            require __DIR__ . '/../Views/wallet/index.php';
        }
    }

    public function withdraw(): void
    {
        try {
            $walletId = (int) ($_POST['wallet_id'] ?? 0);
            $amount = (float) ($_POST['amount'] ?? 0);

            $this->transactionService->withdraw($walletId, $amount);

            header('Location: /');
            exit;
        } catch (\Throwable $e) {
            $wallets = $this->walletService->getAllWallets();
            $transactions = $this->transactionService->getAllTransactions();
            $error = $e->getMessage();
            $success = null;

            require __DIR__ . '/../Views/wallet/index.php';
        }
    }
}