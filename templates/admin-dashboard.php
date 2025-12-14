<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - FreeMessage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .dashboard-container {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-icon.pending {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .stat-icon.comments {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .quick-action-btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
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
                        <a class="nav-link" href="/admin/categories"><i class="bi bi-tags"></i> Catégories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="container dashboard-container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white fw-bold">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </h1>
                <p class="text-white-50">Bienvenue dans votre espace d'administration</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon pending">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h3 class="fw-bold"><?= count($photos_pending) ?></h3>
                    <p class="text-muted mb-0">Photos en attente</p>
                    <?php if (count($photos_pending) > 0): ?>
                        <a href="/admin/photos" class="btn btn-sm btn-outline-danger mt-2">
                            Modérer maintenant
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon comments">
                        <i class="bi bi-chat-left-quote"></i>
                    </div>
                    <h3 class="fw-bold"><?= count($comments_pending) ?></h3>
                    <p class="text-muted mb-0">Commentaires en attente</p>
                    <?php if (count($comments_pending) > 0): ?>
                        <a href="/admin/commentaires" class="btn btn-sm btn-outline-primary mt-2">
                            Modérer maintenant
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="stat-card">
                    <h4 class="fw-bold mb-4">
                        <i class="bi bi-lightning-charge"></i> Actions rapides
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="/admin/photos" class="btn btn-primary-custom quick-action-btn w-100">
                                <i class="bi bi-images"></i> Gérer les photos
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="/admin/commentaires" class="btn btn-primary-custom quick-action-btn w-100">
                                <i class="bi bi-chat-dots"></i> Commentaires
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="/admin/users" class="btn btn-primary-custom quick-action-btn w-100">
                                <i class="bi bi-people"></i> Utilisateurs
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="/admin/categories" class="btn btn-primary-custom quick-action-btn w-100">
                                <i class="bi bi-tags"></i> Catégories
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>