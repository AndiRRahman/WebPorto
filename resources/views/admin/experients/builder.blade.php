<x-admin-layout
    :title="'Layout Builder — ' . $experient->title"
    :heading="'Layout Builder: ' . $experient->title"
    subheading="Susun konten studi kasus dengan baris 1, 2, atau 3 kolom berisi teks dan gambar."
>
    <x-slot:actions>
        <a href="{{ route('experients.show', $experient->id) }}" target="_blank" rel="noopener"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:border-emerald-500 transition-colors">
            Preview Publik ↗
        </a>
        <a href="{{ route('experients.index') }}"
           class="px-4 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
            ← Kembali
        </a>
    </x-slot:actions>

    {{-- Row Controls --}}
    <div class="mb-6 p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mr-1">Tambah Baris:</span>
            <button type="button" onclick="addRow(1)"
                    class="px-3.5 py-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-950 hover:border-emerald-500 text-xs font-semibold transition-colors cursor-pointer">
                + 1 Kolom
            </button>
            <button type="button" onclick="addRow(2)"
                    class="px-3.5 py-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-950 hover:border-emerald-500 text-xs font-semibold transition-colors cursor-pointer">
                + 2 Kolom
            </button>
            <button type="button" onclick="addRow(3)"
                    class="px-3.5 py-2 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-950 hover:border-emerald-500 text-xs font-semibold transition-colors cursor-pointer">
                + 3 Kolom
            </button>
        </div>

        <button type="button" id="save-layout-btn" onclick="saveLayout()"
                class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 disabled:opacity-60 text-white text-sm font-semibold transition-colors cursor-pointer">
            Simpan Layout
        </button>
    </div>

    {{-- Canvas --}}
    <div class="rounded-2xl border-2 border-dashed border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 sm:p-6 min-h-[360px]">
        <div id="builder-empty" class="py-16 text-center">
            <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300 mb-1">Canvas layout masih kosong</p>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">Klik salah satu tombol tambah baris di atas untuk mulai menyusun studi kasus.</p>
            <button type="button" onclick="addRow(1)"
                    class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold cursor-pointer">
                + Tambah Baris Pertama
            </button>
        </div>
        <div id="canvas" class="space-y-4"></div>
    </div>

    <form action="{{ route('experients.builder.update', $experient->id) }}" method="POST" id="save-form" class="mt-6 flex items-center gap-3">
        @csrf
        @method('PUT')
        <input type="hidden" name="layout_data" id="layout_data">
        <button type="button" onclick="saveLayout()"
                class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors cursor-pointer">
            Simpan Layout
        </button>
        <a href="{{ route('experients.index') }}"
           class="px-5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 text-sm font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
            Batal
        </a>
    </form>

    <script>
        (function () {
            var canvas = document.getElementById('canvas');
            var emptyEl = document.getElementById('builder-empty');
            var initialData = @json($layoutData ?? []);

            var colClasses = {
                1: 'md:grid-cols-1',
                2: 'md:grid-cols-2',
                3: 'md:grid-cols-3'
            };

            function syncEmptyState() {
                var hasRows = canvas.querySelectorAll('.grid-row').length > 0;
                emptyEl.classList.toggle('hidden', hasRows);
            }

            function renderCellControls(cell) {
                cell.innerHTML = '';
                cell.dataset.type = 'empty';
                cell.dataset.content = '';

                var wrap = document.createElement('div');
                wrap.className = 'flex flex-col items-center justify-center gap-2 py-6';

                var hint = document.createElement('span');
                hint.className = 'text-xs text-zinc-500 dark:text-zinc-400';
                hint.textContent = 'Pilih jenis konten:';

                var btns = document.createElement('div');
                btns.className = 'flex items-center gap-2';

                var btnText = document.createElement('button');
                btnText.type = 'button';
                btnText.className = 'px-3 py-1.5 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 text-xs font-semibold hover:opacity-90 cursor-pointer';
                btnText.textContent = '+ Teks';
                btnText.onclick = function () { setCellContent(cell, 'text', ''); };

                var btnImg = document.createElement('button');
                btnImg.type = 'button';
                btnImg.className = 'px-3 py-1.5 rounded-lg border border-zinc-300 dark:border-zinc-700 text-xs font-semibold hover:border-emerald-500 cursor-pointer';
                btnImg.textContent = '+ Gambar';
                btnImg.onclick = function () { setCellContent(cell, 'image', ''); };

                btns.appendChild(btnText);
                btns.appendChild(btnImg);
                wrap.appendChild(hint);
                wrap.appendChild(btns);
                cell.appendChild(wrap);
            }

            function setCellContent(cell, type, content) {
                cell.innerHTML = '';
                cell.dataset.type = type;
                cell.dataset.content = content || '';

                var header = document.createElement('div');
                header.className = 'flex items-center justify-between gap-2 mb-2';

                var badge = document.createElement('span');
                badge.className = 'text-[11px] font-mono uppercase text-emerald-600 dark:text-emerald-400';
                badge.textContent = type === 'text' ? 'Blok Teks' : 'Blok Gambar';

                var clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'text-xs font-medium text-red-600 dark:text-red-400 hover:underline cursor-pointer';
                clearBtn.textContent = 'Kosongkan';
                clearBtn.onclick = function () { renderCellControls(cell); };

                header.appendChild(badge);
                header.appendChild(clearBtn);
                cell.appendChild(header);

                if (type === 'text') {
                    var textarea = document.createElement('textarea');
                    textarea.rows = 5;
                    textarea.className = 'w-full px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-sm focus:outline-none focus:border-emerald-500 resize-y';
                    textarea.placeholder = 'Tulis penjelasan studi kasus di sini...';
                    textarea.value = content || '';
                    textarea.addEventListener('input', function (e) {
                        cell.dataset.content = e.target.value;
                    });
                    cell.appendChild(textarea);
                } else if (type === 'image') {
                    var input = document.createElement('input');
                    input.type = 'url';
                    input.className = 'w-full px-3 py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-xs focus:outline-none focus:border-emerald-500 mb-2';
                    input.placeholder = 'Tempel URL gambar (https://...)';
                    input.value = content || '';

                    var preview = document.createElement('img');
                    preview.alt = 'Preview gambar';
                    preview.className = 'w-full max-h-48 object-cover rounded-xl border border-zinc-200 dark:border-zinc-800' + (content ? '' : ' hidden');
                    if (content) preview.src = content;

                    input.addEventListener('input', function (e) {
                        var val = e.target.value.trim();
                        cell.dataset.content = val;
                        if (val) {
                            preview.src = val;
                            preview.classList.remove('hidden');
                        } else {
                            preview.classList.add('hidden');
                        }
                    });

                    cell.appendChild(input);
                    cell.appendChild(preview);
                }
            }

            function createRowElement(cols) {
                var safeCols = Math.max(1, Math.min(3, parseInt(cols, 10) || 1));

                var row = document.createElement('div');
                row.className = 'grid-row rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 p-4';
                row.dataset.cols = String(safeCols);

                var rowBar = document.createElement('div');
                rowBar.className = 'flex items-center justify-between mb-3 pb-2 border-b border-zinc-200 dark:border-zinc-800';

                var rowLabel = document.createElement('span');
                rowLabel.className = 'text-xs font-mono text-zinc-500 dark:text-zinc-400';
                rowLabel.textContent = 'Baris (' + safeCols + ' Kolom)';

                var removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'text-xs font-medium text-red-600 dark:text-red-400 hover:underline cursor-pointer';
                removeBtn.textContent = 'Hapus Baris';
                removeBtn.onclick = function () {
                    row.remove();
                    syncEmptyState();
                };

                rowBar.appendChild(rowLabel);
                rowBar.appendChild(removeBtn);
                row.appendChild(rowBar);

                var grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 ' + colClasses[safeCols] + ' gap-4';

                for (var i = 0; i < safeCols; i++) {
                    var cell = document.createElement('div');
                    cell.className = 'grid-cell rounded-xl border border-dashed border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900/60 p-3 min-h-[120px]';
                    renderCellControls(cell);
                    grid.appendChild(cell);
                }

                row.appendChild(grid);
                return row;
            }

            window.addRow = function (cols) {
                canvas.appendChild(createRowElement(cols));
                syncEmptyState();
            };

            window.saveLayout = function () {
                var rows = canvas.querySelectorAll('.grid-row');
                var layout = [];

                rows.forEach(function (row) {
                    var cols = parseInt(row.dataset.cols, 10) || 1;
                    var cells = row.querySelectorAll('.grid-cell');
                    var rowData = { type: 'row', columns: cols, items: [] };

                    cells.forEach(function (cell, index) {
                        rowData.items.push({
                            index: index,
                            type: cell.dataset.type || 'empty',
                            content: cell.dataset.content || ''
                        });
                    });

                    layout.push(rowData);
                });

                var topBtn = document.getElementById('save-layout-btn');
                if (topBtn) {
                    topBtn.disabled = true;
                    topBtn.textContent = 'Menyimpan...';
                }

                document.getElementById('layout_data').value = JSON.stringify(layout);
                document.getElementById('save-form').submit();
            };

            if (Array.isArray(initialData) && initialData.length > 0) {
                initialData.forEach(function (row) {
                    var rowEl = createRowElement(row.columns || 1);
                    var cells = rowEl.querySelectorAll('.grid-cell');
                    (row.items || []).forEach(function (item, idx) {
                        if (cells[idx] && item.type && item.type !== 'empty') {
                            setCellContent(cells[idx], item.type, item.content || '');
                        }
                    });
                    canvas.appendChild(rowEl);
                });
            }
            syncEmptyState();
        })();
    </script>
</x-admin-layout>
