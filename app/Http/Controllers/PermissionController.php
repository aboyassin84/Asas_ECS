<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Support\Permissions\PermissionRegistry;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function __construct(private PermissionRegistry $registry)
    {
    }

    public function index()
    {
        $actor = auth()->user();
        $isAdmin = PermissionRegistry::isSuperAdmin($actor);

        $ids = Permission::pluck('id', 'name');
        $grantable = $this->grantableIds($actor);

        $groups = [];
        foreach ($this->registry->modules() as $module => $definition) {
            $cells = [];
            foreach ($this->registry->actionsFor($module) as $action) {
                $id = $ids[PermissionRegistry::abilityName($module, $action)] ?? null;
                if ($id !== null) {
                    $cells[$action] = ['id' => $id, 'locked' => ! $isAdmin && ! in_array($id, $grantable, true)];
                }
            }

            if ($cells) {
                $groups[$definition['group']][] = ['key' => $module, 'label' => $definition['label'], 'cells' => $cells];
            }
        }

        $users = User::where('status', 'active')
            ->when(! $isAdmin, fn ($q) => $q->where('role', '!=', 'admin'))
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'status']);

        return view('permissions', [
            'groups' => $groups,
            'groupIcons' => $this->registry->groups(),
            'actions' => $this->registry->actionLabels(),
            'specials' => [],
            'users' => $users,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function getUserPermissions(User $user)
    {
        if (PermissionRegistry::isSuperAdmin($user) && ! PermissionRegistry::isSuperAdmin(auth()->user())) {
            return response()->json(['success' => false, 'message' => 'لا يمكنك عرض صلاحيات المدير.'], 403);
        }

        return response()->json([
            'success' => true,
            'is_admin' => PermissionRegistry::isSuperAdmin($user),
            'permissions' => $user->permissions()->pluck('permissions.id')->map(fn ($id) => (int) $id)->all(),
        ]);
    }

    public function updateUserPermissions(Request $request, User $user)
    {
        $actor = auth()->user();

        if (PermissionRegistry::isSuperAdmin($user) && ! PermissionRegistry::isSuperAdmin($actor)) {
            return response()->json(['success' => false, 'message' => 'لا يمكنك تعديل صلاحيات المدير.'], 403);
        }

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $submitted = array_values(array_unique(array_map('intval', $request->input('permissions', []))));

        if (PermissionRegistry::isSuperAdmin($actor)) {
            $final = $submitted;
        } else {
            $grantable = $this->grantableIds($actor);
            $kept = $user->permissions()->pluck('permissions.id')->map(fn ($id) => (int) $id)
                ->reject(fn ($id) => in_array($id, $grantable, true))
                ->all();
            $final = array_values(array_unique(array_merge(array_intersect($submitted, $grantable), $kept)));
        }

        $user->permissions()->sync($final);
        $user->forgetPermissionCache();

        if ($user->id === $actor->id) {
            $actor->forgetPermissionCache();
        }

        return response()->json(['success' => true, 'message' => 'تم تحديث صلاحيات المستخدم بنجاح.']);
    }

    /** @return int[] */
    private function grantableIds(User $actor): array
    {
        if (PermissionRegistry::isSuperAdmin($actor)) {
            return Permission::pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        return $actor->permissions->pluck('id')->map(fn ($id) => (int) $id)->all();
    }
}
