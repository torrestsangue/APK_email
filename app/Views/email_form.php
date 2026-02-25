<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Envoyer un Email</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📧 Envoyer un Email</h4>
        </div>

        <div class="card-body">

            <form method="post" action="<?= site_url('email/send') ?>">

                <div class="mb-3">
                    <label class="form-label">Destinataire (TO)</label>
                    <input type="email" name="to" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sujet</label>
                    <input type="text" name="sujet" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="contenu" class="form-control" rows="6" required></textarea>
                </div>

                <button class="btn btn-success w-100" type="submit">
                    Envoyer
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
