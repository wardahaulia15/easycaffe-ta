<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Owner mengelola kasir & dapur untuk cafe miliknya.
 */
class StaffController extends OwnerController
{
    private const STAFF_ROLES = [User::ROLE_KASIR, User::ROLE_DAPUR];

    public function index(Request $request): View
    {
        $role = $request->query('role');
        $cafeId = $request->query('cafe_id');
        $ownedIds = $this->ownedCafeIds($request);

        $staff = User::with('cafe')
            ->whereIn('role', self::STAFF_ROLES)
            ->whereIn('cafe_id', $ownedIds)
            ->when($role && in_array($role, self::STAFF_ROLES, true), fn ($q) => $q->where('role', $role))
            ->when($cafeId && in_array((int) $cafeId, $ownedIds, true), fn ($q) => $q->where('cafe_id', $cafeId))
            ->orderBy('cafe_id')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('owner.staff.index', [
            'staff' => $staff,
            'cafes' => $this->ownedCafes($request),
            'role' => $role,
            'cafeId' => $cafeId,
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $cafes = $this->ownedCafes($request);

        if ($cafes->isEmpty()) {
            return redirect()->route('owner.cafes.create')->with('error', 'Buat cafe terlebih dahulu sebelum menambah staf.');
        }

        return view('owner.staff.form', [
            'staff' => new User(['role' => User::ROLE_KASIR, 'is_active' => true]),
            'cafes' => $cafes,
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules($request) + [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('owner.staff.index')->with('success', 'Staf berhasil ditambahkan.');
    }

    public function edit(Request $request, User $staff): View
    {
        $this->authorizeStaff($request, $staff);

        return view('owner.staff.form', [
            'staff' => $staff,
            'cafes' => $this->ownedCafes($request),
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $this->authorizeStaff($request, $staff);

        $data = $request->validate($this->rules($request) + [
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $staff->update($data);

        return redirect()->route('owner.staff.index')->with('success', 'Staf berhasil diperbarui.');
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        $this->authorizeStaff($request, $staff);

        $staff->delete();

        return redirect()->route('owner.staff.index')->with('success', 'Staf berhasil dihapus.');
    }

    /**
     * Owner hanya boleh menyentuh kasir/dapur yang bertugas di cafe miliknya.
     */
    private function authorizeStaff(Request $request, User $staff): void
    {
        abort_unless(in_array($staff->role, self::STAFF_ROLES, true), 404);
        $this->authorizeCafe($request, $staff->cafe_id ? (int) $staff->cafe_id : null);
    }

    private function rules(Request $request): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(self::STAFF_ROLES)],
            'cafe_id' => ['required', 'integer', Rule::in($this->ownedCafeIds($request))],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
