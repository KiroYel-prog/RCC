<?php
/**
 * Patches DomPDF to work without GD extension
 * Run during build phase
 */

$files = [
    __DIR__ . '/vendor/dompdf/dompdf/lib/Cpdf.php',
    __DIR__ . '/vendor/dompdf/php-svg-lib/src/Svg/Surface/CPdf.php',
    __DIR__ . '/vendor/dompdf/dompdf/src/Helpers.php',
    __DIR__ . '/vendor/dompdf/dompdf/src/Renderer/AbstractRenderer.php',
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "Skipping (not found): $file\n";
        continue;
    }

    $content = file_get_contents($file);

    if (str_contains($content, 'GD not available - skip')) {
        echo "✓ Already patched: $file\n";
        continue;
    }

    // Replace throw new Exception for GD checks
    $patched = preg_replace(
        '/throw new \\\\Exception\("The PHP GD extension is required[^"]*"\);/',
        '/* GD not available - skip */ return false;',
        $content
    );

    // Replace trigger_error for GD checks
    $patched = preg_replace(
        '/trigger_error\("The PHP GD extension is required[^"]*",\s*E_ERROR\);/',
        '/* GD not available - skip */',
        $patched
    );

    if ($patched !== $content) {
        file_put_contents($file, $patched);
        echo "✓ Patched: $file\n";
    } else {
        echo "⚠ No pattern matched: $file\n";
    }
}

echo "Done.\n";
