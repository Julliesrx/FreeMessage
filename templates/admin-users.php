<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - FreeMessage</title>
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
        .user-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .badge-role {
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .action-btn {
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .action-btn:hover {
            transform: scale(1.05);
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
                        <a class="nav-link active" href="/admin/users"><i class="bi bi-people"></i> Utilisateurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/categories"><i class="bi bi-tags"></i> Catégories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white fw-bold">
                    <i class="bi bi-people"></i> Gestion des utilisateurs
                </h1>
                <p class="text-white-50">Gérez les membres de votre communauté</p>
            </div>
        </div>

        <div class="user-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom d'utilisateur</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Inscrit le</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id_user'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($user['username']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge badge-role <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                        <?= $user['role'] === 'admin' ? '👑 Admin' : '👤 User' ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <form method="POST" 
                                              action="/admin/users/<?= $user['id_user'] ?>/bannir" 
                                              onsubmit="return confirm('⚠️ Bannir <?= htmlspecialchars($user['username']) ?> ? Cette action supprimera toutes ses photos et commentaires.')">
                                            <button type="submit" class="btn btn-danger btn-sm action-btn">
                                                <i class="bi bi-ban"></i> Bannir
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Protégé</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle"></i> 
            <strong>Note :</strong> Bannir un utilisateur supprimera définitivement toutes ses publications, commentaires, likes et dislikes.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>