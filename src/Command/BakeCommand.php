<?php
declare(strict_types=1);

namespace SwaggerBake\Command;

use Cake\Command\Command;
use Cake\Console\CommandFactoryInterface;
use Cake\Console\ConsoleOptionParser;
use SwaggerBake\Lib\Exception\SwaggerBakeRunTimeException;
use SwaggerBake\Lib\Service\OpenApiBakerService;
use SwaggerBake\Lib\SwaggerFactory;

/**
 * Class BakeCommand
 *
 * @package SwaggerBake\Command
 */
class BakeCommand extends Command
{
    use CommandTrait;

    /**
     * @param \SwaggerBake\Lib\Service\OpenApiBakerService $service OpenApiBakerService
     * @param \Cake\Console\CommandFactoryInterface|null $factory Creates further commands
     */
    public function __construct(
        private readonly OpenApiBakerService $service,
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
        $parser
            ->setDescription('SwaggerBake OpenAPI JSON Generator')
            ->addOption('config', [
                'help' => 'Configuration (defaults to config/swagger_bake). Example: OtherApi.swagger_bake',
                'default' => 'swagger_bake',
            ])
            ->addOption('output', [
                'help' => 'Full path for OpenAPI json file (defaults to config value for SwaggerBake.json)',
            ]);

        return $parser;
    }

    /**
     * @inheritDoc
     */
    public function execute(): void
    {
        $this->loadConfig($this->args);
        $this->io->out('Running...');
        $swagger = (new SwaggerFactory())->create();

        /** @var string $output */
        $output = $this->args->getOption('output') ?? $swagger->getConfig()->getJson();
        try {
            $result = $this->service->bake($swagger, $output);
            $this->io->out("<success>Swagger File Created: $result</success>");

            $warnings = $this->service->getWarnings();
            if (count($warnings) > 0) {
                $this->io->out('<warning>' . count($warnings) . ' warning(s) were detected</warning>');
                foreach ($warnings as $warning) {
                    $this->io->out("<warning>$warning</warning>");
                }
            }
        } catch (SwaggerBakeRunTimeException $e) {
            $this->io->out('<error>' . $e->getMessage() . '</error>');
        }
    }
}
