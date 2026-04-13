<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Dana Desa
        </h2>
    </x-slot>

    <div style="padding:20px;">

        {{-- ✅ ALERT SUCCESS --}}
        @if(session('success'))
            <div style="background:#e6f4ed;color:green;padding:10px;border-radius:8px;margin-bottom:10px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- ❌ ALERT ERROR --}}
        @if(session('error'))
            <div style="background:#fef2f2;color:red;padding:10px;border-radius:8px;margin-bottom:10px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- 💰 INFO SALDO --}}
        <div style="display:flex; gap:20px; margin-bottom:20px;">
            <div>
                <strong>Saldo:</strong><br>
                <span style="font-size:18px;font-weight:bold;">
                    Rp {{ number_format($saldo ?? 0,0,',','.') }}
                </span>
            </div>

            <div style="color:green;">
                <strong>Masuk:</strong><br>
                Rp {{ number_format($totalMasuk ?? 0,0,',','.') }}
            </div>

            <div style="color:red;">
                <strong>Keluar:</strong><br>
                Rp {{ number_format($totalKeluar ?? 0,0,',','.') }}
            </div>
        </div>

        {{-- ➕ BUTTON TAMBAH --}}
        <a href="{{ route('admin.dana.create') }}"
           style="background:#1a5c42;color:white;padding:8px 15px;border-radius:6px;text-decoration:none;">
            + Tambah Dana
        </a>

        {{-- 📊 TABEL --}}
        <table border="1" cellpadding="10" cellspacing="0" width="100%" style="margin-top:15px;">
            <thead style="background:#f3f4f6;">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dana as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>

                    <td>{{ $d->judul }}</td>

                    <td>
                        @if($d->kategori == 'pemasukan')
                            <span style="color:green;font-weight:bold;">Masuk</span>
                        @else
                            <span style="color:red;font-weight:bold;">Keluar</span>
                        @endif
                    </td>

                    <td>
                        Rp {{ number_format($d->jumlah,0,',','.') }}
                    </td>

                    <td>{{ $d->tahun }}</td>

                    <td>
                        <a href="{{ route('admin.dana.edit', $d->id) }}"
                           style="color:blue;">Edit</a>

                        |

                        <form action="{{ route('admin.dana.destroy', $d->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')"
                                    style="color:red;border:none;background:none;cursor:pointer;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- 🔢 PAGINATION --}}
        <div style="margin-top:15px;">
            {{ $dana->links() }}
        </div>

    </div>
</x-app-layout>
