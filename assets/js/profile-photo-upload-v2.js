document.addEventListener('DOMContentLoaded', () => {
    if (!location.pathname.endsWith('/control-center/admin-profile.php')) return;
    const form = document.querySelector('.profile-form form');
    const currentImage = document.querySelector('.profile-card > img');
    const urlLabel = [...form?.querySelectorAll('label') || []].find(label => label.textContent.trim().startsWith('Photo URL'));
    if (!form || !urlLabel) return;

    form.action = '/control-center/profile-photo-upload-v2.php';
    form.enctype = 'multipart/form-data';

    const field = document.createElement('label');
    field.className = 'profile-upload-field';
    field.innerHTML = `
        <span>Upload profile photo</span>
        <span class="profile-upload-box">
            <strong>Choose JPG, PNG, or WebP</strong>
            <small>Maximum file size: 2 MB</small>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        </span>`;
    urlLabel.before(field);

    const note = document.createElement('small');
    note.className = 'profile-photo-note';
    note.textContent = 'An uploaded image takes priority. If no image is uploaded, the photo URL or your email Gravatar is used.';
    urlLabel.after(note);

    const input = field.querySelector('input');
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            input.value = '';
            alert('Please choose an image smaller than 2 MB.');
            return;
        }
        const reader = new FileReader();
        reader.addEventListener('load', () => {
            if (currentImage) currentImage.src = reader.result;
        });
        reader.readAsDataURL(file);
        field.querySelector('strong').textContent = file.name;
    });

    const error = new URLSearchParams(location.search).get('profile_error');
    if (error) {
        const alertBox = document.createElement('div');
        alertBox.className = 'alert error';
        alertBox.textContent = error;
        document.querySelector('.admin-header')?.after(alertBox);
        history.replaceState({}, '', location.pathname);
    }
});
