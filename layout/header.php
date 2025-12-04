<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - MarketDeck OS' : 'MarketDeck OS' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= isset($custom_css) ? $custom_css : (isset($_SESSION['role']) ? 'assets/css/dashboard.css' : 'assets/css/style.css') ?>" rel="stylesheet">
    
    <style>
        :root {
            --primary-cyan: #00ffff;
            --primary-blue: #0099ff;
            --dark-bg: #0a0e27;
            --card-bg: #1a1a2e;
            --text-dark: #0a0e27;
            --text-light: #ffffff;
            --text-muted: #aaaaaa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--card-bg) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-light);
            min-height: 100vh;
        }
        
        /* Scrollbar Custom */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(0, 255, 255, 0.3);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 255, 255, 0.6);
        }
        
        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-cyan) 0%, var(--primary-blue) 100%);
            border: none;
            color: var(--text-dark);
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.4);
            color: var(--text-dark);
        }
        
        .btn-outline-cyan {
            border-color: var(--primary-cyan);
            color: var(--primary-cyan);
        }
        
        .btn-outline-cyan:hover {
            background: rgba(0, 255, 255, 0.1);
            color: var(--primary-cyan);
        }
    </style>
</head>
<body>
