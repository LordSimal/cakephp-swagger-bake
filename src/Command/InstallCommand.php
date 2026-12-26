<?php
declare(strict_types=1);

namespace SwaggerBake\Command;

use Cake\Command\Command;
use Cake\Console\CommandFactoryInterface;
use Cake\Console\ConsoleOptionParser;
use SwaggerBake\Lib\Exception\InstallException;
use SwaggerBake\Lib\Service\InstallerService;

class InstallCommand extends Command
{
    /**
     * @param \SwaggerBake\Lib\Service\InstallerService $service InstallerService
     * @param \Cake\Console\CommandFactoryInterface|null $factory Creates further commands
     */
    public function __construct(
        private readonly InstallerService $service,
        ?CommandFactoryInterface $factory = null,
    ) {
        parent::__construct($factory);
    }

    /**
     * @param \Cake\Console\ConsoleOptionParser $parser ConsoleOptionParser
     * @return \Cake\Console\ConsoleOptionParser
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->setDescription('SwaggerBake Installer');

        return $parser;
    }

    /**
     * @inheritDoc
     */
    public function execute(): void
    {
        $this->io->hr();
        $this->io->out('| SwaggerBake Install');
        $this->io->hr();

        $continue = $this->io->ask(
            'If your API exists in a plugin or you have some other non-standard setup, please follow ' .
            'the manual installation steps. Do you want to continue?',
            'Y',
        );

        if (strtoupper($continue) !== 'Y') {
            $this->io->out('Exiting install');
            $this->abort();
        }

        $path = $this->io->ask('What is your APIs path prefix e.g. `/` or `/api`?');

        $installComplete = $skipErrors = false;
        do {
            try {
                $installComplete = $this->service->install($path, $skipErrors);
            } catch (InstallException $e) {
                if ($e->getQuestion() === null) {
                    $this->io->out('<error>' . $e->getMessage() . '</error>');
                    $this->abort();
                }
                $skipErrors = strtoupper($this->io->ask($e->getQuestion(), 'Y')) === 'Y';
            }
        } while ($installComplete != true);

        $this->io->out('Just a few more steps:');
        $this->io->out('1. Load the swagger_bake.php config in your config/bootstrap.');
        $this->io->out('2. Add a route in your config/routes.php to the SwaggerBake controller.');

        $this->io->success('Installation Complete!');
    }
}
