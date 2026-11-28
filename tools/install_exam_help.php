<?php
// CLI-only content migration. Uses the existing database configuration and help tables.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function examHelpArticles()
{
    $articles = require dirname(__DIR__) . '/database/seeds/exam_help_hinglish.php';
    $slugs = array_column($articles, 'slug');
    if (count(array_unique($slugs)) !== count($slugs)) {
        throw new RuntimeException('Duplicate guide slug in content seed.');
    }
    $escape = function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
    $contents = '<details><summary><strong>Saari exam training guides (00-16)</strong></summary><ol start="0">';
    foreach ($articles as $article) {
        $contents .= '<li><a href="' . $escape($article['slug']) . '">' . $escape($article['title']) . '</a></li>';
    }
    $contents .= '</ol></details>';
    foreach ($articles as $index => &$article) {
        foreach (array('title' => 180, 'slug' => 200, 'summary' => 500, 'keywords' => 500) as $field => $limit) {
            if ($article[$field] === '' || strlen($article[$field]) > $limit) {
                throw new RuntimeException('Invalid guide field: ' . $article['slug'] . '/' . $field);
            }
        }
        $nav = '<p class="help-note"><a href="../../helpcenter?category=examination">Examination Help</a>'
            . ' | <a href="exam-result-workflow">Saari guides</a>';
        if ($index > 0) {
            $nav .= ' | <a href="' . $escape($articles[$index - 1]['slug']) . '">Pichhla guide</a>';
        }
        if (isset($articles[$index + 1])) {
            $nav .= ' | <a href="' . $escape($articles[$index + 1]['slug']) . '">Agla guide</a>';
        }
        $nav .= '</p>';
        $article['content'] = $nav . ($index === 0 ? $contents : '') . $article['content'] . $nav;
        $article['roles'] = 'all';
        $article['sort_order'] = $index;
        $article['is_featured'] = $index === 0 ? 1 : 0;
        $article['is_active'] = 1;
    }
    unset($article);
    return $articles;
}

function examHelpSqlStatements($articles)
{
    // Hex literals preserve HTML/apostrophes/backslashes under either MySQL escaping mode.
    $literal = function ($value) { return 'CONVERT(0x' . bin2hex((string) $value) . ' USING utf8mb4)'; };
    $statements = array(
        "INSERT INTO help_categories (name,slug,description,icon,color,sort_order,is_active) "
        . "VALUES ('Examination','examination','Exam ka step-by-step Hinglish training','fa-graduation-cap','#168aad',5,1) "
        . "ON DUPLICATE KEY UPDATE id=help_categories.id",
        "SET @exam_help_category_id = (SELECT id FROM help_categories WHERE slug='examination')",
    );
    $fields = array('title','slug','summary','content','screen_paths','roles','keywords','sort_order','is_featured','is_active');
    foreach ($articles as $article) {
        $values = array('@exam_help_category_id');
        foreach ($fields as $field) $values[] = $literal($article[$field]);
        $updates = array('category_id=VALUES(category_id)');
        foreach ($fields as $field) {
            if ($field !== 'slug') $updates[] = $field . '=VALUES(' . $field . ')';
        }
        $updates[] = 'updated_at=CURRENT_TIMESTAMP';
        $statements[] = 'INSERT INTO help_articles (category_id,' . implode(',', $fields) . ') VALUES ('
            . implode(',', $values) . ') ON DUPLICATE KEY UPDATE ' . implode(',', $updates);
    }
    return $statements;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) return;

