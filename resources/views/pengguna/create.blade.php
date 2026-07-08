@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')
@section('header', 'Master Data')

@section('content')
    <div class="animate__animated animate__fadeInUp max-w-2xl mx-auto">

        <a href="{{ route('pengguna.index') }}"
            class="inline-block bg-white text-[#0F172A] border-2 border-[#0F172A] rounded-lg font-black uppercase px-4 py-2 shadow-[2px_2px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all mb-6">
            ← Kembali
        </a>

        <div class="bg-white border-2 border-[#0F172A] rounded-xl p-8 shadow-[4px_4px_0px_0px_#0F172A]">
            <h3 class="text-3xl font-black uppercase border-b-2 border-[#8B0000] pb-4 mb-6 text-[#0F172A]">Buat Akun Baru
            </h3>

            <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-6 text-[#0F172A]">
                @csrf

                <div>
                    <label for="nama_pengguna" class="block text-xl font-bold mb-2 uppercase">Nama Pengguna
                        (Username)</label>
                    <input type="text" id="nama_pengguna" name="nama_pengguna" required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-lg font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors"
                        placeholder="Contoh: FathinAZ">
                </div>

                <div>
                    <label for="kata_sandi" class="block text-xl font-bold mb-2 uppercase">Kata Sandi</label>
                    <input type="password" id="kata_sandi" name="kata_sandi" required
                        class="w-full bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 text-lg font-bold shadow-[2px_2px_0px_0px_#0F172A] focus:outline-none focus:bg-[#FFFDEB] transition-colors">
                </div>

                <div>
                    <label class="block text-xl font-bold mb-3 uppercase">Berikan Hak Akses (Role):</label>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($peran as $p)
                            <label
                                class="flex items-center gap-3 bg-[#F8F9FA] border-2 border-[#0F172A] rounded-lg p-3 cursor-pointer shadow-[2px_2px_0px_0px_#0F172A] hover:bg-[#FFFDEB] transition-colors role-label">
                                <input type="checkbox" name="peran[]" value="{{ $p->id_peran }}"
                                    data-nama="{{ strtolower($p->nama_peran) }}"
                                    class="w-5 h-5 accent-[#8B0000] rounded-sm cursor-pointer role-checkbox">
                                <span class="font-black uppercase text-sm">{{ $p->nama_peran }}</span>
                            </label>
                        @endforeach
                    </div>
                    <!-- <p class="text-sm font-bold text-[#DC2626] mt-2 italic">*Kombinasi role akan disesuaikan secara otomatis berdasarkan logika dunia nyata (misal: Dosen tidak bisa menjadi Tendik/Operator).</p> -->
                </div>

                <button type="submit"
                    class="w-full bg-[#8B0000] text-white border-2 border-[#0F172A] rounded-lg font-black text-xl py-4 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all uppercase mt-8">
                    Daftarkan Pengguna
                </button>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 Scripts & Role Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'INPUT TIDAK VALID!',
                    html: '<ul class="text-left font-bold pl-4 text-[#DC2626]">@foreach($errors->all() as $error) <li class="list-disc">{{ $error }}</li> @endforeach</ul>',
                    confirmButtonColor: '#DC2626',
                    background: '#F8F9FA',
                    color: '#0F172A',
                    customClass: {
                        popup: 'border-2 border-[#0F172A] shadow-[6px_6px_0px_0px_#0F172A] rounded-xl p-6',
                        title: 'font-black uppercase tracking-tight text-2xl text-[#DC2626]',
                        confirmButton: 'border-2 border-[#0F172A] bg-[#DC2626] text-white font-black uppercase rounded-lg px-6 py-2 shadow-[4px_4px_0px_0px_#0F172A] hover:translate-y-1 hover:translate-x-1 hover:shadow-none transition-all'
                    }
                });
            @endif

            // Logika Pemilihan Role
            const checkboxes = document.querySelectorAll('.role-checkbox');

            function getCb(name) {
                return Array.from(checkboxes).find(cb => cb.dataset.nama === name);
            }

            function setDisabled(name, isDisabled) {
                const cb = getCb(name);
                if (cb) {
                    cb.disabled = isDisabled;
                    const label = cb.closest('.role-label');
                    if (isDisabled) {
                        label.classList.add('opacity-50', 'cursor-not-allowed');
                        label.classList.remove('hover:bg-[#FFFDEB]', 'cursor-pointer');
                    } else {
                        label.classList.remove('opacity-50', 'cursor-not-allowed');
                        label.classList.add('hover:bg-[#FFFDEB]', 'cursor-pointer');
                    }
                }
            }

            function handleChange(e) {
                const target = e.target;
                const name = target.dataset.nama;
                const isChecked = target.checked;

                if (isChecked && name === 'pimpinan') {
                    const dosenCb = getCb('dosen');
                    if (dosenCb) dosenCb.checked = true;
                }

                if (!isChecked && name === 'dosen') {
                    const pimpinanCb = getCb('pimpinan');
                    if (pimpinanCb) pimpinanCb.checked = false;
                }

                applyRestrictions();
            }

            function applyRestrictions() {
                checkboxes.forEach(cb => {
                    cb.disabled = false;
                    const label = cb.closest('.role-label');
                    label.classList.remove('opacity-50', 'cursor-not-allowed');
                    label.classList.add('hover:bg-[#FFFDEB]', 'cursor-pointer');
                });

                const dosen = getCb('dosen')?.checked;
                const tendik = getCb('tendik')?.checked;
                const operator = getCb('operator')?.checked;
                const pimpinan = getCb('pimpinan')?.checked;

                if (dosen) {
                    if (getCb('tendik')) { setDisabled('tendik', true); getCb('tendik').checked = false; }
                    if (getCb('operator')) { setDisabled('operator', true); getCb('operator').checked = false; }
                }

                if (tendik || operator) {
                    if (getCb('dosen')) { setDisabled('dosen', true); getCb('dosen').checked = false; }
                    if (getCb('pimpinan')) { setDisabled('pimpinan', true); getCb('pimpinan').checked = false; }
                }
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', handleChange);
            });

            applyRestrictions();
        });
    </script>
@endsection