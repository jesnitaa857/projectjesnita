// Validasi form
document.addEventListener('DOMContentLoaded', function() {
    // Format angka ke rupiah
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    // Auto focus pada input pertama
    const firstInput = document.querySelector('input[type="text"]:not([readonly]), input[type="number"]:not([readonly])');
    if(firstInput) {
        firstInput.focus();
    }
    
    // Konfirmasi sebelum hapus
    const deleteLinks = document.querySelectorAll('[onclick*="confirm"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if(!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
});