<?php 
require_once 'database.php';
require_once 'article.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $database = new Database();
    $db = $database->getConnection();
    $article = new Article($db);

    $article->title = $_POST['title'];
    $article->content = $_POST['content'];
    $article->author = $_POST['author'];

    $new_id = $article->create();

    if ($new_id) {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $folder = 'uploads/';
            $filename = time() . '_' . $_FILES['image']['name'];
            $final_path = $folder . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $final_path)) {
                $article->addImage($new_id, $final_path);
            }
        }
    }

    header("Location: index.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG - Initialize Data</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0b0c10;
            --panel: #151a23;
            --purple-main: #8a2be2; 
            --cyan-accent: #00ffff;
            --text-main: #ffffff;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .form_container {
            background-color: var(--panel);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 12px;
            border-top: 4px solid var(--purple-main);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-family: 'Fira Code', monospace;
            font-size: 0.8rem;
            color: var(--purple-main);
            margin-bottom: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        input[type="text"], 
        textarea {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(138, 43, 226, 0.2);
            border-radius: 6px;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input[type="text"]:focus, 
        textarea:focus {
            border-color: var(--cyan-accent);
            background: rgba(0, 255, 255, 0.02);
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.15);
        }

        input[type="file"] {
            width: 100%;
            padding: 10px;
            background: rgba(138, 43, 226, 0.05);
            border: 1px dashed var(--purple-main);
            border-radius: 6px;
            color: var(--text-muted);
            font-family: 'Fira Code', monospace;
            font-size: 0.8rem;
            cursor: pointer;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input[type="file"]:hover {
            border-color: var(--cyan-accent);
            color: var(--cyan-accent);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: var(--purple-main);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-family: 'Fira Code', monospace;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--cyan-accent);
            color: var(--bg-dark);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-muted);
            text-decoration: none;
            font-family: 'Fira Code', monospace;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--purple-main);
            letter-spacing: 1px;
        }

        ::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    <div class="form_container">

        <form action="#" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>ARTICLE TITLE</label>
                <input type="text" name="title" required placeholder="Enter title here...">
            </div>

            <div class="form-group">
                <label>AUTHOR</label>
                <input type="text" name="author" placeholder="Leave empty for 'SOULAYMAN 7X'">
            </div>

            <div class="form-group">
                <label>CONTENT</label>
                <textarea name="content" rows="6" required placeholder="Enter the main data..."></textarea>
            </div>

            <div class="form-group">
                <label>ATTACH IMAGE</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/webp, image/gif">
            </div>

            <button type="submit" class="btn-submit">INJECT INTO DATABANKS</button>
        </form>

        <a href="index.php" class="btn-back">← RETURN TO DATABANK</a>
    </div>
</body>

</html>