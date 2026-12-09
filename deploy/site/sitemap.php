<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

function xmlEscape(string $value): string {
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

$baseUrl = 'https://cozyweb.cloud';
$database = __DIR__ . '/usr/typecho.db';

try {
    $pdo = new PDO('sqlite:' . $database, null, null, array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ));
    $rows = $pdo->query(
        "SELECT cid, slug, type, modified FROM typecho_contents " .
        "WHERE status = 'publish' AND type IN ('post', 'page') " .
        "ORDER BY modified DESC"
    )->fetchAll();

    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    echo "  <url><loc>" . xmlEscape($baseUrl . '/') . "</loc><changefreq>daily</changefreq><priority>1.0</priority></url>\n";
    foreach ($rows as $row) {
        if ($row['type'] === 'post') {
            $location = $baseUrl . '/index.php/archives/' . (int) $row['cid'] . '/';
            $priority = '0.8';
        } else {
            $location = $baseUrl . '/index.php/' . rawurlencode((string) $row['slug']) . '.html';
            $priority = '0.6';
        }
        $lastModified = gmdate('Y-m-d\TH:i:s\Z', (int) $row['modified']);
        echo "  <url><loc>" . xmlEscape($location) . "</loc><lastmod>" . $lastModified . "</lastmod><priority>" . $priority . "</priority></url>\n";
    }
    echo "</urlset>\n";
} catch (Throwable $exception) {
    http_response_code(503);
    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?><error>temporarily unavailable</error>";
}
