<?php

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function readDirectory(string $directory, string $relativePath = ''): array
{
    $names = scandir($directory);

    if ($names === false) {
        throw new RuntimeException("No se pudo leer el directorio: $directory");
    }

    $entries = [];

    foreach ($names as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }

        $absolutePath = $directory . DIRECTORY_SEPARATOR . $name;

        if (is_link($absolutePath)) {
            continue;
        }

        $path = $relativePath === '' ? $name : $relativePath . '/' . $name;
        $isDirectory = is_dir($absolutePath);

        $entries[] = [
            'name' => $name,
            'path' => $path,
            'isDirectory' => $isDirectory,
            'children' => $isDirectory ? readDirectory($absolutePath, $path) : [],
        ];
    }

    usort($entries, static function (array $first, array $second): int {
        if ($first['isDirectory'] !== $second['isDirectory']) {
            return $first['isDirectory'] ? -1 : 1;
        }

        return strnatcasecmp($first['name'], $second['name']);
    });

    return $entries;
}

function countEntries(array $entries): array
{
    $fileCount = 0;
    $directoryCount = 0;

    foreach ($entries as $entry) {
        if ($entry['isDirectory']) {
            $directoryCount++;
            [$childFiles, $childDirectories] = countEntries($entry['children']);
            $fileCount += $childFiles;
            $directoryCount += $childDirectories;
        } else {
            $fileCount++;
        }
    }

    return [$fileCount, $directoryCount];
}

function renderEntries(array $entries): void
{
    foreach ($entries as $entry) {
        $name = escapeHtml($entry['name']);
        $path = escapeHtml($entry['path']);

        if ($entry['isDirectory']) {
            $itemCount = count($entry['children']);
            $label = $itemCount === 1 ? 'elemento' : 'elementos';

            echo '<li class="tree-item folder" data-search="' . $path . '">';
            echo '<details>';
            echo '<summary><span class="entry-name">' . $name . '</span>';
            echo '<span class="entry-meta">Carpeta · ' . $itemCount . ' ' . $label . '</span></summary>';
            echo '<ul class="tree-list">';
            renderEntries($entry['children']);
            echo '</ul>';
            echo '</details>';
            echo '</li>';
            continue;
        }

        $href = implode('/', array_map('rawurlencode', explode('/', $entry['path'])));
        $extension = pathinfo($entry['name'], PATHINFO_EXTENSION);
        $fileType = $extension === '' ? 'Archivo' : strtoupper($extension);

        echo '<li class="tree-item file" data-search="' . $path . '">';
        echo '<a class="file-link" href="/' . escapeHtml($href) . '">';
        echo '<span class="entry-name">' . $name . '</span>';
        echo '<span class="entry-meta">' . escapeHtml($fileType) . '</span>';
        echo '</a>';
        echo '</li>';
    }
}

$tree = readDirectory(__DIR__);
[$fileCount, $directoryCount] = countEntries($tree);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101a2b">
    <title>Explora la unidad · UD2</title>
    <link rel="stylesheet" href="/styles/style.css?v=<?= filemtime(__DIR__ . '/styles/style.css') ?>">
</head>

<body>
    <header class="hero">
        <div class="hero-content">
            <p class="eyebrow">DWCS <span>／</span> UNIDAD 2</p>
            <h1>Explora la unidad</h1>
            <p class="hero-description">Ejercicios, ejemplos y recursos del proyecto, organizados en un solo lugar.</p>
        </div>
        <div class="hero-mark" aria-hidden="true">02</div>
    </header>

    <main>
        <section class="explorer" aria-labelledby="explorer-title">
            <div class="toolbar">
                <label class="search-label" for="tree-search">Buscar en el proyecto</label>
                <input id="tree-search" type="search" placeholder="Prueba con «ejercicio» o «login.php»" autocomplete="off">
                <div class="project-stats">
                    <span id="visible-count" aria-live="polite"><?= $fileCount ?> archivos</span>
                    <span><?= $directoryCount ?> carpetas</span>
                </div>
            </div>

            <div class="section-heading">
                <div>
                    <p class="eyebrow">ÍNDICE DEL PROYECTO</p>
                    <h2 id="explorer-title">Contenido</h2>
                </div>
                <button class="toggle-button" id="toggle-folders" type="button">Expandir carpetas</button>
            </div>

            <ul class="tree-list root-list">
                <?php renderEntries($tree); ?>
            </ul>
            <p class="empty-state" id="empty-state" hidden>No hay archivos o carpetas que coincidan con la búsqueda.</p>
        </section>
    </main>

    <footer>Unidad didáctica 2 <span>·</span> Desarrollo web en contorno servidor</footer>

    <script>
        const searchInput = document.querySelector('#tree-search');
        const treeItems = [...document.querySelectorAll('.tree-item')];
        const visibleCount = document.querySelector('#visible-count');
        const emptyState = document.querySelector('#empty-state');
        const toggleButton = document.querySelector('#toggle-folders');
        const folders = [...document.querySelectorAll('.folder details')];
        const totalFiles = <?= $fileCount ?>;

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase();

            for (const item of [...treeItems].reverse()) {
                const childList = item.querySelector(':scope > details > .tree-list');
                const hasVisibleChild = childList && [...childList.children].some(child => !child.hidden);
                const matches = item.dataset.search.toLocaleLowerCase().includes(query);

                item.hidden = query !== '' && !matches && !hasVisibleChild;

                if (query !== '' && hasVisibleChild) {
                    item.querySelector(':scope > details').open = true;
                }
            }

            const matches = document.querySelectorAll('.tree-item.file:not([hidden])').length;
            visibleCount.textContent = query === ''
                ? `${totalFiles} archivos`
                : `${matches} de ${totalFiles} archivos`;
            emptyState.hidden = matches !== 0;
        });

        toggleButton.addEventListener('click', () => {
            const expand = folders.some(folder => !folder.open);
            folders.forEach(folder => {
                if (!folder.closest('.tree-item').hidden) {
                    folder.open = expand;
                }
            });
            toggleButton.textContent = expand ? 'Plegar carpetas' : 'Expandir carpetas';
        });
    </script>
</body>

</html>
