@if(in_array(Auth::user()->role, ['super-admin']))
    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')">Users</x-nav-link>
    <x-nav-link :href="route('helpdesk.index')" :active="request()->routeIs('helpdesk.index')">Help Desk</x-nav-link>
    <x-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.index')">Settings</x-nav-link>
@endif
