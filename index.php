<?php require __DIR__ . '/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siham Rahmouni | Développeuse web</title>
    <meta name="description" content="Portfolio de Siham Rahmouni, développeuse web en formation à SOLICODE Tanger.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Siham Rahmouni | Développeuse web">
    <meta property="og:description" content="Projets et parcours d’une développeuse web en formation à SOLICODE Tanger.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><circle cx='16' cy='16' r='14' fill='%23c5b6e3'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
</head>
<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <section id="accueil" class="hero">
            <div class="hero-content">
                <h1>Siham<br>Rahmouni</h1>
                <p class="hero-role">Développeuse web, en route vers le Full Stack.</p>
                <p class="hero-text">En formation à SOLICODE Tanger, après un diplôme en développement informatique. Je travaille actuellement sur deux applications web en PHP et MySQL : TrackMood Pro et CausiVue.</p>

                <div class="actions">
                    <a href="#projects" class="btn">Voir mes projets</a>
                    <a href="#contact" class="btn btn-outline">Me contacter</a>
                    <?php if (file_exists(__DIR__ . '/assets/cv.pdf')): ?>
                        <a href="assets/cv.pdf" class="btn btn-outline" download>Télécharger mon CV</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-moon" aria-hidden="true"></div>
                <img class="hero-photo" src="images/photo-detouree.png" alt="Portrait de Siham Rahmouni" width="626" height="782">
            </div>
        </section>

        <section id="projects" class="section">
            <div class="container">
                <h2>Mes projets</h2>

                <div class="projects-grid">
                    <?php foreach ($projets as $projet): ?>
                        <article class="project">
                            <div class="project-shot">
                                <?php if (file_exists(__DIR__ . '/' . $projet['image'])): ?>
                                    <img src="<?= e($projet['image']) ?>" alt="Interface de <?= e($projet['titre']) ?>" loading="lazy">
                                <?php else: ?>
                                    <span aria-hidden="true"><?= e($projet['titre']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="project-info">
                                <h3><?= e($projet['titre']) ?></h3>
                                <p class="project-type"><?= e($projet['type']) ?></p>
                                <p><?= e($projet['texte']) ?></p>

                                <div class="project-bottom">
                                    <p class="project-techs"><?= e(implode(', ', $projet['techs'])) ?></p>

                                    <?php if ($projet['code'] || $projet['demo']): ?>
                                        <div class="project-links">
                                            <?php if ($projet['demo']): ?>
                                                <a href="<?= e($projet['demo']) ?>" target="_blank" rel="noopener noreferrer">Voir le site</a>
                                            <?php endif; ?>
                                            <?php if ($projet['code']): ?>
                                                <a href="<?= e($projet['code']) ?>" target="_blank" rel="noopener noreferrer">Voir le code</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="skills" class="section section-alt">
            <div class="container split">
                <h2>Compétences</h2>

                <dl class="rows">
                    <div><dt>Front-end</dt><dd>HTML, CSS, JavaScript</dd></div>
                    <div><dt>Back-end</dt><dd>PHP, MySQL</dd></div>
                    <div><dt>Bases</dt><dd>Algorithmique</dd></div>
                    <div><dt>Outils</dt><dd>Git et GitHub</dd></div>
                </dl>
            </div>
        </section>

        <section id="parcours" class="section">
            <div class="container split">
                <h2>Parcours</h2>

                <div>
                    <h3 class="sous-titre">Formation</h3>
                    <dl class="rows">
                        <div><dt>En cours</dt><dd><strong>Développement web</strong><br>SOLICODE, Tanger</dd></div>
                        <div><dt>2024 – 2025</dt><dd><strong>Diplôme en développement informatique</strong><br>Groupe IKI</dd></div>
                        <div><dt>2022 – 2023</dt><dd><strong>Baccalauréat sciences physiques et chimie</strong><br>EL-Khawarizmi</dd></div>
                    </dl>

                    <h3 class="sous-titre">Expérience professionnelle</h3>
                    <dl class="rows">
                        <div><dt>06/2025 – 05/2026</dt><dd><strong>Opératrice de production</strong><br>Orhan Automotive, Tanger<br><span>Contrôle de la qualité des produits, respect des consignes de sécurité et travail en équipe.</span></dd></div>
                        <div><dt>07/2024 – 05/2025</dt><dd><strong>Magasinière</strong><br>Entreprise de confection<br><span>Gestion du stock, vérification des quantités et préparation des commandes.</span></dd></div>
                    </dl>

                    <h3 class="sous-titre">Engagements</h3>
                    <dl class="rows">
                        <div><dt>SOLIWAYS</dt><dd><strong>Responsable de la section communication</strong><br><span>Coordination de l'équipe, recherche de partenaires et participation à l'organisation de l'événement.</span></dd></div>
                        <div><dt>MUN</dt><dd><strong>Model United Nations</strong><br><span>Participation à trois éditions durant ma scolarité.</span></dd></div>
                    </dl>

                    <h3 class="sous-titre">Langues</h3>
                    <dl class="rows">
                        <div><dt>Arabe</dt><dd>Langue maternelle</dd></div>
                        <div><dt>Français</dt><dd>Intermédiaire</dd></div>
                        <div><dt>Anglais</dt><dd>Intermédiaire</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <section id="contact" class="section section-alt">
            <div class="container">
                <h2>Me contacter</h2>
                <p class="lead">Je suis basée à Tanger. Pour un projet ou une opportunité, écrivez-moi.</p>

                <div class="actions">
                    <?php if ($email): ?>
                        <a href="mailto:<?= e($email) ?>" class="btn">M’envoyer un email</a>
                    <?php endif; ?>
                    <?php if ($linkedin): ?>
                        <a href="<?= e($linkedin) ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    <?php endif; ?>
                    <?php if ($github): ?>
                        <a href="<?= e($github) ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">GitHub</a>
                    <?php endif; ?>
                </div>

                <?php if ($email): ?>
                    <p class="contact-email"><?= e($email) ?></p>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/script.js"></script>
    <script src="js/animations.js"></script>
</body>
</html>