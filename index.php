<?php
// Importa o arquivo da API
require_once __DIR__ . '/countries.php';

$countryData = null;
$error = null;

// Quando o formulário for enviado
if (isset($_GET['country']) && !empty($_GET['country'])) {
    [$countryData, $error] = getCountryData($_GET['country']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca de Países</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🌍 Busca de Países</h1>

    <form method="GET" class="search-form">
        <input type="text" name="country" placeholder="Digite o nome do país" value="<?php echo htmlspecialchars($_GET['country'] ?? ''); ?>" required>
        <button type="submit">Buscar</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php elseif ($countryData): ?>
        <div class="country-card">
            <h2><?php echo htmlspecialchars($countryData['name']['common']); ?></h2>
            <div class="country-info">
                <p><strong>Oficial:</strong> <?php echo htmlspecialchars($countryData['name']['official']); ?></p>
                <p><strong>Capital:</strong> <?php echo htmlspecialchars(implode(', ', $countryData['capital'] ?? ['N/A'])); ?></p>
                <p><strong>Região:</strong> <?php echo htmlspecialchars($countryData['region']); ?></p>
                <p><strong>População:</strong> <?php echo number_format($countryData['population'], 0, ',', '.'); ?></p>
                <p><strong>Idiomas:</strong>
                    <?php echo htmlspecialchars(implode(', ', $countryData['languages'] ?? ['N/A'])); ?>
                </p>
                <p><strong>Moeda:</strong>
                    <?php
                    if (!empty($countryData['currencies'])) {
                        foreach ($countryData['currencies'] as $code => $info) {
                            echo htmlspecialchars("$info[name] ($code)");
                        }
                    } else {
                        echo "N/A";
                    }
                    ?>
                </p>
            </div>
            <img src="<?php echo htmlspecialchars($countryData['flags']['png']); ?>" alt="Bandeira de <?php echo htmlspecialchars($countryData['name']['common']); ?>">
        </div>
    <?php endif; ?>
</body>
</html>
