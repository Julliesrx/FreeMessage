<?php

// Connexion à la base de données
function get_connexion() {
    $host = 'localhost';
    $dbname = 'freemessage';  // Change si ton nom de BDD est différent
    $user = 'root';
    $pass = '';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}

// ===== GESTION PHOTOS =====

function get_photos_pending() {
    $pdo = get_connexion();
    $stmt = $pdo->query("
        SELECT posts.*, users.username, categories.name as category_name
        FROM posts
        JOIN users ON posts.id_user = users.id_user
        LEFT JOIN categories ON posts.id_category = categories.id_category
        WHERE posts.status = 'pending'
        ORDER BY posts.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_posts() {
    $pdo = get_connexion();
    $stmt = $pdo->query("
        SELECT posts.*, users.username, categories.name as category_name
        FROM posts
        JOIN users ON posts.id_user = users.id_user
        LEFT JOIN categories ON posts.id_category = categories.id_category
        ORDER BY posts.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function valider_photo($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("UPDATE posts SET status = 'published', published_at = NOW() WHERE id_post = ?");
    return $stmt->execute([$id]);
}

function refuser_photo($id, $raison) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("UPDATE posts SET status = 'rejected', admin_feedback = ? WHERE id_post = ?");
    return $stmt->execute([$raison, $id]);
}

function supprimer_photo($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id_post = ?");
    return $stmt->execute([$id]);
}

// ===== GESTION USERS =====

function get_all_users() {
    $pdo = get_connexion();
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function bannir_user($id) {
    $pdo = get_connexion();
    // Supprime l'utilisateur (cascade supprimera posts, comments, likes)
    $stmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
    return $stmt->execute([$id]);
}

// ===== GESTION COMMENTAIRES =====

function get_comments_pending() {
    $pdo = get_connexion();
    $stmt = $pdo->query("
        SELECT comments.*, users.username, posts.description as post_description
        FROM comments
        JOIN users ON comments.id_user = users.id_user
        JOIN posts ON comments.id_post = posts.id_post
        WHERE comments.status = 'pending'
        ORDER BY comments.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_comments() {
    $pdo = get_connexion();
    $stmt = $pdo->query("
        SELECT comments.*, users.username, posts.description as post_description
        FROM comments
        JOIN users ON comments.id_user = users.id_user
        JOIN posts ON comments.id_post = posts.id_post
        ORDER BY comments.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function valider_comment($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("UPDATE comments SET status = 'published' WHERE id_comment = ?");
    return $stmt->execute([$id]);
}

function refuser_comment($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id_comment = ?");
    return $stmt->execute([$id]);
}

function supprimer_comment($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id_comment = ?");
    return $stmt->execute([$id]);
}

// ===== GESTION CATÉGORIES =====

function get_all_categories() {
    $pdo = get_connexion();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function ajouter_categorie($name) {
    $pdo = get_connexion();
    $slug = strtolower(str_replace(' ', '-', $name));
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
    return $stmt->execute([$name, $slug]);
}

function supprimer_categorie($id) {
    $pdo = get_connexion();
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id_category = ?");
    return $stmt->execute([$id]);
}

?>