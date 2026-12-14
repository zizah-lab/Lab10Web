const API_URL = '/lab10_php_oop/api/artikel.php';

const demo = document.getElementById('api-demo');
const csrfToken = demo ? demo.dataset.csrf : '';
const sudahLogin = demo ? demo.dataset.login === '1' : false;

const form = document.getElementById('form-artikel');
const tombolSimpan = document.getElementById('tombol-simpan');
const tombolBatal = document.getElementById('tombol-batal');
const judulForm = document.getElementById('judul-form');

// null = mode tambah, angka = sedang mengubah artikel dengan id tersebut
let idDiubah = null;

function tampilPesan(teks, jenis) {
    const pesan = document.getElementById('pesan-api');
    pesan.className = teks ? 'alert ' + jenis : '';
    pesan.textContent = teks;
}

async function bacaJson(response) {
    try {
        return await response.json();
    } catch (error) {
        throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
    }
}

async function kirimRequest(method, url, body) {
    const opsi = { method: method, headers: { 'X-CSRF-Token': csrfToken } };
    if (body !== undefined) {
        opsi.headers['Content-Type'] = 'application/json';
        opsi.body = JSON.stringify(body);
    }

    const response = await fetch(url, opsi);
    const result = await bacaJson(response);
    if (!response.ok) {
        throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
}

function buatItem(artikel) {
    const item = document.createElement('article');
    const judul = document.createElement('h3');
    const isi = document.createElement('p');

    // textContent, bukan innerHTML, supaya tag HTML tampil sebagai teks
    judul.textContent = artikel.judul;
    isi.textContent = artikel.isi;
    item.append(judul, isi);

    if (sudahLogin) {
        const aksi = document.createElement('div');
        aksi.className = 'aksi-api';

        const ubah = document.createElement('button');
        ubah.type = 'button';
        ubah.className = 'btn btn-small';
        ubah.textContent = 'Ubah';
        ubah.addEventListener('click', () => mulaiUbah(artikel));

        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'btn btn-small btn-danger';
        hapus.textContent = 'Hapus';
        hapus.addEventListener('click', () => hapusArtikel(artikel.id));

        aksi.append(ubah, hapus);
        item.appendChild(aksi);
    }

    return item;
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            container.appendChild(buatItem(artikel));
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiUbah(artikel) {
    idDiubah = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;
    judulForm.textContent = 'Ubah Artikel #' + artikel.id;
    tombolSimpan.textContent = 'Simpan Perubahan';
    tombolBatal.hidden = false;
    tampilPesan('', '');
    form.scrollIntoView({ behavior: 'smooth' });
}

function batalUbah() {
    idDiubah = null;
    form.reset();
    judulForm.textContent = 'Tambah Artikel';
    tombolSimpan.textContent = 'Simpan Artikel';
    tombolBatal.hidden = true;
}

async function hapusArtikel(id) {
    if (!confirm('Hapus artikel ini?')) {
        return;
    }

    try {
        const result = await kirimRequest('DELETE', API_URL + '?id=' + id);
        if (idDiubah === id) {
            batalUbah();
        }
        tampilPesan(result.message, 'ok');
        await loadArtikel();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, 'err');
    }
}

if (form) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        const mengubah = idDiubah !== null;

        tampilPesan('Mengirim data...', 'info');
        tombolSimpan.disabled = true;

        try {
            const result = mengubah
                ? await kirimRequest('PUT', API_URL + '?id=' + idDiubah, payload)
                : await kirimRequest('POST', API_URL, payload);

            batalUbah();
            tampilPesan(result.message, 'ok');
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, 'err');
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', () => {
        batalUbah();
        tampilPesan('', '');
    });
}

document.addEventListener('DOMContentLoaded', loadArtikel);
