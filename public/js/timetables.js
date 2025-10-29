let listelements = document.querySelectorAll('.list__btn__nav--click');

listelements.forEach(listelement => {
    listelement.addEventListener('mouseover', () => {
        listelement.classList.add('arrow');

        let height = 0;
        let menu = listelement.nextElementSibling;
        console.log(menu.scrollHeight);
        if (menu.clientHeight == 0) {
            height = menu.scrollHeight;
        }

        menu.style.height = `${height}px`;
    });

    listelement.addEventListener('mouseout', () => {
        listelement.classList.remove('arrow');

        let menu = listelement.nextElementSibling;
        menu.style.height = '0';
    });

    let menu = listelement.nextElementSibling;
    menu.addEventListener('mouseover', () => {
        listelement.classList.add('arrow');
        let height = menu.scrollHeight;
        menu.style.height = `${height}px`;
    });

    menu.addEventListener('mouseout', () => {
        listelement.classList.remove('arrow');
        menu.style.height = '0';
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const containerDays = document.querySelectorAll('.container__day');
    const containerScreenText = document.getElementById('container__screen_text');

    containerDays.forEach(containerDay => {
        containerDay.addEventListener('mouseover', () => {
            const dayOfWeek = containerDay.getAttribute('data-day');
            const timetable = timetables.find(t => t.day.toLowerCase() === dayOfWeek.toLowerCase());

            if (timetable) {
                const startTime = timetable.start_time ? formatTime(timetable.start_time) : 'No disponible';
                const endTime = timetable.end_time ? formatTime(timetable.end_time) : 'No disponible';
                
                if (startTime === 'No disponible' && endTime === 'No disponible') {
                    containerScreenText.textContent = `No hay horarios disponibles para el ${dayOfWeek}`;
                } else {
                    containerScreenText.textContent = `Horario del ${dayOfWeek}: ${startTime} - ${endTime}`;
                }
            } else {
                containerScreenText.textContent = `No hay horario registrado para ${dayOfWeek}`;
            }
        });
    });
});

function formatTime(time) {
    if (!time) return 'No disponible'; // Verifica si el tiempo es nulo o vacío

    const [hours, minutes, seconds] = time.split(':');
    let period = 'AM';

    let formattedHours = parseInt(hours, 10);

    if (formattedHours >= 12) {
        period = 'PM';
        if (formattedHours > 12) {
            formattedHours -= 12;
        }
    }

    return `${formattedHours}:${minutes} ${period}`;
}
