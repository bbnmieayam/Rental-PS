(function () {

    // Checkbox "Tampilkan kata sandi" dan pengecekan konfirmasi kata sandi
    function aturSandi() {
        document.querySelectorAll('form').forEach(function (form) {
            var kolomSandi = form.querySelectorAll('input[type="password"]');

            if (kolomSandi.length === 0) {
                return;
            }

            var pembungkus = document.createElement('label');
            pembungkus.className = 'tampil_sandi';

            var kotak = document.createElement('input');
            kotak.type = 'checkbox';

            pembungkus.appendChild(kotak);
            pembungkus.appendChild(document.createTextNode('Tampilkan kata sandi'));
            kolomSandi[kolomSandi.length - 1].closest('.kelompok_input').insertAdjacentElement('afterend', pembungkus);

            kotak.addEventListener('change', function () {
                kolomSandi.forEach(function (kolom) {
                    if (kotak.checked) {
                        kolom.type = 'text';
                    } else {
                        kolom.type = 'password';
                    }
                });
            });

            var sandi      = form.querySelector('#kata_sandi');
            var konfirmasi = form.querySelector('#konfirmasi_sandi');

            if (sandi && konfirmasi) {
                var cek = function () {
                    if (konfirmasi.value !== '' && konfirmasi.value !== sandi.value) {
                        konfirmasi.setCustomValidity('Konfirmasi kata sandi tidak sama.');
                    } else {
                        konfirmasi.setCustomValidity('');
                    }
                };

                sandi.addEventListener('input', cek);
                konfirmasi.addEventListener('input', cek);
            }
        });
    }


    // Tombol filter (Semua, PS4, PS5, Tersedia) untuk kartu ruangan
    function aturFilterRuangan() {
        document.querySelectorAll('.kotak_ruangan').forEach(function (kotak) {
            var daftarKartu = kotak.querySelectorAll('.kartu_ruangan');

            if (daftarKartu.length === 0 || !kotak.querySelector('.status')) {
                return;
            }

            var pilihan = [
                ['Semua', 'semua'],
                ['PS4', 'PS4'],
                ['PS5', 'PS5'],
                ['Tersedia', 'tersedia']
            ];

            var baris = document.createElement('div');
            baris.className = 'filter_ruangan';

            var kosong = document.createElement('p');
            kosong.textContent = 'Tidak ada ruangan yang cocok.';
            kosong.hidden = true;

            pilihan.forEach(function (item) {
                var tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.textContent = item[0];
                tombol.setAttribute('data-filter', item[1]);
                tombol.addEventListener('click', function () {
                    terapkan(item[1]);
                });
                baris.appendChild(tombol);
            });

            kotak.insertAdjacentElement('beforebegin', baris);
            kotak.insertAdjacentElement('afterend', kosong);

            function terapkan(nilai) {
                var jumlahTampil = 0;

                daftarKartu.forEach(function (kartu) {
                    var cocok = true;
                    var konsol = kartu.querySelector('p').textContent.trim().toUpperCase();

                    if (nilai === 'tersedia') {
                        cocok = kartu.querySelector('.status.tersedia') !== null;
                    } else if (nilai !== 'semua') {
                        cocok = (konsol === nilai);
                    }

                    if (cocok) {
                        kartu.style.display = '';
                        jumlahTampil++;
                    } else {
                        kartu.style.display = 'none';
                    }
                });

                kosong.hidden = jumlahTampil > 0;

                baris.querySelectorAll('button').forEach(function (tombol) {
                    if (tombol.getAttribute('data-filter') === nilai) {
                        tombol.className = 'tombol tombol_utama';
                    } else {
                        tombol.className = 'tombol tombol_garis';
                    }
                });
            }

            terapkan('semua');
        });
    }


    // Tombol submit dinonaktifkan setelah diklik agar data tidak terkirim dua kali
    function aturKirimSekali() {
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (e.defaultPrevented) {
                    return;
                }

                var tombol = form.querySelector('button[type="submit"]');
                if (!tombol) {
                    return;
                }

                tombol.disabled = true;

                if (tombol.classList.contains('tombol_penuh')) {
                    tombol.setAttribute('data-teks', tombol.textContent);
                    tombol.textContent = 'Memproses...';
                }
            });
        });

        // tombol dipulihkan kalau halaman dibuka lagi lewat tombol Back
        window.addEventListener('pageshow', function (e) {
            if (!e.persisted) {
                return;
            }

            document.querySelectorAll('button[type="submit"]:disabled').forEach(function (tombol) {
                tombol.disabled = false;

                var teks = tombol.getAttribute('data-teks');
                if (teks) {
                    tombol.textContent = teks;
                }
            });
        });
    }

    // Navbar halaman utama menjadi transparan saat di-scroll
    function aturNavbarGulir() {
        var navbar = document.querySelector('.navbar');

        if (!navbar) {
            return;
        }

        function perbarui() {
            navbar.classList.toggle('menggulir', window.scrollY > 20);
        }

        window.addEventListener('scroll', perbarui);
        perbarui();
    }


    function jalankan() {
        aturSandi();
        aturFilterRuangan();
        aturKirimSekali();
        aturNavbarGulir();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', jalankan);
    } else {
        jalankan();
    }

})();