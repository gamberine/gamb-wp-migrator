<?php
/**
 * Execute the actual generated, standalone installer before any WordPress or DB access.
 */
$root = dirname(__DIR__);
$dir = __DIR__ . '/runtime/installer-' . bin2hex(random_bytes(6));
if (!mkdir($dir, 0700, true)) {
    throw new RuntimeException('Não foi possível criar o diretório da fixture.');
}
if (!defined('ABSPATH')) {
    define('ABSPATH', $dir . '/');
    define('GambWPMigrator____PATH', $root);
    require $root . '/src/Utils/AbstractAutoloader.php';
    require $root . '/src/Utils/Autoloader.php';
    \GambWPMigrator\Utils\Autoloader::register();
}
define('GambWPMigrator_PRO_SSDIR_PATH_TMP', $dir);
require_once $root . '/classes/entities/class.global.entity.php';

// Substitute only package data. The production generator, template, and embedded boot classes are real.
final class GAMB_WP_MIGRATOR_Package
{
    public string $StorePath = GambWPMigrator_PRO_SSDIR_PATH_TMP;
    public object $Archive;
    public object $build_progress;

    public function __construct(string $name, int $mode, private string $hash)
    {
        $this->Archive = (object) ['File' => $name];
        $this->build_progress = (object) ['current_build_mode' => $mode];
    }

    public function getPackageHash(): string
    {
        return $this->hash;
    }

    public function getSecondaryPackageHash(): string
    {
        return 'fixture-secondary-hash';
    }
}

function checkInstaller(bool $result, string $message): void
{
    if (!$result) {
        throw new RuntimeException($message);
    }
}

function buildInstaller(GAMB_WP_MIGRATOR_Package $package, string $basename): string
{
    $class = new ReflectionClass(GAMB_WP_MIGRATOR_Installer::class);
    $installer = $class->newInstanceWithoutConstructor();
    $class->getProperty('File')->setValue($installer, $basename . '.php');
    $class->getProperty('Package')->setValue($installer, $package);
    checkInstaller($class->getMethod('create_enhanced_installer')->invoke($installer) === true, 'Falha ao gerar o instalador.');
    return GambWPMigrator_PRO_SSDIR_PATH_TMP . '/' . $basename . '.php.bak';
}

function runInstaller(string $installer): string
{
    $entrypoint = <<<'CODE'
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/installer.php';
$_SERVER['SCRIPT_NAME'] = '/installer.php';
$_SERVER['PHP_SELF'] = '/installer.php';
require $argv[1];
CODE;
    $process = proc_open(
        [PHP_BINARY, '-d', 'display_errors=1', '-r', $entrypoint, '--', $installer],
        [0 => ['pipe', 'r'], 1 => ['file', $installer . '.out', 'w'], 2 => ['file', $installer . '.err', 'w']],
        $pipes
    );
    checkInstaller(is_resource($process), 'Não foi possível executar o instalador em um processo separado.');
    fclose($pipes[0]);
    $exit = proc_close($process);
    $output = file_get_contents($installer . '.out');
    $error = file_get_contents($installer . '.err');
    checkInstaller($exit === 0 && stripos($output, 'fatal error') === false, 'Falha na execução: ' . $error . "\n" . $output);
    return $output;
}

try {
    $readVersion = static function (string $file, string $pattern): string {
        checkInstaller(preg_match($pattern, file_get_contents($file), $parts) === 1, 'Versão ausente em ' . basename($file));
        return $parts[1];
    };

    $version = $readVersion($root . '/define.php', "/define\\('GambWPMigrator_PRO_VERSION',\\s*'([^']+)'\\)/");
    checkInstaller(
        $version === $readVersion($root . '/gamb-wp-migrator.php', '/Version:\s*(\S+)/'),
        'O cabeçalho do plugin deve ter a mesma versão do descritor.'
    );
    foreach (['main.installer.php', 'api/router.php'] as $entrypoint) {
        checkInstaller(
            $version === $readVersion($root . '/installer/dup-installer/' . $entrypoint, "/define\\('DUPX_VERSION',\\s*'([^']+)'\\)/"),
            'O instalador interno deve usar a versão gravada no descritor do pacote: ' . $entrypoint
        );
    }
    define('GambWPMigrator_PRO_VERSION', $version);

    $hash = 'abcdefg-21033000';
    foreach ([
        'zip' => GAMB_WP_MIGRATOR_Archive_Build_Mode::ZipArchive,
        'daf' => GAMB_WP_MIGRATOR_Archive_Build_Mode::DupArchive,
    ] as $extension => $mode) {
        $name = 'fixture_abcdefg12345_20261221033000_archive.' . $extension;
        $path = $dir . '/' . $name;
        file_put_contents($path, 'synthetic fixture');
        $installer = buildInstaller(new GAMB_WP_MIGRATOR_Package($name, $mode, $hash), $extension . '-missing');
        $mismatch = buildInstaller(new GAMB_WP_MIGRATOR_Package($name, $mode, 'xxxxxxx-21033000'), $extension . '-mismatch');
        checkInstaller(strpos(runInstaller($mismatch), 'Installer and archive mismatch detected') !== false, 'O instalador deve recusar um arquivo de outro pacote: ' . $extension);
        unlink($path);
        checkInstaller(strpos(runInstaller($installer), 'Archive not found!') !== false, 'O instalador deve abrir o diagnóstico sem falhar: ' . $extension);
    }

    echo "Instaladores ZIP e DAF executados: par incorreto e arquivo ausente tratados sem erro fatal; versões coerentes.\n";
} finally {
    foreach (new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    ) as $entry) {
        if ($entry->isDir()) {
            rmdir($entry->getPathname());
        } else {
            unlink($entry->getPathname());
        }
    }
    rmdir($dir);
}
