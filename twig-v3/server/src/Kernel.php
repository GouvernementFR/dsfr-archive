<?php

namespace App;

use App\Release\DsfrRelease;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait {
        getCacheDir as private getBaseCacheDir;
    }

    public function __construct(string $environment, bool $debug, private readonly DsfrRelease $release)
    {
        $release->registerAutoloader();
        parent::__construct($environment, $debug);
    }

    public function getCacheDir(): string
    {
        return $this->getBaseCacheDir().'/'.$this->release->version;
    }

    public function getBuildDir(): string
    {
        return isset($_SERVER['APP_BUILD_DIR'])
            ? $_SERVER['APP_BUILD_DIR'].'/'.$this->environment.'/'.$this->release->version
            : $this->getCacheDir();
    }

    protected function getContainerClass(): string
    {
        return parent::getContainerClass().'_'.substr(hash('sha256', $this->release->packageDir), 0, 16);
    }

    protected function getKernelParameters(): array
    {
        return parent::getKernelParameters() + [
            'dsfr.version' => $this->release->version,
            'dsfr.package_dir' => $this->release->packageDir,
        ];
    }
}
