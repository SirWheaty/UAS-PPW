document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Validasi Input Form Tambah Data Koleksi
    const formHobbyshop = document.getElementById("formHobbyshop");
    if(formHobbyshop) {
        formHobbyshop.addEventListener("submit", function(e) {
            let passed = true;
            const nama = document.getElementById("inputNama");
            const harga = document.getElementById("inputHarga");

            if(nama.value.trim().length < 3) {
                nama.classList.add("is-invalid");
                passed = false;
            } else {
                nama.classList.remove("is-invalid");
            }

            if(harga.value === "" || parseFloat(harga.value) <= 1000) {
                harga.classList.add("is-invalid");
                passed = false;
            } else {
                harga.classList.remove("is-invalid");
            }

            if(!passed) {
                e.preventDefault(); // Mencegah submit dikirim ke database
            }
        });
    }

    // 2. Interaksi Konfirmasi Hapus Data Menggunakan JS confirm()
    const deleteBtnList = document.querySelectorAll(".js-delete-confirm");
    deleteBtnList.forEach(function(button) {
        button.addEventListener("click", function(e) {
            const accept = confirm("Peringatan: Apakah Anda yakin ingin menghapus produk hobbyshop ini dari server?");
            if(!accept) {
                e.preventDefault();
            }
        });
    });
});