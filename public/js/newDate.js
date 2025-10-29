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


