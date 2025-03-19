

$(document).ready(function() {
    $('#filterbtn').click(function () {
        var table = $('.table').DataTable(); // Inisialisasi hanya sekali

        // Ambil nilai dari combo box KATEGORI PENGGUNA (roles)
        var roles = $('#roles').val();
        var rolesSearch = roles && roles.length > 0 ? roles.join('|') : ''; // Jika ada nilai, gabungkan dengan "|"

        // Ambil nilai dari combo box NAMA PESERTA (names)
        var name = $('#names').val() || ''; // Jika kosong, gunakan string kosong
        console.log(name);

        // Filter DataTables
        table.column(4).search(rolesSearch, true, false); // Kolum ke-4 adalah "KATEGORI PENGGUNA"
        table.column(1).search(name, false, false); // Kolum ke-1 adalah "NAMA PESERTA"

        table.draw(); // Kemaskini hasil carian
    });

    $('#confirm-delete').on('show.bs.modal', function(e) {
        $(this).find('.btn-ok').attr('value', $(e.relatedTarget).data('value'));
        var value= $(this).find('.btn-ok').attr('value').split(',');
     

        $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
        $("#myModalLabel").html($(e.relatedTarget).data('title'));
        $("#message").html('<strong>'+$(e.relatedTarget).data('title')+'</strong>');

        $('.debug-url').html('User: <strong>' +value[0]  + '</strong><br>NRIC: <strong>'+value[1]+'</strong>');
    });
});