document.addEventListener("DOMContentLoaded", () => {
  let dataBarang = [];

  // === AUTOCOMPLETE ===
  document.addEventListener("input", e => {
    if (!e.target.classList.contains("nama-barang")) return;
    let input = e.target, list = input.nextElementSibling;
    if (input.value.length < 2) return list.innerHTML = "";

    fetch("search_barang.php?keyword=" + encodeURIComponent(input.value))
      .then(res => res.json())
      .then(data => {
        list.innerHTML = data.map(item =>
          `<button type="button" class="list-group-item list-group-item-action">${item.nama_barang}</button>`
        ).join("");
        list.querySelectorAll("button").forEach(btn => btn.onclick = () => {
          input.value = btn.textContent;
          list.innerHTML = "";
        });
      });
  });

  // === PREVIEW NAMA BARANG ===
  document.addEventListener("click", e => {
    if (!e.target.closest(".preview-btn")) return;
    let nama = e.target.closest(".barang-item").querySelector(".nama-barang").value;
    nama ? window.open("preview_barang.php?nama=" + encodeURIComponent(nama), "_blank", "width=600,height=500")
         : alert("Isi nama barang terlebih dahulu!");
  });

  // === TAMBAH / HAPUS ROW ===
  document.addEventListener("click", e => {
    // tombol tambah
    if (e.target.classList.contains("tambah-btn")) {
      let group = e.target.closest(".kategori-group"),
          firstRow = group.querySelector(".barang-row"),
          clone = firstRow.cloneNode(true);

      clone.querySelectorAll("input").forEach(i => i.value = "");
      clone.querySelectorAll("select").forEach(s => s.selectedIndex = 0);

      // ubah tombol tambah → hapus
      let hapusBtn = document.createElement("button");
      hapusBtn.type = "button";
      hapusBtn.className = "btn btn-outline-danger hapus-btn";
      hapusBtn.textContent = "−";
      clone.querySelector(".tambah-btn")?.remove();
      clone.appendChild(hapusBtn);

      group.appendChild(clone);
    }

    // tombol hapus
    if (e.target.classList.contains("hapus-btn")) {
      e.target.closest(".barang-row").remove();
    }
  });

  // === TOMBOL LANJUT IDENTITAS ===
  document.getElementById("btnLanjut").addEventListener("click", () => {
    let namaInstruktur = document.getElementById("nama_instruktur").value.trim(),
        noWa = document.getElementById("no_wa").value.trim(),
        judulPraktikum = document.getElementById("judul_praktikum").value.trim(),
        tanggalPraktikum = document.getElementById("tanggal_praktikum").value;

    if (!namaInstruktur || !noWa || !judulPraktikum || !tanggalPraktikum) 
      return alert("Mohon lengkapi semua data identitas terlebih dahulu!");

    window.identitas = { namaInstruktur, noWa, judulPraktikum, tanggalPraktikum };
    new bootstrap.Modal(document.getElementById("modalPeminjaman")).show();
  });

  // === TOMBOL LANJUT PEMINJAMAN ===
  document.getElementById("btnLanjutPeminjaman").addEventListener("click", () => {
    dataBarang = [];
    document.querySelectorAll(".barang-row").forEach((row, i) => {
      let nama = row.querySelector('[name="nama_barang[]"]').value,
          jumlah = row.querySelector('[name="jumlah[]"]').value,
          satuan = row.querySelector('[name="satuan[]"]').value;
      if (nama && jumlah && satuan) {
        dataBarang.push({
          no: i + 1,
          namaBarang: nama,
          serialNomor: "SN-" + (1000 + i),
          jumlah, satuan,
          barcode: "BC-" + (1000 + i),
          foto: "../../images/updl.png"
        });
      }
    });

    bootstrap.Modal.getInstance(document.getElementById("modalPeminjaman")).hide();
    document.getElementById("informasiBarangSection").style.display = "block";
    document.getElementById("informasiBarangTable").innerHTML = `
      <tr>
        <td>1</td>
        <td>${window.identitas.judulPraktikum}</td>
        <td>${window.identitas.namaInstruktur}</td>
        <td><button type="button" class="btn btn-info btn-sm" id="btnDetail">Detail</button></td>
      </tr>`;

    // detail barang
    document.getElementById("btnDetail").onclick = () => {
      let tbodyDetail = document.getElementById("detailBarangTable");
      tbodyDetail.innerHTML = dataBarang.map((b,i) => `
        <tr>
          <td>${i+1}</td><td>${b.namaBarang}</td><td>${b.serialNomor}</td>
          <td>${b.jumlah}</td><td>${b.satuan}</td><td>${b.barcode}</td>
          <td>
            <img src="${b.foto}" width="60"><br>
            <button class="btn btn-sm btn-primary mt-1 btnPreview" data-foto="${b.foto}">Preview</button>
          </td>
        </tr>`).join("");

      new bootstrap.Modal(document.getElementById("detailBarangModal")).show();
    };
  });

  // === PREVIEW FOTO BARANG ===
  document.addEventListener("click", e => {
    if (!e.target.classList.contains("btnPreview")) return;
    document.getElementById("previewImage").src = e.target.dataset.foto;
    new bootstrap.Modal(document.getElementById("previewModal")).show();
  });
});
