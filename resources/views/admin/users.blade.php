@extends('layouts.pcm')

@section('title', 'User Management')
@section('page_title', 'User Management')
@section('page_subtitle', 'Manage users, teams and categories')

@section('content')

<div class="tabs">
    <div class="tab-nav">
        <a href="{{ route('users.index') }}" class="tab-btn active">All Members</a>
        <a href="#" onclick="switchTab('tab-add-user')" class="tab-btn">Create User</a>
        <a href="#" onclick="switchTab('tab-categories')" class="tab-btn">User Categories</a>
    </div>

    <div id="tab-members" class="tab-pane active">
        <div class="card">
            <div class="card-title">Registered Members</div>
            <div class="card-subtitle">All users in the system and their current roles</div>
            <div class="table-wrap">
                <table class="pcm-table">
                    <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Category</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td><code style="background:rgba(255,255,255,.06);padding:2px 7px;border-radius:6px;font-size:12px;">{{ $member->username }}</code></td>
                            <td>{{ $member->email ?? '—' }}</td>
                            <td>{{ $member->userCategory->name ?? '—' }}</td>
                            <td><span class="badge {{ $member->role === 'super-admin' ? 'badge-purple' : ($member->role === 'manager' ? 'badge-info' : 'badge-gray') }}">{{ $member->role }}</span></td>
                            <td><span class="badge {{ $member->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ $member->status }}</span></td>
                            <td>
                                @if($member->id !== $user->id)
                                    <form action="{{ route('admin.user.toggle', $member->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-xs {{ $member->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                            {{ $member->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size:11px;color:var(--text-muted);">You</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:30px;">No members found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="tab-add-user" class="tab-pane">
        <div class="grid-2">
            @if(auth()->user()->role === 'super-admin')
            <div class="card">
                <div class="card-title">Create Manager / Admin</div>
                <div class="card-subtitle">Super-Admin can directly assign these top-level roles.</div>
                <form action="{{ route('admin.user.store') }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Email (Optional)</label><input type="email" name="email" class="form-control"></div>
                    <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required></div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="manager">Manager</option>
                            <option value="super-admin">Super Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Create User</button>
                </form>
            </div>
            @endif

            <div class="card">
                <div class="card-title">Create Team Member</div>
                <div class="card-subtitle">Assign a user category to auto-assign cashier/salesman roles.</div>
                <form action="{{ route('manager.team.store') }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Email (Optional)</label><input type="email" name="email" class="form-control"></div>
                    <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="form-group">
                        <label class="form-label">User Category</label>
                        <select name="user_category_id" class="form-control" required>
                            <option value="">Select a category</option>
                            @foreach($userCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Register Member</button>
                </form>
            </div>
        </div>
    </div>

    <div id="tab-categories" class="tab-pane">
        <div class="grid-2">
            <div class="card">
                <div class="card-title">Create User Category</div>
                <div class="card-subtitle">Group users by department and set their system role.</div>
                <form action="{{ auth()->user()->role === 'super-admin' ? route('admin.category.store') : route('manager.user-category.store') }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Category Name</label><input type="text" name="name" class="form-control" placeholder="e.g. Sales Team" required></div>
                    <div class="form-group">
                        <label class="form-label">Default Role</label>
                        <select name="role" class="form-control" required>
                            @if(auth()->user()->role === 'super-admin')
                                <option value="manager">Manager</option>
                            @endif
                            <option value="cashier" selected>Cashier</option>
                            <option value="sales-man">Salesman</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </form>
            </div>
            <div class="card">
                <div class="card-title">User Categories</div>
                <div class="card-subtitle">Currently defined department groups and their access profiles.</div>
                <div class="table-wrap">
                    <table class="pcm-table">
                        <thead><tr><th>Name</th><th>Role</th><th>Access</th><th>Members</th><th></th></tr></thead>
                        <tbody>
                        @forelse($userCategories as $cat)
                            <tr>
                                <td><strong>{{ $cat->name }}</strong></td>
                                <td>
                                    <form action="{{ route('manager.category.role.update', $cat->id) }}" method="POST" style="display:flex;gap:8px;align-items:center;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-control" style="min-width:140px;">
                                            @if(auth()->user()->role === 'super-admin')
                                                <option value="manager" {{ $cat->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                            @endif
                                            <option value="cashier" {{ $cat->role === 'cashier' ? 'selected' : '' }}>Cashier</option>
                                            <option value="sales-man" {{ $cat->role === 'sales-man' ? 'selected' : '' }}>Salesman</option>
                                        </select>
                                        <button type="submit" class="btn btn-xs btn-outline">Save</button>
                                    </form>
                                </td>
                                <td>
                                    @php
                                        $description = match($cat->role) {
                                            'manager' => 'Manage teams, categories, and product operations.',
                                            'cashier' => 'View sales reports, product listings, and edit registered products.',
                                            'sales-man' => 'Access POS activities, purchase history, and sales monitoring.',
                                            default => 'Standard role access.',
                                        };
                                    @endphp
                                    <span style="color:var(--text-muted);font-size:13px;">{{ $description }}</span>
                                </td>
                                <td>{{ $cat->users_count }}</td>
                                <td>
                                    <form action="{{ route('admin.category.destroy', $cat->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">No categories yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function switchTab(id){
    document.querySelectorAll('.tab-pane').forEach(n=>n.classList.remove('active'));
    const el = document.getElementById(id);
    if(el) el.classList.add('active');
}
</script>
@endsection
