// 0. Animasi pembuka (sekali per sesi tab)
const html = document.documentElement;
const saatSiap = fn => html.classList.contains("siap") ? fn() : document.addEventListener("siap", fn, { once: true });
(function pembuka() {
  const mulaiSiap = () => {
    if (html.classList.contains("siap")) return;
    html.classList.add("siap");
    document.dispatchEvent(new Event("siap"));
  };
  setTimeout(mulaiSiap, 7000); // pengaman kalau ada yang macet
  let sudah = false;
  try { sudah = sessionStorage.getItem("pembuka") === "1"; } catch (e) {}
  if (sudah || matchMedia("(prefers-reduced-motion: reduce)").matches) return mulaiSiap();
  try { sessionStorage.setItem("pembuka", "1"); } catch (e) {}

  const p = document.createElement("div");
  p.className = "pembuka";
  p.setAttribute("role", "status");
  p.setAttribute("aria-label", "Memuat Buku Tamu");
  p.innerHTML = '<div class="tirai kiri"></div><div class="tirai kanan"></div>' +
    '<div class="pusat"><div class="logo"><div class="cincin"></div>' +
    '<div class="buku"><i style="--p:0"></i><i style="--p:1"></i><i style="--p:2"></i><i style="--p:3"></i></div></div>' +
    '<div class="angka">0%</div><div class="jalur"><i></i></div><p class="teks">Menyiapkan buku tamu</p></div>';
  document.body.appendChild(p);

  const angka = p.querySelector(".angka"), isi = p.querySelector(".jalur i");
  const t0 = performance.now(), dur = 2600; // ubah dur untuk mengatur lamanya (ms)
  const dimuat = new Promise(r => document.readyState === "complete" ? r() : addEventListener("load", r, { once: true }));
  const keluar = () => {
    p.classList.add("selesai");
    setTimeout(mulaiSiap, 350);
    setTimeout(() => p.remove(), 1300);
  };
  const langkah = t => {
    const x = Math.max(Math.min((t - t0) / dur, 1), 0);
    const e = x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
    const n = Math.round(e * 100);
    angka.textContent = n + "%";
    isi.style.width = n + "%";
    if (x < 1) return requestAnimationFrame(langkah);
    dimuat.then(keluar);
  };
  requestAnimationFrame(langkah);
})();

const kurangGerak = matchMedia("(prefers-reduced-motion: reduce)").matches;

// 1. Judul muncul huruf demi huruf
if (!kurangGerak) {
  document.querySelectorAll("h1").forEach(h => {
    let k = 0;
    const teks = h.textContent;
    h.setAttribute("aria-label", teks);
    h.innerHTML = "";
    teks.split(" ").forEach(kata => {
      const w = document.createElement("span");
      w.className = "kata"; w.setAttribute("aria-hidden", "true");
      [...kata].forEach(c => {
        const s = document.createElement("span");
        s.className = "huruf"; s.textContent = c; s.style.setProperty("--k", k++);
        w.appendChild(s);
      });
      h.appendChild(w);
    });
  });
}

// 2. Penghitung karakter + bar
document.querySelectorAll("textarea[maxlength]").forEach(t => {
  const maks = t.maxLength, w = document.createElement("div");
  w.className = "hitung";
  w.innerHTML = '<span></span><div class="bar"><i></i></div>';
  t.after(w);
  const teks = w.querySelector("span"), isi = w.querySelector("i");
  const perbarui = () => {
    const n = t.value.length;
    teks.textContent = n + "/" + maks;
    isi.style.width = Math.min(n / maks * 100, 100) + "%";
    w.classList.toggle("hampir", n > maks * 0.9);
  };
  t.addEventListener("input", perbarui);
  perbarui();
});

// 3. Isi form masuk berurutan
document.querySelectorAll(".kartu form > *").forEach((el, i) => el.style.setProperty("--n", i));

