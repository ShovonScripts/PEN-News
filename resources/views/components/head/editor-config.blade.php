<script>
function uploadFeaturedImage(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const fd = new FormData();
    fd.append('file', file);
    fd.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value);

    const preview = document.getElementById('featuredImagePreview');
    const previewImg = document.getElementById('featuredPreviewImg');
    if (preview && previewImg) {
        const reader = new FileReader();
        reader.onload = (e) => { previewImg.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(file);
    }

    fetch('{{ parse_url(route('admin.media.upload-from-editor'), PHP_URL_PATH) }}', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.path) {
            const field = document.getElementById('featuredImage');
            if (field) field.value = data.path;
        } else if (data.error) {
            alert(data.error);
        }
    })
    .catch(() => alert('আপলোড ব্যর্থ হয়েছে'));
    input.value = '';
}
</script>
