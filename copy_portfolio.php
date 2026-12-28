<?php

// One-time local import for the IT 110 Laravel portfolio. Run beside artisan.
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function stopImport(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

if (!is_file(__DIR__.'/artisan') || !is_file(__DIR__.'/vendor/autoload.php')) {
    stopImport('Place this script in the Portfolio folder beside artisan. Install Composer dependencies if missing.');
}
if (PHP_VERSION_ID < 80401 || !extension_loaded('pdo_sqlite') || !extension_loaded('pdo_pgsql')) {
    stopImport('Use PHP 8.4.1 or newer with both pdo_sqlite and pdo_pgsql enabled. Run php --ini to find the settings file.');
}
$file = __DIR__.'/database/database.sqlite';
if (!is_file($file) || !is_readable($file) || filesize($file) === 0) {
    stopImport('Missing or empty database/database.sqlite. Use your original project copy.');
}

// Only known application columns. Leave sessions, remember tokens, caches, jobs
// and password-reset tokens out of the new database.
$tables = [
    'users' => 'id, name, email, email_verified_at, password, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at',
    'portfolio_owners' => 'id, user_id',
    'projects' => 'id, title, description, category, project_url, created_at, updated_at, image',
    'messages' => 'id, name, email, message, read_at, created_at, updated_at, subject',
    'passkeys' => 'id, user_id, name, credential_id, credential, last_used_at, created_at, updated_at',
];

$phase = 'loading Laravel';
$pg = null;
try {
    require __DIR__.'/vendor/autoload.php';
    $app = require __DIR__.'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $config = $app->make('config');
    if ($config->get('database.default') !== 'pgsql'
        || $config->get('database.connections.pgsql.database') !== 'portfolio_db'
        || !in_array($config->get('database.connections.pgsql.host'), ['127.0.0.1', 'localhost', '::1'], true)
        || $config->get('database.connections.pgsql.url')) {
        stopImport('Expected local pgsql database portfolio_db. Check .env, remove DB_URL, then run php artisan config:clear.');
    }
    $phase = 'opening the source in read-only mode';
    $sqlite = new PDO('sqlite:'.$file, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        Pdo\Sqlite::ATTR_OPEN_FLAGS => Pdo\Sqlite::OPEN_READONLY,
    ]);
    $sqlite->exec('PRAGMA query_only = ON');
    $sqlite->beginTransaction();
    $phase = 'checking the owner in SQLite';
    $ownerCount = $sqlite->query('SELECT COUNT(*) FROM portfolio_owners o JOIN users u ON u.id = o.user_id WHERE o.id = 1')->fetchColumn();
    if ((int)$ownerCount !== 1) {
        stopImport('No linked owner in SQLite. Check that you chose the correct project folder.');
    }
    $phase = 'connecting to local PostgreSQL';
    $pg = $app->make('db')->connection('pgsql')->getPdo();
    $pg->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($pg->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'pgsql' || $pg->query('SELECT current_database()')->fetchColumn() !== 'portfolio_db') {
        stopImport('The target database must be portfolio_db on PostgreSQL.');
    }
    $phase = 'checking the new PostgreSQL tables. Run php artisan migrate first';
    $pg->beginTransaction();
    $pg->exec("SET LOCAL lock_timeout = '5s'");
    $pg->exec('LOCK TABLE public.users, public.portfolio_owners, public.projects, public.messages, public.passkeys IN EXCLUSIVE MODE');
    foreach ($tables as $table => $columns) {
        if ($pg->query("SELECT 1 FROM public.$table LIMIT 1")->fetchColumn() !== false) {
            $pg->rollBack();
            stopImport("Stopped. The target table $table already has records. No rows were imported. Use a new empty database.");
        }
    }
    $counts = [];
    foreach ($tables as $table => $columns) {
        $phase = "copying $table";
        $source = $sqlite->query("SELECT $columns FROM $table ORDER BY id");
        $markers = implode(', ', array_fill(0, count(explode(',', $columns)), '?'));
        $insert = $pg->prepare("INSERT INTO public.$table ($columns) VALUES ($markers)");
        $counts[$table] = 0;
        $maxId = 0;
        while (($record = $source->fetch(PDO::FETCH_NUM)) !== false) {
            $insert->execute($record);
            ++$counts[$table];
            $maxId = max($maxId, (int)$record[0]);
        }
        if ((int)$pg->query("SELECT count(*) FROM public.$table")->fetchColumn() !== $counts[$table]) {
            throw new RuntimeException('Count mismatch');
        }
        // Laravel creates bigserial IDs on all these tables except portfolio_owners.
        // ALTER SEQUENCE RESTART is transactional. It rolls back with the inserts.
        if ($table !== 'portfolio_owners' && $maxId > 0) {
            $phase = "setting the next ID for $table";
            $sequence = $pg->query("SELECT pg_get_serial_sequence('public.$table', 'id')")->fetchColumn();
            if ($sequence !== "public.{$table}_id_seq") {
                throw new RuntimeException('Unexpected ID sequence');
            }
            $pg->exec("ALTER SEQUENCE public.{$table}_id_seq RESTART WITH ".($maxId + 1));
        }
    }
    $phase = 'committing the transfer';
    $sqlite->commit();
    $pg->commit();
    echo 'Import complete. Your original SQLite file is unchanged.'.PHP_EOL;
    foreach ($counts as $name => $count) {
        echo "$name = $count".PHP_EOL;
    }
    echo 'Sign in with your existing portfolio email and password.'.PHP_EOL;
} catch (Throwable $error) {
    if ($pg instanceof PDO && $pg->inTransaction()) {
        $pg->rollBack();
    }
    // Keep personal data and passwords out of terminal output.
    stopImport("Import failed while $phase. Error code ".$error->getCode().'. Check your settings and migrations.');
}
