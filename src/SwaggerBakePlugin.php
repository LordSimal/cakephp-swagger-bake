<?php
declare(strict_types=1);

namespace SwaggerBake;

use Cake\Console\CommandCollection;
use Cake\Container\ContainerInterface;
use Cake\Core\BasePlugin;
use Cake\Core\PluginApplicationInterface;
use SwaggerBake\Command\BakeCommand;
use SwaggerBake\Command\InstallCommand;
use SwaggerBake\Command\ModelCommand;
use SwaggerBake\Command\RouteCommand;
use SwaggerBake\Lib\ExtensionLoader;
use SwaggerBake\Lib\Service\InstallerService;
use SwaggerBake\Lib\Service\OpenApiBakerService;
use SwaggerBake\Lib\Service\OpenApiControllerService;

class SwaggerBakePlugin extends BasePlugin
{
    protected bool $routesEnabled = false;

    protected bool $middlewareEnabled = false;

    /**
     * @inheritDoc
     */
    public function bootstrap(PluginApplicationInterface $app): void
    {
        ExtensionLoader::load();
    }

    /**
     * @inheritDoc
     */
    public function console(CommandCollection $commands): CommandCollection
    {
        $commands->add('swagger routes', RouteCommand::class);
        $commands->add('swagger bake', BakeCommand::class);
        $commands->add('swagger models', ModelCommand::class);
        $commands->add('swagger install', InstallCommand::class);

        return $commands;
    }

    /**
     * @inheritDoc
     */
    public function services(ContainerInterface $container): void
    {
        parent::services($container);

        $container->add(OpenApiControllerService::class);

        if (PHP_SAPI === 'cli') {
            $container->add(OpenApiBakerService::class);
            $container->add(InstallerService::class);

            $container
                ->add(BakeCommand::class)
                ->addArgument(OpenApiBakerService::class);

            $container
                ->add(InstallCommand::class)
                ->addArgument(InstallerService::class);
        }
    }
}
