<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Crud extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:crud {name : The name of the model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a CRUD for an API, including migration, model, controller, and Form Request';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name   = ucfirst($this->argument('name'));

        // Crear la migración
        Artisan::call('make:migration', [
            'name' => 'create_' . Str::plural($this->nameMigration($name)) . '_table',
            '--path'=>'database\\migrations',
        ]);

        // Crear el modelo
        Artisan::call('make:model', [
            'name' => $name ,
        ]);

        // Crear el Form Request Store
        Artisan::call('make:request', [
            'name' =>$name .'\\'.'Store'. $name  . 'Request',
        ]);

        // Crear el Form Request Update
        Artisan::call('make:request', [
            'name' =>$name .'\\'.'Update'. $name  . 'Request',
        ]);

        // Crear el controlador
        Artisan::call('make:controller', [
            'name' => 'Api\\' . $name . 'Controller',
            '--api' => true,
            '--model' => $name ,
        ]);


        $this->addCustomLogicToController($name);
        $this->addSoftDeletes($name);
        $this->info("CRUD de '$name' generado con éxito!");
    }

    private function addCustomLogicToController($name)
    {
        $controllerContent = file_get_contents(app_path('Http/Controllers/Api/') . $name . 'Controller.php');
        $controllerContent = $this->setLogic($name, $controllerContent);

        file_put_contents(app_path('Http/Controllers/Api/') . $name . 'Controller.php', $controllerContent);

        $this->info("$name Controller with custom CRUD methods generated successfully.");
    }

    private function setLogic($name, $controllerContent){
        $logic = $this->logic($name);

        for ($i=0; $i <count($logic) ; $i++) {
            $pos = strpos($controllerContent, "//");
            if ($pos !== false) {
                $controllerContent = substr_replace($controllerContent, $logic[$i], $pos, 2);
            }
        }

        $importRequest = "\nuse App\\Http\\Requests\\". $name ."\\Store". $name  . "Request;\nuse App\\Http\\Requests\\". $name ."\\Update". $name  . "Request;";

        $controllerContent = str_replace(
            "use Illuminate\\Http\\Request;",
            "use Illuminate\\Http\\Request;".$importRequest,
            $controllerContent
        );

        $controllerContent = str_replace(
            "public function store(Request \$request)",
            "public function store(Store". $name  . "Request \$request)",
            $controllerContent
        );

        $controllerContent = str_replace(
            "public function update(Request \$request, $name \$".lcfirst($name).")",
            "public function update(Update". $name  . "Request \$request, $name \$".lcfirst($name).")",
            $controllerContent
        );

        return $controllerContent;

    }

    private function logic($name )
    {
        $var = lcfirst($name);
        $index = "\$per_page = request('per_page') ?: 10;
        \$direction = request('direction') ?: 'ASC';
        \$sort_by = request('sort_by') ?: 'name';

        \$result = ".$name ."::query()
            ->when(request()->has('filter'), function (\$query) {
                return \$query->where('name', 'like', '%' . request('filter') . '%');
            })
            ->when(empty(request('sort_by')), function (\$query) {
                \$query->orderBy('name', 'ASC');
            })
            ->when(!empty(request('sort_by')), function (\$query) use (\$sort_by, \$direction) {
                \$query->orderBy(\$sort_by, \$direction);
            });

        return new GenericListCollection(\$result->paginate(\$per_page));";

        $store = "\$". $var ." = ".$name ."::create(\$request->all());
        return response()->json(new GenericListResource(\$".$var."), 201);";

        $show = "return new GenericListResource(\$".$var.");";

        $update = "\$".$var."->update(\$request->all());
        return response()->json(new GenericListResource(\$".$var."), 200);";

        $destroy ="\$".$var."->delete();
        return response()->json(null, 204);";

        return [$index, $store, $show, $update, $destroy];
    }

    private function nameMigration($name)
    {
        $name_migration = preg_replace('/([a-z])([A-Z])/', '$1_$2', $name);
        $name_migration = strtolower($name_migration);
        return $name_migration;
    }

    private function addSoftDeletes($name)
    {
        $newMigrationFile = glob(database_path('migrations/*_create_' . Str::plural($this->nameMigration($name)) . '_table.php'))[0];

        $migrationContents = file_get_contents($newMigrationFile);

        $migrationContents = str_replace(
            "use Illuminate\Support\Facades\Schema;",
            "use Illuminate\Support\Facades\Schema;\nuse Illuminate\Database\Eloquent\SoftDeletes;",
            $migrationContents
        );

        $migrationContents = str_replace(
            "\$table->timestamps();",
            "\$table->timestamps();
            \$table->softDeletes();",
            $migrationContents
        );

        file_put_contents($newMigrationFile, $migrationContents);
    }

}
