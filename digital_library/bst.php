<?php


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

    public function __construct() {
        $this->root = null;
    }

    public function insert($data) {
        $this->root = $this->_insert($this->root, $data);
    }

    private function _insert($node, $data) {
        if ($node === null) return new Node($data);

        if ($data < $node->data) {
            $node->left = $this->_insert($node->left, $data);
        } else {
            $node->right = $this->_insert($node->right, $data);
        }

        return $node;
    }

    public function search($data) {
        return $this->_search($this->root, $data);
    }

    private function _search($node, $data) {
        if ($node === null) return false;
        if ($node->data === $data) return true;
        if ($data < $node->data)
            return $this->_search($node->left, $data);
        else
            return $this->_search($node->right, $data);
    }

    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "<br>";
            $this->inorderTraversal($node->right);
        }
    }
}

$bst = new BinarySearchTree();
$books = ["A Brief History of Time", "Becoming", "Gone Girl", "Harry Potter", "Sherlock Holmes", "The Hobbit"];
foreach ($books as $book) {
    $bst->insert($book);
}

echo "<b>Inorder Traversal (Alphabetical):</b><br>";
$bst->inorderTraversal($bst->root);

echo "<br><b>Searching for 'The Hobbit':</b> ";
echo $bst->search("The Hobbit") ? "Found!" : "Not Found.";

echo "<br><b>Searching for 'Inferno':</b> ";
echo $bst->search("Inferno") ? "Found!" : "Not Found.";
?>
