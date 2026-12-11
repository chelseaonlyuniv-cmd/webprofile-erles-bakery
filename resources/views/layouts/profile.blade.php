<x-layouts.app
    :title="trim($__env->yieldContent('title')) ?: 'Erles Bakery Malang – Web Profile Resmi'"
    :description="trim($__env->yieldContent('description')) ?: 'Web Profile resmi Erles Bakery oleh Bu Erni Lestari di Lowokwaru, Kota Malang.'"
    :site="$site ?? []"
>
    @yield('content')
</x-layouts.app>
