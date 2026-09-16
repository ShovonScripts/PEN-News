@extends('layouts.admin')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="font-serif text-2xl font-bold">ব্যবহারকারী ব্যবস্থাপনা</h1>
        <p class="text-xs text-[#999] mt-0.5">মোট {{ $totalUsers }} জন ব্যবহারকারী</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary flex items-center gap-1.5">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        নতুন ব্যবহারকারী
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="admin-card p-4">
        <p class="text-2xl font-bold font-serif">{{ $totalUsers }}</p>
        <p class="text-xs text-[#999]">মোট</p>
    </div>
    <div class="admin-card p-4">
        <p class="text-2xl font-bold font-serif text-[#E02020]">{{ $adminCount }}</p>
        <p class="text-xs text-[#999]">অ্যাডমিন</p>
    </div>
    <div class="admin-card p-4">
        <p class="text-2xl font-bold font-serif text-blue-600">{{ $editorCount }}</p>
        <p class="text-xs text-[#999]">এডিটর</p>
    </div>
    <div class="admin-card p-4">
        <p class="text-2xl font-bold font-serif text-green-600">{{ $activeCount }}</p>
        <p class="text-xs text-[#999]">সক্রিয়</p>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2 mb-5">
    <input type="text" name="search" placeholder="নাম/ইমেইল/ফোন..." value="{{ request('search') }}" class="admin-input px-3 py-2 text-sm min-w-[180px]">
    <select name="role" class="admin-select px-3 py-2 text-sm">
        <option value="">সব রোল</option>
        <option value="admin" @selected(request('role') === 'admin')>অ্যাডমিন</option>
        <option value="editor" @selected(request('role') === 'editor')>এডিটর</option>
        <option value="user" @selected(request('role') === 'user')>ব্যবহারকারী</option>
    </select>
    <select name="status" class="admin-select px-3 py-2 text-sm">
        <option value="">সব স্ট্যাটাস</option>
        <option value="active" @selected(request('status') === 'active')>সক্রিয়</option>
        <option value="inactive" @selected(request('status') === 'inactive')>নিষ্ক্রিয়</option>
    </select>
    <button type="submit" class="btn-primary text-sm">ফিল্টার</button>
    <a href="{{ route('admin.users.index') }}" class="text-xs text-[#999] hover:text-[#E02020]">রিসেট</a>
</form>

{{-- Table --}}
<div class="admin-card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="admin-table-header">
            <tr>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">ব্যবহারকারী</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider hidden md:table-cell">ইমেইল</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider hidden sm:table-cell">ফোন</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider hidden lg:table-cell">জেলা</th>
                <th class="text-center p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">রোল</th>
                <th class="text-center p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">স্ট্যাটাস</th>
                <th class="text-center p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">যোগদান</th>
                <th class="text-right p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">অ্যাকশন</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e0e0e0] dark:divide-[#333]">
            @forelse($users as $user)
            <tr class="admin-hover-row {{ !$user->is_active ? 'opacity-60' : '' }}">
                <td class="p-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#0d0d0d] dark:bg-[#333] text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-sm">{{ $user->name }}</p>
                            <p class="text-[10px] text-[#999]">{{ $user->designation ?? '—' }}</p>
                        </div>
                    </div>
                </td>
                <td class="p-3 text-xs text-[#666] hidden md:table-cell">{{ $user->email }}</td>
                <td class="p-3 text-xs text-[#666] hidden sm:table-cell">{{ $user->phone ?? '—' }}</td>
                <td class="p-3 text-xs text-[#666] hidden lg:table-cell">{{ $user->district?->name_bn ?? '—' }}</td>
                <td class="p-3 text-center">
                    @if($user->is_admin)
                        <span class="badge-flag badge-admin">অ্যাডমিন</span>
                    @elseif($user->is_editor)
                        <span class="badge-flag badge-editor">এডিটর</span>
                    @else
                        <span class="badge-flag badge-user">ব্যবহারকারী</span>
                    @endif
                </td>
                <td class="p-3 text-center">
                    @if($user->is_active)
                        <span class="text-[10px] text-green-600 font-semibold">সক্রিয়</span>
                    @else
                        <span class="text-[10px] text-red-500 font-semibold">নিষ্ক্রিয়</span>
                    @endif
                </td>
                <td class="p-3 text-xs text-[#999] text-center">{{ bn_date_short($user->created_at) }}</td>
                <td class="p-3 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-[#666] hover:text-[#0d0d0d] text-xs px-2 py-1 hover:bg-[#f5f5f5] rounded">এডিট</a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs px-2 py-1 rounded hover:bg-[#f5f5f5] {{ $user->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-600 hover:text-green-700' }}">
                                {{ $user->is_active ? 'নিষ্ক্রিয়' : 'সক্রিয়' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('{{ $user->name }} কে ডিলিট করবেন?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs px-2 py-1 rounded hover:bg-red-50">ডিলিট</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="p-8 text-center text-sm text-[#999]">কোনো ব্যবহারকারী পাওয়া যায়নি</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->withQueryString()->links() }}</div>
@endsection
