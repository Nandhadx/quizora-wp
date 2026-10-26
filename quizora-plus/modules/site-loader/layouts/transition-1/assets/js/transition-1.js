window.addEventListener('DOMContentLoaded', function () {
    document.body.classList.remove('ndxstudio-fade');
});

window.addEventListener('beforeunload', () => {
    document.body.classList.add('ndxstudio-fade');
});