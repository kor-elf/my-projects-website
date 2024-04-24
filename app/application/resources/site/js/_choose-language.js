let blockLanguage = document.querySelector('#language');
blockLanguage.querySelector('.language__button').addEventListener('click', (e) => {
    if (blockLanguage.classList.contains('active')) {
        blockLanguage.classList.remove('active');
    } else {
        blockLanguage.classList.add('active');
    }
});
