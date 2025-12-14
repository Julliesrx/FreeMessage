<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories - FreeMessage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        .category-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .category-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }
        .category-item:hover {
            transform: translateX(5px);
            background: #e9ecef;
        }
        .add-form {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/admin">
                <i class="bi bi-shield-check text-primary"></i> FreeMessage Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/photos"><i class="bi bi-images"></i> Photos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/commentaires"><i class="bi bi-chat-dots"></i> Commentaires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/users"><i class="bi bi-people"></i> Utilisateurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/admin/categories"><i class="bi bi-tags"></i> Catégories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white fw-bold">
                    <i class="bi bi-tags"></i> Gestion des catégories
                </h1>
                <p class="text-white-50">Organisez les types de véhicules</p>
            </div>
        </div>

        <!-- Formulaire d'ajout -->
        <div class="add-form">
            <h5 class="mb-3">
                <i class="bi bi-plus-circle"></i> Ajouter une catégorie
            </h5>
            <form method="POST" action="/admin/categories" class="row g-3">
                <div class="col-md-8">
                    <input type="text" 
                           class="form-control" 
                           name="name" 
                           placeholder="Nom de la catégorie (ex: Camions, Trains...)" 
                           required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste des catégories -->
        <div class="category-card">
            <h5 class="mb-4">
                <i class="bi bi-list-ul"></i> Catégories existantes
            </h5>
            
            <?php if (empty($categories)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Aucune catégorie pour le moment
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($categories as $category): ?>
                        <div class="col-md-6">
                            <div class="category-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-tag-fill text-primary"></i>
                                        <strong class="ms-2"><?= htmlspecialchars($category['name']) ?></strong>
                                    </div>
                                    <form method="POST" 
                                          action="/admin/categories/<?= $category['id_category'] ?>/supprimer" 
                                          onsubmit="return confirm('Supprimer la catégorie <?= htmlspecialchars($category['name']) ?> ?')">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="alert alert-warning mt-4">
            <i class="bi bi-exclamation-triangle"></i> 
            <strong>Attention :</strong> Supprimer une catégorie ne supprimera pas les photos associées, mais elles n'auront plus de catégorie.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>