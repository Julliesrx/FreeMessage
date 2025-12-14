<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commentaires - FreeMessage</title>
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
        .comment-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .comment-card:hover {
            transform: translateY(-5px);
        }
        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .action-btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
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
                        <a class="nav-link active" href="/admin/commentaires"><i class="bi bi-chat-dots"></i> Commentaires</a>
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

    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white fw-bold">
                    <i class="bi bi-chat-dots"></i> Gestion des commentaires
                </h1>
                <p class="text-white-50">Modérez les commentaires de la communauté</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group" role="group">
                    <button class="btn btn-light" onclick="filtrerCommentaires('all')">
                        Tous
                    </button>
                    <button class="btn btn-light active" onclick="filtrerCommentaires('pending')">
                        En attente
                    </button>
                    <button class="btn btn-light" onclick="filtrerCommentaires('published')">
                        Publiés
                    </button>
                    <button class="btn btn-light" onclick="filtrerCommentaires('rejected')">
                        Refusés
                    </button>
                </div>
            </div>
        </div>

        <?php if (empty($comments)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Aucun commentaire à afficher
            </div>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment-card comment-item" data-status="<?= htmlspecialchars($comment['status']) ?>">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="mb-1">
                                <i class="bi bi-person-circle"></i> 
                                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                            </h6>
                            <small class="text-muted">
                                Sur la photo : "<?= htmlspecialchars(substr($comment['post_description'], 0, 50)) ?>..."
                            </small>
                        </div>
                        <span class="badge badge-status bg-<?= $comment['status'] === 'pending' ? 'warning' : ($comment['status'] === 'published' ? 'success' : 'danger') ?>">
                            <?php
                            switch($comment['status']) {
                                case 'pending': echo '⏳ En attente'; break;
                                case 'published': echo '✅ Publié'; break;
                                case 'rejected': echo '❌ Refusé'; break;
                            }
                            ?>
                        </span>
                    </div>

                    <div class="alert alert-light mb-3">
                        <p class="mb-0"><?= htmlspecialchars($comment['content']) ?></p>
                    </div>

                    <small class="text-muted d-block mb-3">
                        <i class="bi bi-clock"></i> <?= date('d/m/Y à H:i', strtotime($comment['created_at'])) ?>
                    </small>

                    <div class="d-flex gap-2">
                        <?php if ($comment['status'] === 'pending'): ?>
                            <form method="POST" action="/admin/commentaires/<?= $comment['id_comment'] ?>/valider">
                                <button type="submit" class="btn btn-success action-btn">
                                    <i class="bi bi-check-circle"></i> Valider
                                </button>
                            </form>
                            <form method="POST" action="/admin/commentaires/<?= $comment['id_comment'] ?>/refuser">
                                <button type="submit" class="btn btn-warning action-btn">
                                    <i class="bi bi-x-circle"></i> Refuser
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <form method="POST" 
                              action="/admin/commentaires/<?= $comment['id_comment'] ?>/supprimer" 
                              onsubmit="return confirm('Supprimer ce commentaire définitivement ?')">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-outline-danger action-btn">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filtrerCommentaires(status) {
            const comments = document.querySelectorAll('.comment-item');
            comments.forEach(comment => {
                if (status === 'all' || comment.dataset.status === status) {
                    comment.style.display = 'block';
                } else {
                    comment.style.display = 'none';
                }
            });
            
            document.querySelectorAll('.btn-group button').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Afficher seulement les pending au départ
        window.addEventListener('load', () => {
            filtrerCommentaires('pending');
        });
    </script>
</body>
</html>