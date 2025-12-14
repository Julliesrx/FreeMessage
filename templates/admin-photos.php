<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des photos - FreeMessage</title>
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
        
        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.15);
        }
        
        .photo-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .photo-info {
            padding: 1.5rem;
        }
        
        .badge-status {
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        
        .badge-pending {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .badge-published {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .badge-rejected {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .action-btn {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        
        @media (max-width: 768px) {
            .photo-card img {
                height: 200px;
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
                        <a class="nav-link active" href="/admin/photos"><i class="bi bi-images"></i> Photos</a>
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

    <!-- Content -->
    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white fw-bold">
                    <i class="bi bi-images"></i> Gestion des photos
                </h1>
                <p class="text-white-50">Modérez les photos publiées par les utilisateurs</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group" role="group">
                    <button class="btn btn-light" onclick="filtrerParStatus('all')">
                        <i class="bi bi-grid"></i> Toutes
                    </button>
                    <button class="btn btn-light" onclick="filtrerParStatus('pending')">
                        <i class="bi bi-hourglass"></i> En attente
                    </button>
                    <button class="btn btn-light" onclick="filtrerParStatus('published')">
                        <i class="bi bi-check-circle"></i> Publiées
                    </button>
                    <button class="btn btn-light" onclick="filtrerParStatus('rejected')">
                        <i class="bi bi-x-circle"></i> Refusées
                    </button>
                </div>
            </div>
        </div>

        <!-- Photos Grid -->
        <div class="row">
            <?php if (empty($photos)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Aucune photo à afficher
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($photos as $photo): ?>
                    <div class="col-lg-4 col-md-6 photo-item" data-status="<?= htmlspecialchars($photo['status']) ?>">
                        <div class="photo-card">
                            <img src="/assets/uploads/<?= htmlspecialchars($photo['image_url']) ?>" 
                                 alt="Photo" 
                                 onerror="this.src='https://via.placeholder.com/400x250?text=Image+manquante'">
                            
                            <div class="photo-info">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-status badge-<?= htmlspecialchars($photo['status']) ?>">
                                        <?php
                                        switch($photo['status']) {
                                            case 'pending': echo '⏳ En attente'; break;
                                            case 'published': echo '✅ Publiée'; break;
                                            case 'rejected': echo '❌ Refusée'; break;
                                        }
                                        ?>
                                    </span>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> <?= htmlspecialchars($photo['username']) ?>
                                    </small>
                                </div>
                                
                                <p class="mb-2">
                                    <strong><?= htmlspecialchars($photo['description']) ?></strong>
                                </p>
                                
                                <?php if ($photo['category_name']): ?>
                                    <p class="mb-2">
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-tag"></i> <?= htmlspecialchars($photo['category_name']) ?>
                                        </span>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($photo['location']): ?>
                                    <p class="text-muted small mb-3">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($photo['location']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($photo['admin_feedback']): ?>
                                    <div class="alert alert-warning py-2 small">
                                        <strong>Raison du refus :</strong><br>
                                        <?= htmlspecialchars($photo['admin_feedback']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Actions -->
                                <div class="d-flex gap-2 flex-wrap">
                                    <?php if ($photo['status'] === 'pending'): ?>
                                        <form method="POST" action="/admin/photos/<?= $photo['id_post'] ?>/valider" class="flex-grow-1">
                                            <button type="submit" class="btn btn-success action-btn w-100">
                                                <i class="bi bi-check-circle"></i> Valider
                                            </button>
                                        </form>
                                        
                                        <button class="btn btn-danger action-btn flex-grow-1" 
                                                onclick="ouvrirModaleRefus(<?= $photo['id_post'] ?>)">
                                            <i class="bi bi-x-circle"></i> Refuser
                                        </button>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="/admin/photos/<?= $photo['id_post'] ?>/supprimer" 
                                          onsubmit="return confirm('Supprimer définitivement cette photo ?')">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-outline-danger action-btn">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modale de refus -->
    <div class="modal fade" id="modaleRefus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle"></i> Refuser la photo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="formRefus">
                    <div class="modal-body">
                        <p class="mb-3">
                            Vous devez expliquer à l'utilisateur pourquoi sa photo est refusée. 
                            Soyez bienveillant et pédagogique.
                        </p>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Raison du refus *</label>
                            <textarea class="form-control" 
                                      name="raison" 
                                      rows="4" 
                                      required 
                                      placeholder="Exemple : Votre photo est floue. Essayez de stabiliser votre appareil et de prendre la photo en plein jour pour un meilleur résultat."></textarea>
                        </div>
                        <div class="alert alert-info small mb-0">
                            <i class="bi bi-lightbulb"></i> 
                            <strong>Conseil :</strong> Expliquez ce qui ne va pas ET donnez des conseils pour améliorer la prochaine photo.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Refuser la photo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ouvrir la modale de refus
        function ouvrirModaleRefus(photoId) {
            const modal = new bootstrap.Modal(document.getElementById('modaleRefus'));
            const form = document.getElementById('formRefus');
            form.action = `/admin/photos/${photoId}/refuser`;
            modal.show();
        }
        
        // Filtrer les photos par statut
        function filtrerParStatus(status) {
            const photos = document.querySelectorAll('.photo-item');
            photos.forEach(photo => {
                if (status === 'all' || photo.dataset.status === status) {
                    photo.style.display = 'block';
                    // Animation d'apparition
                    photo.style.opacity = '0';
                    setTimeout(() => {
                        photo.style.transition = 'opacity 0.3s';
                        photo.style.opacity = '1';
                    }, 10);
                } else {
                    photo.style.display = 'none';
                }
            });
            
            // Mettre à jour le bouton actif
            document.querySelectorAll('.btn-group button').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
    </script>
</body>
</html>