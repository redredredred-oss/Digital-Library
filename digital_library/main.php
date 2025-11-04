<?php
$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];

function displayLibrary($library, $indent = 0) {
    foreach ($library as $key => $value) {
        echo str_repeat("&nbsp;", $indent * 4) . "📁 <b>$key</b><br>";
        if (is_array($value)) {
            displayLibrary($value, $indent + 1);
        } else {
            echo str_repeat("&nbsp;", ($indent + 1) * 4) . "📘 $value<br>";
        }
    }
}

$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Sherlock Holmes" => ["author" => "Arthur Conan Doyle", "year" => 1892, "genre" => "Mystery"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Mystery"],
    "A Brief History of Time" => ["author" => "Stephen Hawking", "year" => 1988, "genre" => "Science"],
    "The Selfish Gene" => ["author" => "Richard Dawkins", "year" => 1976, "genre" => "Science"],
    "Steve Jobs" => ["author" => "Walter Isaacson", "year" => 2011, "genre" => "Biography"],
    "Becoming" => ["author" => "Michelle Obama", "year" => 2018, "genre" => "Biography"]
];

function getBookInfo($title, $bookInfo) {
    $titleLower = strtolower(trim($title));
    foreach ($bookInfo as $key => $info) {
        if (strtolower($key) === $titleLower) {
            echo "<div class='result-box'>";
            echo "<h3>📖 Book Information</h3>";
            echo "<p><b>Title:</b> $key</p>";
            echo "<p><b>Author:</b> " . $info["author"] . "</p>";
            echo "<p><b>Year:</b> " . $info["year"] . "</p>";
            echo "<p><b>Genre:</b> " . $info["genre"] . "</p>";
            echo "</div>";
            return;
        }
    }
    echo "<p style='color:#ff4c4c;'>Book not found.</p>";
}

class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

class BinarySearchTree {
    public $root;
    public function __construct() { $this->root = null; }
    public function insert($data) {
        $this->root = $this->_insert($this->root, $data);
    }
    private function _insert($node, $data) {
        if ($node === null) return new Node($data);
        if ($data < $node->data)
            $node->left = $this->_insert($node->left, $data);
        else
            $node->right = $this->_insert($node->right, $data);
        return $node;
    }
    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo "<span class='book-item'>📘 {$node->data}</span><br>";
            $this->inorderTraversal($node->right);
        }
    }
}

$bst = new BinarySearchTree();
foreach (array_keys($bookInfo) as $title) {
    $bst->insert($title);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Digital Library Organizer</title>
    <style>
        body {
            background-color: #0b132b;
            color: #e0e6f0;
            font-family: 'Segoe UI', sans-serif;
            margin: 40px;
        }
        h1 {
            color: #00aaff;
            text-shadow: 0 0 10px #0077cc;
        }
        h2 {
            color: #66ccff;
        }
        .box {
            background-color: #1c2541;
            border: 1px solid #3a506b;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
        }
        input[type=text] {
            padding: 8px;
            width: 250px;
            border: none;
            border-radius: 6px;
            background: #3a506b;
            color: #ffffff;
        }
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            background-color: #0077cc;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #0099ff;
        }
        .result-box {
            background: #0f3460;
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }
        .book-item {
            color: #a8dadc;
        }
        a {
            color: #66ccff;
        }
    </style>
</head>
<body>
    <h1>📚 Digital Library Organizer</h1>

    <div class="box">
        <h2>Part I — Recursive Library Display</h2>
        <?php displayLibrary($library); ?>
    </div>

    <div class="box">
        <h2>Part II — Book Information Lookup</h2>
        <form method="get">
            <label>Enter Book Title: </label>
            <input type="text" name="title" placeholder="e.g. The Hobbit" required>
            <button type="submit">Search</button>
        </form>
        <br>
        <?php
        if (isset($_GET['title'])) {
            $title = $_GET['title'];
            getBookInfo($title, $bookInfo);
        }
        ?>
    </div>

    <div class="box">
        <h2>Part III — Binary Search Tree (Alphabetical Order)</h2>
        <?php $bst->inorderTraversal($bst->root); ?>
    </div>
</body>
</html>
