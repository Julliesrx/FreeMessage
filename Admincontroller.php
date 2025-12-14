<?php
require_once 'modele.php';

class AdminController {
    
    // ===== DASHBOARD =====
    
    public function dashboard() {
        $photos_pending = get_photos_pending();
        $comments_pending = get_comments_pending();
        require 'templates/admin-dashboard.php';
    }
    
    // ===== GESTION PHOTOS =====
    
    public function lister_photos() {
        $photos = get_all_posts();
        require 'templates/admin-photos.php';
    }
    
    public function valider_photo($id) {
        valider_photo($id);
        header('Location: /admin/photos');
        exit;
    }
    
    public function refuser_photo($id) {
        if (isset($_POST['raison'])) {
            $raison = $_POST['raison'];
            refuser_photo($id, $raison);
        }
        header('Location: /admin/photos');
        exit;
    }
    
    public function supprimer_photo($id) {
        supprimer_photo($id);
        header('Location: /admin/photos');
        exit;
    }
    
    // ===== GESTION USERS =====
    
    public function lister_users() {
        $users = get_all_users();
        require 'templates/admin-users.php';
    }
    
    public function bannir_user($id) {
        bannir_user($id);
        header('Location: /admin/users');
        exit;
    }
    
    // ===== GESTION COMMENTAIRES =====
    
    public function lister_commentaires() {
        $comments = get_all_comments();
        require 'templates/admin-commentaires.php';
    }
    
    public function valider_comment($id) {
        valider_comment($id);
        header('Location: /admin/commentaires');
        exit;
    }
    
    public function refuser_comment($id) {
        refuser_comment($id);
        header('Location: /admin/commentaires');
        exit;
    }
    
    public function supprimer_comment($id) {
        supprimer_comment($id);
        header('Location: /admin/commentaires');
        exit;
    }
    
    // ===== GESTION CATÉGORIES =====
    
    public function lister_categories() {
        $categories = get_all_categories();
        require 'templates/admin-categories.php';
    }
    
    public function ajouter_categorie() {
        if (isset($_POST['name'])) {
            ajouter_categorie($_POST['name']);
        }
        header('Location: /admin/categories');
        exit;
    }
    
    public function supprimer_categorie($id) {
        supprimer_categorie($id);
        header('Location: /admin/categories');
        exit;
    }
}
?>