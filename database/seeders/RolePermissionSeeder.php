<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Holiday;

use App\Models\Duration;

use App\Models\AppointmentType;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = array_merge(
            $this->getPermissionFromModule('users'),
            $this->getPermissionFromModule('roles'),
            $this->getPermissionFromModule('clients'),
            $this->getPermissionFromModule('status'),
            $this->getPermissionFromModule('collection'),
            $this->getPermissionFromModule('installmentTypes'),
            $this->getPermissionFromModule('installmentPlans'),
            $this->getPermissionFromModule('profiles'),
            $this->getPermissionFromModule('credits'),
            $this->getPermissionFromModule('creditsInstallments'),
            $this->getPermissionFromModule('documents'),
            $this->getPermissionFromModule('payments'),
            $this->getPermissionFromModule('collectionManagement'),
            $this->getPermissionFromModule('dashboard'),
            $this->getPermissionFromModule('earnings'),
            $this->getPermissionFromModule('portfolio'),
            $this->getPermissionFromModule('collectionBoxes'),
            $this->getPermissionFromModule('paymentHistory'),
            $this->getPermissionFromModule('transactionHistory'),
            $this->getPermissionFromModule('defaulters'),
            $this->getPermissionFromModule('informconfClients'),
            $this->getPermissionFromModule('salaryTypes'),
            $this->getPermissionFromModule('salaries'),
            $this->getPermissionFromModule('salaryMovements'),
            $this->getPermissionFromModule('salaryPayments'),
            [
                $this->getPermissionArray('Configurar calendarios', 'calendars', 'config'),
            ]
        );

        // El índice único real es (name, guard_name). MySQL ignora este argumento,
        // pero PostgreSQL exige que coincida con un índice único existente.
        Permission::upsert($permissions, ['name', 'guard_name']);

        // ponytail: `history` se separó en paymentHistory + transactionHistory.
        // Se borra el viejo para que no quede un módulo muerto en el ABM de roles;
        // los roles que lo tenían quedan sin acceso hasta reasignarlo a mano.
        Permission::where('module', 'history')->delete();

        $roles = [
            $this->getRoleArray('admin', 'Administrador'),
            $this->getRoleArray('cobranza', 'Cobranza'),
            $this->getRoleArray('supervisor', 'Supervisor'),
        ];

        Role::upsert($roles, ['name', 'guard_name']);

        $allPermissions = Permission::all();
        $adminRole = Role::where('name', 'admin')->first();

        // ponytail: supervisor = solo lectura de cobranza + listar cobradores para el filtro.
        // Ampliar módulos aquí si necesita ver más pantallas.
        $supervisorRole = Role::where('name', 'supervisor')->first();
        $supervisorRole->syncPermissions(
            $allPermissions->filter(fn($p) => in_array($p->module, ['collectionManagement', 'collection', 'users']))
        );
        // $excludedPermissions = ['roles.create', 'roles.update', 'roles.delete'];
        $excludedPermissions = [];
        $allPermissionWithoutRoles = $allPermissions->reject(function ($permission) use ($excludedPermissions) {
            return in_array($permission->name, $excludedPermissions);
        });

        $adminRole->syncPermissions($allPermissionWithoutRoles);
        $cobranzaRole = Role::where('name', 'cobranza')->first();
        $cobranzaRole->syncPermissions($allPermissions);
    }



    private function getPermissionArray(string $description, string $module, string $action, ?string $attribute = ''): array
    {
        $name = "$module.$action";
        if ($attribute !== '') {
            $name .= ".$attribute";
        }
        return [
            'name' => $name,
            'module' => $module,
            'description' => $description,
            'guard_name' => 'web',
        ];
    }

    private function getRoleArray(string $name, string $full_name): array
    {
        return [
            'name' => $name,
            'full_name' => $full_name,
            'guard_name' => 'web',
        ];
    }

    /**
     * Retorna el array de permisos para CRUD y Atributos
     *
     * @param Model $model
     * @param string $module
     * @return array
     */
    private function getPermissionFromModule(string $module): array
    {
        $permissions = [];
        $moduleName = ucwords($module);

        $permissions[] = $this->getPermissionArray("Crear $moduleName", $module, 'create');
        $permissions[] = $this->getPermissionArray("Ver $moduleName", $module, 'read');
        $permissions[] = $this->getPermissionArray("Ver Listado $moduleName", $module, 'list');
        $permissions[] = $this->getPermissionArray("Actualizar $moduleName", $module, 'update');
        $permissions[] = $this->getPermissionArray("Eliminar $moduleName", $module, 'delete');

        return $permissions;
    }
}
