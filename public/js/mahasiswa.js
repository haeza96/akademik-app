(() => {
    const byId = id => document.getElementById(id);
    const form = byId('formAjax');
    const keyword = byId('keyword');
    const filter = byId('filterProdi');
    const fields = [...form.querySelectorAll('input[required]')];
    let editing = null;
    let page = 1;
    let timer;
    let currentRead;

    function status(message, error = false) {
        byId('statusAjax').textContent = message;
        byId('statusAjax').className = error ? 'error' : '';
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.elements._token.value },
            ...options
        });
        const result = await response.json().catch(() => null);
        if ([401, 419].includes(response.status)) throw Error('Sesi berakhir. Masuk kembali.');
        if (response.status === 422) {
            for (const field of fields) {
                byId('error-' + field.name).textContent = result?.errors?.[field.name]?.join(' ') || '';
            }
            throw Error('Periksa kembali data yang diisi.');
        }
        if (response.status === 404) throw Error('Data tidak ditemukan. Muat ulang halaman.');
        if (response.status === 409) throw Error(result.message);
        if (!response.ok || !result) throw Error('Permintaan gagal. Silakan coba lagi.');
        return result;
    }

    function edit(student = null) {
        editing = student?.id ?? null;
        for (const field of fields) {
            field.value = student?.[field.name] ?? '';
            byId('error-' + field.name).textContent = '';
        }
        byId('judulForm').textContent = student ? 'Edit mahasiswa' : 'Tambah mahasiswa';
        byId('simpan').textContent = student ? 'Perbarui data' : 'Simpan data';
        if (student) form.elements.nim.focus();
    }

    function render(result) {
        page = result.page;
        const body = byId('hasil');
        body.replaceChildren();
        for (const student of result.data) {
            const row = body.insertRow();
            for (const key of ['nim', 'nama', 'email', 'prodi', 'semester']) {
                row.insertCell().textContent = student[key];
            }
            const actions = row.insertCell();
            actions.className = 'actions';
            const update = document.createElement('button');
            update.textContent = 'Edit';
            update.onclick = () => edit(student);
            const remove = document.createElement('button');
            remove.className = 'danger';
            remove.textContent = 'Hapus';
            remove.onclick = () => {
                if (confirm('Hapus ' + student.nama + ' beserta profilnya?')) {
                    mutate('DELETE', student.id);
                }
            };
            actions.append(update, ' ', remove);
        }

        const selected = filter.value;
        filter.replaceChildren(new Option('Semua prodi', ''));
        byId('daftarProdi').replaceChildren();
        for (const name of result.prodi) {
            filter.add(new Option(name, name));
            byId('daftarProdi').append(new Option(name, name));
        }
        if (selected && !result.prodi.includes(selected)) filter.add(new Option(selected, selected));
        filter.value = selected;

        byId('halaman').textContent = result.total
            ? page + ' / ' + result.last + ' · ' + result.total + ' mahasiswa'
            : 'Tidak ada data';
        byId('prev').disabled = page <= 1;
        byId('next').disabled = page >= result.last;
    }

    async function load(number = 1, message = '') {
        clearTimeout(timer);
        currentRead?.abort();
        const controller = currentRead = new AbortController();
        status('Memuat data…');
        try {
            const params = new URLSearchParams({ q: keyword.value, prodi: filter.value, page: number });
            const result = await request(form.action + '/data?' + params, { signal: controller.signal });
            if (controller.signal.aborted) return;
            if (number > result.last) return load(result.last, message);
            render(result);
            status(message);
        } catch (error) {
            if (!controller.signal.aborted) status(message + ' ' + error.message, true);
        }
    }

    async function mutate(method, id) {
        clearTimeout(timer);
        currentRead?.abort();
        const options = { method };
        if (method !== 'DELETE') options.body = new URLSearchParams(new FormData(form));
        byId('panelAjax').disabled = true;
        status('Memproses data…');
        try {
            await request(form.action + (id ? '/' + id : ''), options);
            if (method !== 'DELETE' || id === editing) edit();
            if (method === 'POST') keyword.value = filter.value = '';
            await load(method === 'POST' ? 1 : page, method === 'DELETE' ? 'Data dihapus.' : 'Data disimpan.');
        } catch (error) {
            status(error.message, true);
        } finally {
            byId('panelAjax').disabled = false;
        }
    }

    form.onsubmit = event => {
        event.preventDefault();
        mutate(editing ? 'PUT' : 'POST', editing);
    };
    byId('batal').onclick = () => { edit(); status(''); };
    keyword.oninput = () => {
        clearTimeout(timer);
        timer = setTimeout(() => load(), 300);
    };
    filter.onchange = () => load();
    byId('prev').onclick = () => load(page - 1);
    byId('next').onclick = () => load(page + 1);
    load();
})();
