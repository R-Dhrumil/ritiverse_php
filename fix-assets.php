<?php
/**
 * RiTiVerse — Emergency Asset Restoration & Diagnostic Utility
 * Fixes broken image rewrites caused by accidental SPA / index.html uploads
 */

header('Content-Type: text/html; charset=UTF-8');

$root_dir = __DIR__;
$assets_dir = $root_dir . '/assets';
$repo_assets_dir = dirname($root_dir) . '/repositories/ritiverse/assets';
if (!is_dir($repo_assets_dir)) {
    $repo_assets_dir = $root_dir . '/../repositories/ritiverse/assets';
}

$actions_taken = [];

// 1. Remove rogue index.html from root if it exists
$rogue_root_index = $root_dir . '/index.html';
if (file_exists($rogue_root_index)) {
    $content = file_get_contents($rogue_root_index);
    if (strpos($content, 'Luxury Hair') !== false || strpos($content, 'scroll-smooth') !== false || filesize($rogue_root_index) < 5000) {
        if (@unlink($rogue_root_index)) {
            $actions_taken[] = "✓ Deleted rogue SPA index.html from public_html root.";
        } else {
            $actions_taken[] = "⚠ Could not delete public_html/index.html (Check file permissions).";
        }
    }
}

// 2. Remove rogue index.html from /assets/ if it exists
$rogue_assets_index = $assets_dir . '/index.html';
if (file_exists($rogue_assets_index)) {
    if (@unlink($rogue_assets_index)) {
        $actions_taken[] = "✓ Deleted rogue index.html from public_html/assets/.";
    }
}

// 3. Create or restore proper assets/.htaccess to prevent rewrites
$assets_htaccess = $assets_dir . '/.htaccess';
$clean_assets_htaccess = <<<EOT
# RiTiVerse Asset Protection
<IfModule mod_rewrite.c>
  RewriteEngine Off
</IfModule>
Options -Indexes
DirectoryIndex disabled

<IfModule mod_mime.c>
  AddType image/webp .webp
  AddType image/png .png
  AddType image/jpeg .jpg .jpeg
  AddType image/svg+xml .svg
  AddType image/x-icon .ico
</IfModule>
EOT;

if (!file_exists($assets_htaccess) || strpos(@file_get_contents($assets_htaccess), 'RewriteEngine Off') === false) {
    if (@file_put_contents($assets_htaccess, $clean_assets_htaccess)) {
        $actions_taken[] = "✓ Created protective assets/.htaccess (disabled rewrite engine in /assets/).";
    }
}

// 4. Copy missing assets from repository if available
if (is_dir($repo_assets_dir)) {
    $files = scandir($repo_assets_dir);
    $copied = 0;
    foreach ($files as $f) {
        if ($f === '.' || $f === '..') continue;
        $src_file = $repo_assets_dir . '/' . $f;
        $dst_file = $assets_dir . '/' . $f;
        if (is_file($src_file) && (!file_exists($dst_file) || filesize($dst_file) !== filesize($src_file))) {
            if (@copy($src_file, $dst_file)) {
                $copied++;
            }
        }
    }
    if ($copied > 0) {
        $actions_taken[] = "✓ Copied {$copied} missing/outdated asset(s) from repository to public_html/assets/.";
    }
}

// 5. Restore root .htaccess from repository if corrupted
$repo_htaccess = dirname($root_dir) . '/repositories/ritiverse/.htaccess';
if (file_exists($repo_htaccess) && file_exists($root_dir . '/.htaccess')) {
    $cur_ht = file_get_contents($root_dir . '/.htaccess');
    if (strpos($cur_ht, 'DirectoryIndex index.php') === false) {
        @copy($repo_htaccess, $root_dir . '/.htaccess');
        $actions_taken[] = "✓ Restored master production .htaccess from repository.";
    }
}

// 6. Check status of critical RiTiVerse assets
$critical_assets = [
    'logo-nav.webp' => 'Navbar Brand Logo',
    'logo.png' => 'Master Brand Logo',
    'card_web_apps.webp' => 'Website Development Card',
    'card_cloud_devops.webp' => 'Application Development Card',
    'card_cloud_ai.webp' => 'Mobile App Card',
    'card_ai_agents.webp' => 'CRM Platform Card',
    'card_software_apis.webp' => 'ERP System Card',
    'featured-work.webp' => 'Custom Software Card',
    'favicon-48x48.png' => 'Google Search Favicon',
    'favicon.ico' => 'Root Favicon'
];

$results = [];
foreach ($critical_assets as $file => $label) {
    $path = $assets_dir . '/' . $file;
    $exists = file_exists($path);
    $size = $exists ? filesize($path) : 0;
    $results[] = [
        'file' => $file,
        'label' => $label,
        'exists' => $exists,
        'size' => $size,
        'status' => ($exists && $size > 500) ? 'OK' : 'MISSING'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RiTiVerse Asset Health & Restoration</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #FAF7EE; color: #1A1209; padding: 40px 20px; line-height: 1.6; }
    .container { max-width: 800px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2DACC; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    h1 { color: #F86800; margin-top: 0; font-size: 24px; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    .alert-success { background: #D1FAE5; color: #065F46; border: 1px solid #10B981; }
    .alert-info { background: #E0F2FE; color: #0369A1; border: 1px solid #38BDF8; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
    th, td { padding: 10px 14px; border-bottom: 1px solid #E2DACC; text-align: left; }
    th { background: #FAF7EE; font-weight: 600; }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; }
    .badge-ok { background: #D1FAE5; color: #065F46; }
    .badge-missing { background: #FEE2E2; color: #B91C1C; }
    .btn { display: inline-block; background: #F86800; color: #FFFFFF; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; margin-top: 20px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>RiTiVerse Asset Diagnostic &amp; Restoration Tool</h1>

    <?php if (!empty($actions_taken)): ?>
      <div class="alert alert-success">
        <strong>Actions Performed:</strong><br>
        <?php foreach ($actions_taken as $act): ?>
          <?= htmlspecialchars($act) ?><br>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No conflicting files or missing files detected on this run.</div>
    <?php endif; ?>

    <h3>Critical Asset Status</h3>
    <table>
      <thead>
        <tr>
          <th>Asset</th>
          <th>Description</th>
          <th>Size</th>
          <th>Status</th>
          <th>Preview</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $r): ?>
          <tr>
            <td><code>assets/<?= htmlspecialchars($r['file']) ?></code></td>
            <td><?= htmlspecialchars($r['label']) ?></td>
            <td><?= $r['exists'] ? number_format($r['size'] / 1024, 1) . ' KB' : '—' ?></td>
            <td><span class="badge <?= $r['status'] === 'OK' ? 'badge-ok' : 'badge-missing' ?>"><?= $r['status'] ?></span></td>
            <td>
              <?php if ($r['status'] === 'OK'): ?>
                <img src="assets/<?= htmlspecialchars($r['file']) ?>" style="height: 24px; max-width: 48px; object-fit: contain;">
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <a href="/" class="btn">← Return to Homepage</a>
  </div>
</body>
</html>
