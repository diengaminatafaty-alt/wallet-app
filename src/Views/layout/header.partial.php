<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #fff;
            padding: 1.2rem 2rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.3);
        }

        header h1 { font-size: 1.5rem; font-weight: 700; letter-spacing: .5px; }

        main { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }

        .alert {
            padding: .9rem 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
    </style>
</head>
<body>
<header>
    <h1>Wallet</h1>
</header>
<main>
