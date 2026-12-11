/* ==========================================================
   DATA WEBSITE - edit bagian ini saja untuk mengganti isi.
   Gambar disimpan di folder "gambar/" (contoh: gambar/umkm1.jpg).
   ========================================================== */

const perangkatDesa = [
  { nama: "[Nama Kepala Desa/Hukum Tua]", jabatan: "Kepala Desa / Hukum Tua", foto: "gambar/kades.jpg" },
  { nama: "[Nama Sekretaris]", jabatan: "Sekretaris Desa", foto: "gambar/sekdes.jpg" },
  { nama: "[Nama Kaur/Kasi]", jabatan: "Kepala Urusan / Kepala Seksi", foto: "gambar/staf1.jpg" }
];

const potensiDesa = [
  { judul: "Pertanian", isi: "[Contoh: kelapa, cengkih, padi, sayuran]", foto: "gambar/pertanian.jpg" },
  { judul: "Perikanan", isi: "[Contoh: ikan tangkap, budidaya]", foto: "gambar/perikanan.jpg" },
  { judul: "Wisata dan Budaya", isi: "[Contoh: pantai, kuliner khas, tradisi]", foto: "gambar/wisata.jpg" }
];

const daftarUMKM = [
  { nama: "[Nama Usaha 1]", produk: "[Produk, mis. kue tradisional]", pemilik: "[Nama Pemilik]", wa: "6281234567890", foto: "gambar/umkm1.jpg" },
  { nama: "[Nama Usaha 2]", produk: "[Produk, mis. kerajinan]", pemilik: "[Nama Pemilik]", wa: "", foto: "gambar/umkm2.jpg" }
];

const daftarBerita = [
  { judul: "[Judul Berita/Kegiatan]", tanggal: "2026-12-01", ringkas: "[Ringkasan singkat kegiatan.]", foto: "gambar/berita1.jpg" },
  { judul: "Sensus Desa oleh Mahasiswa KKT 150 Unsrat", tanggal: "2026-11-26", ringkas: "[Ringkasan kegiatan sensus desa.]", foto: "gambar/berita2.jpg" }
];

const daftarGaleri = [
  { src: "gambar/galeri1.jpg", alt: "Kegiatan desa 1" },
  { src: "gambar/galeri2.jpg", alt: "Kegiatan desa 2" },
  { src: "gambar/galeri3.jpg", alt: "Kegiatan desa 3" }
];

/* ==========================================================
   KODE PROGRAM - tidak perlu diubah
   ========================================================== */

// Mencegah penyisipan HTML dari data
function esc(teks) {
  const el = document.createElement("div");
  el.textContent = teks == null ? "" : String(teks);
  return el.innerHTML;
}

function gambar(src, alt) {
  // Jika file gambar belum ada, sembunyikan agar tampilan tetap rapi
  return `<img src="${esc(src)}" alt="${esc(alt)}" loading="lazy" onerror="this.style.visibility='hidden'">`;
}

function formatTanggal(iso) {
  const d = new Date(iso);
  if (isNaN(d)) return esc(iso);
  return d.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
}

function tampilPerangkat() {
  document.getElementById("perangkatList").innerHTML = perangkatDesa.map(p => `
    <article class="card">
      ${gambar(p.foto, p.nama)}
      <div class="card-body">
        <h4>${esc(p.nama)}</h4>
        <p class="meta">${esc(p.jabatan)}</p>
      </div>
    </article>`).join("");
}

function tampilPotensi() {
  document.getElementById("potensiList").innerHTML = potensiDesa.map(p => `
    <article class="card">
      ${gambar(p.foto, p.judul)}
      <div class="card-body">
        <h4>${esc(p.judul)}</h4>
        <p>${esc(p.isi)}</p>
      </div>
    </article>`).join("");
}

function tampilUMKM(filter = "") {
  const kata = filter.trim().toLowerCase();
  const hasil = daftarUMKM.filter(u =>
    (u.nama + " " + u.produk + " " + u.pemilik).toLowerCase().includes(kata)
  );
  document.getElementById("umkmList").innerHTML = hasil.map(u => `
    <article class="card">
      ${gambar(u.foto, u.nama)}
      <div class="card-body">
        <h4>${esc(u.nama)}</h4>
        <p class="meta">Pemilik: ${esc(u.pemilik)}</p>
        <p>${esc(u.produk)}</p>
        ${u.wa ? `<a class="wa" href="https://wa.me/${encodeURIComponent(u.wa)}" target="_blank" rel="noopener">Hubungi via WhatsApp</a>` : ""}
      </div>
    </article>`).join("");
  document.getElementById("umkmEmpty").hidden = hasil.length > 0;
}

function tampilBerita() {
  const urut = [...daftarBerita].sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));
  document.getElementById("beritaList").innerHTML = urut.map(b => `
    <article class="card">
      ${gambar(b.foto, b.judul)}
      <div class="card-body">
        <h4>${esc(b.judul)}</h4>
        <p class="meta">${formatTanggal(b.tanggal)}</p>
        <p>${esc(b.ringkas)}</p>
      </div>
    </article>`).join("");
}

function tampilGaleri() {
  document.getElementById("galeriList").innerHTML =
    daftarGaleri.map(g => gambar(g.src, g.alt)).join("");
}

// Menu mobile
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
navToggle.addEventListener("click", () => {
  const buka = navMenu.classList.toggle("open");
  navToggle.setAttribute("aria-expanded", buka);
});
navMenu.addEventListener("click", e => {
  if (e.target.tagName === "A") {
    navMenu.classList.remove("open");
    navToggle.setAttribute("aria-expanded", "false");
  }
});

// Pencarian UMKM
document.getElementById("umkmSearch").addEventListener("input", e => tampilUMKM(e.target.value));

// Jalankan
document.getElementById("tahun").textContent = new Date().getFullYear();
tampilPerangkat();
tampilPotensi();
tampilUMKM();
tampilBerita();
tampilGaleri();