// 4. Lampu sorot ikut kursor + kartu miring 3D + tombol magnet
addEventListener("pointermove", e => {
  document.body.style.setProperty("--mx", e.clientX + "px");
  document.body.style.setProperty("--my", e.clientY + "px");
});
if (!kurangGerak && matchMedia("(hover: hover)").matches) {
  document.querySelectorAll(".kartu:not(.lebar)").forEach(k => {
    k.addEventListener("pointermove", e => {
      const r = k.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      k.style.transform = `perspective(900px) rotateY(${x * 7}deg) rotateX(${-y * 7}deg)`;
    });
    k.addEventListener("pointerleave", () => (k.style.transform = ""));
  });
  document.querySelectorAll(".tombol.utama").forEach(b => {
    b.addEventListener("pointermove", e => {
      const r = b.getBoundingClientRect();
      b.style.setProperty("--tx", (e.clientX - r.left - r.width / 2) * .12 + "px");
      b.style.setProperty("--ty", (e.clientY - r.top - r.height / 2) * .25 + "px");
    });
    b.addEventListener("pointerleave", () => { b.style.setProperty("--tx", "0px"); b.style.setProperty("--ty", "0px"); });
  });
}

// 5. Riak di tombol
document.addEventListener("click", e => {
  const b = e.target.closest(".tombol");
  if (!b || kurangGerak) return;
  const r = b.getBoundingClientRect(), d = Math.max(r.width, r.height);
  const s = document.createElement("span");
  s.className = "riak";
  s.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX - r.left - d / 2}px;top:${e.clientY - r.top - d / 2}px`;
  b.appendChild(s);
  setTimeout(() => s.remove(), 650);
});

// 6. Tombol kirim berputar
document.querySelectorAll("form").forEach(f => f.addEventListener("submit", () => {
  const b = f.querySelector("button.utama");
  if (b) b.classList.add("loading");
}));
addEventListener("pageshow", () => document.querySelectorAll(".loading").forEach(b => b.classList.remove("loading")));

// 7. Angka total naik dari 0
document.querySelectorAll("[data-nilai]").forEach(el => {
  const akhir = +el.dataset.nilai;
  if (kurangGerak || akhir === 0) { el.textContent = akhir; return; }
  let mulai = 0;
  const langkah = t => {
    const p = Math.max(Math.min((t - mulai) / 1400, 1), 0);
    el.textContent = Math.round(akhir * (1 - Math.pow(1 - p, 4)));
    if (p < 1) requestAnimationFrame(langkah);
  };
  saatSiap(() => { mulai = performance.now() + 900; requestAnimationFrame(langkah); });
});

// 8. Toast
const toast = document.querySelector(".toast");
if (toast) {
  history.replaceState(null, "", location.pathname);
  saatSiap(() => setTimeout(() => toast.remove(), 4600));
}

// 9. Dialog hapus
const dlg = document.getElementById("dialogHapus");
if (dlg) {
  let target = null;
  document.querySelectorAll("form[data-hapus]").forEach(f => f.addEventListener("submit", e => {
    e.preventDefault();
    target = f; dlg.returnValue = "";
    document.getElementById("dialogTeks").textContent = 'Data milik "' + f.dataset.hapus + '" akan dihapus permanen.';
    dlg.showModal();
  }));
  dlg.addEventListener("close", () => {
    if (dlg.returnValue === "ya" && target) target.submit();
    target = null;
  });
}

// 10. Ledakan konfeti saat data tersimpan
if (document.querySelector("[data-confetti]") && !kurangGerak) {
  saatSiap(() => setTimeout(() => {
    const warna = ["#19c3b1", "#ffb454", "#3ddc97", "#ff5d6c", "#7aa2ff", "#ffffff"];
    for (let i = 0; i < 110; i++) {
      const c = document.createElement("i"), u = 6 + Math.random() * 8;
      c.className = "konfeti";
      c.style.cssText = `width:${u}px;height:${i % 3 ? u * 1.6 : u}px;background:${warna[i % 6]};` +
        `border-radius:${i % 3 ? "2px" : "50%"};--dx:${Math.random() * 90 - 45}vw;--dy:${20 + Math.random() * 40}vh;` +
        `--rot:${Math.random() * 540}deg;animation-delay:${Math.random() * .25}s`;
      document.body.appendChild(c);
      setTimeout(() => c.remove(), 3600);
    }
  }, 1700));
}