try {
    $apply = false;
    $dry_run = false;
    $backup_dir = '';
    $export = '';
    foreach (array_slice($argv, 1) as $argument) {
        if ($argument === '--dry-run') { $dry_run = true; continue; }
        if ($argument === '--apply') { $apply = true; continue; }
        if (strpos($argument, '--backup-dir=') === 0) { $backup_dir = substr($argument, 13); continue; }
        if (strpos($argument, '--export-sql=') === 0) { $export = substr($argument, 13); continue; }
        throw new RuntimeException('Unknown option. Use --dry-run, --apply --backup-dir=PRIVATE_FOLDER, or --export-sql=FILE.');
    }
    if ($apply && $dry_run) throw new RuntimeException('Choose --dry-run or --apply, not both.');
    $articles = examHelpArticles();
    $statements = examHelpSqlStatements($articles);
    if ($export !== '') {
        if ($apply) throw new RuntimeException('Export and apply must be separate runs.');
        $sql = "-- Exam Help & Training content only. Existing help tables and unique slug indexes required.\n"
            . "-- Re-import updates only these 17 guide slugs, preserving article IDs and training progress.\n"
            . "-- Back up help_categories/help_articles before import; custom edits to these guides will be replaced.\n"
            . "SET NAMES utf8mb4;\nSTART TRANSACTION;\n" . implode(";\n", $statements) . ";\nCOMMIT;\n";
        if (file_put_contents($export, $sql) === false) throw new RuntimeException('Cannot write SQL export.');
        echo 'Exported ' . count($articles) . ' guides to ' . $export . PHP_EOL;
        exit(0);
    }
    $root = dirname(__DIR__);
    define('BASEPATH', $root . '/system/');
    define('APPPATH', $root . '/application/');
    define('ENVIRONMENT', 'production');
    require APPPATH . 'config/database.php';
    $connection = $db[$active_group];
    if (!empty($connection['dbprefix'])) throw new RuntimeException('Prefixed help tables are not supported by this migration.');
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = new mysqli($connection['hostname'], $connection['username'], $connection['password'], $connection['database'], $connection['port']);
    $mysqli->set_charset('utf8mb4');
    foreach (array('help_categories','help_articles') as $table) {
        $status = $mysqli->query("SHOW TABLE STATUS LIKE '" . $table . "'")->fetch_assoc();
        if (!$status || strtolower($status['Engine']) !== 'innodb') throw new RuntimeException('Existing transactional help table required: ' . $table);
        $unique_slug = false;
        $indexes = $mysqli->query('SHOW INDEX FROM ' . $table)->fetch_all(MYSQLI_ASSOC);
        foreach ($indexes as $row) {
            if ((int) $row['Non_unique'] !== 0 || $row['Column_name'] !== 'slug' || (int) $row['Seq_in_index'] !== 1) continue;
            $columns = array_filter($indexes, function ($candidate) use ($row) { return $candidate['Key_name'] === $row['Key_name']; });
            if (count($columns) === 1) $unique_slug = true;
        }
        if (!$unique_slug) throw new RuntimeException('Single-column unique slug index required: ' . $table);
    }
    $category = $mysqli->query("SELECT * FROM help_categories WHERE slug='examination'")->fetch_assoc();
    if ($category && !(int) $category['is_active']) throw new RuntimeException('Examination help category is inactive. Review it in Manage Content before installing.');
    $existing = array();
    $result = $mysqli->query('SELECT * FROM help_articles');
    while ($row = $result->fetch_assoc()) $existing[$row['slug']] = $row;
    echo 'Database: ' . $connection['database'] . PHP_EOL;
    $backup_rows = array();
    foreach ($articles as $article) {
        $slug = $article['slug'];
        echo (isset($existing[$slug]) ? 'UPDATE ' : 'INSERT ') . $slug . PHP_EOL;
        if (isset($existing[$slug])) $backup_rows[] = $existing[$slug];
    }
    if (!$apply) {
        echo 'DRY RUN: no records changed. Only help_categories/help_articles are targeted.' . PHP_EOL;
        exit(0);
    }
    $private_dir = realpath($backup_dir);
    if (!$private_dir || !is_dir($private_dir) || !is_writable($private_dir)) {
        throw new RuntimeException('Create a writable private folder and pass --backup-dir=PATH.');
    }
    $normalize = function ($path) { return strtolower(str_replace('\\', '/', $path)); };
    $normalized_dir = $normalize($private_dir) . '/';
    if (strpos($normalized_dir, $normalize($root) . '/') === 0) {
        throw new RuntimeException('Backup folder must be outside the school project/web root.');
    }
    $backup_file = $private_dir . '/exam_help_before_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.json';
    $backup = array('category' => $category, 'articles' => $backup_rows, 'target_slugs' => array_column($articles, 'slug'));
    if (file_put_contents($backup_file, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), LOCK_EX) === false) {
        throw new RuntimeException('Backup failed; nothing changed.');
    }
    $mysqli->begin_transaction();
    try {
        foreach ($statements as $sql) $mysqli->query($sql);
        $mysqli->commit();
    } catch (Throwable $error) {
        $mysqli->rollback();
        throw $error;
    }
    echo 'Installed ' . count($articles) . ' guides. Backup: ' . $backup_file . PHP_EOL;
    echo 'No academic records, role permissions or training-progress records changed.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'Exam help install failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
