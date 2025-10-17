<?php
// login.php
require_once 'includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Buscar empresa por email
    $sql = "SELECT * FROM empresas WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $empresa = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($empresa && password_verify($password, $empresa['password'])) {
        $_SESSION['empresa_id'] = $empresa['id'];
        $_SESSION['empresa_nombre'] = $empresa['nombre'];
        $_SESSION['empresa_email'] = $empresa['email'];
        
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Email o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Generador de Facturas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h1>Generador de Facturas</h1>
            <p>Inicia sesión en tu cuenta</p>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="admin@miempresa.com" required>
                </div>
                
                <div class="form-group">
                    <label>Contraseña:</label>
                    <input type="password" name="password" value="password" required>
                </div>
                
                <button type="submit">Entrar</button>
            </form>
            
            <div class="login-info">
                <p><strong>Datos de prueba:</strong></p>
                <p>Email: admin@miempresa.com</p>
                <p>Password: password</p>
            </div>
        </div>
    </div>
</body>
</html>