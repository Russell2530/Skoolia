<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->role,   fn($q) => $q->where('role', $request->role))
            ->when($request->search, fn($q) => $q->where('name','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%"))
            ->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create() { return view('admin.users.create'); }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name'           => ['required','string','max:100'],
            'email'          => ['required','email','unique:users,email'],
            'password'       => ['required', Password::min(8)->letters()->numbers()],
            'role'           => ['required','in:admin,guru,siswa'],
            'phone'          => ['nullable','string','max:20'],
            'nip'            => ['nullable','string','max:30','unique:users,nip'],
            'nis'            => ['nullable','string','max:20','unique:users,nis'],
            'kelas'          => ['nullable','string','max:20'],
            'mata_pelajaran' => ['nullable','string','max:100'],
        ]);
        $v['password'] = Hash::make($v['password']);
        $v['is_active'] = true;
        User::create($v);
        return redirect()->route('admin.users.index')->with('success', "Akun {$v['name']} berhasil dibuat.");
    }

    public function edit(User $user) { return view('admin.users.edit', compact('user')); }

    public function update(Request $request, User $user)
    {
        $v = $request->validate([
            'name'           => ['required','string','max:100'],
            'email'          => ['required','email',"unique:users,email,{$user->id}"],
            'role'           => ['required','in:admin,guru,siswa'],
            'phone'          => ['nullable','string','max:20'],
            'nip'            => ['nullable','string','max:30',"unique:users,nip,{$user->id}"],
            'nis'            => ['nullable','string','max:20',"unique:users,nis,{$user->id}"],
            'kelas'          => ['nullable','string','max:20'],
            'mata_pelajaran' => ['nullable','string','max:100'],
        ]);
        if ($request->filled('password')) {
            $request->validate(['password' => [Password::min(8)->letters()->numbers()]]);
            $v['password'] = Hash::make($request->password);
        }
        $user->update($v);
        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->withErrors(['error' => 'Tidak bisa hapus akun sendiri.']);
        $user->delete();
        return back()->with('success', "Akun {$user->name} dihapus.");
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$user->name} {$status}.");
    }
}