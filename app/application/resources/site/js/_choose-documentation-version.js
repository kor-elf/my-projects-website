let blockDocumentationVersion = document.querySelector('#documentation-version');
if (blockDocumentationVersion) {
    blockDocumentationVersion.querySelector('.documentation-version__button').addEventListener('click', (e) => {
        if (blockDocumentationVersion.classList.contains('active')) {
            blockDocumentationVersion.classList.remove('active');
        } else {
            blockDocumentationVersion.classList.add('active');
        }
    });
}
