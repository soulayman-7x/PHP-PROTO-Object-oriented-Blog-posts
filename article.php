<?php 
class Article {
    private $conn;
    private $table = 'articles';

    public $id;
    public $title;
    public $content;
    public $author;

    public function __construct($db) {
        $this->$db;
    }

    // ================
        // READE
    // ================
    public function all() {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================
        // CREATE
    // ================
    public function create() {
        $sql = "INSERT INTO {$this->table} (title, content, author) VALUES (:title, :content, :author)";
        $stmt = $this->conn->prepare($sql);

        if (empty($this->author)) {
            $this->author = '7X SYSTEM';
        }

        return $stmt->execute([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author
        ]);
    }
}
?>