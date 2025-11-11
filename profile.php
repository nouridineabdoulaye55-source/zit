<?php
// profile.php - Page de profil utilisateur
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT * FROM agent WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email)) {
        $error = "Le nom et l'email sont obligatoires";
    } else {
        // Vérifier si l'email existe déjà pour un autre utilisateur
        $stmt = $pdo->prepare("SELECT id FROM agent WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);

        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé par un autre compte";
        } else {
            // Préparer la requête de mise à jour
            if (!empty($new_password)) {
                if ($new_password !== $confirm_password) {
                    $error = "Les nouveaux mots de passe ne correspondent pas";
                } elseif (strlen($new_password) < 6) {
                    $error = "Le mot de passe doit contenir au moins 6 caractères";
                } else {
                    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE agent SET name = ?, email = ?, adresse = ?, phone = ?, password = ? WHERE id = ?");
                    $stmt->execute([$name, $email, $adresse, $phone, $hashed, $_SESSION['user_id']]);
                    $success = "Profil mis à jour avec succès (mot de passe modifié)";
                }
            } else {
                $stmt = $pdo->prepare("UPDATE agent SET name = ?, email = ?, adresse = ?, phone = ? WHERE id = ?");
                $stmt->execute([$name, $email, $adresse, $phone, $_SESSION['user_id']]);
                $success = "Profil mis à jour avec succès";
            }

            if ($success) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;

                // Recharger les données
                $stmt = $pdo->prepare("SELECT * FROM agent WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .info-card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 20px;
        }

        .info-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #555;
            width: 150px;
        }

        .info-value {
            color: #333;
            flex: 1;
        }

        .form-section {
            margin-top: 30px;
        }

        .form-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            margin-right: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background: #efe;
            color: #2a2;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .password-section {
            background: #fff8e1;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #ffa000;
        }

        .password-section h3 {
            color: #f57c00;
            margin-bottom: 15px;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Bienvenue, <?= htmlspecialchars($user['name']) ?></h1>
            <p>Gérez vos informations personnelles</p>
        </div>

        <div class="content">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="info-card">
                <h2>Informations actuelles</h2>
                <div class="info-item">
                    <div class="info-label">Nom :</div>
                    <div class="info-value"><?= htmlspecialchars($user['name']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email :</div>
                    <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Adresse :</div>
                    <div class="info-value"><?= htmlspecialchars($user['adresse'] ?: 'Non renseignée') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Téléphone :</div>
                    <div class="info-value"><?= htmlspecialchars($user['phone'] ?: 'Non renseigné') ?></div>
                </div>
            </div>

            <div class="form-section">
                <h2>Modifier mes informations</h2>

                <form method="POST">
                    <div class="form-group">
                        <label>Nom *</label>
                        <input type="text" name="name" required value="<?= htmlspecialchars($user['name']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?= htmlspecialchars($user['adresse']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>

                    <div class="password-section">
                        <h3>Changer le mot de passe (optionnel)</h3>
                        <div class="form-group">
                            <label>Nouveau mot de passe</label>
                            <input type="password" name="new_password" placeholder="Laisser vide pour ne pas changer">
                        </div>

                        <div class="form-group">
                            <label>Confirmer le nouveau mot de passe</label>
                            <input type="password" name="confirm_password">
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        <a href="logout.php" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?')">Se déconnecter</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>