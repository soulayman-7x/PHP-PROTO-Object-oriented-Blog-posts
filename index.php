<?php 
require_once 'database.php';
require_once 'article.php';

$database = new Database();
$db = $database->getConnection();
$articleManager = new Article($db);

$articles = $articleManager->all();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X_BLOG</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0b0e14;
            --panel: #151a23;
            --x-purple: #8b5cf6;
            --x-cyan: #00ffff;
            --text-main: #e2e8f0;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 1px solid rgba(139, 92, 246, 0.3);
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: var(--x-cyan);
            font-family: 'Fira Code', monospace;
            letter-spacing: 2px;
        }

        .btn-new {
            background: transparent;
            color: var(--x-cyan);
            border: 1px solid var(--x-cyan);
            padding: 10px 20px;
            text-decoration: none;
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            border-radius: 4px;
            transition: 0.3s;
        }

        .btn-new:hover {
            background: var(--x-cyan);
            color: var(--bg-dark);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.4);
        }

        .article-card {
            background: var(--panel);
            border-left: 3px solid var(--x-purple);
            border-radius: 8px;
            display: flex;
            gap: 25px;
            margin-bottom: 20px;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .article-card:hover {
            transform: translateX(5px);
            background: #1a212c;
        }

        .article-image {
            width: 180px;
            height: 140px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid rgba(139, 92, 246, 0.2);
            background-color: #000; 
        }

        .article-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .article-title {
            margin: 0 0 10px 0;
            font-size: 1.5rem;
            color: #fff;
        }

        .article-excerpt {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .article-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .article-meta {
            font-family: 'Fira Code', monospace;
            font-size: 0.8rem;
            color: var(--x-purple);
            background: rgba(139, 92, 246, 0.1);
            padding: 4px 10px;
            border-radius: 20px;
        }

        .article-actions {
            display: flex;
            gap: 15px;
        }

        .action-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .action-link:hover { color: var(--x-cyan); }
        .action-link.delete:hover { color: #ff4444; }

    </style>
</head>
<body>

    <div class="container">
        
        <div class="header">
            <h1>7X BLOG</h1>
            <a href="create.php" class="btn-new">+ INJECT DATA</a>
        </div>

        <div class="articles-list">
            <?php if (count($articles) > 0): ?>
                <?php foreach($articles as $article): ?>

                    <div class="article-card">
                        <img src="<?= $article['image_path'] ? $article['image_path'] : "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500&q=80" ?>" alt="<?= $article['alt_text'] ?>" class="article-image">
                        
                        <div class="article-content">
                            <h2 class="article-title"><?= htmlspecialchars($article['title']) ?></h2>
                            <p class="article-excerpt"><?= htmlspecialchars($article['content']) ?></p>
                            
                            <div class="article-footer">
                                <span class="article-meta"><?= htmlspecialchars($article['author']) ?></span>
                                
                                <div class="article-actions">
                                    <a href="#" class="action-link">READ</a>
                                    <a href="#" class="action-link">EDIT</a>
                                    <a href="#" class="action-link delete">DESTROY</a>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach;?>
                <?php else: echo "NO DATA FOUND IN SCANNED SECTORS";?>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>