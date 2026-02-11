document.querySelectorAll('nav a').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        const targetSection = document.querySelector(targetId);
        
        if (targetSection) {
            targetSection.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

const contactForm = document.querySelector('form');

if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault(); 

        const nama = document.getElementById('nama').value;
        const email = document.getElementById('email').value;
        const pesan = document.getElementById('pesan').value;
        const subjek = document.getElementById('subjek').value;
        if (nama && email && pesan) {
        
            alert(`Terima kasih, ${nama}! Pesan Anda dengan subjek "${subjek}" telah kami terima (Simulasi).`);
            
            contactForm.reset();
        }
    });
}

// 3. Update Tahun Copyright secara Otomatis
// Mengubah tahun 2023 di footer menjadi tahun saat ini
const footerParagraph = document.querySelector('footer p');
const currentYear = new Date().getFullYear();
// Kita ganti teksnya agar selalu up-to-date
footerParagraph.textContent = `© ${currentYear} jesnita kayla putri. All right reserved`;

// 4. Efek Animasi saat Scroll (Intersection Observer)
// Membuat elemen muncul perlahan saat masuk ke layar
const observerOptions = {
    threshold: 0.1 // Elemen akan muncul saat 10% terlihat
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target); // Hanya animasi sekali
        }
    });
}, observerOptions);

// Pilih elemen yang ingin dianimasikan
document.querySelectorAll('section, h2, p, img').forEach(el => {
    // Tambahkan class untuk styling awal (opacity 0) via CSS jika ingin, 
    // tapi di sini kita menambahkan class 'reveal-element'
    el.classList.add('reveal-element');
    observer.observe(el);
});

// 5. Highlight Menu Navigasi Aktif
// Menandai menu navigasi sesuai posisi scroll
const sections = document.querySelectorAll('section');
const navLinks = document.querySelectorAll('nav a');

window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        // Offset 200px agar pindah menu lebih natural
        if (pageYOffset >= (sectionTop - 200)) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.style.color = ''; // Reset warna
        link.style.fontWeight = ''; // Reset tebal
        if (link.getAttribute('href').includes(current)) {
            // Sesuaikan dengan warna tema websitemu (contoh: ungu/pink)
            link.style.color = '#eac2ea'; 
            link.style.fontWeight = 'bold';
        }
    });
});