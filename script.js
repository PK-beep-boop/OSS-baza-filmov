$(document).ready(function() {
    $('#dodaj-zanr').on('click', function() {
        const nazivZanra = $('#vnos-zanra').val().trim();

        if (nazivZanra !== '') {
            const novElement = $('<li>')
                .addClass('list-group-item list-group-item-action')
                .text(nazivZanra)
            
            $('#seznam-zanrov').append(novElement);
            $('#vnos-zanra').val('')
        }
    });
    $('#seznam-zanrov').on('click', '.list-group-item', function() {
        if ($(this).hasClass('active')) {
            $(this).removeClass('active')
        }
        else {
            $('#seznam-zanrov .list-group-item').removeClass('active');
            $(this).addClass('active');
        }
    });
    $('#brisi-zanr').on('click', function() {
        $('#seznam-zanrov .list-group-item.active').remove();
    });




    $('#dodaj-film').on('click', function() {
        const naslovFilma = $('#vnos-filma').val().trim();
        const izbraniZanr = $('#seznam-zanrov .list-group-item.active').text().trim();

        if (izbraniZanr === '') {
            alert('Izberi žanr');
            return;
        }

        if (naslovFilma === '') {
            alert('Vnesi naslov filma');
            return;
        }

        const zaporednaSt = $('#tabela-filmov tbody tr').length + 1;
        const zdaj = new Date();
        const datumCas = zdaj.toLocaleDateString('sl-SI') + ' ' + zdaj.toLocaleTimeString('sl-SI');
        const novaVrstica = $('<tr>').append(
            $('<td>').text(zaporednaSt),
            $('<td>').text(naslovFilma),
            $('<td>').text(izbraniZanr),
            $('<td>').text(datumCas)
        );

        $('#tabela-filmov tbody').append(novaVrstica);
        $('#vnos-filma').val('');
    });

    $('#tabela-filmov tbody').on('click', 'tr', function() {
       $(this).toggleClass('table-danger danger');
    });

    $('#brisi-film').on('click', function() {
        $('#tabela-filmov tbody tr.table-danger').remove();
        posodobiStevilke();
    });

    function posodobiStevilke() {
        $('#tabela-filmov tbody tr').each(function(index) {
            $(this).find('td:first').text(index + 1)
        });
    }
})