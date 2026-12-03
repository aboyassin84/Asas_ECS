<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\User;
use App\Support\Permissions\PermissionRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConvertLegacyPermissions extends Command
{
    protected $signature = 'permissions:convert-legacy
                            {--dry-run : عرض النتيجة بدون حفظ}
                            {--prune : حذف صفوف الصلاحيات القديمة بعد التحويل}';

    protected $description = 'يحوّل صلاحيات النظام القديم لصلاحيات الشاشات (عرض/إضافة/تعديل) مثل الموارد البشرية';

    public function handle(PermissionRegistry $registry): int
    {
        $stored = $registry->storedPermissions();
        foreach ($stored as $name => $attributes) {
            if (! $this->option('dry-run')) {
                Permission::updateOrCreate(['name' => $name], $attributes);
            }
        }

        $ids = Permission::whereIn('name', array_keys($stored))->pluck('id', 'name');
        $legacyRows = Permission::whereNotIn('name', array_keys($stored))->pluck('name', 'id');
        $config = config('permission_modules');
        $baseline = [
            'correspondence.view', 'correspondence.print',
            'memos.view', 'memos.create',
            'chat.view', 'chat.create', 'chat.update',
        ];

        $unknown = [];
        $summary = [];

        User::with('permissions')->chunkById(100, function ($users) use ($registry, $config, $ids, $legacyRows, $baseline, &$unknown, &$summary) {
            foreach ($users as $user) {
                $old = $user->permissions->pluck('name')->all();
                $grant = [];

                foreach ($baseline as $name) {
                    if (isset($ids[$name])) {
                        $grant[$name] = true;
                    }
                }

                foreach ($old as $name) {
                    if (isset($ids[$name])) {
                        $grant[$name] = true;
                    }
                }

                foreach ($registry->modules() as $module => $definition) {
                    foreach ($definition['legacy'] ?? [] as $legacyName => $actions) {
                        if (in_array($legacyName, $old, true)) {
                            foreach ((array) $actions as $action) {
                                if ($effective = $registry->effectiveAction($module, $action)) {
                                    $grant[PermissionRegistry::abilityName($module, $effective)] = true;
                                }
                            }
                        }
                    }

                    if (array_intersect($definition['convert_from'] ?? [], $old)) {
                        $grant[PermissionRegistry::abilityName($module, 'view')] = true;
                    }
                }

                foreach ($config['contextual'] as $legacyName => $action) {
                    if (! in_array($legacyName, $old, true)) {
                        continue;
                    }
                    foreach (array_keys($registry->modules()) as $module) {
                        if (isset($grant[PermissionRegistry::abilityName($module, 'view')])
                            && in_array($action, $registry->actionsFor($module), true)) {
                            $grant[PermissionRegistry::abilityName($module, $action)] = true;
                        }
                    }
                }

                $known = array_merge(
                    array_keys($ids->all()),
                    $registry->legacyNames(),
                    array_keys($config['group_aliases'] ?? []),
                    array_keys($config['contextual'] ?? []),
                );
                $userUnknown = [];
                foreach ($old as $name) {
                    if (! in_array($name, $known, true) && ! $this->isConvertSource($name, $registry)) {
                        $unknown[$name] = ($unknown[$name] ?? 0) + 1;
                        $userUnknown[] = $name;
                    }
                }

                $newIds = collect(array_keys($grant))->map(fn ($name) => $ids[$name] ?? null)->filter()->values()->all();
                $summary[] = [$user->id, $user->name, count($old), count($newIds)];

                if (! $this->option('dry-run')) {
                    $keepLegacy = $user->permissions
                        ->whereIn('id', $legacyRows->keys())
                        ->filter(fn ($p) => ! $this->option('prune') || in_array($p->name, $userUnknown, true))
                        ->pluck('id')->all();
                    $user->permissions()->sync(array_merge($newIds, $keepLegacy));
                    $user->forgetPermissionCache();
                }
            }
        });

        $this->table(['#', 'المستخدم', 'صلاحيات قديمة', 'صلاحيات جديدة'], $summary);

        if ($unknown) {
            $this->warn('صلاحيات قديمة غير معروفة (اتسابت):');
            $this->table(['الاسم', 'عدد المستخدمين'], collect($unknown)->map(fn ($c, $n) => [$n, $c])->values()->all());
        }

        if ($this->option('prune') && ! $this->option('dry-run')) {
            $removable = $legacyRows->reject(fn ($name) => isset($unknown[$name]));
            DB::table('permission_user')->whereIn('permission_id', $removable->keys())->delete();
            Permission::whereIn('id', $removable->keys())->delete();
            $this->info('اتحذف ' . $removable->count() . ' صف صلاحيات قديمة.');
        }

        $this->info($this->option('dry-run') ? 'تجربة فقط، ماحفظتش حاجة.' : 'تم التحويل.');

        return self::SUCCESS;
    }

    private function isConvertSource(string $name, PermissionRegistry $registry): bool
    {
        foreach ($registry->modules() as $definition) {
            if (in_array($name, $definition['convert_from'] ?? [], true)) {
                return true;
            }
        }

        return false;
    }
}
