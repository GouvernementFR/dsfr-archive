<?php

declare(strict_types=1);

namespace App\Release;

use Composer\Autoload\ClassLoader;
use Symfony\Component\Filesystem\Path;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

/** Select a complete DSFR package before Symfony compiles or loads its container. */
final class DsfrRelease
{
    private static ?string $loadedPackage = null;

    private function __construct(
        public readonly string $version,
        public readonly string $packageDir,
    ) {}

    public static function resolve(string $projectDir, array $context, ?Request $request = null): self
    {
        $environment = $context['APP_ENV'] ?? 'dev';
        $localAllowed = in_array($environment, ['dev', 'test'], true);
        $version = $context['DSFR_VERSION'] ?? '';

        if ($request !== null) {
            // HTTP selection never depends on a previous request or a global symlink.
            $version = $context['DSFR_DEFAULT_VERSION'] ?? '';
            if (preg_match('~^/dsfr-twig/([^/]+)/(?:story|component)(?:/|$)~', $request->getPathInfo(), $matches)) {
                $version = rawurldecode($matches[1]);
            }
        }

        if ($version === '') {
            $version = $localAllowed ? 'local' : ($context['DSFR_DEFAULT_VERSION'] ?? '');
        }

        if ($version === 'local' && $localAllowed) {
            $packageDir = realpath($projectDir.'/../../dsfr-twig');
            if ($packageDir !== false && is_dir($packageDir.'/impl/Dsfr')) {
                return new self('local', $packageDir);
            }
        }

        // Only installed releases may be selected in preprod/prod.
        // A minor line (2.0) and a full release (2.0.0, 2.0.0-alpha.3.4) are both valid folder names.
        if (!is_string($version) || !preg_match('/\A[0-9]+\.[0-9]+(?:\.[0-9]+(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?)?\z/', $version)) {
            throw new NotFoundHttpException('DSFR version unavailable. Use an installed release version.');
        }

        $directory = $context['DSFR_RELEASES_DIR'] ?? '';
        $directory = $directory !== '' ? $directory : $projectDir.'/releases';
        if (!Path::isAbsolute($directory)) {
            $directory = $projectDir.'/'.$directory;
        }
        $root = realpath($directory);
        $releaseDir = $root === false ? false : realpath($root.'/'.$version);
        if ($releaseDir === false || $releaseDir === $root || !Path::isBasePath($root, $releaseDir) || !is_file($releaseDir.'/manifest.json')) {
            throw new NotFoundHttpException(sprintf('DSFR version "%s" is not installed.', $version));
        }

        try {
            $contents = @file_get_contents($releaseDir.'/manifest.json');
            if (!is_string($contents)) {
                throw new \RuntimeException(sprintf('Unable to read DSFR release manifest "%s".', $releaseDir.'/manifest.json'));
            }
            $manifest = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException|\RuntimeException|\ErrorException $exception) {
            throw new ServiceUnavailableHttpException(null, 'Invalid DSFR release manifest.', $exception);
        }

        if (!is_array($manifest)) {
            throw new ServiceUnavailableHttpException(null, 'Invalid DSFR release manifest.');
        }

        $packageDir = $releaseDir;
        if (!self::acceptsManifestVersion($version, $manifest['version'] ?? null) || ($manifest['renderer-format'] ?? null) !== 1
            || !is_dir($packageDir.'/impl/Dsfr') || !is_dir($packageDir.'/src/Extension')
            || !is_dir($packageDir.'/translations') || !is_file($packageDir.'/composer.json')) {
            throw new ServiceUnavailableHttpException(null, 'Incomplete or incompatible DSFR release.');
        }

        return new self($version, $packageDir);
    }

    public function registerAutoloader(): void
    {
        if (self::$loadedPackage === $this->packageDir) {
            return;
        }

        // Different releases use identical PHP class names. They must not coexist
        // in a persistent worker or in an OPcache preload script.
        $dsfrAlreadyLoaded = false;
        foreach (get_declared_classes() as $class) {
            $dsfrAlreadyLoaded = $dsfrAlreadyLoaded || str_starts_with($class, 'Dsfr\\');
        }
        if (self::$loadedPackage !== null || $dsfrAlreadyLoaded) {
            throw new \LogicException('DSFR releases require a fresh PHP request (PHP-FPM/classic mode), without preloaded DSFR classes.');
        }

        // A separate loader also works when the application's Composer loader is authoritative.
        $loader = new ClassLoader();
        $loader->setPsr4('Dsfr\\Twig\\', $this->packageDir.'/src');
        $loader->setPsr4('Dsfr\\', $this->packageDir.'/impl/Dsfr');
        $loader->register(prepend: true);
        self::$loadedPackage = $this->packageDir;
    }

    /** A folder named 2.0 serves a manifest version 2.0 or 2.0.x, including a prerelease and build metadata. */
    private static function acceptsManifestVersion(string $requested, mixed $packaged): bool
    {
        if (!is_string($packaged)) {
            return false;
        }
        if ($packaged === $requested) {
            return true;
        }
        if (!preg_match('/\A[0-9]+\.[0-9]+\z/', $requested)) {
            return false;
        }

        return preg_match('/\A'.preg_quote($requested, '/').'\.[0-9]+(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?\z/', $packaged) === 1;
    }
}
