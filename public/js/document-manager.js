const input = document.querySelector('#foto');
const preview = document.querySelector('#preview');
if (input && preview) {
    const initial = preview.src;
    let objectUrl = null;
    input.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = input.files[0];
        objectUrl = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
        preview.src = objectUrl || initial;
    });
    window.addEventListener('pagehide', () => { if (objectUrl) URL.revokeObjectURL(objectUrl); });
}
