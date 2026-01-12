<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kasir</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 space-y-3">
                    <form id="pos-form" action="{{ route('cashier.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="bg-white p-3 rounded">
                        <label class="block text-sm mb-2">Pilih Menu</label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($menus as $menu)
                                <div class="bg-gray-50 rounded shadow p-3 flex gap-3 items-center">
                                    <div class="w-20 h-20 bg-gray-100 rounded overflow-hidden flex-shrink-0">
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                        </div>
                                    <div class="flex-1 text-left">
                                        <div class="font-medium">{{ $menu->nama_menu }}</div>
                                        <div class="text-sm text-gray-500">Rp {{ number_format($menu->harga,0,',','.') }}</div>
                                    </div>
                                    <div>
                                        <button type="button" class="menu-add-btn bg-white border rounded px-3 py-1 text-sm" data-id="{{ $menu->id }}" data-name="{{ $menu->nama_menu }}" data-price="{{ $menu->harga }}">Tambah</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-3 rounded">
                        <label class="block text-sm mb-2">Keranjang</label>

                        <div class="mb-3">
                            <label class="block text-sm mb-1">Pilih Promo (opsional)</label>
                            <select id="promo-select" class="w-full border rounded p-2">
                                <option value="">— Tidak ada promo —</option>
                                @foreach($promos as $promo)
                                    <option value="{{ $promo->id }}" data-jenis="{{ $promo->jenis }}" data-nilai="{{ $promo->nilai }}">{{ $promo->nama }} ({{ $promo->jenis }} • {{ $promo->nilai }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="cart" class="space-y-2"></div>
                        <input type="hidden" name="items" id="items-input"/>
                        <input type="hidden" name="promo_id" id="promo-id-input"/>
                    </div>

                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-700">Subtotal: <strong id="subtotal">Rp 0</strong><div class="text-xs text-gray-500">(Sebelum pajak)</div></div>
                        <div class="text-right">
                            <div class="text-sm text-gray-700">Total Akhir: <strong id="final-total">Rp 0</strong></div>
                            <button type="button" id="pay-btn" class="mt-2 bg-kebabta-600 text-white px-4 py-2 rounded">Bayar</button>
                        </div>
                    </div>
                    </form>

                    <!-- Modal -->
                    <div id="pay-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black bg-opacity-70 backdrop-blur-sm">
                        <div class="relative z-[10000] bg-indigo-900 bg-opacity-100 text-white rounded-lg p-4 w-full max-w-md shadow-2xl ring-1 ring-white/10">
                            <h3 class="font-medium mb-2 text-white">Konfirmasi Pembayaran</h3>
                            <div class="mb-3">
                                <div>Subtotal: <strong id="modal-subtotal">Rp 0</strong></div>
                                <div>Promo: <strong id="modal-promo">-</strong></div>
                                <div>Diskon: <strong id="modal-diskon">Rp 0</strong></div>
                                <div>Pajak (11%): <strong id="modal-pajak">Rp 0</strong></div>
                                <div>Total Akhir: <strong id="modal-total">Rp 0</strong></div>
                            </div>

                            <div class="flex justify-end gap-2">
                                <button id="modal-cancel" class="px-3 py-1 bg-white text-indigo-800 rounded">Batal</button>
                                <button id="modal-process" class="px-3 py-1 bg-kebabta-600 text-white rounded">Proses</button>
                            </div>
                        </div>
                    </div>

                    <script>
                        const cart = [];
                        const format = (n) => 'Rp ' + n.toLocaleString('id-ID');

                        // add item buttons
                        document.querySelectorAll('.menu-add-btn').forEach(b => {
                            b.addEventListener('click', () => {
                                const id = b.dataset.id; const name = b.dataset.name; const price = parseFloat(b.dataset.price);
                                const item = cart.find(i => i.menu_id == id);
                                if (item) { item.jumlah++; } else { cart.push({menu_id: parseInt(id), nama: name, harga: price, jumlah: 1}); }
                                renderCart();
                            });
                        });

                        // promo select change
                        const promoSelect = document.getElementById('promo-select');
                        promoSelect?.addEventListener('change', () => {
                            computeAndRender();
                        });

                        function renderCart(){
                            const container = document.getElementById('cart');
                            container.innerHTML = '';
                            cart.forEach((it, idx) => {
                                const el = document.createElement('div');
                                el.className = 'flex justify-between items-center p-2 border rounded';
                                el.innerHTML = `<div><div class="font-medium">${it.nama}</div><div class="text-sm text-gray-500">${format(it.harga)} x ${it.jumlah}</div></div><div><button type="button" onclick="dec(${idx})" class="text-sm text-red-600 mr-2">-</button><button type="button" onclick="inc(${idx})" class="text-sm text-kebabta-600">+</button></div>`;
                                container.appendChild(el);
                            });
                            document.getElementById('items-input').value = JSON.stringify(cart);
                            computeAndRender();
                        }

                        function computeAndRender(){
                            const subtotal = cart.reduce((s,i)=>s + i.harga * i.jumlah, 0);
                            const promoSel = document.getElementById('promo-select');
                            const promoId = promoSel ? promoSel.value : null;
                            let discount = 0;
                            let promoText = '-';

                            if (promoId) {
                                const opt = promoSel.selectedOptions[0];
                                const jenis = opt.dataset.jenis;
                                const nilai = parseFloat(opt.dataset.nilai);
                                promoText = opt.text;
                                if (jenis === 'nominal') {
                                    discount = Math.min(nilai, subtotal);
                                } else {
                                    discount = (nilai / 100) * subtotal;
                                }
                            }

                            const totalBeforeTax = subtotal - discount;
                            const pajak = Math.round((0.11 * totalBeforeTax) * 100) / 100;
                            const finalTotal = Math.round((totalBeforeTax + pajak) * 100) / 100;

                            document.getElementById('subtotal').innerText = format(subtotal);
                            document.getElementById('final-total').innerText = format(finalTotal);
                            document.getElementById('modal-subtotal') && (document.getElementById('modal-subtotal').innerText = format(subtotal));
                            document.getElementById('modal-promo') && (document.getElementById('modal-promo').innerText = promoText);
                            document.getElementById('modal-diskon') && (document.getElementById('modal-diskon').innerText = format(discount));
                            document.getElementById('modal-pajak') && (document.getElementById('modal-pajak').innerText = format(pajak));
                            document.getElementById('modal-total') && (document.getElementById('modal-total').innerText = format(finalTotal));

                            // set hidden promo id
                            document.getElementById('promo-id-input').value = promoId || '';
                        }

                        function inc(i){ cart[i].jumlah++; renderCart(); }
                        function dec(i){ cart[i].jumlah--; if(cart[i].jumlah<=0) cart.splice(i,1); renderCart(); }

                        // modal handlers
                        const payBtn = document.getElementById('pay-btn');
                        const modal = document.getElementById('pay-modal');
                        const modalCancel = document.getElementById('modal-cancel');
                        const modalProcess = document.getElementById('modal-process');

                        payBtn?.addEventListener('click', () => {
                            computeAndRender();
                            if (cart.length === 0) { alert('Keranjang masih kosong'); return; }
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        });

                        modalCancel?.addEventListener('click', () => {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        });

                        modalProcess?.addEventListener('click', async () => {
                            // disable button to prevent double submit
                            modalProcess.disabled = true;
                            modalProcess.classList.add('opacity-70', 'cursor-not-allowed');

                            try {
                                // send ajax
                                const url = '{{ route('cashier.store') }}';
                                const meta = document.querySelector('meta[name="csrf-token"]');
                                const token = meta ? meta.getAttribute('content') : null;

                                if (!token) {
                                    alert('Token CSRF tidak ditemukan. Muat ulang halaman dan coba lagi.');
                                    return;
                                }

                                const payload = {
                                    items: JSON.parse(document.getElementById('items-input').value || '[]'),
                                    promo_id: document.getElementById('promo-id-input').value || null,
                                };

                                const res = await fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': token,
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify(payload)
                                });

                                if (!res.ok) {
                                    let msg = 'Terjadi kesalahan saat memproses transaksi';
                                    try {
                                        const err = await res.json();
                                        if (err && err.message) msg = err.message;
                                    } catch(e) {
                                        // ignore json parse error
                                    }
                                    alert(msg);
                                    return;
                                }

                                const data = await res.json();

                                // open invoice and pdf in new tabs if ada
                                if (data.invoice_url) window.open(data.invoice_url, '_blank');
                                if (data.pdf_url) window.open(data.pdf_url, '_blank');

                                // redirect current page to cashier (clear)
                                window.location.href = '{{ route('cashier.index') }}';
                            } catch (err) {
                                console.error(err);
                                alert('Terjadi kesalahan jaringan. Periksa koneksi Anda dan coba lagi.');
                            } finally {
                                // re-enable button (in case of error)
                                modalProcess.disabled = false;
                                modalProcess.classList.remove('opacity-70', 'cursor-not-allowed');
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>