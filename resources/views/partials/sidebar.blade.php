<nav class="bg-dark p-3 d-flex flex-column" style="width: 240px">
    <a href="{{ route('dashboard') }}" class="text-white text-decoration-none fs-5 mb-4">
        Inventory
    </a>
    <ul class="nav nav-pills flex-column gap-1 mb-auto">
        <x-nav-link route="dashboard">Dashboard</x-nav-link>
        <x-nav-link route="inventory.index" active="inventory.*">Stok Barang</x-nav-link>

        <!-- Tugas pertemuan 2 -->
        <li class="text-uppercase text-secondary small fw-semibold mt-3 mb-1 px-3">
            MASTER DATA
        </li>
        <x-nav-link route="kategori.index" active="kategori.*">Kategori</x-nav-link>
        <x-nav-link route="barang.index" active="barang.*">Barang</x-nav-link>
        <x-nav-link route="supplier.index" active="supplier.*">Supplier</x-nav-link>

    </ul>
</nav>
