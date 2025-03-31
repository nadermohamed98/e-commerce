<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class ApiCreate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:api-create {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get the arguments
        $name = $this->argument('name');

        $this->generateFilesForApp($name);

        $this->info("{$name}Controller , {$name}Service, and {$name}Repository created successfully!");
    }

    /**
     * Generate files for the main app.
     */
    private function generateFilesForApp($name)
    {
        // 1. Create the Controller inside the Apis folder using Laravel's Artisan command
        Artisan::call('make:controller', ['name' => "{$name}Controller"]);

        // 2. Define paths for the ServiceImplementation and Queries files
        $serviceImplementationPath = app_path("Http/Services/{$name}Service.php");
        $queriesPath = app_path("Http/Repositories/{$name}Repository.php");

        // 3. Create the ServiceImplementation and Queries files
        $this->createFile($serviceImplementationPath, $this->getServiceTemplate($name));
        $this->createFile($queriesPath, $this->getRepositoryTemplate($name));
    }

    /**
     * Create the file and directory if it doesn't exist.
     */
    private function createFile($path, $content)
    {
        $directory = dirname($path);

        // Create the directory if it doesn't exist
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Create the file with the content
        File::put($path, $content);
    }

    /**
     * Template for the ServiceImplementation.
     */
    private function getServiceTemplate($name)
    {
        return "<?php

namespace App\Http\Services;

use App\Http\Traits\ApiResponseTrait;
use App\Http\Repositories\\{$name}Repository;

class {$name}Service
{
    use ApiResponseTrait;

    protected \${$name}Repository;

    public function __construct({$name}Repository \${$name}Repository)
    {
        \$this->{$name}Repository = \${$name}Repository;
    }

    public function pagination(\$request)
    {
        \$conditions = \$request->input('conditions', []);
        \$page = \$request->input('page', 1);
        \$limit = \$request->input('limit', 10);
        \$sort = \$request->input('sort', 'id');
        \$skip = \$request->input('skip', '');
        \$order = \$request->input('order', 'asc');

        \$result = \$this->{$name}Repository->pagination(\$conditions, \$limit, \$page, \$skip, \$sort);
        \${$name}s = \$result->toArray()['data'];
        \${$name}s = array_map(function(\${$name}){
            return [
                // return here
            ];
        },\${$name}s);

        return \${$name}s;
    }
}
";
    }

    /**
     * Template for the Queries.
     */
    private function getRepositoryTemplate($name)
    {
        return "<?php

namespace App\Http\Repositories;

use App\Http\Repositories\BaseRepository;
use App\Models\{$name};

class {$name}Repository extends BaseRepository
{
    protected const DEFAULT_CONDITIONS = [];
    protected const DEFAULT_RELATIONS = [];
    protected const SearchableFieldsAsLike = [];
    protected const SearchableFieldsAsWhereHasAndSpecial = [];

    public function __construct({$name} \${$name})
    {
        parent::__construct(\${$name});
    }
    
    public function pagination(\$conditions, \$limit, \$page, \$skip, \$sort)
    {
        \$conditions = \$this->handleConditions(\$conditions,self::DEFAULT_CONDITIONS);

        return \$this->getAllWithCond(\$conditions, self::DEFAULT_RELATIONS, \$limit, \$page, \$skip, \$sort);
    }
}
";
    }
}
