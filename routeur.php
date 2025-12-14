<?php
session_start();

// Récupère l'URL demandée
$request_uri = $_SERVER['REQUEST_URI'];
$request = parse_url($request_uri, PHP_URL_PATH);

// Récupère la méthode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Gestion PUT/DELETE via champ caché
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = $_POST['_method'];
}

// Charge le contrôleur Admin
require_once 'AdminController.php';
$controller = new AdminController();

// ===== ROUTING =====

// Dashboard
if ($request === '/admin' || $request === '/admin/dashboard') {
    $controller->dashboard();
}

// PHOTOS
elseif ($request === '/admin/photos' && $method === 'GET') {
    $controller->lister_photos();
}
elseif (preg_match('#^/admin/photos/(\d+)/valider$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->valider_photo($id);
}
elseif (preg_match('#^/admin/photos/(\d+)/refuser$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->refuser_photo($id);
}
elseif (preg_match('#^/admin/photos/(\d+)/supprimer$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->supprimer_photo($id);
}

// USERS
elseif ($request === '/admin/users' && $method === 'GET') {
    $controller->lister_users();
}
elseif (preg_match('#^/admin/users/(\d+)/bannir$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->bannir_user($id);
}

// COMMENTAIRES
elseif ($request === '/admin/commentaires' && $method === 'GET') {
    $controller->lister_commentaires();
}
elseif (preg_match('#^/admin/commentaires/(\d+)/valider$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->valider_comment($id);
}
elseif (preg_match('#^/admin/commentaires/(\d+)/refuser$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->refuser_comment($id);
}
elseif (preg_match('#^/admin/commentaires/(\d+)/supprimer$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->supprimer_comment($id);
}

// CATÉGORIES
elseif ($request === '/admin/categories' && $method === 'GET') {
    $controller->lister_categories();
}
elseif ($request === '/admin/categories' && $method === 'POST') {
    $controller->ajouter_categorie();
}
elseif (preg_match('#^/admin/categories/(\d+)/supprimer$#', $request, $matches) && $method === 'POST') {
    $id = $matches[1];
    $controller->supprimer_categorie($id);
}

// 404
else {
    http_response_code(404);
    echo "Page non trouvée";
}
?>